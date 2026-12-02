<?php
include_once"../Connect.php";
$conct=new Connect();
$user=$conct->selectone('users',$_GET['id']);
if(isset($_POST['user_name'])) {
    $conct->update($_POST,'users',$user['id']);
    header('location:\school_managment\users\index.php?edit=success');
    exit;
}



include_once "../header.php";



// if(!isset($_SESSION['userName']))
//   {
//     header('location:\school_managment\users\login.php');
//   }
?>

<!-- HTML form -->









<div class="row justify-content-center ">
<div class="col-6 bg-info">

<h1> Page edit user </h1>


</div>


</div>

<div class="row justify-content-center ">
    <div class="col-6 ">
        <div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">User Name</label>
    <input type="text" value="<?= $user['user_name']?>" name='user_name' class="form-control" >
    <div  class="form-text">add your user name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="text" value="<?= $user['email']?>"name='email' class="form-control" >
  </div>

    <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="password" value="<?= $user['password']?>"name='password' class="form-control" >
  </div>






  
  
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>  
</form>

</div>
</div>




</div>
</div>


<?php  
include_once "../footer.php";

