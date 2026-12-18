@extends('layouts.app')

@section('title', 'HibraOS Partner Locator: find a partner near you')
@section('description', 'Find a HibraOS partner near you to sell, install and look after your firewall.')

@section('content')
@php($sales = config('site.emails.sales'))
@include('partner.band', [
    'crumb' => 'Partner Locator', 'title' => 'Find a HibraOS partner',
    'lead' => 'Partners sell, install and look after HibraOS firewalls. Choose your country and state to find one near you.',
])

<section class="apply-body">
    <div class="wrap">
        <form class="pl-filter" method="get" action="{{ route('partner.locator') }}">
            <label>Country
                <select name="country" data-submit>
                    <option value="">Every country</option>
                    @foreach ($countries as $c)<option @selected($country === $c)>{{ $c }}</option>@endforeach
                </select>
            </label>
            <label>State
                <select name="state" data-submit @disabled($states->isEmpty())>
                    <option value="">Every state</option>
                    @foreach ($states as $s)<option @selected($state === $s)>{{ $s }}</option>@endforeach
                </select>
            </label>
            <label class="pl-q">Name or city
                <input type="search" name="q" value="{{ $q }}" maxlength="80" placeholder="Search partners">
            </label>
            <button class="btn blue">Search</button>
        </form>

        @if (! $answered)
            <div class="pl-empty">
                <h2>The partner list cannot be shown just now</h2>
                <p>Please try again in a moment, or write to <a href="mailto:{{ $sales }}">{{ $sales }}</a> and we will put you in touch with a partner near you.</p>
            </div>
        @elseif ($partners->isEmpty())
            <div class="pl-empty">
                <h2>{{ $total ? 'No partner matches your search' : 'No partners are listed yet' }}</h2>
                <p>Write to <a href="mailto:{{ $sales }}">{{ $sales }}</a> and we will put you in touch with a partner who covers your area. Does your company sell and install networks? <a href="{{ route('partner.apply') }}">Become a partner</a>.</p>
            </div>
        @else
            <p class="pl-count">{{ $partners->count() }} {{ $partners->count() === 1 ? 'partner' : 'partners' }}{{ $country !== '' ? ' in '.($state !== '' ? $state.', ' : '').$country : '' }}</p>
            <ul class="pl-list">
                @foreach ($partners as $p)
                    <li class="pl-card">
                        <div class="pl-top"><h3>{{ $p['name'] }}</h3><span class="pl-lv lv-{{ $p['level'] }}">{{ $p['level_name'] ?? ucfirst($p['level']) }}</span></div>
                        <p class="pl-where"><i>@include('partner.icon', ['name' => 'map'])</i>{{ collect([$p['city'] ?? null, $p['state'] ?? null, $p['country'] ?? null])->filter()->join(', ') ?: 'Place not given' }}</p>
                        <div class="pl-links">
                            @if (! empty($p['phone']))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $p['phone']) }}"><i>@include('partner.icon', ['name' => 'phone'])</i>{{ $p['phone'] }}</a>@endif
                            @if (! empty($p['email']))<a href="mailto:{{ $p['email'] }}"><i>@include('partner.icon', ['name' => 'mail'])</i>{{ $p['email'] }}</a>@endif
                            @if (! empty($p['website']) && preg_match('#^https?://#i', $p['website']))<a href="{{ $p['website'] }}" rel="noopener nofollow" target="_blank"><i>@include('partner.icon', ['name' => 'globe'])</i>{{ preg_replace('#^https?://(www\.)?#i', '', rtrim($p['website'], '/')) }}</a>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
@endsection
