<?php
require_once "../../includes/autoload.php";
$db = new Database();
$conn = $db->connect();
$product = new Product($conn);
$id = $_GET["id"];
$data = $product->getProductForEdit($id);
$subcategoryQuery = $conn->query(
    "SELECT id,name FROM subcategories ORDER BY name"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            width: 700px;
            margin: 30px auto;
            font-family: Arial;
        }
        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }
        img {
            width: 100px;
            margin-bottom: 15px;
        }
        button {
            background: green;
            color: white;
            padding: 12px 25px;
            border: none;
        }
    </style>
</head>
<body>
    <h2>Edit Product</h2>
    <form action="update.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data["id"] ?>"
        >
        <label>Subcategory</label>
        <select name="subcategory">
            <?php while($row=$subcategoryQuery->fetch_assoc()){ ?>
            <option value="<?= $row["id"] ?>"
                <?= $row["id"]==$data["subcategory_id"] ? "selected" : "" ?>
                >
                <?= $row["name"] ?>
            </option>
            <?php } ?>
        </select>
        <label>Title</label>
        <input type="text" name="title" value="<?= $data["title"] ?>"
        >
        <label>Slug</label>
        <input type="text" name="slug" value="<?= $data["slug"] ?>"
        >
        <label>Description</label>
        <textarea name="description"><?= $data["description"] ?></textarea>
        <label>Brand</label>
        <input type="text" name="brand" value="<?= $data["brand"] ?>"
        >
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $data["price"] ?>"
        >
        <label>Discount</label>
        <input type="number" step="0.01" name="discount" value="<?= $data["discount"] ?>"
        >
        <label>Current Image</label>
        <br>
        <img src="../../uploads/products/<?= $data["thumbnail"] ?>"
        >
        <br>
        <input type="hidden" name="old_image" value="<?= $data["thumbnail"] ?>"
        >
        <label>Change Image</label>
        <input type="file" name="thumbnail">
        <button>
            Update Product
        </button>
    </form>
</body>
</html>