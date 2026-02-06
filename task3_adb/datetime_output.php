<?php
include "db.php";
include "function.php";

$func = $_GET['func'] ?? '';

switch($func){

case "CURDATE":
case "CURRENT_DATE":
    $query = "SELECT '-' AS name, CURDATE() AS result";
    break;

case "CURTIME":
case "CURRENT_TIME":
    $query = "SELECT '-' AS name, CURTIME() AS result";
    break;

case "NOW":
case "CURRENT_TIMESTAMP":
case "LOCALTIME":
case "LOCALTIMESTAMP":
case "SYSDATE":
    $query = "SELECT '-' AS name, NOW() AS result";
    break;

case "DATE":
    $query = "SELECT name, DATE(hire_date) AS result FROM employees";
    break;

case "DATEDIFF":
    $query = "SELECT name, DATEDIFF(NOW(), hire_date) AS result FROM employees";
    break;

case "DATE_ADD":
case "ADDDATE":
    $query = "SELECT name, DATE_ADD(hire_date, INTERVAL 5 DAY) AS result FROM employees";
    break;

case "DATE_SUB":
case "SUBDATE":
    $query = "SELECT name, DATE_SUB(hire_date, INTERVAL 5 DAY) AS result FROM employees";
    break;

case "DATE_FORMAT":
    $query = "SELECT name, DATE_FORMAT(hire_date,'%Y-%m-%d') AS result FROM employees";
    break;

case "ADDTIME":
    $query = "SELECT name, ADDTIME(last_login,'01:30:00') AS result FROM employees";
    break;

case "DAY":
case "DAYOFMONTH":
    $query = "SELECT name, DAY(hire_date) AS result FROM employees";
    break;

case "DAYNAME":
    $query = "SELECT name, DAYNAME(hire_date) AS result FROM employees";
    break;

case "DAYOFWEEK":
    $query = "SELECT name, DAYOFWEEK(hire_date) AS result FROM employees";
    break;

case "DAYOFYEAR":
    $query = "SELECT name, DAYOFYEAR(hire_date) AS result FROM employees";
    break;

case "MONTH":
    $query = "SELECT name, MONTH(hire_date) AS result FROM employees";
    break;

case "MONTHNAME":
    $query = "SELECT name, MONTHNAME(hire_date) AS result FROM employees";
    break;

case "YEAR":
    $query = "SELECT name, YEAR(hire_date) AS result FROM employees";
    break;

case "EXTRACT":
    $query = "SELECT name, EXTRACT(YEAR FROM hire_date) AS result FROM employees";
    break;

case "FROM_DAYS":
    $query = "SELECT name, FROM_DAYS(TO_DAYS(hire_date)) AS result FROM employees";
    break;

case "HOUR":
    $query = "SELECT name, HOUR(hire_time) AS result FROM employees";
    break;

case "MINUTE":
    $query = "SELECT name, MINUTE(hire_time) AS result FROM employees";
    break;

case "SECOND":
    $query = "SELECT name, SECOND(hire_time) AS result FROM employees";
    break;

case "WEEK":
    $query = "SELECT name, WEEK(hire_date) AS result FROM employees";
    break;

case "WEEKDAY":
    $query = "SELECT name, WEEKDAY(hire_date) AS result FROM employees";
    break;

case "WEEKOFYEAR":
    $query = "SELECT name, WEEKOFYEAR(hire_date) AS result FROM employees";
    break;

case "QUARTER":
    $query = "SELECT name, QUARTER(hire_date) AS result FROM employees";
    break;

default:
    die("Invalid Date Function");
}

$result = mysqli_query($conn,$query);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Date Function Output</title>
    <style>
        table{border-collapse:collapse;width:50%;margin:20px auto;}
        th,td{border:1px solid #333;padding:8px;text-align:left;}
        th{background:#f2f2f2;}
        h2{text-align:center;}
    </style>
    </head>
    <body>

    <h2>Output for <?php echo htmlspecialchars($func); ?></h2>

    <table>
        <thead>
            <tr>
            <th>Name</th>
            <th>Result</th>
            </tr>
        </thead>
        <tbody>

    <?php
    while($row=mysqli_fetch_assoc($result)){
        echo "<tr><td>{$row['name']}</td><td>{$row['result']}</td></tr>";
    }
    ?>

    </tbody>
    </table>

</body>
</html>
