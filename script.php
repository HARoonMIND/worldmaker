<?php 

$servername = "localhost";
$username = "bssqatar_assessm";
$password = "%O4hxQ8v*q1LT#mn";
$database = "bssqatar_assessment";


// Create connection


try {
    $mysql = new mysqli($servername, $username, $password, $database);
    // $mysql = mysqli_connect($servername, $username, $password, $database);
       if (! $mysql) {
     die("Connection failed: " . mysqli_connect_error());
   }
} catch (PDOException $exception) {
    echo "Connection error: " . $exception->getMessage();

}


  try {
      $fp = fopen('objectives.csv', 'w'); 
      
        $sql = "SELECT employees.name,employees.email,employees.emp_code, employee_objectives.assigned_objectives, employee_objectives.updated_at  FROM employees  JOIN employee_objectives ON employees.emp_code = employee_objectives.emp_code where employee_objectives.updated_at >='2024-01-01'";
        $sql = "SELECT employees.name,employees.email,employees.emp_code, employee_objectives.assigned_objectives, max(employee_objectives.updated_at) as updated FROM employees JOIN employee_objectives ON employees.emp_code = employee_objectives.emp_code group by(employees.emp_code) ORDER BY `updated` DESC";
        $result = $mysql->query($sql);

        if (mysqli_num_rows($result) > 0) {
         

            
            while ($row = $result->fetch_assoc()) {
                var_dump($row);
                
        $array = json_decode($row["assigned_objectives"]);
        foreach($array as $ojective_id){
            
            $sql = " select `measure`,`objective`,`weight` from objectives where objective_id= $ojective_id ";
            $result2 = $mysql->query($sql);

        if (mysqli_num_rows($result2) > 0) {
            
             while ($row2 = $result2->fetch_assoc()) {
                 
                 $res = array_merge($row, $row2);

            fputcsv($fp, $res); 
             
                 
             }
            
        }
                 
            
            
        }
               
        }
            
  


  
            fclose($fp); 
            exit();
        }
      
      
  } catch (PDOException $exception) {

                $render_res = json_encode(["res" => 0, "msg" => "Connection error: " . $exception->getMessage()]);

            }