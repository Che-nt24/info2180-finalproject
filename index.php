<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/app.js" defer></script>
</head>
<body>
    <header class="topbar">
        <span class="logo">&#128044; Dolphin CRM</span>
    </header>

    <!-- Everything inside #app is swapped with AJAX (login screen <-> app layout) -->
    <div id="app">
        <?php require __DIR__ . '/views/app.php'; ?>
    </div>
</body>
</html>
