<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "wedding");

$data = json_decode(file_get_contents("php://input"), true);

$guests = json_encode($data["guests"]);
$attend = $data["attend"];
$transfer = $data["transfer"];

$stmt = $conn->prepare("INSERT INTO rsvps (guests, attend, transfer) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $guests, $attend, $transfer);

$stmt->execute();

echo json_encode(["status" => "ok"]);