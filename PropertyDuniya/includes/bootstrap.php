<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$configFile=__DIR__.'/../config.php';
if (!file_exists($configFile)) { header('Location: setup.php'); exit; }
require $configFile;
require_once __DIR__.'/functions.php';
try { $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
catch(PDOException $ex) { http_response_code(500); exit('Database connection failed. Check config.php and MySQL settings.'); }
