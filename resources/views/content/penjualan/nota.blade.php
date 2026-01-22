<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota - {{ $penjualan->no_nota }}</title>
    <style>
        body {
            font-family: Arial, Verdana, sans-serif;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .muted {
            color: #444;
        }

        hr {
            border: 0;
            border-top: 1px solid #000;
            margin: 6px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="center">
        @if (!empty($logoUrl))
            <div style="margin-bottom:6px;">
                <img src="{{ $logoUrl }}" alt="logo" style="max-height:80px; max-width:120px;">
            </div>
        @endif

        <div><strong>{{ $setting->nama_toko ?? '-' }}</strong></div>
        <div class="muted">{{ $setting->alamat ?? '-' }}</div>
    </div>

    <br>

    <table>
        <tr>
            <td class="nowrap" style="width:70px;">No Nota</td>
            <td style="width:10px;">:</td>
            <td>{{ $penjualan->no_nota }}</td>
        </tr>
        <tr>
            <td class="nowrap">Tanggal</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="nowrap">Jam</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($penjualan->created_at)->format('H:i:s') }}</td>
        </tr>
        <tr>
            <td class="nowrap">Kasir</td>
            <td>:</td>
            <td>{{ $penjualan->user->name ?? ($penjualan->user->username ?? '-') }}</td>
        </tr>
        @php
            $isMember = !empty($penjualan->id_member) && $penjualan->member;
            $namaMember = $isMember
                ? $penjualan->member->nama_lengkap ?? ($penjualan->member->nama_lengkap ?? '-')
                : 'Umum';

            // sesuaikan kalau nama kolom poin kamu beda
            $poinMember = $isMember
                ? $penjualan->member->poin ??
                    ($penjualan->member->point ??
                        ($penjualan->member->jumlah_poin ?? ($penjualan->member->total_poin ?? null)))
                : null;
        @endphp

        <tr>
            <td class="nowrap">Pelanggan</td>
            <td>:</td>
            <td>
                {{ $namaMember }}
                @if ($isMember && $poinMember !== null)
                    <span class="muted">(Poin: {{ number_format((float) $poinMember, 0, ',', '.') }})</span>
                @endif
            </td>
        </tr>

    </table>

    <hr>

    <table>
        <tr>
            <td><strong>Nama Barang</strong></td>
            <td class="center" colspan="2"><strong>Qty</strong></td>
            <td class="center"><strong>Harga</strong></td>
            <td class="center"><strong>Disc</strong></td>
            <td class="right"><strong>Sub Total</strong></td>
        </tr>
    </table>

    <hr>

    <table>
        @php
            $grandSubTotal = (float) ($penjualan->sub_total_pembayaran ?? 0);
            $diskonTotal = (float) ($penjualan->total_diskon ?? 0);
            $grandTotal = (float) ($penjualan->total_pembayaran ?? 0);
            $bayar = (float) ($penjualan->jumlah_bayar ?? 0);
            $kembalian = (float) ($penjualan->kembalian ?? 0);
        @endphp

        @foreach ($penjualan->detailPenjualan as $d)
            @php
                $nama = $d->barang->nama_barang ?? '-';
                $qty = (int) $d->qty;
                $harga = (float) $d->harga_jual;

                // diskon kamu di DB sudah "nilai rupiah" per item line (bukan persen)
                $discLine = (float) $d->diskon;

                // estimasi disc per pcs untuk tampilan seperti native (aman kalau qty=0)
                $discPerPcs = $qty > 0 ? $discLine / $qty : 0;

                $sub = (float) $d->subtotal;
            @endphp

            <tr>
                <td colspan="5">{{ \Illuminate\Support\Str::limit($nama, 40) }}</td>
                <td class="center" style="width:35px;">{{ $qty }}</td>
                <td class="center" style="width:10px;">X</td>
                <td class="right" style="width:90px;">{{ number_format($harga, 0, ',', '.') }}</td>
                <td class="right" style="width:70px;">{{ number_format($discPerPcs, 0, ',', '.') }}</td>
                <td class="right" style="width:95px;">{{ number_format($sub, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <hr>

    <table>
        <tr>
            <td style="width:40%;">Total</td>
            <td class="nowrap" style="width:10px;">: Rp.</td>
            <td class="right">{{ number_format($grandSubTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td class="nowrap">: Rp.</td>
            <td class="right">{{ number_format($diskonTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Grand Total</strong></td>
            <td class="nowrap"><strong>: Rp.</strong></td>
            <td class="right"><strong>{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="nowrap">: Rp.</td>
            <td class="right">{{ number_format($bayar, 0, ',', '.') }}</td>
        </tr>

        @if ($kembalian >= 0)
            <tr>
                <td>Kembali</td>
                <td class="nowrap">: Rp.</td>
                <td class="right">{{ number_format($kembalian, 0, ',', '.') }}</td>
            </tr>
        @else
            <tr>
                <td>Hutang</td>
                <td class="nowrap">: Rp.</td>
                <td class="right">{{ number_format(abs($kembalian), 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <div class="center" style="margin-top:10px;">
        * Terima Kasih *
    </div>

    <script>
        // auto print (server-rendered -> data sudah siap)
        window.addEventListener('load', () => {
            window.print();
        });

        // OPTIONAL: setelah print, balik ke kasir
        // window.addEventListener('afterprint', () => {
        //     window.location.href = @json(route('penjualan.create'));
        // });
    </script>
</body>

</html>
