<?php
/* =====================================================================
 *  config.php  -  Database connection settings
 * =====================================================================
 *  These are the default XAMPP / WAMP settings.
 *  If your MySQL has a password, put it in $DB_PASS below.
 * ===================================================================== */

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';            // XAMPP default is empty
$DB_NAME = 'firewall_db';

// Create the connection (MySQLi)
$conn = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Stop with a friendly message if the database is not reachable
if (!$conn) {
    die(
        '<div style="font-family:Arial;padding:20px;color:#b00020">' .
        '<h2>Database connection failed</h2>' .
        '<p>Please make sure MySQL is running and that you have imported ' .
        '<strong>database.sql</strong> (which creates the <em>firewall_db</em> database).</p>' .
        '<p><small>' . htmlspecialchars(mysqli_connect_error()) . '</small></p>' .
        '</div>'
    );
}
?>
