<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cart Configuration
    |--------------------------------------------------------------------------
    |
    | Delivery charge is applied when cart has at least one item.
    |
    */

    'delivery_charge' => (float) env('DELIVERY_CHARGE', 20.00),
];

