<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once('db.php');
// Ensure wishlist session exists
if(!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $cart_count = $row['total'] ?? 0;
    $stmt->close();
}
$wishlist_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $wishlist_count = $row['total'] ?? 0;
    $stmt->close();
}

?>
<!-- Navbar -->
<div class="navbar">
    <div class="logo">DecorNest</div>

    <div class="nav-right">
        <!-- Navigation Links -->
        <div class="nav-links">
            <a href="index.php#home">Home</a>
            <a href="browse_products.php">Browse Products</a>

            <?php if(isset($_SESSION['user'])): ?>
                <a href="user/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user']); ?>)</a>
            <?php else: ?>
                <a href="user/register_login.php">Register/Login</a>
            <?php endif; ?>

            <a href="cart.php">Cart (<?php echo  $cart_count; ?>)</a>
            <a href="wishlist.php">Wishlist (<?php echo $wishlist_count; ?>)</a>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form action="search.php" method="GET" class="d-flex">
                <input type="text" name="query" placeholder="Search decor items..." required>
                <button type="submit">Search</button>
            </form>
        </div>
    </div>
</div>

