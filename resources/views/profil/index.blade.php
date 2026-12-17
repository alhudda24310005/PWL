@extends('layouts.template')

@section('title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-primary card-outline mb-3">
                <div class="card-header"><h3 class="card-title">Data Profil</h3></div>
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="text-center mb-3">
                            @if ($user->foto_url)
                                <img src="{{ $user->foto_url }}" alt="Foto profil" id="preview-foto"
                                     class="rounded-circle shadow-sm object-fit-cover" width="150" height="150">
                            @else
                                <img src="" alt="Foto profil" id="preview-foto"
                                     class="rounded-circle shadow-sm object-fit-cover d-none" width="150" height="150">
                                <i class="bi bi-person-circle text-secondary" id="ikon-foto" style="font-size: 150px; line-height: 1"></i>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <input type="text" class="form-control" value="{{ $user->getRoleName() }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required maxlength="100"
                                   @class(['form-control', 'is-invalid' => $errors->has('nama')])>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-0">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                                   @class(['form-control', 'is-invalid' => $errors->has('foto')])>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="form-text">Format JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Profil</button>
                        @if ($user->foto)
                            <button type="submit" form="form-hapus-foto" class="btn btn-outline-danger">
                                <i class="bi bi-trash"></i> Hapus Foto
                            </button>
                        @endif
                    </div>
                </form>
                <form action="{{ route('profil.foto.destroy') }}" method="POST" id="form-hapus-foto">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-warning card-outline mb-3">
                <div class="card-header"><h3 class="card-title">Ganti Password</h3></div>
                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @foreach ([
                            ['password_lama', 'Password Lama', 'current-password'],
                            ['password', 'Password Baru', 'new-password'],
                            ['password_confirmation', 'Ulangi Password Baru', 'new-password'],
                        ] as [$name, $label, $autocomplete])
                            <div class="mb-3">
                                <label for="{{ $name }}" class="form-label">{{ $label }}</label>
                                <input type="password" id="{{ $name }}" name="{{ $name }}" required
                                       autocomplete="{{ $autocomplete }}"
                                       @class(['form-control', 'is-invalid' => $errors->has($name)])>
                                @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-key"></i> Ganti Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    document.getElementById('foto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const preview = document.getElementById('preview-foto');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        document.getElementById('ikon-foto')?.remove();
    });
</script>
@endpush