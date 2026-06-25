<?php
/**
 * config.php
 * Central configuration for the Paws of Hope Uganda image dashboard.
 *
 * IMPORTANT FOR THE SITE OWNER:
 * 1. Change DASHBOARD_USERNAME and DASHBOARD_PASSWORD_HASH before going live.
 *    Generate a new hash by running this once in a terminal with PHP installed:
 *        php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
 *    Then paste the output below as DASHBOARD_PASSWORD_HASH.
 * 2. Upload this whole "dashboard" folder to your web host, in a location
 *    that is NOT publicly linked from the site navigation (the login screen
 *    is the only protection, so also consider restricting by IP or moving
 *    it to a non-guessable folder name).
 * 3. The "uploads" folder must be writable by the web server (chmod 755 or 775).
 */

// ---- Login credentials ----
define('DASHBOARD_USERNAME', 'admin');
// Default password is "PawsOfHope2026" — CHANGE THIS before going live.
define('DASHBOARD_PASSWORD_HASH', '$2y$10$3I3BRPQCFVMPLgzPL2oQJuAmG5wIOCkkhEPyMhOASjJY/OLNpuD6a');

// ---- Paths ----
define('DASHBOARD_DIR', __DIR__);
define('UPLOADS_DIR', __DIR__ . '/uploads');
define('UPLOADS_URL', 'uploads'); // relative URL the public site can use to reach images
define('MANIFEST_FILE', __DIR__ . '/images.json');

// ---- Upload rules ----
define('MAX_FILE_SIZE_BYTES', 5 * 1024 * 1024); // 5MB
define('ALLOWED_MIME_TYPES', serialize([
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]));

/**
 * Image "slots" correspond to the named image spots on the live website.
 * Each slot has a key (used as the filename prefix + manifest key),
 * a friendly label for the dashboard UI, and a hint describing where
 * it appears on the site plus its recommended size.
 */
function get_image_slots(): array {
    return [
        'hero_background' => [
            'label' => 'Hero Background',
            'hint'  => 'Full-width background photo behind the main headline (top of homepage).',
            'recommended' => '1800 × 1200px or larger, landscape',
        ],
        'about_photo' => [
            'label' => 'About Section Photo',
            'hint'  => 'Photo next to the "Welcome to Paws of Hope Uganda" text.',
            'recommended' => '1200 × 1400px, portrait or square',
        ],
        'gallery_1' => [
            'label' => 'Gallery Photo 1',
            'hint'  => 'First photo in the community/impact gallery.',
            'recommended' => '1200 × 900px',
        ],
        'gallery_2' => [
            'label' => 'Gallery Photo 2',
            'hint'  => 'Second photo in the community/impact gallery.',
            'recommended' => '1200 × 900px',
        ],
        'gallery_3' => [
            'label' => 'Gallery Photo 3',
            'hint'  => 'Third photo in the community/impact gallery.',
            'recommended' => '1200 × 900px',
        ],
        'gallery_4' => [
            'label' => 'Gallery Photo 4',
            'hint'  => 'Fourth photo in the community/impact gallery.',
            'recommended' => '1200 × 900px',
        ],
        'volunteer_section' => [
            'label' => 'Join the Movement Photo',
            'hint'  => 'Optional photo for the "Become a Volunteer" call-to-action section.',
            'recommended' => '1200 × 900px',
        ],
        'logo' => [
            'label' => 'Logo / Site Mark',
            'hint'  => 'Logo shown in the navigation bar and footer.',
            'recommended' => '512 × 512px, transparent PNG',
        ],
    ];
}
