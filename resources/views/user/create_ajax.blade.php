<form action="{{ route('user.store_ajax') }}" method="POST">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-person-plus me-1"></i> Tambah Data User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">
        @include('user.form', ['user' => null])
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    </div>
</form>