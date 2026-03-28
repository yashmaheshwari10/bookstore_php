<?php include 'navbar.php'; ?>

<h2>Login</h2>

<form action="process_login.php" method="POST">
    <input name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Login</button>
</form>