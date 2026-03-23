<?php
require('konekcija.php');
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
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


$marka = $model = $godina = $cijena = $opis = "";
$markaErr = $modelErr = $godinaErr = $cijenaErr = $opisErr = "";
$provjera = true;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    // Validacija forme
    if (empty($_POST["marka"])) {
        $markaErr = "Marka je obavezna.";
        $provjera = false;
    } else {
        $marka = intval($_POST["marka"]);
    }

    if (empty($_POST["model"])) {
        $modelErr = "Model je obavezan.";
        $provjera = false;
    } else {
        $model = intval($_POST["model"]);
    }

    if (empty($_POST["godina"])) {
        $godinaErr = "Godina je obavezna.";
        $provjera = false;
    } else {
        $godina = intval($_POST["godina"]);
    }

    if (empty($_POST["cijena"])) {
        $cijenaErr = "Cijena je obavezna.";
        $provjera = false;
    } else {
        $cijena = floatval($_POST["cijena"]);
    }

    if (empty($_POST["opis"])) {
        $opisErr = "Opis je obavezan.";
        $provjera = false;
    } else {
        $opis = trim($_POST["opis"]);
    }

    // Unos u bazu
    if ($provjera) {
        $stmt = $conn->prepare("INSERT INTO oglasi (marka_id, model_id, godina, cijena, opis, korisnik_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidsi", $marka, $model, $godina, $cijena, $opis, $korisnik_id);

        if ($stmt->execute()) {
            echo "<script>alert('Oglas je uspješno dodat!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Greška prilikom dodavanja oglasa.');</script>";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dodaj oglas</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="form-wrapper">
    <h2>Dodaj novi oglas</h2>
    <form method="post" action="dodaj.php">
        <label for="marka">Marka:</label>
        <select id="marka" name="marka" required>
            <option value="">Izaberi marku</option>
            <?php
            $sql = "SELECT * FROM marka";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                $selected = ($row['id'] == $marka) ? 'selected' : '';
                echo "<option value='" . $row['id'] . "' $selected>" . htmlspecialchars($row['naziv']) . "</option>";
            }
            ?>
        </select><span style="color:red;"><?php echo $markaErr ?></span>

        <label for="model">Model:</label>
        <select id="model" name="model" required>
            <option value="">Prvo izaberite marku</option>
        </select><span style="color:red;"><?php echo $modelErr ?></span>

        <label for="godina">Godina:</label>
        <input type="number" name="godina" value="<?php echo htmlspecialchars($godina); ?>" min="1900" max="2099" required>
        <span style="color:red;"><?php echo $godinaErr ?></span>

        <label for="cijena">Cijena (€):</label>
        <input type="number" name="cijena" value="<?php echo htmlspecialchars($cijena); ?>" min="0" step="0.01" required>
        <span style="color:red;"><?php echo $cijenaErr ?></span>

        <label for="opis">Opis:</label>
        <textarea name="opis" rows="4" required><?php echo htmlspecialchars($opis); ?></textarea>
        <span style="color:red;"><?php echo $opisErr ?></span>

        <button type="submit" name="submit">Dodaj oglas</button>
    </form>
</div>


<script>
    document.getElementById('marka').addEventListener('change', function () {
        const markaId = this.value;
        const modelSelect = document.getElementById('model');
        modelSelect.innerHTML = '<option value="">Učitavanje...</option>';

        if (markaId) {
            fetch('dohvati_modele.php?marka_id=' + markaId)
                .then(response => response.json())
                .then(data => {
                    modelSelect.innerHTML = '<option value="">Izaberi model</option>';
                    data.forEach(model => {
                        const option = document.createElement('option');
                        option.value = model.id;
                        option.textContent = model.naziv;
                        modelSelect.appendChild(option);
                    });
                });
        } else {
            modelSelect.innerHTML = '<option value="">Prvo izaberite marku</option>';
        }
    });
</script>

</body>
</html>
