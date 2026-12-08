<?php

return [
    // Set TRUSTED_PROXIES=* behind a hosting proxy so links and redirects keep HTTPS.
    'proxies' => env('TRUSTED_PROXIES'),
];
