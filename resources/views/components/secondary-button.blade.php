<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-4 bg-slate-100 border border-slate-200 rounded-2xl font-black text-[11px] text-slate-500 uppercase tracking-widest hover:bg-slate-200 focus:outline-none active:scale-95 transition-all shadow-sm']) }}>
    {{ $slot }}
</button>
