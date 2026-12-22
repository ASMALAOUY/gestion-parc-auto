@props(['name', 'label', 'value' => null, 'hint' => null, 'required' => false, 'rows' => 4, 'wrapper' => ''])

@php
    $erreur = $errors->has($name);
@endphp

<div class="{{ $wrapper }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">
        {{ $label }}@if ($required)<span class="text-rose-600" aria-hidden="true"> *</span>@endif
    </label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              @if ($erreur) aria-invalid="true" @endif
              {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-lg text-sm shadow-sm focus:ring-brand-600 '.($erreur ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-brand-600')]) }}>{{ old($name, $value) }}</textarea>
    @if ($hint && ! $erreur)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
    @enderror
</div>
