<?php
session_start();
include('includes/db.php');
include('includes/navbar.php'); 

if(!isset($_SESSION['user_id'])){
    header("Location: user/register_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Remove from wishlist
if(isset($_GET['remove'])){
    $product_id = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    header("Location: wishlist.php");
    exit();
}

// Move to cart
if(isset($_GET['move_to_cart'])){
    $product_id = intval($_GET['move_to_cart']);
    
    // Check if item already in cart
    $checkCart = $conn->prepare("SELECT cart_id FROM cart WHERE user_id=? AND product_id=?");
    $checkCart->bind_param("ii", $user_id, $product_id);
    $checkCart->execute();
    $checkCart->store_result();

    if($checkCart->num_rows == 0){
        $insertCart = $conn->prepare("INSERT INTO cart(user_id, product_id, quantity) VALUES(?, ?, 1)");
        $insertCart->bind_param("ii", $user_id, $product_id);
        $insertCart->execute();
    }

    // Remove from wishlist
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();

    header("Location: wishlist.php");
    exit();
}

// Fetch wishlist items
$stmt = $conn->prepare("SELECT w.wish_id, p.product_id, p.name, p.price, p.image FROM wishlist w JOIN products p ON w.product_id=p.product_id WHERE w.user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$wishlist_items = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Wishlist - DecorNest</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
.card img { height:200px; object-fit:cover; }
.btn-action { margin-top:5px; font-weight:bold; }
</style>
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4">My Wishlist</h2>

    <?php if(count($wishlist_items) == 0): ?>
        <p>Your wishlist is empty.</p>
        <a href="browse_products.php" class="btn btn-primary">Browse Products</a>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach($wishlist_items as $item): ?>
                <div class="col-md-4">
                    <div class="card p-3">
                        <img src="images/<?php echo $item['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="card-text">Rs <?php echo number_format($item['price'],2); ?></p>
                            <a href="?move_to_cart=<?php echo $item['product_id']; ?>" class="btn btn-success btn-action w-100">Move to Cart</a>
                            <a href="?remove=<?php echo $item['product_id']; ?>" class="btn btn-danger btn-action w-100">Remove</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-4">
            <a href="browse_products.php" class="btn btn-primary btn-lg">Browse More Products</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
