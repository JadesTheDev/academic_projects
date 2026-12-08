<?php
// Connect to the local MySQL database.
$conn = new mysqli('localhost', 'ecpi_user', 'Temp_Password', 'sdc310_wk3pa');
$conn->set_charset('utf8mb4');
// Escape database values before displaying them in HTML.
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$record = ['id'=>0, 'name'=>'', 'dob'=>'', 'favorite_color'=>'', 'favorite_place'=>'', 'nickname'=>''];
// Process form actions using prepared statements.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $stmt = $conn->prepare('DELETE FROM personal_info WHERE id = ?');
        $stmt->bind_param('i', $id);
    } elseif ($action === 'add' || $action === 'update') {
        $name = trim($_POST['name']);
        $dob = $_POST['dob'];
        $color = trim($_POST['favorite_color']);
        $place = trim($_POST['favorite_place']);
        $nickname = trim($_POST['nickname']);
        if ($action === 'add') {
            $stmt = $conn->prepare('INSERT INTO personal_info (name,dob,favorite_color,favorite_place,nickname) VALUES (?,?,?,?,?)');
            $stmt->bind_param('sssss', $name,$dob,$color,$place,$nickname);
        } else {
            $stmt = $conn->prepare('UPDATE personal_info SET name=?,dob=?,favorite_color=?,favorite_place=?,nickname=? WHERE id=?');
            $stmt->bind_param('sssssi', $name,$dob,$color,$place,$nickname,$id);
        }
    }
    if (isset($stmt)) { $stmt->execute(); $stmt->close(); }
    header('Location: index.php');
    exit;
}
// Load the selected record for editing.
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM personal_info WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $record = $stmt->get_result()->fetch_assoc() ?? $record;
    $stmt->close();
}
// Read all stored records for the table.
$rows = $conn->query('SELECT * FROM personal_info ORDER BY id');
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Jade Powell Wk 3 Performance Assessment</title>
<style>
body{font-family:Arial,sans-serif;margin:2rem;background:#f8f5f8;color:#292329}h1{background:#603852;color:white;padding:1rem}label{display:block;margin:.6rem 0}input{padding:.4rem}button,a{margin:.25rem}table{border-collapse:collapse;width:100%;margin-top:2rem;background:white}th,td{border:1px solid #ccc;padding:.6rem;text-align:left}th{background:#603852;color:white}td form{display:inline}
</style></head><body>
<h1>Jade Powell Wk 3 Performance Assessment</h1>
<form method="post">
<input type="hidden" name="id" value="<?= h($record['id']) ?>">
<?php foreach (['name'=>'Name','dob'=>'Date of Birth','favorite_color'=>'Favorite Color','favorite_place'=>'Favorite Place To Visit','nickname'=>'Nickname'] as $field=>$label): ?>
<label><?= h($label) ?> <input required type="<?= $field === 'dob' ? 'date' : 'text' ?>" name="<?= h($field) ?>" value="<?= h($record[$field]) ?>"></label>
<?php endforeach; ?>
<button name="action" value="<?= $record['id'] ? 'update' : 'add' ?>"><?= $record['id'] ? 'Update' : 'Add' ?></button>
<?php if ($record['id']): ?><a href="index.php">Cancel</a><?php endif; ?>
</form>
<table><thead><tr><th>Name</th><th>Date of Birth</th><th>Favorite Color</th><th>Favorite Place To Visit</th><th>Nickname</th><th>Actions</th></tr></thead><tbody>
<?php while ($row = $rows->fetch_assoc()): ?>
<tr><?php foreach (['name','dob','favorite_color','favorite_place','nickname'] as $field): ?><td><?= h($row[$field]) ?></td><?php endforeach; ?>
<td><a href="?edit=<?= h($row['id']) ?>">Edit</a><form method="post"><input type="hidden" name="id" value="<?= h($row['id']) ?>"><button name="action" value="delete">Delete</button></form></td></tr>
<?php endwhile; ?>
</tbody></table></body></html>
