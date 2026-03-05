<?php
include 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $conn->query("DELETE FROM incomes WHERE id = $id");
}
header("Location: incomes.php");
?>