<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectDemoController extends Controller
{
    private const PER_PAGE = 6;

    public function index(Request $request): View|JsonResponse
    {
        $category = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('search', ''));
        $validCategory = in_array($category, Project::CATEGORIES, true) ? $category : '';

        $basePublished = Project::published();

        $featuredProjects = (clone $basePublished)
            ->featured()
            ->latest('id')
            ->take(3)
            ->get();

        $categoryCounts = (clone $basePublished)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->all();

        $totalPublished = (clone $basePublished)->count();

        $filteredQuery = (clone $basePublished)->latest('is_featured')->latest('id');

        if ($validCategory !== '') {
            $filteredQuery->where('category', $validCategory);
        }

        if ($search !== '') {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('project_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%')
                    ->orWhere('technology_stack', 'like', '%' . $search . '%');
            });
        }

        $projects = $filteredQuery->paginate(self::PER_PAGE)->withQueryString();

        if ($request->expectsJson() || $request->boolean('partial')) {
            $cardsHtml = view('frontend.partials.project-cards-loop', [
                'projects' => $projects->items(),
            ])->render();

            return response()->json([
                'success' => true,
                'html' => $cardsHtml,
                'count' => $projects->total(),
                'has_more' => $projects->hasMorePages(),
                'next_page' => $projects->currentPage() + 1,
                'current_page' => $projects->currentPage(),
                'last_page' => $projects->lastPage(),
            ]);
        }

        return view('frontend.projects', [
            'featuredProjects' => $featuredProjects,
            'projects' => $projects,
            'categories' => Project::CATEGORIES,
            'categoryCounts' => $categoryCounts,
            'totalPublished' => $totalPublished,
            'activeCategory' => $validCategory,
            'searchQuery' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$project->category])
            ->latest('is_featured')
            ->latest('id')
            ->take(3)
            ->get();

        return view('frontend.project-details', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
