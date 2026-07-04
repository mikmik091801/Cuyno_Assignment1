<?php
require 'config.php';

$page_title = 'Check Logs';
$active = 'logs';
include 'header.php';

// Fetch the 50 most recent checks
$sql  = 'SELECT port_number, service_name, decision, checked_at
         FROM firewall_logs ORDER BY id DESC LIMIT 50';
$rows = mysqli_query($conn, $sql);
?>

<section class="card">
    <h2 class="section-title">Firewall Check Logs</h2>
    <p class="subtitle">A record of every port that has been checked (latest 50)</p>

    <?php if ($rows && mysqli_num_rows($rows) > 0): ?>
        <table class="rules-table">
            <thead>
                <tr>
                    <th>Port</th><th>Service</th><th>Decision</th><th>Checked At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($rows)): ?>
                    <?php $isAllow = ($r['decision'] === 'ALLOW'); ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['port_number']); ?></td>
                        <td><?php echo htmlspecialchars($r['service_name']); ?></td>
                        <td>
                            <span class="badge <?php echo $isAllow ? 'allow' : 'block'; ?>">
                                <?php echo $isAllow ? '✅ ALLOW' : '❌ BLOCK'; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($r['checked_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No checks have been logged yet. Go to
           <a href="checker.php">Check Rule</a> to run one.</p>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>
