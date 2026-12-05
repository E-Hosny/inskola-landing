<?php

/**
 * Public offer facts for Inskola.
 * Change INSKOLA_SESSION_PRICE in .env (then rebuild the config cache) to update
 * the advertised per-session price everywhere: pages, meta, JSON-LD, WhatsApp
 * text, forms, and the sticky bar.
 */
return [

    'session_price' => (int) env('INSKOLA_SESSION_PRICE', 35),

];
