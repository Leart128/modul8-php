<?php 
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname="lesson8";

    try{
        $conn= new PDO("mysql:host=$host;dbname=$dbname",$user,$pass);

        $conn-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        echo "Lidhja u realizua me sukses me db <br>". $dbname;



    }

    catch(Exception $e){

        echo "Lidhja deshtoi:".$e->getMessage();

    }

?>