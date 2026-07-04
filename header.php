<?php
/* header.php - shared top navigation used by every page.
   $page_title and $active are optional variables set before include. */
$page_title = isset($page_title) ? $page_title : 'Firewall Rule Checker';
$active     = isset($active) ? $active : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <span class="logo">🛡️</span>
            <span>ABC Company Firewall</span>
        </div>
        <nav>
            <a href="index.php"  class="<?php echo $active === 'home'   ? 'active' : ''; ?>">Home</a>
            <a href="checker.php" class="<?php echo $active === 'check'  ? 'active' : ''; ?>">Check Rule</a>
            <a href="logs.php"    class="<?php echo $active === 'logs'   ? 'active' : ''; ?>">Logs</a>
        </nav>
    </header>
    <main class="container">
