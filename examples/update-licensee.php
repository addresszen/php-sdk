<?php

declare(strict_types=1);

use AddressZen\AddressZen;

require __DIR__.'/../vendor/autoload.php';

$client = AddressZen::client('ak_test', getenv('ADDRESSZEN_MANAGEMENT_KEY') ?: null);

$response = $client->updateLicensee('ak_test', 'YOUR_LICENSEE_KEY', [
    'name' => 'Acme Inc',
]);

echo $response->result->name, PHP_EOL;
