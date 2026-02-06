<div class="main-content-wrapper body">
    <h1 align="center">Product Comparison</h1>

    <div style="display: flex; justify-content: center; align-items: stretch; gap: 10px; margin-top: 30px;">
        
        <!-- Product 1 -->
        <div style="background: #2a2b38; padding: 20px; border-radius: 10px; flex: 1; color: white; border: 1px solid #444; max-width: 45%;">
            <img src="/storage/{{ $p1->foto }}" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px; margin-bottom: 20px;">
            <h2 style="color: #4CAF50;">{{ $p1->nama_produk }}</h2>
            <hr style="border-color: #555;">
            <p><strong>Price:</strong> Rp. {{ number_format($p1->harga) }}</p>
            <p><strong>Category:</strong> {{ $p1->category_name }}</p>
            <p><strong>Stock:</strong> {{ $p1->stok }}</p>
            <p><strong>Rating:</strong> {{ $p1->rating ?? 0 }} / 5</p>
            
            <a href="/beli/{{ $p1->id }}">
                <button class="greenbutton" style="width: 100%; margin-top: 10px;">View Details</button>
            </a>
        </div>

        <!-- Product 2 -->
        <div style="background: #2a2b38; padding: 20px; border-radius: 10px; flex: 1; color: white; border: 1px solid #444; max-width: 45%;">
            <img src="/storage/{{ $p2->foto }}" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px; margin-bottom: 20px;">
            <h2 style="color: #4CAF50;">{{ $p2->nama_produk }}</h2>
            <hr style="border-color: #555;">
            <p><strong>Price:</strong> Rp. {{ number_format($p2->harga) }}</p>
            <p><strong>Category:</strong> {{ $p2->category_name }}</p>
            <p><strong>Stock:</strong> {{ $p2->stok }}</p>
            <p><strong>Rating:</strong> {{ $p2->rating ?? 0 }} / 5</p>
            
            <a href="/beli/{{ $p2->id }}">
                <button class="greenbutton" style="width: 100%; margin-top: 10px;">View Details</button>
            </a>
        </div>

    </div>
    
    <div align="center" style="margin-top: 30px;">
        <a href="/produk" class="redbutton" style="text-decoration: none; padding: 10px 20px;">Back to List</a>
    </div>
</div>
