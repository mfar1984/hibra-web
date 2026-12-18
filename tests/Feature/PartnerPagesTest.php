<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PartnerPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.portal.url' => 'https://portal.test', 'services.portal.key' => 'hk_test']);
        Cache::flush();
    }

    private function partners(): array
    {
        return ['partners' => [
            ['name' => 'Gold Net Sdn Bhd', 'level' => 'gold', 'level_name' => 'Gold', 'country' => 'Malaysia', 'state' => 'Sarawak', 'city' => 'Sibu',
                'phone' => '+60 84-123 456', 'email' => 'hello@goldnet.test', 'website' => 'https://www.goldnet.test'],
            ['name' => 'Kedai Rangkaian', 'level' => 'registered', 'level_name' => 'Registered', 'country' => 'Malaysia', 'state' => 'Selangor', 'city' => 'Shah Alam',
                'phone' => null, 'email' => 'sales@kedai.test', 'website' => 'javascript:alert(1)'],
            ['name' => 'Jakarta Secure', 'level' => 'silver', 'level_name' => 'Silver', 'country' => 'Indonesia', 'state' => 'Jakarta', 'city' => 'Jakarta',
                'phone' => null, 'email' => null, 'website' => null],
        ]];
    }

    public function test_program_shows_the_levels_the_admin_set(): void
    {
        Http::fake(['portal.test/api/v1/partner-levels' => Http::response(['levels' => [
            ['level' => 'registered', 'name' => 'Registered', 'needs' => ['licences_in_12_months' => 0, 'trained_staff' => 0, 'own_support' => false], 'benefits' => []],
            ['level' => 'gold', 'name' => 'Gold', 'needs' => ['licences_in_12_months' => 25, 'trained_staff' => 3, 'own_support' => true], 'benefits' => ['A named contact in the partner team']],
        ]])]);
        $this->get('/partner/program')->assertOk()->assertSee('The HibraOS Partner Program')
            ->assertSee('25 licences sold in a year')->assertSee('3 staff who passed Training')->assertSee('A named contact in the partner team')
            ->assertSee('/partner/apply');
        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer hk_test'));
    }

    public function test_program_still_opens_without_the_portal_and_asks_again_next_time(): void
    {
        Http::fake(['portal.test/*' => Http::response('down', 500)]);
        $this->get('/partner/program')->assertOk()->assertSee('Registered')->assertSee('Platinum')->assertSee('Set by the partner team');
        $this->get('/partner/program')->assertOk();
        Http::assertSentCount(2);
    }

    public function test_program_keeps_an_answer_for_ten_minutes(): void
    {
        Http::fake(['portal.test/*' => Http::response(['levels' => []])]);
        $this->get('/partner/program')->assertOk();
        $this->get('/partner/program')->assertOk();
        Http::assertSentCount(1);
    }

    public function test_locator_lists_partners_and_filters_them(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $this->get('/partner/locator')->assertOk()->assertSee('Gold Net Sdn Bhd')->assertSee('Jakarta Secure')->assertSee('3 partners');
        $this->get('/partner/locator?country=Malaysia')->assertOk()->assertSee('Gold Net Sdn Bhd')->assertSee('Kedai Rangkaian')->assertDontSee('Jakarta Secure');
        $this->get('/partner/locator?country=Malaysia&state=Sarawak')->assertOk()->assertSee('Gold Net Sdn Bhd')->assertDontSee('Kedai Rangkaian')
            ->assertSee('1 partner in Sarawak, Malaysia');
        $this->get('/partner/locator?q=shah')->assertOk()->assertSee('Kedai Rangkaian')->assertDontSee('Gold Net Sdn Bhd');
    }

    public function test_locator_never_links_a_website_that_is_not_http(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $this->get('/partner/locator')->assertOk()->assertDontSee('javascript:alert', false)->assertSee('goldnet.test');
    }

    public function test_locator_without_matches_points_to_sales(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $this->get('/partner/locator?q=nothing-here')->assertOk()->assertSee('No partner matches your search')->assertSee('sales@hibra.org');
    }

    public function test_locator_without_the_portal_points_to_sales(): void
    {
        Http::fake(['portal.test/*' => Http::response('down', 503)]);
        $this->get('/partner/locator')->assertOk()->assertSee('cannot be shown just now')->assertSee('sales@hibra.org');
    }

    public function test_kit_and_training_point_to_the_partner_login(): void
    {
        config(['site.portal_login' => 'https://portal.test/sign-in']);
        $this->get('/partner/kit')->assertOk()->assertSee('The HibraOS Marketing Kit')->assertSee('https://portal.test/sign-in');
        $this->get('/partner/training')->assertOk()->assertSee('HibraOS Training')->assertSee('https://portal.test/sign-in');
    }

    public function test_the_partner_menu_links_to_every_page(): void
    {
        Http::fake(['portal.test/*' => Http::response(['levels' => []])]);
        $this->get('/')->assertOk()->assertSee('/partner/program')->assertSee('/partner/locator')->assertSee('/partner/kit')
            ->assertSee('/partner/training')->assertSee('portal.hibra.org/sign-in');
    }
}
