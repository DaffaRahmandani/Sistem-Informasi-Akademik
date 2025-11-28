<!DOCTYPE html>
<html lang="id" class="light"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sistem Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Konfigurasi Tailwind untuk Dark Mode
        tailwind.config = {
            darkMode: 'class', // Penting: Menggunakan class 'dark' di tag <html>
            theme: {
                extend: {
                    colors: {
                        darkBg: '#0f172a',       // Background utama gelap
                        darkSurface: '#1e293b',  // Card/Sidebar gelap
                        darkBorder: '#334155',   // Border gelap
                        darkText: '#e2e8f0',     // Teks utama gelap
                        darkMuted: '#94a3b8'     // Teks pudar gelap
                    }
                }
            }
        }
    </script>

    <style>
        .sidebar-transition { transition: width 0.3s ease, transform 0.3s ease; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .animate-fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .modal-scroll::-webkit-scrollbar { width: 6px; }
        .modal-scroll::-webkit-scrollbar-track { background: transparent; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .modal-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .sidebar-gradient { background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); }
    </style>
</head>
<body class="bg-gray-50 dark:bg-darkBg text-slate-800 dark:text-darkText flex h-screen overflow-hidden font-sans transition-colors duration-300">

    <aside id="sidebar" class="sidebar-gradient text-white w-64 flex-shrink-0 flex flex-col sidebar-transition fixed md:relative z-30 h-full md:translate-x-0 -translate-x-full shadow-2xl border-r border-slate-700/50">
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-700/50 bg-slate-900/20 backdrop-blur-sm">
            <div id="sidebar-logo" class="font-extrabold text-xl tracking-wider flex items-center gap-2 overflow-hidden whitespace-nowrap">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/30"><i data-feather="book-open" class="w-5 h-5 text-white"></i></div>
                <span><span class="text-blue-400">Sia</span>kad</span>
            </div>
            <button id="btn-collapse" class="hidden md:flex bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white rounded-lg p-1.5 transition-all duration-200 ring-1 ring-slate-700"><i data-feather="chevron-left" class="w-4 h-4"></i></button>
            <button id="btn-close-mobile" class="md:hidden text-slate-400 hover:text-white transition"><i data-feather="x" class="w-6 h-6"></i></button>
        </div>
        <nav class="flex-1 overflow-y-auto py-6 flex flex-col gap-2 px-4 no-scrollbar">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider px-4 mb-2 mt-2 menu-text">Main Menu</div>
            <a href="#" onclick="switchMenu('dashboard')" id="menu-dashboard" class="menu-item group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-900/20 transition-all duration-200 text-slate-300 hover:text-white">
                <div class="min-w-[24px] group-hover:text-white transition-colors"><i data-feather="grid" class="w-5 h-5"></i></div><span class="menu-text font-medium whitespace-nowrap overflow-hidden transition-all duration-300">Dashboard</span>
            </a>
            <a href="#" onclick="switchMenu('pendaftar')" id="menu-pendaftar" class="menu-item group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-900/20 transition-all duration-200 text-slate-300 hover:text-white">
                <div class="min-w-[24px] group-hover:text-white transition-colors"><i data-feather="users" class="w-5 h-5"></i></div><span class="menu-text font-medium whitespace-nowrap overflow-hidden transition-all duration-300">Data Pendaftar</span>
            </a>
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider px-4 mb-2 mt-6 menu-text">Lainnya</div>
            <a href="#" onclick="switchMenu('laporan')" id="menu-laporan" class="menu-item group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-900/20 transition-all duration-200 text-slate-300 hover:text-white">
                <div class="min-w-[24px] group-hover:text-white transition-colors"><i data-feather="file-text" class="w-5 h-5"></i></div><span class="menu-text font-medium whitespace-nowrap overflow-hidden transition-all duration-300">Laporan</span>
            </a>
            <a href="#" onclick="switchMenu('pengaturan')" id="menu-pengaturan" class="menu-item group flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-900/20 transition-all duration-200 text-slate-300 hover:text-white">
                <div class="min-w-[24px] group-hover:text-white transition-colors"><i data-feather="settings" class="w-5 h-5"></i></div><span class="menu-text font-medium whitespace-nowrap overflow-hidden transition-all duration-300">Pengaturan</span>
            </a>
        </nav>
        <div class="p-4 border-t border-slate-700/50 bg-slate-900/30 backdrop-blur-sm">
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-500/10 hover:text-red-400 transition-colors text-slate-400 group">
                <div class="min-w-[24px]"><i data-feather="log-out" class="w-5 h-5 group-hover:rotate-180 transition-transform duration-500"></i></div><span class="menu-text font-medium whitespace-nowrap overflow-hidden">Logout</span>
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden transition-all duration-300 bg-gray-50 dark:bg-darkBg">
        <header class="bg-white/80 dark:bg-darkSurface/80 backdrop-blur-md shadow-sm h-20 flex items-center justify-between px-8 relative z-20 border-b border-gray-200 dark:border-darkBorder sticky top-0 transition-colors duration-300">
            <div class="flex items-center gap-4">
                <button id="btn-mobile-toggle" class="md:hidden text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-none p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-darkBorder"><i data-feather="menu"></i></button>
                <div>
                    <h2 id="page-title" class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight">Dashboard</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 hidden sm:block">Selamat datang kembali, Admin.</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                
                <button id="theme-toggle" class="p-2 text-gray-400 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400 transition rounded-full hover:bg-gray-100 dark:hover:bg-darkBorder">
                    <i data-feather="moon" class="w-5 h-5 hidden dark:block"></i> <i data-feather="sun" class="w-5 h-5 block dark:hidden"></i> </button>

                <div class="h-8 w-px bg-gray-200 dark:bg-darkBorder mx-2"></div>

                <button class="relative p-2 text-gray-400 hover:text-blue-600 dark:text-gray-300 transition"><i data-feather="bell" class="w-6 h-6"></i><span class="absolute top-1.5 right-2 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white dark:border-darkSurface"></span></button>
                <div class="flex items-center gap-3 pl-4 border-l border-gray-200 dark:border-darkBorder">
                    <div class="text-right hidden sm:block"><p class="font-bold text-sm text-slate-800 dark:text-white">Administrator</p><p class="text-xs text-slate-500 dark:text-slate-400">Super Admin</p></div>
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center text-white font-bold shadow-md shadow-blue-200 dark:shadow-none">A</div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 lg:p-8 custom-scrollbar">
            @if(session('success'))
            <script>document.addEventListener('DOMContentLoaded', function() { Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false }); });</script>
            @endif

            <div id="content-dashboard" class="content-section animate-fade-in">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder flex items-center justify-between hover:shadow-md transition-all duration-300 group">
                        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Pendaftar</p><h4 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $totalPendaftar ?? 0 }}</h4></div>
                        <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center text-blue-600 dark:text-blue-400 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-sm"><i data-feather="users" class="w-7 h-7"></i></div>
                    </div>
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder flex items-center justify-between hover:shadow-md transition-all duration-300 group">
                        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pria</p><h4 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $totalLaki ?? 0 }}</h4></div>
                        <div class="w-14 h-14 bg-cyan-50 dark:bg-cyan-900/30 rounded-2xl flex items-center justify-center text-cyan-600 dark:text-cyan-400 group-hover:bg-cyan-500 group-hover:text-white transition-all duration-300 shadow-sm"><i data-feather="user" class="w-7 h-7"></i></div>
                    </div>
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder flex items-center justify-between hover:shadow-md transition-all duration-300 group">
                        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Wanita</p><h4 class="text-3xl font-extrabold text-slate-800 dark:text-white">{{ $totalPerempuan ?? 0 }}</h4></div>
                        <div class="w-14 h-14 bg-pink-50 dark:bg-pink-900/30 rounded-2xl flex items-center justify-center text-pink-500 dark:text-pink-400 group-hover:bg-pink-500 group-hover:text-white transition-all duration-300 shadow-sm"><i data-feather="user-check" class="w-7 h-7"></i></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder lg:col-span-1">
                        <div class="flex items-center justify-between mb-4"><h4 class="font-bold text-slate-800 dark:text-white text-lg">Gender</h4><span class="bg-slate-100 dark:bg-darkBorder text-slate-500 dark:text-slate-300 text-xs px-2 py-1 rounded-md font-medium">Rasio</span></div>
                        <div class="flex items-center justify-center"><div id="genderChart" class="w-full"></div></div>
                    </div>
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder lg:col-span-2">
                        <div class="flex items-center justify-between mb-6"><h4 class="font-bold text-slate-800 dark:text-white text-lg">Statistik Fakultas</h4><span class="flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2 py-1 rounded-md"><span class="w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span> Tren Peminat</span></div>
                        <div id="fakultasChart" class="w-full"></div>
                    </div>
                </div>
                <div class="bg-white dark:bg-darkSurface p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-darkBorder mb-8">
                    <div class="flex items-center justify-between mb-6"><div><h4 class="font-bold text-slate-800 dark:text-white text-lg">Statistik Program Studi</h4><p class="text-xs text-slate-400 mt-1">Menampilkan semua data program studi yang diminati.</p></div></div>
                    <div id="prodiChart" class="w-full"></div>
                </div>
            </div>

            <div id="content-pendaftar" class="content-section hidden">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                    <div class="flex items-center gap-3 w-full md:w-auto bg-white dark:bg-darkSurface p-1 rounded-xl shadow-sm border border-gray-200 dark:border-darkBorder">
                        <div class="flex items-center gap-2 px-3 py-2 border-r border-gray-200 dark:border-darkBorder">
                            <span class="text-xs text-gray-400 uppercase font-bold tracking-wider">Show</span>
                            <select class="text-sm font-semibold text-gray-700 dark:text-gray-300 border-none focus:ring-0 cursor-pointer bg-transparent py-0 pl-0 pr-6 outline-none">
                                <option value="10" class="text-black">10</option><option value="25" class="text-black">25</option><option value="50" class="text-black">50</option>
                            </select>
                        </div>
                        <div class="relative w-full md:w-64">
                            <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Cari nama atau NIM..." class="w-full pl-10 pr-4 py-2.5 border-none focus:ring-0 text-sm bg-transparent placeholder-gray-400 text-gray-700 dark:text-gray-300 font-medium outline-none" autocomplete="off">
                            <div class="absolute left-3 top-3 text-gray-400"><i data-feather="search" class="w-4 h-4"></i></div>
                        </div>
                    </div>
                    <div class="flex gap-3 w-full md:w-auto">
                        <div class="flex bg-white dark:bg-darkSurface rounded-xl shadow-sm border border-gray-200 dark:border-darkBorder p-1">
                            <a href="{{ route('pendaftar.export.excel') }}" target="_blank" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-darkBorder rounded-lg transition flex items-center gap-2"><i data-feather="file-text" class="w-4 h-4"></i> XLS</a>
                            <div class="w-px bg-gray-200 dark:bg-darkBorder my-1"></div>
                            <a href="{{ route('pendaftar.export.pdf') }}" target="_blank" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-darkBorder rounded-lg transition flex items-center gap-2"><i data-feather="printer" class="w-4 h-4"></i> PDF</a>
                        </div>
                        <a href="{{ route('pendaftar.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 dark:shadow-none transition transform hover:-translate-y-0.5"><i data-feather="plus" class="w-4 h-4"></i> Tambah Baru</a>
                    </div>
                </div>

                <div class="bg-white dark:bg-darkSurface shadow-lg shadow-slate-200/50 dark:shadow-none rounded-2xl overflow-hidden border border-slate-100 dark:border-darkBorder">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-darkBorder">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider w-16">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">NIM</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Gender</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">No. Telp</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Prodi</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Waktu Daftar</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-slate-400 uppercase tracking-wider w-40">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 dark:divide-darkBorder">
                                @forelse($pendaftar ?? [] as $p)
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/30 transition duration-200 group">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400 font-medium text-center">{{ $pendaftar->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-700 dark:text-slate-200 font-mono tracking-tight">{{ $p->nim }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center text-white font-bold text-xs mr-3 shadow-md shadow-blue-200">{{ substr($p->nama_lengkap, 0, 1) }}</div>
                                            <div><div class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $p->nama_lengkap }}</div><div class="text-xs text-slate-400">Mahasiswa Baru</div></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $p->jenis_kelamin == 'Pria' || $p->jenis_kelamin == 'Laki-laki' ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-pink-50 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $p->jenis_kelamin == 'Pria' || $p->jenis_kelamin == 'Laki-laki' ? 'bg-blue-500' : 'bg-pink-500' }}"></span>{{ $p->jenis_kelamin }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $p->no_telp }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 dark:border-indigo-800">{{ Str::limit($p->prodi_pilihan, 20) }}</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $p->waktu_pendaftaran ? \Carbon\Carbon::parse($p->waktu_pendaftaran)->format('d M Y, H:i') : '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center items-center gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                            <button onclick='openDetailModal(@json($p))' class="w-8 h-8 flex items-center justify-center bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/50 hover:text-blue-600 hover:border-blue-200 transition shadow-sm" title="Detail"><i data-feather="eye" class="w-4 h-4"></i></button>
                                            <a href="{{ route('pendaftar.edit', $p->id) }}" class="w-8 h-8 flex items-center justify-center bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 rounded-lg hover:bg-yellow-50 dark:hover:bg-yellow-900/50 hover:text-yellow-600 hover:border-yellow-200 transition shadow-sm" title="Edit"><i data-feather="edit-2" class="w-4 h-4"></i></a>
                                            <form action="{{ route('pendaftar.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/50 hover:text-red-600 hover:border-red-200 transition shadow-sm" title="Hapus"><i data-feather="trash" class="w-4 h-4"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="8" class="px-6 py-16 text-center text-slate-500 dark:text-slate-400"><div class="flex flex-col items-center justify-center"><div class="bg-slate-50 dark:bg-darkBorder p-4 rounded-full mb-3 border border-slate-100 dark:border-slate-700"><i data-feather="inbox" class="w-8 h-8 text-slate-300"></i></div><p class="text-base font-medium text-slate-600 dark:text-slate-300">Belum ada data.</p><p class="text-sm text-slate-400 mt-1">Klik tombol "Tambah Baru".</p></div></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-darkBorder bg-white dark:bg-darkSurface flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-slate-500 dark:text-slate-400">Menampilkan <span class="font-bold text-slate-800 dark:text-white">{{ isset($pendaftar) ? $pendaftar->firstItem() : 0 }}</span> - <span class="font-bold text-slate-800 dark:text-white">{{ isset($pendaftar) ? $pendaftar->lastItem() : 0 }}</span> dari <span class="font-bold text-slate-800 dark:text-white">{{ isset($pendaftar) ? $pendaftar->total() : 0 }}</span> data</div>
                        <div class="w-full sm:w-auto">{{ isset($pendaftar) ? $pendaftar->appends(request()->query())->links() : '' }}</div>
                    </div>
                </div>
            </div>

            <div id="content-laporan" class="content-section hidden"><div class="bg-white dark:bg-darkSurface p-12 rounded-2xl text-center border border-slate-200 dark:border-darkBorder h-96 flex flex-col justify-center items-center shadow-sm"><div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-full mb-4"><i data-feather="file-text" class="w-10 h-10 text-blue-500"></i></div><h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Laporan & Statistik</h3></div></div>
            <div id="content-pengaturan" class="content-section hidden"><div class="bg-white dark:bg-darkSurface p-12 rounded-2xl text-center border border-slate-200 dark:border-darkBorder h-96 flex flex-col justify-center items-center shadow-sm"><div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-full mb-4"><i data-feather="settings" class="w-10 h-10 text-blue-500"></i></div><h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Pengaturan Sistem</h3></div></div>
        </main>
    </div>

    <div id="detailModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeDetailModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-darkSurface text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl max-h-[90vh] flex flex-col border border-slate-100 dark:border-darkBorder">
                <div class="bg-white dark:bg-darkSurface px-6 py-5 border-b border-slate-100 dark:border-darkBorder flex justify-between items-center">
                    <div class="flex items-center gap-3"><div class="bg-blue-50 dark:bg-blue-900/30 p-2.5 rounded-xl text-blue-600 border border-blue-100 dark:border-blue-800"><i data-feather="user" class="w-5 h-5"></i></div><div><h3 class="text-lg font-bold leading-6 text-slate-900 dark:text-white" id="modal-title">Detail Pendaftar</h3></div></div>
                    <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white p-2 rounded-lg transition focus:outline-none"><i data-feather="x" class="w-5 h-5"></i></button>
                </div>
                <div class="overflow-y-auto p-8 modal-scroll">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="md:col-span-1 flex flex-col items-center space-y-5">
                            <div class="relative w-48 h-64 bg-slate-50 dark:bg-darkBg rounded-2xl border border-slate-200 dark:border-darkBorder flex items-center justify-center overflow-hidden shadow-sm">
                                <img id="img-pasfoto" src="" alt="Pasfoto" class="w-full h-full object-cover hidden">
                                <div id="placeholder-pasfoto" class="flex flex-col items-center text-slate-400 text-sm text-center p-4"><i data-feather="image" class="w-10 h-10 mb-2 text-slate-300"></i><span>No Photo</span></div>
                            </div>
                            <div class="text-center w-full"><h4 id="modal-nama" class="font-bold text-slate-900 dark:text-white text-xl leading-tight mb-1.5">-</h4><span id="modal-nim" class="inline-block bg-slate-100 dark:bg-darkBorder text-slate-600 dark:text-slate-300 text-xs font-mono px-3 py-1 rounded-full border border-slate-200 dark:border-darkBorder font-semibold">-</span></div>
                            <div class="w-full bg-blue-50/50 dark:bg-blue-900/10 p-5 rounded-2xl border border-blue-100 dark:border-blue-900/30 text-sm space-y-3">
                                <div><span class="block text-xs text-blue-500 uppercase font-bold tracking-wide mb-1">Fakultas</span><span id="modal-fakultas" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                                <div><span class="block text-xs text-blue-500 uppercase font-bold tracking-wide mb-1">Program Studi</span><span id="modal-prodi" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                            </div>
                        </div>
                        <div class="md:col-span-2 space-y-8">
                            <div>
                                <h5 class="flex items-center gap-2 text-sm font-bold text-slate-800 dark:text-white uppercase border-b border-slate-100 dark:border-darkBorder pb-3 mb-4 tracking-wide"><i data-feather="info" class="w-4 h-4 text-blue-500"></i> Informasi Pribadi</h5>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                                    <div><span class="block text-xs text-slate-400 mb-1">TTL</span><span id="modal-ttl" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                                    <div><span class="block text-xs text-slate-400 mb-1">Gender</span><span id="modal-gender" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                                    <div><span class="block text-xs text-slate-400 mb-1">Telp</span><span id="modal-telp" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                                    <div><span class="block text-xs text-slate-400 mb-1">Hobi</span><span id="modal-hobi" class="font-medium text-slate-800 dark:text-slate-200 text-base">-</span></div>
                                    <div class="sm:col-span-2"><span class="block text-xs text-slate-400 mb-1">Alamat</span><span id="modal-alamat" class="font-medium text-slate-800 dark:text-slate-200 text-base leading-relaxed">-</span></div>
                                </div>
                            </div>
                            <div>
                                <h5 class="flex items-center gap-2 text-sm font-bold text-slate-800 dark:text-white uppercase border-b border-slate-100 dark:border-darkBorder pb-3 mb-4 tracking-wide"><i data-feather="paperclip" class="w-4 h-4 text-blue-500"></i> Dokumen</h5>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    @foreach(['ijazah' => 'Scan Ijazah', 'ktp' => 'Scan KTP'] as $key => $label)
                                    <div class="border border-slate-200 dark:border-darkBorder rounded-xl p-4 hover:shadow-md transition bg-white dark:bg-darkBg group">
                                        <div class="flex justify-between items-center mb-3"><span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ $label }}</span><i data-feather="{{ $key == 'ktp' ? 'credit-card' : 'file-text' }}" class="w-4 h-4 text-slate-400"></i></div>
                                        <div class="h-32 bg-slate-50 dark:bg-darkSurface rounded-lg overflow-hidden relative group flex items-center justify-center border border-slate-100 dark:border-darkBorder">
                                            <img id="img-{{ $key }}" src="" class="w-full h-full object-cover hidden">
                                            <span id="placeholder-{{ $key }}" class="text-xs text-slate-400">Tidak ada file</span>
                                            <a id="link-{{ $key }}" href="#" target="_blank" class="absolute inset-0 bg-black/60 backdrop-blur-[2px] flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 hidden">
                                                <div class="bg-white text-slate-900 px-4 py-2 rounded-lg text-xs font-bold flex items-center gap-2 shadow-lg transform scale-90 group-hover:scale-100 transition"><i data-feather="eye" class="w-3 h-3"></i> Lihat Detail</div>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-darkBg px-6 py-4 sm:flex sm:flex-row-reverse sm:px-8 border-t border-slate-100 dark:border-darkBorder">
                    <button type="button" onclick="closeDetailModal()" class="w-full inline-flex justify-center rounded-xl border border-slate-300 dark:border-slate-600 shadow-sm px-5 py-2.5 bg-white dark:bg-darkSurface text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        feather.replace();

        // --- DARK MODE LOGIC ---
        const themeToggleBtn = document.getElementById('theme-toggle');
        const html = document.documentElement;
        
        // Check local storage or system preference on load
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        // Toggle theme on button click
        if(themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                html.classList.toggle('dark');
                localStorage.theme = html.classList.contains('dark') ? 'dark' : 'light';
                
                // Re-render charts to update colors
                setTimeout(() => {
                    renderGenderChart();
                    renderFakultasChart();
                    renderProdiChart();
                }, 50);
            });
        }

        // --- CHART HELPER: Get Colors based on Theme ---
        function getChartColors() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                text: isDark ? '#cbd5e1' : '#374151', // Slate-300 vs Gray-700
                grid: isDark ? '#334155' : '#e2e8f0'  // Slate-700 vs Slate-200
            };
        }

        // --- CHART CONFIGURATION ---
        var totalLaki = {{ $totalLaki ?? 0 }};
        var totalPerempuan = {{ $totalPerempuan ?? 0 }};
        
        var genderChart, fakultasChart, prodiChart;

        // 1. Gender Chart (Donut)
        function renderGenderChart() {
            const colors = getChartColors();
            var optionsGender = { 
                series: [totalLaki, totalPerempuan], 
                chart: { type: 'donut', height: 300, fontFamily: 'sans-serif', background: 'transparent' }, 
                labels: ['Pria', 'Wanita'], 
                colors: ['#3b82f6', '#ec4899'], 
                legend: { 
                    position: 'bottom',
                    labels: { colors: colors.text }
                }, 
                stroke: { show: false },
                dataLabels: { enabled: false }, 
                plotOptions: { 
                    pie: { 
                        donut: { 
                            size: '65%',
                            labels: {
                                show: true,
                                name: { color: colors.text },
                                value: { color: colors.text }
                            }
                        } 
                    } 
                }
            };
            if(genderChart) genderChart.destroy();
            genderChart = new ApexCharts(document.querySelector("#genderChart"), optionsGender); 
            genderChart.render();
        }

        // 2. Fakultas Chart (Area)
        function renderFakultasChart() {
            const colors = getChartColors();
            var fakultasLabels = @json($statsFakultas->pluck('fakultas_pilihan'));
            var fakultasData = @json($statsFakultas->pluck('total'));
            var optionsFakultas = {
                series: [{ name: 'Pendaftar', data: fakultasData }],
                chart: { type: 'area', height: 350, fontFamily: 'Inter, sans-serif', toolbar: { show: false }, background: 'transparent' },
                colors: ['#4F46E5'],
                fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1 } },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: { 
                    categories: fakultasLabels, 
                    labels: { style: { colors: colors.text, fontSize: '11px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: { 
                    show: true,
                    labels: { style: { colors: colors.text } } 
                },
                grid: { borderColor: colors.grid, strokeDashArray: 4 },
                theme: { mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light' }
            };
            if(fakultasChart) fakultasChart.destroy();
            fakultasChart = new ApexCharts(document.querySelector("#fakultasChart"), optionsFakultas);
            fakultasChart.render();
        }

        // 3. Prodi Chart (Area)
        function renderProdiChart() {
            const colors = getChartColors();
            var prodiLabels = @json($statsProdi->pluck('prodi_pilihan'));
            var prodiData = @json($statsProdi->pluck('total'));
            var optionsProdi = {
                series: [{ name: 'Pendaftar', data: prodiData }],
                chart: { type: 'area', height: 350, fontFamily: 'Inter, sans-serif', toolbar: { show: false }, background: 'transparent' },
                colors: ['#3b82f6'],
                fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.6, opacityTo: 0.05 } },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: { 
                    categories: prodiLabels, 
                    labels: { rotate: -45, trim: true, maxHeight: 100, style: { colors: colors.text, fontSize: '10px' } } 
                },
                yaxis: { labels: { style: { colors: colors.text } } },
                grid: { borderColor: colors.grid },
                theme: { mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light' }
            };
            if(prodiChart) prodiChart.destroy();
            prodiChart = new ApexCharts(document.querySelector("#prodiChart"), optionsProdi);
            prodiChart.render();
        }

        // Initial Render
        renderGenderChart();
        renderFakultasChart();
        renderProdiChart();


        // --- SIDEBAR LOGIC ---
        const sidebar = document.getElementById('sidebar');
        const btnCollapse = document.getElementById('btn-collapse');
        const btnMobileToggle = document.getElementById('btn-mobile-toggle');
        const btnCloseMobile = document.getElementById('btn-close-mobile');
        const sidebarLogo = document.getElementById('sidebar-logo');
        const menuTexts = document.querySelectorAll('.menu-text');

        if(btnCollapse) {
            btnCollapse.addEventListener('click', () => {
                sidebar.classList.toggle('w-64'); sidebar.classList.toggle('w-20');
                sidebarLogo.classList.toggle('hidden');
                menuTexts.forEach(t => t.classList.toggle('hidden'));
                btnCollapse.innerHTML = sidebar.classList.contains('w-20') ? '<i data-feather="chevron-right"></i>' : '<i data-feather="chevron-left"></i>';
                feather.replace();
            });
        }
        if(btnMobileToggle) btnMobileToggle.addEventListener('click', () => sidebar.classList.remove('-translate-x-full'));
        if(btnCloseMobile) btnCloseMobile.addEventListener('click', () => sidebar.classList.add('-translate-x-full'));

        function switchMenu(menuName) {
            document.querySelectorAll('.menu-item').forEach(i => {
                i.classList.remove('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-900/20');
                i.classList.add('text-slate-300');
            });
            const activeMenu = document.getElementById('menu-' + menuName);
            if(activeMenu) {
                activeMenu.classList.add('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-900/20');
                activeMenu.classList.remove('text-slate-300');
            }
            document.querySelectorAll('.content-section').forEach(c => c.classList.add('hidden'));
            const target = document.getElementById('content-' + menuName);
            if(target) target.classList.remove('hidden');
            
            if(menuName === 'dashboard') {
                setTimeout(() => {
                    // Trigger resize event instead of individual updates to handle layout changes
                    window.dispatchEvent(new Event('resize'));
                }, 150);
            }
            if(window.innerWidth < 768) sidebar.classList.add('-translate-x-full');
        }
        
        // Initial switch based on URL
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('page') || urlParams.has('search')) { 
                switchMenu('pendaftar'); 
            } else { 
                switchMenu('dashboard'); 
            }
        });

        // --- MODAL LOGIC ---
        const modal = document.getElementById('detailModal');
        // --- MODAL DETAIL (DIPERBAIKI FORMAT TANGGALNYA) ---
        function openDetailModal(data) {
            // 1. Isi Data Teks Standar
            setText('modal-nama', data.nama_lengkap);
            setText('modal-nim', data.nim);
            setText('modal-gender', data.jenis_kelamin);
            setText('modal-telp', data.no_telp);
            setText('modal-hobi', data.hobi);
            setText('modal-alamat', data.alamat);
            setText('modal-fakultas', data.fakultas_pilihan);
            setText('modal-prodi', data.prodi_pilihan);

            // 2. FORMAT TANGGAL (Bagian yang diperbaiki)
            // Mengubah "2006-04-04" menjadi "4 April 2006"
            let formattedDate = '-';
            if (data.tanggal_lahir) {
                const dateObj = new Date(data.tanggal_lahir);
                // Opsi format: 4 April 2006
                const options = { day: 'numeric', month: 'long', year: 'numeric' };
                formattedDate = dateObj.toLocaleDateString('id-ID', options);
            }
            
            // Gabungkan Tempat + Tanggal yang sudah diformat
            const ttl = (data.tempat_lahir || '-') + ', ' + formattedDate;
            document.getElementById('modal-ttl').textContent = ttl;

            
            // 3. Handle Gambar & Dokumen
            const baseUrl = "{{ asset('storage') }}/";
            
            handleImageSimple('img-pasfoto', 'placeholder-pasfoto', data.path_pas_foto, baseUrl);
            handleDocument('img-ijazah', 'placeholder-ijazah', 'link-ijazah', data.path_ijazah, baseUrl, 'file-text');
            handleDocument('img-ktp', 'placeholder-ktp', 'link-ktp', data.path_ktp, baseUrl, 'credit-card');
            
            modal.classList.remove('hidden');
            feather.replace();
        }
        function closeDetailModal() { modal.classList.add('hidden'); }
        function setText(id, value) { document.getElementById(id).textContent = value ? value : '-'; }
        
        function handleImageSimple(imgId, phId, path, baseUrl) {
            const img = document.getElementById(imgId);
            const ph = document.getElementById(phId);
            if (path) {
                img.src = baseUrl + path;
                img.classList.remove('hidden');
                ph.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                ph.classList.remove('hidden');
            }
        }

        function handleDocument(imgId, phId, linkId, path, baseUrl, defaultIcon) {
            const imgEl = document.getElementById(imgId);
            const phEl = document.getElementById(phId);
            const linkEl = document.getElementById(linkId);
            
            if (path) {
                const fullUrl = baseUrl + path;
                const fileExtension = path.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension);
                
                linkEl.href = fullUrl;
                linkEl.classList.remove('hidden');
                
                if (isImage) {
                    imgEl.src = fullUrl;
                    imgEl.classList.remove('hidden');
                    phEl.classList.add('hidden');
                } else {
                    imgEl.classList.add('hidden');
                    phEl.innerHTML = `<i data-feather="${defaultIcon}" class="w-10 h-10 mb-2 text-blue-500/50"></i><span class="text-xs font-bold text-blue-600 uppercase">${fileExtension} FILE</span>`;
                    phEl.classList.remove('hidden');
                }
            } else {
                imgEl.classList.add('hidden');
                linkEl.classList.add('hidden');
                phEl.innerHTML = `<i data-feather="image" class="w-10 h-10 mb-2 text-slate-300"></i><span class="text-xs font-medium text-slate-400">Tidak ada file</span>`;
                phEl.classList.remove('hidden');
            }
        }
        document.onkeydown = function(evt) { if (evt.keyCode == 27) closeDetailModal(); };

        // --- SEARCH LOGIC ---
        const searchInput = document.getElementById('searchInput');
        if(searchInput) {
            searchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    window.location.href = "{{ route('pendaftar.index') }}?search=" + encodeURIComponent(this.value);
                }
            });
        }
    </script>
</body>
</html>