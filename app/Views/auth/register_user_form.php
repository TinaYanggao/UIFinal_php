<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Light background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            background-color: #ffffff; /* White form background */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            border: 1px solid #dee2e6; /* Light border */
        }
        .register-container h2 {
            color: #212529; /* Dark text for heading */
            margin-bottom: 30px;
            text-align: center;
        }
        .form-label {
            color: #343a40; /* Dark text for labels */
            font-weight: bold;
        }
        .form-control {
            border: 1px solid #ced4da; /* Light border for inputs */
            color: #495057; /* Dark text for input values */
        }
        .form-control:focus {
            border-color: #000000; /* Black border on focus */
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25); /* Black shadow on focus */
        }
        .btn-dark {
            background-color: #212529; /* Dark button background */
            border-color: #212529;
            color: #ffffff; /* White text for button */
            width: 100%;
            padding: 10px;
            font-size: 1.1rem;
            margin-top: 20px;
        }
        .btn-dark:hover {
            background-color: #000000; /* Black button on hover */
            border-color: #000000;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Register</h2>
        <form action="<?php echo base_url('register'); ?>" method="post">
            <div class="mb-3">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstName" name = "fname" placeholder="Enter your first name" required>
            </div>
            <div class="mb-3">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastName" name = "lname" placeholder="Enter your last name" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name = "username" placeholder="Choose a username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name = "password" placeholder="Create a password" required>
            </div>
            <button type="submit" class="btn btn-dark">Register</button>
        </form>
    </div>

    <!-- Bootstrap JS (optional, for features like dropdowns, tooltips, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>