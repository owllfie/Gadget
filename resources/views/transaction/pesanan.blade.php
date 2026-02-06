<div class="main-content-wrapper body">
    <h1 align="center">Daftar Pesanan Masuk</h1>
    <div class="table-responsive">
        <table class="table tdark" width="100%" border="1">
            <thead>
                <tr align="center">
                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Metode Pembayaran</th>
                    <th>Bukti Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td align="center">{{ $item->tanggal }}</td>
                    <td align="right">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td align="center">{{ $item->metode }}</td>
                    <td align="center">
                        @if($item->bukti_pembayaran)
                            <a href="{{ asset('storage/buktibayar/' . $item->bukti_pembayaran) }}" target="_blank">
                                <img src="{{ asset('storage/buktibayar/' . $item->bukti_pembayaran) }}" alt="Bukti" style="max-width: 100px; max-height: 100px;">
                            </a>
                        @else
                            <span class="text-warning">Belum ada bukti</span>
                        @endif
                    </td>
                    <td align="center">
                        <form action="{{ url('/pesanan/approve/' . $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="greenbutton" onclick="return confirm('Approve pesanan ini?')">Approve</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" align="center">Tidak ada pesanan yang menunggu konfirmasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
