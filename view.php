
<?php
$stmt = $pdo->prepare('SELECT user_id, first_name, last_name, email, headline, summary FROM profile
    WHERE profile_id = :profile_id');
$stmt->execute(array( ':profile_id' => $_GET['profile_id']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<html>
<title>Wenkai Login Page 76a67a02 </title>
<h1>Profile information </h1>
<p>First name : <?= first_name ?><p>

</html>