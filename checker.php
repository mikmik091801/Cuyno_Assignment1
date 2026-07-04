<?php
require 'config.php';

$submitted   = false;   // did the user submit the form?
$error       = '';      // validation error message
$port        = '';
$service     = '';
$decision    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;

    // ---- 1. Validate the port number ----
    $raw = trim($_POST['port_number'] ?? '');

    if ($raw === '' || !ctype_digit($raw)) {
        $error = 'Please enter a valid port number (0 - 65535).';
    } else {
        $port = (int) $raw;
        if ($port < 0 || $port > 65535) {
            $error = 'Port number must be between 0 and 65535.';
        }
    }

    // ---- 2. Look the port up in the firewall_rules table ----
    if ($error === '') {
        $stmt = mysqli_prepare(
            $conn,
            'SELECT service_name, action FROM firewall_rules WHERE port_number = ?'
        );
        mysqli_stmt_bind_param($stmt, 'i', $port);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row    = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($row) {
            // Port is in the allow list
            $service  = $row['service_name'];
            $decision = $row['action'];          // 'ALLOW'
        } else {
            // Port not listed -> blocked
            $service  = 'Unknown';
            $decision = 'BLOCK';
        }

        // ---- 3. Record this check in firewall_logs ----
        $log = mysqli_prepare(
            $conn,
            'INSERT INTO firewall_logs (port_number, service_name, decision, checked_at)
             VALUES (?, ?, ?, NOW())'
        );
        mysqli_stmt_bind_param($log, 'iss', $port, $service, $decision);
        mysqli_stmt_execute($log);
        mysqli_stmt_close($log);
    }
}

$page_title = 'Check Firewall Rule';
$active = 'check';
include 'header.php';
?>

<section class="card">
    <h2 class="section-title">Firewall Rule Checker</h2>
    <p class="subtitle">Enter a port number to check the firewall's decision</p>

    <?php if ($submitted && $error): ?>
        <div class="result-banner block">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="checker.php">
        <label for="port_number">Port Number</label>
        <input type="number" id="port_number" name="port_number"
               min="0" max="65535" placeholder="e.g. 80"
               value="<?php echo htmlspecialchars($port); ?>" required>
        <button type="submit" class="btn">Check Firewall Rule</button>
    </form>
</section>

<?php if ($submitted && !$error): ?>
    <?php $isAllow = ($decision === 'ALLOW'); ?>
    <section class="card">
        <h2 class="section-title">Result</h2>

        <div class="result-banner <?php echo $isAllow ? 'allow' : 'block'; ?>">
            <?php echo $isAllow ? '✅ ALLOW' : '❌ BLOCK'; ?>
        </div>

        <table class="result-table">
            <tr>
                <th>Port Number</th>
                <td><?php echo htmlspecialchars($port); ?></td>
            </tr>
            <tr>
                <th>Service</th>
                <td><?php echo htmlspecialchars($service); ?></td>
            </tr>
            <tr>
                <th>Decision</th>
                <td>
                    <span class="badge <?php echo $isAllow ? 'allow' : 'block'; ?>">
                        <?php echo $isAllow ? '✅ ALLOW' : '❌ BLOCK'; ?>
                    </span>
                </td>
            </tr>
        </table>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>
