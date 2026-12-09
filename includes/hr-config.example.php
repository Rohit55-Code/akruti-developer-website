<?php
/**
 * HR panel login - /hr/
 *
 * Copy this file to includes/hr-config.php and set your own values.
 * includes/hr-config.php is gitignored and must NEVER be committed.
 *
 * Username and the STARTING password (stored only as a hash, never as plain text).
 *  - HR can change the password inside the panel ("Change password"). The new hash is saved in
 *    data/hr-password.json and from then on that password is used.
 *  - HR forgot the password? Delete data/hr-password.json on the server: the starting password works again.
 *  - Create the hash with:
 *        php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"
 *    and paste the result into HR_PASSWORD_HASH (keep the single quotes).
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

const HR_USERNAME      = 'hr.admin';
const HR_PASSWORD_HASH = 'PASTE_YOUR_PASSWORD_HASH_HERE';
