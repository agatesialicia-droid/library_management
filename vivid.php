<?php

try{
    $bond='mysql:host=localhost; dbname=company;';
    $username='root';
    $password='';

    $conn= new PDO($bond,$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    echo "connected!";
}catch(PDOException $e){
    echo "connection failed" .$e->getMessage();

}
?>