<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran Siswa</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h2, p {
            text-align: center;
            margin: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #dbeafe;
        }

        .rekap {
            width: 50%;
            margin-top: 20px;
        }

        .tanggal-cetak {
            text-align: right;
            margin-top: 25px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN KEHADIRAN SISWA</h2>
    <p>SISTEM INFORMASI KEHADIRAN SISWA</p>
    <p>Rekapitulasi Data Kehadiran</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $item->siswa->nis }}</td>
                    <td>{{ $item->siswa->nama_siswa }}</td>
                    <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Tidak ada data kehadiran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>Ringkasan Kehadiran</h3>

    <table class="rekap">
        <tr>
            <th>Status</th>
            <th>Jumlah</th>
        </tr>
        @foreach($rekap as $status => $jumlah)
            <tr>
                <td>{{ $status }}</td>
                <td>{{ $jumlah }}</td>
            </tr>
        @endforeach
    </table>

    <p class="tanggal-cetak">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>

</body>
</html>