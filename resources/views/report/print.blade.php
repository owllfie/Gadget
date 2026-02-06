<style type="text/css">
    table,
    thead,
    tbody,
    th,
    td,
    tr {
        border: 1px solid #000;
        border-collapse: collapse;
    }
</style>
<div style="text-align: center;">
    <img src="{{ public_path('storage/covers/astral.png') }}" alt="Logo" style="height: 60px; margin-bottom: 10px;">
</div>
<h1 align="center">Data Laporan</h1>
<script type="text/javascript">
    window.print();
</script>
<div class="container mt-4 mb-4">
    <table width="100%">
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Nama Pembeli</th>
                <th>Nama Produk</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Pembelian</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            @foreach ($data as $a)
                <tr align="center">
                    <td>{{ $no++ }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->nama_produk }}</td>
                    <td>{{ $a->metode }}</td>
                    <td>{{ $a->jumlah }}</td>
                    <td>{{ $a->subtotal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
