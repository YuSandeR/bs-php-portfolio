<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

	<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top" id="navtop">
	  <div class="container" style="max-width: 1140px;">
		<a class="navbar-brand" href="index.html"><em>YuSandeR</em></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		  <span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarSupportedContent">
		  <ul class="navbar-nav me-auto mb-2 mb-lg-0" id="navtop-navs">
			<li class="nav-item">
			  <a class="nav-link active" aria-current="page" href="index.html#header">Header</a>
			</li>
			<li class="nav-item">
			  <a class="nav-link" href="index.html#biodata">Biodata</a>
			</li>
			<li class="nav-item dropdown">
			  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
				Portfolio
			  </a>
			  <ul class="dropdown-menu" id="ddown-list">
				<li><a class="dropdown-item" href="index.html#portfolio">All Projects</a></li>
				<li><hr class="dropdown-divider"></li>
				<li><a class="dropdown-item" href="index.html#portfolio">Project 1</a></li>
				<li><a class="dropdown-item" href="index.html#portfolio">Project 2</a></li>
				<li><a class="dropdown-item" href="index.html#portfolio">Project 3</a></li>
			  </ul>
			</li>
			<li class="nav-item">
			  <a class="nav-link" href="index-shop.html" style="color: #FFD800;">Shop</a>
			</li>
		  </ul>
			<button class="btn btn-outline-secondary" type="submit" id="resumecv-btn">Download CV</button>
		</div>
	  </div>
	</nav>
	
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