<?php

return [

'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
	// bagian yang didaftarkan ke dalam guard
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
        'seller' => [
            'driver' => 'session',
            'provider' => 'sellers',
        ],
        'buyer' => [
            'driver' => 'session',
            'provider' => 'buyers',
        ],
    ],

'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],
//bagian yang didaftarkan
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
        'sellers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Seller::class,
        ],
        'buyers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Buyer::class,
        ],
    ],

];
