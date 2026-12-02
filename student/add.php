<!-- here we add student info to database -->

<?php  


 include_once "../Connect.php";


if (isset($_POST['first_name']))


    {
        $objConnect=new Connect();
    

if ($objConnect->insert($_POST,'student_info')) {

//مطلوب تسجيل كوكيز لمعرفه اخر طالب تم اضافته و يتم عرض بيانات هذا الطالب فى ال homepage

setcookie('laststudent',$_POST['first_name'],time()+(86400*7),'/');




    // الانتقال الى صفحه جدول التلاميذ ومعاها باراميتر add=success
    header('Location: /school_managment/student/index.php?add=success');
    exit;
} 


else {
    print "<div class='alert alert-danger'>no student added</div>";
}
    }
    





include_once "../header.php";



?>









<div class="row">

<div class="col-3"> </div>
<div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text"  name='first_name' class="form-control" >
    <div  class="form-text">add your first name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text"  name='last_name' class="form-control" >
  </div>





  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="text"  name='email' class="form-control" >
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Age</label>
    <input type="number"  name='age' class="form-control" >
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
   <input type="hidden" value="<?=$_SESSION['id'] ?>" name= "user_id">

  <button type="submit" class="btn btn-primary">Submit</button>  
</form>

</div>
</div>


<!-- container closure -->
<?php
include_once "../footer.php";