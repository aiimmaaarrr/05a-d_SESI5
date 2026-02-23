<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .info {
            background-color: #e7f3fe;
            border-left: 6px solid #2196F3;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>📚 Data Buku Perpustakaan</h1>

        {{-- INFO: Menampilkan jumlah data --}}
        <div class="info">
            <strong>Informasi:</strong> Ditemukan {{ count($data_buku) }} data buku.
        </div>

        {{-- CEK APAKAH DATA ADA --}}
        @if(count($data_buku) > 0)
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- LOOPING DATA --}}
                    @foreach($data_buku as $index => $buku)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $buku['id'] }}</td>
                            <td>{{ $buku['judul'] }}</td>
                            <td>{{ $buku['pengarang'] }}</td>
                            <td>{{ $buku['tahun'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- PESAN SUKSES --}}
            <p class="success">✅ Berhasil menampilkan {{ count($data_buku) }} data buku.</p>
        @else
            {{-- PESAN ERROR JIKA DATA KOSONG --}}
            <p class="error">❌ Tidak ada data buku untuk ditampilkan.</p>
        @endif

        {{-- DEBUG: Tampilkan struktur data (untuk cek) --}}
        {{--
        <pre>{{ print_r($data_buku) }}</pre> --}}
    </div>
</body>

</html>