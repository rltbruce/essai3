<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

if(!isset($_GET["token"]) || $_GET["token"] === "") {
    echo "Token manquant";
    die();
}

if($_GET["token"] !== $_ENV['FILE_ACCESS_TOKEN']) {
    echo "Token invalide";
    die();
}

if (!isset($_GET["path"]) || $_GET["path"] === "") {
    echo "Aucun fichier à afficher";
    die();
}

if (!file_exists($_GET["path"])) {
    echo "Fichier non trouvé";
}

$filePath = $_GET["path"];
$fileInfo = pathinfo($filePath);
$fileExtension = strtolower($fileInfo['extension']);

if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
    header("Content-Disposition: inline");
    header("Cache-Control: no-cache");
    $contentType = $fileExtension === 'pdf' ? 'application/pdf' : 'image/' . $fileExtension;
    header('Content-Type: ' . $contentType);
    
    readfile($filePath);
} else {
    echo "Type de fichier non supporté";
}