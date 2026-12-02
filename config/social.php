<?php
declare(strict_types=1);

use function Cake\Core\env;

/**
 * OAuth2 social login providers.
 * Credentials come from config/.env.
 */
return [
    'SocialAuth' => [
        'providers' => [
            'google' => [
                'className' => \League\OAuth2\Client\Provider\Google::class,
                'clientId' => env('GOOGLE_CLIENT_ID', ''),
                'clientSecret' => env('GOOGLE_CLIENT_SECRET', ''),
                'scopes' => ['openid', 'email', 'profile'],
            ],
            'github' => [
                'className' => \League\OAuth2\Client\Provider\Github::class,
                'clientId' => env('GITHUB_CLIENT_ID', ''),
                'clientSecret' => env('GITHUB_CLIENT_SECRET', ''),
                'scopes' => ['read:user', 'user:email'],
            ],
            'discord' => [
                'className' => \Wohali\OAuth2\Client\Provider\Discord::class,
                'clientId' => env('DISCORD_CLIENT_ID', ''),
                'clientSecret' => env('DISCORD_CLIENT_SECRET', ''),
                'scopes' => ['identify', 'email'],
            ],
        ],
    ],
];
