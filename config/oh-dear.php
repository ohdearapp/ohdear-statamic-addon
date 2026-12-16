<?php

return [

    /*
     * Your Oh Dear API token. You create one on https://ohdear.app/user/api-tokens.
     */
    'api_key' => env('OH_DEAR_API_KEY'),

    /*
     * The ID of the Oh Dear monitor to show in the control panel.
     * Version 2 of this addon read OH_DEAR_SITE_ID. We still read it when
     * OH_DEAR_MONITOR_ID is not set, so an upgrade does not break your setup.
     */
    'monitor_id' => env('OH_DEAR_MONITOR_ID', env('OH_DEAR_SITE_ID')),

    /*
     * When this is true, `php artisan down` starts a maintenance period in
     * Oh Dear, and `php artisan up` stops it. Oh Dear then does not alert
     * you about the downtime while you deploy.
     */
    'auto_maintenance' => env('OH_DEAR_AUTO_MAINTENANCE', false),

];
