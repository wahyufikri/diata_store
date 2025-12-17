<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Rata-rata Penjualan</th>
            <th>Stok Maksimal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($dataRokok as $i => $rokok)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $rokok['kode_barang'] }}</td>
            <td>{{ $rokok['nama_barang'] }}</td>
            <td>{{ $rokok['stok'] }}</td>
            <td>{{ $rokok['rata_rata_penjualan'] }}</td>
            <td>{{ $rokok['stok_maks'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
