<?php
// config/app.php -- application settings
// APP_DEBUG = false hides error details from visitors (use this for the demo and in production).
// Set it to true only on your own computer while fixing a bug; details are always written to the PHP error log.
define('APP_DEBUG', false);
define('APP_NAME', 'Glow Nail Studio');

// Booking rules
define('SALON_OPEN_HOUR', 8);     // salon opens at 08:00
define('SALON_CLOSE_HOUR', 18);   // appointments must finish by 18:00
define('MAX_BOOKING_DAYS', 180);  // how far ahead clients may book
define('SLOT_MINUTES', 15);       // start times must be on a 15-minute step
