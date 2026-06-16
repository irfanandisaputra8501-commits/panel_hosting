<x-app-layout>
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white p-8 md:p-12 rounded-[3.5rem] border border-slate-100 shadow-sm">
        <div>
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('hostings.index') }}" class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center hover:bg-brand-blue hover:text-white transition-all shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 font-heading tracking-tight uppercase">Service Details</h2>
            </div>
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest pl-14 italic">Control Panel & Credentials for <span class="text-brand-blue">{{ $hosting->domain_input }}</span></p>
        </div>
        <div class="flex items-center space-x-4">
            <span class="px-5 py-2.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-sm flex items-center">
                <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                Active Node
            </span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto space-y-10">
        <!-- Action Buttons -->
        @php 
            $finalLoginUrl = $siteSetting->cpanel_link ?? $hosting->login_url;
            $finalDbUrl = $siteSetting->phpmyadmin_link ?? '#'; 
        @endphp
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ $finalLoginUrl }}" target="_blank" class="group relative overflow-hidden bg-brand-blue text-white p-10 rounded-[3rem] shadow-xl shadow-blue-500/30 hover:scale-[1.02] active:scale-95 transition-all flex flex-col items-center justify-center text-center">
                <div class="absolute inset-0 bg-gradient-to-tr from-black/20 to-transparent"></div>
                <div class="absolute top-0 right-0 p-8 opacity-20 group-hover:scale-125 transition-transform duration-700">
                    <i class="fas fa-server text-9xl"></i>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6 backdrop-blur-md relative z-10">
                    <i class="fas fa-external-link-alt text-2xl"></i>
                </div>
                <span class="font-black text-2xl font-heading tracking-tight uppercase relative z-10">Launch Webmin</span>
                <span class="text-[10px] font-bold text-blue-200 mt-3 uppercase tracking-[0.3em] relative z-10">Akses Kontrol Panel</span>
            </a>
            
            <a href="{{ $finalDbUrl }}" target="_blank" class="group relative overflow-hidden bg-slate-800 text-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-900/30 hover:scale-105 active:scale-95 transition-all flex flex-col items-center justify-center text-center">
                <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent"></div>
                <div class="absolute top-0 right-0 p-6 opacity-20 group-hover:scale-150 transition-transform duration-500">
                    <i class="fas fa-database text-8xl"></i>
                </div>
                <i class="fas fa-database text-3xl mb-4 relative z-10"></i>
                <span class="font-black text-xl font-heading tracking-tight uppercase relative z-10">Database Access</span>
                <span class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-[0.2em] relative z-10">Launch phpMyAdmin</span>
            </a>
        </div>

        <!-- Credentials Card -->
        <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/40 overflow-hidden border border-slate-100 relative">
            <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-bl-[100px] -mr-16 -mt-16 pointer-events-none"></div>
            
            <div class="p-10 lg:p-14 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    
                    <!-- Server Credentials -->
                    <div>
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="w-12 h-12 bg-blue-50 text-brand-blue rounded-2xl flex items-center justify-center text-xl shadow-sm border border-blue-100">
                                <i class="fas fa-key"></i>
                            </div>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest font-heading">Server Credentials</h3>
                        </div>

                        <div class="space-y-6 pl-4 border-l-2 border-slate-100">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">System Username</label>
                                <div class="flex items-center">
                                    <input type="text" readonly value="{{ $hosting->hosting_username }}" class="flex-1 bg-slate-50 border border-slate-100 rounded-l-2xl py-4 px-6 text-[13px] font-black text-slate-700 outline-none">
                                    <button onclick="copyToClipboard('{{ $hosting->hosting_username }}', this)" class="bg-white border border-l-0 border-slate-100 px-6 py-4 text-slate-400 hover:text-brand-blue hover:bg-blue-50 transition-all rounded-r-2xl">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">System Password</label>
                                <div class="flex items-center" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" readonly value="{{ $hosting->hosting_password }}" class="flex-1 bg-slate-50 border border-slate-100 rounded-l-2xl py-4 px-6 text-[13px] font-black text-slate-700 outline-none tracking-widest">
                                    <button @click="show = !show" class="bg-white border-y border-slate-100 px-4 py-4 text-slate-400 hover:text-brand-blue transition-colors">
                                        <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                    <button onclick="copyToClipboard('{{ $hosting->hosting_password }}', this)" class="bg-white border border-l-0 border-slate-100 px-6 py-4 text-slate-400 hover:text-brand-blue hover:bg-blue-50 transition-all rounded-r-2xl">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Database Credentials -->
                    <div>
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center text-xl shadow-sm border border-purple-100">
                                <i class="fas fa-database"></i>
                            </div>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest font-heading">DB Credentials</h3>
                        </div>

                        <div class="space-y-6 pl-4 border-l-2 border-slate-100">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Database Name</label>
                                <div class="flex items-center">
                                    <input type="text" readonly value="{{ $hosting->db_name }}" class="flex-1 bg-slate-50 border border-slate-100 rounded-l-2xl py-4 px-6 text-[13px] font-black text-slate-700 outline-none">
                                    <button onclick="copyToClipboard('{{ $hosting->db_name }}', this)" class="bg-white border border-l-0 border-slate-100 px-6 py-4 text-slate-400 hover:text-purple-500 hover:bg-purple-50 transition-all rounded-r-2xl">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Database User</label>
                                <div class="flex items-center">
                                    <input type="text" readonly value="{{ $hosting->db_username }}" class="flex-1 bg-slate-50 border border-slate-100 rounded-l-2xl py-4 px-6 text-[13px] font-black text-slate-700 outline-none">
                                    <button onclick="copyToClipboard('{{ $hosting->db_username }}', this)" class="bg-white border border-l-0 border-slate-100 px-6 py-4 text-slate-400 hover:text-purple-500 hover:bg-purple-50 transition-all rounded-r-2xl">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Database Password</label>
                                <div class="flex items-center" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" readonly value="{{ $hosting->db_password }}" class="flex-1 bg-slate-50 border border-slate-100 rounded-l-2xl py-4 px-6 text-[13px] font-black text-slate-700 outline-none tracking-widest">
                                    <button @click="show = !show" class="bg-white border-y border-slate-100 px-4 py-4 text-slate-400 hover:text-purple-500 transition-colors">
                                        <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                    <button onclick="copyToClipboard('{{ $hosting->db_password }}', this)" class="bg-white border border-l-0 border-slate-100 px-6 py-4 text-slate-400 hover:text-purple-500 hover:bg-purple-50 transition-all rounded-r-2xl">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Security Notice -->
            <div class="bg-blue-50/50 border-t border-brand-blue/10 p-8 lg:p-10">
                <div class="flex items-start max-w-3xl mx-auto">
                    <div class="w-12 h-12 bg-white text-brand-blue rounded-2xl flex items-center justify-center shrink-0 border border-blue-100 shadow-sm mr-6 text-xl">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-2 font-heading">Security Protocol</h4>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed max-w-2xl">Data kredensial di atas bersifat sangat rahasia. Tim dukungan kami tidak akan pernah meminta kata sandi Anda dalam kondisi apa pun. Pastikan Anda menyimpannya dengan aman.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyAndOpen(password, url) {
            // Salin ke clipboard
            const el = document.createElement('textarea');
            el.value = password;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);

            // Langsung buka URL tanpa delay agar tidak diblokir popup blocker
            window.open(url, '_blank');

            // Beri notifikasi visual setelahnya
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Password Copied!',
                    text: 'Password telah disalin. Silakan tempel (Ctrl+V) di halaman login.',
                    timer: 2000,
                    showConfirmButton: false,
                    borderRadius: '2rem'
                });
            }
        }

        function copyToClipboard(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.classList.add('text-emerald-500');
                btn.classList.remove('text-slate-400', 'hover:text-brand-blue', 'hover:text-purple-500');
                
                setTimeout(() => {
                    btn.innerHTML = originalContent;
                    btn.classList.remove('text-emerald-500');
                    btn.classList.add('text-slate-400', 'hover:text-brand-blue', 'hover:text-purple-500');
                }, 2000);
            });
        }
    </script>
</x-app-layout>
