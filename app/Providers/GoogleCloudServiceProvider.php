<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class GoogleCloudServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../../config/google-cloud.php', 'google-cloud'
        );
    }

    public function boot()
    {
        // Set Google Application Credentials
        $credentialsPath = config('google-cloud.GOOGLE_APPLICATION_CREDENTIALS');
        if ($credentialsPath) {
            putenv("GOOGLE_APPLICATION_CREDENTIALS=$credentialsPath");
        }
    }
}