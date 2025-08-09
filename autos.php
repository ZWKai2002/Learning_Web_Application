
<?php 
require_once "pdo.php";
if ( ! isset($_GET['name']) || strlen($_GET['name']) < 1  ) {
    die('Name parameter missing');
}
if ( isset($_POST['logout'] ) ) {
    // Redirect the browser to game.php
    header("Location: index.php");
    return;
}
$failure = false;
if ( isset($_POST['add']) ) {
    if (strlen($_POST['make']) < 1){
        $failure = "Make is required";
    } else if (is_numeric($_POST['mileage']) && is_numeric($_POST['year'])){
        $failure = TRUE; 
        $stmt = $pdo->prepare('INSERT INTO autos
        (make, year, mileage) VALUES ( :mk, :yr, :mi)');
        $stmt->execute(array(
        ':mk' => $_POST['make'],
        ':yr' => $_POST['year'],
        ':mi' => $_POST['mileage'])
        );
    }
    else {
        $failure = "Mileage and year must be numeric";
    }
}



?>
<!DOCTYPE html>
<html>
<head>
<title>Wenkai Automobile Tracker cf4bd42f</title>

<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">

<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap-theme.min.css" integrity="sha384-fLW2N01lMqjakBkx3l/M9EahuwpSfeNvV63J5ezn3uZzapT0u7EYsXMjQV+0En5r" crossorigin="anonymous">

</head>
<body>
<div class="container">
<form method="post">
<?php
echo"<h1>";
echo("Tracking Autos for ".$_GET['name']);
echo"</h1>";
if ( $failure !== false ) {
    // Look closely at the use of single and double quotes
    if ($failure === True){
        $failure = "Records inserted";
        echo('<p style="color: green;">'.htmlentities($failure)."</p>\n");
    }else{
    echo('<p style="color: red;">'.htmlentities($failure)."</p>\n");
    }
}
?>
<p>Make:
<input type="text" name="make" size="60"/></p>
<p>Year:
<input type="text" name="year"/></p>
<p>Mileage:
<input type="text" name="mileage"/></p>
<input type="submit" value="Add" name = "add">
<input type="submit" name="logout" value="Logout">
</form>

<h2>Automobiles</h2>
<?php
$sql = "SELECT * FROM autos";
$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    
    echo("<ul><li>" .$row['year']." ".htmlentities($row['make'])." / ".$row['mileage']."</li></ul>");
}
?>

</div>
</html>