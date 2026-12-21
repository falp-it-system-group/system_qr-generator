<?php
//database
date_default_timezone_set('Asia/Manila');
$servername = '172.25.116.188';
$username = 'sa'; 
$password = 'SystemGroup@2022';
$database = 'emp_mgt_db';
try {
    $conn_emp_mgt = new PDO ("sqlsrv:Server=$servername;Database=$database",$username,$password);
    $conn_emp_mgt -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'NO CONNECTION'.$e->getMessage();
}
//end database