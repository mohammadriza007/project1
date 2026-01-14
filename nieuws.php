<?php
$conn = new mysqli("localhost", "root", "", "popkoorsing4you");
if ($conn->connect_error) {
    die("Database verbinding mislukt");
}

$result = $conn->query(
    "SELECT titel, bericht, aangemaakt_op 
     FROM nieuws 
     ORDER BY aangemaakt_op DESC"
);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuws – Sing4You</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --mint: #6fd3c0;
            --mint-soft: #eefaf7;
            --purple: #6f42c1;
        }

        body {
            background: #ffffff;
        }

        /* Nieuws rij */
        .news-row {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            border-bottom: 1px solid #e6e6e6;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .news-row:hover {
            background-color: var(--mint-soft);
        }

        /* Kalender vierkant */
        .calendar-box {
            width: 70px;
            height: 70px;
            background-color: var(--mint);
            color: #ffffff;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .calendar-box .day {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1;
        }

        .calendar-box .month {
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        /* Content */
        .news-content {
            flex: 1;
        }

        .news-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .news-intro {
            color: #555;
        }

        .purple-dot {
            width: 6px;
            height: 6px;
            background-color: var(--purple);
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        /* Modal styling */
        .modal-header {
            background-color: var(--mint);
            color: #fff;
        }

        .modal-date {
            font-size: 0.85rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h1 class="mb-4">Nieuws en info</h1>

    <?php $i = 0; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php $i++; ?>

        <!-- Nieuws item -->
        <div 
            class="news-row"
            data-bs-toggle="modal"
            data-bs-target="#modal<?= $i ?>"
        >
            <!-- Kalender -->
            <div class="calendar-box">
                <div class="day"><?= date("d", strtotime($row['aangemaakt_op'])) ?></div>
                <div class="month"><?= date("M", strtotime($row['aangemaakt_op'])) ?></div>
            </div>

            <!-- Titel + intro -->
            <div class="news-content">
                <div class="news-title">
                    <span class="purple-dot"></span>
                    <?= htmlspecialchars($row['titel']) ?>
                </div>
                <div class="news-intro">
                    <?= htmlspecialchars(substr($row['bericht'], 0, 120)) ?>…
                </div>
            </div>
        </div>

        <!-- POPUP / MODAL -->
        <div class="modal fade" id="modal<?= $i ?>" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title mb-0">
                                <?= htmlspecialchars($row['titel']) ?>
                            </h5>
                            <div class="modal-date">
                                <?= date("j F Y", strtotime($row['aangemaakt_op'])) ?>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <?= nl2br(htmlspecialchars($row['bericht'])) ?>
                    </div>

                </div>
            </div>
        </div>

    <?php endwhile; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
