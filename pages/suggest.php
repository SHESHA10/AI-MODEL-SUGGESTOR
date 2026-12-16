<?php
$base = '../';
$pageTitle = "Get Suggestion";
include '../includes/header.php';
?>

<div class="page-title">
    <h1>Get a Model Suggestion</h1>
    <p>Answer 4 quick questions and we will quantize the best matches for you.</p>
</div>

<div class="form-wrapper">
    <form action="result.php" method="GET">

        <div class="form-group">
            <label for="task">1. What is your task?</label>
            <select name="task" id="task" required>
                <option value="">-- Select Task --</option>
                <option value="Coding">Coding</option>
                <option value="Writing">Writing</option>
                <option value="Image">Image Generation</option>
                <option value="Chat">Chat / Conversation</option>
                <option value="Data Analysis">Data Analysis</option>
            </select>
        </div>

        <div class="form-group">
            <label for="budget">2. What is your budget?</label>
            <select name="budget" id="budget" required>
                <option value="">-- Select Budget --</option>
                <option value="Free">Free</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>
        </div>

        <div class="form-group">
            <label for="speed">3. How important is speed?</label>
            <select name="speed" id="speed" required>
                <option value="">-- Select Speed --</option>
                <option value="Fast">Fast</option>
                <option value="Medium">Medium</option>
                <option value="Slow">Slow is fine (prioritize accuracy)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="open_source">4. Do you need it open source?</label>
            <select name="open_source" id="open_source" required>
                <option value="">-- Select Option --</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
                <option value="Any">Doesn't matter</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Suggest Models</button>
        </div>

    </form>
</div>

<?php include '../includes/footer.php'; ?>
