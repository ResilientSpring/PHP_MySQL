<?php
// attempt a connection
try {
    $pdo = new PDO('mysql:dbname=music;host=localhost', 'user', 'pass');
} catch (PDOException $e){
    die("ERROR: Could not connect: ".$e->getMessage());
}
