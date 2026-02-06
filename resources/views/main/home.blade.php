<div>
    <h1>Welcome, @if (session('id') > 0)
            {{ session('username') }}
        @else
            Guest
        @endif
    </h1>
    <h2>Recommended Product</h2>
</div>
<div class="card-list-container" id="productList">
    <?php foreach($isi as $a){ ?>
    <div class="cardproduct">
        <h3 class="card-title">{{ $a->nama_produk }}</h3>
        <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama_produk }}" class="cimage">
        <p>Kategori: {{ $a->category }}</p>
        <p>Harga: Rp {{ number_format($a->harga, 0, ',', '.') }}</p>
        <p>Stok: {{ $a->stok }}</p>
        <p>Terjual: {{ $a->jumlah_pembelian }}</p>
        @if($a->stok > 0)
        <a href="/beli/{{ $a->id }}"><button class="card-button">Detail</button></a>
        <form action="/addcart" method="POST">
            @csrf
            <input type="hidden" name="id_produk" value="{{ $a->id }}">
            <button class="card-button">Add to Cart</button>
        </form>
        @else
        <button class="logout" disabled>Stok Habis</button>
        @endif
    </div>
    <?php } ?>
</div>
