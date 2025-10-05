<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Letter;
use App\Models\Disposition;
use App\Policies\LetterPolicy;
use App\Policies\DispositionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Letter::class => LetterPolicy::class,
        Disposition::class => DispositionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Allow Admins or Staff with position 'IT' or 'Media Kreatif' to manage company settings
        Gate::define('manage-company', function ($user) {
            return $user->role === 'admin' || 
                   ($user->role === 'staff' && (
                       strcasecmp($user->position, 'IT') === 0 || 
                       strcasecmp($user->position, 'Media Kreatif') === 0 ||
                       strcasecmp($user->division, 'IT/Media Kreatif') === 0
                   ));
        });
    }
}

