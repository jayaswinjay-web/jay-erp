<?php
return [
    'global_cache' => false,
    'cache_store' => env('CACHE_STORE', 'file'),
    'cache_prefix' => 'settings',
    'queue_connection' => env('QUEUE_CONNECTION', 'sync'),
    'implicit_creation_of_settings' => false,
    'auto_discover_settings' => [],
    'settings_mapping_class' => null,
];
