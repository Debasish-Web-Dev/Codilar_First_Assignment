<?php
require_once "../../includes/autoload.php";
$database = new Database();
$conn = $database->connect();
$subcategoryQuery = $conn->query(
    "SELECT id,name FROM subcategories ORDER BY name"
);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial;
            width: 700px;
            margin: 30px auto;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        button {
            padding: 12px 25px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Add Product</h2>
    <form action="save.php" method="POST" enctype="multipart/form-data">
        <label>Subcategory</label>
        <select name="subcategory">
            <?php while ($row = $subcategoryQuery->fetch_assoc()) { ?>
                <option value="<?= $row["id"] ?>">
                    <?= $row["name"] ?>
                </option>
            <?php } ?>
        </select>
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Slug</label>
        <input type="text" name="slug" required>
        <label>Description</label>
        <textarea name="description" rows="5"></textarea>
        <label>Brand</label>
        <input type="text" name="brand">
        <label>Price</label>
        <input type="number" step="0.01" name="price">
        <label>Discount</label>
        <input type="number" step="0.01" name="discount">
        <label>Thumbnail</label>
        <input type="file" name="thumbnail" required>
        <button>
            Save Product
        </button>
    </form>
</body>

</html>