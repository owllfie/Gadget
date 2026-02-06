<h2 align="center">Transaksi</h2>
<form method="get" action="/transaction">
    <input type="date" name="startDate" required>
    <input type="date" name="endDate" required>
    <button type="submit" class="greenbutton">Generate</button>
</form>
<div style="overflow-x: auto; max-height: 90%;">
    <table border="1" width="100%" height="100%">
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Nama Produk</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Pembelian</th>
                <th>Tanggal Transaksi</th>
                <th>Subtotal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            @foreach ($data as $a)
                <tr align="center">
                    <td>{{ $no++ }}</td>
                    <td>{{ $a->nama_produk }}</td>
                    <td>{{ $a->metode }}</td>
                    <td>{{ $a->jumlah }}</td>
                    <td>{{ $a->tanggal }}</td>
                    <td>{{ number_format($a->subtotal, 0, ',', '.') }}</td>
                    <td>{{ $a->status }}</td>
                    <td>
                        @if ($a->status == 'Dikirim')
                            <form action="/transaction/complete/{{ $a->id }}" method="POST">
                                @csrf
                                <button class="greenbutton" onclick="return confirm('Apakah barang sudah diterima?')">Terima</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
