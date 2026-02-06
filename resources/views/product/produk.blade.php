<div class="main-content-wrapper body">
    <h1 align="center">List Produk</h1>
    
    <?php if(in_array('Export Import Product', session('permissions', []))) { ?>
    <div style="display: flex; gap: 10px; margin-bottom: 15px; align-items: center;">
        <a href="/product/export" class="greenbutton" style="text-decoration: none; padding: 8px 16px; display: inline-block;">
            Export Products
        </a>
        <form action="/product/import" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center; margin: 0;">
            @csrf
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="padding: 5px; background: #2a2b2f; color: white; border: 1px solid #444; border-radius: 5px;">
            <button type="submit" class="buttonadd" style="padding: 8px 16px;">
                Import Products
            </button>
        </form>
    </div>
    <?php } ?>
    
    <div class="search-wrapper" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <input type="text" id="searchInput" placeholder="Search product..." value="{{ $search ?? '' }}">
        <input type="hidden" id="rate_id_produk">

        <div class="sort-group" style="display: flex; gap: 10px; align-items: center;">
            <label for="sortOrder">Sort By:</label>
            <select id="sortOrder" class="form-control"
                style="width: auto; background: #2a2b2f; color: white; border-radius: 5px; padding: 5px;">
                <option value="desc">Newest</option>
                <option value="asc">Oldest</option>
                <option value="rating">Highest Rating</option>
                <option value="category_name">Category A-Z</option>
            </select>
        </div>

        <meta name="user-role" content="{{ session('role') }}">
    </div>
    <?php if(session('role')=='2' ||  session('role')=='3' || session('role')=='5'){ ?>
    
    <?php if(session('role') == '5') { ?>
    <div class="tabs-container" style="margin-bottom: 20px;">
        <button class="tab-button active" data-tab="existing" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 5px 5px 0 0; margin-right: 5px;">Existing Products</button>
        <button class="tab-button" data-tab="history" style="padding: 10px 20px; background: #555; color: white; border: none; cursor: pointer; border-radius: 5px 5px 0 0; margin-right: 5px;">Product History</button>
        <button class="tab-button" data-tab="deleted" style="padding: 10px 20px; background: #555; color: white; border: none; cursor: pointer; border-radius: 5px 5px 0 0;">Deleted Products</button>
    </div>
    
    <div id="existingTab" class="tab-content" style="display: block;">
    <?php } ?>
    
        <table border="1" width="100%" class="table tdark" id="produkTable">
            <thead>
                <tr align="center">
                    <th>No</th>
                    <th width="20%">Nama Produk</th>
                    <th width="20%">Foto</th>
                    <th width="10%">Kategori</th>
                    <th width="10%">Tanggal</th>
                    <?php if(session('role') == '5') { ?>
                    <th width="10%">Created By</th>
                    <th width="10%">Updated By</th>
                    <?php } ?>
                    <th width="10%">Harga</th>
                    <th width="5%">Stok</th>
                    <th width="5%">Aksi</th>
                </tr>
            </thead>
            <tbody id="produkBody">
            </tbody>
        </table>
        
    <?php if(session('role') == '5') { ?>
    </div>
    <!-- End Existing Products Tab -->
    <?php } ?>
    
    <?php }else{ ?>
        @if (session('error'))
            {{ session('error') }}
        @endif
        <div class="card-list-container" id="productList">
            <?php foreach($isi as $a){ ?>
            <div class="cardproduct">
                <h3 class="card-title">{{ $a->nama_produk }}</h3>
                <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama_produk }}" class="cimage">
                <p>Kategori: {{ $a->category }}</p>
                <p>Harga: Rp {{ number_format($a->harga, 0, ',', '.') }}</p>
                <p>Stok: {{ $a->stok }}</p>
                <p>Terjual: {{ $a->jumlah_pembelian }}</p>
                @if ($a->stok > 0)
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
        <?php } ?>
    
    <?php if(session('role') == '5') { ?>
    <div id="historyTab" class="tab-content" style="display: none;">
        <div style="margin-bottom: 20px;">
            <label for="historyProductSelect" style="color: white; margin-right: 10px;">Select Product:</label>
            <select id="historyProductSelect" class="form-control" style="width: auto; display: inline-block; background: #2a2b2f; color: white;">
                <option value="">Select a product to view history</option>
            </select>
        </div>
        <table border="1" width="100%" class="table tdark" id="historyTable">
            <thead>
                <tr align="center">
                    <th>Timestamp</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Updated By</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="historyBody">
                <tr><td colspan="7" align="center">Select a product to view history</td></tr>
            </tbody>
        </table>
    </div>
    <?php } ?>

    <?php if(session('role') == '5') { ?>
    <div id="deletedTab" class="tab-content" style="display: none;">
        <table border="1" width="100%" class="table tdark" id="deletedTable">
            <thead>
                <tr align="center">
                    <th>No</th>
                    <th width="20%">Nama Produk</th>
                    <th width="20%">Foto</th>
                    <th width="10%">Kategori</th>
                    <th width="10%">Deleted At</th>
                    <th width="10%">Deleted By</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody id="deletedBody">
            </tbody>
        </table>
        <div class="div" id="paginateDeleted"></div>
    </div>
    <?php } ?>
    <div class="div" id="paginate"></div>
    <?php if(session('role')=='3' || session('role')=='5'){ ?>
    <div class="col-lg-6 col-12 grid-margin stretch-card" style="margin-top: 30px;">
        <h4 class="card-title">Insert New Product</h4>
        <form class="forms-sample" id="productForm">
            <div class="form-group row">
                <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Product</label>
                <div class="col-sm-9">
                    <input type="text" name="nama_produk" class="form-control text-light" id="productName"
                        placeholder="Product Name">
                </div>
            </div>
            <div class="form-group row">
                <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Category</label>
                <div class="col-sm-9">
                    <select name="kategori" class="form-control text-light" required id="productCategory">
                        <option disabled selected>Choose Category</option>
                        <option value="1">Handphone</option>
                        <option value="2">Laptop</option>
                        <option value="3">Tablet</option>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label for="exampleInputMobile" class="col-sm-3 col-form-label">Photo</label>
                <div class="col-sm-9">
                    <input type="file" class="form-control" id="productPhotoInput" accept="image/*">

                    <div id="cropperContainer" style="display:none; margin-top: 15px;">
                        <div style="max-height: 400px; overflow: hidden; background: #333; border-radius: 8px;">
                            <img id="imageToCrop" style="max-width: 100%;">
                        </div>
                        <button type="button" id="btnCropApply" class="buttonadd"
                            style="margin-top: 10px; width: 100%;">Confirm Crop</button>
                    </div>

                    <input type="hidden" name="foto" id="finalPhotoData">
                </div>
            </div>
            <div class="form-group row">
                <label for="exampleInputPassword2" class="col-sm-3 col-form-label">Price</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control text-light" id="productPrice" placeholder="Price"
                        name="harga">
                </div>
            </div>
            <button type="submit" class="greenbutton">Insert</button>
            <button type="reset" class="logout">Clear</button>
        </form>
    </div>
    <?php } ?>
    <div id="modalEdit" class="modal">
        <div class="modal-dialog" style="max-width: 650px;">
            <div class="modal-content" style="max-width: 650px; width: 90%; max-height: 85vh; overflow-y: auto;">
                <div class="modal-header">
                    <h4 class="modal-title textwhite">Edit Product</h4>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" id="editProductForm">
                        <input type="hidden" id="edit_id" name="id">

                        <div class="form-group row">
                            <label class="col-sm-12 col-form-label">Product Name</label>
                            <div class="col-sm-12">
                                <input type="text" name="nama_produk" class="form-control text-light"
                                    id="edit_nama">
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 300px;">
                                <div class="form-group">
                                    <label class="col-form-label">Photo</label>
                                    <div class="mb-2">
                                        <img id="preview_foto" src=""
                                            style="max-width: 100%; max-height: 150px; border-radius: 8px; display: block; margin: 0 auto;"
                                            class="mb-2">
                                    </div>
                                    <input type="file" class="form-control text-light" id="edit_foto"
                                        accept="image/*">

                                    <div id="cropperContainerEdit" style="display:none; margin-top: 15px;">
                                        <div
                                            style="max-height: 250px; overflow: hidden; background: #333; border-radius: 8px;">
                                            <img id="imageToCropEdit" style="max-width: 100%;">
                                        </div>
                                        <button type="button" id="btnCropApplyEdit" class="buttonadd"
                                            style="margin-top: 10px; width: 100%;">Confirm Crop</button>
                                    </div>
                                    <input type="hidden" name="foto" id="finalPhotoDataEdit">
                                </div>
                            </div>

                            <div style="flex: 1; min-width: 250px;">
                                <div class="form-group">
                                    <label class="col-form-label">Category</label>
                                    <select name="kategori" class="form-control text-light" required
                                        id="edit_kategori">
                                        <option disabled selected>Choose Category</option>
                                        <option value="1">Handphone</option>
                                        <option value="2">Laptop</option>
                                        <option value="3">Tablet</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">Price</label>
                                    <input type="number" name="harga" class="form-control text-light"
                                        id="edit_harga">
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label">Stock</label>
                                    <input type="number" name="stok" class="form-control text-light"
                                        id="edit_stok">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer"
                            style="border-top: none; justify-content: flex-end; padding-right: 0;">
                            <button type="submit" class="buttonsave">Save Changes</button>
                            <button type="button" id="btnCloseModal" class="buttondelete">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
            <button id="btnSubmitRating" class="greenbutton" style="width: 100%; padding: 10px;">Submit</button>
            <button onclick="document.getElementById('modalRating').style.display='none'" class="redbutton" style="width: 100%; padding: 10px; margin-top: 10px;">Cancel</button>
        </div>
    </div>
</div>
