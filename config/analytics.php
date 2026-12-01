<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Analytics 4
    |--------------------------------------------------------------------------
    |
    | Set GA4_MEASUREMENT_ID in .env (example: G-XXXXXXXXXX).
    | The fallback below applies only when the variable is absent from the
    | environment; an explicitly empty value disables tracking scripts.
    |
    */

    'ga4_measurement_id' => env('GA4_MEASUREMENT_ID', 'G-E9DYQX8D3L'),

    /*
    |--------------------------------------------------------------------------
    | Google Ads (optional)
    |--------------------------------------------------------------------------
    */

    'google_ads_id' => env('GOOGLE_ADS_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Enabled environments
    |--------------------------------------------------------------------------
    */

    'enabled' => (bool) env('ANALYTICS_ENABLED', true),

];
