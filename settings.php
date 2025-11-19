<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["theme"] = $_POST["theme"];
    header("Location: home.php");
    exit;
}
?>
<h2>Choose Theme</h2>

<form method="POST">
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>
    <button type="submit">Save</button>
</form>
