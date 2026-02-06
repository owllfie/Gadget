<div class="container center">
    <div class="card">
        <h1 class="textwhite">Register</h1>

        @if (session('status'))
            <div class="alert alert-success"
                style="color: #d4edda; background-color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form id="registerForm" action="/register" method="POST" novalidate>
            @csrf

            <div class="step active" data-step="1">
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>
                <div>
                    <label>Jenis Kelamin</label>
                    <select name="jeniskelamin" required>
                        <option disabled selected hidden>Pilih Jenis Kelamin</option>
                        <option value="1">Laki-Laki</option>
                        <option value="2">Perempuan</option>
                        <option value="3">Lainnya</option>
                    </select>
                </div>
                <div>
                    <button type="button" class="buttonadd" id="next1">Next</button>
                </div>
            </div>

            <div class="step" data-step="2">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="justify">
                    <button type="button" class="buttondelete" id="back2">Back</button>
                    <button type="button" class="buttonadd" id="next2">Next</button>
                </div>
            </div>

            <div class="step" data-step="3">
                <div>
                    <label>Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div>
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required>
                </div>
                <div class="justify">
                    <button type="button" class="btn btn-secondary buttondelete" id="back3">Back</button>
                    <button type="submit" class="btn btn-success buttonsave" id="submitBtn">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>
