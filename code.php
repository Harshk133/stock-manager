<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock and Inventory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Actions
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="display.php">Manage</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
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
    <main>
        <?php

//1. connect to the database
include("connect.php");

//2. Accept the data from user
if (isset($_POST["submit"])) {
    $item_name = $_POST["product_name"];
    $item_price = $_POST["product_price"];
    $item_image = $_POST["product_image"]; // dump image
    $item_qty = $_POST["product_quantity"];


    //3. write the query
    $query = "INSERT INTO `grocery` (`id`, `item_name`, `item_quantity`, `item_image`, `price`, `date`) VALUES (NULL, '$item_name', '$item_qty', 'download.jpg', '$item_price', current_timestamp());";

    //4. execute the query
    $result = mysqli_query($conn, $query);

?>
        <div class="form-container">
            <?php
            
                //5. display the message
                            if ($result) {
                                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    Your response has been submitted Successfully
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>';
                            } else {
                                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    Something went wrong!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>';
                            }
            }
            ?>



            <form action="" method="post">
                <div class="container">
                    <h1>Create Your First Product on Stock Manager!</h1>
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Enter your Product Name</label>
                        <input type="text" name="product_name" class="form-control" id="product_name"
                            placeholder="Product Name" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label for="product_quantity" class="form-label">Enter your Product Quantity</label>
                        <input type="number" name="product_quantity" class="form-control" id="product_quantity"
                            placeholder="Product Quantity" autocomplete="off" required>
                    </div>

                    <div class="mb-3">
                        <label for="product_image" class="form-label">Upload Your Product Image</label>
                        <input class="form-control" type="file" name="product_image" id="product_image"
                            autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label for="product_price" class="form-label">Enter your Product Price</label>
                        <input type="number" name="product_price" class="form-control" id="product_price"
                            placeholder="Product Price" autocomplete="off" required>
                    </div>

                    <div class="mb-3">
                        <center>
                            <input type="submit" name="submit" value="Submit" class="btn btn-primary" />
                            <input type="reset" name="reset" value="Reset" class="btn btn-danger" />
                        </center>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div style="padding: 20px; border-top: 1px solid black;">
            <center>Stock Manager @ 2025 | All Rights Reserved</center>
        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>


</body>

</html>


<!-- 
                <table class="table table-striped">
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
                    <tbody>
                        <?php

                        //1. connect to the database
                        include("connect.php");

                        //2. Accept the data from user
                        
                        $sno = 0;        

                        //3. write the query
                        $query = "SELECT * FROM `grocery`";

                        //4. execute the query
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $sno++;
                                ?>


                        <tr>
                            <th scope="row"><?php echo $sno; ?></th>
                            <td><?php echo $row["item_name"] ?></td>
                            <td><?php echo $row["item_quantity"] ?></td>
                            <td>
                                <img src="uploads/<?php echo $row["item_image"] ?>" alt="Product Image" width="220px"
                                    height="220px">
                            </td>
                            <td><?php echo $row["price"] ?></td>
                            <td>
                                <button type="button" class="btn btn-info" style="cursor: pointer;">
                                    <a href="update.php?update=<?php echo $row["id"] ?>"
                                        style="text-decoration: none; color: black;">Update</a>
                                </button>
                                <button type="button" class="btn btn-danger" style="cursor: pointer;">
                                    <a href="delete.php?delete=<?php echo $row["id"] ?>"
                                        onclick="return confirm('⚠️ Are you sure you want to delete this product? This action cannot be undone.');"
                                        style=" text-decoration: none; color: black;">Delete</a>
                                </button>
                            </td>
                        </tr>
                        <?php
                            }
                        }


                        ?>
                    </tbody>
            </div>
            </table> -->