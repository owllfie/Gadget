<div class="card" style="max-width: 800px; width: 100%;">
    <div class="card-header">
        <h4 class="fw-bold">Checkout Review</h4>
    </div>
    <form action="/checkout/process" method="POST">
        @csrf
        <div class="card-body">
            <h5>Items to Buy:</h5>
            <table border="1" width="100%" class="mb-3"
                style="margin-top: 10px; background-color: #250fa5; color: #fff;">
                <thead>
                    <tr align="center">
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr align="center">
                            <td class="d-flex align-items-center justify-content-center p-2">
                                <img src="{{ asset('storage/' . $item->foto) }}" width="50"
                                    style="margin-right: 10px; border-radius: 4px;">
                                {{ $item->nama_produk }}
                            </td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <input type="hidden" name="cart_ids[]" value="{{ $item->id }}">
                    @endforeach
                </tbody>
            </table>

            <div class="checkoutleft mt-4" style="margin-top: 20px;">
                <label>Metode Pembayaran</label>
                <select name="metode" required style="margin-bottom: 20px;">
                    <option value="" disabled selected hidden>Pilih Metode Pembayaran</option>
                    <option value="COD">Cash on Delivery (COD)</option>
                    <option value="GoPay">GoPay</option>
                    <option value="DANA">DANA</option>
                </select>

                <p style="margin-bottom: 20px;">Total: <strong style="color: #28a745; font-size: 1.2em;">Rp
                        {{ number_format($total, 0, ',', '.') }}</strong></p>

                <button type="submit" class="greenbutton" style="width: 100%;">Confirm & Pay</button>
            </div>
        </div>
    </form>
    <div class="card-footer" style="margin-top: 10px;">
        <a href="/cart"><button type="button" class="whitebutton" style="width: 100%;">Cancel</button></a>
    </div>
</div>
