<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Validation\Validator;

$data = ['price' => -5];
$rules = ['price' => 'required|numeric|min:0'];

// Create validator instance
$factory = new \Illuminate\Validation\Factory(
    app('translator'),
    app('validator')
);

$validator = $factory->make($data, $rules);

if ($validator->fails()) {
    echo "✓ VALIDASI BACKEND BEKERJA!\n";
    echo "Error: " . $validator->errors()->first('price') . "\n\n";
} else {
    echo "✗ Validasi TIDAK bekerja\n";
}
