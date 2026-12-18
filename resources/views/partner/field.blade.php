<div class="@error($name) has-err @enderror">
    <label for="{{ $name }}">{{ $label }}@if (! empty($optional)) <small>optional</small>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ old($name, $default ?? '') }}"
        @isset($auto) autocomplete="{{ $auto }}" @endisset @isset($placeholder) placeholder="{{ $placeholder }}" @endisset
        @if (! empty($required)) required aria-required="true" @endif maxlength="{{ $name === 'website' ? 200 : 160 }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-err" @enderror>
    @error($name)<p class="err" id="{{ $name }}-err">{{ $message }}</p>@enderror
</div>
