<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
ini_set('session.cookie_httponly', true);
include_once("pf.php");
session_start();
//if(empty($_SESSION['mail'])){ header("Location: log.php");exit;}


$user= $_SESSION['mail'];
$clas =mysqli_query($conn, "SELECT * FROM users WHERE email= '$user' ") ;
$clas_data = mysqli_fetch_assoc($clas);
$classs= $clas_data['class'];
$idd= $clas_data['id'];

if(empty($_SESSION['mail'])){
  header("Location: log.php");
  exit;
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
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <title>-- Gebäude-info --</title>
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
    <li><a href= <?php echo'password.php?id= " '.$idd.' " '?> role='button' aria-pressed='true' class="dropdown-item" aria-current="page">Password-Change</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class=" dropdown-item nav-link  text-white fw-bold "  aria-current="page" href= 'log.php?session_unset()' role='button' aria-pressed='true'>Log-out</a></li>
  </ul>
</div>

          
    

      
</div>
  </div>
</nav>

<!--------------->

<h3 class=" m-5 fw-bold" style= "color:#7A003F">Search Gebäude:</h3>

<div class="container m-2">
  <div class="m-3">
          <form action=" " method="post">
          <table class="table  " >
  <thead>
    <tr style= 'background-color:#7A003F; color:white;'>
     
      <th scope="">Gebäude</th>
      <th scope="">Raum</th>
      <th scope="">Schrank</th>

    </tr>
  </thead>
  <tbody>
    <tr> 
      <td><select class="form-select " name="geb" id="gebDropdown" >
  <option selected>Select</option>
  <option value="1">Gebäude-2</option>
  <option value="2">Gebäude-4</option>
  <option value="3">Gebäude-5</option>
</select></td>
<td><select class="form-select " name="raum" id="raumDropdown">
  <option selected>Select</option>

</select></td>
<td><select class="form-select " name="schrank"  id="schrankDropdown" >
  <option selected>Select</option>

</select></td>


    </tr>
    </tbody>
</table>
<input type= "submit" value= "Show" name= "btn" class='btn btn-outline-success'>
<a type= "submit" name= "btnData" class='btn btn-outline-success' href= 'dataAdd.php'  role='button' aria-pressed='true'>Add new Data</a>
<a type= "submit" name= "btnData" class='btn btn-outline-success' href= 'tablesAdd.php'  role='button' aria-pressed='true'>Add To Tables</a>


</div> </form>
 </div>

 

<script>
const gebDropdown = document.getElementById("gebDropdown");
const raumDropdown = document.getElementById("raumDropdown");
const schrankDropdown = document.getElementById("schrankDropdown");

gebDropdown.addEventListener("change", updateRaumOptions);
raumDropdown.addEventListener("change", updateSchrankOptions);

function updateRaumOptions() {
  const gebValue = gebDropdown.value;
  if (gebValue === "1") {
    raumDropdown.innerHTML = `
    <option >Select</option>
      <option value="1">k040</option>
      <option value="2">317</option>
    `;
  } else if (gebValue === "2") {
    raumDropdown.innerHTML = `
    <option >Select</option>
      <option value="3">216</option>
    `;
  } else if (gebValue === "3") {
    raumDropdown.innerHTML = `
    <option >Select</option>
      <option value="4">025</option>
    `;
  } else {
    raumDropdown.innerHTML = `<option>Select</option>`;
  }
  schrankDropdown.innerHTML = `<option>Select</option>`;
}

function updateSchrankOptions() {
  const raumValue = raumDropdown.value;
  if (raumValue === "1") {
    schrankDropdown.innerHTML = `
    <option>Select</option>
      <option value="1">1</option>
    `;
  } else if (raumValue === "2") {
    schrankDropdown.innerHTML = `
    <option>Select</option>
      <option value="2">2</option>
     
    `;
  }else if (raumValue === "3") {
    schrankDropdown.innerHTML = `
    <option>Select</option>
      <option value="3">3</option>
      <option value="4">4</option>
     
    `;
  }else if (raumValue === "4") {
    schrankDropdown.innerHTML = `
    <option>Select</option>
      <option value="5">7</option>
     
    `;

  } else {
    schrankDropdown.innerHTML = `<option>Select</option>`;
  }
}
</script>

<?php
if (isset($_POST["btn"])) {
  $geb= $_POST['geb'];
  $raum= $_POST['raum'];
  $schrank= $_POST['schrank'];
  $_SESSION ['geb']= $geb;
  
  $qry= mysqli_query($conn, "SELECT  DISTINCT(koordinate_2)FROM patchfelder1");
$qry2= mysqli_query($conn, "SELECT * FROM patchfelder1 ORDER BY patch_id");

$res= mysqli_fetch_all($qry2, MYSQLI_ASSOC);


     echo "<table class='table table-bordered table-striped'>";
     
       // Adding the first row for the horizontal headings
       echo "<tr style= 'background-color:#7A003F; color:white;'>";
       echo "<th></th>";
       // ========= Columns ======
for ($i = 1; $i <=24; $i++) {
       
         echo "<th>" . $i. "</th>";
       }
      
       echo "</tr>";
       
//============Rows =========
         echo "<tr>"; 
// ============= Cells =======
$cells= 0;
foreach($res as $rr){
 
  $cells++;
  
if($cells === 25){
  
  echo  "<tr></tr>"; $cells=1;}
  
  if($cells === 1){
    $row= mysqli_fetch_array($qry);
 
    echo  "<td>". $rr['koordinate_2']. "</td>"; 
    
  }
 
$id =$rr ['patch_id'];
$stmt=mysqli_prepare($conn, "SELECT raum_nutzer ,vlan,geraete_ip,port, belegt, gepatcht FROM patchfelder1 
  JOIN gebaude ON patchfelder1.gebid=gebaude.gid JOIN raum ON raum.rid=patchfelder1.rid 
  JOIN schrank ON schrank.sid=patchfelder1.sid WHERE gebid=? AND patchfelder1.rid = ?  AND patchfelder1.sid =?  AND patch_id = ? ");
  if ($stmt === false) {
    die('Error in preparing the statement: ' . mysqli_error($conn));
}


          mysqli_stmt_bind_param($stmt, "iiii",  $geb, $raum, $schrank,$id );
          mysqli_stmt_execute($stmt);
          mysqli_stmt_bind_result($stmt,$raum_nutzer,$vlan,$geraete_ip,$port,$belegt,$gepatcht);

         
 if($classs === 'a' || $classs === 'b' ){         

echo "<td> <a href= 'ediit.php?patch_id=".$id."' role='button' aria-pressed='true' style='text-decoration:none; color:black;'>";}else{echo "<td>";}
  


 



          while(mysqli_stmt_fetch($stmt)){
           
            if (is_null($raum_nutzer) && is_null($vlan) && is_null($geraete_ip) && is_null($port) && is_null($gepatcht)) {
            continue;}
            else{
       
        echo ""   ;  
              echo  "<br> <span class='text-primary'></span> ". "1: ". htmlspecialchars($raum_nutzer). "<br>" . " 2 : " .htmlspecialchars($vlan).
              "<br>" . "3 : " .htmlspecialchars($geraete_ip).
              "<br>"."4 : " .htmlspecialchars($port). "<br>".
              "5 : " .(($belegt == 0)? '<span class="text-danger"><i class="fa fa-plug" aria-hidden="true"></i>
              </span>' : '<span class="text-success"><i class="fa fa-plug" aria-hidden="true"></i>
              </span>').
               "<br>"."6 : " .(($gepatcht  == 0) ? '<span class="text-danger"><i class="fa fa-circle" aria-hidden="true"></i>
               </span>' : '<span class="text-success"><i class="fa fa-circle" aria-hidden="true"></i>
               </span>'). "<br>"."<br>";
       }
      
          }
       
       
    
              
          
          

        
          


echo "</td>";

    echo "</a></td>";

}     
       echo '</tr>';
     
       echo "</table>";

      
          mysqli_close($conn);
       
}
?>