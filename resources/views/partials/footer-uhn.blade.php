{{-- Footer Universitas Harkat Negeri --}}
<footer class="flex-shrink-0 border-t border-slate-200/80 bg-gradient-to-r from-slate-200/60 via-slate-100/80 to-slate-200/60 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
        {{-- Left: Logo + University --}}
        <div class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo-uhn.png') }}" alt="Logo Universitas Harkat Negeri" class="w-10 h-10 rounded-lg shadow-sm flex-shrink-0 object-contain bg-white p-1">
            <div class="min-w-0">
                <p class="text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wide leading-tight truncate">Universitas Harkat Negeri</p>
                <p class="text-[10px] sm:text-[11px] text-slate-400 uppercase tracking-wider leading-tight mt-0.5 truncate">Prodi Teknik Komputer</p>
            </div>
        </div>
        {{-- Right: Copyright --}}
        <div class="text-right flex-shrink-0">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-600">© {{ date('Y') }} Tugas Akhir</p>
            <p class="text-[10px] sm:text-[11px] text-slate-400 uppercase tracking-wider mt-0.5">All Rights Reserved</p>
        </div>
    </div>
</footer>
