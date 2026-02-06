<h2>Keranjang Belanja</h2>
<form action="/checkout/preview" method="POST">
    @csrf
    <table border="1" width="100%">
        <thead>
            <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cart as $item)
                <tr>
                    <td>
                        <input type="checkbox" name="cart_ids[]" value="{{ $item->id }}" class="item-checkbox"
                            data-id="{{ $item->id }}">
                    </td>
                    <td>
                        <div>
                            <img src="{{ asset('storage/' . $item->foto) }}" class="rounded-3 me-3" width="70"
                                height="70">
                        </div>
                    </td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="/beli/{{ $item->id_produk }}"><button class="greenbutton">Checkout</button></a>
                        <a href="/delete/{{ $item->id }}"><button class="logout">Hapus</button></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Keranjang kamu masih kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <button type="submit" class="greenbutton">Checkout Multiple Product</button>
</form>
<h5>Total: <span id="totalHarga">Rp. {{ number_format($total, 0, ',', '.') }}</span></h5>
<script>
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAll = document.getElementById('selectAll');
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
