<?php

use App\Models\Wishlist;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$wishlists = Wishlist::whereNull('account_id')->get();

foreach ($wishlists as $wishlist) {
    DB::transaction(function () use ($wishlist) {
        $account = Account::create([
            'user_id' => $wishlist->user_id,
            'name' => 'Tabungan: ' . $wishlist->item_name,
            'type' => 'savings',
            'icon' => '🐷',
            'balance' => 0,
            'is_locked' => true,
        ]);

        $wishlist->update(['account_id' => $account->id]);
        echo "Created account for wishlist: " . $wishlist->item_name . "\n";
    });
}
