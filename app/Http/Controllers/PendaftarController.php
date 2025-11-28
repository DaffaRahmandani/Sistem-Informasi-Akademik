<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Exports\PendaftarExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftarController extends Controller
{
    // --- 1. DASHBOARD ---
    public function index(Request $request)
    {
        // 1. Logika Search & Pagination
        $query = Pendaftar::query();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%')
                  ->orWhere('nim', 'LIKE', '%' . $search . '%');
            });
        }
        $pendaftar = $query->orderBy('id', 'desc')->paginate(10);
        $pendaftar->appends(['search' => $request->search]);

        // 2. Statistik Angka
        $totalPendaftar = Pendaftar::count();
        $totalLaki = Pendaftar::whereIn('jenis_kelamin', ['Laki-laki', 'Pria', 'L'])->count();
        $totalPerempuan = Pendaftar::whereIn('jenis_kelamin', ['Perempuan', 'Wanita', 'P'])->count();

        // 3. Statistik untuk Grafik
        // Fakultas Terfavorit
        $statsFakultas = Pendaftar::select('fakultas_pilihan', DB::raw('count(*) as total'))
            ->groupBy('fakultas_pilihan')
            ->orderBy('total', 'desc')
            ->get();

        // Prodi Terfavorit
        $statsProdi = Pendaftar::select('prodi_pilihan', DB::raw('count(*) as total'))
            ->groupBy('prodi_pilihan')
            ->orderBy('total', 'desc')
            ->get();

        return view('pendaftar.index', compact(
            'pendaftar', 'totalPendaftar', 'totalLaki', 'totalPerempuan', 
            'statsProdi', 'statsFakultas'
        ));
    }

    // --- 2. FORM PENDAFTARAN (CREATE) ---
    public function create()
    {
        return view('pendaftar.create');
    }

    // --- 3. PROSES SIMPAN (STORE) ---
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'nim' => 'required|numeric|digits_between:8,12|unique:pendaftar,nim',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'no_telp' => 'required|numeric',
            'alamat' => 'required|string',
            'password' => 'required|min:6',
            'fakultas' => 'required',
            'jurusan_fak' => 'required',
            // Validasi File (Wajib ada saat daftar baru)
            'pas_foto' => 'nullable|file|mimes:jpg,png,jpeg|max:10240',
            'ijazah'   => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:10240',
            'ktp'      => 'nullable|file|mimes:jpg,png,jpeg,pdf|max:10240',
        ], [
            'nim.unique' => 'NIM ini sudah terdaftar sebelumnya.',
            'nim.numeric' => 'NIM harus berupa angka.',
            'jurusan_fak.required' => 'Mohon pilih Program Studi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => implode('<br>', $validator->errors()->all())
            ], 422);
        }

        try {
            // Upload File ke Storage Publik
            $foto = $request->file('pas_foto')->store('uploads/pasfoto', 'public');
            $ijazah = $request->file('ijazah')->store('uploads/ijazah', 'public');
            $ktp = $request->file('ktp')->store('uploads/ktp', 'public');

            // Simpan Data
            Pendaftar::create([
                'nim' => $request->nim,
                'nama_lengkap' => $request->nama,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telp' => $request->no_telp,
                'alamat' => $request->alamat,
                'password' => Hash::make($request->password),
                
                // Ubah Array Hobi menjadi String (Contoh: "Menari, Melukis")
                'hobi' => $request->hobi ? implode(', ', $request->hobi) : null,
                
                'fakultas_pilihan' => $request->fakultas,
                'prodi_pilihan' => $request->jurusan_fak,
                'path_pas_foto' => $foto,
                'path_ijazah' => $ijazah,
                'path_ktp' => $ktp,
            ]);

            return response()->json([
                'success' => true,
                'message' => "<strong>Pendaftaran Berhasil!</strong><br>Data Anda telah tersimpan di sistem."
            ]);

        } catch (\Exception $e) {
            if(isset($foto)) Storage::disk('public')->delete($foto);
            if(isset($ijazah)) Storage::disk('public')->delete($ijazah);
            if(isset($ktp)) Storage::disk('public')->delete($ktp);

            return response()->json([
                'success' => false,
                'message' => "Terjadi kesalahan sistem: " . $e->getMessage()
            ], 500);
        }
    }

    // --- 4. HALAMAN EDIT ---
    public function edit($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        return view('pendaftar.edit', compact('pendaftar'));
    }

    // --- 5. PROSES UPDATE ---
    public function update(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        // Validasi Update (NIM & File tidak wajib di sini)
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'no_telp' => 'required|numeric',
            'alamat' => 'required',
            'password' => 'nullable|min:6', 
            'fakultas' => 'required',
            'jurusan_fak' => 'required',
        ]);

        $dataToUpdate = [
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'fakultas_pilihan' => $request->fakultas,
            'prodi_pilihan' => $request->jurusan_fak,
        ];

        if ($request->has('hobi')) {
            $dataToUpdate['hobi'] = implode(', ', $request->hobi);
        } else {
            $dataToUpdate['hobi'] = null;
        }

        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }
        $pendaftar->update($dataToUpdate);
        return redirect()->route('pendaftar.index')->with('success', 'Data pendaftar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);

        if ($pendaftar->path_pas_foto) Storage::disk('public')->delete($pendaftar->path_pas_foto);
        if ($pendaftar->path_ijazah) Storage::disk('public')->delete($pendaftar->path_ijazah);
        if ($pendaftar->path_ktp) Storage::disk('public')->delete($pendaftar->path_ktp);
        
        $pendaftar->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus secara permanen!');
    }

    public function exportPdf()
    {
        $data = Pendaftar::all();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pendaftar.pdf', compact('data'));
        
        // PENTING: Gunakan Landscape agar tabel tidak terpotong
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan_lengkap_pendaftar.pdf');
    }

    public function exportExcel()
    {
        // Nama file saat didownload nanti: data_pendaftar.xlsx
        return Excel::download(new PendaftarExport, 'data_pendaftar.xlsx');
    }

}