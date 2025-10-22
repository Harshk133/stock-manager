<?php
include("connect.php");

$searchTerm = "";
if (isset($_POST['query'])) {
    $searchTerm = $_POST['query'];
}

$sql = "SELECT * FROM grocery WHERE item_name LIKE '%$searchTerm%' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo '<table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Sr. No.</th>
                    <th scope="col">Item Name</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Image</th>
                    <th scope="col">Price</th>
                    <th scope="col">Operations</th>
                </tr>
            </thead>
            <tbody>';
    $sno = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $sno++;
        echo '<tr>
                <td>' . $sno . '</td>
                <td>' . $row['item_name'] . '</td>
                <td>' . $row['item_quantity'] . '</td>
                <td><img src="uploads/' . $row['item_image'] . '" width="120" height="120"></td>
                <td>' . $row['price'] . '</td>
                <td>
                    <a href="update.php?update=' . $row['id'] . '" class="btn btn-info btn-sm">Update</a>
                    <a href="delete.php?delete=' . $row['id'] . '" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm(\'⚠️ Are you sure you want to delete this product?\');">
                       Delete
                    </a>
                </td>
              </tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<div class="alert alert-warning text-center">No products found!</div>';
}
?>