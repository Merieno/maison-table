<?php
/**
 * Central business config — the single source of truth.
 * Swap in the real restaurant's details here and every page updates.
 */

$BIZ = [
    'name'      => 'Maison Table',
    'tagline'   => 'Seasonal plates, slow evenings.',
    'about'     => 'A neighbourhood kitchen built around the market — short menus, honest cooking, and a room that lingers long after the plates are cleared.',
    'cuisine'   => 'Modern European',
    'year'      => '2014',

    // Contact
    'phone'     => '+1 (512) 555-0148',
    'email'     => 'hello@maisontable.com',
    'address'   => '218 Larch Street',
    'city'      => 'Austin, TX 78701',
    'maps_url'  => 'https://maps.google.com/?q=218+Larch+Street+Austin+TX',

    // Hours (label => time, or 'Closed')
    'hours' => [
        'Monday'    => 'Closed',
        'Tuesday'   => '5:00 PM – 10:00 PM',
        'Wednesday' => '5:00 PM – 10:00 PM',
        'Thursday'  => '5:00 PM – 10:00 PM',
        'Friday'    => '5:00 PM – 11:00 PM',
        'Saturday'  => '11:00 AM – 11:00 PM',
        'Sunday'    => '11:00 AM – 9:00 PM',
    ],

    // Socials (leave blank to hide)
    'instagram' => 'https://instagram.com/',
    'facebook'  => 'https://facebook.com/',
    'twitter'   => '',

    // Reservation rules
    'max_party' => 10,
];

/** Convenience helper for escaping output. */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
