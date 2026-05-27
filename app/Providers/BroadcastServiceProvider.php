<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Auth via EITHER client OR employee guard
        Broadcast::routes([
            'middleware' => ['web', 'auth:client,employee'],
        ]);

        require base_path('routes/channels.php');
    }
}
