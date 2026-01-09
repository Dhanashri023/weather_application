<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Saved Weather Records</title>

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
                <h3 class="text-center mb-4">📋 Saved Weather Records</h3>

                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>City</th>
                                <th>Temperature (°C)</th>
                                <th>Humidity (%)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                        $res = $conn->query("SELECT * FROM weather_records ORDER BY created_at DESC");
                        while($row = $res->fetch_assoc()){
                        ?>
                            <tr>
                                <td class="fw-semibold"><?= $row['city'] ?></td>
                                <td><?= $row['temperature'] ?>°</td>
                                <td><?= $row['humidity'] ?>%</td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this record?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-primary me-2">⬅ Back</a>
                    <a href="analysis.php" class="btn btn-success">📊 View Analysis</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
