<?php
session_start();

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (isset($_POST["product"])) {
    $_SESSION["cart"][] = $_POST["product"];
}
?>
<h2>Products</h2>

<form method="POST">
    <button name="product" value="Laptop">Add Laptop</button>
    <button name="product" value="Mouse">Add Mouse</button>
    <button name="product" value="Keyboard">Add Keyboard</button>
</form>

<a href="cart.php">View Cart</a>
