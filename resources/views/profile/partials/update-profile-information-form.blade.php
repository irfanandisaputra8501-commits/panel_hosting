<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-1">{{ __('Full Name') }}</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                    <i class="fas fa-user-edit"></i>
                </div>
                <input id="name" name="name" type="text" class="w-full pl-14 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-black text-slate-700 text-sm shadow-sm" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            </div>
            <x-input-error class="mt-2 text-xs font-bold text-red-500" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-1">{{ __('Email Address') }}</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-blue transition-colors">
                    <i class="fas fa-envelope"></i>
                </div>
                <input id="email" name="email" type="email" class="w-full pl-14 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-brand-blue outline-none transition-all font-bold text-slate-700 text-sm shadow-sm" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            </div>
            <x-input-error class="mt-2 text-xs font-bold text-red-500" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-6 p-4 bg-orange-50 border border-orange-100 rounded-2xl">
                    <p class="text-xs font-bold text-orange-600 mb-2">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="text-orange-700 underline hover:text-orange-900 transition-colors">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-black text-[10px] uppercase tracking-widest text-emerald-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-brand-blue text-white px-10 py-4 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-blue-500/20 hover:scale-105 active:scale-95 transition-all">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-[10px] font-black text-emerald-500 uppercase tracking-widest flex items-center">
                    <i class="fas fa-check-circle mr-2"></i> {{ __('Saved Successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>
