
<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Purchase</title>
</head>
<body>

<h2>Purchase Product</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Product: <input type="text" name="product" required><br><br>
    Quantity: <input type="number" name="quantity" required><br><br>
    <button type="submit" name="submit">Submit</button>
</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO orders (name, product, quantity) VALUES ('$name', '$product', '$quantity')";

    if($conn->query($sql) === TRUE){
        echo "<p>Order placed successfully!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

</body>
</html>
