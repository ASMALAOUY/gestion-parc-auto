@props(['items'])

{{-- items : [['label' => 'Disponibles', 'value' => 4, 'tone' => 'emerald'], ...] --}}
@php
    $colonnes = [2 => 'sm:grid-cols-2', 3 => 'sm:grid-cols-3', 4 => 'sm:grid-cols-4', 5 => 'sm:grid-cols-5'];
    $dots = ['emerald' => 'bg-emerald-500', 'sky' => 'bg-sky-500', 'amber' => 'bg-amber-500', 'rose' => 'bg-rose-500', 'violet' => 'bg-violet-500', 'slate' => 'bg-slate-400'];
    $total = count($items);
@endphp

<dl class="grid grid-cols-2 gap-px overflow-hidden rounded-xl bg-slate-200 ring-1 ring-slate-200 {{ $colonnes[$total] ?? 'sm:grid-cols-4' }}">
    @foreach ($items as $i => $item)
        <div class="bg-white px-4 py-3 {{ ($total % 2 === 1 && $loop->last) ? 'col-span-2 sm:col-span-1' : '' }}">
            <dt class="flex items-center gap-2 text-sm text-slate-500">
                <span class="h-2 w-2 rounded-full {{ $dots[$item['tone'] ?? 'slate'] ?? 'bg-slate-400' }}" aria-hidden="true"></span>
                {{ $item['label'] }}
            </dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums text-slate-900">{{ $item['value'] }}</dd>
        </div>
    @endforeach
</dl>
