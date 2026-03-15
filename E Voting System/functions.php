<?php
// Shared helper functions for E Voting System

function dataPath($filename) {
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . $filename;
}

function loadJson($filename) {
    $path = dataPath($filename);
    if (!file_exists($path)) {
        return [];
    }
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function saveJson($filename, $data) {
    $path = dataPath($filename);
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function ensureInited() {
    $dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }

    $voters = dataPath('voters.json');
    if (!file_exists($voters)) {
        saveJson('voters.json', []);
    }

    $candidates = dataPath('candidates.json');
    if (!file_exists($candidates)) {
        saveJson('candidates.json', [
            [
                'id' => 1,
                'name' => 'Alice Johnson',
                'party' => 'Unity Party',
                'description' => 'Experienced leader focused on education and health.',
            ],
            [
                'id' => 2,
                'name' => 'Brian Smith',
                'party' => 'Progress Alliance',
                'description' => 'Focused on innovation, jobs, and clean energy.',
            ],
            [
                'id' => 3,
                'name' => 'Carol Lee',
                'party' => 'People First',
                'description' => 'Advocates for community safety and affordable housing.',
            ],
        ]);
    }

    $votes = dataPath('votes.json');
    if (!file_exists($votes)) {
        saveJson('votes.json', []);
    }

    $admin = dataPath('admin.json');
    if (!file_exists($admin)) {
        saveJson('admin.json', [
            'username' => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        ]);
    }
}

function isLoggedIn() {
    return isset($_SESSION['voter_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function currentVoter() {
    if (!isLoggedIn()) {
        return null;
    }

    $voters = loadJson('voters.json');
    foreach ($voters as $v) {
        if ($v['id'] === $_SESSION['voter_id']) {
            return $v;
        }
    }
    return null;
}

function hasVoted($voterId) {
    $votes = loadJson('votes.json');
    foreach ($votes as $vote) {
        if ($vote['voter_id'] === $voterId) {
            return true;
        }
    }
    return false;
}

function getVoteForVoter($voterId) {
    $votes = loadJson('votes.json');
    foreach ($votes as $vote) {
        if ($vote['voter_id'] === $voterId) {
            return $vote;
        }
    }
    return null;
}

function getCandidateById($id) {
    $candidates = loadJson('candidates.json');
    foreach ($candidates as $cand) {
        if ($cand['id'] === $id) {
            return $cand;
        }
    }
    return null;
}

function voteCounts() {
    $votes = loadJson('votes.json');
    $counts = [];
    foreach ($votes as $vote) {
        $counts[$vote['candidate_id']] = ($counts[$vote['candidate_id']] ?? 0) + 1;
    }
    return $counts;
}

function renderHeader($title = 'E Voting System') {
    $loggedIn = isLoggedIn();
    $admin = isAdmin();
    $current = basename($_SERVER['SCRIPT_NAME']);

    $links = [
        [ 'url' => 'index.php', 'label' => 'Home' ],
        [ 'url' => 'candidate_list.php', 'label' => 'Candidates' ],
        [ 'url' => 'results.php', 'label' => 'Results' ],
    ];

    if ($admin) {
        $links[] = [ 'url' => 'dashboard.php', 'label' => 'Dashboard' ];
        $links[] = [ 'url' => 'logout.php', 'label' => 'Logout', 'class' => 'secondary' ];
    } elseif ($loggedIn) {
        $links[] = [ 'url' => 'dashboard.php', 'label' => 'Dashboard' ];
        $links[] = [ 'url' => 'logout.php', 'label' => 'Logout', 'class' => 'secondary' ];
    } else {
        $links[] = [ 'url' => 'register.php', 'label' => 'Register' ];
        $links[] = [ 'url' => 'login.php', 'label' => 'Login' ];
    }

    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo "<title>" . htmlspecialchars($title) . "</title>";
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo "<title>" . htmlspecialchars($title) . "</title>";
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head><body>';
    echo '<header><div class="brand">E Voting System</div><nav>';

    foreach ($links as $link) {
        $classes = [];
        if (!empty($link['class'])) {
            $classes[] = $link['class'];
        }
        if ($link['url'] === $current) {
            $classes[] = 'active';
        }
        $classAttr = $classes ? ' class="' . implode(' ', $classes) . '"' : '';
        echo '<a href="' . htmlspecialchars($link['url']) . '"' . $classAttr . '>' . htmlspecialchars($link['label']) . '</a>';
    }

    echo '</nav></header><main>';
}

function renderFooter() {
    echo '</main><footer><p>Simple PHP E Voting System &copy; ' . date('Y') . '</p></footer></body></html>';
}
