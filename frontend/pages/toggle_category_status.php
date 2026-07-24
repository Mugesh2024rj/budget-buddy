<?php
require '../../database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['action'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'toggle' && isset($_POST['current_status'])) {
        $current = intval($_POST['current_status']);
        $newStatus = $current ? 0 : 1;
        $query = "UPDATE category_list SET status = $newStatus WHERE id = $id";
        mysqli_query($conn, $query);
    } elseif ($action === 'delete') {
        $query = "DELETE FROM category_list WHERE id = $id";
        mysqli_query($conn, $query);
    }
}
header("Location: category_list.php");
exit;
