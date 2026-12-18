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
                'phone' => '+60 84-123 456', 'email' => 'hello@goldnet.test', 'website' => 'https://www.goldnet.test', 'activities' => ['resell', 'install'],
                'logo' => 'https://portal.test/api/v1/partners/1/logo?v=abc', 'lat' => 2.29, 'lon' => 111.83],
            ['name' => 'Kedai Rangkaian', 'level' => 'registered', 'level_name' => 'Registered', 'country' => 'Malaysia', 'state' => 'Selangor', 'city' => 'Shah Alam',
                'phone' => null, 'email' => 'sales@kedai.test', 'website' => 'javascript:alert(1)', 'activities' => ['isp']],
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

    // The cards shown, by name: every partner is on the page, the others carry "hidden".
    private function visible(string $html): array
    {
        preg_match_all('/<li class="pl-card" data-i="\d+"\s*>.*?<h4>(.*?)<\/h4>/s', $html, $m);

        return $m[1];
    }

    public function test_locator_opens_on_the_visitors_country(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $r = $this->get('/partner/locator', ['CF-IPCountry' => 'MY'])->assertOk()->assertSee('Partners in <span data-where>Malaysia</span>', false)
            ->assertSee('Malaysia, based on where you are')->assertSee('2 partners in Malaysia');
        $this->assertSame(['Gold Net Sdn Bhd', 'Kedai Rangkaian'], $this->visible($r->getContent()));
        $r->assertSee('<option selected>Asia Pacific</option>', false)->assertSee('Malaysia (2)');

        // No country known: the whole world.
        $r = $this->get('/partner/locator')->assertOk()->assertSee('3 partners in 2 countries');
        $this->assertCount(3, $this->visible($r->getContent()));
    }

    public function test_locator_filters_by_region_country_state_type_and_level(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $names = fn ($q) => $this->visible($this->get('/partner/locator?'.$q, ['CF-IPCountry' => 'MY'])->assertOk()->getContent());
        $this->assertSame(['Gold Net Sdn Bhd', 'Kedai Rangkaian', 'Jakarta Secure'], $names('region=Asia+Pacific'));
        $this->assertSame([], $names('region=Europe'));
        $this->assertSame(['Jakarta Secure'], $names('country=Indonesia'));
        $this->assertSame(['Gold Net Sdn Bhd'], $names('country=Malaysia&state=Sarawak'));
        $this->assertSame(['Kedai Rangkaian'], $names('region=&type[]=isp'));
        $this->assertSame(['Gold Net Sdn Bhd', 'Jakarta Secure'], $names('region=&level[]=gold&level[]=silver'));
        $this->get('/partner/locator?region=Europe')->assertSee('No partner in <span data-none-where>Europe</span> yet', false)->assertSee('sales@hibra.org');
        // Every country of a region is in the list, with or without partners.
        $this->get('/partner/locator?region=Europe')->assertSee('>Germany</option>', false)->assertSee('All countries in Europe');
    }

    public function test_locator_shows_logos_and_never_links_a_website_that_is_not_http(): void
    {
        Http::fake(['portal.test/api/v1/partners' => Http::response($this->partners())]);
        $this->get('/partner/locator?region=')->assertOk()->assertDontSee('javascript:alert', false)->assertSee('goldnet.test')
            ->assertSee('<img src="https://portal.test/api/v1/partners/1/logo?v=abc"', false)->assertSee('<b>KR</b>', false)
            ->assertSee('Reseller · Installer')->assertSee('"lat":2.29', false);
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
