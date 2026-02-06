<form method="get" action="/laporan" class="no-print">
    <input type="date" name="startDate" class="fno-print" required>
    <input type="date" name="endDate" class="no-print" required>
    <button type="submit" class="greenbutton no-print">Generate</button>
</form>
    <div>
        <a href="/home">
            <button class="whitebutton no-print">Kembali</button>
        </a>
        <button class="whitebutton no-print" onclick="window.print()">Print Report</button>
        <button class="greenbutton no-print" onclick="exportToExcel()">Export Excel</button>
        <button class="redbutton no-print"
            onclick="window.location.href='/exportpdf?startDate={{ request('startDate') }}&endDate={{ request('endDate') }}'">Export
            PDF</button>
    </div>
<div id="laporan">
    <div style="display: flex; flex-direction: column; align-items: center;">
        <img src="{{ asset('storage/covers/astral.png') }}" alt="Logo" style="height: 60px; margin-bottom: 10px;">
        <h2 class="mt-2">Laporan</h2>
        <p style="color: white">
            Period:
            {{ $startDate ? $startDate : '—' }}
            to
            {{ $endDate ? $endDate : '—' }}
        </p>
    </div>
</div>
<table border="1" id="laporantabel" width="100%">
    <thead>
        <tr align="center">
            <th>No</th>
            <th>Nama Pembeli</th>
            <th>Nama Produk</th>
            <th>Metode Pembayaran</th>
            <th>Jumlah Pembelian</th>
            <th>Tanggal Transaksi</th>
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
                <td>{{ $a->tanggal }}</td>
                <td>{{ number_format($a->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<div>
    <h5>Total Sales: RP. {{ number_format($totalSales, 2) }}</h5>
</div>

<div align="right">
    <p>Prepared by:</p>
    <p style="margin-top: 60px;">_______________________</p>
    <p><strong>{{ session('username') }}</strong><br>Manager</p>
</div>
