<?php
session_start();
require_once "pdo.php";

if ( ! isset($_SESSION['name']) ) {
  die('Not logged in');
}
if ( isset($_POST['add']) ) {
    if (strlen($_POST['make']) < 1 || strlen($_POST['model']) < 1 || strlen($_POST['year']) < 1 || strlen($_POST['mileage']) < 1){
        $_SESSION['error'] = "All fields are required";
        header("Location: add.php");
        return;
    } else if (is_numeric($_POST['mileage']) && is_numeric($_POST['year'])){
        $stmt = $pdo->prepare('INSERT INTO Profile
            (user_id, first_name, last_name, email, headline, summary)
            VALUES ( :uid, :fn, :ln, :em, :he, :su)');

        $stmt->execute(array(
        ':uid' => $_SESSION['user_id'],
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary'])
        );
        $_SESSION['success'] = "Record added";
        header("Location: index.php");
        return;
    }
    else if (!(is_numeric($_POST['mileage']))){
        $_SESSION['error'] = "Mileage must be a integer";
        header("Location: add.php");
        return;
    }
    else if (!(is_numeric($_POST['year']))){
        $_SESSION['error'] = "Year must be a integer";
        header("Location: add.php");
        return;
    }
}


if ( isset($_POST['cancel'] ) ) {
    // Redirect the browser to game.php
    header("Location: view.php");
    return;
}

?>
<html>
<title>Wenkai Login Page cf4bd42f </title>
<form method="post">
<?php
echo"<h1>";
echo("Tracking Autos for ".$_SESSION['name']);
echo"</h1>";
if ( isset($_SESSION['error']) ) {
  echo('<p style="color: red;">'.htmlentities($_SESSION['error'])."</p>\n");
  unset($_SESSION['error']);
}
?>
<p>Make:
<input type="text" name="make" size="60"/></p>
<p>Model:
<input type="text" name="model"/></p>
<p>Year:
<input type="text" name="year"/></p>
<p>Mileage:
<input type="text" name="mileage"/></p>

<input type="submit" value="Add" name = "add">
<input type="submit" name="cancel" value="Cancel">

</form>
</html>