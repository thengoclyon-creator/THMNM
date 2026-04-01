<?php include 'app/views/shares/header.php'; ?>

<div class="container">
    <h2>Quản lý sản phẩm bằng jQuery - Ngọc SìTo</h2>
    
    <div id="product-form" style="background: #f4f4f4; padding: 20px; border-radius: 8px;">
        <input type="text" id="name" placeholder="Tên sản phẩm">
        <input type="number" id="price" placeholder="Giá">
        <input type="number" id="category_id" placeholder="ID Danh mục">
        <textarea id="description" placeholder="Mô tả"></textarea>
        <button id="btnSubmit">Thêm nhanh</button>
    </div>

    <table class="table" id="product-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Hàm gọi API lưu sản phẩm
    $('#btnSubmit').on('click', function() {
        const data = {
            name: $('#name').val(),
            price: $('#price').val(),
            category_id: $('#category_id').val(),
            description: $('#description').val()
        };

        $.ajax({
            url: '/NguyenTheNgoc/Product/save',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            xhrFields: { withCredentials: true }, // Để giữ Session Admin của Ngọc
            success: function(res) {
                alert(res.message);
                location.reload(); // Thêm xong load lại trang cho nhanh
            }
        });
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>