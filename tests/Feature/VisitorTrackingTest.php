<?php

namespace Tests\Feature;

use App\Models\PageVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_same_ip_is_only_counted_once_per_day(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('home'))->assertOk();

        $this->assertDatabaseCount('page_visits', 1);
        $this->assertSame(1, PageVisit::query()
            ->whereDate('visited_on', now()->timezone(config('site.visitor_timezone'))->toDateString())
            ->count());
    }

    public function test_authenticated_users_browsing_the_landing_page_are_counted_once_per_day(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('home'))->assertOk();
        $this->get(route('home'))->assertOk();

        $this->assertDatabaseCount('page_visits', 1);
    }

    public function test_the_same_ip_is_counted_again_on_another_day(): void
    {
        $this->travelTo(now()->timezone(config('site.visitor_timezone'))->subDay());
        $this->get(route('home'))->assertOk();

        $this->travelBack();
        $this->get(route('home'))->assertOk();

        $this->assertDatabaseCount('page_visits', 2);
    }

    public function test_the_dashboard_shows_today_month_and_year_visitor_totals(): void
    {
        $today = now()->timezone(config('site.visitor_timezone'))->startOfDay();
        $monthDate = $today->isSameDay($today->copy()->startOfMonth())
            ? $today->copy()->endOfMonth()
            : $today->copy()->startOfMonth();
        $yearDate = $today->isSameDay($today->copy()->startOfYear())
            ? $today->copy()->endOfYear()
            : $today->copy()->startOfYear();

        $this->recordVisit('today', $today);
        $this->recordVisit('this-month', $monthDate);
        $this->recordVisit('this-year', $yearDate);
        $this->recordVisit('last-year', $today->copy()->subYear()->startOfYear());

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Visitor overview')
            ->assertSee('Total visitors')
            ->assertSee('Today')
            ->assertSee('This month')
            ->assertSee('This year')
            ->assertViewHas('visitors', fn (array $visitors) => $visitors['total'] === 4
                && $visitors['today'] === 1
                && $visitors['month'] === 2
                && $visitors['year'] === 3);
    }

    public function test_the_dashboard_shows_total_unique_visitors(): void
    {
        $today = now()->timezone(config('site.visitor_timezone'))->startOfDay();

        $this->recordVisit('returning', $today);
        $this->recordVisit('returning', $today->copy()->subDay());
        $this->recordVisit('new', $today);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total visitors')
            ->assertSee('All-time unique visitors')
            ->assertViewHas('visitors', fn (array $visitors) => $visitors['total'] === 2);
    }

    private function recordVisit(string $key, mixed $date): void
    {
        PageVisit::create([
            'visitor_hash' => hash('sha256', $key),
            'visited_on' => $date->toDateString(),
        ]);
    }
}
