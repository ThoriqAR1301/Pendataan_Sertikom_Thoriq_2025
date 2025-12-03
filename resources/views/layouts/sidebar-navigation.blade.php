<ul class="space-y-1">
    
    <li>
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                    class="py-2 px-3 text-sm font-medium transition duration-150 ease-in-out block rounded-lg hover:bg-gray-100 
                           {{ request()->routeIs('dashboard') ? 'border-l-4 border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-l-4 border-transparent text-gray-700' }}">
            <span class="mr-3 text-lg">📊</span> Dashboard
        </x-nav-link>
    </li>
    
    <li class="py-2 px-3 text-xs uppercase font-semibold text-gray-400 mt-4">
        Data Master
    </li>
    
    <li>
        <div x-data="{ open: request()->routeIs('jurusan.*', 'tahun-ajar.*', 'kelas.*') }"> 
            
            <button @click="open = !open" 
                    class="w-full flex justify-between items-center py-2 px-3 text-sm font-medium rounded-lg focus:outline-none transition duration-150 ease-in-out
                           {{ request()->routeIs('jurusan.*', 'tahun-ajar.*', 'kelas.*') ? 'border-l-4 border-indigo-500 text-indigo-700 bg-indigo-50 font-semibold hover:bg-indigo-100' : 'border-l-4 border-transparent text-gray-700 hover:bg-gray-100' }}">
                <span class="flex items-center">
                    <span class="mr-3">📁</span> Data Akademik
                </span>
                <svg class="h-4 w-4 transform transition-transform duration-200" 
                     :class="{ 'rotate-90': open }" 
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div x-show="open" x-collapse>
                <ul class="pt-1 space-y-1">
                    <li>
                        <x-nav-link :href="route('jurusan.index')" :active="request()->routeIs('jurusan.*')" 
                                    class="py-2 pl-10 text-sm font-normal block rounded-lg hover:bg-gray-100 transition duration-150 ease-in-out">
                            Jurusan
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('tahunajar.index')" :active="request()->routeIs('tahun-ajar.*')" 
                                    class="py-2 pl-10 text-sm font-normal block rounded-lg hover:bg-gray-100 transition duration-150 ease-in-out">
                            Tahun Ajar
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')" 
                                    class="py-2 pl-10 text-sm font-normal block rounded-lg hover:bg-gray-100 transition duration-150 ease-in-out">
                            Kelas
                        </x-nav-link>
                    </li>
                </ul>
            </div>
        </div>
    </li>
    <li class="py-2 px-3 text-xs uppercase font-semibold text-gray-400 mt-4">
        Modul Utama
    </li>

    <li>
        <div x-data="{ open: request()->routeIs('siswa.*') }"> 
            <button @click="open = !open" 
                    class="w-full flex justify-between items-center py-2 px-3 text-sm font-medium rounded-lg focus:outline-none transition duration-150 ease-in-out
                           {{ request()->routeIs('siswa.*') ? 'border-l-4 border-indigo-500 text-indigo-700 bg-indigo-50 font-semibold hover:bg-indigo-100' : 'border-l-4 border-transparent text-gray-700 hover:bg-gray-100' }}">
                <span class="flex items-center">
                    <span class="mr-3">🏠</span> Data Siswa
                </span>
                <svg class="h-4 w-4 transform transition-transform duration-200" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            <div x-show="open" x-collapse>
                <ul class="pt-1 space-y-1">
                    <li>
                        <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.index')" class="py-2 pl-10 text-sm font-normal block rounded-lg hover:bg-gray-100 transition duration-150 ease-in-out">
                            Daftar Siswa
                        </x-nav-link>
                    </li>
                </ul>
            </div>
        </div>
    </li>
    <li class="py-2 px-3 text-xs uppercase font-semibold text-gray-400 mt-4">
        Pengaturan
    </li>

    @if (Auth::check() && Auth::user()->role === 'admin')
    <li>
        <div x-data="{ open: request()->routeIs('users.*') }"> 
            <button @click="open = !open" 
                    class="w-full flex justify-between items-center py-2 px-3 text-sm font-medium rounded-lg focus:outline-none transition duration-150 ease-in-out
                           {{ request()->routeIs('users.*') ? 'border-l-4 border-indigo-500 text-indigo-700 bg-indigo-50 font-semibold hover:bg-indigo-100' : 'border-l-4 border-transparent text-gray-700 hover:bg-gray-100' }}">
                <span class="flex items-center">
                    <span class="mr-3">⚙️</span> Pengaturan Sistem
                </span>
                <svg class="h-4 w-4 transform transition-transform duration-200" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            <div x-show="open" x-collapse>
                <ul class="pt-1 space-y-1">
                    <li>
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="py-2 pl-10 text-sm font-normal block rounded-lg hover:bg-gray-100 transition duration-150 ease-in-out">
                            User Management
                        </x-nav-link>
                    </li>
                </ul>
            </div>
        </div>
    </li>
    @endif
</ul>