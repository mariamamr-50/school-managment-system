<?php
include_once"../Connect.php";
$conct=new Connect();
$student=$conct->selectone('student_info',$_GET['id']);
if(isset($_POST['first_name'])) {
    $conct->update($_POST,'student_info',$student['id']);
    header('location:\school_managment\student\index.php?edit=success');
    exit;
}



include_once "../header.php";



if(!isset($_SESSION['userName']))
  {
    header('location:\school_managment\users\login.php');
  }
?>
<!-- HTML form -->









<div class="row justify-content-center ">
<div class="col-6 bg-info">

<h1> Page edit student </h1>


</div>


</div>

<div class="row justify-content-center ">
    <div class="col-6 ">
        <div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text" value="<?= $student['first_name']?>" name='first_name' class="form-control" >
    <div  class="form-text">add your first name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text" value="<?= $student['last_name']?>"name='last_name' class="form-control" >
  </div>






  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="text" value="<?= $student['email']?>" name='email' class="form-control" >
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Age</label>
    <input type="number" value="<?= $student['age']?>" name='age' class="form-control" >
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

