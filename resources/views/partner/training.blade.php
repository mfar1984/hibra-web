@extends('layouts.app')

@section('title', 'HibraOS Training for partner installers')
@section('description', 'HibraOS Training for partners: setting up HibraOS, rules, VPN and looking after customers’ firewalls.')

@section('content')
@php($topics = [
    ['cap', 'Setting up HibraOS', 'Installing HibraOS, the first setup, internet lines, local networks and updates.'],
    ['shield', 'Rules and protection', 'Firewall rules, web and application filtering, threat protection and reading the logs.'],
    ['lock', 'VPN', 'Connecting branches and people working from home with WireGuard, OpenVPN and IPsec.'],
    ['login', 'Looking after customers', 'Backups, monitoring, alerts and putting things right when something goes wrong.'],
])
@include('partner.band', [
    'crumb' => 'Training', 'title' => 'HibraOS Training',
    'lead' => 'Courses for the installers at HibraOS partners, so every firewall they set up is done well.',
])

<section class="apply-body">
    <div class="wrap">
        <div class="pp-head"><h2>What the courses cover</h2></div>
        <ul class="pp-cards">
            @foreach ($topics as [$icon, $t, $text])
                <li><i>@include('partner.icon', ['name' => $icon])</i><h3>{{ $t }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ul>
        <div class="pp-join">
            <div>
                <h2>How your staff join</h2>
                <ol class="apply-steps">
                    <li><b>Become a partner</b>Training is for the staff of HibraOS partners.</li>
                    <li><b>Ask for a place</b>From the partner login, or by writing to the partner team.</li>
                    <li><b>Pass the course</b>Staff who pass count towards your <a href="{{ route('partner.program') }}">partner level</a>.</li>
                </ol>
            </div>
            <div class="pp-join-act">
                <a class="btn blue" href="{{ config('site.portal_login') }}">Sign in to the partner portal</a>
                <p>Not a partner yet? <a href="{{ route('partner.apply') }}">Become a partner</a> · <a href="mailto:{{ config('site.emails.partner') }}">{{ config('site.emails.partner') }}</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
