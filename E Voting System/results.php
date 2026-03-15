<?php
require_once __DIR__ . '/init.php';

$candidates = loadJson('candidates.json');
$counts = voteCounts();

// Sort candidates by votes descending
usort($candidates, function ($a, $b) use ($counts) {
    $ca = $counts[$a['id']] ?? 0;
    $cb = $counts[$b['id']] ?? 0;
    return $cb <=> $ca;
});

renderHeader('Election Results');
?>
<h1>Election Results</h1>
<p>Vote totals are shown below. Results update as votes are cast.</p>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Candidate</th>
            <th>Party</th>
            <th>Votes</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($candidates as $cand): ?>
            <tr>
                <td><?php echo htmlspecialchars($cand['id']); ?></td>
                <td><?php echo htmlspecialchars($cand['name']); ?></td>
                <td><?php echo htmlspecialchars($cand['party']); ?></td>
                <td><?php echo intval($counts[$cand['id']] ?? 0); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php
renderFooter();
