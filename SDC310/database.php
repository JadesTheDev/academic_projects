<?php
function get_db_conn() {
    $conn = new mysqli('localhost', 'ecpi_user', getenv('SDC310_DB_PASSWORD') ?: 'Password1', 'sdc310_midterm');
    $conn->set_charset('utf8mb4');
    return $conn;
}
