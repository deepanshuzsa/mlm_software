<?php

namespace App\Http\Controllers;

use App\Models\LeadDetail;
use App\Models\MemberDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    /**
     * Reserved root path segments that must never be treated as a username.
     */
    private const RESERVED_USERNAMES = [
        'admin',
        'services',
        'about',
        'platform',
        'packages',
        'mobile-app',
        'contact',
        'pricing',
        'quote',
        'blog',
        'mlm-software-company-meerut',
        'ai-integration',
        'forget-password',
        'campaign-lead',
        '404',
        'api',
        'uploads',
        'frontendassets',
        'favicon.ico',
        'robots.txt',
    ];

    /**
     * Render a campaign-specific page for a registered member (`/<campaign>/{username}`).
     * Redirects to `/404` if the campaign is invalid or the member is not registered in `member_details`.
     */
    public function show(Request $request, string $username, ?string $campaign = null)
    {
        $campaignKey = strtolower(trim((string) ($campaign ?? $request->route('campaign', ''))));
        $campaigns = config('campaigns', []);

        if ($campaignKey === '' || !isset($campaigns[$campaignKey])) {
            return redirect()->route('not-found');
        }

        $member = $this->resolveRegisteredMember($username, false);
        if (!$member) {
            return redirect()->route('not-found');
        }

        $campaignConfig = $campaigns[$campaignKey];
        $viewName = $campaignConfig['view'] ?? 'frontend.campaigns.profile';
        if (!view()->exists($viewName)) {
            $viewName = 'frontend.campaigns.profile';
        }

        $profile = $this->formatPublicProfile($member, $campaignConfig['slug']);

        return view($viewName, [
            'member' => $member,
            'user' => $member,
            'profile' => $profile,
            'campaign' => $campaignConfig,
        ]);
    }

    /**
     * Render direct dynamic member profile page (`/{username}`).
     * Redirects to `/404` if the member is not registered in `member_details`.
     */
    public function showDirect(string $username)
    {
        $member = $this->resolveRegisteredMember($username, true);
        if (!$member) {
            return redirect()->route('not-found');
        }

        $profile = $this->formatPublicProfile($member, null);

        return view('frontend.campaigns.profile', [
            'member' => $member,
            'user' => $member,
            'profile' => $profile,
            'campaign' => null,
        ]);
    }

    /**
     * Dedicated 404 Not Found page response.
     */
    public function notFound(): Response
    {
        return response()->view('errors.404', [], 404);
    }

    /**
     * Store a lead submitted from any campaign page into `lead_details`.
     */
    public function storeLead(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'string', 'max:100'],
            'campaign' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'mobile' => ['required', 'string', 'min:7', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'requirement' => ['required', 'string', 'max:2000'],
        ]);

        $lead = LeadDetail::create([
            'user_id' => !empty($validated['user_id']) ? trim($validated['user_id']) : null,
            'campaign' => !empty($validated['campaign']) ? trim($validated['campaign']) : null,
            'name' => trim($validated['name']),
            'mobile' => trim($validated['mobile']),
            'email' => trim($validated['email']),
            'city' => !empty($validated['city']) ? trim($validated['city']) : null,
            'state' => !empty($validated['state']) ? trim($validated['state']) : null,
            'country' => !empty($validated['country']) ? trim($validated['country']) : 'India',
            'requirement' => trim($validated['requirement']),
            'api_sync_status' => 'pending',
        ]);

        $this->syncLeadToMarketingApi($lead);

        $backUrl = strtok(url()->previous() ?: url('/'), '#') . '#lead-form-card';

        return redirect()
            ->to($backUrl)
            ->with('lead_success', 'Thank you! Your details have been submitted successfully.');
    }

    /**
     * Push a newly stored lead to the external Marketing Tool Inbound Leads API.
     */
    private function syncLeadToMarketingApi(LeadDetail $lead): void
    {
        $apiUrl = trim((string) config('services.marketing_leads.url', ''));
        $apiKey = trim((string) config('services.marketing_leads.api_key', ''));

        if ($apiUrl === '' || $apiKey === '') {
            return;
        }

        $payload = [
            'user_id' => $lead->user_id ?: 'UNASSIGNED',
            'name' => $lead->name,
            'mobile' => $lead->mobile,
            'email' => $lead->email,
            'city' => $lead->city,
            'state' => $lead->state,
            'country' => $lead->country,
            'requirement' => $lead->requirement,
        ];

        try {
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ])
                ->timeout(10)
                ->post($apiUrl, $payload);

            if ($response->successful()) {
                $lead->update([
                    'api_sync_status' => 'synced',
                    'api_response' => $response->body(),
                ]);

                return;
            }

            $errorBody = 'HTTP ' . $response->status() . ': ' . $response->body();
            $lead->update([
                'api_sync_status' => 'failed',
                'api_response' => $errorBody,
            ]);

            $this->logSyncWarning('Marketing leads API sync returned non-success status.', [
                'lead_id' => $lead->id,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            $lead->update([
                'api_sync_status' => 'failed',
                'api_response' => $e->getMessage(),
            ]);

            $this->logSyncWarning('Marketing leads API sync threw an exception.', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Log API sync warnings without letting log I/O failures break lead submission.
     *
     * @param array<string, mixed> $context
     */
    private function logSyncWarning(string $message, array $context): void
    {
        try {
            Log::warning($message, $context);
        } catch (\Throwable) {
            // Never fail user form submission if the log stream is unwritable.
        }
    }

    /**
     * Safely resolve a registered member from the `member_details` table by `user_id`
     * (falling back to legacy identifier columns only if `user_id` column does not exist).
     */
    private function resolveRegisteredMember(string $identifier, bool $enforceReserved = true): ?MemberDetail
    {
        $raw = trim(urldecode($identifier));
        if ($raw === '' || mb_strlen($raw) > 120) {
            return null;
        }
        if ($enforceReserved && in_array(strtolower($raw), self::RESERVED_USERNAMES, true)) {
            return null;
        }

        if (!Schema::hasTable('member_details')) {
            return null;
        }

        $lowerRaw = strtolower($raw);

        if (Schema::hasColumn('member_details', 'user_id')) {
            return MemberDetail::query()
                ->whereNotNull('user_id')
                ->whereRaw('LOWER(TRIM(user_id)) = ?', [$lowerRaw])
                ->first();
        }

        $slug = Str::slug($raw);
        $hasUsername = Schema::hasColumn('member_details', 'username');
        $hasMemberId = Schema::hasColumn('member_details', 'memberid');
        $hasUserCode = Schema::hasColumn('member_details', 'user_code');

        return MemberDetail::query()
            ->where(function ($query) use ($hasUsername, $hasMemberId, $hasUserCode, $lowerRaw, $slug, $raw) {
                if ($hasUsername) {
                    $query->whereRaw('LOWER(username) = ?', [$lowerRaw]);
                    if ($slug !== '') {
                        $query->orWhereRaw('LOWER(username) = ?', [$slug]);
                    }
                }
                if ($hasMemberId) {
                    $query->orWhereRaw('LOWER(memberid) = ?', [$lowerRaw]);
                }
                if ($hasUserCode) {
                    $query->orWhereRaw('LOWER(user_code) = ?', [$lowerRaw]);
                }
                if (ctype_digit($raw)) {
                    $query->orWhere('id', (int) $raw);
                }
            })
            ->first();
    }

    /**
     * Build a safe public profile payload from `member_details` without exposing password.
     *
     * @return array<string, mixed>
     */
    private function formatPublicProfile(MemberDetail $member, ?string $campaignSlug): array
    {
        $memberCode = !empty($member->user_id)
            ? trim((string) $member->user_id)
            : ($member->memberid ?? $member->user_code ?? ('MEM-' . str_pad((string) $member->id, 4, '0', STR_PAD_LEFT)));
        $publicUsername = !empty($member->username)
            ? trim((string) $member->username)
            : (!empty($member->user_id)
                ? trim((string) $member->user_id)
                : (Str::slug((string) ($member->name ?? '')) ?: (string) $memberCode));

        $pathPrefix = $campaignSlug ? '/' . trim($campaignSlug, '/') : '';
        $profilePath = $pathPrefix . '/' . $publicUsername;

        $emailMasked = null;
        if (!empty($member->email) && str_contains((string) $member->email, '@')) {
            [$local, $domain] = explode('@', (string) $member->email, 2);
            $visible = mb_substr($local, 0, min(2, mb_strlen($local)));
            $emailMasked = $visible . str_repeat('*', max(2, mb_strlen($local) - mb_strlen($visible))) . '@' . $domain;
        }

        $mobileMasked = null;
        $rawMobile = $member->mobile ?? $member->phone ?? null;
        if (!empty($rawMobile)) {
            $digits = preg_replace('/\D+/', '', (string) $rawMobile);
            if (strlen($digits) >= 4) {
                $mobileMasked = str_repeat('*', max(4, strlen($digits) - 4)) . substr($digits, -4);
            }
        }

        $waDigitsRaw = !empty($rawMobile) ? ltrim((string) preg_replace('/\D+/', '', (string) $rawMobile), '0') : '';
        $waDigits = strlen($waDigitsRaw) === 10
            ? '91' . $waDigitsRaw
            : ($waDigitsRaw !== '' ? $waDigitsRaw : '919058521613');
        $whatsappUrl = 'https://wa.me/' . $waDigits;

        $avatarUrl = null;
        if (!empty($member->profile_image)) {
            $img = trim((string) $member->profile_image);
            $avatarUrl = (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'))
                ? $img
                : asset(ltrim($img, '/'));
        }

        $nameParts = array_values(array_filter(explode(' ', trim((string) ($member->name ?? 'Member')))));
        $initials = strtoupper(
            collect($nameParts)
                ->map(fn ($part) => mb_substr($part, 0, 1))
                ->take(2)
                ->implode('')
        ) ?: 'M';

        $joinedAt = $member->created_at
            ? Carbon::parse($member->created_at)->format('d M Y')
            : 'Verified Member';

        return [
            'id' => $member->id,
            'name' => $member->name ?: 'Registered Member',
            'initials' => $initials,
            'avatar_url' => $avatarUrl,
            'username' => $publicUsername,
            'member_code' => $memberCode,
            'company_name' => $member->company_name ?? null,
            'downline' => isset($member->downline) ? (int) $member->downline : null,
            'email' => !empty($member->email) ? trim((string) $member->email) : null,
            'mobile' => !empty($rawMobile) ? trim((string) $rawMobile) : null,
            'whatsapp_url' => $whatsappUrl,
            'email_masked' => $emailMasked,
            'mobile_masked' => $mobileMasked,
            'joined_at' => $joinedAt,
            'profile_path' => $profilePath,
            'profile_url' => url($profilePath),
        ];
    }
}
