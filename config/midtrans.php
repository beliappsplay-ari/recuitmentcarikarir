<?php

return [
    'mercant_id' => config('diangraha.midtrans_merchat_id'),
    'client_key' => config('diangraha.midtrans_client_key'),
    'server_key' => config('diangraha.midtrans_server_key'),

    'is_production' =>  config('diangraha.midtrans_live_mode', false),
    'is_sanitized' => true,
    'is_3ds' => true,
];
