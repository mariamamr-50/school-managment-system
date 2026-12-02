<?php

include_once"../Connect.php";
$conct=new Connect();
$classroom=$conct->selectone('classroom',$_GET['id']);

if(isset($_POST['class_name'])) {
    $conct->update($_POST,'classroom',$classroom['id']);
    header('location:\school_managment\classroom\index.php?edit=success');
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

<h1> Page edit classroom </h1>


</div>


</div>

<div class="row justify-content-center ">
    <div class="col-6 ">
        <div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">Classroom Name</label>
    <input type="text" value="<?= $classroom['class_name']?>" name='class_name' class="form-control" >
    <div  class="form-text">add class name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Capacity</label>
    <input type="text" value="<?= $classroom['capacity']?>"name='capacity' class="form-control" >
  </div>
<div class="mb-3">
    <label class="form-label">Subject</label>
    <input type="text" value="<?= $classroom['subject']?>"name='subject' class="form-control" >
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
