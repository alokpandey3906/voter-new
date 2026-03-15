<?php
require_once __DIR__ . '/init.php';
renderHeader('Home');
?>
<section class="card">
    <h1>Welcome to the E Voting System</h1>
    <p>This is a complete electronic voting demo with secure voter registration, voting, and real-time results.</p>
    <p>Use the links below to get started:</p>
</section>

<section class="cards">
    <div class="card">
        <h2>Begin Voting</h2>
        <p>Register as a voter, log in, and cast your vote. Each voter may vote <strong>once</strong>.</p>
        <a class="btn" href="register.php">Register Now</a>
    </div>
    <div class="card">
        <h2>View Candidates</h2>
        <p>See who is running and read their platform. You can view this without logging in.</p>
        <a class="btn" href="candidate_list.php">See Candidates</a>
    </div>
    <div class="card">
        <h2>Results</h2>
        <p>See live vote totals as voters cast ballots. Results update instantly.</p>
        <a class="btn" href="results.php">View Results</a>
    </div>
    <div class="card">
        <h2>Dashboard</h2>
        <p>Access your dashboard for voting or, if you are an admin, see election statistics.</p>
        <a class="btn" href="dashboard.php">Open Dashboard</a>
    </div>
</section>

<?php
renderFooter();
