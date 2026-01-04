<?php
include('../includes/db.php');

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $target = '../images/' . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $name, $description, $price, $image_name);
            if ($stmt->execute()) {
                $msg = "Product added successfully!";
            } else {
                $msg = "Error: " . $conn->error;
            }
        } else {
            $msg = "Failed to upload image.";
        }
    } else {
        $msg = "Please upload an image.";
    }
}
?>
