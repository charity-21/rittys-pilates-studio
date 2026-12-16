<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$full_name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$service = trim($_POST["service"] ?? "");
$notes = trim($_POST["notes"] ?? "");

$allowed_services = [
    "Reformer Pilates", "Beginner Pilates", "Body Scrub",
    "Relief Massage", "Facial"
];

if ($full_name === "" || $phone === "" || !in_array($service, $allowed_services, true)) {
    header("Location: index.php?status=error#checkin");
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO visits (full_name, phone, service, notes, time_in)
     VALUES (:full_name, :phone, :service, :notes, NOW())"
);
$stmt->execute([
    ":full_name" => $full_name,
    ":phone" => $phone,
    ":service" => $service,
    ":notes" => $notes
]);

header("Location: index.php?status=checkedin#records");
exit;
?>