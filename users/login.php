<?php


include_once "../Connect.php";
include_once "../header.php";
$conect=new Connect();
if(isset($_POST['user_name']))
{
   $user=$conect->login($_POST['user_name'],$_POST['password']);
   if(count($user)>0)
      {
       $_SESSION['userName']=$user['user_name'];
       $_SESSION['id'] = $user['id'];
       header('location:\school_managment\home.php');
       exit;
     }
      else
        {
            print"try again";
        }


}



?>



<div class="row justify-content-center">

<div class="col-6">

<h1>Login-form</h1>


<form action=""method="POST">

<div class="m-3">
    <label class="form-label">User name</label>
    <input type ="text" class="form-control"name="user_name">
</div>

<div class="m-3">
 <label class="form-label">Password</label>
 <input type ="password" class="form-control"name="password">
</div>
<div class="m-3">


<button type="submit"class="btn btn-primary">Login</button>


</div>


</form>
</div>
</div>


<?php

include_once "../footer.php";