<?php

/*
 * Profiles live at the root (/{username}), so these paths can never be a username.
 */
return [
    'reserved' => [
        'about', 'admin', 'albums', 'api', 'app', 'availability', 'badges', 'build', 'calendar-feed', 'dashboard',
        'discover', 'email', 'events', 'filament', 'locale', 'flux', 'follow-requests', 'follows', 'forgot-password', 'games', 'groups', 'help',
        'herd-studio', 'home', 'home-area', 'icons', 'ideas', 'invite', 'invites', 'livewire', 'login', 'logout', 'map', 'meetup-photos', 'notifications', 'onboarding',
        'passkeys', 'people', 'plans', 'privacy', 'register', 'reset-password', 'saudade', 'search', 'settings',
        'storage', 'support', 'terms', 'two-factor-challenge', 'user', 'venue', 'venues',
    ],
];
