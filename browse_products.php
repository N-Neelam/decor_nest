<?php
session_start();
include('includes/db.php');
include('includes/navbar.php'); 

// Redirect users to login if they try to add to cart or wishlist
if(isset($_GET['add_cart']) || isset($_GET['add_wishlist'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: user/register_login.php");
        exit();
    }
}

// Handle Add to Cart
if(isset($_GET['add_cart'])) {
    $product_id = (int)$_GET['add_cart'];
    $user_id = $_SESSION['user_id'];

    $checkCart = $conn->prepare("SELECT cart_id FROM cart WHERE user_id=? AND product_id=?");
    $checkCart->bind_param("ii", $user_id, $product_id);
    $checkCart->execute();
    $checkCart->store_result();

    if($checkCart->num_rows == 0) {
        $insertCart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insertCart->bind_param("ii", $user_id, $product_id);
        $insertCart->execute();
    }

    header("Location: browse_products.php");
    exit();
}

// Handle Add to Wishlist
if(isset($_GET['add_wishlist'])) {
    $product_id = (int)$_GET['add_wishlist'];
    $user_id = $_SESSION['user_id'];

    $checkWish = $conn->prepare("SELECT wish_id FROM wishlist WHERE user_id=? AND product_id=?");
    $checkWish->bind_param("ii", $user_id, $product_id);
    $checkWish->execute();
    $checkWish->store_result();

    if($checkWish->num_rows == 0) {
        $insertWish = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $insertWish->bind_param("ii", $user_id, $product_id);
        $insertWish->execute();
    }

    header("Location: browse_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Browse Products - DecorNest</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
.products-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:1.5rem; padding:2rem; }
.card img { height:200px; object-fit:cover; }
.cart-btn { background-color: #4CAF50; border:none; color:white; font-weight:bold; margin-bottom:0.5rem; }
.cart-btn:hover { background-color:#45a049; }
.wishlist-btn { background-color: #ff4d4d; border:none; color:white; font-weight:bold; margin-top:0.5rem; }
.wishlist-btn:hover { background-color: #cc0000; }
</style>
</head>
<body>

<section class="products-grid">
<?php
$result = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
while($row = $result->fetch_assoc()):
?>
<div class="card p-3">
    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
    <div class="card-body">
        <h5><?php echo htmlspecialchars($row['name']); ?></h5>
        <p>Rs. <?php echo number_format($row['price'], 2); ?></p>
        
        <!-- Add to Cart -->
        <a href="?add_cart=<?php echo $row['product_id']; ?>" class="cart-btn w-100 btn">Add to Cart</a>

        <!-- Add to Wishlist -->
        <a href="?add_wishlist=<?php echo $row['product_id']; ?>" class="wishlist-btn w-100 btn">
            Add to Wishlist
        </a>
    </div>
</div>
<?php endwhile; ?>
</section>

</body>
</html>
