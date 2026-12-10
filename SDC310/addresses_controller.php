<?php
require_once __DIR__ . '/../model/addresses_db.php';
function handle_addresses() {
    session_start();
    if (empty($_SESSION['address_csrf'])) $_SESSION['address_csrf'] = bin2hex(random_bytes(32));
    $token = $_SESSION['address_csrf'];
    $fields = ['First'=>25, 'Last'=>30, 'Street'=>100, 'City'=>25, 'State'=>2, 'Zip'=>10];
    $values = array_fill_keys(array_keys($fields), '');
    $id = 0;
    $error = '';
    $message = $_SESSION['address_message'] ?? '';
    unset($_SESSION['address_message']);
    $rows = [];
    try {
        $conn = get_db_conn();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = filter_var($_POST['AddressNo'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
            if (!hash_equals($token, (string)($_POST['token'] ?? ''))) throw new InvalidArgumentException('Invalid form request. Reload the page and try again.');
            if ($action === 'delete' && $id > 0) {
                delete_address($conn, $id);
                $_SESSION['address_message'] = 'Address deleted.';
            } elseif ($action === 'add' || ($action === 'update' && $id > 0)) {
                foreach ($fields as $field => $limit) $values[$field] = trim((string)($_POST[$field] ?? ''));
                $values['State'] = strtoupper($values['State']);
                foreach ($fields as $field => $limit) {
                    if ($values[$field] === '' || strlen($values[$field]) > $limit) throw new InvalidArgumentException("$field is required and must be at most $limit characters.");
                }
                if (strlen($values['State']) !== 2) throw new InvalidArgumentException('State must be two characters.');
                if ($action === 'add') add_address($conn, ...array_values($values));
                else update_address($conn, $id, ...array_values($values));
                $_SESSION['address_message'] = $action === 'add' ? 'Address added.' : 'Address updated.';
            } else throw new InvalidArgumentException('Invalid action.');
            header('Location: addresses.php', true, 303);
            exit;
        }
        $rows = get_addresses($conn);
        $edit = filter_var($_GET['edit'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
        foreach ($rows as $row) if ($edit > 0 && (int)$row['AddressNo'] === $edit) {
            $id = $edit;
            foreach ($fields as $field => $limit) $values[$field] = $row[$field];
            break;
        }
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
        if (isset($conn)) $rows = get_addresses($conn);
    } catch (Throwable $e) {
        $error = 'Database operation failed. Check XAMPP, database settings, and permissions.';
        error_log($e->getMessage());
    }
    require __DIR__ . '/../view/addresses_view.php';
}
