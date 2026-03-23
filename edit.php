<?php
require('konekcija.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id == 0) {
    die('Nevažeći ID oglasa.');
}


$stmt = $conn->prepare("SELECT marka_id, model_id, godina, cijena FROM oglasi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$oglas = $result->fetch_assoc();
if (!$oglas) {
    die('Oglas nije pronađen.');
}


$marka_naziv = "";
if ($oglas['marka_id']) {
    $stmt2 = $conn->prepare("SELECT naziv FROM marka WHERE id=?");
    $stmt2->bind_param("i", $oglas['marka_id']);
    $stmt2->execute();
    $stmt2->bind_result($marka_naziv);
    $stmt2->fetch();
    $stmt2->close();
}

$model_naziv = "";
if ($oglas['model_id']) {
    $stmt3 = $conn->prepare("SELECT naziv FROM model WHERE id=?");
    $stmt3->bind_param("i", $oglas['model_id']);
    $stmt3->execute();
    $stmt3->bind_result($model_naziv);
    $stmt3->fetch();
    $stmt3->close();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $godina = $_POST['godina'];
    $cijena = $_POST['cijena'];

    $stmt = $conn->prepare("UPDATE oglasi SET godina=?, cijena=? WHERE id=?");
    $stmt->bind_param("idi", $godina, $cijena, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edituj oglas</title>
    <link rel="stylesheet" href="index.css">

</head>
<body>
<div class="edit-form-wrapper">
    <h2>Edituj oglas</h2>
    <form class="edit-form" method="post" action="">
        <label for="marka">Marka:</label>
        <input type="text" class="readonly-field" value="<?= htmlspecialchars($marka_naziv) ?>" readonly disabled>

        <label for="model">Model:</label>
        <input type="text" class="readonly-field" value="<?= htmlspecialchars($model_naziv) ?>" readonly disabled>

        <label for="godina">Godina:</label>
        <input type="number" id="godina" name="godina" value="<?= htmlspecialchars($oglas['godina']); ?>" min="1900" max="2099" required>

        <label for="cijena">Cijena:</label>
        <input type="number" id="cijena" name="cijena" value="<?= htmlspecialchars($oglas['cijena']); ?>" step="0.01" min="0" required>

        <button type="submit">Sačuvaj izmjene</button>
    </form>
</div>
</body>
</html>