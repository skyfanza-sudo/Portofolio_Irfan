<?php
// Quick render test for produk_list.php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

session_start();
// minimal session to simulate visitor
$_SESSION = [];

// create a simple DB connection if not existing
if(!isset($conn)){
    try{
        $conn = new PDO('mysql:host=127.0.0.1;dbname=db_portfolio_irfan;charset=utf8mb4','root','',[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false,
        ]);
    }catch(Exception $e){
        echo "DB CONN ERR: ".htmlspecialchars($e->getMessage());
        exit;
    }
}

ob_start();
include __DIR__ . '/produk_list.php';
$h = ob_get_clean();

// show a small snippet of output
echo substr($h, 0, 1000);

echo "\n\n---END---\n";
