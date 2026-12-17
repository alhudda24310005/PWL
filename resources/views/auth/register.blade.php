<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
</head>
<body class="register-page bg-body-secondary">
<main class="register-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><i class="bi bi-shop"></i> <b>PWL</b> POS</h1>
        </div>
        <div class="card-body register-card-body">
            <p class="register-box-msg">Daftar akun baru (Staff/Kasir)</p>

            <form action="{{ route('register.attempt') }}" method="POST" id="form-register">
                @csrf
                <div class="input-group mb-3 has-validation">
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           placeholder="Nama Lengkap" required maxlength="100"
                           @class(['form-control', 'is-invalid' => $errors->has('nama')])>
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="input-group mb-3 has-validation">
                    <input type="text" name="username" value="{{ old('username') }}"
                           placeholder="Username" required minlength="3" maxlength="20"
                           @class(['form-control', 'is-invalid' => $errors->has('username')])>
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="input-group mb-3 has-validation">
                    <input type="password" id="password" name="password"
                           placeholder="Password" required minlength="5"
                           @class(['form-control', 'is-invalid' => $errors->has('password')])>
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="input-group mb-3 has-validation">
                    <input type="password" name="password_confirmation"
                           placeholder="Konfirmasi Password" required data-rule-equalto="#password"
                           class="form-control">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Daftar
                    </button>
                </div>
            </form>

            <p class="mb-0 text-center">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/localization/messages_id.min.js"></script>
<script>
    $('#form-register').validate({
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: (element) => element.classList.add('is-invalid'),
        unhighlight: (element) => element.classList.remove('is-invalid'),
        errorPlacement: (error, element) => element.closest('.input-group').append(error[0]),
    });
</script>
</body>
</html>