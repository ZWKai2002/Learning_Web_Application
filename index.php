<?php
session_start();
require_once "pdo.php";
if ( isset($_SESSION['success']) ) {
  echo('<p style="color: green;">'.htmlentities($_SESSION['success'])."</p>\n");
  unset($_SESSION['success']);
}
if ( isset($_SESSION['error']) ) {
  echo('<p style="color: green;">'.htmlentities($_SESSION['error'])."</p>\n");
  unset($_SESSION['error']);
}
// if ( !isset($_SESSION['name'])){
//   header("Location: login.php");
//   return;
// }

?>
<html>
<title>Wenkai Login Page 76a67a02 </title>
<body>
<?php
echo"<h1>";
echo("Welcome to the Automobiles Database");
echo"</h1>";
if (isset($_SESSION['name']) ) {

    echo"<h2>Automobiles</h2>";

    $sql = "SELECT * FROM profile";
    $stmt = $pdo->query($sql);
    if (($row=$stmt->fetch(PDO::FETCH_ASSOC)) !== false){
    echo('<table border="1">'."\n");
    echo"<tr><th>";
    echo("<b>Name</b>");
    echo"</th><th>";
    echo("<b>Headline</b>");
    echo"</th><th>";
    echo("<b>Action</b>");
    echo"</th></tr>";
    echo"<tr><td>";
    echo('<a href="view.php?profile='.$row['profile_id'].'">'.htmlentities($row['first_name']). " " . htmlentities($row['last_name']). '</a>');
    echo"</td><td>";
    echo(htmlentities($row['headline']));
    echo"</td><td>";
    echo('<a href="edit.php?profile='.$row['profile_id'].'">Edit </a>/ ');
    echo('<a href="delete.php?profile='.$row['profile_id'].'">Delete</a>');
    echo"</td></tr>\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        
      echo"<tr><td>";
      echo('<a href="view.php?profile='.$row['profile_id'].'">'.htmlentities($row['first_name']). " " . htmlentities($row['last_name']). '</a>');
      echo"</td><td>";
      echo(htmlentities($row['headline']));
      echo"</td><td>";
      echo('<a href="edit.php?profile='.$row['profile_id'].'">Edit </a>/ ');
      echo('<a href="delete.php?profile='.$row['profile_id'].'">Delete</a>');
      echo"</td></tr>\n";
        
    }
    echo("</table>");
    }else{
    echo("<b>No rows found</b>");
    }
    echo("<p><a href='add.php'>Add New Entry</a></p>
    <p><a href='logout.php'>Logout</a></p>");
}else {
    echo("<p><a href = 'login.php'>Please log in<a></p>");
}
echo("<p><a href = 'view.php'>Detailed View<a></p>");
  ?>



<body>
<html>