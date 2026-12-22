@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-1 inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-brand-700">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd"/></svg>
                {{ $backLabel }}
            </a>
        @endif
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            {{ $lead ?? '' }}
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
            {{ $badge ?? '' }}
        </div>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
