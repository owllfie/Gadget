document.addEventListener("DOMContentLoaded", function () {
  const tableBody = document.getElementById("produkBody");
  const productList = document.getElementById("productList");
  const paginate = document.getElementById("paginate");
  const modalEdit = document.getElementById("modalEdit");
  const formEdit = document.getElementById("editProductForm");
  const searchInput = document.getElementById("searchInput");
  const filterCategory = document.getElementById("filterCategory");
  const sortOrder = document.getElementById("sortOrder");
  let selectedRating = 0;

  window.openRatingModal = function (id) {
    let modal = document.getElementById('modalRating');

    if (!modal) {
        console.warn("Modal Rating not found in DOM, injecting...");
        const modalHTML = `
            <div id="modalRating" class="modal" style="display:none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
                <div class="modal-content" style="background-color: #2a2b38; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 400px; color: white; border-radius: 10px; text-align: center;">
                    <h2 style="margin-bottom: 20px;">Give Rating</h2>
                    <div id="starContainer" style="font-size: 30px; cursor: pointer; margin-bottom: 20px;">
                        <span data-v="1">☆</span>
                        <span data-v="2">☆</span>
                        <span data-v="3">☆</span>
                        <span data-v="4">☆</span>
                        <span data-v="5">☆</span>
                    </div>
                    <button id="btnInjectSubmitRating" class="greenbutton" style="width: 100%; padding: 10px;">Submit</button>
                    <button id="btnInjectCancelRating" class="redbutton" style="width: 100%; padding: 10px; margin-top: 10px;">Cancel</button>
                </div>
            </div>`;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        modal = document.getElementById('modalRating');

        document.getElementById('btnInjectCancelRating').addEventListener('click', () => modal.style.display = 'none');
        document.getElementById('btnInjectSubmitRating').addEventListener('click', async function () {
             const id_produk_val = document.getElementById('rate_id_produk').value;
             if (selectedRating <= 0) return alert("Pilih bintang dulu!");
             try {
                const response = await fetch('/api/store-review', {
                    method: 'POST',
                    headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ id_produk: id_produk_val, rating: selectedRating })
                });
                const data = await response.json();
                alert(data.message);
                location.reload();
             } catch (error) { console.error("Error:", error); }
        });

        const stars = modal.querySelectorAll('#starContainer span');
        stars.forEach(star => {
            star.addEventListener('click', function () {
                selectedRating = this.dataset.v;
                stars.forEach(s => s.innerText = s.dataset.v <= selectedRating ? '⭐' : '☆');
            });
        });
    }

    selectedRating = 0;
    const stars = document.querySelectorAll('#starContainer span');
    if(stars.length > 0) stars.forEach(s => s.innerText = '☆');
    
    const inputId = document.getElementById('rate_id_produk');
    if (inputId) inputId.value = id;
    
    modal.style.display = 'block';
  };

  const starContainer = document.getElementById('starContainer');
  if (starContainer) {
      const stars = starContainer.querySelectorAll('span');
      stars.forEach(star => {
        star.addEventListener('click', function () {
          selectedRating = this.dataset.v;
          stars.forEach(s => {
            s.innerText = s.dataset.v <= selectedRating ? '⭐' : '☆';
          });
        });
      });
  }

  window.addToCart = function (id) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/addcart';

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);

    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'id_produk';
    idInput.value = id;
    form.appendChild(idInput);

    document.body.appendChild(form);
    form.submit();
  };

  document.getElementById('btnSubmitRating')?.addEventListener('click', async function () {
    const id_produk = document.getElementById('rate_id_produk').value;
    if (selectedRating <= 0) return alert("Pilih bintang dulu!");

    try {
      const response = await fetch('/api/store-review', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ id_produk, rating: selectedRating })
      });
      const data = await response.json();
      alert(data.message);
      location.reload();
    } catch (error) {
      console.error("Error:", error);
    }
  });
  function loadProduk() {
    const search = searchInput?.value || "";
    const category = filterCategory?.value || "";
    const sort = sortOrder?.value || "desc";
    const params = new URLSearchParams({ search, category, sort });

    fetch(`/api/produk?${params.toString()}`)
      .then(response => response.json())
      .then(data => renderPagination(data, 6))
      .catch(error => console.error("Load Error:", error));
  }

  function renderPagination(data, rowsPerPage = 6) {
    let currentPage = 1;
    const totalPages = Math.ceil(data.length / rowsPerPage);

    function displayList(page) {
      if (tableBody) tableBody.innerHTML = "";
      if (productList) productList.innerHTML = "";

      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;
      const items = data.slice(start, end);
      const userRole = document.querySelector('meta[name="user-role"]')?.getAttribute('content');
      const userPermissions = JSON.parse(document.querySelector('meta[name="user-permissions"]')?.getAttribute('content') || '[]');

      items.forEach((produk, index) => {
        const fotoUrl = `/storage/${produk.foto}`;
        const ratingNum = Number(produk.rating || 0);
        const starRating = "⭐".repeat(Math.round(ratingNum)) || "No Rating";

        if (tableBody) {
          let actionButtons = `<button data-produk-id="${produk.id}" class="greenbutton">Edit</button>`;
          if (userRole !== '2') {
            actionButtons += `<button data-produk-id="${produk.id}" class="redbutton">Delete</button>`;
          }
          const row = document.createElement("tr");
          row.innerHTML = `
            <td>${start + index + 1}</td>
            <td>${produk.nama_produk}</td>
            <td><img src="${fotoUrl}" width="80" style="border-radius:8px;"></td>
            <td>${produk.category}</td>
            <td>${produk.created_at}</td>
            ${userRole === '5' ? `<td>${produk.created_by || '-'}</td>` : ''}
            ${userRole === '5' ? `<td>${produk.updated_by || '-'}</td>` : ''}
            <td>Rp. ${Number(produk.harga).toLocaleString("id-ID")}</td>
            <td>${produk.stok}</td>
            <td>${actionButtons}</td>
          `;
          tableBody.appendChild(row);
        }

        if (productList) {
          const card = document.createElement("div");
          card.className = "cardproduct";
          const isChecked = window.compareList && window.compareList.includes(produk.id);
          
          card.innerHTML = `
            <h3 class="card-title">${produk.nama_produk}</h3>
            <img src="${fotoUrl}" class="cimage">
            <p>Kategori: ${produk.category}</p>
            <p>Rating: ${starRating} (${ratingNum.toFixed(1)})</p>
            <p>Harga: Rp. ${Number(produk.harga).toLocaleString("id-ID")}</p>
            <p style="color: #f1c40f; font-size: 13px; margin-top: -5px;">
                Cicilan mulai Rp. ${Math.ceil(produk.harga / 12).toLocaleString("id-ID")} / bln
            </p>
            <p>Stok: ${produk.stok}</p>
            <p>Terjual: ${produk.jumlah_pembelian}</p>
            
            <div style="margin: 10px 0; display: flex; align-items: center; gap: 4px;">
                <input type="checkbox" class="compare-checkbox" value="${produk.id}" ${isChecked ? 'checked' : ''} onchange="toggleCompare(${produk.id}, this)" style="margin: 0; transform: scale(1.2);">
            </div>

            <div style="display:flex; flex-direction: column; gap:8px; margin-top:10px;">
        <div style="display:flex; gap:5px;">
            <a href="/beli/${produk.id}" style="flex:1;">
                <button class="card-button" style="width:100%;">Detail</button>
            </a>
            
            ${userPermissions.includes('Cart') ? (produk.stok > 0
              ? `<button class="card-button" style="flex:1; background:#2ecc71;" onclick="addToCart(${produk.id})">Add to Cart</button>`
              : `<button class="logout" style="flex:1;" disabled>Habis</button>`)
              : ''}
        </div>

        <button class="card-button" style="background:#f1c40f; color: black;" onclick="openRatingModal(${produk.id})">
            Give Rating
        </button>
    </div>
          `;
          productList.appendChild(card);
        }
      });
    }

    // Compare Logic
    window.compareList = [];
    window.toggleCompare = function(id, checkbox) {
        if (checkbox.checked) {
            if (window.compareList.length >= 2) {
                alert("You can only compare 2 products at a time!");
                checkbox.checked = false;
                return;
            }
            window.compareList.push(id);
        } else {
            window.compareList = window.compareList.filter(pid => pid !== id);
        }
        updateCompareFloat();
    };

    function updateCompareFloat() {
        let float = document.getElementById('compareFloat');
        if (window.compareList.length > 0) {
            if (!float) {
                float = document.createElement('div');
                float.id = 'compareFloat';
                float.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background: #2a2b38; padding: 15px; border-radius: 10px; border: 1px solid #4CAF50; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.3); z-index: 9999; display: flex; align-items: center; gap: 15px;';
                document.body.appendChild(float);
            }
            float.innerHTML = `
                <span>${window.compareList.length} Selected</span>
                ${window.compareList.length === 2 ? 
                `<button class="greenbutton" onclick="window.location.href='/product/compare?p1=${window.compareList[0]}&p2=${window.compareList[1]}'">Compare Now</button>` : 
                `<span style="font-size: 12px; color: #aaa;">Select 2 to compare</span>`}
            `;
            float.style.display = 'flex';
        } else {
            if (float) float.style.display = 'none';
        }
    }

    function setupPagination() {
      if (!paginate) return;
      paginate.innerHTML = "";
      const ul = document.createElement("ul");
      ul.classList.add("pagination");
      for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement("li");
        li.classList.add("page-item");
        if (i === 1) li.classList.add("active");
        const a = document.createElement("a");
        a.classList.add("page-link");
        a.innerText = i;
        a.addEventListener("click", (e) => {
          e.preventDefault();
          currentPage = i;
          displayList(currentPage);
          document.querySelectorAll("#paginate .page-item").forEach(el => el.classList.remove("active"));
          li.classList.add("active");
        });
        li.appendChild(a);
        ul.appendChild(li);
      }
      paginate.appendChild(ul);
    }
    displayList(currentPage);
    setupPagination();
  }

  tableBody?.addEventListener("click", async function (e) {
    const id = e.target.dataset.produkId;
    if (!id) return;

    if (e.target.classList.contains("greenbutton")) {
      try {
        const response = await fetch(`/produk-json/${id}`);
        const data = await response.json();
        document.getElementById("edit_id").value = data.id;
        document.getElementById("edit_nama").value = data.nama_produk;
        document.getElementById("edit_kategori").value = data.kategori;
        document.getElementById("edit_harga").value = data.harga;
        document.getElementById("edit_stok").value = data.stok;
        const preview = document.getElementById("preview_foto");
        if (data.foto) {
          preview.src = "/storage/" + data.foto;
          preview.style.display = "block";
        }
        modalEdit.style.display = "block";
      } catch (error) { alert("Gagal ambil data"); }
    }

    if (e.target.classList.contains("redbutton")) {
      if (!confirm("Yakin hapus?")) return;
      try {
        const resp = await fetch(`/produk/${id}`, {
          method: "DELETE",
          headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content }
        });
        const res = await resp.json();
        alert(res.message);
        loadProduk();
      } catch (error) { alert("Gagal hapus"); }
    }
  });

  if (formEdit) {
    formEdit.addEventListener("submit", async function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const id = document.getElementById("edit_id").value;
      try {
        const response = await fetch(`/produk/update/${id}`, {
          method: "POST",
          headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
          body: formData
        });
        const hasil = await response.json();
        if (response.ok) {
          alert(hasil.message);
          modalEdit.style.display = "none";
          loadProduk();
        }
      } catch (error) { alert("Gagal update"); }
    });
  }
  [filterCategory, sortOrder].forEach(el => el?.addEventListener("change", loadProduk));

  let searchTimeout;
  searchInput?.addEventListener("input", () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(loadProduk, 500);
  });

  document.getElementById("btnCloseModal")?.addEventListener("click", () => modalEdit.style.display = "none");

  const tabButtons = document.querySelectorAll('.tab-button');
  const deletedBody = document.getElementById('deletedBody');
  const paginateDeleted = document.getElementById('paginateDeleted');
  const historyTab = document.getElementById('historyTab');
  const historyProductSelect = document.getElementById('historyProductSelect');
  const historyBody = document.getElementById('historyBody');

  tabButtons.forEach(button => {
    button.addEventListener('click', function() {
      const tab = this.getAttribute('data-tab');
      
      tabButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.style.background = '#555';
      });
      this.classList.add('active');
      this.style.background = '#4CAF50';
      
      if (tab === 'existing') {
        document.getElementById('existingTab').style.display = 'block';
        document.getElementById('deletedTab').style.display = 'none';
        if (historyTab) historyTab.style.display = 'none';
      } else if (tab === 'deleted') {
        document.getElementById('existingTab').style.display = 'none';
        document.getElementById('deletedTab').style.display = 'block';
        if (historyTab) historyTab.style.display = 'none';
        loadDeletedProduk();
      } else if (tab === 'history') {
        document.getElementById('existingTab').style.display = 'none';
        document.getElementById('deletedTab').style.display = 'none';
        if (historyTab) {
            historyTab.style.display = 'block';
            loadHistoryProductOptions();
        }
      }
    });
  });

  function loadDeletedProduk() {
    if (!deletedBody) return;
    
    fetch('/api/deleted-products')
      .then(response => response.json())
      .then(data => {
        deletedBody.innerHTML = '';
        
        if (data.length === 0) {
          const row = document.createElement('tr');
          row.innerHTML = `<td colspan="7" style="text-align: center; padding: 20px;">No deleted products</td>`;
          deletedBody.appendChild(row);
          return;
        }
        
        data.forEach((produk, index) => {
          const fotoUrl = `/storage/${produk.foto}`;
          const row = document.createElement('tr');
          row.innerHTML = `
            <td>${index + 1}</td>
            <td>${produk.nama_produk}</td>
            <td><img src="${fotoUrl}" width="80" style="border-radius:8px;"></td>
            <td>${produk.category}</td>
            <td>${produk.deleted_at}</td>
            <td>${produk.deleted_by_name || '-'}</td>
            <td>
              <button class="greenbutton restore-btn" data-id="${produk.id}">Restore</button>
              <button class="redbutton permanent-delete-btn" data-id="${produk.id}">Delete Permanently</button>
            </td>
          `;
          deletedBody.appendChild(row);
        });
      })
      .catch(error => console.error('Error loading deleted products:', error));
  }

  deletedBody?.addEventListener('click', async function(e) {
    if (e.target.classList.contains('restore-btn')) {
      const id = e.target.getAttribute('data-id');
      if (!confirm('Restore this product?')) return;
      
      try {
        const response = await fetch(`/produk/restore/${id}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        });
        const result = await response.json();
        
        if (response.ok) {
          alert(result.message);
          loadDeletedProduk();
          loadProduk();
        } else {
          alert('Error: ' + result.message);
        }
      } catch (error) {
        console.error('Restore error:', error);
        alert('Failed to restore product: ' + error.message);
      }
    }
    
    if (e.target.classList.contains('permanent-delete-btn')) {
      const id = e.target.getAttribute('data-id');
      if (!confirm('Permanently delete this product? This cannot be undone!')) return;
      
      try {
        const response = await fetch(`/produk/permanent/${id}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        });
        const result = await response.json();
        alert(result.message);
        loadDeletedProduk();
      } catch (error) {
        alert('Failed to delete product permanently');
      }
    }
  });

  loadProduk();

  function loadHistoryProductOptions() {
      if (!historyProductSelect) return;
      
      fetch('/api/produk?sort=category_name')
          .then(res => res.json())
          .then(data => {
              historyProductSelect.innerHTML = '<option value="">Select a product to view history</option>';
              data.forEach(p => {
                  const option = document.createElement('option');
                  option.value = p.id;
                  option.textContent = `${p.nama_produk} (${p.category})`;
                  historyProductSelect.appendChild(option);
              });
          })
          .catch(err => console.error(err));
  }

  if (historyProductSelect) {
      historyProductSelect.addEventListener('change', function() {
          const id = this.value;
          if (id) {
              loadProductHistory(id);
          } else {
              if (historyBody) historyBody.innerHTML = '<tr><td colspan="7" align="center">Select a product to view history</td></tr>';
          }
      });
  }

  function loadProductHistory(id) {
      if (!historyBody) return;
      historyBody.innerHTML = '<tr><td colspan="7" align="center">Loading...</td></tr>';

      fetch(`/api/product-history/${id}`)
          .then(res => res.json())
          .then(data => {
              historyBody.innerHTML = '';
              if (data.length === 0) {
                  historyBody.innerHTML = '<tr><td colspan="7" align="center">No history found for this product</td></tr>';
                  return;
              }

              data.forEach(h => {
                  const date = new Date(h.created_at).toLocaleString();
                  const row = document.createElement('tr');
                  row.innerHTML = `
                      <td>${date}</td>
                      <td>${h.nama_produk}</td>
                      <td>${h.category}</td>
                      <td>Rp. ${Number(h.harga).toLocaleString("id-ID")}</td>
                      <td>${h.stok}</td>
                      <td>${h.updated_by_name || '-'}</td>
                      <td>
                          <button class="greenbutton revert-btn" data-id="${h.id}">Revert to this</button>
                      </td>
                  `;
                  historyBody.appendChild(row);
              });
          })
          .catch(err => {
              console.error(err);
              historyBody.innerHTML = '<tr><td colspan="7" align="center">Error loading history</td></tr>';
          });
  }

  if (historyBody) {
      historyBody.addEventListener('click', async function(e) {
          if (e.target.classList.contains('revert-btn')) {
              const id = e.target.getAttribute('data-id');
              if (!confirm('Are you sure you want to revert the product to this version? Current state will be saved as new history.')) return;

              try {
                  const response = await fetch(`/api/product-revert/${id}`, {
                      method: 'POST',
                      headers: {
                          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                      }
                  });
                  const result = await response.json();

                  if (response.ok) {
                      alert(result.message);
                      // Reload history to show the new snapshot
                      const productId = historyProductSelect.value;
                      loadProductHistory(productId);
                      // Also reload main product list if we switch back
                      loadProduk();
                  } else {
                      alert('Error: ' + result.message);
                  }
              } catch (error) {
                  console.error(error);
                  alert('Revert failed');
              }
          }
      });
  }
});