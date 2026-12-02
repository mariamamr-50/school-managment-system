<?php
 include_once "../Connect.php";
$conect= new Connect();

$request = $_SERVER['REQUEST_METHOD'];

if($request=="GET") //بيعرض بيانات
{
  $user=$conect->select('users');
  if(count($user)>0)
  {
    print json_encode($user);

  }

  else
    {
        print json_encode(['massage'=>"error"]);
    }
}

if($request=="POST") //بيستقبل بيانات
    {
 if($conect->insert($_POST,'users'))
          {
            print json_encode(['massage'=>"user add successfuly"]);
          }
          else{
            print json_encode(['massage'=>"error"]);
          }
          }

if($request=="DELETE")
{
    $data= json_decode(file_get_contents("php://input"),true);
  $id=$data['id'] ?? ($_GET['id'] ?? null);

  if($conect->delete('users',$id))
  {
print json_encode(['massage' => " user is deleted successfuuly"]);
  }

else{
    print json_encode(['massage' =>"error"]);
}
} 





