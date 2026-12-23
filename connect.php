<?php
require_once 'config.php';

try {
  $pdo = new PDO($dsn, $username, $password);
  // set the PDO error mode to exception
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
} catch(PDOException $e) {
  error_log($e->getMessage()) ;
  exit ("Connection failed");
}
?>