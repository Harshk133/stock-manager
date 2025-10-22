<?php
// 1. Connect to the database
include("connect.php");

// Initialize result variable
$result = false;

// 2. Accept the data from user
if (isset($_POST["submit"])) {
    $item_name = $_POST["product_name"];
    $item_price = $_POST["product_price"];
    $item_qty = $_POST["product_quantity"];

    // ✅ Handle uploaded image
    $image_name = $_FILES["product_image"]["name"];
    $image_tmp = $_FILES["product_image"]["tmp_name"];
    $upload_folder = "uploads/";

    // Create the uploads folder if not exists
    if (!file_exists($upload_folder)) {
        mkdir($upload_folder, 0777, true);
    }

    // Generate unique file name
    $unique_image_name = time() . "_" . basename($image_name);
    $target_path = $upload_folder . $unique_image_name;

    // Move file from temp folder to /uploads
    if (move_uploaded_file($image_tmp, $target_path)) {
        // 3. Write the query — store only the file name in DB
        $query = "INSERT INTO `grocery` (`item_name`, `item_quantity`, `item_image`, `price`, `date`)
                  VALUES ('$item_name', '$item_qty', '$unique_image_name', '$item_price', current_timestamp())";

        // 4. Execute the query
        $result = mysqli_query($conn, $query);
    } else {
        echo '<div class="alert alert-danger text-center">Image upload failed. Please try again!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock and Inventory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Stock Manager</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Actions</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="display.php">Manage</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mt-4">

        <?php
        // 5. Display success/failure message
        if (isset($_POST["submit"])) {
            if ($result) {
                echo '<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        ✅ Product added successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                        ❌ Something went wrong! Please try again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        }
        ?>

        <!-- Form -->
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">Create Your First Product on Stock Manager!</h2>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" id="product_name"
                        placeholder="Enter Product Name" required>
                </div>

                <div class="mb-3">
                    <label for="product_quantity" class="form-label">Product Quantity</label>
                    <input type="number" name="product_quantity" class="form-control" id="product_quantity"
                        placeholder="Enter Product Quantity" required>
                </div>

                <div class="mb-3">
                    <label for="product_image" class="form-label">Upload Product Image</label>
                    <input class="form-control" type="file" name="product_image" id="product_image" accept="image/*"
                        required>
                </div>

                <div class="mb-3">
                    <label for="product_price" class="form-label">Product Price</label>
                    <input type="number" name="product_price" class="form-control" id="product_price"
                        placeholder="Enter Product Price" required>
                </div>

                <div class="text-center">
                    <input type="submit" name="submit" value="Submit" class="btn btn-primary me-2">
                    <input type="reset" value="Reset" class="btn btn-danger">
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-4 py-3 border-top text-center">
        <p class="mb-0">Stock Manager © 2025 | All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>