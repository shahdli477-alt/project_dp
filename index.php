
<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");
?>

<h2>Welcome</h2>
<p><a href="edit.php">Edit your data</a></p>