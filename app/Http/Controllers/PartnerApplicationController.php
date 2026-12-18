<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        return view('partner.apply', ['started' => Crypt::encryptString((string) time()), 'ladder' => \App\Support\Portal::ladder()]);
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
            'logo' => 'required|file|mimes:png|mimetypes:image/png|max:2048|dimensions:min_width=64,min_height=64,max_width=6000,max_height=6000',
            'agree' => 'accepted',
        ], [
            'logo.required' => 'Choose your company logo as a PNG file.',
            'logo.mimes' => 'The logo must be a PNG file.', 'logo.mimetypes' => 'The logo must be a PNG file.',
            'logo.max' => 'The logo must be 2 MB or smaller.', 'logo.dimensions' => 'The logo must be at least 64 pixels wide and high.',
            'activities.required' => 'Choose at least one thing your company does.',
            'agree.accepted' => 'Please agree, so we can keep your details to reply.',
            'phone.regex' => 'Use digits, spaces, +, - and brackets only.',
        ], [
            'company' => 'company name', 'contact_name' => 'your name', 'email' => 'e-mail',
            'phone' => 'phone or WhatsApp', 'registration' => 'registration number', 'message' => 'message',
        ]);
        unset($d['agree'], $d['logo']);
        $logo = $request->file('logo');
        // Sent as a form with the logo attached; lists go as name[] parts.
        $parts = [];
        foreach ($d + ['ip' => $request->ip()] as $k => $v) {
            foreach (is_array($v) ? $v : [$v] as $one) {
                if ($one !== null) {
                    $parts[] = ['name' => is_array($v) ? $k.'[]' : $k, 'contents' => (string) $one];
                }
            }
        }

        try {
            $r = Http::withToken((string) config('services.portal.key'))->acceptJson()->timeout(20)
                ->attach('logo', file_get_contents($logo->getRealPath()), 'logo.png', ['Content-Type' => 'image/png'])
                ->post(rtrim(config('services.portal.url'), '/').'/api/v1/partner-applications', $parts);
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
