<?php
require ("konekcija.php");
session_start();
if(!isset($_SESSION['username'])){
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$marka_id = isset($_GET['marka_id']) ? intval($_GET['marka_id']) : '';

$sql = "SELECT oglasi.id, marka.naziv AS marka, model.naziv AS model, oglasi.godina, oglasi.cijena
        FROM oglasi
        JOIN marka ON oglasi.marka_id = marka.id
        JOIN model ON oglasi.model_id = model.id
        WHERE 1=1";

if(!empty($marka_id)) {
    $sql .= " AND oglasi.marka_id = $marka_id";
}
if(!empty($search)) {
    $search_sql = $conn->real_escape_string($search);
    $sql .= " AND (model.naziv LIKE '%$search_sql%' OR marka.naziv LIKE '%$search_sql%' OR oglasi.opis LIKE '%$search_sql%')";
}

$sql .= " ORDER BY oglasi.id DESC";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    echo "<tr><td colspan='5'>Nema oglasa po zadatom kriterijumu.</td></tr>";
} else {
    while ($ad = $res->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($ad['marka']) . "</td>
            <td>" . htmlspecialchars($ad['model']) . "</td>
            <td>" . htmlspecialchars($ad['godina']) . "</td>
            <td>" . htmlspecialchars($ad['cijena']) . " €</td>
        </tr>";
    }
}
?>