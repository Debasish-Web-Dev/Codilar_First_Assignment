<?php
require_once "../../includes/autoload.php";
$database = new Database();
$connection = $database->connect();
$product = new Product($connection);
$products = $product->getAllProducts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>
        Product List
    </title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th,
        table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        table th {
            background: #222;
            color: white;
        }
        img {
            width: 70px;
            height: 80px;
            object-fit: cover;
        }
        .add {
            display: inline-block;
            margin-bottom: 20px;
            background: green;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }
        .edit {
            background: orange;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
        }
        .delete {
            background: red;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>
        Product List
    </h1>
    <a class="add" href="add.php">
        Add Product
    </a>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php foreach($products as $item){ ?>
        <tr>
            <td>
                <?= $item["id"] ?>
            </td>
            <td>
                <img src="../../uploads/products/<?= $item["thumbnail"] ?>">
            </td>
            <td>
                <?= $item["title"] ?>
            </td>
            <td>
                <?= $item["brand"] ?>
            </td>
            <td>
                <?= $item["category"] ?>
            </td>
            <td>
                <?= $item["subcategory"] ?>
            </td>
            <td>
                ₹<?= $item["price"] ?>
            </td>
            <td>
                <a class="edit" href="edit.php?id=<?= $item["id"] ?>">
                    Edit
                </a>
                <a class="delete" href="delete.php?id=<?= $item["id"] ?>"
                    onclick="return confirm('Are you sure you want to delete this product?')">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>