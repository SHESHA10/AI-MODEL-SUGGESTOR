<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle . " - AI Model Suggestor" : "AI Model Suggestor"; ?></title>
<link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo $base; ?>index.php" class="logo">AI <span>Model Suggestor</span></a>
        <nav>
            <ul class="nav-links">
                <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base; ?>pages/suggest.php">Get Suggestion</a></li>
                <li><a href="<?php echo $base; ?>pages/compare.php">Compare</a></li>
                <li><a href="<?php echo $base; ?>pages/filter.php">Filter Models</a></li>
                <li><a href="<?php echo $base; ?>pages/leaderboard.php">Leaderboard</a></li>
            </ul>
        </nav>
    </div>
</header>
