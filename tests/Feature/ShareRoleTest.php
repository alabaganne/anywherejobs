<?php

namespace Tests\Feature;

use App\Importing\OpportunityImporter;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ShareRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Tests\Fixtures\DemoSeeder::class);
        Queue::fake();
    }

    private function candidate(): User
    {
        return User::where('email', 'student@example.com')->firstOrFail();
    }

    private function role(array $data = []): array
    {
        return [
            'company_name' => 'Atlas Studio',
            'company_website' => 'https://www.atlas-studio.example',
            'application_url' => 'https://atlas-studio.example/jobs/frontend',
            'title' => 'Frontend developer',
            'description' => 'Build the screens of our booking app with Vue and Tailwind.',
            'kind' => 'job',
            'country_code' => 'TN',
            'work_type' => 'onsite',
            ...$data,
        ];
    }

    public function test_a_candidate_can_share_a_role_that_goes_online_right_away(): void
    {
        $user = $this->candidate();
        $this->actingAs($user)->get(route('opportunities.create'))->assertOk();

        $this->actingAs($user)->post(route('opportunities.store'), $this->role())->assertSessionHasNoErrors();

        $role = Opportunity::where('title', 'Frontend developer')->firstOrFail();
        $this->assertSame('published', $role->publication_status);
        $this->assertSame('external', $role->application_mode);
        $this->assertSame('native', $role->origin);
        $this->assertSame($user->id, $role->posted_by_id);
        $this->assertSame('Atlas Studio', $role->company->name);
        $this->assertSame('atlas-studio.example', $role->company->domain);
        $this->assertNull($role->company->user_id ?? null);

        $this->actingAs($user)->get(route('opportunities.edit', $role))->assertOk();
        $this->actingAs($user)->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('shared_roles.0.id', $role->id)->where('shared_roles.0.shared_by_me', true));
    }

    public function test_sharing_reuses_a_company_with_the_same_name(): void
    {
        $company = Company::create(['name' => 'Atlas Studio', 'country_code' => 'TN']);

        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['company_name' => 'atlas studio', 'company_website' => null]))
            ->assertSessionHasNoErrors();

        $this->assertSame($company->id, Opportunity::where('title', 'Frontend developer')->value('company_id'));
    }

    public function test_a_shared_role_needs_a_company_and_a_link_to_apply(): void
    {
        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['company_name' => '', 'application_url' => '']))
            ->assertSessionHasErrors(['company_name', 'application_url']);
    }

    public function test_roles_people_in_tunisia_cannot_take_are_refused(): void
    {
        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['country_code' => 'FR']))
            ->assertSessionHasErrors('country_code');
        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['country_code' => 'US', 'work_type' => 'remote', 'applicant_scope' => 'listed', 'eligible_countries' => ['US']]))
            ->assertSessionHasErrors('country_code');

        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['title' => 'Remote developer', 'country_code' => 'FR', 'work_type' => 'remote', 'applicant_scope' => 'anywhere']))
            ->assertSessionHasNoErrors();
        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role(['title' => 'Developer in Berlin', 'country_code' => 'DE', 'visa_sponsorship' => 'yes']))
            ->assertSessionHasNoErrors();
    }

    public function test_only_the_person_who_shared_a_role_can_edit_it(): void
    {
        $this->actingAs($this->candidate())->post(route('opportunities.store'), $this->role());
        $role = Opportunity::where('title', 'Frontend developer')->firstOrFail();
        $other = User::where('email', 'professional@example.com')->firstOrFail();

        $this->actingAs($other)->get(route('opportunities.edit', $role))->assertForbidden();
        $this->actingAs($this->candidate())->post(route('opportunities.update', $role), ['_method' => 'put', ...$this->role(['title' => 'Senior frontend developer'])])
            ->assertSessionHasNoErrors();
        $this->assertSame('Senior frontend developer', $role->fresh()->title);
    }

    public function test_the_made_up_market_data_seeds_roles_people_in_tunisia_can_take(): void
    {
        $this->seed(\Database\Seeders\TunisiaMarketSeeder::class);
        $this->seed(\Database\Seeders\TunisiaMarketSeeder::class);

        $roles = Opportunity::where('description', 'like', '%Made-up role for the local demo%')->get();
        $this->assertCount(25, $roles);
        $this->assertFalse($roles->contains->closedToTunisia());
        $this->assertSame(10, $roles->where('application_mode', 'external')->whereNotNull('posted_by_id')->count());
    }

    public function test_imports_reject_roles_people_in_tunisia_cannot_take(): void
    {
        $this->assertTrue(OpportunityImporter::closedToTunisia(['country_code' => 'US', 'work_type' => 'onsite', 'applicant_scope' => 'local']));
        $this->assertTrue(OpportunityImporter::closedToTunisia(['work_type' => 'remote', 'remote_eligibility' => 'restricted']));
        $this->assertFalse(OpportunityImporter::closedToTunisia(['country_code' => 'TN', 'work_type' => 'onsite']));
        $this->assertFalse(OpportunityImporter::closedToTunisia(['country_code' => 'DE', 'relocation' => 'yes']));
    }
}
