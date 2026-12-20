@props(['action', 'message', 'label' => 'Supprimer'])

<form method="POST" action="{{ $action }}" class="inline"
      onsubmit="return confirm({{ \Illuminate\Support\Js::from($message) }})">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'text-sm font-medium text-rose-600 hover:text-rose-800 focus:outline-none focus-visible:underline']) }}>{{ $label }}</button>
</form>
