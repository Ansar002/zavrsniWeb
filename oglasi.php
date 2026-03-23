<?php
require ("konekcija.php");
session_start();


if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit();
}
$loggedUser = $_SESSION['username'];

$sqlUser = "SELECT id FROM korisnici WHERE username = ?";
$stmt = $conn->prepare($sqlUser);
$stmt->bind_param("s", $loggedUser);
$stmt->execute();
$stmt->bind_result($loggedUserId);
$stmt->fetch();
$stmt->close();


$sql = 'SELECT oglasi.id as id, marka.naziv as marka, model.naziv as model, oglasi.godina as godina, oglasi.cijena as cijena, oglasi.korisnik_id as korisnik
        FROM oglasi
        LEFT JOIN marka ON marka.id = oglasi.marka_id
        LEFT JOIN model ON model.id = oglasi.model_id';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$marka_id = isset($_GET['marka_id']) ? intval($_GET['marka_id']) : '';


if (!empty($search) && empty($marka_id)) {
    $sql .= " WHERE marka.naziv LIKE '%$search%' OR model.naziv LIKE '%$search%'";
} elseif (!empty($marka_id) && empty($search)) {
    $sql .= " WHERE marka.id = $marka_id";
} elseif (!empty($marka_id) && !empty($search)) {
    $sql .= " WHERE (marka.naziv LIKE '%$search%' OR model.naziv LIKE '%$search%') AND marka.id = $marka_id";
}

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<tr><td colspan='5'>Nema rezultata</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["marka"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["model"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["godina"]) . "</td>";
        echo "<td>" . number_format($row["cijena"], 0, ',', '.') . " €</td>";
        echo "<td class='opcije'>";
        if ($loggedUser == 'admin') {
            echo "<a href='edit.php?id=" . $row['id'] . "'><button>Edituj</button></a> ";
            echo "<button class='delete-btn' data-id='" . $row['id'] . "' style='background-color:##29cc5a; color:#210909;'>Obriši</button>";
            echo "<button onclick='dodajUFavorit(" . $row['id'] . ")'>&#9734;</button>";
        } else if ($row['korisnik'] == $loggedUserId) {
            echo "<a href='edit.php?id=" . $row['id'] . "'><button>Edituj</button></a> ";
            echo "<button class='delete-btn' data-id='" . $row['id'] . "' style='background-color:#29cc5a; color:#210909;'>Obriši</button>";
            echo "<button onclick='dodajUFavorit(" . $row['id'] . ")'>&#9734;</button>";
        }
        echo "</td>";
        echo "</tr>";
    }
}
?>



<script>
    function dodajUFavorit(oglasId) {
        fetch('dodaj_favorit.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'oglas_id=' + oglasId
        })
            .then(response => response.text())
            .then(data => {
                alert(data);
            })
            .catch(error => {
                alert('Greška prilikom dodavanja u favorite.');
            });
    }</script>

