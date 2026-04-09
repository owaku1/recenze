<?php
    $pdo = new PDO("mysql:host=localhost;dbname=recenze_web;charset=utf8mb4","root","root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>