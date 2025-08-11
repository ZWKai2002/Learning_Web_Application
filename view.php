
<?php
require_once "pdo.php";
require_once "util.php";
$stmt = $pdo->prepare('SELECT user_id, first_name, last_name, email, headline, summary FROM profile
    WHERE profile_id = :profile_id');
$stmt->execute(array( ':profile_id' => $_GET['profile']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<html>
<title>Wenkai Login Page 76a67a02 </title>
<h1>Profile information </h1>
<p>First name : <?= $row['first_name'] ?><p>
<p>Last name : <?= $row['last_name'] ?><p>
<p>Email : <?= $row['email'] ?><p>
<p>Headline : <?= $row['headline'] ?><p>
<p>Summary : <?= $row['summary'] ?><p>
<?php
$positions = loadPos($pdo,$_REQUEST['profile']);
echo("<p>Position</p>");
    echo("<ul>");
    foreach($positions as $position){
        echo('<li>'.$position['year'].' : '.$position['description'] . '</li>');
    }
    echo('</ul>');
?>
<a href="index.php">Done</a>
</html>