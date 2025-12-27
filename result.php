<?php
session_start();
include 'db.php';

if (!isset($_SESSION['questions']) || !isset($_SESSION['student'])) {
    echo "No quiz data found. Please start again.";
    exit;
}
$questions = $_SESSION['questions'];
$student   = $_SESSION['student'];

$totalQuestions = count($questions);
$score = 0;
$wrongAnswers = [];

// Evaluate answers
foreach ($questions as $i => $q) {
    $userAnswer = $_POST["q$i"] ?? '';
    if ($userAnswer === $q['answer']) {
        $score++;
    } else {
        $wrongAnswers[] = [
            'question' => $q['q'],
            'your' => $userAnswer ?: 'Not Answered',
            'correct' => $q['answer']
        ];
    }
}

$percentage = ($score / $totalQuestions) * 100;

// Save result into database
$stmt = $conn->prepare("INSERT INTO results (name, course, division, roll, score, total, percentage) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "sssiidi",
    $student['name'],
    $student['course'],
    $student['div'],
    $student['roll'],
    $score,
    $totalQuestions,
    $percentage
);
$stmt->execute();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f0f8ff; margin:0; padding:20px; }
        .result { max-width:900px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.2); }
        h2 { color:#1976D2; text-align:center; margin-bottom:20px; }
        .summary { text-align:center; font-size:18px; margin-bottom:20px; }
        .wrong { margin:15px 0; padding:12px; background:#ffecec; border:1px solid #f5c2c2; border-radius:8px; }
        .wrong p { margin:5px 0; }
        .btn { display:inline-block; background:#2196F3; color:#fff; padding:10px 20px; text-decoration:none; border-radius:6px; margin-top:20px; }
        .btn:hover { background:#1976D2; }
        .actions { text-align:center; margin-top:20px; }
    </style>
</head>
<body>
<div class="result">
    <h2>Quiz Result</h2>
    <div class="summary">
        <p><b>Name:</b> <?= htmlspecialchars($student['name']) ?> | <b>Roll:</b> <?= htmlspecialchars($student['roll']) ?></p>
        <p><b>Score:</b> <?= $score ?>/<?= $totalQuestions ?></p>
        <p><b>Percentage:</b> <?= number_format($percentage,2) ?>%</p>
    </div>

    <?php if ($wrongAnswers): ?>
        <h3>Wrong Answers:</h3>
        <?php foreach ($wrongAnswers as $w): ?>
            <div class="wrong">
                <p><b>Q:</b> <?= htmlspecialchars($w['question']) ?></p>
                <p><b>Your Answer:</b> <?= htmlspecialchars($w['your']) ?></p>
                <p><b>Correct Answer:</b> <?= htmlspecialchars($w['correct']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; color:green; font-weight:bold;">🎉 All answers correct!</p>
    <?php endif; ?>

    <div class="actions">
        <a href="info.php" class="btn">Take Again</a>
        <a href="allresult.php" class="btn">View All Results</a>
    </div>
</div>
</body>
</html>
