<?php 
$role = 'admin'
?>
<aside class="fixed top-0 left-0 h-full w-60 bg-white border-r border-gray-100 flex flex-col z-50 shadow-sm">

    {{-- Logo --}}
    <div class="px-5 py-5 border-b border-gray-100">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-brand-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.966 8.966 0 0 0-6 2.292m0-14.25v14.25"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 leading-none">LMS PKBM</p>
                <p class="text-[10px] text-gray-400 mt-0.5 tracking-wide">Annur Karisma</p>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto scrollbar-thin">

        <p class="px-2 pt-1 pb-2 text-[10px] font-medium tracking-widest text-gray-400 uppercase">Utama</p>

        <x-nav-item  icon="home" :active="request()->routeIs('dashboard')">
            Dashboard
        </x-nav-item>

        <x-nav-item  icon="book-open" :active="request()->routeIs('mata-pelajaran.*')">
            Mata Pelajaran
        </x-nav-item>

        <x-nav-item  icon="document-text" :active="request()->routeIs('materi.*')">
            Materi
        </x-nav-item>

        <x-nav-item  icon="pencil-square" :active="request()->routeIs('tugas.*')" :badge="$tugasBelum ?? 0">
            Tugas
        </x-nav-item>

        <x-nav-item icon="calendar-days" :active="request()->routeIs('absensi.*')">
            Absensi
        </x-nav-item>

        <p class="px-2 pt-4 pb-2 text-[10px] font-medium tracking-widest text-gray-400 uppercase">Laporan</p>

        <x-nav-item  icon="chart-bar" :active="request()->routeIs('nilai.*')">
            Nilai
        </x-nav-item>

        <x-nav-item icon="clipboard-document-list" :active="request()->routeIs('rekap.*')">
            Rekap
        </x-nav-item>

        @if($role === 'Admin')
        <p class="px-2 pt-4 pb-2 text-[10px] font-medium tracking-widest text-gray-400 uppercase">Admin</p>
        <x-nav-item href="{{ route('admin.users.index') }}" icon="users" :active="request()->routeIs('admin.users.*')">
            Kelola Pengguna
        </x-nav-item>
        <x-nav-item href="{{ route('admin.kelas.index') }}" icon="building-library" :active="request()->routeIs('admin.kelas.*')">
            Kelas & Mapel
        </x-nav-item>
        @endif

    </nav>

    {{-- User card --}}
    <div class="px-3 py-3 border-t border-gray-100">
        <div class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors group">
            <div class="w-8 h-8 rounded-full bg-brand-700 flex items-center justify-center text-white text-xs font-semibold flex-shrink-0">
                {{ strtoupper(substr($nama ?? 'U', 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate leading-none">{{ $nama ?? 'Pengguna' }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">{{ $role ?? 'Siswa' }}</p>
            </div>
            <a 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="opacity-0 group-hover:opacity-100 transition-opacity">
                <svg class="w-4 h-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
                </svg>
            </a>
        </div>
        <form id="logout-form"  method="POST" class="hidden">@csrf</form>
    </div>

</aside>