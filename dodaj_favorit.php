<?php

require('konekcija.php');
session_start();

if (!isset($_SESSION['username'])) {
    echo "Morate biti prijavljeni.";
    exit();
}

$oglas_id = $_POST['oglas_id'];
$username = $_SESSION['username'];


$sqlUser = "SELECT id FROM korisnici WHERE username = ?";
$stmt = $conn->prepare($sqlUser);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($korisnik_id);
$stmt->fetch();
$stmt->close();


$sqlInsert = "INSERT IGNORE INTO favoriti (korisnici_id, oglasi_id) VALUES (?, ?)";
$stmt = $conn->prepare($sqlInsert);
$stmt->bind_param("ii", $korisnik_id, $oglas_id);

if ($stmt->execute()) {
    echo "Oglas dodat u favorite!";
} else {
    echo "Greška prilikom dodavanja u favorite.";
}

$stmt->close();

