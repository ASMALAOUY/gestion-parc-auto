@props(['href'])

<a href="{{ $href }}" {{ $attributes->class(['inline-flex items-center justify-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-emerald-800 shadow-sm ring-1 ring-inset ring-emerald-600/30 transition hover:bg-emerald-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600']) }}>
    <x-parc.icon name="download" class="h-4 w-4" />
    {{ $slot->isEmpty() ? 'Exporter en Excel' : $slot }}
</a>
