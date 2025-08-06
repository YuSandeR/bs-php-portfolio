<!DOCTYPE html>
<html lang="en">
<head>
	<title>Product Form</title>
	<?php include 'myhead.php' ?>
</head>

<body>
	
	<?php include 'mynav.php' ?>
	
	<div class="container my-5">
	<?php
	// Basic validation
	$errors = [];

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			// Trim and retrieve inputs
			$name = trim($_POST["name"] ?? '');
			$description = trim($_POST["description"] ?? '');
			$price = $_POST["price"] ?? '';
			$category = trim($_POST["category"] ?? '');

			// Validate each field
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
			}
		} else {
			echo "Invalid request method.";
		}
	?>
	</div>

	<section id="copyright">
		<p style="text-align: center;">© 2025 YuSandeR. All Rights Reserved.</p>
	</section>

</body>