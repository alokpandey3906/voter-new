<?php
require_once __DIR__ . '/init.php';

$candidates = loadJson('candidates.json');

renderHeader('Candidates');
?>
<h1>Candidate List</h1>
<p>Below are the candidates running in this election.</p>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Party</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($candidates as $cand): ?>
            <tr>
                <td><?php echo htmlspecialchars($cand['id']); ?></td>
                <td><?php echo htmlspecialchars($cand['name']); ?></td>
                <td><?php echo htmlspecialchars($cand['party']); ?></td>
                <td><?php echo htmlspecialchars($cand['description']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php
renderFooter();
