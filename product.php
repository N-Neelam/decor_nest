<?php
include('includes/db.php');
include('includes/navbar.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "No product specified.";
    exit;
}

$product_id = intval($_GET['id']); // Sanitize input

$sql = "SELECT * FROM products WHERE product_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Product not found.";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($product['name']); ?> - DecorNest</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { font-family: 'Segoe UI', sans-serif; background-color: #f2f2f2; }
.product-container { max-width: 900px; margin: 50px auto; background-color: #fff; padding: 30px; border-radius: 10px; display: flex; flex-wrap: wrap; gap: 30px; }
.product-image { flex: 1 1 300px; max-width: 400px; }
.product-image img { width: 100%; border-radius: 10px; }
.product-details { flex: 2 1 400px; }
.product-details h2 { color: #01053d; margin-bottom: 20px; }
.product-details p { font-size: 1.1rem; margin-bottom: 15px; }
.product-details .price { font-size: 1.5rem; color: #4CAF50; font-weight: bold; margin-bottom: 20px; }
.btn-add-cart { background-color: #4CAF50; color: white; font-weight: bold; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
.btn-add-cart:hover { background-color: #45a049; }
</style>
</head>
<body>

<div class="container product-container">
  <div class="product-image">
    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
  </div>
  <div class="product-details">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <p class="price">Price: Rs <?php echo number_format($product['price'], 2); ?></p>
    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
    <form action="cart.php" method="POST">
      <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
      <input type="number" name="quantity" value="1" min="1" style="width:60px; margin-right:10px;">
      <button type="submit" class="btn-add-cart">Add to Cart</button>
    </form>
  </div>
</div>

</body>
</html>
