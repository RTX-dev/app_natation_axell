@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] font-medium text-taupe tracking-[0.08em]']) }}>
    {{ $value ?? $slot }}
</label>
