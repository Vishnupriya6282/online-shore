<?php
include 'includes/header.php';
include '../config/db.php';

// Handle Add/Edit/Delete
$message = '';
$edit_category = null;

// Delete Category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM categories WHERE id=$id");
    $message = "Category deleted successfully!";
}

// Edit Category - Fetch Data
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM categories WHERE id=$id");
    $edit_category = $result->fetch_assoc();
}

// Add or Update Category
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        $id = intval($_POST['id']);
        $sql = "UPDATE categories SET name='$name', description='$description' WHERE id=$id";
        if ($conn->query($sql))
            $message = "Category updated successfully!";
    }
    else {
        // Insert
        $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
        if ($conn->query($sql))
            $message = "Category added successfully!";
    }
}

// Fetch All Categories
$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<div class="container">
    <h1>Manage Categories</h1>
    
    <?php if ($message): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $message; ?>
        </div>
    <?php
endif; ?>

    <div class="card">
        <h3><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h3>
        <form method="POST" action="categories.php">
            <?php if ($edit_category): ?>
                <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
            <?php
endif; ?>
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required value="<?php echo $edit_category['name'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo $edit_category['description'] ?? ''; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo $edit_category ? 'Update Category' : 'Add Category'; ?></button>
            <?php if ($edit_category): ?>
                <a href="categories.php" class="btn btn-danger" style="margin-left: 10px;">Cancel</a>
            <?php
endif; ?>
        </form>
    </div>

    <div class="card">
        <h3>Existing Categories</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 10px; text-align: left;">ID</th>
                    <th style="padding: 10px; text-align: left;">Name</th>
                    <th style="padding: 10px; text-align: left;">Description</th>
                    <th style="padding: 10px; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 10px;"><?php echo $cat['id']; ?></td>
                        <td style="padding: 10px; font-weight: bold;"><?php echo $cat['name']; ?></td>
                        <td style="padding: 10px;"><?php echo $cat['description']; ?></td>
                        <td style="padding: 10px;">
                            <a href="categories.php?edit=<?php echo $cat['id']; ?>" style="color: var(--primary-color); margin-right: 10px;">Edit</a>
                            <a href="categories.php?delete=<?php echo $cat['id']; ?>" style="color: var(--danger);" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php
endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
