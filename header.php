
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Home'; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .btn-group { display: flex; flex-direction: column; gap: 10px; }
        .sidebar { min-height: 100vh; }
        .content { margin-left: 250px; padding: 20px; }
        @media (max-width: 768px) { .content { margin-left: 0; } }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="submit_order.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="edit.php">Edit Item</a>
                    </li>

                    <!-- Dropdown Menu -->
                  <ul class="navbar-nav ms-auto mb-15 mb-lg-10">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="signin.php">Sign In</a></li>
                            <li><a class="dropdown-item" href="register.php">New Register</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
                </ul>
                
            </div>
        </div>
    </nav>



    <!-- Sidebar and Content Wrapper -->
    <div class="d-flex">
        <?php include 'sidebar.php'; ?>
        <div class="content w-100">