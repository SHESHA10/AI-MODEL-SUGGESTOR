<?php
$base = '';
$pageTitle = "Home";
include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Find the Right AI Model in Seconds</h1>
        <p>Stop searching through documentation. Answer a few simple questions and get the best AI model recommendation for your task, budget, and speed needs.</p>
        <a href="pages/suggest.php" class="btn">Get a Suggestion</a>
        <a href="pages/leaderboard.php" class="btn btn-secondary" style="margin-left:10px;">View Leaderboard</a>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>What This Tool Can Do</h2>
        <div class="feature-grid">

            <div class="feature-card">
                <div class="icon">🧠</div>
                <h3>Smart Quantization</h3>
                <p>Get a match score for each model based on how well it fits your exact task, budget, and speed needs.</p>
            </div>

            <div class="feature-card">
                <div class="icon">⚖️</div>
                <h3>Model Comparison</h3>
                <p>Select multiple models and compare their accuracy, speed, cost, and context window side by side.</p>
            </div>

            <div class="feature-card">
                <div class="icon">🔍</div>
                <h3>Filter Models</h3>
                <p>Browse the full model catalog and filter by task, budget, speed, and open-source availability.</p>
            </div>

            <div class="feature-card">
                <div class="icon">🪪</div>
                <h3>Model Cards</h3>
                <p>View a clean detail card for every model including strengths, pricing, and ideal use case.</p>
            </div>

            <div class="feature-card">
                <div class="icon">🏆</div>
                <h3>Leaderboard</h3>
                <p>See which models are most popular and highest rated across the community, ranked live.</p>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
