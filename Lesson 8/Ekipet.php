<?php 
require 'config.php';



try{

    $sqlekipet="CREATE TABLE IF NOT EXISTS Klubet(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri_ekipit VARCHAR(50) NOT NULL,
        Qyteti_i_origjines VARCHAR(50) NOT NULL UNIQUE,
        Trajneri VARCHAR(50) NOT NULL ,
        Viti_i_themelimit INT NOT NULL
    )";


    $conn->exec($sqlekipet);

    echo "Tabela Klubet u krijua me sukses! <br>";


    $sqllojtaret="CREATE TABLE IF NOT EXISTS lojtaret(
        id INT AUTO_INCREMENT PRIMARY KEY,
        emri_lojtarit VARCHAR(50) NOT NULL,
        mbiemri_lojtarit VARCHAR(50) NOT NULL,
        Pozicioni VARCHAR(50) NOT NULL,
        ekipi_id INT,
        FOREIGN KEY (ekipi_id) REFERENCES Klubet(id) ON DELETE CASCADE
    )";


    $conn->exec($sqllojtaret);
    echo "Tabela Lojtaret u krijua me sukses! <br>";


}  

catch(Exception $e){

    echo "Gabim gjate krijimit te tabeles : <br>".$e->getMessage();

}

?>