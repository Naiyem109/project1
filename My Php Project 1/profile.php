<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = $_POST['username'];
    $new_phone = $_POST['phone'];

    // File Upload Handling
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
        $file_name = time() . '_' . basename($_FILES['profile_image']['name']);
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $target_file = $target_dir . $file_name;
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file);
            $stmt = $conn->prepare("UPDATE users SET username=?, phone=?, profile_image=? WHERE id=?");
            $stmt->bind_param("sssi", $new_username, $new_phone, $file_name, $user['id']);
        } else {
            $message = "<div class='alert alert-danger mt-3'>Invalid file type! Please upload JPG, PNG only.</div>";
        }
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, phone=? WHERE id=?");
        $stmt->bind_param("ssi", $new_username, $new_phone, $user['id']);
    }

    // Execute Update
    if (isset($stmt)) {
        if ($stmt->execute()) {
            $_SESSION['username'] = $new_username;
            $message = "<div class='alert alert-success mt-3'>Profile updated successfully!</div>";
            header("Refresh:1");
        } else {
            $message = "<div class='alert alert-danger mt-3'> Error: " . $stmt->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-card {
      max-width: 550px;
      margin: 60px auto;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .profile-card img {
      border-radius: 50%;
      object-fit: cover;
      height: 120px;
      width: 120px;
      border: 4px solid #007bff;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    h2 {
      font-weight: 600;
      color: #333;
    }

    .logout-btn {
      background-color: #dc3545;
      border: none;
    }

    .logout-btn:hover {
      background-color: #b52b36;
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="profile-card text-center">

      <h2 class="mb-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

      <!-- Success/Error Message -->
      <?php if ($message) echo $message; ?>

      <!-- Profile Image -->
      <div class="mb-3">
        <img src="uploads/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile Image" id="preview">
      </div>

      <!-- Profile Update Form -->
      <form method="POST" enctype="multipart/form-data" class="text-start">

        <div class="mb-3">
          <label class="form-label"><strong>Username</strong></label>
          <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label"><strong>Phone</strong></label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label"><strong>Profile Image</strong></label>
          <input type="file" name="profile_image" class="form-control" accept="image/*" onchange="previewImage(event)">
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Profile</button>
      </form>

      <a href="logout.php" class="btn logout-btn w-100 mt-3">Logout</a>
    </div>
  </div>

</body>

</html>