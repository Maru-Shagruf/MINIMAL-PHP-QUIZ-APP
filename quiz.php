<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['student'] = [
        'name'   => $_POST['name'],
        'course' => $_POST['course'],
        'div'    => $_POST['div'],
        'roll'   => $_POST['roll']
    ];
}

// Questions (you can add as many as you like!)
$questions = [
    [ 'q'=>"Which symbol is used to start a variable in PHP?", 'options'=>['$', '#', '@', '&'], 'answer'=>'$' ],
    [ 'q'=>"Which function is used to output text in PHP?", 'options'=>['print()', 'echo()', 'printf()', 'All of the above'], 'answer'=>'All of the above' ],
    [ 'q'=>"Which tag is used to write PHP code?", 'options'=>['<php>', '<?php ?>', '<script>', '<? ?>'], 'answer'=>'<?php ?>' ],
    [ 'q'=>"Which of the following is a PHP superglobal?", 'options'=>['$_POST', '$_GET', '$_SERVER', 'All of the above'], 'answer'=>'All of the above' ],
    [ 'q'=>"What is the correct way to end a PHP statement?", 'options'=>[';', '.', 'end', 'exit'], 'answer'=>';' ],
    [ 'q'=>"Which function is used to include another PHP file?", 'options'=>['include()', 'require()', 'Both include() and require()', 'import()'], 'answer'=>'Both include() and require()' ],
    [ 'q'=>"Which PHP version introduced exceptions?", 'options'=>['PHP 4','PHP 5','PHP 7','PHP 8'], 'answer'=>'PHP 5' ],
    [ 'q'=>"Which function returns string length?", 'options'=>['length()','strlen()','count()','size()'], 'answer'=>'strlen()' ],
    [ 'q'=>"How to connect PHP with MySQL?", 'options'=>['mysqli_connect()','mysql_connect()','pdo_connect()','All of the above'], 'answer'=>'All of the above' ],
    [ 'q'=>"What does isset() do?", 'options'=>['Checks if set and not NULL','Checks empty','Deletes variable','Initializes variable'], 'answer'=>'Checks if set and not NULL' ],
    [ 'q'=>"Function to get current date?", 'options'=>['date()','time()','getdate()','now()'], 'answer'=>'date()' ],
    [ 'q'=>"Function to count array elements?", 'options'=>['size()','count()','length()','sizeof()'], 'answer'=>'count()' ],
    [ 'q'=>"Default extension of PHP file?", 'options'=>['.ph','.php','.html','.phtml'], 'answer'=>'.php' ],
    [ 'q'=>"Function to destroy session?", 'options'=>['end_session()','session_destroy()','unset_session()','destroy()'], 'answer'=>'session_destroy()' ],
    [ 'q'=>"Function to read file into string?", 'options'=>['fopen()','file_get_contents()','readfile()','fread()'], 'answer'=>'file_get_contents()' ],
    [ 'q'=>"Correct way to comment?", 'options'=>['//','/* */','#','All of the above'], 'answer'=>'All of the above' ],
    [ 'q'=>"Function to sanitize input?", 'options'=>['htmlspecialchars()','sanitize()','stripslashes()','clean_input()'], 'answer'=>'htmlspecialchars()' ],
    [ 'q'=>"Operator to compare value and type?", 'options'=>['==','=','===','!=='], 'answer'=>'===' ],
    [ 'q'=>"Which company created PHP?", 'options'=>['Rasmus Lerdorf','IBM','Oracle','Google'], 'answer'=>'Rasmus Lerdorf' ],
    [ 'q'=>"What does PHP stand for?", 'options'=>['Personal Home Page','Preprocessor Hypertext','Private Host Page','None'], 'answer'=>'Preprocessor Hypertext' ],
];

// Save in session so result.php can access
$_SESSION['questions'] = $questions;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f0f8ff; margin:0; padding:20px; }
        .quiz { max-width:900px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.2); }
        h2 { color:#1976D2; text-align:center; margin-bottom:20px; }
        .qbox { margin:20px 0; padding:15px; border:1px solid #ddd; border-radius:8px; background:#fafafa; }
        .qbox p { font-weight:bold; }
        label { display:block; margin:8px 0; cursor:pointer; }
        input[type="radio"] { margin-right:8px; }
        button { background:#2196F3; color:white; padding:12px 25px; border:none; border-radius:6px; cursor:pointer; font-size:16px; display:block; margin:20px auto; }
        button:hover { background:#1976D2; }
    </style>
</head>
<body>
<div class="quiz">
    <h2>PHP Quiz</h2>
    <form action="result.php" method="post">
        <?php foreach($questions as $i=>$q): ?>
        <div class="qbox">
            <p>Q<?= $i+1 ?>. <?= htmlspecialchars($q['q']) ?></p>
            <?php foreach($q['options'] as $opt): ?>
                <label>
                    <input type="radio" name="q<?= $i ?>" value="<?= htmlspecialchars($opt) ?>">
                    <?= htmlspecialchars($opt) ?>
                </label>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
        <button type="submit">Submit Quiz</button>
    </form>
</div>
</body>
</html>
