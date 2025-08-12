<?php include '../admin_header.php'; ?>
<?php
require_once '../../config/database.php';
// Lấy danh mục để filter và chọn khi thêm/sửa sản phẩm
$cat_stmt = $pdo->query('SELECT * FROM categories ORDER BY category_name');
$categories = $cat_stmt->fetchAll();
// Lấy danh sách sản phẩm kèm tên danh mục
$sql = 'SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC';
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Product Management</h1>
    <?php if ($msg === 'added'): ?>
        <div class="alert alert-success">Product added successfully!</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-success">Product updated successfully!</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-success">Product deleted successfully!</div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product List</h6>
            <a href="add_form.php" class="btn btn-success btn-sm float-right">Add product</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Image</th>
                                <!-- Removed Stock column -->
                                <th>Created At</th>
                                <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                                <tr><td colspan="8" class="text-center">No products found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                        <td><?= $p['product_id'] ?></td>
                                        <td><?= htmlspecialchars($p['product_name']) ?></td>
                                        <td><?= number_format($p['price'], 0, ',', '.') ?>₫</td>
                                        <td><?= htmlspecialchars($p['category_name']) ?></td>
                                        <td>
                                            <?php
                                            $imgMap = [
                                                9 => 'assets/images/d1d3b908520962825370f2ed9fbca2fa.jpg',
                                                8 => 'assets/images/1walllet.5.jpg',
                                                7 => 'assets/images/1wallet.2.jpg',
                                                6 => 'assets/images/3wallet.1.jpg',
                                                5 => 'assets/images/3wallet.jpg',
                                            ];
                                            $imgSrc = $imgMap[$p['product_id']] ?? $p['image_url'];
                                            if ($imgSrc):
                                                echo '<img src="../../' . htmlspecialchars($imgSrc) . '" width="60">';
                                            endif;
                                            ?>
                                        </td>
                                        <td><?= $p['created_at'] ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $p['product_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="delete.php?id=<?= $p['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                                            <a href="images.php?id=<?= $p['product_id'] ?>" class="btn btn-info btn-sm">Images</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../admin_footer.php'; ?>
