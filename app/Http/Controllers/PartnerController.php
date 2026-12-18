<?php

namespace App\Http\Controllers;

use App\Support\Portal;
use Illuminate\Http\Request;

// The Partner pages of hibra.org. Levels and listed partners come from the portal;
// this site keeps nothing of its own.
class PartnerController extends Controller
{
    public function program()
    {
        $levels = Portal::levels();
        $rows = [];
        foreach (Portal::LEVELS as $key => $name) {
            $l = $levels[$key] ?? null;
            $rows[] = [
                'level' => $key,
                'name' => $l['name'] ?? $name,
                'needs' => $l ? Portal::needs($l) : [],
                'benefits' => $l['benefits'] ?? [],
                'set' => $l !== null,
            ];
        }

        return view('partner.program', ['rows' => $rows, 'answered' => $levels !== null]);
    }

    public function locator(Request $request)
    {
        $all = Portal::partners();
        $country = trim((string) $request->query('country', ''));
        $state = trim((string) $request->query('state', ''));
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $list = collect($all ?? []);
        $countries = $list->pluck('country')->filter()->unique()->sort()->values();
        $states = $list->when($country !== '', fn ($c) => $c->where('country', $country))->pluck('state')->filter()->unique()->sort()->values();
        $shown = $list
            ->when($country !== '', fn ($c) => $c->where('country', $country))
            ->when($state !== '', fn ($c) => $c->where('state', $state))
            ->when($q !== '', fn ($c) => $c->filter(fn ($p) => str_contains(mb_strtolower(($p['name'] ?? '').' '.($p['city'] ?? '')), mb_strtolower($q))))
            ->values();

        return view('partner.locator', [
            'answered' => $all !== null, 'partners' => $shown, 'total' => $list->count(),
            'countries' => $countries, 'states' => $states, 'country' => $country, 'state' => $state, 'q' => $q,
        ]);
    }
}
