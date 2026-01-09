CREATE DATABASE weather_app;
USE weather_app;

CREATE TABLE weather_records(
 id INT AUTO_INCREMENT PRIMARY KEY,
 city VARCHAR(100),
 temperature FLOAT,
 humidity INT,
 weather_condition VARCHAR(100),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
