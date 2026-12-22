<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ThreatMapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.portal.url' => 'https://portal.test', 'services.portal.key' => 'hk_test']);
        Cache::flush();
    }

    public function test_the_map_shows_what_the_portal_gives(): void
    {
        Http::fake(['portal.test/api/v1/threat-map' => Http::response(['map' => [
            'days' => 7, 'hits' => 12345, 'hits_today' => 678, 'sources' => 90, 'firewalls' => 3,
            'countries' => [['key' => 'CN', 'hits' => 9000, 'sources' => 50], ['key' => '??', 'hits' => 10, 'sources' => 1]],
            'kinds' => [['key' => 'scan', 'hits' => 8000, 'sources' => 40], ['key' => 'bruteforce', 'hits' => 4345, 'sources' => 50]],
            'ports' => [['key' => '22', 'hits' => 7000, 'sources' => 30]],
            'targets' => [['key' => 'MY', 'hits' => 9010, 'sources' => 51]],
            'flows' => [['from' => 'CN', 'to' => 'MY', 'hits' => 9000], ['from' => '??', 'to' => 'MY', 'hits' => 10]],
            'recent' => [['at' => now()->subMinutes(5)->toIso8601String(), 'country' => 'CN', 'kind' => 'scan', 'port' => 22, 'hits' => 40, 'source' => '8.8.x.x']],
        ]])]);
        $this->get('/threat-map')->assertOk()->assertSee('12,345')->assertSee('678')->assertSee('China')->assertSee('Unknown')
            ->assertSee('Port scan')->assertSee('Password guessing')->assertSee('22  SSH')->assertSee('Port scan, port 22')
            ->assertSee('"f":"CN","t":"MY"', false)->assertSee('Where they were stopped')->assertSee('Malaysia')->assertDontSee('8.8.x.x');
        $this->get('/')->assertOk()->assertSee('/threat-map');
    }

    public function test_the_map_says_so_when_there_is_nothing_or_no_answer(): void
    {
        Http::fake(['portal.test/api/v1/threat-map' => Http::response(['map' => ['hits' => 0, 'hits_today' => 0, 'sources' => 0, 'countries' => [], 'kinds' => [], 'ports' => [], 'recent' => []]])]);
        $this->get('/threat-map')->assertOk()->assertSee('No attacks were reported in the last seven days.');
    }

    public function test_the_map_says_so_when_the_portal_does_not_answer(): void
    {
        Http::fake(['portal.test/api/v1/threat-map' => Http::response('', 500)]);
        $this->get('/threat-map')->assertOk()->assertSee('could not be read just now');
    }
}
