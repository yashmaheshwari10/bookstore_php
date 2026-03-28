<?php include 'navbar.php'; ?>

<h2>Register</h2>

<form action="process_register.php" method="POST">
    <input name="name" placeholder="Name"><br><br>
    <input name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit">Register</button>
</form>