<?php
$page_title = 'Home - Firewall Rule Checker';
$active = 'home';
include 'header.php';
?>

<section class="hero">
    <span class="shield">🛡️</span>
    <h1>Firewall Rule Checker</h1>
    <p>
        A simple security tool for ABC Company administrators. Enter a network
        port number to instantly verify whether the firewall <strong>ALLOWS</strong>
        or <strong>BLOCKS</strong> it, and see the network service that uses that port.
    </p>
    <a href="checker.php" class="btn btn-lg">🔍 Check Firewall Rule</a>
</section>

<section class="card">
    <h2 class="section-title">About This System</h2>
    <p class="subtitle">Why firewalls matter</p>
    <p>
        A <strong>firewall</strong> acts as a security barrier between a trusted
        internal network and untrusted outside networks such as the internet. It
        inspects incoming and outgoing traffic and decides whether to permit or
        deny it based on a set of predefined <em>rules</em>. By only opening the
        specific ports required for business operations, ABC Company reduces its
        attack surface and protects sensitive systems from unauthorized access.
    </p>
</section>

<section class="card">
    <h2 class="section-title">Predefined Firewall Rules</h2>
    <p class="subtitle">These are the ports currently permitted by the firewall</p>
    <table class="rules-table">
        <thead>
            <tr><th>Port</th><th>Service</th><th>Decision</th></tr>
        </thead>
        <tbody>
            <tr><td>20</td><td>FTP Data</td><td>🟢 ALLOW</td></tr>
            <tr><td>21</td><td>FTP Control</td><td>🟢 ALLOW</td></tr>
            <tr><td>22</td><td>SSH</td><td>🟢 ALLOW</td></tr>
            <tr><td>25</td><td>SMTP</td><td>🟢 ALLOW</td></tr>
            <tr><td>53</td><td>DNS</td><td>🟢 ALLOW</td></tr>
            <tr><td>80</td><td>HTTP</td><td>🟢 ALLOW</td></tr>
            <tr><td>110</td><td>POP3</td><td>🟢 ALLOW</td></tr>
            <tr><td>143</td><td>IMAP</td><td>🟢 ALLOW</td></tr>
            <tr><td>443</td><td>HTTPS</td><td>🟢 ALLOW</td></tr>
            <tr><td>Others</td><td>Unknown</td><td>🔴 BLOCK</td></tr>
        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
