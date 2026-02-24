<?php

declare(strict_types=1);

use App\Clients\AmoCrmV4Client;
use App\Config\Config;

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: *");
    exit(0);
}

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-type");
header("Access-Control-Allow-Headers: *");

require_once __DIR__ . '/vendor/autoload.php';

//use App\Controllers\MoveLeads;
use App\Controllers\Questions;

//$controller = new MoveLeads();
//$controller->handle();

echo '<pre>';

try{
    $q = new Questions;
    $q->Quest2();

}catch(Exception $e){
    var_dump($e);
}

