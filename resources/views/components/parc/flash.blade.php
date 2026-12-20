@php
    $messages = [
        'success' => ['bg-emerald-50 text-emerald-900 ring-emerald-600/20', 'text-emerald-500', 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z'],
        'error'   => ['bg-rose-50 text-rose-900 ring-rose-600/20', 'text-rose-500', 'M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z'],
    ];
@endphp

@foreach ($messages as $cle => [$classes, $iconColor, $path])
    @if (session($cle))
        <div x-data="{ show: true }" x-show="show" role="{{ $cle === 'error' ? 'alert' : 'status' }}"
             class="flex items-start gap-3 rounded-xl px-4 py-3 text-sm ring-1 ring-inset {{ $classes }}">
            <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $iconColor }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $path }}" clip-rule="evenodd"/></svg>
            <p class="flex-1">{{ session($cle) }}</p>
            <button type="button" @click="show = false" class="-m-1 rounded p-1 opacity-60 hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-current" aria-label="Fermer le message">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
            </button>
        </div>
    @endif
@endforeach
