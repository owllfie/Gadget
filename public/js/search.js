document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const productList = document.getElementById('productList');
    const productTableBody = document.getElementById('produkBody'); // For admin view table

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value;
            fetchProducts(query);
        });
    }

    function fetchProducts(query) {
        fetch(`/api/produk?search=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                updateView(data);
            })
            .catch(error => console.error('Error fetching products:', error));
    }

    function updateView(products) {
        // Check if we are in Card View (Customer)
        if (productList) {
            productList.innerHTML = '';
            products.forEach(product => {
                const card = createProductCard(product);
                productList.innerHTML += card;
            });
        }

        // Check if we are in Table View (Admin)
        if (productTableBody) {
            productTableBody.innerHTML = '';
            products.forEach((product, index) => {
                const row = createProductRow(product, index + 1);
                productTableBody.innerHTML += row;
            });
        }
    }

    function createProductCard(product) {
        // Format price
        const price = new Intl.NumberFormat('id-ID').format(product.harga);
        // Assuming asset path needs to be handled. In JS we often hardcode the base or pass it from blade.
        // For simplicity, we assume storage/ path.
        const imagePath = `/storage/${product.foto}`;

        return `
            <div class="cardproduct">
                <h3 class="card-title">${product.nama_produk}</h3>
                <img src="${imagePath}" alt="${product.nama_produk}" class="cimage">
                <p>Kategori: ${product.category}</p>
                <p>Harga: Rp ${price}</p>
                <p>Stok: ${product.stok}</p>
                ${product.stok > 0 ? 
                    `<a href="/beli/${product.id}"><button class="card-button">Detail</button></a>` : 
                    `<button class="card-button" style="background-color: gray; cursor: not-allowed;" disabled>Stok Habis</button>`
                }
            </div>
        `;
    }

    function createProductRow(product, index) {
        const price = new Intl.NumberFormat('id-ID').format(product.harga);
        const imagePath = `/storage/${product.foto}`;

        return `
            <tr align="center">
                <td>${index}</td>
                <td>${product.nama_produk}</td>
                <td><img src="${imagePath}" width="100"></td>
                <td>${product.category}</td>
                <td>Rp ${price}</td>
                <td>${product.stok}</td>
                <td>
                    <button class="btn btn-warning btn-sm edit-btn" data-id="${product.id}">Edit</button>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="${product.id}">Hapus</button>
                </td>
            </tr>
        `;
    }
});
