<div class="card" style="max-width: 800px; width: 100%;">
    <form action="{{ url('/beli/' . $product->id) }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $product->id }}">
        <input type="hidden" id="harga" value="{{ $product->harga }}">

        <h4 class="fw-bold">{{ $product->nama_produk }}</h4>

        <div class="checkoutphoto">

            <div class="checkoutfoto">
                <img src="{{ asset('/storage/' . $product->foto) }}" class="img-fluid rounded-3 shadow-sm"
                    style="width: 100%; max-width: 350px; height: auto; object-fit: cover;">
            </div>

            <div class="checkoutleft">
                <label>Jumlah</label>
                <div class="amount">
                    <button type="button" class="whitebutton" id="kurang" style="width: 40px;">−</button>
                    <input type="number" name="jumlah" id="jumlah" value="1" min="1"
                        style="width: 80px; margin: 0;">
                    <button type="button" class="whitebutton" id="tambah" style="width: 40px;">+</button>
                </div>

                <label>Metode Pembayaran</label>
                <select name="metode" required style="margin-bottom: 20px;">
                    <option value="" disabled selected hidden>Pilih Metode Pembayaran</option>
                    <option value="COD">Cash on Delivery (COD)</option>
                    <option value="GoPay">GoPay</option>
                    <option value="DANA">DANA</option>
                    <optgroup label="Instalment (0% Fee)">
                        <option value="Instalment 3x">Cicilan 3x (Rp {{ number_format(ceil($product->harga / 3), 0, ',', '.') }}/bln)</option>
                        <option value="Instalment 6x">Cicilan 6x (Rp {{ number_format(ceil($product->harga / 6), 0, ',', '.') }}/bln)</option>
                        <option value="Instalment 12x">Cicilan 12x (Rp {{ number_format(ceil($product->harga / 12), 0, ',', '.') }}/bln)</option>
                    </optgroup>
                </select>

                <p style="margin-bottom: 5px;">Harga Satuan: <strong>Rp
                        {{ number_format($product->harga, 0, ',', '.') }}</strong></p>
                <p style="margin-bottom: 20px;">Subtotal: <strong id="total"
                        style="color: #28a745; font-size: 1.2em;">Rp
                        {{ number_format($product->harga, 0, ',', '.') }}</strong></p>

                <button type="submit" class="greenbutton" style="width: 100%;">Beli</button>
                <a href="/produk"><button type="button" class="whitebutton" style="width: 100%;">Kembali</button></a>
            </div>
        </div>
    </form>
</div>
