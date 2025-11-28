<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa - Universitas 17 Agustus 1945</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Library CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#2563eb', primaryHover: '#1d4ed8' }
                }
            }
        }
    </script>

    <style>
        /* === STYLE BACKGROUND SAMA DENGAN INDEX/CREATE === */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            color: #1d1d1f;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 3rem 1rem;
            
            /* Background Image */
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url("{{ asset('gambar/background.jpg') }}");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
        }

        /* Scrollbar Custom */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        
        /* Hide Spin Button Number */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
</head>

<body class="antialiased">

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
    @endif

    <div class="w-full max-w-4xl mb-8 flex justify-between items-center px-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary font-bold text-sm shadow-lg">
                PMB
            </div>
            <div>
                <h1 class="font-bold text-xl text-white tracking-tight">Sistem Akademik</h1>
                <p class="text-xs text-gray-300">Universitas 17 Agustus 1945</p>
            </div>
        </div>
        <a href="{{ route('pendaftar.index') }}" class="text-sm text-white hover:text-blue-200 transition font-medium flex items-center gap-1 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm border border-white/20">
            &larr; Batal Edit
        </a>
    </div>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <div class="h-1.5 w-full bg-gray-100">
            <div class="h-full bg-yellow-500 w-full rounded-r-full"></div>
        </div>

        <div class="p-8 md:p-10">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Edit Data Mahasiswa</h2>
                <p class="text-gray-500">Perbarui informasi data pendaftar di bawah ini.</p>
            </div>

            <form id="editForm" action="{{ route('pendaftar.update', $pendaftar->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-sm">1</div>
                        <h3 class="text-lg font-semibold text-gray-900">Informasi Pribadi</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">NIM <span class="text-xs text-red-500">(Tidak dapat diubah)</span></label>
                            <input type="text" value="{{ $pendaftar->nim }}" class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm py-2.5 px-4 border focus:outline-none" readonly>
                            <input type="hidden" name="nim" value="{{ $pendaftar->nim }}">
                        </div>

                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama_lengkap" value="{{ old('nama_lengkap', $pendaftar->nama_lengkap) }}" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required>
                        </div>

                        <div>
                            <label for="tempat-lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                            <input type="text" id="tempat-lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftar->tempat_lahir) }}" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required>
                        </div>

                        <div>
                            <label for="tanggal-lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input type="text" id="tanggal-lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftar->tanggal_lahir) }}" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-white border" required readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Jenis Kelamin</label>
                            <div class="flex gap-6">
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="jenis_kelamin" value="Pria" {{ $pendaftar->jenis_kelamin == 'Pria' || $pendaftar->jenis_kelamin == 'Laki-laki' ? 'checked' : '' }} class="w-4 h-4 text-primary border-gray-300 focus:ring-primary">
                                    <span class="ml-2 text-sm text-gray-700 group-hover:text-primary">Pria</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="jenis_kelamin" value="Wanita" {{ $pendaftar->jenis_kelamin == 'Wanita' || $pendaftar->jenis_kelamin == 'Perempuan' ? 'checked' : '' }} class="w-4 h-4 text-primary border-gray-300 focus:ring-primary">
                                    <span class="ml-2 text-sm text-gray-700 group-hover:text-primary">Wanita</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="no-telp" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon / WhatsApp</label>
                            <input type="tel" id="no-telp" name="no_telp" value="{{ old('no_telp', $pendaftar->no_telp) }}" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required>
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea id="alamat" name="alamat" rows="2" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required>{{ old('alamat', $pendaftar->alamat) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Ubah Password <span class="text-xs text-gray-400 font-normal">(Biarkan kosong jika tidak ingin mengganti)</span></label>
                            <input type="password" id="password" name="password" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" placeholder="Isi hanya jika ingin mengubah password" minlength="6">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Hobi / Minat</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                @php 
                                    $hobbies = [
                                        'Olahraga (Futsal/Basket)', 'Musik / Menyanyi', 'Seni Tari / Dance', 'Melukis / Desain Grafis', 
                                        'Jurnalistik / Menulis', 'Gaming / Esports', 'Fotografi / Videografi', 
                                        'Pecinta Alam / Traveling', 'Coding / Teknologi', 'Organisasi / Leadership'
                                    ]; 
                                    // Konversi string "Hobi1, Hobi2" dari DB menjadi Array
                                    $selectedHobbies = explode(', ', $pendaftar->hobi ?? '');
                                @endphp
                                
                                @foreach($hobbies as $hobi)
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition {{ in_array($hobi, $selectedHobbies) ? 'bg-blue-50 border-blue-200' : '' }}">
                                    <input type="checkbox" name="hobi[]" value="{{ $hobi }}" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary" {{ in_array($hobi, $selectedHobbies) ? 'checked' : '' }}>
                                    <span class="ml-2 text-xs font-medium text-gray-600">{{ $hobi }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-sm">2</div>
                        <h3 class="text-lg font-semibold text-gray-900">Pilihan Program Studi</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fakultas" class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                            <select id="fakultas" name="fakultas" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-white border" required>
                                <option value="" disabled>-- Pilih Fakultas --</option>
                                @foreach(['FTEIC', 'Fakultas Ekonomi dan Bisnis', 'Fakultas Hukum', 'Fakultas Ilmu Sosial dan Ilmu Politik', 'Fakultas Psikologi', 'Fakultas Teknik', 'Fakultas Pertanian', 'Fakultas Ilmu Budaya'] as $fak)
                                    <option value="{{ $fak }}" {{ $pendaftar->fakultas_pilihan == $fak ? 'selected' : '' }}>{{ $fak }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="jurusan-fak" class="block text-sm font-medium text-gray-700 mb-1">Program Studi</label>
                            <select id="jurusan-fak" name="jurusan_fak" data-selected="{{ $pendaftar->prodi_pilihan }}" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-white border" required>
                                <option value="" disabled>Pilih Fakultas Terlebih Dahulu</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-sm">3</div>
                        <h3 class="text-lg font-semibold text-gray-900">Update Berkas (Opsional)</h3>
                    </div>
                    
                    <p class="text-sm text-gray-500 -mt-4 mb-2">Biarkan kosong jika tidak ingin mengubah dokumen yang sudah ada.</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach(['Pas Foto' => 'pas_foto', 'Ijazah / SKL' => 'ijazah', 'KTP Asli' => 'ktp'] as $label => $name)
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-primary transition hover:bg-blue-50 group relative">
                            @php 
                                $dbField = 'path_'.$name; 
                                $hasFile = !empty($pendaftar->$dbField);
                            @endphp
                            @if($hasFile)
                                <div class="absolute top-2 right-2 text-green-600 bg-green-100 px-2 py-0.5 rounded text-xs font-bold">Ada</div>
                            @endif

                            <div class="mb-3 text-gray-400 group-hover:text-primary transition">
                                <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
                            <span class="text-xs text-gray-400 block mb-3">{{ $hasFile ? 'Upload baru untuk mengganti' : 'Max 2MB' }}</span>
                            <input type="file" id="{{ $name }}" name="{{ $name }}" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-primary hover:file:bg-blue-200 cursor-pointer">
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-6 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-primary hover:bg-primaryHover text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('pendaftar.index') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3.5 rounded-xl text-center transition">
                        Batal
                    </a>
                </div>

            </form>
        </div>

        <footer class="text-center mt-8 mb-6 text-sm text-gray-200 opacity-80">
            <p>&copy; 2025 Universitas 17 Agustus 1945 Surabaya</p>
        </footer>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Datepicker
        flatpickr("#tanggal-lahir", {
            altInput: true, altFormat: "j F Y", dateFormat: "Y-m-d", locale: "id", maxDate: "today", disableMobile: "true"
        });

        // 2. Data Fakultas & Logic Pre-fill Prodi
        const dataFakultas = {
            "FTEIC": ["S1 - Teknik Informatika", "S1 - Sistem dan Teknologi Informasi", "S1 - Teknik Elektro", "S1 - AIRO"],
            "Fakultas Ekonomi dan Bisnis": ["S1 - Manajemen", "S1 - Akuntansi", "D3 - Akuntansi"],
            "Fakultas Hukum": ["S1 - Ilmu Hukum"],
            "Fakultas Ilmu Sosial dan Ilmu Politik": ["S1 - Ilmu Komunikasi", "S1 - Administrasi Publik", "S1 - Administrasi Bisnis"],
            "Fakultas Psikologi": ["S1 - Psikologi"],
            "Fakultas Teknik": ["S1 - Teknik Sipil", "S1 - Arsitektur", "S1 - Teknik Industri", "S1 - Teknik Mesin"],
            "Fakultas Pertanian": ["S1 - Agroteknologi"],
            "Fakultas Ilmu Budaya": ["S1 - Sastra Inggris", "S1 - Sastra Jepang"]
        };

        const fakultasSelect = document.getElementById("fakultas");
        const jurusanSelect = document.getElementById("jurusan-fak");
        
        // Ambil data prodi lama dari atribut data-selected
        const selectedProdi = jurusanSelect.getAttribute('data-selected');

        function populateProdi(fakultas, selectedValue = null) {
            const list = dataFakultas[fakultas] || [];
            
            jurusanSelect.innerHTML = '<option value="" disabled>-- Pilih Program Studi --</option>';
            
            if(list.length > 0) {
                jurusanSelect.disabled = false;
                jurusanSelect.classList.remove('bg-gray-50', 'cursor-not-allowed');
                jurusanSelect.classList.add('bg-white');
            }

            list.forEach(j => {
                const opt = document.createElement("option");
                opt.value = j;
                opt.textContent = j;
                if (selectedValue && j === selectedValue) {
                    opt.selected = true;
                }
                jurusanSelect.appendChild(opt);
            });
        }

        // Jalankan saat halaman dimuat (untuk mengisi prodi sesuai data database)
        if(fakultasSelect.value) {
            populateProdi(fakultasSelect.value, selectedProdi);
        }

        // Jalankan saat fakultas diubah manual
        fakultasSelect.addEventListener("change", function() {
            populateProdi(this.value);
        });

        // 3. Handle Submit Update dengan Konfirmasi SweetAlert
        const form = document.getElementById("editForm");
        
        form.addEventListener("submit", function(e) {
            e.preventDefault(); // Stop submit asli dulu

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Pastikan data yang diubah sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ 
                        title: 'Menyimpan...', 
                        html: 'Mohon tunggu sebentar.',
                        allowOutsideClick: false, 
                        didOpen: () => Swal.showLoading() 
                    });
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>