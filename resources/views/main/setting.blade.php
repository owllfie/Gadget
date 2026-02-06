<form action="/setting/1" method="POST" class="forms-sample" id="setting" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="id" name="id" value="{{ $setting->id }}">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Nama Perusahaan</label>
        <div class="col-sm-9">
            <input type="text" name="nama_perusahaan" class="form-control text-light" id="nama_perusahaan" value="{{ $setting->nama_perusahaan }}">
        </div>
        <label class="col-sm-3 col-form-label">Logo</label>
        <img id="preview_foto" src="{{ asset('storage/' . $setting->logo_perusahaan) }}" width="120" class="mb-2 rounded">
        <div class="col-sm-9">
            <input type="file" name="logo" class="form-control text-light" id="logo" value="{{ $setting->logo_perusahaan }}">
        </div>
        <label class="col-sm-3 col-form-label">Alamat Perusahaan</label>
        <div class="col-sm-9">
            <input type="text" name="alamat_perusahaan" class="form-control text-light" id="alamat_perusahaan" value="{{ $setting->alamat_perusahaan }}">
        </div>
        <label class="col-sm-3 col-form-label">Admin</label>
        <div class="col-sm-9">
            <input type="text" name="admin" class="form-control text-light" id="admin" value="{{ $setting->admin }}">
        </div>
        <label class="col-sm-3 col-form-label">No HP</label>
        <div class="col-sm-9">
            <input type="number" name="nomor_kontak" class="form-control text-light" id="nomor_kontak" value="{{ $setting->nomor_kontak }}">
        </div>
        <button type="submit" class="buttonsave">Save Changes</button>
    </div>
</form>
