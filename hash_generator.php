<?php
// An efficient script to generate all necessary staff password hashes for your environment.

$staffAccounts = [
    ['role' => 'Admin',       'email' => 'samuranakimura@gmail.com',  'password' => 'sam123'],
    ['role' => 'Manager',     'email' => 'asha.j@astralhaven.com',    'password' => 'manager123'],
    ['role' => 'Customer Care', 'email' => 'david.o@astralhaven.com', 'password' => 'care123'],
    ['role' => 'Accounts',    'email' => 'fatima.a@astralhaven.com',  'password' => 'accounts123'],
    ['role' => 'HR',          'email' => 'brian.w@astralhaven.com',   'password' => 'hr123'],
    ['role' => 'IT',          'email' => 'maryanne.m@astralhaven.com','password' => 'it123']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Hash Generator</title>
    <style>
        body { font-family: sans-serif; padding: 2em; background-color: #f4f4f4; }
        table { border-collapse: collapse; width: 100%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #0A2240; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        textarea { width: 100%; padding: 5px; border: 1px solid #ccc; font-family: monospace; }
        h1 { color: #0A2240; }
    </style>
</head>
<body>
    <h1>Staff Password Hash Generator</h1>
    <p>Use these hashes to update the corresponding staff accounts in your <strong>phpMyAdmin</strong> `users` table.</p>
    <table>
        <thead>
            <tr>
                <th>Role</th>
                <th>Email</th>
                <th>Plain Password</th>
                <th>New Generated Hash (Copy This)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($staffAccounts as $account): ?>
                <tr>
                    <td><?php echo htmlspecialchars($account['role']); ?></td>
                    <td><?php echo htmlspecialchars($account['email']); ?></td>
                    <td><?php echo htmlspecialchars($account['password']); ?></td>
                    <td>
                        <textarea readonly rows="2"><?php echo htmlspecialchars(password_hash($account['password'], PASSWORD_DEFAULT)); ?></textarea>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>