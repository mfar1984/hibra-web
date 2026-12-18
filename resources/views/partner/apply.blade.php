@extends('layouts.app')

@section('title', 'Become a HibraOS partner: Partner Application')
@section('description', 'Apply to become a HibraOS partner: sell, install and look after HibraOS firewalls for schools, government offices and businesses.')

@section('content')
@php
    $mail = config('site.emails.partner');
    $phone = config('site.manufacturer.phone');
    $ticks = fn ($name, $choices, $picked) => collect($choices)->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'on' => in_array($key, (array) $picked, true)]);
@endphp
@php
    $sales = config('site.emails.sales');
    $gets = config('partners.gets');
@endphp
{{-- A navy band under a clear header, as on Home: what partners get. Below, the form and
     a side column, both on the header's edges. What is sent goes to the portal's
     Partners > Applications; this site keeps nothing. --}}
<section class="hero apply-band">
    <div class="wrap">
        <p class="crumbs">Partner / Partner Application</p>
        <h1>Become a HibraOS partner</h1>
        <p class="lead">For companies that sell, install and look after networks for schools, government offices and businesses.</p>
        @include('partner.network')
        <ul class="apply-gets">
            @foreach ($gets as [$icon, $title, $text])
                <li><i>@include('partner.icon', ['name' => $icon])</i><div><b>{{ $title }}</b><span>{{ $text }}</span></div></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="apply-body">
  <div class="wrap apply-grid">
    <div class="apply-form">
        @if (session('sent'))
            <div class="sent" role="status">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7 12.5l3.2 3.2L17 9"/></svg>
                <h2>Thank you, your application is with us</h2>
                <p>The partner team will read it and reply by e-mail or phone. If you need to add anything, write to <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</p>
                <a class="btn blue" href="{{ url('/') }}">Back to the home page</a>
            </div>
        @else
        <h2>Partner Application</h2>
        <p class="lead-in">It takes about five minutes. Fields marked optional can be left empty.</p>

        @if (session('failed'))
            <div class="notice bad" role="alert">We could not send your application just now. Please try again in a moment, or e-mail it to <a href="mailto:{{ $mail }}">{{ $mail }}</a>.</div>
        @elseif ($errors->any())
            <div class="notice bad" role="alert">Please check the {{ $errors->count() === 1 ? 'field' : $errors->count().' fields' }} marked below.</div>
        @endif

        <form method="post" action="{{ route('partner.apply') }}" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="started" value="{{ $started }}">
            <div class="trap" aria-hidden="true"><label>Fax <input type="text" name="fax" tabindex="-1" autocomplete="off"></label></div>

            <h3 class="apply-sec"><span>1</span>Your company</h3>
            <div class="f">
                @include('partner.field', ['name' => 'company', 'label' => 'Company name', 'auto' => 'organization', 'required' => true])
                @include('partner.field', ['name' => 'registration', 'label' => 'Registration number', 'optional' => true])
                <div class="@error('country') has-err @enderror">
                    <label for="country">Country</label>
                    <select id="country" name="country" autocomplete="country-name" required>
                        @foreach (config('countries') as $c)<option @selected(old('country', 'Malaysia') === $c)>{{ $c }}</option>@endforeach
                    </select>
                    @error('country')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="two">
                    @include('partner.field', ['name' => 'state', 'label' => 'State', 'auto' => 'address-level1', 'optional' => true])
                    @include('partner.field', ['name' => 'city', 'label' => 'City', 'auto' => 'address-level2', 'optional' => true])
                </div>
                @include('partner.field', ['name' => 'website', 'label' => 'Website', 'type' => 'url', 'auto' => 'url', 'optional' => true, 'placeholder' => 'https://'])
                <div class="logo-pick @error('logo') has-err @enderror">
                    <label for="logo">Company logo <small>PNG, up to 2 MB</small></label>
                    <label class="logo-drop" for="logo">
                        <span class="logo-prev" aria-hidden="true"><img alt="" hidden></span>
                        <span class="logo-txt"><b>Choose a PNG file</b><span>Shown beside your company in the Partner Locator once you are approved. A wide logo on a clear background looks best.</span></span>
                    </label>
                    <input id="logo" name="logo" type="file" accept="image/png" required aria-required="true" @error('logo') aria-invalid="true" aria-describedby="logo-err" @enderror>
                    @error('logo')<p class="err" id="logo-err">{{ $message }}</p>@enderror
                    @if ($errors->any() && ! $errors->has('logo'))<p class="hint">Please choose the logo again; files are not kept when the form comes back.</p>@endif
                </div>
                <div>
                    <label for="staff">Staff who install networks <small>optional</small></label>
                    <select id="staff" name="staff">
                        <option value="">Choose</option>
                        @foreach (config('partners.staff') as $k => $l)<option value="{{ $k }}" @selected(old('staff') === $k)>{{ $l }}</option>@endforeach
                    </select>
                </div>
            </div>

            <h3 class="apply-sec"><span>2</span>Who we talk to</h3>
            <div class="f">
                @include('partner.field', ['name' => 'contact_name', 'label' => 'Your name', 'auto' => 'name', 'required' => true])
                @include('partner.field', ['name' => 'position', 'label' => 'Position', 'auto' => 'organization-title', 'optional' => true])
                @include('partner.field', ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'auto' => 'email', 'required' => true])
                @include('partner.field', ['name' => 'phone', 'label' => 'Phone or WhatsApp', 'type' => 'tel', 'auto' => 'tel', 'required' => true, 'placeholder' => '+60 12-345 6789'])
            </div>

            <h3 class="apply-sec"><span>3</span>What you do</h3>
            <div class="f">
                <fieldset class="full ticks-row five @error('activities') has-err @enderror">
                    <legend>What you do <small>choose all that fit</small></legend>
                    <div class="choices">
                        @foreach ($ticks('activities', config('partners.activities'), old('activities', [])) as $t)
                            <label class="ck"><input type="checkbox" name="activities[]" value="{{ $t['key'] }}" @checked($t['on'])><i></i>{{ $t['label'] }}</label>
                        @endforeach
                    </div>
                    @error('activities')<p class="err">{{ $message }}</p>@enderror
                </fieldset>
                <fieldset class="full ticks-row six">
                    <legend>Who your customers are <small>optional</small></legend>
                    <div class="choices">
                        @foreach ($ticks('sectors', config('partners.sectors'), old('sectors', [])) as $t)
                            <label class="ck"><input type="checkbox" name="sectors[]" value="{{ $t['key'] }}" @checked($t['on'])><i></i>{{ $t['label'] }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="full">
                    <label for="message">Tell us more <small>optional</small></label>
                    <textarea id="message" name="message" rows="5" maxlength="2000" placeholder="Where you work, the kind of sites you look after, and how you would like to work with HibraOS.">{{ old('message') }}</textarea>
                    @error('message')<p class="err">{{ $message }}</p>@enderror
                </div>
            </div>

            <label class="agree @error('agree') has-err @enderror"><input type="checkbox" name="agree" value="1" @checked(old('agree'))><i></i><span>I agree that HibraOS may keep these details to reply to me, as the Privacy Policy says.</span></label>
            @error('agree')<p class="err">{{ $message }}</p>@enderror

            <div class="send-row">
                <button class="btn blue send">Send application
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            </div>
        </form>
        @endif
    </div>

    <aside class="apply-side">
        <div class="side-card">
            <h3>What happens next</h3>
            <ol class="apply-steps">
                <li><b>Send this form</b>It goes straight to the HibraOS partner team.</li>
                <li><b>We talk to you</b>By e-mail or phone, about your company and your customers.</li>
                <li><b>You start as a Registered partner</b>With a partner login, the Marketing Kit and licence keys.</li>
            </ol>
        </div>
        <div class="side-card">
            <h3>Have these ready</h3>
            <ul class="ready">
                <li>Your company's registration number</li>
                <li>A person we can call about the application</li>
                <li>The kinds of sites you look after, such as schools or offices</li>
                <li>Roughly how many staff install networks</li>
            </ul>
        </div>
        <div class="side-card levels-card">
            <h3>Partner levels</h3>
            <p class="mut">Every partner starts as Registered. The level rises with licences sold in a year, staff who passed Training and your own first-line support.</p>
            <ol class="ladder">
                @foreach ($ladder as $l)<li><b>{{ $l['name'] }}</b><span>{{ $l['text'] }}</span></li>@endforeach
            </ol>
        </div>
        <div class="side-card ask-card">
            <h3>Questions first?</h3>
            <p class="mut">The partner team answers on working days.</p>
            <a href="mailto:{{ $mail }}"><i>@include('partner.icon', ['name' => 'mail'])</i><span>{{ $mail }}</span></a>
            <a href="tel:{{ config('site.manufacturer.phone_link') }}"><i>@include('partner.icon', ['name' => 'phone'])</i><span>{{ $phone }}</span></a>
            <a href="mailto:{{ $sales }}"><i>@include('partner.icon', ['name' => 'mail'])</i><span>{{ $sales }}<small>For buying for your own site</small></span></a>
        </div>
    </aside>
  </div>
</section>
@endsection
