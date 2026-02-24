<?php

declare(strict_types=1);

use App\Clients\AmoCrmV4Client;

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

define('SubDomain', 'ilnarabkadyrov');
define('Client_ID', '3a630fb2-d9c8-4184-a70c-e5e253584677');
define('Client_Secret', 'FQ6gELSXQEpLjNc6pD5lxbqt78SMo3dGRjZO1GVVELRDKe9P66kh3w4ovJcvLxf3');
define('CodeAPI', 'def502001475361597a2e07b44c7440a2a0890e219876f88d259b0851c16bcb8761120c48510468326ce202b63968aa615bdf67c9c287d1d00412c11bf1e0b2d04b450319e2024fd81e59043497c6850041adc6710479c64d8540397d4256f0a01610ad005e7e72309d10159cac0f70312617911481885d2850dd949ac1b14d40df1be3e47310fd6e4528f9d4f1719d31ac77c0f737c48bf242b84538b6e1de3a1953b4afd5e8462ca026aead340cccaa6cd92f8e9997117491f90cc3b660d1632b4c0543f3f806094cd55b0e75788fa79c2d6b2c7b1c669b2b3ba8d98f39b0b9dccf9728838d0af4b57ef251e02758bdcec61b5568f32926e40bb2db71281a37a22dc69ff0440cabe7682f83d2c4c15214c1a77da0d1604cd1f6c9c13fd3004a5152cdcfd55d40c2f987cecbba939c70777edfadc02dfd6930e06b21c0e93b1fd87177b5b75e5f7c34a4974d04e3415b9177d214ce96f8996fbd15ed7fc8ed5b2e339bb1c62a38b0021b8dcb5935065d593defdb5e761ed26028d0221951129c166459913b39e4e18cfa967d1e83bb18c2029b841e1827401bf70590bf331897f0697ca2815f45c5d5fd703552e4aa7b55b84fdc3865d864d757647387d7eeee70e94baea03bdbf5c47bbdf331500a7ed7994f9da8cb8df686cd416610adab27c360b0b2a9eae1964a195ab14d70f5590ce42');
define('Redirect_URI', 'https://ilnarabkadyrov.amocrm.ru/');

//use App\Controllers\MoveLeads;

//$controller = new MoveLeads();
//$controller->handle();

$amo = new AmoCrmV4Client(SubDomain, Client_ID, Client_Secret, CodeAPI, Redirect_URI);
$res = $amo->GETRequestApi('leads');
