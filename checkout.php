<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["visit_id"])) {
    $visit_id = (int)$_POST["visit_id"];
    $stmt = $pdo->prepare(
        "UPDATE visits SET time_out = NOW() WHERE id = :id AND time_out IS NULL"
    );
    $stmt->execute([":id" => $visit_id]);
}

header("Location: index.php?status=checkedout#records");
exit;
?>