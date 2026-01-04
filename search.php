<?php
session_start();
include('includes/db.php');

if(isset($_GET['query'])) {
    $search = $conn->real_escape_string(trim($_GET['query']));
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%' LIMIT 1");

    if($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        header("Location: product.php?id=" . $product['product_id']);

        exit();
    } else {
        header("Location: browse_products.php?msg=Product+not+found");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
