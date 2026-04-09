<?php
require_once "config.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $jmeno = $_POST["jmeno"];
    $email = $_POST["email"];
    $nazev = $_POST["nazev"];
    $hodnoceni = $_POST["hodnoceni"];
    $popis = $_POST["popis"];
    $stmt = $pdo->prepare("INSERT INTO recenze (jmeno,email,nazev,hodnoceni,popis) VALUES (?,?,?,?,?)");
    $stmt->execute([$jmeno,$email,$nazev,$hodnoceni,$popis]);
}
header("Location: index.php");
exit;
 