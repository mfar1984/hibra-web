@extends('layouts.app')

@section('title', 'HibraOS Partner Program: levels, benefits and requirements')
@section('description', 'The HibraOS Partner Program: what partners get, the four partner levels and what each one needs, and how to join.')

@section('content')
@include('partner.band', [
    'crumb' => 'Partner Program', 'title' => 'The HibraOS Partner Program',
    'lead' => 'Sell, install and look after HibraOS for schools, government offices and businesses near you. Every partner starts as Registered and moves up as the business grows.',
    'network' => true, 'gets' => config('partners.gets'),
])

<section class="apply-body">
    <div class="wrap">
        <div class="pp-head">
            <h2>Partner levels</h2>
            <p>A level rises with the licences a partner sells in a year, the staff who passed Training and the first-line support it gives its own customers. The partner team moves a partner up when it meets what the next level needs.</p>
        </div>
        <ol class="pp-levels">
            @foreach ($rows as $r)
                <li class="pp-level lv-{{ $r['level'] }}">
                    <div class="pp-level-top"><span class="pp-rung">{{ $loop->iteration }}</span><h3>{{ $r['name'] }}</h3></div>
                    <h4>What it needs</h4>
                    @if ($r['level'] === 'registered')
                        <p>An approved Partner Application.</p>
                    @elseif ($r['needs'])
                        <ul>@foreach ($r['needs'] as $n)<li>{{ ucfirst($n) }}</li>@endforeach</ul>
                    @else
                        <p>Set by the partner team. Ask at <a href="mailto:{{ config('site.emails.partner') }}">{{ config('site.emails.partner') }}</a>.</p>
                    @endif
                    <h4>What it gives</h4>
                    @if ($r['benefits'])
                        <ul>@foreach ($r['benefits'] as $b)<li>{{ $b }}</li>@endforeach</ul>
                    @elseif ($r['level'] === 'registered')
                        <ul><li>Partner login</li><li>Licence keys for your customers</li><li>The Marketing Kit</li><li>Training for your installers</li></ul>
                    @else
                        <p>Everything of the level below, and more as the partner team sets it.</p>
                    @endif
                </li>
            @endforeach
        </ol>

        <div class="pp-join">
            <div>
                <h2>How to join</h2>
                <ol class="apply-steps">
                    <li><b>Send the Partner Application</b>It goes straight to the HibraOS partner team.</li>
                    <li><b>We talk to you</b>By e-mail or phone, about your company and your customers.</li>
                    <li><b>You start as a Registered partner</b>With a partner login, the Marketing Kit and licence keys.</li>
                </ol>
            </div>
            <div class="pp-join-act">
                <a class="btn blue" href="{{ route('partner.apply') }}">Apply to become a partner</a>
                <p>Questions first? <a href="mailto:{{ config('site.emails.partner') }}">{{ config('site.emails.partner') }}</a> · <a href="tel:{{ config('site.manufacturer.phone_link') }}">{{ config('site.manufacturer.phone') }}</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
