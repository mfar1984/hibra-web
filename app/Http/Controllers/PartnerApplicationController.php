<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

// Partner > Partner Application. The form is passed on to the portal, which keeps it;
// this site stores nothing.
class PartnerApplicationController extends Controller
{
    public function show()
    {
        return view('partner.apply', ['started' => Crypt::encryptString((string) time()), 'ladder' => $this->ladder()]);
    }

    // The four partner levels, with what each gives and needs as the portal's admin set
    // them. Asked of the portal at most every ten minutes; without an answer the page
    // still shows the levels with plain wording.
    private function ladder(): array
    {
        $levels = Cache::get('partner-levels');
        if ($levels === null) {
            $levels = rescue(function () {
                $r = Http::withToken((string) config('services.portal.key'))->acceptJson()->timeout(3)
                    ->get(rtrim((string) config('services.portal.url'), '/').'/api/v1/partner-levels');

                return $r->successful() ? collect($r->json('levels', []))->keyBy('level')->all() : null;
            }, null, false);
            if ($levels !== null) {
                Cache::put('partner-levels', $levels, 600);
            }
        }
        $names = ['registered' => 'Registered', 'silver' => 'Silver', 'gold' => 'Gold', 'platinum' => 'Platinum'];
        $out = [];
        foreach ($names as $key => $name) {
            $l = $levels[$key] ?? null;
            if ($l && ! empty($l['benefits'])) {
                $text = implode(', ', $l['benefits']).'.';
            } elseif ($l && $key !== 'registered') {
                $n = $l['needs'] ?? [];
                $text = 'Needs '.collect([
                    ($n['licences_in_12_months'] ?? 0) > 0 ? $n['licences_in_12_months'].' licences sold in a year' : null,
                    ($n['trained_staff'] ?? 0) > 0 ? $n['trained_staff'].' staff who passed Training' : null,
                    ! empty($n['own_support']) ? 'your own first-line support' : null,
                ])->filter()->join(', ', ' and ').'.';
            } elseif ($key === 'registered') {
                $text = 'Partner login, licence keys and the Marketing Kit.';
            } else {
                $text = 'Reached with more licences sold, trained staff and your own support.';
            }
            $out[] = ['name' => $l['name'] ?? $name, 'text' => $text];
        }

        return $out;
    }

    public function store(Request $request)
    {
        // Robots fill the hidden field or send the form within seconds of opening it.
        if ($request->filled('fax') || ! $this->humanPace((string) $request->input('started'))) {
            return redirect()->route('partner.apply')->with('sent', true);
        }

        $d = $request->validate([
            'company' => 'required|string|max:160',
            'registration' => 'nullable|string|max:80',
            'country' => ['required', Rule::in(config('countries'))],
            'state' => 'nullable|string|max:80',
            'city' => 'nullable|string|max:80',
            'website' => 'nullable|url:http,https|max:200',
            'staff' => ['nullable', Rule::in(array_keys(config('partners.staff')))],
            'contact_name' => 'required|string|max:120',
            'position' => 'nullable|string|max:80',
            'email' => 'required|email:rfc|max:160',
            'phone' => 'required|string|max:40|regex:/^[0-9 +()\-]{6,}$/',
            'activities' => 'required|array|min:1',
            'activities.*' => Rule::in(array_keys(config('partners.activities'))),
            'sectors' => 'nullable|array',
            'sectors.*' => Rule::in(array_keys(config('partners.sectors'))),
            'message' => 'nullable|string|max:2000',
            'agree' => 'accepted',
        ], [
            'activities.required' => 'Choose at least one thing your company does.',
            'agree.accepted' => 'Please agree, so we can keep your details to reply.',
            'phone.regex' => 'Use digits, spaces, +, - and brackets only.',
        ], [
            'company' => 'company name', 'contact_name' => 'your name', 'email' => 'e-mail',
            'phone' => 'phone or WhatsApp', 'registration' => 'registration number', 'message' => 'message',
        ]);
        unset($d['agree']);

        try {
            $r = Http::withToken((string) config('services.portal.key'))->acceptJson()->timeout(10)
                ->post(rtrim(config('services.portal.url'), '/').'/api/v1/partner-applications', $d + ['ip' => $request->ip()]);
            $ok = $r->successful();
            if (! $ok) {
                Log::warning('Partner application not taken by the portal', ['status' => $r->status()]);
            }
        } catch (\Throwable $e) {
            Log::warning('Portal unreachable for a partner application', ['error' => $e->getMessage()]);
            $ok = false;
        }

        if (! $ok) {
            return back()->withInput()->with('failed', true);
        }

        return redirect()->route('partner.apply')->with('sent', $d['company']);
    }

    private function humanPace(string $token): bool
    {
        try {
            $t = (int) Crypt::decryptString($token);
        } catch (\Throwable) {
            return false;
        }

        return time() - $t >= 4 && time() - $t <= 86400;
    }
}
