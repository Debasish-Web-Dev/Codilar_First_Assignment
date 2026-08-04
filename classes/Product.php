<?php
class Product
{
    private $conn;
    public function __construct($connection)
    {
        $this->conn = $connection;
    }

    //It is used for PLP page
    // public function getProductsBySubcategory($subcategorySlug)
    // {
    //     $sql = "
    //         SELECT
    //             p.id,
    //             p.title,
    //             p.slug,
    //             p.description,
    //             p.brand,
    //             p.price,
    //             p.discount,
    //             p.thumbnail
    //         FROM products p
    //         INNER JOIN subcategories s
    //         ON p.subcategory_id = s.id
    //         WHERE
    //             s.slug = ?
    //             AND p.status = 1
    //         ORDER BY p.id
    //     ";
    //     $statement = $this->conn->prepare($sql);
    //     $statement->bind_param("s", $subcategorySlug);
    //     $statement->execute();
    //     $result = $statement->get_result();
    //     $products = [];
    //     while ($row = $result->fetch_assoc()) {
    //         $products[] = $row;
    //     }
    //     return $products;
    // }

    // It is used for PDP page
    public function getProductById($id)
    {
        $sql = "
            SELECT
                p.id,
                p.title,
                p.slug,
                p.description,
                p.brand,
                p.price,
                p.discount,
                p.thumbnail,
                s.name AS subcategory_name,
                c.name AS category_name
            FROM products p
            INNER JOIN subcategories s
            ON p.subcategory_id = s.id
            INNER JOIN categories c
            ON s.category_id = c.id
            WHERE
                p.id = ?
                AND p.status = 1
        ";
        $statement = $this->conn->prepare($sql);
        $statement->bind_param("i", $id);
        $statement->execute();
        $result = $statement->get_result();
        $product = $result->fetch_assoc();
        if (!$product) {
            return null;
        }
        $imageSql = "
            SELECT image
            FROM product_images
            WHERE product_id = ?
        ";
        $imageStatement = $this->conn->prepare($imageSql);
        $imageStatement->bind_param("i", $id);
        $imageStatement->execute();
        $imageResult = $imageStatement->get_result();
        $images = [];
        while ($row = $imageResult->fetch_assoc()) {
            $images[] = $row["image"];
        }
        $product["images"] = $images;
        return $product;
    }


    // Admin panal all products
    public function getAllProducts()
    {
        $sql = "
            SELECT
                p.id,
                p.title,
                p.brand,
                p.price,
                p.thumbnail,
                c.name AS category,
                s.name AS subcategory
            FROM products p
            INNER JOIN subcategories s
            ON p.subcategory_id = s.id
            INNER JOIN categories c
            ON s.category_id = c.id
            ORDER BY p.id DESC
        ";
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        return $products;
    }


    // this is for admin add product
    public function addProduct(
        $subcategory,
        $title,
        $slug,
        $description,
        $brand,
        $price,
        $discount,
        $thumbnail
    )
    {
        $sql = "
            INSERT INTO products
            (
                subcategory_id,
                title,
                slug,
                description,
                brand,
                price,
                discount,
                thumbnail
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?
            )
        ";
        $statement = $this->conn->prepare($sql);
        $statement->bind_param(
            "issssdss",
            $subcategory,
            $title,
            $slug,
            $description,
            $brand,
            $price,
            $discount,
            $thumbnail
        );
        return $statement->execute();
    }


    // Admin edit product
    public function getProductForEdit($id)
    {
        $sql = "SELECT * FROM products WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    //Admin update product
    public function updateProduct(
        $id,
        $subcategory,
        $title,
        $slug,
        $description,
        $brand,
        $price,
        $discount,
        $thumbnail
    )
    {
        $sql = "
            UPDATE products
            SET
                subcategory_id=?,
                title=?,
                slug=?,
                description=?,
                brand=?,
                price=?,
                discount=?,
                thumbnail=?
            WHERE id=?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "issssdssi",
            $subcategory,
            $title,
            $slug,
            $description,
            $brand,
            $price,
            $discount,
            $thumbnail,
            $id
        );
        return $stmt->execute();
    }


    //Admin delete product
    public function deleteProduct($id)
    {
        $sql = "DELETE FROM products WHERE id=?";
        $statement = $this->conn->prepare($sql);
        $statement->bind_param("i", $id);
        return $statement->execute();
    }


    // For search functionality
    public function getProducts(
        $subcategory = "",
        $search = ""
    )
    {
        $sql = "
            SELECT
                p.id,
                p.title,
                p.slug,
                p.description,
                p.brand,
                p.price,
                p.discount,
                p.thumbnail
            FROM products p
            INNER JOIN subcategories s
            ON p.subcategory_id = s.id
            WHERE p.status = 1
        ";
        if (!empty($subcategory)) {
            $sql .= " AND s.slug='$subcategory' ";
        }
        if (!empty($search)) {
            $sql .= " AND (p.title LIKE '%$search%' OR p.brand LIKE '%$search%')";
        }
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        return $products;
    }
}