<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Info</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f0f8ff; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { background:white; padding:30px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.2); width:350px; }
        h2 { text-align:center; color:#1976D2; }
        input, select { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:5px; }
        button { width:100%; padding:12px; border:none; border-radius:5px; cursor:pointer; margin-top:10px; }
        .start { background:#2196F3; color:white; }
        .all { background:#4CAF50; color:white; }
    </style>
</head>
<body>
<div class="box">
    <h2>Enter Student Info</h2>
    <form action="quiz.php" method="post">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="text" name="course" placeholder="Enter Course" required>
        <input type="text" name="div" placeholder="Enter Division" required>
        <input type="text" name="roll" placeholder="Enter Roll No" required>
        <button type="submit" class="start">Start Quiz</button>
    </form>
    <form action="allresult.php" method="get">
        <button type="submit" class="all">View All Results</button>
    </form>
</div>
</body>
</html>
