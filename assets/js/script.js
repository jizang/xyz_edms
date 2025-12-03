// 編輯備註
function editNote(id, note) {
    $('#fileId').val(id);
    $('#noteText').val(note);
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function saveNote() {
    $.post('actions/update_note.php', $('#noteForm').serialize(), function(res) {
        if(res.status === 'success') {
            Swal.fire('成功', '備註已更新', 'success').then(() => location.reload());
        } else {
            Swal.fire('錯誤', res.msg, 'error');
        }
    }, 'json');
}

// 刪除檔案
function deleteFile(id) {
    Swal.fire({
        title: '確定刪除?',
        text: "此操作無法復原！",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: '刪除',
        cancelButtonText: '取消'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('actions/delete_file.php', {id: id}, function(res) {
                if(res.status === 'success') {
                    Swal.fire('已刪除', '', 'success').then(() => location.reload());
                } else {
                    Swal.fire('失敗', res.msg, 'error');
                }
            }, 'json');
        }
    });
}