<?php
class Category
{
    private $conn;
    public function __construct($connection)
    {
        $this->conn = $connection;
    }
    public function getAllCategories()
    {
        $sql = "
            SELECT
                c.id AS category_id,
                c.name AS category_name,
                c.slug AS category_slug,
                c.image AS category_image,
                s.id AS subcategory_id,
                s.name AS subcategory_name,
                s.slug AS subcategory_slug
            FROM categories c
            LEFT JOIN subcategories s
            ON c.id = s.category_id
            WHERE c.status = 1
            AND s.status = 1
            ORDER BY
            c.id,
            s.name
        ";
        $result = $this->conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categoryId = $row["category_id"];
            if (!isset($categories[$categoryId])) {
                $categories[$categoryId] = [
                    "id" => $row["category_id"],
                    "name" => $row["category_name"],
                    "slug" => $row["category_slug"],
                    "image" => $row["category_image"],
                    "subcategories" => []
                ];
            }
            $categories[$categoryId]["subcategories"][] = [
                "id" => $row["subcategory_id"],
                "name" => $row["subcategory_name"],
                "slug" => $row["subcategory_slug"]
            ];
        }
        return array_values($categories);
    }
}