<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $phone, $password);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login now</a></div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
      background-color: #f9f9f9;
    }
    .register-box {
      max-width: 450px;
      margin: 50px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="register-box">
      <h3 class="text-center mb-4">User Registration</h3>

      <!-- PHP Message (Success/Error) -->
      <?php if ($message) echo $message; ?>

      <!-- Registration Form -->
      <form class="needs-validation" novalidate method="POST">

        <!-- Username -->
        <div class="mb-3">
          <label for="username" class="form-label"><strong>Username</strong></label>
          <input type="text" class="form-control" id="username" name="username" required>
          <div class="invalid-feedback">Please enter your username</div>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label"><strong>Email</strong></label>
          <input type="email" class="form-control" id="email" name="email" required>
          <div class="invalid-feedback">Please provide a valid email</div>
        </div>

        <!-- Phone -->
        <div class="mb-3">
          <label for="phone" class="form-label"><strong>Phone</strong></label>
          <input type="text" class="form-control" id="phone" name="phone" required>
          <div class="invalid-feedback">Please provide your phone number</div>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label"><strong>Password</strong></label>
          <input type="password" class="form-control" id="password" name="password" required>
          <div class="invalid-feedback">Please provide a password</div>
        </div>

        <!-- Submit Button -->
        <button class="btn btn-primary w-100" type="submit">Register</button>

        <p class="mt-3 text-center">
          Already have an account? <a href="login.php">Login</a>
        </p>

      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  
</body>
</html>

