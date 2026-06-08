<?php

return [
    'default' => [
        'host'           => env('MQTT_HOST', 'broker.emqx.io'),
        'port'           => (int) env('MQTT_PORT', 1883),
        'client_id'      => env('MQTT_CLIENT_ID', 'water_management_backend_001'),
        'clean_session'  => (bool) env('MQTT_CLEAN_SESSION', true),
        'timeout'        => (int) env('MQTT_TIMEOUT', 30),
        'keep_alive'     => (int) env('MQTT_KEEP_ALIVE', 60),  // Add this
        'auto_reconnect' => (bool) env('MQTT_AUTO_RECONNECT', true),  // Add this
        'connect_timeout'=> (int) env('MQTT_CONNECT_TIMEOUT', 10),
        'qos'            => (int) env('MQTT_QOS', 1),
        
        'auth_enabled'   => (bool) env('MQTT_AUTH_ENABLED', false),
        'username'       => env('MQTT_USERNAME'),
        'password'       => env('MQTT_PASSWORD'),
        
        'topic'          => env('MQTT_TOPIC', 'urprod/#'),
    ],
];