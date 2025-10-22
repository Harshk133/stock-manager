<?php
// 1️⃣ Connect to the database
include("connect.php");

// 2️⃣ Check if delete request exists
if (isset($_GET["delete"])) {
    $deleteId = $_GET["delete"];

    // 3️⃣ Step 1: Get the existing image filename from database
    $getImageQuery = "SELECT item_image FROM grocery WHERE id = $deleteId";
    $resultImage = mysqli_query($conn, $getImageQuery);

    if ($resultImage && mysqli_num_rows($resultImage) > 0) {
        $row = mysqli_fetch_assoc($resultImage);
        $imageFile = $row["item_image"];
        $imagePath = "uploads/" . $imageFile;

        // 4️⃣ Step 2: Delete image file from server (if it exists)
        if (file_exists($imagePath) && !empty($imageFile)) {
            unlink($imagePath); // delete image
        }
    }

    // 5️⃣ Step 3: Delete record from database
    $query = "DELETE FROM grocery WHERE id = $deleteId";
    $result = mysqli_query($conn, $query);

    // 6️⃣ Step 4: Redirect or show message
    if ($result) {
        header("Location: display.php?deleted=true");
        exit();
    } else {
        echo "<div style='color:red; text-align:center;'>❌ Error occurred while deleting record!</div>";
    }
}
?>