<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Fintech Auth</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!--Font awesome-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <!-- Custom CSS -->
  <link href="css/style.css" rel="stylesheet">
</head>

<body class="bg-fintech">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">FintechAuth</a>

      <div class="ms-auto">
        <?php if(!isset($_SESSION['user'])): ?>
        <button class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
          Login
        </button>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registerModal">
          Register
        </button>
        <?php else: ?>
        <span class="text-white me-3">
          Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>
        </span>
        <a href="/routes/web.php?action=logout" class="btn btn-danger">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="container mt-5">