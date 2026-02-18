<?php
include 'includes/header.php';
include '../config/db.php';

$message = '';
$edit_product = null;

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id=$id");
    $message = "Product deleted successfully!";
}

// Handle Edit Fetch
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $edit_product = $result->fetch_assoc();
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = intval($_POST['category_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $image_path = $edit_product['image'] ?? '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "assets/images/uploads/" . $file_name;
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = intval($_POST['id']);
        $sql = "UPDATE products SET category_id='$category_id', name='$name', description='$description', price='$price', stock='$stock', image='$image_path', is_active='$is_active' WHERE id=$id";
        if ($conn->query($sql))
            $message = "Product updated successfully!";
    }
    else {
        // Insert
        $sql = "INSERT INTO products (category_id, name, description, price, stock, image, is_active) VALUES ('$category_id', '$name', '$description', '$price', '$stock', '$image_path', '$is_active')";
        if ($conn->query($sql))
            $message = "Product added successfully!";
    }
}

// Fetch Products
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");

// Fetch Categories for Dropdown
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container">
    <h1>Manage Products</h1>
    
    <?php if ($message): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $message; ?>
        </div>
    <?php
endif; ?>

    <div class="card">
        <h3><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h3>
        <form method="POST" action="products.php" enctype="multipart/form-data">
            <?php if ($edit_product): ?>
                <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
            <?php
endif; ?>
            
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required value="<?php echo $edit_product['name'] ?? ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php
$categories->data_seek(0); // Reset pointer
while ($cat = $categories->fetch_assoc()):
?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo($edit_product && $edit_product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php
endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $edit_product['price'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" required value="<?php echo $edit_product['stock'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" <?php echo(!isset($edit_product) || $edit_product['is_active']) ? 'checked' : ''; ?>>
                    Active (Visible on Store)
                </label>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo $edit_product['description'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                <?php if ($edit_product && $edit_product['image']): ?>
                    <img src="../<?php echo $edit_product['image']; ?>" alt="Product Image" style="width: 50px; height: 50px; object-fit: cover; margin-top: 10px;">
                <?php
endif; ?>
            </div>

            <button type="submit" class="btn btn-primary"><?php echo $edit_product ? 'Update Product' : 'Add Product'; ?></button>
             <?php if ($edit_product): ?>
                <a href="products.php" class="btn btn-danger" style="margin-left: 10px;">Cancel</a>
            <?php
endif; ?>
        </form>
    </div>

    <div class="card">
        <h3>Product List</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 10px; text-align: left;">Image</th>
                    <th style="padding: 10px; text-align: left;">Name</th>
                    <th style="padding: 10px; text-align: left;">Category</th>
                    <th style="padding: 10px; text-align: left;">Price</th>
                    <th style="padding: 10px; text-align: left;">Stock</th>
                    <th style="padding: 10px; text-align: left;">Status</th>
                    <th style="padding: 10px; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($prod = $products->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 10px;">
                            <?php if ($prod['image']): ?>
                                <img src="../<?php echo $prod['image']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            <?php
    else: ?>
                                <span>No Image</span>
                            <?php
    endif; ?>
                        </td>
                        <td style="padding: 10px; font-weight: bold;"><?php echo $prod['name']; ?></td>
                        <td style="padding: 10px;"><?php echo $prod['category_name']; ?></td>
                        <td style="padding: 10px;">₹<?php echo $prod['price']; ?></td>
                        <td style="padding: 10px;"><?php echo $prod['stock']; ?></td>
                        <td style="padding: 10px;">
                            <?php echo $prod['is_active'] ? '<span style="color: green;">Active</span>' : '<span style="color: red;">Hidden</span>'; ?>
                        </td>
                        <td style="padding: 10px;">
                            <a href="products.php?edit=<?php echo $prod['id']; ?>" style="color: var(--primary-color); margin-right: 10px;">Edit</a>
                            <a href="products.php?delete=<?php echo $prod['id']; ?>" style="color: var(--danger);" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php
endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
