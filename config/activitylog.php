<?php
return [
    'enabled' => env('ACTIVITY_LOGGER_ENABLED', true),
    'enable_subscriptions' => true,
    'activity_added_notifications' => false,
    'default_log_name' => 'default',
    'caused_by_enabled' => true,
    'log_impersonation' => true,
    'default_auth_guard' => null,
    'theme' => 'default',
    'models' => [
        'activity' => Spatie\Activitylog\Models\Activity::class,
    ],
    'logger' => Spatie\Activitylog\ActivityLogger::class,
    'subject_returns_soft_deleted_models' => false,
    'activity_log_allowed_methods' => [
        'causedBy',
        'performedOn',
        'event',
        'withProperties',
        'tap',
        'useLog',
    ],
    'delete_association_on_cascade' => true,
];
