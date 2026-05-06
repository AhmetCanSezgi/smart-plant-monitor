<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bitkiler;charset=utf8", "root", "djFO[yS3V9OEu-]H");
} catch (Exception $e) {
    echo $e->getMessage();
}