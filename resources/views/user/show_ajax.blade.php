<div class="modal-header">
    <h5 class="modal-title"><i class="bi bi-person-vcard me-1"></i> Detail Data User</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
</div>
<div class="modal-body">
    <table class="table table-bordered table-sm mb-0">
        <tr><th style="width: 200px">ID</th><td>{{ $user->user_id }}</td></tr>
        <tr><th>Level</th><td>{{ $user->level?->level_nama }}</td></tr>
        <tr><th>Username</th><td>{{ $user->username }}</td></tr>
        <tr><th>Nama</th><td>{{ $user->nama }}</td></tr>
        <tr><th>Password</th><td>********</td></tr>
    </table>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>