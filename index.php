<?php
session_start();
include('includes/db.php'); // Include database connection
 include('includes/navbar.php');

// Initialize wishlist if not already
if(!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DecorNest - Welcome</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body, html { margin:0; padding:0; font-family:'Segoe UI', sans-serif; background-color:#f2f2f2; }
.navbar { background-color:#01053dff; padding:1rem; display:flex; justify-content:space-between; align-items:center; color:white; }
.navbar a { color:white; text-decoration:none; margin:0 10px; padding:8px 12px; border-radius:4px; transition:all 0.3s; }
.navbar a:hover { background-color:#f3ebebff; color:#885d0fff; }
.logo { font-size:1.8rem; font-weight:bold; }
.search-container { display:flex; gap:0.5rem; }
.search-container input[type="text"] { padding:0.5rem; border:1px solid #ccc; border-radius:4px; flex:1; }
.search-container button { background-color:#4CAF50; border:none; color:white; padding:0.5rem 1rem; border-radius:4px; cursor:pointer; }
.search-container button:hover { background-color:#45a049; }
.hero { background-image: url('images/home_background.jpg'); background-size:cover; background-position:center; height:75vh; display:flex; align-items:center; justify-content:center; color:white; }
.hero-text { background-color: rgba(0,0,0,0.6); padding:2rem; border-radius:10px; text-align:center; }
.slider-section { padding:2rem; background-color:#FFF3E0; }
.carousel-item img { height:350px; object-fit:cover; }
.wishlist-btn { background-color: #ff4d4d; border:none; color:white; font-weight:bold; padding:5px 10px; margin-top:5px; border-radius:4px; cursor:pointer; }
.wishlist-btn:hover { background-color:#cc0000; }
.contact-info { background-color:#333; color:white; padding:2rem; text-align:center; }
</style>
</head>
<body>
 
</div>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-text">
        <h1>Welcome to DecorNest</h1>
        <p>Your one-stop shop for all decorative home needs.</p>
        <p>Be Elegant in Your Mess or Be Classy in Your Privacy</p>
        <p>Design your own home with the best decors from DecorNest.</p>
    </div>
</section>

<!-- Product Carousel -->
<section class="slider-section">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $result = $conn->query("SELECT * FROM products ORDER BY product_id DESC LIMIT 3");
            $active = "active";
            while($row = $result->fetch_assoc()):
            ?>
            <div class="carousel-item <?php echo $active; ?>">
                <img src="images/<?php echo $row['image']; ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <div class="carousel-caption d-none d-md-block">
                    <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                    <p>Rs. <?php echo number_format($row['price'],2); ?></p>
                    <a href="product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-primary btn-sm mb-1">View Product</a>
                    <a href="browse_products.php?add_wishlist=<?php echo $row['product_id']; ?>" class="wishlist-btn btn btn-sm">
                        <?php echo in_array($row['product_id'], $_SESSION['wishlist']) ? "❤️ Added" : "🤍 Add to Wishlist"; ?>
                    </a>
                </div>
            </div>
            <?php
            $active = "";
            endwhile;
            ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-info">
    <h2>Contact Us</h2>
    <p>Email: support@decornest.com</p>
    <p>Address: Bagbazar, Kathmandu, Nepal</p>
    <p>Telephone: +977-9823456789</p>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
