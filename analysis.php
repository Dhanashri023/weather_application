<?php 
include 'db.php';

$max = $conn->query("SELECT MAX(temperature) AS max FROM weather_records")->fetch_assoc();
$min = $conn->query("SELECT MIN(temperature) AS min FROM weather_records")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Weather Analysis</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card weather-card shadow-lg p-4">

                <h3 class="text-center mb-4">📊 Weather Analysis</h3>

                <!-- Stats -->
                <div class="row text-center mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm p-3">
                            <h5>🌡 Max Temperature</h5>
                            <p class="fs-3 fw-bold text-danger">
                                <?= $max['max'] ?> °C
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm p-3">
                            <h5>❄ Min Temperature</h5>
                            <p class="fs-3 fw-bold text-primary">
                                <?= $min['min'] ?> °C
                            </p>
                        </div>
                    </div>
                </div>

                <!-- History Table -->
                <h5 class="mb-3">📅 Temperature History</h5>

                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Temperature (°C)</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                        $res = $conn->query("SELECT created_at, temperature FROM weather_records ORDER BY created_at DESC");
                        while($r = $res->fetch_assoc()){
                        ?>
                            <tr>
                                <td><?= $r['created_at'] ?></td>
                                <td><?= $r['temperature'] ?>°</td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                </div>

                <!-- Navigation -->
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-primary me-2">⬅ Back</a>
                    <a href="view.php" class="btn btn-success">📋 Records</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
