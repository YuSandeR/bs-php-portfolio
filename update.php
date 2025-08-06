<?php
	include 'dbcon.php';
	$id = $_GET['ID'];
	$query = "SELECT * FROM Products WHERE ID = $id";
	$result = $conn->query($query);
	$data = $result -> fetch_assoc();
	
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
			// Trim and retrieve inputs
			$name = trim($_POST["ProductName"] ?? '');
			$description = trim($_POST["Description"] ?? '');
			$price = $_POST["Price"] ?? '';
			$stock = $_POST["Stock"] ?? '';
			$category = trim($_POST["Category"] ?? '');
			
			$query = "UPDATE Products
			SET ProductName = '$name', Description = '$description', Price = '$price', Stock = '$stock', Category = '$category'
			WHERE ID = $id";
			if ($conn->query($query)){
				header ("Location: index-shop.php");
			} else {
				echo "Error: ".$conn -> error;
			}

			/*
			if (empty($name) || strlen($name)<3) {
				$errors[] = "Product name is required (3 or more characters).";
			}

			if (empty($description)) {
				$errors[] = "Description is required.";
			}

			if (!is_numeric($price) || $price <= 0) {
				$errors[] = "Price must be a number greater than 0.";
			}

			if (empty($category)) {
				$errors[] = "Category is required.";
			}

			// Display errors or success
			if (count($errors) > 0) {
				echo "<h3>Validation Errors:</h3><ul>";
				foreach ($errors as $error) {
					echo "<li>" . htmlspecialchars($error) . "</li>";
				}
				echo "</ul><a href='javascript:history.back()'>Go Back</a>";
			} else {
				// All good: Display submitted data
				echo "<h3>Product Submitted Successfully!</h3>";
				echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
				echo "<p><strong>Description:</strong> " . htmlspecialchars($description) . "</p>";
				echo "<p><strong>Price:</strong> $" . htmlspecialchars(number_format($price, 2)) . "</p>";
				echo "<p><strong>Category:</strong> " . htmlspecialchars($category) . "</p>";
				echo "<a href='javascript:history.back()'>Submit Another</a>";
			}*/
		} else {
			echo "Invalid request method.";
		}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'myhead.php'; 
?>
<title>Edit Product</title>
</head>
<body>

<?php include 'mynav.php' ?>

<div class="container my-5">
  <h2 class="mb-4">Edit Product</h2>
  <form method="POST">
    <div class="mb-3">
      <label for="ProductName" class="form-label">Product Name</label>
      <input type="text" class="form-control" id="ProductName" name="ProductName" value="<?php echo $data['ProductName'] ?>">
    </div>

    <div class="mb-3">
      <label for="Description" class="form-label">Description</label>
      <textarea class="form-control" id="Description" name="Description" rows="3" value="<?php echo $data['Description'] ?>"></textarea>
    </div>

    <div class="mb-3">
      <label for="Price" class="form-label">Price ($)</label>
      <input type="number" step="0.01" min="0" class="form-control" id="Price" name="Price" value="<?php echo $data['Price'] ?>" required>
    </div>

    <div class="mb-3">
      <label for="Stock" class="form-label">Stock</label>
      <input type="number" step="1" min="0" class="form-control" id="Stock" name="Stock" value="<?php echo $data['Stock'] ?>" required>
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

	<section id="copyright">
		<p style="text-align: center;">© 2025 YuSandeR. All Rights Reserved.</p>
	</section>

</body>
</html>
