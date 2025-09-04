
<?php
session_start();
include "connect/db.php";

if (!isset($_SESSION['user_id'])) die("You must log in first");

$id = (int) $_SESSION['user_id'];

// Get current user data
$sql = "SELECT * FROM users WHERE id=$id LIMIT 1";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Update user data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? $_POST['password'] : $user['password'];

    mysqli_query($conn, "UPDATE users SET username='$username', password='$password' WHERE id=$id");
    $user['username'] = $username;
    echo "Data updated";
}
?>

<form method="post">
    Username: <input type="text" name="username" value="<?= $user['username'] ?>" required><br>
    New password (leave empty to keep current): <input type="password" name="password"><br>
    <button type="submit">Update</button>
</form>