<form action="index.php" method="post">
    <label>Username:</label><br>
    <input type="text" name="username"><br>
    <label>login:</label><br>
    <input type="text" name="login"><br>
    <input type="submit" value="login">
</form>


<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    if (empty($username)) {
        echo "Username is missing.";
    } else {
        echo "Hello {$username}";
    }
}
?>















