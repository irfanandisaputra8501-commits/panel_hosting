@if(isset($siteSetting) && $siteSetting->logo)
    <img src="{{ asset('storage/' . $siteSetting->logo) }}" {{ $attributes->merge(['class' => 'h-9 w-auto']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-primary text-white rounded-lg']) }} style="width: 40px; height: 40px;">
        <i class="fas fa-server"></i>
    </div>
@endif
