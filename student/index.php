
<?php
include_once"../Connect.php";
$connect=new Connect();
if(isset($_POST['id']))
{
    if($connect->delete('student_info',$_POST['id']))
        {
            print"you delete record";
        }
}




$studentdata=$connect->select("student_info");


include_once "../header.php";
?>




<div class="row justify-content-center">

<div class="col-6 bg-info">
    <h1>welcome to student show</h1>

</div>
</div>


<div class="row justify-content-center mt-5">
    <div class="col-8">
    <a  class ="btn btn-success" href="\school_managment\student\add.php">Add new student</a>
    
<?php
 // تشوفي كل حاجة موجودة في الـ GET
if(isset($_GET['add']) && $_GET['add']=="success")
{
    print"<div class='alert alert-success'>you add student succesfully</div>";
}
?>



    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Email</th>
      <th scope="col">Age</th>
       <th scope="col">Added by</th>
      <th scope="col">Delete</th>
      <th scope="col">Edit</th>
    </tr>
  </thead>
  <tbody>
    
   
  <?php foreach($studentdata as $key => $value) { ?> 
<tr>
  <th scope="row"><?= $key+1 ?></th>
  <td><?= $value['first_name'] ?></td>
  <td><?= $value['last_name'] ?></td>
  <td><?= $value['email'] ?></td>
  <td><?= $value['age'] ?></td>

  <!-- <td> <?php 
     $user=$connect->selectone('users',$value['id']);
     echo $user['user_name'] ?? 'unknown'; 
     ?></td>
 -->
 <!-- <td><?= ($connect->selectone('users', $value['id'])['user_name'] ?? 'unknown') ?></td> -->
<!-- 
 <td><?= ($connect->selectone('users', $value['id'])['user_name'] ?? 'unknown') ?></td> -->

 <td><?= ($connect->selectone('users', $value['user_id'])['user_name'] ?? 'unknown') ?></td>





    




      <td>
      <form method="POST"onsubmit="return confirm('Are you sure you want to delete student')">
      <input type="hidden" name="id"value="<?= $value['id']?>">
      <input type="submit"class="btn btn-danger"value="Delete">
      </form>


      </td>


      <td>
        <a class="btn btn-info" href="/school_managment/student/edit.php?id=<?= $value['id']?>">Edit</a>
      </td>
    </tr> 

       <?php } ?>
    
    
    </tbody>
</table>

    


</div>
</div>






<?php
include_once "../footer.php";