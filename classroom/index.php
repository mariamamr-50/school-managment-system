<?php
include_once"../Connect.php";
$connect=new Connect();
if(isset($_POST['id']))
{
    if($connect->delete('classroom',$_POST['id']))
        {
            print"you delete record";
        }
}




$classroomdata=$connect->select("classroom");


include_once "../header.php";
?>




<div class="row justify-content-center">

<div class="col-6 bg-info">
    <h1>welcome to classroom show</h1>

</div>
</div>


<div class="row justify-content-center mt-5">
    <div class="col-8">
    <a  class ="btn btn-success" href="\school_managment\classroom\add.php">Add new classroom</a>
    
<?php
 // تشوفي كل حاجة موجودة في الـ GET
if(isset($_GET['add']) && $_GET['add']=="success")
{
    print"<div class='alert alert-success'>you add a new class succesfully</div>";
}
?>



    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Class Name</th>
      <th scope="col">Capacity</th>
      <th scope="col">Subject</th>
      <th scope="col">Delete</th>
      <th scope="col">Edit</th>
    </tr>
  </thead>
  <tbody>
    
   
  <?php foreach($classroomdata as $key => $value) { ?> 
<tr>
  <th scope="row"><?= $key+1 ?></th>
  <td><?= $value['class_name'] ?></td>
  <td><?= $value['capacity'] ?></td>
  <td><?= $value['subject'] ?></td>
 

  
    <td>
      <form method="POST"onsubmit="return confirm('Are you sure you want to delete class')">
      <input type="hidden" name="id"value="<?= $value['id']?>">
      <input type="submit"class="btn btn-danger"value="Delete">
      </form>


      </td>


      <td>
        <a class="btn btn-info" href="/school_managment/classroom/edit.php?id=<?= $value['id']?>">Edit</a>
      </td>
    </tr> 

       <?php } ?>
    
    
    </tbody>
</table>

    


</div>
</div>






<?php
include_once "../footer.php";


      