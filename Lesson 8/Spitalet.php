<?php 
require 'config.php';



try{

    $sqlsptitali="CREATE TABLE IF NOT EXISTS Spitalet(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri_sptitalit VARCHAR(50) NOT NULL,
        Qyteti VARCHAR(50) NOT NULL,
        Adresa VARCHAR(500) NOT NULL,
        numri_tel INT NOT NULL
    )";


    $conn->exec($sqlsptitali);

    echo "Tabela Spitalet u krijua me sukses! <br>";


    $sqldoktoret="CREATE TABLE IF NOT EXISTS doktoret(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri_doktorit VARCHAR(50) NOT NULL,
        mbiemri_doktorit VARCHAR(50) NOT NULL,
        Specializimi VARCHAR(50) NOT NULL,
        spitali_id INT
    )";


        $conn->exec($sqldoktoret);
        echo "Tabela Doktoret u krijua me sukses! <br>";


}  

catch(Exception $e){

    echo "Gabim gjate krijimit te tabeles : <br>".$e->getMessage();

}

?>