<?php

/*
 * Host => tenant database map. Kept host-independent so it is safe to cache;
 * the tenant is picked at runtime in AppServiceProvider::register().
 * Read it as config('tenants')[$host], never config("tenants.$host"):
 * the dots in a domain name break dot notation.
 */

return [
    'fashion.nextpos.bd'    => ['database' => env('DB_FASHION', 'nextposb_fashion')],
    'restaurant.nextpos.bd' => ['database' => env('DB_RESTAURANT', 'nextposb_restaurant')],
    'grocery.nextpos.bd'    => ['database' => env('DB_GROCERY', 'nextposb_grocery')],
    'ultimate.nextpos.bd'   => ['database' => env('DB_ULTIMATE', 'nextposb_ultimate')],
];
