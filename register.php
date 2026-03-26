<?php
session_start();
include 'db.php';

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $gender     = $_POST['gender'];
    $address    = $_POST['address'];
    $contact    = $_POST['contact'];
    $email      = $_POST['email'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $city       = $_POST['city'];
    $state      = $_POST['state'];

    // ✅ Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Step 1: Check if email or username already exists
    $check_sql = "SELECT * FROM user WHERE email = ? OR username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email or Username already exists!'); window.history.back();</script>";
        exit();
    }

    // Step 2: Insert new user
    $sql = "INSERT INTO user (first_name, last_name, gender, address, contact, email, username, password, city, state)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $first_name, $last_name, $gender, $address, $contact, $email, $username, $hashed_password, $city, $state);

    if ($stmt->execute()) {
        // ✅ Auto set session
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['user_id'] = $stmt->insert_id;

        echo "<script>
                alert('Registration Successful! Please login.');
                window.location.href = 'login.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Registration Failed!'); window.history.back();</script>";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bhagwati Sweet Mart - Registration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #fff0f5, #f7b2d9);
      font-family: Arial, sans-serif;
    }
    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffff;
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
    <h2>Registration Form</h2>
    <form method="post" action="">
      
      <div class="mb-3">
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Gender</label><br>
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2" required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Contact No</label>
        <!-- Contact validation: only 10 digits -->
        <input type="text" name="contact" class="form-control" required 
               pattern="[0-9]{10}" 
               title="Contact number must be exactly 10 digits">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <!-- Password validation: min 8 chars, one uppercase, one lowercase, one number, one special -->
        <input type="password" name="password" class="form-control" required
               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}"
               title="Password must be at least 8 characters and include an uppercase letter, a lowercase letter, a number, and a special character.">
      </div>

      <div class="mb-3">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">State</label>
        <input type="text" name="state" class="form-control" required>
      </div>

      <div class="text-center">
        <button type="submit" name="submit" style="background-color:#f7b2d9; color:#fff; border:none; padding:10px 25px; border-radius:8px;">Register</button>
      </div>
    </form>
  </div>
</body>
</html>
