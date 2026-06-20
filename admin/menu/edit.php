<?php
$page_title = "Edit Menu Item";
require_once dirname(__DIR__) . '/includes/header.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$errors = [];
$success = false;

// Get current menu item data
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$menu_item = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category = $_POST['category'];
    $ingredients = trim($_POST['ingredients']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $current_image = $_POST['current_image'];
    
    // Validate inputs
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($price) || !is_numeric($price) || $price <= 0) {
        $errors[] = "Valid price is required";
    }
    
    if (empty($category) || !in_array($category, ['breakfast', 'lunch', 'dinner'])) {
        $errors[] = "Valid category is required";
    }
    
    // Handle image upload
    $image_url = $current_image;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = '../uploads/menu/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $file_name = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                // Delete old image if it exists
                if (!empty($current_image) && file_exists('../' . $current_image)) {
                    unlink('../' . $current_image);
                }
                $image_url = 'uploads/menu/' . $file_name;
            } else {
                $errors[] = "Failed to upload image";
            }
        } else {
            $errors[] = "Only JPG, PNG, and GIF images are allowed";
        }
    }
    
    // Update database if no errors
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE menu_items SET name = ?, description = ?, price = ?, category = ?, image_url = ?, ingredients = ?, is_available = ? WHERE id = ?");
        $stmt->bind_param("ssdsssii", $name, $description, $price, $category, $image_url, $ingredients, $is_available, $id);
        
        if ($stmt->execute()) {
            $success = true;
            // Update the current menu item data
            $menu_item['name'] = $name;
            $menu_item['description'] = $description;
            $menu_item['price'] = $price;
            $menu_item['category'] = $category;
            $menu_item['image_url'] = $image_url;
            $menu_item['ingredients'] = $ingredients;
            $menu_item['is_available'] = $is_available;
        } else {
            $errors[] = "Failed to update menu item: " . $conn->error;
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Menu Item</h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Menu
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success">
        Menu item updated successfully!
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="current_image" value="<?php echo $menu_item['image_url']; ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="name">Item Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($menu_item['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($menu_item['description']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">Price *</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?php echo $menu_item['price']; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category">Category *</label>
                                <select class="form-control" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="breakfast" <?php echo $menu_item['category'] == 'breakfast' ? 'selected' : ''; ?>>Breakfast</option>
                                    <option value="lunch" <?php echo $menu_item['category'] == 'lunch' ? 'selected' : ''; ?>>Lunch</option>
                                    <option value="dinner" <?php echo $menu_item['category'] == 'dinner' ? 'selected' : ''; ?>>Dinner</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="ingredients">Ingredients</label>
                        <textarea class="form-control" id="ingredients" name="ingredients" rows="2"><?php echo htmlspecialchars($menu_item['ingredients']); ?></textarea>
                        <small class="form-text text-muted">Separate ingredients with commas</small>
                    </div>
                    
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="is_available" name="is_available" value="1" <?php echo $menu_item['is_available'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_available">Available for ordering</label>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Item Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                            <label class="custom-file-label" for="image">Choose file</label>
                        </div>
                        <small class="form-text text-muted">Recommended size: 400x300px</small>
                        
                        <?php if (!empty($menu_item['image_url'])): ?>
                            <div class="mt-2">
                                <img src="../<?php echo $menu_item['image_url']; ?>" class="img-fluid" style="max-height: 200px;">
                                <div class="form-check mt-2">
                                    <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label" for="remove_image">Remove current image</label>
                                </div>
                            </div>
                        <?php else: ?>
                            <div id="imagePreview" class="mt-2"></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Menu Item</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
// Show image preview when a file is selected
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            if (preview) {
                preview.innerHTML = `<img src="${e.target.result}" class="img-fluid" style="max-height: 200px;">`;
            }
        }
        
        reader.readAsDataURL(file);
        
        // Update file label
        document.querySelector('.custom-file-label').textContent = file.name;
    } else {
        if (preview) preview.innerHTML = '';
        document.querySelector('.custom-file-label').textContent = 'Choose file';
    }
});
</script>

<?php include '../includes/footer.php'; ?>