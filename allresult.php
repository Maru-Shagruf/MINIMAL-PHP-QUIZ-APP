<?php
require "db.php";
$res = $conn->query("SELECT * FROM results ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Results</title>
    <style>
        body { font-family: Arial; background:#f0f8ff; padding:20px; }
        h2 { text-align:center; color:#1976D2; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th,td { border:1px solid #ccc; padding:10px; text-align:center; }
        th { background:#2196F3; color:white; }
        tr:nth-child(even){background:#f9f9f9;}
        button { margin-top:20px; padding:10px 20px; background:#2196F3; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#1976D2; }
    </style>
</head>
<body>
    <h2>All Students Results</h2>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Course</th><th>Division</th><th>Roll No</th><th>Score</th><th>Total</th><th>Percentage</th>
        </tr>
        <?php while($row=$res->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['division']) ?></td>
            <td><?= htmlspecialchars($row['roll']) ?></td>
            <td><?= $row['score'] ?></td>
            <td><?= $row['total'] ?></td>
            <td><?= $row['percentage'] ?>%</td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div style="text-align:center;">
        <button onclick="window.location.href='info.php'">Back to Info</button>
    </div>
</body>
</html>
<?php $conn->close(); ?>
