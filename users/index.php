<?php
include_once"../Connect.php";
$connect=new Connect();
if(isset($_POST['id']))
{
    if($connect->delete('users',$_POST['id']))
        {
            header('location:\school_managment\users\index.php?delete=success');
            print"you delete record";
        }
}


$userdata=$connect->select("users");


include_once "../header.php";
?>




<div class="row justify-content-center">

<div class="col-6 bg-info">
    <h1>welcome to user show</h1>

</div>
</div>


<div class="row justify-content-center mt-5">
    <div class="col-8">
    <a  class ="btn btn-success" href="\school_managment\users\add.php">Add new users</a>
    
<?php
 // تشوفي كل حاجة موجودة في الـ GET
if(isset($_GET['add']) && $_GET['add']=="success")
{
    print"<div class='alert alert-success'>you add user succesfully</div>";
}

if(isset($_GET['delete']) && $_GET['delete']=="success")
    {
        print "<div class='alert alert-danger'>you deleted your user</div>";
    }
if(isset($_GET['edit']) && $_GET['edit']=="success"){
    print "<div class='alert alert-info'>you update your user</div>";
}
?>



    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">user_name</th>
      <th scope="col">email</th>
      <th scope="col">Delete</th>
      <th scope="col">Edit</th>
    </tr>
  </thead>
  <tbody>
    
    <?php   foreach($userdata as $key=>$value)
        {?>

     <tr>
      <th scope="row"><?= $key+1 ?></th>
      <td><?=$value['user_name']?></td>
     
      <td><?=$value['email']?></td>
      
      <td>

      <form method="POST"onsubmit="return confirm('Are you sure you want to delete user')">
      <input type="hidden" name="id"value="<?= $value['id']?>">
      <input type="submit"class="btn btn-danger"value="Delete">
      </form>


      </td>


      <td>
        <a class="btn btn-info" href="/school_managment/users/edit.php?id=<?= $value['id']?>">Edit</a>
      </td>
    </tr> 

       <?php } ?>
    
    
    </tbody>
</table>

    


</div>
</div>






<?php
include_once "../footer.php";