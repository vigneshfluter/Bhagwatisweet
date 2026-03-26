<?php
session_start();

// Hardcoded admin credentials
$admin_username = "admin";
$admin_password = "admin123"; // You can change this to any secure password

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check against hardcoded credentials
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;

        echo "<script>
                alert('Login Successful!');
                window.location.href = 'admin_dashboard.php';
              </script>";
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Bhagwati Sweet Mart</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #fff0f5, #f7b2d9);
      font-family: Arial, sans-serif;
    }
    .form-container {
      max-width: 400px;
      margin: 100px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #f7b2d9;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="text-center">
        <button type="submit" name="login" style="background-color:#f7b2d9; color:#fff; border:none; padding:10px 25px; border-radius:8px;">Login</button>
      </div>
	  <div class="text-center mt-3">
    <a href="index.html" style="text-decoration:none;  color:#f7b2d9;  display:inline-block;">
        ⬅ Back to Home
    </a>
</div>
    </form>
  </div>
</body>
</html>
