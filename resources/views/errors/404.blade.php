@extends('layouts.app')

@section('title', 'Page not found: HibraOS')
@section('robots', 'noindex')

@section('content')
    {{-- A page that does not exist: say so plainly and offer the ways on. --}}
    <section class="lost">
        <div class="wrap lost-in">
            <svg class="lost-mark" viewBox="5 11.5 190 184" aria-hidden="true"><use href="#mark"/></svg>
            <p class="code">404</p>
            <h1>This page does not exist</h1>
            <p>The address may be mistyped, or the page has moved. Everything on the site is in the menu above.</p>
            <div class="lost-acts">
                <a class="btn blue" href="{{ url('/') }}">Go to the home page</a>
            </div>
        </div>
    </section>
@endsection
