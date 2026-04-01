<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-list text-primary"></i> Quản lý danh mục</h2>
        
        <button type="button" class="btn btn-success shadow-sm" data-toggle="modal" data-target="#categoryModal" onclick="prepareAdd()">
            <i class="fas fa-plus-circle"></i> Thêm danh mục mới
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0" id="categoryTable">
                <thead class="bg-dark text-white">
                    <tr>
                        <th width="8%" class="text-center">ID</th>
                        <th width="25%">Tên danh mục</th>
                        <th>Mô tả</th>
                        <th width="20%" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach($categories as $cat): ?>
                        <tr id="row-<?php echo $cat->id; ?>">
                            <td class="text-center align-middle">
                                <strong>#<?php echo $cat->id; ?></strong>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-info px-3 py-2 cat-name" style="font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($cat->name); ?>
                                </span>
                            </td>
                            <td class="text-muted align-middle cat-desc">
                                <?php echo htmlspecialchars($cat->description ?? 'Không có mô tả'); ?>
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-warning mr-2 btn-edit" 
                                            data-id="<?php echo $cat->id; ?>" 
                                            data-name="<?php echo htmlspecialchars($cat->name); ?>" 
                                            data-desc="<?php echo htmlspecialchars($cat->description ?? ''); ?>"
                                            title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i> Sửa
                                    </button>
                                    <a href="/NguyenTheNgoc/Category/delete/<?php echo $cat->id; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Cảnh báo: Xóa danh mục sẽ ảnh hưởng đến các sản phẩm thuộc danh mục này!')">
                                        <i class="fas fa-trash-alt"></i> Xóa
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <p class="text-muted">Chưa có danh mục nào được tìm thấy.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Chỉnh sửa danh mục</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-id">
                <div class="form-group">
                    <label>Tên danh mục</label>
                    <input type="text" id="edit-name" class="form-control">
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea id="edit-desc" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="btnSaveCategory">Lưu thay đổi</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Xử lý khi bấm nút Sửa
    $(document).on('click', '.btn-edit', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const desc = $(this).data('desc');

        $('#modalTitle').text('Chỉnh sửa danh mục #' + id);
        $('#edit-id').val(id);
        $('#edit-name').val(name);
        $('#edit-desc').val(desc);
        
        $('#categoryModal').modal('show');
    });

    // Lưu dữ liệu AJAX
    $('#btnSaveCategory').click(function() {
        const id = $('#edit-id').val();
        const name = $('#edit-name').val();
        const desc = $('#edit-desc').val();

        if (!name) {
            alert('Ngọc ơi, tên danh mục không được để trống nhé!');
            return;
        }

        $.ajax({
            url: '/NguyenTheNgoc/CategoryApi/update/' + id,
            type: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify({
                name: name,
                description: desc
            }),
            success: function(response) {
                alert('Cập nhật thành công cho Ngọc SìTo!');
                
                // Update giao diện tức thì
                const row = $(`#row-${id}`);
                row.find('.cat-name').text(name);
                row.find('.cat-desc').text(desc || 'Không có mô tả');
                
                // Update lại data cho nút bấm
                const btn = row.find('.btn-edit');
                btn.data('name', name);
                btn.data('desc', desc);

                $('#categoryModal').modal('hide');
            },
            error: function() {
                alert('Lỗi API rồi Ngọc ơi, kiểm tra lại CategoryApiController nhé!');
            }
        });
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>