
<?php


// 1.(Associative Array) 
$students = [
     ["name" => "Hala", "age" => 20, "grade" => 95],
     ["name" => "Ahmed", "age" => 22, "grade" => 85],
     ["name" => "Mahmoud", "age" => 21, "grade" => 72],
     ["name" => "Alaa", "age" => 19, "grade" => 65],
     ["name" => "Ali", "age" => 23, "grade" => 55]
];

 
function calculateStatus($grade) {
    if ($grade >= 90 && $grade <=100){
        return "Excelent";
    }else if ($grade >= 80 && $grade <90 ){
          return "very Good";
    }else if  ($grade >= 70 && $grade <80){
          return "Good";
    }else if ($grade >= 60 && $grade <70){
          return "Acceptable";
    }else {
          return "Fail";
    }
}
   
   
   
    

$grades = array_column($students, 'grade');
$maxGrade = max($grades); 
$minGrade = min($grades); 
$avgGrade = array_sum($grades) / count($grades); 
$passedCount = 0;
foreach ($grades as $grade) {
    if ($grade >= 60) 
        $passedCount++;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Students Data</title>
    <style>
        body{
            margin: 0;
            padding : 0; 
            font-family : Arial , Helvetica, sans-serif ;  
        }
        .container{
            width  : 80%; 
            margin : 0 auto;
        }
        table { 
            width: 100%; 
            text-align : center; 
            border-collapse : collapse;
            }
            table thead tr{
                background-color : #212121 !important; 
                color : #fff;
            }
        th, td { 
            border: 3px double   #e71414;
             padding: 8px; text-align: center; }

        table tr:hover{
            background-color :#bbb ;
        }
             
        .stats { 
            background-color: #2c3e50;
             color : #ffffff;
             direction: ltr;
              padding: 25px;
              margin: 50px auto 0  ;
               width: 80%;
               text-align: left ; 
               border-radius: 10px;
            }

    .stats li {
        margin-bottom: 20px; 
       font-size: 22px;    
       list-style-position: inside; 
}
    </style>
</head>

<body>
     <div class = "container"> 
    <h1> Table Of Students Data </h1> 
    <table>
        <thead>
        <tr>
            <th>Student's name </th>
            <th>Age</th>
            <th>Grade </th>
            <th>Statas </th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo $student['grade']; ?></td>
            <td><?php echo calculateStatus($student['grade']); ?></td> </tr>
            </tbody>
        <?php endforeach; ?>
    </table>
    </div>
    <div class="stats">
       <h2>Student Statictics</h2>
        <ul>
        <li><strong>Highest Grade:</strong> <?php echo $maxGrade; ?></li> <li><strong>Lowest Grade:</strong> <?php echo $minGrade; ?></li> <li><strong>Average Grade:</strong> <?php echo number_format($avgGrade, 2); ?></li> <li><strong>Number Of Passed Students:</strong> <?php echo $passedCount; ?></li> </ul>

</body>
</html>