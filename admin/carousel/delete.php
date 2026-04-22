<?php
require "../auth.php";
require "../../config/database.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM carousel WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");