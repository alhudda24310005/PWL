{{--
    Form upload Excel di dalam modal (Jobsheet 08), dipakai bersama oleh semua menu.
    Parameter: $judul, $action (URL simpan), $template (URL unduh template), $kolom (urutan kolom).
    enctype multipart/form-data wajib agar file ikut terkirim.
--}}
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" data-import>
    @csrf
    <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-upload me-1"></i> Import Data {{ $judul }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Template</label>
            <div>
                <a href="{{ $template }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel"></i> Unduh Template
                </a>
            </div>
            <div class="form-text">
                Isi data mulai baris ke-2 dengan urutan kolom:
                <code>{{ implode(', ', $kolom) }}</code>.
            </div>
        </div>
        <div class="mb-3">
            <label for="file_import" class="form-label">Pilih File</label>
            {{-- accept hanya membantu memfilter dialog file; pemeriksaan sebenarnya ada di server --}}
            <input type="file" id="file_import" name="file_import" class="form-control"
                   accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
            <div class="form-text">Format .xlsx, ukuran maksimal 1 MB.</div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Upload</button>
    </div>
</form>