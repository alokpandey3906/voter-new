<?php
require_once __DIR__ . '/init.php';

$role = isset($_GET['role']) && $_GET['role'] === 'admin' ? 'admin' : 'voter';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'voter';

    if ($role === 'admin') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $errors[] = 'Username and password are required.';
        } else {
            $admin = loadJson('admin.json');
            if ($admin['username'] !== $username || !password_verify($password, $admin['password_hash'])) {
                $errors[] = 'Invalid admin credentials.';
            } else {
                $_SESSION['admin_logged_in'] = true;
                redirect('dashboard.php');
            }
        }
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $errors[] = 'Email and password are required.';
        } else {
            $voters = loadJson('voters.json');
            $found = null;
            foreach ($voters as $v) {
                if (strtolower($v['email']) === strtolower($email)) {
                    $found = $v;
                    break;
                }
            }
            if (!$found || !password_verify($password, $found['password_hash'])) {
                $errors[] = 'Invalid email or password.';
            } else {
                $_SESSION['voter_id'] = $found['id'];
                redirect('dashboard.php');
            }
        }
    }
}

renderHeader($role === 'admin' ? 'Admin Login' : 'Voter Login');
?>
<section class="card">
    <h1><?php echo $role === 'admin' ? 'Admin Login' : 'Voter Login'; ?></h1>
    <p>Use the tabs below to switch between voter and admin login modes.</p>

    <div class="tabs">
        <a href="login.php?role=voter" class="tab<?php echo $role === 'voter' ? ' active' : ''; ?>">Voter</a>
        <a href="login.php?role=admin" class="tab<?php echo $role === 'admin' ? ' active' : ''; ?>">Admin</a>
    </div>

    <?php if ($errors): ?>
        <div style="padding:.75rem;margin:.75rem 0;border:1px solid rgba(255,90,90,.9);background:rgba(255,90,90,.15);color:#fff;border-radius:10px"><ul>
            <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="post" action="">
        <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">

        <?php if ($role === 'admin'): ?>
            <label for="username">Username</label>
            <input id="username" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
        <?php else: ?>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        <?php endif; ?>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Login</button>
    </form>
</section>

<?php
renderFooter();
