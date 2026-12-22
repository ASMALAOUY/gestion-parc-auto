@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'wrapper' => ''])

@php
    $erreur = $errors->has($name);
    // Les mots de passe ne sont jamais ré-affichés.
    $valeur = $type === 'password' ? '' : old($name, $value);
@endphp

<div class="{{ $wrapper }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">
        {{ $label }}@if ($required)<span class="text-rose-600" aria-hidden="true"> *</span>@endif
    </label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $valeur }}"
           @required($required)
           @if ($erreur) aria-invalid="true" @endif
           aria-describedby="{{ $name }}-aide"
           {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-lg text-sm shadow-sm focus:ring-brand-600 '.($erreur ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-brand-600')]) }}>

    <div id="{{ $name }}-aide">
        @if ($hint && ! $erreur)
            <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
        @endif
        @error($name)
            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
