<?php

namespace App\Http\Controllers;

use App\Http\Resources\OpportunityResource;
use App\Models\Company;
use App\Models\Opportunity;
use App\Support\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;

class PublicPageController extends Controller
{
    public function home(Request $request)
    {
        $locale = $request->is('fr', 'fr/*') ? 'fr' : 'en';
        // Tunisia first: roles in Tunisia, then roles open to people living there, newest first in each group.
        $recent = $this->recent()->limit(40)->get()->sortBy(fn ($role) => $this->tunisiaRank($role))->values()->take(12);
        $showcase = $recent->sortByDesc(fn ($role) => $this->knownFacts($role))->first();

        return Inertia::render('Welcome', [
            'locale' => $locale,
            'opportunities' => OpportunityResource::collection($recent->take(9)),
            'openCount' => Opportunity::available()->count(),
            // One real listing for the "details on every listing" band.
            'showcase' => $showcase ? new OpportunityResource($showcase) : null,
            'posts' => $this->posts($request, ['students', 'professionals', 'all']),
            'shortcuts' => $this->shortcuts(),
            'companies' => PublicCompanyController::cards(Company::listed()->whereHas('opportunities', fn ($query) => $query->available()))
                ->limit(8)->get()->map(fn ($company) => PublicCompanyController::card($company, $request)),
            'hiringCount' => Company::listed()->whereHas('opportunities', fn ($query) => $query->available())->count(),
            'faqs' => config('site.faq.'.$locale),
        ]);
    }

    private function tunisiaRank(Opportunity $role): int
    {
        if ($role->country_code === 'TN' || collect($role->locations ?: [])->contains(fn ($place) => ($place['country_code'] ?? null) === 'TN')) {
            return 0;
        }

        return $role->closedToTunisia() ? 2 : 1;
    }

    // How many of the facts the home page shows are known for this listing.
    private function knownFacts(Opportunity $role): int
    {
        return ($role->applicant_scope && $role->applicant_scope !== 'unknown' ? 2 : 0)
            + ($role->work_type && $role->work_type !== 'unknown' ? 1 : 0)
            + ($role->locations ? 1 : 0)
            + ($role->pay_min !== null || $role->pay_amount !== null ? 1 : 0)
            + (in_array($role->visa_sponsorship, ['yes', 'no'], true) ? 1 : 0)
            + (in_array($role->relocation, ['yes', 'no'], true) ? 1 : 0)
            + ($role->posted_at ? 1 : 0);
    }

    // Popular searches with live counts; empty ones are left out.
    private function shortcuts(): array
    {
        $shortcuts = [
            'tunisia' => ['country' => 'TN'],
            'internships' => ['category' => 'internships'],
            'pfe' => ['category' => 'internships', 'program_type' => 'pfe'],
            'graduate' => ['program_type' => 'graduate'],
            'jobs' => ['category' => 'jobs'],
            'remote' => ['work_type' => 'remote'],
        ];

        return collect($shortcuts)->map(fn ($filters, $key) => [
            'key' => $key,
            'path' => '/opportunities'.(isset($filters['category']) ? '/'.$filters['category'] : ''),
            'query' => Arr::query(Arr::except($filters, 'category')),
            'count' => Opportunity::available()->searchFilters($filters)->count(),
        ])->filter(fn ($shortcut) => $shortcut['count'] > 0)->values()->all();
    }

    private function posts(Request $request, array $audiences): array
    {
        return collect(Blog::all($request->is('fr', 'fr/*') ? 'fr' : 'en'))->whereIn('audience', $audiences)
            ->reject(fn ($post) => $post['draft'])->take(3)->map(fn ($post) => Blog::summary($post))->values()->all();
    }

    private function recent()
    {
        return Opportunity::available()->with('company.user', 'company.city', 'city', 'field', 'skills', 'sources.importSource', 'translations')->withCandidateState(request()->user())->orderByRaw('COALESCE(posted_at, first_seen_at, created_at) DESC')->orderByDesc('id');
    }
}
