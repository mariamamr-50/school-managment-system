<?php
 include_once "../Connect.php";
$conect= new Connect();

$request = $_SERVER['REQUEST_METHOD'];

if($request=="GET") //بيعرض بيانات
{
  $students=$conect->select('student_info');
  if(count($students)>0)
  {
    print json_encode($students);

  }

  else
    {
        print json_encode(['massage'=>"error"]);
    }
}

if($request=="POST") //بيستقبل بيانات
    {
 if($conect->insert($_POST,'student_info'))
          {
            print json_encode(['massage'=>"student add successfuly"]);
          }
          else{
            print json_encode(['massage'=>"error"]);
          }
          }

if($request=="DELETE")
{
    $data= json_decode(file_get_contents("php://input"),true);
  $id=$data['id'] ?? ($_GET['id'] ?? null);

  if($conect->delete('student_info',$id))
  {
print json_encode(['massage' => "delete success"]);
  }

else{
    print json_encode(['massage' =>"error"]);
}
} 


