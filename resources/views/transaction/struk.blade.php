<div class="card" style="max-width: 500px; width: 100%;">
    <div class="card-header">
        <h4>Struk Pesanan</h4>
    </div>
    <form action="/upload-bukti/{{ $a->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body bg-dark">
            <div class="mb-3">
                <p><strong>Nama Pemesan:</strong> {{ $a->nama }}</p>
                <p><strong>Nama Produk:</strong> {{ $a->nama_produk }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ $a->metode }}</p>
                <p><strong>Jumlah:</strong> {{ $a->jumlah }}</p>
                <p><strong>Harga Satuan:</strong> Rp. {{ number_format($a->harga, 0, ',', '.') }}</p>
                <hr>
                <h5>
                    <strong>Subtotal:</strong> Rp. {{ number_format($a->subtotal, 0, ',', '.') }}
                </h5>
                <h5>
                    <strong>Nomor Gopay/Dana: 1234567890</strong>
                </h5>
                <hr>
                <h5>
                    <strong>Upload Bukti Pembayaran</strong>
                </h5>
                <input type="file" name="bukti" required>
                <button type="submit" class="greenbutton">Submit</button>
            </div>
        </div>
    </form>
    <div class="card-footer">
        <a href="/home"><button class="whitebutton">Kembali ke Beranda</button></a>
    </div>
</div>
