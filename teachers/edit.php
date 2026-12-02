<?php

include_once"../Connect.php";
$conct=new Connect();
$teacher=$conct->selectone('teachers',$_GET['id']);

if(isset($_POST['first_name'])) {
    $conct->update($_POST,'teachers',$teacher['id']);
    header('location:\school_managment\teachers\index.php?edit=success');
    exit;
}
include_once "../header.php";

// if(!isset($_SESSION['user_id']))
//   {
//     header('location:\school_managment\users\login.php');
//   }







?>
<!-- HTML form -->









<div class="row justify-content-center ">
<div class="col-6 bg-info">

<h1> Page edit teachers </h1>


</div>


</div>

<div class="row justify-content-center ">
    <div class="col-6 ">
        <div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">Fist Name</label>
    <input type="text" value="<?= $teacher['first_name']?>" name='first_name' class="form-control" >
    <div  class="form-text">add your name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Second Name</label>
    <input type="text" value="<?= $teacher['second_name']?>"name='second_name' class="form-control" >
  </div>
<div class="mb-3">
    <label class="form-label">email</label>
    <input type="email" value="<?= $teacher['email']?>"name='email' class="form-control" >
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
?>
