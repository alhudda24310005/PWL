<button type="button" class="btn btn-info btn-sm"
        data-url="{{ route('user.show_ajax', $user->user_id) }}" onclick="modalAction(this.dataset.url)">
    <i class="bi bi-eye"></i> Detail
</button>
<button type="button" class="btn btn-warning btn-sm"
        data-url="{{ route('user.edit_ajax', $user->user_id) }}" onclick="modalAction(this.dataset.url)">
    <i class="bi bi-pencil"></i> Edit
</button>
<button type="button" class="btn btn-danger btn-sm"
        data-url="{{ route('user.delete_ajax', $user->user_id) }}" data-name="{{ $user->username }}"
        onclick="deleteAction(this)">
    <i class="bi bi-trash"></i> Hapus
</button>