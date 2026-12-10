<?php function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Jade Powell Week 4 Performance Assessment</title>
<link rel="stylesheet" href="view/style.css">
</head>
<body>
<h1>Address Book</h1>
<?php if ($message): ?><p class="success"><?= h($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<table>
<thead><tr><th>Address #</th><th>First Name</th><th>Last Name</th><th>Street Address</th><th>City</th><th>State</th><th>Zip Code</th><th></th><th></th></tr></thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr>
<?php foreach (['AddressNo','First','Last','Street','City','State','Zip'] as $field): ?><td><?= h($row[$field]) ?></td><?php endforeach; ?>
<td><form method="get"><button name="edit" value="<?= h($row['AddressNo']) ?>">Edit</button></form></td>
<td><form method="post" onsubmit="return confirm('Delete this address?');"><input type="hidden" name="token" value="<?= h($token) ?>"><input type="hidden" name="AddressNo" value="<?= h($row['AddressNo']) ?>"><button name="action" value="delete">Delete</button></form></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php $labels = ['First'=>'first name','Last'=>'last name','Street'=>'street address','City'=>'city','State'=>'state','Zip'=>'zip code']; ?>
<form method="post" class="entry">
<input type="hidden" name="token" value="<?= h($token) ?>">
<input type="hidden" name="AddressNo" value="<?= h($id) ?>">
<?php foreach ($fields as $field => $limit): ?>
<p><label for="<?= h($field) ?>">Enter your <?= h($labels[$field]) ?>:</label> <input type="text" id="<?= h($field) ?>" name="<?= h($field) ?>" maxlength="<?= h($limit) ?>" value="<?= h($values[$field]) ?>" required></p>
<?php endforeach; ?>
<button name="action" value="<?= $id ? 'update' : 'add' ?>"><?= $id ? 'Update User' : 'Add User' ?></button>
<?php if ($id): ?> <a href="addresses.php">Cancel</a><?php endif; ?>
</form>
</body></html>
