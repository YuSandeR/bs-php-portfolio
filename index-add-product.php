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
  <h2 class="mb-4">Add Product</h2>
  <form action="process.php" method="POST">
    <div class="mb-3">
      <label for="name" class="form-label">Product Name</label>
      <input type="text" class="form-control" id="name" name="name">
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">Price ($)</label>
      <input type="number" step="0.01" class="form-control" id="price" name="price" required>
    </div>

    <div class="mb-3">
      <label for="category" class="form-label">Category</label>
      <select class="form-select" id="category" name="category">
        <option value="">Choose a category</option>
        <option value="Electronics">Electronics</option>
        <option value="Clothing">Clothing</option>
        <option value="Books">Books</option>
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
