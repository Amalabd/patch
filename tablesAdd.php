<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
ini_set('session.cookie_httponly', true);
include_once("pf.php");

session_start();
//if(empty($_SESSION['mail'])){ header("Location: log.php");exit;}


$user= $_SESSION['mail'];
$geb= $_SESSION['geb'];
$clas =mysqli_query($conn, "SELECT * FROM users WHERE email= '$user' ") ;
$clas_data = mysqli_fetch_assoc($clas);
$classs= $clas_data['class'];
$idd= $clas_data['id'];

if(empty($_SESSION['mail'])){
  header("Location: log.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <title>-- Add-To-Tables --</title>
</head>
<body>
  

<nav class="navbar navbar-expand-lg " style= "background-color:#EBEBEB ;">
  <div class="container-fluid">
    
    <h4 class='fw-bold'>  <img src="logo.png" alt="" > URZ UNIVERSITÄTSRECHENZENTRUM</h4>
    <div class="d-flex text-white">
      <a class="nav-link active text-dark fw-bold " > <?php echo $user; ?>  </a>
</div>

  </div>
</nav>
<nav class="navbar navbar-expand-lg" style= "background-color:black; ">
  <div class="container-fluid">
    <a class="navbar-brand text-white fw-bold" href= 'patchplan.php'>Patch-Plan</a>
    <span class=" collapse navbar-collapse text-white fw-bold"> Welcome to our offecial website</span>

    <!----------Button ---->
   

    

<div class="btn-group dropstart ">
  <button type="button" class="btn  dropdown-toggle" style="background-color:white;" data-bs-toggle="dropdown" aria-expanded="false">
  <i class="fa fa-bars" aria-hidden="true"></i>

  </button>
  <ul class="dropdown-menu dropdown-menu-dark">
  <?php 
    if($classs === 'a'){ 
   echo '<li>' . '<a class="dropdown-item" aria-current="page" href= "useredit.php" role="button" aria-pressed="true">Editing-Users</a>'.'</li>'.
    '<li>' .'<a class="dropdown-item" aria-current="page" href= "useradd.php" role="button" aria-pressed="true">Adding-Users</a>'.'</li>'. 
    '<li>' .'<a class="dropdown-item" aria-current="page" href= "tablesAdd.php" role="button" aria-pressed="true">Add-To-Table</a>'.'</li>'. 
    '<li>' .'<a class="dropdown-item" aria-current="page" href= "infoGeb.php" role="button" aria-pressed="true">Gebäude-Info</a>'.'</li>';
    }
    ?>
    <li><a href= <?php echo'password.php?id= " '.$idd.' " ' ?> role='button' aria-pressed='true' class="dropdown-item" aria-current="page">Password-Change</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class=" dropdown-item nav-link  text-white fw-bold "  aria-current="page" href= 'log.php?session_unset()' role='button' aria-pressed='true'>Log-out</a></li>
  </ul>
</div>

          
    

      
</div>
  </div>
</nav>


<!---------- ======== ------------->

<h3 class=" m-5 fw-bold" style= "color:#7A003F">Select Table</h3>

<div class="container m-2">
  <div class="m-3">
          <form action=" " method="post">
          <table class="table  " >
  <thead>
<tr style= 'background-color:#7A003F; color:white;'>
      <th scope="">Tables</th>
</tr>
  </thead>

  <tbody>
    <tr> 
      <td>
<select class="form-select " name="select" id="gebDropdown" >
  <option selected>Select</option>
  <option value="1">Gebäude</option>
  <option value="2">Raum</option>
  <option value="3">Schrank</option>
</select>
</td>
</tr>
    </tbody>
</table>
<input type= "submit" value= "Submit" name= "btn" class='btn btn-outline-success'>
</form>
</div> 
</div>


<?php
if(isset($_POST["btn"])){

$select=$_POST["select"];
if($select== 1){
    $qry = mysqli_query($conn, "SELECT  * FROM gebaude ");
    echo "<div class='container m-2'>";
  echo "<div class='m-3'>";
    echo "<table class='table table-bordered table-striped'>";
        echo "<tr style= 'background-color:#7A003F; color:white;'>";
       echo "<th>"."GebäudeID"."</th>"."<th>"."GebäudeName"."</th>"."<th>"."Komment"."</th>"."</tr>";
    while ($row =mysqli_fetch_array($qry)) {
        echo "<tr>";
        echo "<td>" . $row['gid'] . "</td>";
        echo "<td>" . $row['gname'] . "</td>";
        echo "<td>" . $row['Comments'] . "</td>";
        echo "</tr>";
        
}echo "</table>";
echo "</div>";
echo "</div>";
    //Adding to Gebaude table//     
    
echo '<div class="container m-2">'.      
    '<div class="m-3">'.
    '<form action=" " method="post">'.
    '<table class="table" >'.
'<tr style= "background-color:#7A003F; color:white;">'.
'<th scope="col">'.''.'</th>'.
'<th scope="col">'.''.'</th>'.'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'GID :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="number" class=" form-control " name="gd" >'.'</td>'.
'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Gname :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="gnam" >'.'</td>'.
'</tr>' .

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Komment :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="comments" >'.'</td>'.
'</tr>' .
 "</table>"."<input type='submit' value='Add' name='ad' class='btn btn-outline-success'>"."</form>"
. "</div>". "</div>";

}
//Table --> Raum //
elseif ($select== 2) {

    $qry = mysqli_query($conn, "SELECT  * FROM raum ");
    echo "<div class='container m-2'>";
  echo "<div class='m-3'>";
    echo "<table class='table table-bordered table-striped'>";
        echo "<tr style= 'background-color:#7A003F; color:white;'>";
       echo "<th>"."RaumID"."</th>"."<th>"."RaumName"."</th>"."<th>"."GebäudeID"."</th>"."<th>"."Komment"."</th>";
    while ($row =mysqli_fetch_array($qry)) {
        echo "<tr>";
        echo "<td>" . $row['rid'] . "</td>";
        echo "<td>" . $row['rname'] . "</td>";
        echo "<td>" . $row['gid'] . "</td>";
        echo "<td>" . $row['Comments'] . "</td>";
        echo "</tr>";
        
}echo "</table>";
echo "</div>";
echo "</div>";

//Adding to Raum table//     
    
echo '<div class="container m-2">'.      
    '<div class="m-3">'.
    '<form action=" " method="post">'.
    '<table class="table" >'.
'<tr style= "background-color:#7A003F; color:white;">'.
'<th scope="col">'.''.'</th>'.
'<th scope="col">'.''.'</th>'.'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Raum-ID :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="number" class=" form-control " name="rd" >'.'</td>'.
'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Raum-name :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="rnam" >'.'</td>'.
'</tr>' .

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Gebäude :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="gnam" >'.'</td>'.
'</tr>' .

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Komment :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="comments" >'.'</td>'.
'</tr>' .
 "</table>"."<input type='submit' value='Add' name='ad2' class='btn btn-outline-success'>"."</form>"
. "</div>". "</div>";
}

// Table --> Schrank //
elseif ($select== 3) {

    $qry = mysqli_query($conn, "SELECT  * FROM schrank ");
    echo "<div class='container m-2'>";
  echo "<div class='m-3'>";
    echo "<table class='table table-bordered table-striped'>";
        echo "<tr style= 'background-color:#7A003F; color:white;'>";
       echo "<th>"."SchrankID"."</th>"."<th>"."Schrank"."</th>"."<th>"."RaumID"."</th>"."<th>"."Komment"."</th>"."</tr>";
    while ($row =mysqli_fetch_array($qry)) {
        echo "<tr>";
        echo "<td>" . $row['sid'] . "</td>";
        echo "<td>" . $row['sname'] . "</td>";
        echo "<td>" . $row['rid'] . "</td>";
        echo "<td>" . $row['Comments'] . "</td>";
        echo "</tr>";
        
}echo "</table>";

echo "</div>";
echo "</div>";

//Adding to Schrank table//     
    
echo '<div class="container m-2">'.      
    '<div class="m-3">'.
    '<form action=" " method="post">'.
    '<table class="table" >'.
'<tr style= "background-color:#7A003F; color:white;">'.
'<th scope="col">'.''.'</th>'.
'<th scope="col">'.''.'</th>'.'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Schrank-ID :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="number" class=" form-control " name="sd" >'.'</td>'.
'</tr>'.

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Schrank-name :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="snam" >'.'</td>'.
'</tr>' .

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Raum :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="rnam" >'.'</td>'.
'</tr>' .

'<tr>'.
'<td>'.'<label>'.'<h5 class="m-3">'.'Komment :'.'</h5>'. '</label>'.'</td>'.
'<td>'.'<input type="text" class="form-control " name="comments" >'.'</td>'.
'</tr>' .
 "</table>"."<input type='submit' value='Add' name='ad3' class='btn btn-outline-success'>"."</form>"
. "</div>". "</div>";
}

}

// adding function for Gebaude
if(isset($_POST['ad'])){
  $gID = $_POST['gd'];
  $gname = $_POST['gnam'];
  $gkomment = $_POST['comments'];
    $qry2 = mysqli_query($conn, "INSERT INTO gebaude (gid, gname, Comments) VALUES ('$gID','$gname', '$gkomment') ");
    if ($qry2) {
        echo "<h5 class='m-5 text-success'>New record has been added successfully !</h5>";
     } else {
      echo "Not added!! ";
   }

  }
  // adding function for Raum
  if(isset($_POST['ad2'])){
    $rID = $_POST['rd'];
    $rname = $_POST['rnam'];
    $gnam = $_POST['gnam'];
    $gkomment = $_POST['comments'];
      $qry3 = mysqli_query($conn, "INSERT INTO raum (rid, rname, gid,Comments) VALUES ('$rID','$rname', '$gnam','$gkomment') ");
      if ($qry3) {
          echo "<h5 class='m-5 text-success'>New record has been added successfully !</h5>";
       } else {
        echo "Not added!! ";
     }
  
    }
    // adding function for Schrank
  if(isset($_POST['ad3'])){
    $sID = $_POST['sd'];
    $sname = $_POST['snam'];
    $rnam = $_POST['rnam'];
    $gkomment = $_POST['comments'];
      $qry4 = mysqli_query($conn, "INSERT INTO schrank (sid, sname, rid,Comments) VALUES ('$sID','$sname', '$rnam','$gkomment') ");
      if ($qry4) {
          echo "<h5 class='m-5 text-success'>New record has been added successfully !</h5>";
       } else {
        echo "Not added!! ";
     }
  
    }


?>