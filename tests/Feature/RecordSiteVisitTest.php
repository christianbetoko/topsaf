<?php

namespace Tests\Feature;

use App\Http\Middleware\RecordSiteVisit;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RecordSiteVisitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        (require database_path('migrations/2026_12_08_190000_create_site_visits_table.php'))->up();
    }

    public function test_it_aggregates_successful_public_html_page_views_by_date(): void
    {
        $this->sendRequest('GET', 'text/html', 'Mozilla/5.0', 200);
        $this->sendRequest('GET', 'text/html', 'Mozilla/5.0', 200);

        $this->assertDatabaseHas('site_visits', [
            'visit_date' => today()->toDateString(),
            'visits' => 2,
        ]);
    }

    public function test_it_ignores_non_html_failed_and_known_bot_requests(): void
    {
        $this->sendRequest('GET', 'application/json', 'Mozilla/5.0', 200);
        $this->sendRequest('POST', 'text/html', 'Mozilla/5.0', 200);
        $this->sendRequest('GET', 'text/html', 'Googlebot/2.1', 200);
        $this->sendRequest('GET', 'text/html', 'Mozilla/5.0', 404);

        $this->assertSame(0, SiteVisit::query()->sum('visits'));
    }

    private function sendRequest(string $method, string $accept, string $userAgent, int $status): void
    {
        $request = Request::create('/apropos', $method, [], [], [], [
            'HTTP_ACCEPT' => $accept,
            'HTTP_USER_AGENT' => $userAgent,
        ]);

        app(RecordSiteVisit::class)->handle(
            $request,
            fn () => new Response('', $status),
        );
    }
}
