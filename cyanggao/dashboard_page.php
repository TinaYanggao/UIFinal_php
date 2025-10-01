<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa; /* Light background */
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .navbar {
      background-color: #000000 !important; /* Black navbar */
    }
    .navbar .nav-link,
    .navbar-brand {
      color: #ffffff !important; /* White text */
    }
    .navbar .nav-link:hover {
      color: #cccccc !important; /* Slight gray on hover */
    }
    .dashboard-container {
      margin-top: 80px; /* Space below navbar */
      padding: 40px;
    }
    .welcome-box {
      background-color: #ffffff;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 40px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .welcome-box h1 {
      color: #212529;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .welcome-box p {
      color: #495057;
      font-size: 1.1rem;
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
            <a class="nav-link" href="#">Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Dashboard Content -->
  <div class="container dashboard-container">
    <div class="welcome-box">
      <h1>Welcome User!</h1>
      <p>This is your dashboard overview. Use the navigation bar to explore items or log out.</p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
