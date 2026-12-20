@props(['href', 'icon', 'active' => false, 'badge' => 0, 'tone' => 'rose'])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
          {{ $active ? 'bg-white/10 text-white shadow-[inset_3px_0_0_0] shadow-amber-400' : 'text-brand-200 hover:bg-white/5 hover:text-white' }}">
    <x-parc.icon :name="$icon" class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-amber-300' : 'text-brand-300 group-hover:text-white' }}" />
    <span class="flex-1">{{ $slot }}</span>
    @if ($badge > 0)
        <span class="min-w-[1.25rem] rounded-full px-1.5 py-0.5 text-center text-[11px] font-semibold leading-none tabular-nums {{ $tone === 'amber' ? 'bg-amber-400 text-amber-950' : 'bg-rose-500 text-white' }}">{{ $badge > 99 ? '99+' : $badge }}</span>
    @endif
</a>
