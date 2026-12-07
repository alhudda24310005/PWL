<div class="mb-3">
    <label for="level_id" class="form-label">Level</label>
    <select id="level_id" name="level_id" required @class(['form-select', 'is-invalid' => $errors->has('level_id')])>
        <option value="">- Pilih Level -</option>
        @foreach ($levels as $item)
            <option value="{{ $item->level_id }}" @selected(old('level_id', $user?->level_id) == $item->level_id)>
                {{ $item->level_nama }}
            </option>
        @endforeach
    </select>
    @error('level_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username', $user?->username) }}"
           required minlength="3" maxlength="20" autocomplete="off"
           data-rule-remote="{{ route('user.check_username', ['ignore' => $user?->user_id]) }}"
           @class(['form-control', 'is-invalid' => $errors->has('username')])>
    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $user?->nama) }}"
           required maxlength="100"
           @class(['form-control', 'is-invalid' => $errors->has('nama')])>
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" id="password" name="password" minlength="5" autocomplete="new-password"
           @required(! $user)
           @class(['form-control', 'is-invalid' => $errors->has('password')])>
    @if ($user)
        <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
    @endif
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>