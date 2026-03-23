<?php
require("konekcija.php");

if (isset($_GET['marka_id'])) {
    $marka_id = intval($_GET['marka_id']);

    $sql = "SELECT id, naziv FROM model WHERE marka_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $marka_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $modeli = [];
    while ($row = $result->fetch_assoc()) {
        $modeli[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($modeli);
}