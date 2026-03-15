<?php
require_once __DIR__ . '/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$voter = currentVoter();
if (!$voter) {
    session_destroy();
    redirect('login.php');
}

$candidates = loadJson('candidates.json');
$errors = [];
$success = '';

if (hasVoted($voter['id'])) {
    $errors[] = 'You have already cast your vote. You cannot vote again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
    $candidateId = intval($_POST['candidate_id'] ?? 0);
    $valid = false;
    foreach ($candidates as $cand) {
        if ($cand['id'] === $candidateId) {
            $valid = true;
            break;
        }
    }

    if (!$valid) {
        $errors[] = 'Invalid candidate selection.';
    } else {
        $votes = loadJson('votes.json');
        $votes[] = [
            'voter_id' => $voter['id'],
            'candidate_id' => $candidateId,
            'timestamp' => time(),
        ];
        saveJson('votes.json', $votes);
        $success = 'Your vote has been recorded. Thank you for participating!';
    }
}

renderHeader('Cast Vote');
?>
<h1>Cast Vote</h1>
<?php if ($success): ?>
    <div style="padding:.75rem;margin:.75rem 0;border:1px solid #3c763d;background:#dff0d8;color:#3c763d;border-radius:4px"><?php echo $success; ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div style="padding:.75rem;margin:.75rem 0;border:1px solid #a94442;background:#f2dede;color:#a94442;border-radius:4px"><ul>
        <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<?php if (!$success): ?>
<form method="post" action="">
    <label for="candidate_id">Select a candidate</label>
    <select id="candidate_id" name="candidate_id" required>
        <option value="">-- Choose --</option>
        <?php foreach ($candidates as $cand): ?>
            <option value="<?php echo $cand['id']; ?>"><?php echo htmlspecialchars($cand['name'] . ' (' . $cand['party'] . ')'); ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Submit Vote</button>
</form>
<?php endif; ?>
<?php
renderFooter();
