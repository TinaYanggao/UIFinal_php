<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Item</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa; /* Light background */
      margin: 0;
      font-family: Arial, sans-serif;
    }
    /* Navbar */
    .navbar {
      background-color: #000000 !important;
    }
    .navbar .nav-link,
    .navbar-brand {
      color: #ffffff !important;
      font-weight: 500;
    }
    .navbar .nav-link:hover {
      color: #cccccc !important;
    }

    /* Page Container */
    .content-container {
      margin-top: 80px;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    /* Card Form */
    .form-container {
      background-color: #ffffff;
      border: 1px solid #dee2e6;
      border-radius: 12px;
      padding: 40px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-container h2 {
      color: #212529;
      font-weight: bold;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-label {
      font-weight: 600;
      color: #343a40;
    }

    /* Buttons */
    .btn-dark {
      background-color: #212529;
      border-color: #212529;
      transition: 0.3s ease;
      width: 100%;
      padding: 10px;
      font-size: 1.1rem;
    }
    .btn-dark:hover {
      background-color: #000000;
      border-color: #000000;
    }
    .btn-outline-dark {
      border-color: #212529;
      color: #212529;
      width: 100%;
      padding: 10px;
      font-size: 1.1rem;
      transition: 0.3s ease;
    }
    .btn-outline-dark:hover {
      background-color: #000000;
      color: #ffffff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Dashboard</a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container content-container">
    <div class="form-container">
      <h2>Edit Item</h2>
      <form>
        <div class="mb-3">
          <label for="itemName" class="form-label">Item Name</label>
          <!-- Pre-filled value for editing -->
          <input type="text" class="form-control" id="itemName" value="Sample Item 1" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-dark">Save Changes</button>
          <button type="button" class="btn btn-outline-dark">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
