<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa Baru - Universitas 17 Agustus 1945</title>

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
        /* === STYLE BACKGROUND SAMA DENGAN EDIT === */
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
            &larr; Kembali
        </a>
    </div>

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <div class="h-1.5 w-full bg-gray-100">
            <div class="h-full bg-primary w-1/3 rounded-r-full"></div>
        </div>

        <div class="p-8 md:p-10">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Formulir Pendaftaran</h2>
                <p class="text-gray-500">Silakan lengkapi data diri Anda dengan benar.</p>
            </div>

            <form id="registrationForm" action="{{ route('pendaftar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-primary flex items-center justify-center font-bold text-sm">1</div>
                        <h3 class="text-lg font-semibold text-gray-900">Informasi Pribadi</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nim" class="block text-sm font-medium text-gray-700 mb-1">NIM <span class="text-red-500">*</span></label>
                            <input type="number" id="nim" name="nim" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 placeholder-gray-400 border" placeholder="Contoh: 1462300001" required pattern="\d{8,12}" title="NIM harus 8-12 angka.">
                            <p class="mt-1 text-xs text-gray-400">Wajib 8-12 angka.</p>
                        </div>

                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="nama" name="nama" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" placeholder="Sesuai KTP/Ijazah" required>
                        </div>

                        <div>
                            <label for="tempat-lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" id="tempat-lahir" name="tempat_lahir" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required>
                        </div>

                        <div>
                            <label for="tanggal-lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="text" id="tanggal-lahir" name="tanggal_lahir" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-white border" placeholder="Pilih Tanggal" required readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="flex gap-6">
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="jenis_kelamin" value="Pria" class="w-4 h-4 text-primary border-gray-300 focus:ring-primary" required>
                                    <span class="ml-2 text-sm text-gray-700 group-hover:text-primary">Laki-laki</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="jenis_kelamin" value="Wanita" class="w-4 h-4 text-primary border-gray-300 focus:ring-primary">
                                    <span class="ml-2 text-sm text-gray-700 group-hover:text-primary">Perempuan</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="no-telp" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                            <input type="tel" id="no-telp" name="no_telp" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" placeholder="08xxxxxxxxxx" pattern="[0-9]+" maxlength="13" required>
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea id="alamat" name="alamat" rows="2" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" required></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Buat Password Akun <span class="text-red-500">*</span></label>
                            <input type="password" id="password" name="password" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 border" placeholder="Minimal 6 karakter" minlength="6" required>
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
                                @endphp
                                @foreach($hobbies as $hobi)
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition">
                                    <input type="checkbox" name="hobi[]" value="{{ $hobi }}" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                    <span class="ml-2 text-xs font-medium text-gray-600">{{ $hobi }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-primary flex items-center justify-center font-bold text-sm">2</div>
                        <h3 class="text-lg font-semibold text-gray-900">Pilihan Program Studi</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fakultas" class="block text-sm font-medium text-gray-700 mb-1">Fakultas <span class="text-red-500">*</span></label>
                            <select id="fakultas" name="fakultas" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-white border" required>
                                <option value="" disabled selected>-- Pilih Fakultas --</option>
                                <option value="FTEIC">FTEIC</option>
                                <option value="Fakultas Ekonomi dan Bisnis">Fakultas Ekonomi dan Bisnis</option>
                                <option value="Fakultas Hukum">Fakultas Hukum</option>
                                <option value="Fakultas Ilmu Sosial dan Ilmu Politik">Fakultas Ilmu Sosial dan Ilmu Politik</option>
                                <option value="Fakultas Psikologi">Fakultas Psikologi</option>
                                <option value="Fakultas Teknik">Fakultas Teknik</option>
                                <option value="Fakultas Pertanian">Fakultas Pertanian</option>
                                <option value="Fakultas Ilmu Budaya">Fakultas Ilmu Budaya</option>
                            </select>
                        </div>

                        <div>
                            <label for="jurusan-fak" class="block text-sm font-medium text-gray-700 mb-1">Program Studi <span class="text-red-500">*</span></label>
                            <select id="jurusan-fak" name="jurusan_fak" class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-blue-200 shadow-sm transition py-2.5 px-4 text-gray-700 bg-gray-50 cursor-not-allowed border" required disabled>
                                <option value="" disabled selected>Pilih Fakultas Terlebih Dahulu</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-primary flex items-center justify-center font-bold text-sm">3</div>
                        <h3 class="text-lg font-semibold text-gray-900">Unggah Berkas</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach(['Pas Foto' => 'pas_foto', 'Ijazah / SKL' => 'ijazah', 'KTP Asli' => 'ktp'] as $label => $name)
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-primary transition hover:bg-blue-50 group">
                            <div class="mb-3 text-gray-400 group-hover:text-primary transition">
                                <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
                            <span class="text-xs text-gray-400 block mb-3">Max 10MB ({{ $name == 'pas_foto' ? 'JPG/PNG' : 'PDF/JPG' }})</span>
                            <input type="file" id="{{ $name }}" name="{{ $name }}" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-primary hover:file:bg-blue-200 cursor-pointer" required accept="{{ $name == 'pas_foto' ? 'image/*' : '.pdf,image/*' }}">
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary hover:bg-primaryHover text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                        Kirim Pendaftaran Sekarang
                    </button>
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
        // 1. Konfigurasi Tanggal Lahir (JS asli Anda)
        flatpickr("#tanggal-lahir", {
            altInput: true, altFormat: "j F Y", dateFormat: "Y-m-d", locale: "id", maxDate: "today", disableMobile: "true"
        });

        // 2. Data Fakultas (JS asli Anda)
        const dataFakultas = {
            "FTEIC": ["S1 - Teknik Informatika", "S1 - Sistem dan Teknologi Informasi", "S1 - Teknik Elektro", "S1 - AIRO"],
            "Fakultas Ekonomi dan Bisnis": ["S1 - Manajemen", "S1 - Akuntansi", "D3 - Akuntansi"],
            "Fakultas Hukum": ["S1 - Ilmu Hukum"],
            "Fakultas Ilmu Sosial dan Ilmu Politik": ["S1 - Ilmu Komunikasi", "S1 - Administrasi Publik", "S1 - Administrasi Bisnis"],
            "Fakultas Psikologi": ["S1 - Psikologi"],
            "Fakultas Teknik": ["S1 - Teknik Sipil", "S1 - Arsitektur", "S1 - Teknik Industri"],
            "Fakultas Pertanian": ["S1 - Agroteknologi"],
            "Fakultas Ilmu Budaya": ["S1 - Sastra Inggris", "S1 - Sastra Jepang"]
        };

        document.getElementById("fakultas").addEventListener("change", function() {
            const jurusanSelect = document.getElementById("jurusan-fak");
            const list = dataFakultas[this.value] || [];
            jurusanSelect.innerHTML = '<option value="" disabled selected>-- Pilih Program Studi --</option>';
            jurusanSelect.disabled = false;
            jurusanSelect.classList.remove('bg-gray-50', 'cursor-not-allowed');
            jurusanSelect.classList.add('bg-white');
            list.forEach(j => {
                const opt = document.createElement("option");
                opt.value = j; opt.textContent = j;
                jurusanSelect.appendChild(opt);
            });
        });

        // 3. Handle Submit (JS asli Anda dengan SweetAlert)
        const form = document.getElementById("registrationForm");
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi',
                text: "Apakah Anda yakin semua data sudah benar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Periksa Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Mengirim...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    
                    const formData = new FormData(form);
                    fetch(form.action, {
                        method: 'POST', body: formData, headers: { "Accept": "application/json" }
                    })
                    .then(res => res.json().then(data => ({ status: res.status, body: data })))
                    .then(res => {
                        Swal.close();
                        if (res.status === 200 && res.body.success) {
                            Swal.fire('Berhasil!', res.body.message, 'success').then(() => window.location.href = "{{ route('pendaftar.index') }}");
                        } else {
                            Swal.fire('Gagal', res.body.message || 'Cek kembali inputan.', 'error');
                        }
                    })
                    .catch(err => Swal.fire('Error', 'Gagal menghubungi server.', 'error'));
                }
            });
        });
    </script>
</body>
</html>