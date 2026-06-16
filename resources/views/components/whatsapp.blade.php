@php
    $setting = \App\Models\Setting::first();
    $wa_number = $setting->whatsapp_number ?? '628123456789';
    $wa_message = $setting->whatsapp_message ?? 'Halo, saya butuh bantuan.';
@endphp

<div class="fixed bottom-6 right-6 flex flex-col space-y-4 z-50">
    <!-- Live Chat Button -->
    <a href="#" 
       class="bg-brand-blue text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform group relative order-1">
        <i class="fas fa-comments text-2xl"></i>
        <span class="absolute right-16 bg-white text-gray-800 px-3 py-1 rounded shadow-lg text-sm font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            Live Chat
        </span>
    </a>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/{{ $wa_number }}?text={{ urlencode($wa_message) }}" 
       target="_blank"
       class="bg-[#25D366] text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform group relative order-2">
        <i class="fab fa-whatsapp text-3xl"></i>
        <span class="absolute right-16 bg-white text-gray-800 px-3 py-1 rounded shadow-lg text-sm font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            WhatsApp
        </span>
    </a>
</div>
