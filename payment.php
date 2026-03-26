<?php
session_start();
include 'db.php'; // 👈 Check karo ke aa file sachi che, jema $conn define hoy

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php?redirect=checkout");
    exit();
}

$user_id = $_SESSION['user_id'];

// 🔹 Variables ne pehla define karo (Undefined error nathi aave tethi)
$insert = false; 

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay_now'])){
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $cart_items_json = $_POST['cart_items'];

    // 🔹 Insert Query (Aa execute thase tyre $insert true thase)
    $query = "INSERT INTO orders (user_id, customer_name, email, phone, address, payment_method, cart_items, amount, status, order_date) 
              VALUES ('$user_id', '$customer_name', '$email', '$phone', '$address', '$payment_method', '$cart_items_json', '$amount', 'Completed', NOW())";

    $insert = mysqli_query($conn, $query);

    if($insert) {
        $last_id = mysqli_insert_id($conn);
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        echo "
        <div style='text-align:center; margin-top:50px; font-family: sans-serif; background-color: #fff0f6; padding: 40px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 500px; margin: auto;'>
            <h2 style='color: #28a745;'>✅ Order Placed Successfully!</h2>
            <p style='font-size: 18px; color: #555;'>Order ID: <strong>#$last_id</strong></p>
            
            <form action='print_bill.php' method='POST' style='margin-top: 20px;'>
                <input type='hidden' name='order_ids' value='$last_id'>
                <button type='submit' style='padding: 12px 25px; background-color: #ff69b4; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;'>
                    🖨️ View & Print Bill
                </button>
            </form>
            <br>
            <a href='index.php' style='text-decoration: none; color: #ff69b4; font-weight: bold;'>Go Back to Home</a>
        </div>";
        exit();
    } else {
        // Ahiya $conn sacho hovo joie
        die("Error: " . mysqli_error($conn));
    }
}
?>