<div class="px-3 py-4 overflow-y-auto bg-gray-50 dark:bg-gray-800">
    <ul class="space-y-2 font-medium">
        <li>
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-nav-link>
        </li>

        <li>
            <x-nav-link :href="route('jurusan.index')" :active="request()->routeIs('jurusan.*')">
                Data Jurusan
            </x-nav-link>
        </li>
        
        <li>
            <x-nav-link :href="route('tahunajar.index')" :active="request()->routeIs('tahun-ajar.*')">
                Data Tahun Ajar
            </x-nav-link>
        </li>

        <li>
            <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')">
                Data Kelas
            </x-nav-link>
        </li>

        <li>
            <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">
                Data Siswa
            </x-nav-link>
        </li>

        @if (Auth::user()->role === 'admin')
        <li>
            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                User Management
            </x-nav-link>
        </li>
        @endif
    </ul>
</div>