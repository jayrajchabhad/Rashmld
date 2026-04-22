<?php
require __DIR__ . '/../db.php';

$id = $_GET['id'];

$sql = "SELECT p.name, oi.quantity, oi.price 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = $id";

$result = $conn->query($sql);
?>

<h2>Order Details</h2>

<table border="1">
<tr><th>Product</th><th>Qty</th><th>Price</th></tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['price'] ?></td>
</tr>
<?php endwhile; ?>

</table>