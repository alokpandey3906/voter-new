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

$vote = getVoteForVoter($voter['id']);
$candidate = $vote ? getCandidateById($vote['candidate_id']) : null;

renderHeader('Voter Profile');
?>
<section class="card">
    <h1>Your Profile</h1>
    <p>Manage your voter account and see your voting status.</p>
</section>

<section class="cards">
    <div class="card">
        <h2>Account</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($voter['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($voter['email']); ?></p>
    </div>
    <div class="card">
        <h2>Voting Status</h2>
        <?php if ($vote && $candidate): ?>
            <p><strong>Status:</strong> <span style="color:#a6ff00;font-weight:700;">Voted</span></p>
            <p><strong>Voted for:</strong> <?php echo htmlspecialchars($candidate['name']); ?> <span style="opacity:.8;">(<?php echo htmlspecialchars($candidate['party']); ?>)</span></p>
            <p><strong>Time:</strong> <?php echo date('F j, Y H:i', $vote['timestamp']); ?></p>
        <?php else: ?>
            <p><strong>Status:</strong> <span style="color:#ffd600;font-weight:700;">Not voted yet</span></p>
            <p>You can cast your vote from the dashboard.</p>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <h2>Actions</h2>
    <div class="cards">
        <div class="card">
            <p>View candidates and their profiles.</p>
            <a class="btn" href="candidate_list.php">Candidates</a>
        </div>
        <div class="card">
            <p>Cast your vote now (once per voter).</p>
            <a class="btn" href="cast_vote.php">Cast Vote</a>
        </div>
        <div class="card">
            <p>See how the election is shaping up.</p>
            <a class="btn" href="results.php">Results</a>
        </div>
    </div>
</section>

<?php
renderFooter();
