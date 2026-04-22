<?php
require 'auth.php';
require 'db.php';

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=? WHERE id=?");
    $stmt->bind_param("sii", $name, $price, $id);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<form method="post">
    <input name="name" value="<?= $product['name']; ?>" required>
    <input name="price" value="<?= $product['price']; ?>" required>
    <button>Update</button>
</form>
