<?php 
include 'db.php'; 
include 'navbar.php';

$result = $conn->query("SELECT * FROM books");
?>

<h2>Catalogue</h2>

<div style="display:flex;flex-wrap:wrap;">
<?php while($row = $result->fetch_assoc()) { ?>
    <div style="border:1px solid black;padding:10px;margin:10px;width:200px;">
        <img src="<?php echo $row['image_url']; ?>" width="150"><br>
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <b>$<?php echo $row['price']; ?></b>
    </div>
<?php } ?>
</div>