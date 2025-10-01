<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Items</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa; /* Light gray background */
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
      margin-top: 80px; /* below navbar */
      padding: 30px;
    }

    /* Card Style */
    .table-container {
      background-color: #ffffff;
      border: 1px solid #dee2e6;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    /* Buttons */
    .btn-dark {
      background-color: #212529;
      border-color: #212529;
      transition: 0.3s ease;
    }
    .btn-dark:hover {
      background-color: #000000;
      border-color: #000000;
    }
    .btn-outline-dark {
      border-color: #212529;
      color: #212529;
      transition: 0.3s ease;
    }
    .btn-outline-dark:hover {
      background-color: #000000;
      color: #ffffff;
    }

    /* Table */
    .table thead {
      background-color: #000000;
      color: #ffffff;
    }
    .table td, .table th {
      vertical-align: middle;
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
            <a class="nav-link active" href="#">Items</a>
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
    <!-- Header with button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold">Items</h2>
      <button class="btn btn-dark">+ Add Item</button>
    </div>
    
    <!-- Table Card -->
    <div class="table-container">
      <table class="table table-hover table-bordered align-middle">
        <thead>
          <tr>
            <th scope="col" style="width: 10%;">ID</th>
            <th scope="col">Name</th>
            <th scope="col" style="width: 20%;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Sample Item 1</td>
            <td>
              <button class="btn btn-sm btn-outline-dark me-2">Edit</button>
              <button class="btn btn-sm btn-outline-dark">Delete</button>
            </td>
          </tr>
          <tr>
            <td>2</td>
            <td>Sample Item 2</td>
            <td>
              <button class="btn btn-sm btn-outline-dark me-2">Edit</button>
              <button class="btn btn-sm btn-outline-dark">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
