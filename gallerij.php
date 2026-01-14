<?php
$conn = new mysqli("localhost", "root", "", "popkoorsing4you");
if ($conn->connect_error) {
    die("Database verbinding mislukt");
}

$result = $conn->query(
    "SELECT * FROM galerij ORDER BY toegevoegd_op DESC"
);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Gallerij</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    margin:0;
    font-family:Arial, sans-serif;
    background:#fff;
    color:#000;
}

.container {
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

h1 {
    margin-bottom:30px;
}

/* GRID */
.gallerij {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));
    gap:20px;
}

.item {
    cursor:pointer;
}

.item img {
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:12px;
    transition:transform .2s;
}

.item:hover img {
    transform:scale(1.03);
}

.titel {
    margin-top:8px;
    font-weight:600;
}

/* MODAL */
.modal {
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.85);
    align-items:center;
    justify-content:center;
    z-index:1000;
}

.modal-content {
    background:#fff;
    max-width:900px;
    width:90%;
    border-radius:12px;
    overflow:hidden;
}

.modal-content img {
    width:100%;
    max-height:70vh;
    object-fit:contain;
    background:#000;
}

.modal-body {
    padding:20px;
}

.close {
    position:absolute;
    top:20px;
    right:25px;
    font-size:32px;
    color:#fff;
    cursor:pointer;
}
</style>

<script>
function openModal(src, titel, beschrijving) {
    document.getElementById("modal").style.display = "flex";
    document.getElementById("modalImg").src = src;
    document.getElementById("modalTitel").innerText = titel;
    document.getElementById("modalBeschrijving").innerText = beschrijving;
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}
</script>
</head>

<body>

<div class="container">
    <h1>Gallerij</h1>

    <div class="gallerij">
        <?php while ($foto = $result->fetch_assoc()): ?>
            <div class="item"
                 onclick="openModal(
                     'uploads/gallerij/<?= htmlspecialchars($foto['afbeelding']) ?>',
                     '<?= htmlspecialchars($foto['titel'] ?? '') ?>',
                     '<?= htmlspecialchars($foto['beschrijving'] ?? '') ?>'
                 )">

                <img src="uploads/gallerij/<?= htmlspecialchars($foto['afbeelding']) ?>" alt="">

                <?php if (!empty($foto['titel'])): ?>
                    <div class="titel"><?= htmlspecialchars($foto['titel']) ?></div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- MODAL -->
<div class="modal" id="modal" onclick="closeModal()">
    <span class="close">&times;</span>

    <div class="modal-content" onclick="event.stopPropagation()">
        <img id="modalImg">
        <div class="modal-body">
            <h3 id="modalTitel"></h3>
            <p id="modalBeschrijving"></p>
        </div>
    </div>
</div>

</body>
</html>
