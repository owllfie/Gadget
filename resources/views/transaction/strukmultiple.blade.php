    <div class="card" style="max-width: 500px; width: 100%;">
        <div class="card-header">
            <h4>Struk Pesanan #{{ $header->id }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Nama Pemesan:</strong> {{ $header->nama }}</p>
            <p><strong>Tanggal:</strong> {{ date('d M Y H:i', strtotime($header->tanggal)) }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $header->metode }}</p>
            <hr>

            <h6><strong>Daftar Produk:</strong></h6>
            <table border=1, width="100%">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr>
            <h5>
                <strong>Total Bayar:</strong>
                <span>Rp {{ number_format($header->subtotal, 0, ',', '.') }}</span>
            </h5>
            <p><strong>Nomor Gopay/Dana: 1234567890</strong></p>
            <hr>

            <form action="/upload-bukti/{{ $header->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $header->id }}">
                <h5><strong>Upload Bukti Pembayaran</strong></h5>
                <input type="file" name="bukti" required>
                <button type="submit" class="greenbutton">Kirim Bukti Pembayaran</button>
            </form>
        </div>
        <div class="card-footer">
            <a href="/home">Kembali ke Beranda</a>
        </div>
    </div>
    </div>
