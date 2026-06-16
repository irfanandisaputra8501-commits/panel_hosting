@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-1']) }}>
    {{ $value ?? $slot }}
</label>
