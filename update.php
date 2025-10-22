<?php
// 1️⃣ Connect to the database
include("connect.php");

// Initialize result variable
$result = false;

// 2️⃣ Handle form submission (when user clicks "Update")
if (isset($_POST["update"])) {
    $data_id = $_POST["data_id"];
    $item_name = $_POST["product_name"];
    $item_price = $_POST["product_price"];
    $item_qty = $_POST["product_quantity"];

    // Handle image upload
    $upload_folder = "uploads/";

    // Create folder if not exists
    if (!file_exists($upload_folder)) {
        mkdir($upload_folder, 0777, true);
    }

    // Fetch the existing image name (in case no new image is uploaded)
    $query_old = "SELECT item_image FROM grocery WHERE id = $data_id";
    $result_old = mysqli_query($conn, $query_old);
    $old_image = mysqli_fetch_assoc($result_old)["item_image"];

    // Check if new file is uploaded
    if (!empty($_FILES["product_image"]["name"])) {
        $image_name = $_FILES["product_image"]["name"];
        $image_tmp = $_FILES["product_image"]["tmp_name"];
        $unique_image_name = time() . "_" . basename($image_name);
        $target_path = $upload_folder . $unique_image_name;

        // Move the uploaded image
        if (move_uploaded_file($image_tmp, $target_path)) {
            // ✅ Delete old image from server (optional but clean)
            if (file_exists($upload_folder . $old_image) && $old_image != "") {
                unlink($upload_folder . $old_image);
            }

            $final_image = $unique_image_name;
        } else {
            // If upload failed, keep old image
            $final_image = $old_image;
        }
    } else {
        // No new image uploaded, keep old one
        $final_image = $old_image;
    }

    // 3️⃣ Update query
    $query = "UPDATE `grocery` 
              SET `item_name` = '$item_name', 
                  `item_quantity` = '$item_qty', 
                  `item_image` = '$final_image', 
                  `price` = '$item_price' 
              WHERE `id` = $data_id";

    // 4️⃣ Execute the query
    $result = mysqli_query($conn, $query);

    // 5️⃣ Redirect to display page
    if ($result) {
        header("Location: display.php?updated=true");
        exit();
    } else {
        echo "<div class='alert alert-danger text-center'>❌ Update Failed: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product | Stock Manager</title>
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
                    <li class="nav-item"><a class="nav-link active" href="display.php">Manage</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Add Product</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Section -->
    <main class="container mt-5">
        <?php
        // 6️⃣ Show product data for the given ID
        if (isset($_GET["update"])) {
            $updateId = $_GET["update"];
            $query = "SELECT * FROM `grocery` WHERE `id` = $updateId";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
        ?>

        <div class="card shadow p-4">
            <h2 class="text-center mb-4">Update Product Details</h2>
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="data_id" value="<?php echo $row['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?php echo $row['item_name']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Quantity</label>
                    <input type="number" name="product_quantity" class="form-control"
                        value="<?php echo $row['item_quantity']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price</label>
                    <input type="number" name="product_price" class="form-control" value="<?php echo $row['price']; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Product Image</label><br>
                    <img src="uploads/<?php echo $row['item_image']; ?>" alt="Product Image" width="150" height="150"
                        class="border rounded">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload New Image (Optional)</label>
                    <input type="file" class="form-control" name="product_image" accept="image/*">
                </div>

                <div class="text-center">
                    <input type="submit" name="update" value="Update Product" class="btn btn-primary me-2">
                    <a href="display.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

        <?php
            } else {
                echo "<div class='alert alert-warning text-center'>⚠️ Product not found!</div>";
            }
        } else {
            echo "<div class='alert alert-danger text-center'>❌ Invalid Request!</div>";
        }
        ?>
    </main>

    <!-- Footer -->
    <footer class="mt-5 py-3 border-top text-center">
        <p class="mb-0">Stock Manager © 2025 | All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>