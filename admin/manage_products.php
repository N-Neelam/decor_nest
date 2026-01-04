<?php
include('../includes/db.php');

$msg = "";

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    
    $stmt_img = $conn->prepare("SELECT image FROM products WHERE product_id=?");
    $stmt_img->bind_param("i", $delete_id);
    $stmt_img->execute();
    $stmt_img->bind_result($image_name);
    $stmt_img->fetch();
    $stmt_img->close();

    if (file_exists('../images/'.$image_name)) unlink('../images/'.$image_name);

    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) $msg = "Product deleted successfully.";
    else $msg = "Error deleting product.";
}

$result = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
?>
