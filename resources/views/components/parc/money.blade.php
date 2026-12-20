@props(['value'])
{{-- Montant en dirhams : 12 450,00 MAD --}}
<span {{ $attributes->class(['tabular-nums']) }}>{{ number_format((float) $value, 2, ',', "\u{00A0}") }}&nbsp;MAD</span>
