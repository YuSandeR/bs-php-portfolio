<?php
	include '../php/myhead.php'; 

	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		$errors = [];
		$name = trim($_POST["ProductName"] ?? '');
		$description = trim($_POST["Description"] ?? '');
		
		// Image upload handling
		$image = $_FILES['ProductImage'] ?? null;
		$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
		$imagePath = '';
		
		$price = $_POST["Price"] ?? '';
		$stock = $_POST["Stock"] ?? '';
		$category = trim($_POST["Category"] ?? '');


		// Validation
		if (empty($name) || strlen($name) < 3) {
			$errors[] = "Product name is required (3 or more characters).";
		}
		if (empty($description)) {
			$errors[] = "Description is required.";
		}
		
		if ($image && $image['error'] === 0) {
			if (!in_array($image['type'], $allowedTypes)) {
				$errors[] = "Only JPG, PNG, and GIF images are allowed.";
			}
			if ($image['size'] > 2 * 1024 * 1024) {
				$errors[] = "Image size must be 2MB or less.";
			}
		} else {
			$errors[] = "Product image is required.";
		}
		
		if (!is_numeric($price) || $price <= 0) {
			$errors[] = "Price must be a number greater than 0.";
		}
		if (!is_numeric($stock) || $stock < 0) {
			$errors[] = "Stock must be a number 0 or higher.";
		}
		if (empty($category)) {
			$errors[] = "Category is required.";
		}

		if (count($errors) === 0) {
			$imageName = time() . "_" . basename($image['name']);
			$uploadDir = 'uploads/';
			if (!is_dir($uploadDir)) {
				mkdir($uploadDir, 0777, true);
			}
			$imagePath = $uploadDir . $imageName;
			move_uploaded_file($image['tmp_name'], $imagePath);

			$stmt = $conn->prepare("INSERT INTO Products (ProductName, Description, Price, Stock, Category, ImagePath) VALUES (?, ?, ?, ?, ?, ?)");
			$stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category, $imagePath);
			if ($stmt->execute()) {
				header("Location: index-shop.php");
				exit();
			} else {
				echo "Database error: " . $conn->error;
			}
		} else {
			echo "<div class='container mt-3'><div class='alert alert-danger'><ul>";
			foreach ($errors as $error) {
				echo "<li>" . htmlspecialchars($error) . "</li>";
			}
			echo "</ul></div></div>";
		}
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Insert Product</title>
</head>
<body>
	<?php include '../php/mynav.php'; ?>
<div class="container my-5">
  <h2 class="mb-4">Add Product</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="ProductName" class="form-label">Product Name</label>
      <input type="text" class="form-control" id="ProductName" name="ProductName">
    </div>
    <div class="mb-3">
      <label for="Description" class="form-label">Description</label>
      <textarea class="form-control" id="Description" name="Description" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label for="ProductImage" class="form-label">Product Image</label>
      <input type="file" class="form-control" id="ProductImage" name="ProductImage" accept="image/*">
    </div>
    <div class="mb-3">
      <label for="Price" class="form-label">Price ($)</label>
      <input type="number" step="0.01" min="0" class="form-control" id="Price" name="Price">
    </div>
    <div class="mb-3">
      <label for="Stock" class="form-label">Stock</label>
      <input type="number" step="1" min="0" class="form-control" id="Stock" name="Stock">
    </div>
    <div class="mb-3">
      <label for="Category" class="form-label">Category</label>
      <select class="form-select" id="Category" name="Category">
        <option value="">Choose a category</option>
        <option value="Electronics">Electronics</option>
        <option value="Clothing">Clothing</option>
        <option value="Books">Books</option>
        <option value="Video Games">Video Games</option>
        <option value="Shows">Shows</option>
        <option value="Other">Other</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit Product</button>
  </form>
</div>
	<?php include '../php/mycopyright.php';?>
</body>
</html>
