<?php
session_start();

$theme = $_SESSION["theme"] ?? "light";
?>
<body style="background: <?= $theme === 'dark' ? '#222' : '#fff' ?>;
             color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;">

<h1>Welcome!</h1>
<p>Your selected theme is: <?= $theme ?></p>

<a href="settings.php">Change Theme</a>
</body>
