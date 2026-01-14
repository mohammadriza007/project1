<?php
$conn = new mysqli("localhost", "root", "", "popkoorsing4you");
if ($conn->connect_error) die("Database verbinding mislukt");

/* ======================
   VERWIJDEREN
   ====================== */
if (isset($_GET["delete_nieuws"])) {
    $id = (int)$_GET["delete_nieuws"];
    $stmt = $conn->prepare("DELETE FROM nieuws WHERE nieuws_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

if (isset($_GET["delete_gallerij"])) {
    $id = (int)$_GET["delete_gallerij"];

    $res = $conn->query("SELECT afbeelding FROM galerij WHERE foto_id = $id");
    if ($row = $res->fetch_assoc()) {
        $pad = __DIR__ . "/uploads/gallerij/" . $row["afbeelding"];
        if (file_exists($pad)) unlink($pad);
    }

    $stmt = $conn->prepare("DELETE FROM galerij WHERE foto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* ======================
   EDIT CONTEXT
   ====================== */
$editType = null;
$editData = null;

if (isset($_GET["edit_nieuws"])) {
    $editType = "nieuws";
    $id = (int)$_GET["edit_nieuws"];
    $editData = $conn->query("SELECT * FROM nieuws WHERE nieuws_id = $id")->fetch_assoc();
}

if (isset($_GET["edit_gallerij"])) {
    $editType = "gallerij";
    $id = (int)$_GET["edit_gallerij"];
    $editData = $conn->query("SELECT * FROM galerij WHERE foto_id = $id")->fetch_assoc();
}

/* ======================
   OPSLAAN
   ====================== */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nieuws_submit"])) {
    if (!empty($_POST["nieuws_id"])) {
        $stmt = $conn->prepare("UPDATE nieuws SET titel=?, bericht=? WHERE nieuws_id=?");
        $stmt->bind_param("ssi", $_POST["titel"], $_POST["bericht"], $_POST["nieuws_id"]);
    } else {
        $stmt = $conn->prepare("INSERT INTO nieuws (titel, bericht) VALUES (?, ?)");
        $stmt->bind_param("ss", $_POST["titel"], $_POST["bericht"]);
    }
    $stmt->execute();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["gallerij_submit"])) {
    if (!empty($_POST["foto_id"])) {
        $stmt = $conn->prepare("UPDATE galerij SET titel=?, beschrijving=? WHERE foto_id=?");
        $stmt->bind_param("ssi", $_POST["gallerij_titel"], $_POST["gallerij_beschrijving"], $_POST["foto_id"]);
        $stmt->execute();
    } else {
        $foto = $_FILES["gallerij_foto"];
        if ($foto["error"] === 0) {
            $naam = uniqid("gallerij_") . "." . pathinfo($foto["name"], PATHINFO_EXTENSION);
            $map = __DIR__ . "/uploads/gallerij/";
            if (!is_dir($map)) mkdir($map, 0777, true);
            move_uploaded_file($foto["tmp_name"], $map . $naam);

            $stmt = $conn->prepare(
                "INSERT INTO galerij (afbeelding, titel, beschrijving)_toggle VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $naam, $_POST["gallerij_titel"], $_POST["gallerij_beschrijving"]);
            $stmt->execute();
        }
    }
}

/* ======================
   DATA
   ====================== */
$nieuws = $conn->query("SELECT * FROM nieuws ORDER BY nieuws_id DESC");
$gallerij = $conn->query("SELECT * FROM galerij ORDER BY foto_id DESC");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Admin panel</title>

<style>
:root{
    --mint:#4fffd2;
    --purple:#7b5cff;
    --orange:#ff9f1c;
    --card:#17172a;
    --white:#fff;
}
body{
    background:radial-gradient(circle at top,#1c1c3a,#0e0e14);
    font-family:Segoe UI,Arial;
    color:var(--white);
}
.container{max-width:1000px;margin:40px auto;}
select,input,textarea{
    width:100%;
    padding:12px;
    background:#10101c;
    color:#fff;
    border:1px solid #2c2c55;
    border-radius:10px;
    margin-top:10px;
}
.box{
    background:linear-gradient(145deg,#1b1b33,#141427);
    border-radius:18px;
    padding:20px;
    margin-bottom:25px;
}
button,.nieuw-btn{
    background:linear-gradient(135deg,var(--mint),var(--purple));
    border:none;
    padding:10px 20px;
    border-radius:999px;
    font-weight:700;
    cursor:pointer;
    color:#000;
    text-decoration:none;
}
.item{
    display:grid;
    grid-template-columns:140px 1fr;
    gap:20px;
    background:var(--card);
    padding:18px;
    border-radius:20px;
    margin-bottom:18px;
}
.item img{max-width:120px;border-radius:16px;}
.actions{display:flex;gap:12px;}
.actions a{
    padding:8px 18px;
    border-radius:999px;
    font-weight:700;
    text-decoration:none;
}
.actions .danger{
    background:linear-gradient(135deg,var(--orange),#ff3d3d);
    color:#000;
}
</style>
</head>

<body>
<div class="container">

<select id="keuze"
onchange="
document.getElementById('nieuws').style.display='none';
document.getElementById('gallerij').style.display='none';
if(this.value) document.getElementById(this.value).style.display='block';
">
    <option value="">— Wat wil je beheren? —</option>
    <option value="nieuws">Nieuws</option>
    <option value="gallerij">Gallerij</option>
</select>

<!-- NIEUWS -->
<div id="nieuws" style="display:none">
<h2>Nieuws</h2>

<a href="?nieuws" class="nieuw-btn">+ Nieuw nieuwsbericht</a>

<form method="post" class="box">
    <input type="hidden" name="nieuws_submit" value="1">
    <input type="hidden" name="nieuws_id" value="<?= $editType === 'nieuws' ? $editData['nieuws_id'] : '' ?>">
    <input type="text" name="titel" placeholder="Titel"
           value="<?= $editType === 'nieuws' ? htmlspecialchars($editData['titel']) : '' ?>">
    <textarea name="bericht"><?= $editType === 'nieuws' ? htmlspecialchars($editData['bericht']) : '' ?></textarea>
    <button>Opslaan</button>
</form>

<?php while($n=$nieuws->fetch_assoc()): ?>
<div class="item">
    <div>
        <strong><?= htmlspecialchars($n['titel']) ?></strong>
        <div class="actions">
            <a href="?edit_nieuws=<?= $n['nieuws_id'] ?>">Aanpassen</a>
            <a class="danger" href="?delete_nieuws=<?= $n['nieuws_id'] ?>" onclick="return confirm('Verwijderen?')">Verwijderen</a>
        </div>
    </div>
</div>
<?php endwhile; ?>
</div>

<!-- GALLERIJ -->
<div id="gallerij" style="display:none">
<h2>Gallerij</h2>

<a href="?gallerij" class="nieuw-btn">+ Nieuwe foto</a>

<form method="post" enctype="multipart/form-data" class="box">
    <input type="hidden" name="gallerij_submit" value="1">
    <input type="hidden" name="foto_id" value="<?= $editType === 'gallerij' ? $editData['foto_id'] : '' ?>">
    <input type="text" name="gallerij_titel" placeholder="Titel"
           value="<?= $editType === 'gallerij' ? htmlspecialchars($editData['titel']) : '' ?>">
    <textarea name="gallerij_beschrijving"><?= $editType === 'gallerij' ? htmlspecialchars($editData['beschrijving']) : '' ?></textarea>

    <?php if ($editType !== "gallerij"): ?>
        <input type="file" name="gallerij_foto" required>
    <?php endif; ?>

    <button>Opslaan</button>
</form>

<?php while($g=$gallerij->fetch_assoc()): ?>
<div class="item">
    <img src="uploads/gallerij/<?= htmlspecialchars($g['afbeelding']) ?>">
    <div>
        <strong><?= htmlspecialchars($g['titel']) ?></strong>
        <div class="actions">
            <a href="?edit_gallerij=<?= $g['foto_id'] ?>">Aanpassen</a>
            <a class="danger" href="?delete_gallerij=<?= $g['foto_id'] ?>" onclick="return confirm('Verwijderen?')">Verwijderen</a>
        </div>
    </div>
</div>
<?php endwhile; ?>
</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);
    const select = document.getElementById("keuze");

    if (params.has("edit_nieuws") || params.has("nieuws")) {
        select.value = "nieuws";
        document.getElementById("nieuws").style.display = "block";
    }

    if (params.has("edit_gallerij") || params.has("gallerij")) {
        select.value = "gallerij";
        document.getElementById("gallerij").style.display = "block";
    }
});
</script>

</body>
</html>
