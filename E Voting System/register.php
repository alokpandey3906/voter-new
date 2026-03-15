<?php
require_once __DIR__ . '/init.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    $voters = loadJson('voters.json');
    foreach ($voters as $voter) {
        if (strtolower($voter['email']) === strtolower($email)) {
            $errors[] = 'A voter with that email already exists.';
            break;
        }
    }

    if (empty($errors)) {
        $id = count($voters) ? max(array_column($voters, 'id')) + 1 : 1;
        $voters[] = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ];
        saveJson('voters.json', $voters);
        $success = 'Registration complete! You can now <a href="login.php">log in</a>.';
    }
}

renderHeader('Voter Registration');
?>
<h1>Voter Registration</h1>
<?php if ($success): ?>
    <div style="padding:.75rem;margin:.75rem 0;border:1px solid #3c763d;background:#dff0d8;color:#3c763d;border-radius:4px"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div style="padding:.75rem;margin:.75rem 0;border:1px solid #a94442;background:#f2dede;color:#a94442;border-radius:4px"><ul>
        <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="post" action="">
    <label for="name">Full Name</label>
    <input id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>

    <label for="confirm">Confirm Password</label>
    <input id="confirm" name="confirm" type="password" required>

    <button type="submit">Register</button>
</form>
<?php
renderFooter();
