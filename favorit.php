<?php
require("konekcija.php");
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT id FROM korisnici WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($korisnik_id);
$stmt->fetch();
$stmt->close();

$sql = "SELECT o.id, m.naziv AS marka, mo.naziv AS model, o.godina, o.cijena
        FROM favoriti f
        JOIN oglasi o ON f.oglasi_id = o.id
        JOIN marka m ON o.marka_id = m.id
        JOIN model mo ON o.model_id = mo.id
        WHERE f.korisnici_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $korisnik_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Moji favoriti</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container">
    <h2>Vaši favoriti</h2>
    <table>
        <thead>
        <tr>
            <th>Marka</th>
            <th>Model</th>
            <th>Godina</th>
            <th>Cijena</th>
        </tr>
        </thead>
        <tbody>
       <?php while ($row = $result->fetch_assoc()) {

        echo "<tr>";
            echo "<td>" . htmlspecialchars($row['marka']) . "</td>";
            echo "<td>" . htmlspecialchars($row['model']) . "</td>";
            echo "<td>" . $row['godina'] . "</td>";
            echo "<td>" . number_format($row['cijena'], 0, ',', '.') . " €</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
    <button onclick="window.location.href='index.php'" style="margin-top: 20px; padding: 10px 20px; background-color: #59ff7a; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; color: #1c1f2b; transition: background 0.3s;">
        Nazad na početnu
    </button>
</div>
</body>
</html>
