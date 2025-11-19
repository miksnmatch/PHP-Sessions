<?php
session_start();
?>
<h2>Your Cart</h2>

<ul>
    <?php 
    foreach ($_SESSION["cart"] as $item) {
        echo "<li>$item</li>";
    }
    ?>
</ul>

<a href="shop.php">Back to shop</a>
