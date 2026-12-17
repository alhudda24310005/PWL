<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
</head>
<body class="login-page bg-body-secondary">
<main class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><i class="bi bi-shop"></i> <b>PWL</b> POS</h1>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan login untuk memulai sesi Anda</p>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" id="form-login">
                @csrf
                <div class="input-group mb-3 has-validation">
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           placeholder="Username" required maxlength="20" autofocus autocomplete="username"
                           @class(['form-control', 'is-invalid' => $errors->has('username')])>
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="input-group mb-3 has-validation">
                    <input type="password" id="password" name="password"
                           placeholder="Password" required autocomplete="current-password"
                           @class(['form-control', 'is-invalid' => $errors->has('password')])>
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row align-items-center">
                    <div class="col-7">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                   value="1" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                    </div>
                    <div class="col-5 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </div>
                </div>
            </form>
            <p class="mb-0 mt-3 text-center">
    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
</p>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/localization/messages_id.min.js"></script>
<script>
    $('#form-login').validate({
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: (element) => element.classList.add('is-invalid'),
        unhighlight: (element) => element.classList.remove('is-invalid'),
        errorPlacement: (error, element) => element.closest('.input-group').append(error[0]),
    });
</script>
</body>
</html>