<?php

return [
    'tables' => [
        'users' => ['id', 'username', 'password', 'access_scope', 'is_active'],
        'percobaan_login' => ['id', 'attempt_key', 'failed_attempt_count', 'last_attempted_at'],
        'konfigurasi' => ['id', 'key', 'value'],
        'jadwal_pelayanan_ibadah' => ['id', 'month', 'week_index', 'service_date', 'training_date'],
    ],
];
