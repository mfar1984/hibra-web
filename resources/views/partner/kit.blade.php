@extends('layouts.app')

@section('title', 'HibraOS Marketing Kit for partners')
@section('description', 'The HibraOS Marketing Kit: logos, brochures, datasheets and slides for partners, downloaded from the partner login.')

@section('content')
@php($items = [
    ['kit', 'Logos', 'The HibraOS logo in colour, white and dark, for print and screens, with the rules for using it beside your own.'],
    ['notes', 'Brochures', 'Brochures for schools, government offices and businesses, with room for your company name and contact details.'],
    ['sheet', 'Datasheets', 'One page for each HibraOS model: what it does, its ports and how fast it runs.'],
    ['slides', 'Slides', 'A presentation to show customers what HibraOS does, ready for your name and logo.'],
])
@include('partner.band', [
    'crumb' => 'Marketing Kit', 'title' => 'The HibraOS Marketing Kit',
    'lead' => 'Everything a partner needs to show customers HibraOS under the partner’s own name.',
])

<section class="apply-body">
    <div class="wrap">
        <ul class="pp-cards">
            @foreach ($items as [$icon, $t, $text])
                <li><i>@include('partner.icon', ['name' => $icon])</i><h3>{{ $t }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ul>
        <div class="pp-join">
            <div>
                <h2>Download it from the partner login</h2>
                <p class="pp-say">The Marketing Kit is for HibraOS partners. Sign in to the partner portal to download the newest files; each one is kept up to date with the product.</p>
            </div>
            <div class="pp-join-act">
                <a class="btn blue" href="{{ config('site.portal_login') }}">Sign in to the partner portal</a>
                <p>Not a partner yet? <a href="{{ route('partner.apply') }}">Become a partner</a> · <a href="mailto:{{ config('site.emails.marketing') }}">{{ config('site.emails.marketing') }}</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
