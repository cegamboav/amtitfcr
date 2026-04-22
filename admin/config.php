<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=TodoSportWeb;charset=utf8mb4", "db_user", "");

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
