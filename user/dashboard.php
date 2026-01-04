<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: register_login.php");
    exit();
}
$user_name = $_SESSION['user'];
$user_id = $_SESSION['user_id'];

include('../includes/db.php'); // To get cart/wishlist counts

// Get cart count
$stmt = $conn->prepare("SELECT COUNT(*) FROM cart WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($cart_count);
$stmt->fetch();
$stmt->close();

// Get wishlist count
$stmt = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($wishlist_count);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - DecorNest</title>
<link href="../css/style.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to bottom right, #01053d, #5f72bd);
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    margin: 0;
}
.dashboard-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100%;
    gap: 20px;
}
.card-box {
    background-color: #ffffff;
    color: #01053d;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    text-align: center;
    width: 100%;
    max-width: 500px;
}
.card-box h2 {
    font-weight: 700;
}
.btn-dashboard {
    display: block;
    margin: 10px 0;
    padding: 12px 20px;
    font-weight: bold;
    border-radius: 8px;
    width: 80%;
}
.btn-logout {
    background-color: #ff4d4d;
    border: none;
}
.btn-logout:hover { background-color: #cc0000; }
.btn-primary { background-color: #01053d; color:white; }
.btn-primary:hover { background-color: #5f72bd; color:white; }
</style>
</head>
<body>

<div class="dashboard-container">
    <div class="card-box">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
        <p>Manage your shopping experience from here.</p>
        
        <a href="../browse_products.php" class="btn btn-primary btn-dashboard">Browse Products</a>
        <a href="../cart.php" class="btn btn-primary btn-dashboard">Cart (<?php echo $cart_count; ?>)</a>
        <a href="../wishlist.php" class="btn btn-primary btn-dashboard">Wishlist (<?php echo $wishlist_count; ?>)</a>
        <a href="logout.php" class="btn btn-logout btn-dashboard">Logout</a>
    </div>
</div>

</body>
</html>
