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


?>
<html>
<title>Wenkai Login Page cf4bd42f </title>
<body>
<?php
echo"<h1>";
echo("Welcome to the Automobiles Database");
echo"</h1>";
if (isset($_SESSION['name']) ) {

    echo"<h2>Automobiles</h2>";

    $sql = "SELECT * FROM autos";
    $stmt = $pdo->query($sql);
    if (($row=$stmt->fetch(PDO::FETCH_ASSOC)) !== false){
    echo('<table border="1">'."\n");
    echo"<tr><th>";
    echo("<b>Make</b>");
    echo"</th><th>";
    echo("<b>Model</b>");
    echo"</th><th>";
    echo("<b>Year</b>");
    echo"</th><th>";
    echo("<b>Mileage</b>");
    echo"</th><th>";
    echo("<b>Action</b>");
    echo"</th></tr>";
    echo"<tr><td>";
    echo(htmlentities($row['make']));
    echo"</td><td>";
    echo(htmlentities($row['model']));
    echo"</td><td>";
    echo(htmlentities($row['year']));
    echo"</td><td>";
    echo(htmlentities($row['mileage']));
    echo"</td><td>";
    echo('<a href="edit.php?autos_id='.$row['autos_id'].'">Edit </a>/ ');
    echo('<a href="delete.php?autos_id='.$row['autos_id'].'">Delete</a>');
    echo"</td></tr>\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        
        echo"<tr><td>";
        echo(htmlentities($row['make']));
        echo"</td><td>";
        echo(htmlentities($row['model']));
        echo"</td><td>";
        echo(htmlentities($row['year']));
        echo"</td><td>";
        echo(htmlentities($row['mileage']));
        echo"</td><td>";
        echo('<a href="edit.php?autos_id='.$row['autos_id'].'">Edit </a>/ ');
        echo('<a href="delete.php?autos_id='.$row['autos_id'].'">Delete</a>');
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

  ?>



<body>
<html>