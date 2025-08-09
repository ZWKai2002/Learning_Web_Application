<?php
require_once "pdo.php";
session_start();
if ( ! isset($_SESSION['name']) ) {
  die('Not logged in');
}

if ( isset($_POST['first_name']) && isset($_POST['last_name'])
     && isset($_POST['email']) && isset($_POST['headline']) && isset($_POST['summary'])) {

    // Data validation
    if ( strlen($_POST['first_name']) < 1 || strlen($_POST['email']) < 1 || strlen($_POST['last_name']) < 1 || strlen($_POST['headline']) <1 || strlen($_POST['summary'] < 1)) {
        $_SESSION['error'] = 'All fields are required';
        header("Location: edit.php?profile=".$_POST['profile_id']);
        return;
    }
    if (strpos($_POST['email'],"@") == false ){
        $_SESSION['error'] = "Email address must contain @";
        header("Location: edit.php?profile=".$_POST['profile_id']);
        return;
    }

    // if ( is_numeric($_POST['headline']) === false || is_numeric($_POST['email']=== false)) {
    //     $_SESSION['error'] = 'Bad data';
    //     header("Location: edit.php?profile=".$_POST['profile']);
    //     return;
    // }

    $sql = "UPDATE profile SET first_name = :first_name,
            last_name = :last_name, email = :email, headline = :headline , summary = :summary
            WHERE profile_id = :profile_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        ':first_name' => $_POST['first_name'],
        ':last_name' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':headline' =>$_POST['headline'],
        ':summary'=>$_POST['summary'],
        ':profile_id' => $_POST['profile_id']));
    $_SESSION['success'] = 'Record edited';
    header( 'Location: index.php' ) ;
    return;
}

// Guardian: first_name sure that profile is present
if ( ! isset($_GET['profile']) ) {
  $_SESSION['error'] = "Missing profile";
  header('Location: index.php');
  return;
}

$stmt = $pdo->prepare("SELECT * FROM profile where profile_id = :xyz");
$stmt->execute(array(":xyz" => $_GET['profile']));
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ( $row === false ) {
    $_SESSION['error'] = 'Bad value for profile';
    header( 'Location: index.php' ) ;
    return;
}

// Flash pattern
if ( isset($_SESSION['error']) ) {
    echo '<p style="color:red">'.$_SESSION['error']."</p>\n";
    unset($_SESSION['error']);
}

$fn = htmlentities($row['first_name']);
$ln = htmlentities($row['last_name']);
$em = htmlentities($row['email']);
$hl = htmlentities($row['headline']);
$sm = htmlentities($row['summary']);
$profile = $row['profile_id'];
?>
<title>Wenkai Login Page 76a67a02 </title>
<h1>Adding Profile for <?= $_SESSION['name'] ?></h1>
<form method="post">
<p>First Name:
<input type="text" name="first_name" value="<?= $fn ?>" size = "60"></p>
<p>Last Name:
<input type="text" name="last_name" value="<?= $ln ?>" size = "60"></p>
<p>Email:
<input type="text" name="email" value="<?= $em ?>" size = "30"></p>
<p>Headline:<br/>
<input type="text" name="headline" value="<?= $hl ?>" size = "80"></p>
<p>Summary:<br/>
<input type="text" name="summary" value="<?= $hl ?>" rows = "8" cols = "80"></p>
<input type="hidden" name="profile_id" value="<?= $profile ?>">
<p><input type="submit" value="Save"/>
<a href="index.php">Cancel</a></p>
</form>
