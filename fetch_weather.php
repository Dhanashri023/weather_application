<?php
$city = $_GET['city'];
$apiKey = "YOUR_API_KEY";
$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";
echo file_get_contents($url);
?>
