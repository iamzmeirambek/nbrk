<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use App\NbrkRatesParser;

$parser = new NbrkRatesParser();

try {
    header('Content-Type: application/json; charset=utf-8');
    echo $parser->printRatesAsJson();
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}
