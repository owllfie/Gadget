<div class="topbar no-print">
    <div class="left">
        <div class="hamburger" onclick="toggleSidebar()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="logo">
            <a href="/home"><img src="{{ asset('/storage/' . $setting->logo_perusahaan) }}" alt="Logo" width="100%"
                    height="100%"></a>
        </div>
        <div>
            <h1>{{ $setting->nama_perusahaan }}</h1>
        </div>
    </div>

    <div class="right">
        <a href="/cart"><button class="icon-btn">Cart</button></a>
        <?php if(session('id')>0){ ?>
        <a href="/logout"><button class="icon-btn logout">Logout</button></a>
        <?php }else{ ?>
        <button class="icon-btn logout" id="login">Login</button>
        <?php } ?>
    </div>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close-button" id="closeModal">&times;</span>
        <div>
            <div class="card">
                <h1>Silahkan Login</h1>
                <form action="/login" method="POST">
                    @csrf
                    <div>
                        <input type="email" name="email" placeholder="Enter Your Email" required>
                    </div>
                    <div>
                        <input type="password" name="password" placeholder="Enter Your Password" min="8"
                            required>
                        <div style="text-align: right; margin-top: 5px;">
                            <a href="{{ route('password.request') }}" style="font-size: 12px; color: blue;">Forgot Password?</a>
                        </div>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <input type="hidden" name="captcha_mode" value="{{ $captcha_type ?? 'google' }}">
                        @if(isset($captcha_type) && $captcha_type == 'math')
                            <label>What is {{ $num1 }} + {{ $num2 }}?</label>
                            <input type="number" name="math_answer" placeholder="Answer" required>
                            @error('math_answer')
                                <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        @else
                            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                            @error('g-recaptcha-response')
                                <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>
                    <div>
                        <button type="submit" class="greenbutton">Login</button>
                    </div>
                    <p>
                        @if(session('error'))
                            <span style="color: red; font-size: 12px; display: block; margin-top: 10px;">{{ session('error') }}</span>
                        @endif

                    <div>
                        <label>
                            Don't have an account yet?
                        </label>
                        <a href="/register"><label class="textblue">Make an account</label></a>
                    </div>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="sidebar" id="sidebar">
    <a href="/guide">Guide</a>
    <a href="/produk">Product</a>
    @if(in_array('Personal Transaction', session('permissions', [])))
    <a href="/transaction">Transaction</a>
    @endif
    @if(in_array('User', session('permissions', [])))
    <a href="/user">User</a>
    @endif
    @if(in_array('Report', session('permissions', [])))
    <a href="/laporan">Sale Report</a>
    <a href="/timelaporan">Time Report</a>
    @endif
    @if(in_array('Order', session('permissions', [])))
    <a href="/pesanan">Order</a>
    @endif
    @if(in_array('Manage Access', session('permissions', [])))
    <a href="/manageaccess">Manage Access</a>
    @endif
    @if(in_array('Activity Log', session('permissions', [])))
    <a href="/activitylog">Activity Log</a>
    @endif
    @if(in_array('Setting', session('permissions', [])))
    <a href="/setting/1">Setting</a>
    @endif
    @if(in_array('Database', session('permissions', [])))
    <a href="/database/backup">Backup Database</a>
    <a href="/database/import">Import Database</a>
    @endif
</div>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }

    @if($errors->has('g-recaptcha-response') || $errors->has('math_answer') || $errors->has('email') || $errors->has('password') || session('error'))
        document.addEventListener("DOMContentLoaded", function(event) {
            var modal = document.getElementById('modal');
            if (modal) {
                modal.style.display = 'block';
            }
        });
    @endif
</script>