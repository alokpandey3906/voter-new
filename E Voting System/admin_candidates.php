<?php
require_once __DIR__ . '/init.php';

if (!isAdmin()) {
    redirect('login.php?role=admin');
}

$candidates = loadJson('candidates.json');
$errors = [];
$success = '';

$editing = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    foreach ($candidates as $cand) {
        if ($cand['id'] === $editId) {
            $editing = $cand;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $candidates = array_filter($candidates, fn($c) => $c['id'] !== $id);
        $candidates = array_values($candidates);
        saveJson('candidates.json', $candidates);
        $success = 'Candidate removed.';
    } else {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $party = trim($_POST['party'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '' || $party === '' || $description === '') {
            $errors[] = 'All fields are required.';
        }

        if (empty($errors)) {
            if ($action === 'edit' && $id) {
                foreach ($candidates as &$cand) {
                    if ($cand['id'] === $id) {
                        $cand['name'] = $name;
                        $cand['party'] = $party;
                        $cand['description'] = $description;
                        break;
                    }
                }
                unset($cand);
                $success = 'Candidate updated.';
            } else {
                $newId = count($candidates) ? max(array_column($candidates, 'id')) + 1 : 1;
                $candidates[] = [
                    'id' => $newId,
                    'name' => $name,
                    'party' => $party,
                    'description' => $description,
                ];
                $success = 'Candidate added.';
            }
            saveJson('candidates.json', $candidates);
            // Reset form state
            $editing = null;
        }
    }
}

renderHeader('Manage Candidates');
?>
<h1>Candidate Management</h1>
<?php if ($success): ?>
    <div class="card" style="border-color:rgba(108, 255, 129, .5);background:rgba(32, 43, 20, .5);">
        <p><?php echo htmlspecialchars($success); ?></p>
    </div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="card" style="border-color:rgba(255, 90, 90, .7);background:rgba(72, 16, 16, .45);">
        <ul>
            <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="card">
    <h2><?php echo $editing ? 'Edit Candidate' : 'Add New Candidate'; ?></h2>
    <form method="post" action="">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($editing['id']); ?>">
            <input type="hidden" name="action" value="edit">
        <?php else: ?>
            <input type="hidden" name="action" value="add">
        <?php endif; ?>

        <label for="name">Name</label>
        <input id="name" name="name" required value="<?php echo htmlspecialchars($editing['name'] ?? ''); ?>">

        <label for="party">Party</label>
        <input id="party" name="party" required value="<?php echo htmlspecialchars($editing['party'] ?? ''); ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($editing['description'] ?? ''); ?></textarea>

        <button type="submit"><?php echo $editing ? 'Save Changes' : 'Add Candidate'; ?></button>
        <?php if ($editing): ?>
            <a class="btn" href="admin_candidates.php" style="margin-left:1rem;">Cancel</a>
        <?php endif; ?>
    </form>
</section>

<section class="card">
    <h2>Existing Candidates</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Party</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($candidates as $cand): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cand['id']); ?></td>
                    <td><?php echo htmlspecialchars($cand['name']); ?></td>
                    <td><?php echo htmlspecialchars($cand['party']); ?></td>
                    <td><?php echo htmlspecialchars($cand['description']); ?></td>
                    <td>
                        <a class="btn" href="admin_candidates.php?edit=<?php echo htmlspecialchars($cand['id']); ?>">Edit</a>
                        <form method="post" action="" style="display:inline;" onsubmit="return confirm('Remove this candidate?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($cand['id']); ?>">
                            <button type="submit" class="btn" style="background:rgba(255,100,100,.25);border-color:rgba(255,100,100,.45);">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php
renderFooter();
