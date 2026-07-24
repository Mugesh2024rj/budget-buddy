<?php
// Admin Service: Get all categories
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

$result     = mysqli_query($conn, "SELECT * FROM category_list ORDER BY id DESC");
$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}
return $categories;
