<?php
require ("konekcija.php");
session_start();
if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit();
}
$loggedUser = $_SESSION['username'];
?><!DOCTYPE html>
<html lang="me">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Auto Oglasi</title>
    <link rel="stylesheet" href="index.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
<nav class="navbar">
    <ul>
        <li><a href="#">Početna</a></li>
        <li><a href="dodaj.php">Dodaj auto</a></li>
        <li><a href="favorit.php">Moji favoriti</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<div class="container">
    <div class="filter-options">
        <input type="text" id="searchInput" placeholder="Pretraga po nazivu, opisu..." >
        <select id="brandDropdown" >
            <option value="">Sve marke</option>
            <?php
            $sql = "SELECT * FROM marka";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['naziv']) . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="oglasi">
        <table>
            <thead>
            <tr>
                <th>Marka</th>
                <th>Model</th>
                <th>Godina</th>
                <th>Cijena</th>
                <th class="opcije">Opcije</th>
            </tr>
            </thead>
            <tbody id="adsBody">
            </tbody>
        </table>
    </div>
</div>
<script src="scriptAjax.js"></script>
</body>
</html>

