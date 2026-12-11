<?php

/*
 * Business settings for the vehicle rental system.
 */
return [

    // ISO 4217 code stored on every payment. All money columns are DECIMAL(12,2).
    'currency' => env('APP_CURRENCY', 'MWK'),

    // Business rule 3: unpaid pending_payment bookings are cancelled after this many minutes.
    'pending_payment_timeout_minutes' => 30,

    // Customers must be at least this old to register a rental profile.
    'minimum_customer_age' => 21,

    // Malawi driving licence classes offered on forms (code => description).
    'licence_classes' => [
        'A' => 'A – Motorcycles',
        'B' => 'B – Light motor vehicles',
        'C' => 'C – Heavy goods vehicles',
        'D' => 'D – Buses',
    ],

    // Upload limits, in kilobytes.
    'uploads' => [
        'max_image_kb' => 5120,
        'max_document_kb' => 5120,
    ],

];
