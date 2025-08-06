<!DOCTYPE html>
<html lang="en">
<head>
	<?php include 'myhead.php';
	include 'dbcon.php';
	$id = $_GET['ID'];
	$query = "DELETE FROM Products WHERE ID = $id";
	
	if($conn->query($query)){
		header("Location: index-shop.php");
	} else {
		echo "Error: ". $conn->error;
	}
	?>
	<title>E-Commerce Product Delete</title>
	<style>
		.product-card {
		  margin-bottom: 20px;
		}
		.product-img {
		  height: 200px;
		  object-fit: cover;
		}
	</style>
</head>
<body>

<?php 
include 'mynav.php';
?>

  <div class="container-xxl mt-5">
  
	<div class="row">
		<div class="col-5 col-sm-4 col-md-3">
		<h2 class="mb-4">Product List</h2>
		</div>
		<div class="col-7 col-sm-3 col-md-4">
		<a href="index-add-product.php" class="btn btn-primary">Add Product</a>
		</div>
		<div class="d-none col-sm-5 col-md-5"></div>
	</div>

    <!-- Category Filter Dropdown -->
	
	<?php
	echo "
    <div class='mb-4 row'>
			<div class='col-6 col-md-3'>
			  <select id='categoryFilter' class='form-select'>
				<option value='all'>All Categories</option>
			  </select>
			</div>
		<div class='col-6 col-md-9'></div>
    </div>
	";
	
	if($result->num_rows>0){
		$no = 1;
		while ($row = $result->fetch_assoc()){
			echo "
			<div class='container'>
				<div class='row align-items-center'>
					<div class='col-12 col-md-4'>
					  <div class='card product-card shadow-sm'>
						<img src='#' class='card-img-top product-img' alt='#'>
						<div class='card-body'>
							<h5 class='card-title'>Name</h5>
							<p class='card-text'>Desc</p>
							<p class='card-text fw-bold'>Price</p>
							<a href='#' class='btn btn-success'>Add to Cart</a>
						</div>
					  </div>
					</div>
				</div>
			</div>
			";
		}
	} else {
		echo "No data";
	}
	
	
	?>
	
  </div>

  </div>
  
  
	<section id="copyright">
		<p style="text-align: center;">© 2025 YuSandeR. All Rights Reserved.</p>
	</section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
