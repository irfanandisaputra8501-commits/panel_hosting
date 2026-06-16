<x-app-layout>
    <div class="space-y-10">
        <!-- Header -->
        <div class="bg-white p-8 md:p-12 rounded-[3.5rem] border border-slate-100 shadow-sm flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 font-heading tracking-tight uppercase">Account Settings</h2>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mt-1 italic">Personal Information & Security Configuration</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-50 text-brand-blue rounded-2xl flex items-center justify-center text-xl shadow-sm border border-blue-100">
                    <i class="fas fa-user-cog"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:items-start">
            <!-- Sidebar Navigation -->
            <div class="lg:col-span-4 bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden sticky top-6">
                <div class="p-8 bg-slate-50 border-b border-slate-100 flex items-center space-x-4">
                    <div class="w-14 h-14 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center text-brand-blue font-black overflow-hidden ring-2 ring-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 tracking-tight">{{ auth()->user()->name }}</h4>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mt-1">Client Profile</p>
                    </div>
                </div>
                
                <div class="p-4" x-data="{ activeTab: 'profile' }">
                    <button @click.prevent="document.getElementById('profile-info').scrollIntoView({behavior: 'smooth'})" 
                        class="w-full text-left px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all mb-2 flex items-center bg-blue-50 text-brand-blue shadow-sm">
                        <i class="fas fa-id-card w-6 opacity-70"></i> Profile Info
                    </button>
                    <button @click.prevent="document.getElementById('password-upd').scrollIntoView({behavior: 'smooth'})"
                        class="w-full text-left px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-slate-500 hover:bg-slate-50 transition-all mb-2 flex items-center">
                        <i class="fas fa-lock w-6 opacity-70"></i> Security
                    </button>
                    <button @click.prevent="document.getElementById('delete-acc').scrollIntoView({behavior: 'smooth'})"
                        class="w-full text-left px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest text-red-500 hover:bg-red-50 transition-all flex items-center">
                        <i class="fas fa-user-times w-6 opacity-70"></i> Danger Zone
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-8 space-y-10">
                <div id="profile-info" class="bg-white p-10 md:p-14 rounded-[3.5rem] border border-slate-100 shadow-sm">
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="w-10 h-10 bg-blue-50 text-brand-blue rounded-xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800 font-heading uppercase tracking-tight">Profile Information</h3>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Update your account's profile</p>
                        </div>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div id="password-upd" class="bg-white p-10 md:p-14 rounded-[3.5rem] border border-slate-100 shadow-sm">
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="w-10 h-10 bg-slate-800 text-white rounded-xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-800 font-heading uppercase tracking-tight">Update Password</h3>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Ensure your account is secure</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>

                <div id="delete-acc" class="bg-rose-50/50 p-10 md:p-14 rounded-[3.5rem] border border-rose-100 shadow-sm">
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="w-10 h-10 bg-rose-500 text-white rounded-xl flex items-center justify-center shadow-sm shadow-rose-500/30">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-rose-600 font-heading uppercase tracking-tight">Danger Zone</h3>
                            <p class="text-[10px] font-black text-rose-400/80 uppercase tracking-widest mt-1">Permanently delete your account</p>
                        </div>
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
