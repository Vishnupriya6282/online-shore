<?php
include 'includes/header.php';
include 'config/db.php';

// Fetch Categories for Filter
$categories = $conn->query("SELECT * FROM categories");

// Initialize query components
$where_clauses = ["is_active=1"];

// Handle Search
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where_clauses[] = "(name LIKE '%$search%' OR description LIKE '%$search%')";
}

// Handle Category Filter
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $cat_id = intval($_GET['category']);
    $where_clauses[] = "category_id = $cat_id";
}

// Build Query
$where_sql = implode(' AND ', $where_clauses);
$sql = "SELECT * FROM products WHERE $where_sql ORDER BY id DESC LIMIT 20";
$result = $conn->query($sql);
?>

<div class="container">
    <div class="card" style="text-align: center; padding: 40px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
        <h1 style="font-size: 2.5rem; margin-bottom: 20px; color: var(--accent-color);">Welcome to LuxeStore</h1>
        
        <!-- Search Form -->
        <form action="" method="GET" style="max-width: 600px; margin: 0 auto; display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search" placeholder="Search products..." class="form-control" style="flex: 2; min-width: 200px;" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            
            <select name="category" class="form-control" style="flex: 1; min-width: 150px;">
                <option value="">All Categories</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo(isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo $cat['name']; ?>
                    </option>
                <?php
endwhile; ?>
            </select>
            
            <button type="submit" class="btn btn-primary" style="background-color: var(--accent-color); color: var(--primary-color); border: none;">Search</button>
            <?php if (isset($_GET['search']) || isset($_GET['category'])): ?>
                <a href="index.php" class="btn btn-danger" style="background-color: rgba(255,255,255,0.2); border: 1px solid white;">Clear</a>
            <?php
endif; ?>
        </form>
    </div>

    <h2 style="margin-top: 30px; border-bottom: 2px solid var(--accent-color); display: inline-block; padding-bottom: 10px;">
        <?php
if (isset($_GET['search']) || isset($_GET['category'])) {
    echo "Search Results";
}
else {
    echo "Latest Products";
}
?>
    </h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-top: 20px;">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card" style="transition: transform 0.3s ease; padding: 15px;">
                    <div style="height: 200px; overflow: hidden; border-radius: 5px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                        <?php if ($row['image']): ?>
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        <?php
        else: ?>
                            <span style="color: #ccc;">No Image</span>
                        <?php
        endif; ?>
                    </div>
                    
                    <h3 style="font-size: 1.1rem; margin-bottom: 10px;"><?php echo $row['name']; ?></h3>
                    <?php if ($row['description']): ?>
                        <p style="font-size: 0.9rem; color: #666; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo $row['description']; ?></p>
                    <?php
        endif; ?>
                    <p style="color: var(--primary-color); font-weight: bold; font-size: 1.2rem;">₹<?php echo number_format($row['price'], 2); ?></p>
                    
                    <form action="cart.php" method="POST" style="margin-top: 15px;">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                    </form>
                </div>
            <?php
    endwhile; ?>
        <?php
else: ?>
            <p>No products found. Please check back later!</p>
        <?php
endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
