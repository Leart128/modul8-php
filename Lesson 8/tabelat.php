<?php 
require 'config.php';



try{

    $sql="CREATE TABLE IF NOT EXISTS studentet(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri VARCHAR(50) NOT NULL,
        email VARCHAR(50) NOT NULL UNIQUE
    )";


    $conn->exec($sql);

    echo "Tabela studentet u krijua me sukses! <br>";


    $sqlautoret="CREATE TABLE IF NOT EXISTS autoret(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri VARCHAR(50) NOT NULL,
        mbiemri VARCHAR(50) NOT NULL
    )";


    $conn->exec($sqlautoret);
    echo "Tabela autoret u krijua me sukses! <br>";


    $sqllibrat="CREATE TABLE IF NOT EXISTS librat(
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulli VARCHAR(100) NOT NULL,
        viti_publikimit INT,
        autoret_id INT,
        FOREIGN KEY (autoret_id) REFERENCES autoret(id) ON DELETE CASCADE


    )";
    $conn->exec($sqllibrat);
    echo "Tabela librat u krijua me sukses! <br>";


}

catch(Exception $e){

    echo "Gabim gjate krijimit te tabeles : <br>".$e->getMessage();

}

?>