<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProjectDemoController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->session()->get('DEMO_STUDIO_AUTHORIZED') !== true) {
            return view('demo-studio.unlock', [
                'passkeyConfigured' => filled(config('services.demo_manager.passkey')),
            ]);
        }

        $projects = Project::latest('id')->get();
        $stats = $this->computeStats();

        return view('admin.demo-manager', [
            'projects' => $projects,
            'stats' => $stats,
            'categories' => Project::CATEGORIES,
        ]);
    }

    public function unlock(Request $request)
    {
        $inputPassword = $request->input('password', $request->input('passkey'));
        $request->merge(['password' => $inputPassword]);

        $validated = $request->validate([
            'password' => ['required', 'string', 'max:128'],
        ], [
            'password.required' => 'Please enter your studio password.',
        ]);

        $expected = trim((string) config('services.demo_manager.passkey'));
        if ($expected === '') {
            return back()->withErrors([
                'password' => 'DEMO_MANAGER_PASSKEY is not configured in .env on this server.',
            ]);
        }

        if (!hash_equals($expected, trim($validated['password']))) {
            return back()->withErrors([
                'password' => 'Incorrect password. Access denied.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('DEMO_STUDIO_AUTHORIZED', true);

        return redirect()->route('demo-studio.index');
    }

    public function lock(Request $request)
    {
        $request->session()->forget('DEMO_STUDIO_AUTHORIZED');
        $request->session()->regenerateToken();

        return redirect()->route('demo-studio.index')->with('status', 'Demo Studio locked successfully.');
    }

    public function list(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Project::query()->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('project_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        if ($category !== '' && in_array($category, Project::CATEGORIES, true)) {
            $query->where('category', $category);
        }

        if (in_array($status, [Project::STATUS_PUBLISHED, Project::STATUS_DRAFT], true)) {
            $query->where('status', $status);
        }

        $projects = $query->get()->map(fn (Project $project) => $this->serializeProject($project));

        return response()->json([
            'success' => true,
            'stats' => $this->computeStats(),
            'projects' => $projects,
        ]);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'success' => true,
            'project' => $this->serializeProject($project),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProject($request, isCreate: true);

        $thumbnailPath = $this->storeImageFile($request->file('thumbnail_image'), 'projects/thumbnails');
        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ((array) $request->file('gallery_images') as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $galleryPaths[] = $this->storeImageFile($file, 'projects/gallery');
                }
            }
        }

        $cleanName = $this->sanitizeSingleLine($validated['project_name']);

        $project = Project::create([
            'project_name' => $cleanName,
            'slug' => Project::generateUniqueSlug($cleanName),
            'description' => $this->sanitizeMultiLine($validated['description']),
            'project_details' => isset($validated['project_details'])
                ? $this->sanitizeMultiLine($validated['project_details'])
                : null,
            'category' => $validated['category'],
            'thumbnail_image' => $thumbnailPath,
            'gallery_images' => array_slice($galleryPaths, 0, 8),
            'demo_url' => trim($validated['demo_url']),
            'technology_stack' => $this->parseTechStack($request->input('technology_stack')),
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project demo created successfully.',
            'project' => $this->serializeProject($project),
            'stats' => $this->computeStats(),
        ], 201);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $validated = $this->validateProject($request, isCreate: false, existingProject: $project);

        $removeThumbnail = $request->boolean('remove_thumbnail');
        $newThumbnailPath = $project->thumbnail_image;

        if ($request->hasFile('thumbnail_image')) {
            $newThumbnailPath = $this->storeImageFile($request->file('thumbnail_image'), 'projects/thumbnails');
            if ($project->thumbnail_image && $project->thumbnail_image !== $newThumbnailPath) {
                $this->deleteStoredFile($project->thumbnail_image);
            }
        } elseif ($removeThumbnail && $project->thumbnail_image) {
            $this->deleteStoredFile($project->thumbnail_image);
            $newThumbnailPath = null;
        }

        $existingGallery = is_array($project->gallery_images) ? $project->gallery_images : [];
        $removedGallery = collect((array) $request->input('removed_gallery_paths', []))
            ->filter(fn ($p) => is_string($p) && trim($p) !== '')
            ->map(fn ($p) => ltrim(str_replace('\\', '/', trim($p)), '/'))
            ->values()
            ->all();

        $keptGallery = [];
        foreach ($existingGallery as $path) {
            $cleanPath = ltrim(str_replace('\\', '/', (string) $path), '/');
            if (in_array($cleanPath, $removedGallery, true)) {
                $this->deleteStoredFile($cleanPath);
            } else {
                $keptGallery[] = $cleanPath;
            }
        }

        if ($request->hasFile('gallery_images')) {
            foreach ((array) $request->file('gallery_images') as $file) {
                if (count($keptGallery) >= 8) {
                    break;
                }
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $keptGallery[] = $this->storeImageFile($file, 'projects/gallery');
                }
            }
        }

        $cleanName = $this->sanitizeSingleLine($validated['project_name']);
        $slug = $project->project_name !== $cleanName
            ? Project::generateUniqueSlug($cleanName, $project->id)
            : $project->slug;

        $project->update([
            'project_name' => $cleanName,
            'slug' => $slug,
            'description' => $this->sanitizeMultiLine($validated['description']),
            'project_details' => isset($validated['project_details'])
                ? $this->sanitizeMultiLine($validated['project_details'])
                : null,
            'category' => $validated['category'],
            'thumbnail_image' => $newThumbnailPath,
            'gallery_images' => array_values($keptGallery),
            'demo_url' => trim($validated['demo_url']),
            'technology_stack' => $this->parseTechStack($request->input('technology_stack')),
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project demo updated successfully.',
            'project' => $this->serializeProject($project->fresh()),
            'stats' => $this->computeStats(),
        ]);
    }

    public function toggleStatus(Project $project): JsonResponse
    {
        $project->status = $project->isPublished()
            ? Project::STATUS_DRAFT
            : Project::STATUS_PUBLISHED;
        $project->save();

        return response()->json([
            'success' => true,
            'message' => $project->isPublished()
                ? 'Project published to public demo showcase.'
                : 'Project moved to draft and hidden from public.',
            'project' => $this->serializeProject($project),
            'stats' => $this->computeStats(),
        ]);
    }

    public function toggleFeatured(Project $project): JsonResponse
    {
        $project->is_featured = !$project->is_featured;
        $project->save();

        return response()->json([
            'success' => true,
            'message' => $project->is_featured
                ? 'Project marked as Featured.'
                : 'Project removed from Featured.',
            'project' => $this->serializeProject($project),
            'stats' => $this->computeStats(),
        ]);
    }

    public function destroy(Project $project): JsonResponse
    {
        if ($project->thumbnail_image) {
            $this->deleteStoredFile($project->thumbnail_image);
        }

        if (is_array($project->gallery_images)) {
            foreach ($project->gallery_images as $galleryPath) {
                $this->deleteStoredFile((string) $galleryPath);
            }
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project demo deleted permanently.',
            'stats' => $this->computeStats(),
        ]);
    }

    private function validateProject(Request $request, bool $isCreate, ?Project $existingProject = null): array
    {
        $needsThumbnail = $isCreate || ($request->boolean('remove_thumbnail') && !$request->hasFile('thumbnail_image')) || empty($existingProject?->thumbnail_image);

        return $request->validate([
            'project_name' => ['required', 'string', 'min:2', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'project_details' => ['nullable', 'string', 'max:20000'],
            'category' => ['required', 'string', Rule::in(Project::CATEGORIES)],
            'demo_url' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    $parts = parse_url($url);

                    if (
                        !filter_var($url, FILTER_VALIDATE_URL) ||
                        empty($parts['scheme']) ||
                        strtolower($parts['scheme']) !== 'https' ||
                        empty($parts['host']) ||
                        isset($parts['user']) ||
                        isset($parts['pass']) ||
                        preg_match('/[\s<>"\']/', $url)
                    ) {
                        $fail('Please enter a valid public HTTPS URL (starting with https://).');
                    }
                },
            ],
            'thumbnail_image' => [
                $needsThumbnail ? 'required' : 'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:4096',
            ],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:4096',
            ],
            'status' => ['required', Rule::in([Project::STATUS_PUBLISHED, Project::STATUS_DRAFT])],
        ], [
            'thumbnail_image.required' => 'Please upload a JPG, PNG, or WebP thumbnail image.',
            'thumbnail_image.max' => 'Thumbnail image must be 4MB or smaller.',
            'gallery_images.*.max' => 'Each gallery image must be 4MB or smaller.',
        ]);
    }

    private function storeImageFile(UploadedFile $file, string $directory): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'webp');
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        if (!in_array($ext, ['jpg', 'png', 'webp'], true)) {
            $ext = 'png';
        }

        $filename = Str::uuid()->toString() . '.' . $ext;
        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return $directory . '/' . $filename;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (!is_string($path)) {
            return;
        }

        $clean = ltrim(str_replace('\\', '/', trim($path)), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return;
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }
    }

    private function sanitizeSingleLine(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags($value)) ?? '');
    }

    private function sanitizeMultiLine(string $value): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", strip_tags($value));
        $normalized = preg_replace("/\n{3,}/", "\n\n", $normalized) ?? $normalized;

        return trim($normalized);
    }

    private function parseTechStack(mixed $raw): array
    {
        $items = is_array($raw)
            ? $raw
            : preg_split('/[,|\n]+/', (string) $raw);

        return collect($items)
            ->map(fn ($tag) => $this->sanitizeSingleLine((string) $tag))
            ->filter(fn ($tag) => $tag !== '')
            ->map(fn ($tag) => Str::limit($tag, 40, ''))
            ->unique()
            ->take(15)
            ->values()
            ->all();
    }

    private function computeStats(): array
    {
        return [
            'total' => Project::count(),
            'published' => Project::published()->count(),
            'draft' => Project::where('status', Project::STATUS_DRAFT)->count(),
            'featured' => Project::featured()->count(),
        ];
    }

    private function serializeProject(Project $project): array
    {
        return [
            'id' => $project->id,
            'project_name' => $project->project_name,
            'slug' => $project->slug,
            'description' => $project->description,
            'project_details' => $project->project_details,
            'category' => $project->category,
            'thumbnail_image' => $project->thumbnail_image,
            'thumbnail_url' => $project->thumbnail_url,
            'gallery_images' => $project->gallery_images ?? [],
            'gallery_items' => $project->gallery_items,
            'demo_url' => $project->demo_url,
            'technology_stack' => $project->technology_stack ?? [],
            'is_featured' => (bool) $project->is_featured,
            'status' => $project->status,
            'public_url' => $project->isPublished() ? route('frontend.projects.show', $project->slug) : null,
            'created_at' => optional($project->created_at)->format('M d, Y'),
            'updated_at' => optional($project->updated_at)->format('M d, Y h:i A'),
        ];
    }
}
