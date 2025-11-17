<?php
function getPDO() {
  $host = 'Localhost'; // IP ACTUAL de la Laptop B
  $port = '3307';           // o el puerto que use MySQL en B
  $db   = 'crochetmonts';
  $user = 'root';
  $pass = ''; // o la que tengas

  $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

  $opts = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ];

  return new PDO($dsn, $user, $pass, $opts);
}
