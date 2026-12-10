<?php
require_once __DIR__ . '/database.php';
function get_addresses($conn) {
    return $conn->query('SELECT AddressNo, First, Last, Street, City, State, Zip FROM addresses ORDER BY AddressNo')->fetch_all(MYSQLI_ASSOC);
}
function add_address($conn, $first, $last, $street, $city, $state, $zip) {
    $stmt = $conn->prepare('INSERT INTO addresses (First, Last, Street, City, State, Zip) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssss', $first, $last, $street, $city, $state, $zip);
    $stmt->execute();
}
function update_address($conn, $id, $first, $last, $street, $city, $state, $zip) {
    $stmt = $conn->prepare('UPDATE addresses SET First=?, Last=?, Street=?, City=?, State=?, Zip=? WHERE AddressNo=?');
    $stmt->bind_param('ssssssi', $first, $last, $street, $city, $state, $zip, $id);
    $stmt->execute();
}
function delete_address($conn, $id) {
    $stmt = $conn->prepare('DELETE FROM addresses WHERE AddressNo=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
