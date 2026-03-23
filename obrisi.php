<?php
require('konekcija.php');
session_start();

if(!isset($_SESSION['username'])){
    http_response_code(403);
   header('Location: login.php');
}

if(!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    http_response_code(400);
    die('Pogrešan zahtjev');
}

$id = intval($_POST['id']);
$stmt = $conn->prepare("DELETE FROM oglasi WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

if($stmt->affected_rows == 0){
    http_response_code(404);
    die('Not Found');
}

http_response_code(200);
echo 'Obrisano';