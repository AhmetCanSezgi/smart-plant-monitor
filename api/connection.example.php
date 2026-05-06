<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=*********;charset=utf8", "root", "password");
} catch (Exception $e) {
    echo $e->getMessage();
}
