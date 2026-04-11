<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\UserModel\User;
use Illuminate\Support\Facades\Auth;

echo "=== Testing Auth::guard('api')->login(\$user) ===\n";

$user = User::where('contactNo', '8948540760')->first();

if (!$user) {
    echo "User not found with contactNo 8948540760\n";
    exit;
}

echo "Found User: " . $user->name . " (ID: " . $user->id . ")\n";

try {
    $token = Auth::guard('api')->login($user);
    if ($token) {
        echo "Successfully generated token: " . substr($token, 0, 20) . "...\n";
    } else {
        echo "Failed to generate token (returned null/false)\n";
    }
} catch (\Exception $e) {
    echo "Error during login(): " . $e->getMessage() . "\n";
}
