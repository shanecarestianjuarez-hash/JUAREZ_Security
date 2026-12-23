<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_login();
require_type("Farmer");

$farmerId = current_user_id();
$product = ["product_id"=>"","product_name"=>"","category"=>"Vegetables","description"=>"","price"=>"","unit"=>"kg","quantity_available"=>"","image_emoji"=>"🍅","status"=>"active"];
$editing = false;
if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? AND farmer_id = ?");
    $stmt->bind_param("ii", $id, $farmerId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) { $product = $row; $editing = true; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo $editing ? "Edit" : "Add"; ?> Product - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1><?php echo $editing ? "Edit Product" : "Add Product"; ?></h1>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <form method="post" action="product_save.php">
        <input type="hidden" name="product_id" value="<?php echo h($product["product_id"]); ?>">
        <p><label>Product name<br><input type="text" name="product_name" required value="<?php echo h($product["product_name"]); ?>"></label></p>
        <p><label>Category<br><input type="text" name="category" value="<?php echo h($product["category"]); ?>"></label></p>
        <p><label>Description<br><textarea name="description" rows="3" cols="40"><?php echo h($product["description"]); ?></textarea></label></p>
        <p><label>Price<br><input type="number" step="0.01" min="0" name="price" required value="<?php echo h($product["price"]); ?>"></label></p>
        <p><label>Unit<br><input type="text" name="unit" value="<?php echo h($product["unit"]); ?>"></label></p>
        <p><label>Quantity available<br><input type="number" min="0" name="quantity_available" required value="<?php echo h($product["quantity_available"]); ?>"></label></p>
        <p><label>Emoji<br><input type="text" name="image_emoji" value="<?php echo h($product["image_emoji"]); ?>"></label></p>
        <p><label>Status<br>
            <select name="status">
                <option value="active" <?php echo $product["status"]==="active"?"selected":""; ?>>active</option>
                <option value="inactive" <?php echo $product["status"]==="inactive"?"selected":""; ?>>inactive</option>
            </select></label></p>
        <p><button type="submit">Save</button> <a href="my_products.php">Cancel</a></p>
    </form>
</main>
</body>
</html>

