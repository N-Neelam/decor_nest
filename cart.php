<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('includes/db.php');
include('includes/navbar.php'); 

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user/register_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle quantity update
if (isset($_POST['update'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    if ($quantity > 0) {
        $stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE cart_id=? AND user_id=?");
        $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: cart.php");
    exit();
}

// Handle removal
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$stmt = $conn->prepare("
    SELECT c.cart_id, p.product_id, p.name, p.price, p.image, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.product_id 
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - DecorNest</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
table img { width:80px; height:80px; object-fit:cover; }
.qty-input { width:60px; text-align:center; }
</style>
</head>
<body>

<div class="container mt-5">
<h2>Your Shopping Cart</h2>

<?php if (empty($cart_items)): ?>
    <p>Your cart is empty. <a href="browse_products.php">Go shopping</a></p>
<?php else: ?>
<form method="POST">
<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Price (Rs)</th>
            <th>Quantity</th>
            <th>Total (Rs)</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cart_items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><img src="images/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
            <td><?php echo number_format($item['price'],2); ?></td>
            <td>
                <form method="POST" style="display:flex; align-items:center; gap:5px;">
                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                    <input type="number" class="qty-input form-control" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                    <button type="submit" name="update" class="btn btn-sm btn-primary">Update</button>
                </form>
            </td>
            <td><?php echo number_format($item['price'] * $item['quantity'],2); ?></td>
            <td>
                <a href="?remove=<?php echo $item['cart_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove this item?')">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h4>Total: Rs <?php echo number_format($total,2); ?></h4>
    <div class="d-flex gap-2">
        <a href="browse_products.php" class="btn btn-primary btn-lg">Browse More Products</a>
        <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
    </div>
</div>

</form>
<?php endif; ?>

</div>

</body>
</html>
