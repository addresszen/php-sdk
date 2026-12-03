<?php

declare(strict_types=1);

use AddressZen\AddressZen;

require __DIR__.'/../vendor/autoload.php';

$client = AddressZen::client('ak_test', getenv('ADDRESSZEN_MANAGEMENT_KEY') ?: null);

$response = $client->deleteLicensee('ak_test', 'YOUR_LICENSEE_KEY');

echo 'Deleted: ', $response->result->deleted, PHP_EOL;
