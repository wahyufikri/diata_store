<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Informasi Stok Rokok</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: normal;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        table thead {
            background-color: #f0f0f0;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            text-align: center;
            font-weight: bold;
        }

        td.center {
            text-align: center;
        }

        td.number {
            text-align: right;
        }

        .no-print {
            margin-bottom: 20px;
        }

        .no-print button {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            margin-right: 10px;
        }

        .no-print button:hover {
            background-color: #0056b3;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol -->
    <div class="no-print">
        <button onclick="window.print()"><i class="fa fa-print"></i> Print</button>
        <button onclick="window.close()" style="background-color:#6c757d;">
            <i class="fa fa-times"></i> Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>LAPORAN INFORMASI ROKOK</h1>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:18%">Kode Barang</th>
                <th style="width:40%">Nama Barang</th>
                <th style="width:10%">Stok</th>
                <th style="width:15%">Rata-rata Penjualan</th>
                <th style="width:12%">Stok Maksimal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataRokok as $i => $rokok)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td class="center">{{ $rokok['kode_barang'] }}</td>
                <td>{{ $rokok['nama_barang'] }}</td>
                <td class="number">{{ $rokok['stok'] }}</td>
                <td class="number">{{ $rokok['rata_rata_penjualan'] }}</td>
                <td class="number">{{ $rokok['stok_maks'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
