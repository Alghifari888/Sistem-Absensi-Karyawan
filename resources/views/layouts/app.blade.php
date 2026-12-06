<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: window.innerWidth > 768 }" @resize.window="sidebarOpen = window.innerWidth > 768" class="flex h-screen bg-gray-100">
            <aside 
                class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-gray-300 transform transition-transform duration-300 ease-in-out"
                :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
            >
                <div class="flex items-center justify-center h-20 border-b border-gray-700">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 text-white px-4">
                        {{-- Ganti src dengan path logo Anda. Contoh: src="{{ asset('images/logo.png') }}" --}}
                       <img src="{{ asset('images/logo.png') }}" alt="Logo Perusahaan" class="h-10 w-10 rounded-full object-cover">
                        <span class="font-bold text-xl">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>
                
                <nav class="flex-1 px-4 py-4 space-y-2">
                     <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')">
                        <x-heroicon-s-home class="w-6 h-6 mr-3" />
                        <span>Dashboard</span>
                    </x-sidebar-link>

                    {{-- Menu Khusus Karyawan --}}
                    @if(auth()->user()->isKaryawan())
                        <x-sidebar-link :href="route('karyawan.attendance.index')" :active="request()->routeIs('karyawan.attendance.*')">
                            <x-heroicon-s-calendar-days class="w-6 h-6 mr-3" />
                            <span>Riwayat & Slip Gaji</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('karyawan.overtime.index')" :active="request()->routeIs('karyawan.overtime.*')">
                             <x-heroicon-s-clock class="w-6 h-6 mr-3" />
                            <span>Lembur</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('karyawan.leaves.index')" :active="request()->routeIs('karyawan.leaves.*')">
                             <x-heroicon-s-document-text class="w-6 h-6 mr-3" />
                            <span>Cuti & Izin</span>
                        </x-sidebar-link>
                    @endif
                    
                    {{-- Menu Khusus Atasan --}}
                    @if(auth()->user()->isAtasan())
                         <p class="px-4 pt-4 font-semibold text-gray-400 text-xs uppercase">Persetujuan</p>
                        <x-sidebar-link :href="route('atasan.overtime.index')" :active="request()->routeIs('atasan.overtime.*')">
                            <x-heroicon-s-clock class="w-6 h-6 mr-3" />
                            <span>Persetujuan Lembur</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('atasan.leaves.index')" :active="request()->routeIs('atasan.leaves.*')">
                             <x-heroicon-s-document-text class="w-6 h-6 mr-3" />
                            <span>Persetujuan Cuti</span>
                        </x-sidebar-link>
                    @endif

                    {{-- Menu Laporan & Admin --}}
                    @if(auth()->user()->isAtasan() || auth()->user()->isAdmin())
                        <p class="px-4 pt-4 font-semibold text-gray-400 text-xs uppercase">Manajemen</p>
                        <x-sidebar-link :href="route('laporan.absensi.index')" :active="request()->routeIs('laporan.absensi.*')">
                            <x-heroicon-s-chart-bar class="w-6 h-6 mr-3" />
                            <span>Laporan Absensi</span>
                        </x-sidebar-link>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <x-sidebar-link :href="route('admin.payroll.index')" :active="request()->routeIs('admin.payroll.*')">
                            <x-heroicon-s-currency-dollar class="w-6 h-6 mr-3" />
                            <span>Penggajian</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            <x-heroicon-s-users class="w-6 h-6 mr-3" />
                            <span>Manajemen User & Gaji</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('admin.audit-logs.index')" :active="request()->routeIs('admin.audit-logs.*')">
                            <x-heroicon-s-shield-check class="w-6 h-6 mr-3" />
                            <span>Audit Log</span>
                        </x-sidebar-link>
                         <p class="px-4 pt-4 font-semibold text-gray-400 text-xs uppercase">Sistem</p>
                        <x-sidebar-link :href="route('admin.qrcode.show')" :active="request()->routeIs('admin.qrcode.*')">
                            <x-heroicon-s-qr-code class="w-6 h-6 mr-3" />
                            <span>QR Code Absensi</span>
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">
                            <x-heroicon-s-cog-6-tooth class="w-6 h-6 mr-3" />
                            <span>Pengaturan</span>
                        </x-sidebar-link>
                    @endif
                </nav>
            </aside>

            <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black opacity-50 z-30 md:hidden"></div>

            <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300 ease-in-out" :class="{'md:ml-64': sidebarOpen}">
                <header class="flex justify-between items-center p-4 bg-white border-b z-20">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                        
                        <div class="font-semibold text-xl text-gray-800 leading-tight ml-4">
                            @if (isset($header))
                                {{ $header }}
                            @endif
                        </div>
                    </div>
                    
                    <div class="relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}" onsubmit="return logoutHandler(event)">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')

        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Logout Handler & Login Toast dengan SweetAlert2 -->
        <script>
        @if (session('login_success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('login_success')),
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }
        @endif

        function logoutHandler(event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (confirm('Yakin ingin Logout?')) {
                    document.getElementById('logout-form').submit();
                }
                return false;
            }

            Swal.fire({
                title: 'Yakin ingin Logout?',
                text: 'Anda akan keluar dari akun ini',
                icon: 'warning',
                iconColor: '#ef4444',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });

            return false;
        }
        </script>
    </body>
</html>
