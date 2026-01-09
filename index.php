<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Weather App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card weather-card shadow-lg p-4 text-center">
                <h3>🌤 Weather Application</h3>

                <form method="POST" class="mb-3">
                    <input type="text" name="city" class="form-control mb-2" placeholder="Enter City" required>
                    <button class="btn btn-primary w-100">Fetch Weather</button>
                </form>

<?php
if (isset($_POST['city'])) {

    $city = $_POST['city'];
    $apiKey = "400f4a369c8a40fd86cb7747aafcf4b1";

    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";
    $data = json_decode(file_get_contents($url), true);

    if ($data && $data['cod'] == 200) {

        $temp = $data['main']['temp'];
        $humidity = $data['main']['humidity'];
        $condition = $data['weather'][0]['main'];

        // Save to database
        $conn->query("INSERT INTO weather_records(city,temperature,humidity,weather_condition)
                      VALUES('$city','$temp','$humidity','$condition')");

        // ICON LOGIC
        switch ($condition) {
            case 'Clouds':
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiwFTkt5z_dxU6w1UnS1PxiZV3HDiPGsAW5Lrsp09MnlCmkQre9GzO8MnGytaaY1eZoqBN6SMJ4U578_uDtiuXswovr1T3o-Kt5KK0mlN_zC0RDodJFaKHQ3Uk-HIZ3vuMvAKNJi8DDFwWA7F6BOxz78Oh-UePwJTuc3PG0ZIZypPE1xlMPl5z46joaEw/s320/Clouds.png";
                break;

            case 'Clear':
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj7pmzNCftryAfpa1YBSzVeYtjgxDQnw09Ug0HVV47J8GEtHPYTH9hJgZ2M1k0YgE0pcZ1qekr4C14zyPCiVuQAfXLClK8Ww3hYB6v77yElP7Lo5BnUKo4n-w6yB17FAbw51WST6YKS0GMwyA4fYNxOZxEyNL6HhUfFRgVhOW0GyRdBRriMHFQ-qfh4cA/s320/sun.png";
                break;

            case 'Rain':
            case 'Drizzle':
            case 'Thunderstorm':
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgDW_NdwvxV796rkFf43qmUDiTQePn5dg7PDfn1SijfpjtB0AWJMBcifU6LWyW7iOtjZhfqIJnKEGQ1PwbbXS7NoKMSAmvy7i2ljWXMYLue3EBIBBR2qTFbs6QCe5eoFr2CU9WzCVJ8u0J3z3eAo3Ajv1LXamZASFtbj9sA_gD-Kp3hfgAk17Xh17RoLQ/s320/rainy.png";
                break;

            case 'Mist':
            case 'Fog':
            case 'Smoke':
            case 'Haze':
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgVpL23l0t1U_ibWi01TFcHMF6J_t-9Ada5PavGlwG4M_mKIcx0pV1md9SN9ip1d84NaVowml5Do16XO3nsuttnM2-Ov05d-wCjEYjdzaOYfKvijw8k6Hfj9pOiPyEZTp2W20EPbTeONTgJE2Rdxs4KZUfg6f2PmbMF1094NcqJ7DwSFUQwYiRmVCNvuA/s320/mist.png";
                break;

            case 'Snow':
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj-P3iT_uQK95qFY4h7QGdEtbRc1aVQo9BZy0ZWyPBvCNrP-4wnRStw0xYj9e4xa4ZlYISeNZqVJ33UP4YukR4jBennDD_obIN4QxYNZHdzG_z6_MNL2U08wMXwdFhtfvitW5LGiHgrwMJFC8QJFqbSO3woGSBqOdagGxaEQ20_S31Gc-GYL4vYzPzaPw/s320/snow.png";
                break;

            default:
                $icon = "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj7pmzNCftryAfpa1YBSzVeYtjgxDQnw09Ug0HVV47J8GEtHPYTH9hJgZ2M1k0YgE0pcZ1qekr4C14zyPCiVuQAfXLClK8Ww3hYB6v77yElP7Lo5BnUKo4n-w6yB17FAbw51WST6YKS0GMwyA4fYNxOZxEyNL6HhUfFRgVhOW0GyRdBRriMHFQ-qfh4cA/s320/sun.png";
        }
?>

<hr>
<img src="<?= $icon ?>" class="weather-icon">
<div class="city"><?= $city ?></div>
<div class="temp"><?= $temp ?>°C</div>
<p>Humidity: <?= $humidity ?>%</p>

<?php
    } else {
        echo "<p class='text-danger'>City not found!</p>";
    }
}
?>

<div class="nav-links mt-3">
    <a href="view.php">Records</a> |
    <a href="analysis.php">Analysis</a>
</div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
