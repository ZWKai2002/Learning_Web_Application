<head>
...
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap-theme.min.css" integrity="sha384-fLW2N01lMqjakBkx3l/M9EahuwpSfeNvV63J5ezn3uZzapT0u7EYsXMjQV+0En5r" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.2.1.js" integrity="sha256-DZAnKJ/6XZ9si04Hgrsxu/8s717jcIzLy3oi35EouyE=" crossorigin="anonymous"></script>
...
</head>
<?php
session_start();
require_once "pdo.php";
require_once "util.php";

if ( ! isset($_SESSION['name']) ) {
  die('Not logged in');
}
if ( isset($_POST['add']) ) {
    if (strlen($_POST['first_name']) < 1 || strlen($_POST['last_name']) < 1 || strlen($_POST['email']) < 1 || strlen($_POST['headline']) < 1 || strlen($_POST['summary'] < 1)){
        $_SESSION['error'] = "All fields are required";
        header("Location: add.php");
        return;
    }
    else if (strpos($_POST['email'],"@") == false ){
        $_SESSION['error'] = "Email address must contain (@)";
        header("Location: add.php");
        return;
    }
    $msg = validatePos();
    if (is_string($msg)){
        $_SESSION['error']=$msg;
        header("Location: add.php");
        return;
    }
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
    $profile_id = $pdo->lastInsertId();

    // insert the positon entries
    $rank = 1;
    for ($i=1;$i<=9;$i++){
        if (! isset($_POST['year'.$i])) continue;
        if (! isset($_POST['desc'.$i])) continue;
        $year= $_POST['year'.$i];
        $desc= $_POST['desc'.$i];
        $stmt = $pdo->prepare('INSERT INTO Position
        (profile_id,rank,year,description) VALUES (:pid, :rank, :year, :desc)');
        $stmt->execute(array(
            ':pid'=> $profile_id,
            ':rank'=> $rank,
            ':year'=> $year,
            ':desc'=> $desc
        ));
        $rank++;
    }
    $_SESSION['success'] = "Record added";
    header("Location: index.php");
    return;
    
}


if ( isset($_POST['cancel'] ) ) {
    // Redirect the browser to game.php
    header("Location: index.php");
    return;
}

?>
<html>
<title>Wenkai Login Page 76a67a02 </title>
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
<form method="post">
<p>First Name:
<input type="text" name="first_name" size = "60"></p>
<p>Last Name:
<input type="text" name="last_name" size = "60"></p>
<p>Email:
<input type="text" name="email" size = "30"></p>
<p>Headline:<br/>
<input type="text" name="headline" size = "80"></p>
<p>Summary:<br/>
<input type="text" name="summary" rows = "8" cols = "80"></p>
<p>Position:
<input type ="submit" id = "addPos" value="+">
<div id= "position_fields">
</div>
</p>
<input type="submit" value="Add" name = "add">
<input type="submit" name="cancel" value="Cancel">

</form>
<script>
countPos = 0;
$(document).ready(function(){
    window.console && console.log('Document ready called');
    $('#addPos').click(function(event){
        event.preventDefault();
        if(countPos >= 9 ){
            alert("Maximum of nine position entries exceeded");
            return;
        }
        countPos++;
        window.console && console.log("Adding position "+countPos);
        $('#position_fields').append(
            '<div id="position'+countPos+'"> \
            <p>Year: <input type="text" name="year'+countPos+'" value="" /> \
            <input type="button" value ="-" \
                onclick="$(\'#position'+countPos+'\').remove();return false;"></p> \
            <textarea name="desc'+countPos+'" rows = "8" cols = "80"></textarea>\
            </div>');
    });
});
</script>
</html>