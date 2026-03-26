<?php
session_start();

// DB Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sweetmart";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Login Button press થવા પર
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Step 1: Fetch user by username only
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Step 2: Check if user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Step 3: Verify hashed password
        if (password_verify($password, $row['password'])) {
            // ✅ Success
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id']  = $row['id'];

            echo "<script>
                    alert('Login Successful!');
                    window.location.href = 'product.html';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Invalid username or password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Bhagwati Sweet Mart</title>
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
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Login</h2>
    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="text-center">
        <button type="submit" name="login" style="background-color:#f7b2d9; color:#fff; border:none; padding:10px 25px; border-radius:8px;">Login</button>
      </div>
	  <div class="text-center mt-3">
	  <a href="register.php" style="text-decoration:none;  color:#f7b2d9;  display:inline-block;">
        ⬅ Registration before login 
    </form>
	 <a href="product.html"></a>
  </div>
</body>
</html>
