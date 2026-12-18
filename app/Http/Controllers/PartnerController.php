<?php

namespace App\Http\Controllers;

use App\Support\Places;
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

    // The Partner Locator: a map and the partners below it, in one card. It opens on the
    // visitor's own country (Cloudflare's CF-IPCountry); Region, Country, Type and Level narrow
    // it. Without JavaScript the same choices work as a form; with it, the page changes at once.
    public function locator(Request $request)
    {
        $all = Portal::partners();
        $places = Places::all();
        $visitor = Places::byCode($request->header('CF-IPCountry'));

        $country = (string) $request->query('country', '');
        $country = isset($places['countries'][$country]) ? $country : '';
        $region = (string) $request->query('region', '');
        $region = in_array($region, $places['regions'], true) ? $region : '';
        if (! $request->has('region') && ! $request->has('country') && $visitor) {
            [$country, $region] = [$visitor, Places::region($visitor)];
        }
        if ($country !== '') {
            $region = Places::region($country) ?? $region;
        }
        $state = $country !== '' ? trim(mb_substr((string) $request->query('state', ''), 0, 80)) : '';

        $typeKeys = array_keys(config('partners.types'));
        $types = $request->has('type') ? array_values(array_intersect($typeKeys, (array) $request->query('type'))) : $typeKeys;
        $levelKeys = array_keys(Portal::LEVELS);
        $levels = $request->has('level') ? array_values(array_intersect($levelKeys, (array) $request->query('level'))) : $levelKeys;

        $levelNames = collect(Portal::levels() ?? [])->map(fn ($l) => $l['name'] ?? null)->filter()->all() + Portal::LEVELS;
        $list = collect($all ?? [])->values()->map(fn ($p, $i) => $p + ['i' => $i, 'region' => Places::region($p['country'] ?? null)]);
        $matches = fn ($p) => ($region === '' || $p['region'] === $region)
            && ($country === '' || ($p['country'] ?? '') === $country)
            && ($state === '' || strcasecmp($p['state'] ?? '', $state) === 0 || strcasecmp($p['city'] ?? '', $state) === 0)
            && in_array($p['level'] ?? 'registered', $levels, true)
            && (count($types) === count($typeKeys) || array_intersect($types, $p['activities'] ?? []));
        $shown = $list->filter($matches);

        $where = $country !== '' ? ($state !== '' ? $state.', ' : '').($places['countries'][$country]['label'] ?? $country) : ($region !== '' ? $region : 'the world');
        $countriesShown = $shown->pluck('country')->unique()->count();

        return view('partner.locator', [
            'answered' => $all !== null, 'partners' => $list, 'shown' => $shown->pluck('i')->all(), 'where' => $where,
            'count' => $shown->count(), 'countriesShown' => $countriesShown,
            'places' => $places, 'visitor' => $visitor, 'region' => $region, 'country' => $country, 'state' => $state,
            'typesOn' => $types, 'levels' => $levels, 'levelNames' => array_intersect_key($levelNames, Portal::LEVELS),
            'moreOpen' => $request->has('type') || $request->has('level'),
        ]);
    }
}
