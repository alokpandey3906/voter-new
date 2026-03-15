<?php
require_once __DIR__ . '/init.php';

if (isAdmin()) {
    // Admin view
    $voters = loadJson('voters.json');
    $candidates = loadJson('candidates.json');
    $votes = loadJson('votes.json');
    $counts = voteCounts();

    renderHeader('Admin Dashboard');
    ?>
    <section class="card">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, administrator. Use the dashboard below to monitor voter activity and vote totals.</p>
    </section>

    <div class="cards">
        <div class="card">
            <h2>Voter Summary</h2>
            <p>Total registered voters</p>
            <p style="font-size:2rem;font-weight:700;margin:0.5rem 0;"><?php echo count($voters); ?></p>
        </div>
        <div class="card">
            <h2>Vote Summary</h2>
            <p>Total votes cast</p>
            <p style="font-size:2rem;font-weight:700;margin:0.5rem 0;"><?php echo count($votes); ?></p>
        </div>
    </div>

    <section class="card">
        <h2>Vote Totals</h2>
        <table>
            <thead>
                <tr>
                    <th>Candidate</th>
                    <th>Party</th>
                    <th>Votes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidates as $cand): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cand['name']); ?></td>
                        <td><?php echo htmlspecialchars($cand['party']); ?></td>
                        <td><?php echo intval($counts[$cand['id']] ?? 0); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Quick Links</h2>
        <div class="cards">
            <div class="card">
                <p>View candidate profiles and descriptions.</p>
                <a class="btn" href="candidate_list.php">Candidates</a>
            </div>
            <div class="card">
                <p>Manage candidates (add, edit, delete).</p>
                <a class="btn" href="admin_candidates.php">Manage Candidates</a>
            </div>
            <div class="card">
                <p>See the current vote totals in real time.</p>
                <a class="btn" href="results.php">Results</a>
            </div>
        </div>
    </section>

    <?php
    renderFooter();
    exit;
}

if (isLoggedIn()) {
    // Voter view
    $voter = currentVoter();
    $hasVoted = hasVoted($voter['id']);

    renderHeader('Voter Dashboard');
    ?>
    <h1>Voter Dashboard</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($voter['name']); ?></strong>!</p>

    <section class="cards">
        <div class="card">
            <h2>Profile</h2>
            <p>See your voter details and voting status.</p>
            <a class="btn" href="profile.php">View Profile</a>
        </div>
        <div class="card">
            <h2>Cast Vote</h2>
            <p><?php echo $hasVoted ? 'You already voted. Thank you!' : 'Cast your vote now (one vote per voter).'; ?></p>
            <a class="btn" href="cast_vote.php">Cast Vote</a>
        </div>
        <div class="card">
            <h2>View Results</h2>
            <p>Check the latest vote totals for all candidates.</p>
            <a class="btn" href="results.php">Results</a>
        </div>
    </section>
    <?php
    renderFooter();
    exit;
}

// Not logged in
redirect('login.php');
