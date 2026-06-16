<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full bg-brand-blue text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] shadow-xl shadow-blue-500/20 hover:scale-105 active:scale-95 transition-all text-center flex items-center justify-center']) }}>
    {{ $slot }}
</button>
