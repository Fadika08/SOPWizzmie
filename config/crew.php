<?php

return [
    // Keep the old web crew pages available during a staged rollout if needed.
    'web_enabled' => env('CREW_WEB_ENABLED', false),
];
