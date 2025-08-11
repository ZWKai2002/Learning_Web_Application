<head>
...
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap-theme.min.css" integrity="sha384-fLW2N01lMqjakBkx3l/M9EahuwpSfeNvV63J5ezn3uZzapT0u7EYsXMjQV+0En5r" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.2.1.js" integrity="sha256-DZAnKJ/6XZ9si04Hgrsxu/8s717jcIzLy3oi35EouyE=" crossorigin="anonymous"></script>
...
</head>
<?php
require_once "pdo.php";
require_once "util.php";
session_start();
if ( ! isset($_SESSION['name']) ) {
  die('Not logged in');
}
$stmt = $pdo->prepare('SELECT * FROM profile WHERE profile_id = :prof AND user_id = :uid');
$stmt->execute(array(':prof'=>$_REQUEST['profile'],':uid'=> $_SESSION['user_id']));
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
if ($profile === false){
  $_SESSION['error'] = "Could not load profile";
  header('Location:index.php');
  return;
}

if ( isset ($_POST['save']) &&isset($_POST['first_name']) && isset($_POST['last_name'])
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
    $stmt = $pdo->prepare('DELETE FROM position
        WHERE  profile_id = :pid');
    $stmt->execute(array(':pid'=>$_REQUEST['profile']));
    $rank = 1;
        for ($i=1;$i<=9;$i++){
          if (! isset($_POST['year'.$i])) continue;
          if (! isset($_POST['desc'.$i])) continue;
          $year= $_POST['year'.$i];
          $desc= $_POST['desc'.$i];
          $stmt = $pdo->prepare('INSERT INTO Position
          (profile_id,rank,year,description) VALUES (:pid, :rank, :year, :desc)');
          $stmt->execute(array(
              ':pid'=> $_REQUEST['profile'],
              ':rank'=> $rank,
              ':year'=> $year,
              ':desc'=> $desc
          ));
          $rank++;
    }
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
$positions = loadPos($pdo,$_REQUEST['profile']);
$fn = htmlentities($row['first_name']);
$ln = htmlentities($row['last_name']);
$em = htmlentities($row['email']);
$hl = htmlentities($row['headline']);
$sm = htmlentities($row['summary']);
$profile = $row['profile_id'];
?>
<title>Wenkai Login Page 76a67a02 </title>
<h1>Editing Profile for <?= $_SESSION['name'] ?></h1>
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
<?php
$pos = 0;
echo('<p>Position: <input type = "submit" id="addPos" value= "+">'."\n");
echo('<div id="position_fields">'."\n");
foreach($positions as $position){
  $pos++;
  echo('<div id= "position'.$pos.'">'."\n");
  echo('<p>Year:<input type= "text" name= "year'.$pos.'"');
  echo(' value = "'.$position['year'].'"/>'."\n");
  echo('<input type="button" value= "-" ');
  echo('onclick="$(\'position'.$pos.'\').remove();return false;">'."\n");
  echo("</p>\n");
  echo('<textarea name = "desc'.$pos.'" rows="8" cols = "80">'."\n");
  echo(htmlentities($position['description'])."\n");
  echo("\n</textarea>\n</div>\n");
}
echo("</div></p>\n");
?>
<script>
countPos = 0;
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
</script>
<p><input type="submit" value="Save" name="save"/>
<a href="index.php">Cancel</a></p>
</form>
