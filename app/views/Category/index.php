<?php include 'app/views/shares/header.php'; ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-list"></i> Quản lý danh mục</h2>
        <a href="/NguyenTheNgoc/Category/add" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm danh mục mới
        </a>
    </div>

    <table class="table table-hover shadow-sm" style="background: white; border-radius: 10px; overflow: hidden;">
        <thead class="thead-dark">
            <tr>
                <th width="5%">ID</th>
                <th width="25%">Tên danh mục</th>
                <th>Mô tả</th>
                <th width="15%" class="text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach($categories as $cat): ?>
                <tr>
                    <td><strong>#<?php echo $cat->id; ?></strong></td>
                    <td><span class="badge badge-info p-2"><?php echo htmlspecialchars($cat->name); ?></span></td>
                    <td class="text-muted"><?php echo htmlspecialchars($cat->description); ?></td>
                    <td class="text-center">
                        <a href="/NguyenTheNgoc/Category/edit/<?php echo $cat->id; ?>" class="btn btn-warning btn-sm" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/NguyenTheNgoc/Category/delete/<?php echo $cat->id; ?>" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Xóa danh mục sẽ ảnh hưởng đến sản phẩm! Bạn chắc chứ?')" title="Xóa">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center py-4">Chưa có danh mục nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="mt-3">
        <a href="/NguyenTheNgoc/Product" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại trang sản phẩm
        </a>
    </div>
</div>
<?php include 'app/views/shares/footer.php'; ?>