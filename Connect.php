<?php

class Connect
{
    // القيم ثابته لانها لن تتغير داخل السيستم
    private const host_name = ''; // <<< حطي هنا اسم السيرفر لو مش localhost
    private const user_name = "root";
    private const password = "";
    private const db = "school_managment";
    private $conn;

    public function __construct()
    {
        $this->conn = mysqli_connect(self::host_name, self::user_name, self::password, self::db);
    }

    public function isConnected(): bool
    {
        return $this->conn ? true : false;
    }

    public function insert(array $post,string $tablename): bool
    {
        $columns = [];
        $values = [];

        foreach ($post as $key => $val) {
            $columns[] = $key;
            $values[] = "'" . mysqli_real_escape_string($this->conn, $val) . "'";
        }

        $columnsString = implode(',', $columns);
        $valuesString = implode(',', $values);

        $sql = "INSERT INTO $tablename ($columnsString) VALUES ($valuesString)";

        return $this->conn->query($sql) ? true : false;
    }


    public function select($tablename):array
    {
        $s="SELECT * FROM $tablename";
        $rows=$this->conn->query($s);

        if($rows->num_rows>0)
           { $data=$rows->fetch_all(MYSQLI_ASSOC);
           
           return $data;}
           return [];
    

     
    }


  public function selectone($tablename,$id):array
{   
    $id = (int)$id;
    $s = "SELECT * FROM $tablename WHERE id=$id LIMIT 1";
    $row = $this->conn->query($s);
    if ($row->num_rows > 0) {
        $data = $row->fetch_assoc();
        return $data;
        
        

        
    }
    return[];
}







//this function revise login for users and makesure itis true and exist
public function login(string $userName,string $password):array
   {
    $s="SELECT * FROM users where user_name='$userName' and password='$password'limit 1";
    $row=$this->conn->query($s);
     if ($row->num_rows > 0) {
        $data = $row->fetch_assoc();
        return $data;
    }
    return[];

    }








    public function delete (string $tablename,$id):bool
    {
        $s="DELETE FROM $tablename WHERE id=$id";
       if($this->conn->query($s))
          {
            return true;
          }
          
            
                return false;
            

    }

    public function update(array $post,string $tablename,$id):bool
        {   
         $fieldvalue=[];
            foreach($post as $key=>$value)
                {
          $fieldvalue[]="$key='$value'";
                }
            $fieldvaluestring=implode(',',$fieldvalue);
            
            $s="UPDATE $tablename SET $fieldvaluestring where id=$id ";
       if($this->conn->query($s))
           {
            return true;
           }
       return false;
        } 
    
// public function update(array $post, string $tablename, $id): bool
// {   
//     $fieldvalue = [];
//     foreach ($post as $key => $value) {
//         // لازم نهرب القيم عشان نحمي نفسنا من SQL Injection
//         $safeValue = $this->conn->real_escape_string($value);
//         $fieldvalue[] = "$key='$safeValue'";
//     }

//     $fieldvaluestring = implode(',', $fieldvalue);
//     $s = "UPDATE $tablename SET $fieldvaluestring WHERE id=$id";

//     if ($this->conn->query($s)) {
//         return true;
//     }
//     return false;
// }



}


