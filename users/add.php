<!-- here we add student info to database -->

<?php  

 include_once "../Connect.php";


if (isset($_POST['user_name']))


    {
        $objConnect=new Connect();
    

if ($objConnect->insert($_POST,'users')) {
    // الانتقال الى صفحه جدول المستخدمين ومعاها باراميتر add=success
    header('Location: /school_managment/users/index.php?add=success');
    exit;
} else {
    print "<div class='alert alert-danger'>no user added</div>";
}
    }
    
include_once "../header.php";



?>

<div class="alert alert-success">page add user
</div>








    

 <div class="row">
 <div class="col-3"> </div>
<div class="col-6">

<form method="POST">
  <div class="mb-3">
    <label class="form-label">User-Name</label>
    <input type="text"  name='user_name' class="form-control" >
    <div  class="form-text">add your user name.</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email"  name='email' class="form-control" >
  </div>





  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password"  name='password' class="form-control" >
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  


  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>  
</form>

</div>
</div>

     <!-- } else {

header('location:\school_managment\users\login.php');

    }  -->










<!-- container closure -->
<?php
include_once "../footer.php";