<!DOCTYPE html>
<html>
<head>
    <title>Laporan Lengkap Pendaftar</title>
    <style>
        body { font-family: sans-serif; }
        h2 { text-align: center; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; font-size: 9px; } /* Font diperkecil */
        table, th, td { border: 1px solid black; }
        th, td { padding: 5px; text-align: left; vertical-align: top; }
        th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        
        /* Mengatur lebar kolom agar rapi */
        .col-no { width: 3%; text-align: center; }
        .col-nim { width: 8%; }
        .col-nama { width: 12%; }
        .col-gender { width: 5%; }
        .col-alamat { width: 20%; } /* Alamat butuh ruang besar */
    </style>
</head>
<body>
    <h2>Data Lengkap Mahasiswa Baru</h2>
    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nim">NIM</th>
                <th class="col-nama">Nama Lengkap</th>
                <th>TTL</th>
                <th class="col-gender">L/P</th>
                <th>No. Telp</th>
                <th class="col-alamat">Alamat</th>
                <th>Hobi</th>
                <th>Fakultas</th>
                <th>Prodi</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $p)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $p->nim }}</td>
                <td>{{ $p->nama_lengkap }}</td>
                <td>{{ $p->tempat_lahir }}, {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</td>
                <td>{{ $p->jenis_kelamin == 'Pria' || $p->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}</td>
                <td>{{ $p->no_telp }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->hobi }}</td>
                <td>{{ $p->fakultas_pilihan }}</td>
                <td>{{ $p->prodi_pilihan }}</td>
                <td>{{ $p->waktu_pendaftaran ? \Carbon\Carbon::parse($p->waktu_pendaftaran)->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>