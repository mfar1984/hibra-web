<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PartnerApplicationTest extends TestCase
{
    private function form(array $more = []): array
    {
        return $more + [
            'started' => Crypt::encryptString((string) (time() - 60)),
            'company' => 'Example Net', 'country' => 'Malaysia', 'contact_name' => 'Sam', 'email' => 'sam@example.test',
            'phone' => '+60 12-345 6789', 'activities' => ['resell'], 'sectors' => ['schools'], 'agree' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 240, 80),
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.portal.url' => 'https://portal.test', 'services.portal.key' => 'hk_test']);
    }

    public function test_page_opens_with_the_partner_address(): void
    {
        $this->get('/partner/apply')->assertOk()->assertSee('Become a HibraOS partner')->assertSee('partner@hibra.org')
            ->assertDontSee('ansartechnologies');
    }

    public function test_sends_the_form_to_the_portal_with_the_key(): void
    {
        Http::fake(['portal.test/*' => Http::response(['id' => 1], 201)]);
        $this->post('/partner/apply', $this->form())->assertRedirect('/partner/apply')->assertSessionHas('sent', 'Example Net');
        Http::assertSent(fn (Request $r) => $r->url() === 'https://portal.test/api/v1/partner-applications'
            && $r->hasHeader('Authorization', 'Bearer hk_test') && $r->isMultipart()
            && collect($r->data())->contains(fn ($p) => $p['name'] === 'activities[]' && $p['contents'] === 'resell')
            && collect($r->data())->contains(fn ($p) => $p['name'] === 'logo' && ($p['filename'] ?? '') === 'logo.png')
            && ! collect($r->data())->contains(fn ($p) => in_array($p['name'], ['agree', 'started'], true)));
    }

    public function test_says_so_when_the_portal_fails(): void
    {
        Http::fake(['portal.test/*' => Http::response([], 500)]);
        $this->post('/partner/apply', $this->form())->assertSessionHas('failed', true);
    }

    public function test_robots_are_ignored(): void
    {
        Http::fake();
        $this->post('/partner/apply', $this->form(['fax' => 'x']))->assertSessionHas('sent');
        $this->post('/partner/apply', $this->form(['started' => Crypt::encryptString((string) time())]))->assertSessionHas('sent');
        $this->post('/partner/apply', $this->form(['started' => 'junk']))->assertSessionHas('sent');
        Http::assertNothingSent();
    }

    public function test_checks_the_choices(): void
    {
        Http::fake();
        $this->post('/partner/apply', $this->form(['activities' => ['hacking'], 'agree' => null]))
            ->assertSessionHasErrors(['activities.0', 'agree']);
        Http::assertNothingSent();
    }

    public function test_the_logo_must_be_a_png_of_2_mb_or_less(): void
    {
        Http::fake();
        $this->post('/partner/apply', $this->form(['logo' => null]))->assertSessionHasErrors('logo');
        $this->post('/partner/apply', $this->form(['logo' => UploadedFile::fake()->image('logo.jpg', 240, 80)]))->assertSessionHasErrors('logo');
        $this->post('/partner/apply', $this->form(['logo' => UploadedFile::fake()->image('logo.png', 240, 80)->size(2100)]))->assertSessionHasErrors('logo');
        Http::assertNothingSent();
    }
}
