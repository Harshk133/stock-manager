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
                            <li><a class="dropdown-item" href="#">Manage</a></li>
                            <li><a class="dropdown-item" href="index.php">Add</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" id="searchInput"
                        placeholder="🔍 Search for products..." aria-label="Search" />
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mt-4">
        <h2 class="text-center mb-4">Inventory Data</h2>

        <!-- Live Search Results -->
        <div id="searchResults">
            <!-- Table will be loaded here by AJAX -->
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-4 py-3 border-top text-center">
        <p class="mb-0">Stock Manager © 2025 | All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("✅ Script loaded successfully.");

        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        // Load all products initially
        fetchResults('');

        // Detect typing in search box
        searchInput.addEventListener('input', function() {
            const query = this.value;
            fetchResults(query);
        });

        // AJAX request
        function fetchResults(query) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'search.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status === 200) {
                    searchResults.innerHTML = this.responseText;
                }
            };
            xhr.send('query=' + encodeURIComponent(query));
        }
    });
    </script>

</body>

</html>