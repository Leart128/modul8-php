<?php 
require "config.php";


try{

$sqlekipet = "INSERT INTO Klubet (emri_ekipit, Qyteti_i_origjines, Trajneri, Viti_i_themelimit) VALUES 
('Barcelona', 'Barcelona', 'Hansi Flick', 1899),
('Real Madrid', 'Madrid', 'Alvaro Arbeola', 1902),
('Manchester United', 'Manchester', 'Michael Carrick', 1878),
('Bayern Munich', 'Munich', 'Vincent Kompany', 1900)";

    $conn->exec($sqlekipet);
    echo "Klubet u insertuan me sukses! <br>";


    $sqllojtaret = "INSERT INTO lojtaret (emri_lojtarit, mbiemri_lojtarit, Pozicioni, ekipi_id) VALUES
    /* Barcelona (ID: 1) */
    ('Robert', 'Lewandowski', 'ST', 1),
    ('Pedri', 'Gonzalez', 'CM', 1),
    ('Marcus', 'Rashford', 'LW', 1),
    ('Joan', ' Garcia', 'GK', 1),
    /* Real Madrid (ID: 2) */
    ('Vinicius', 'Junior', 'LW', 2),
    ('Eduardo', 'Camavinga', 'CM', 2),
    ('Thibaut', 'Courtois', 'GK', 2),
    ('Kylian', 'Mbappe', 'ST', 2),
    /* Manchester United (ID: 3) */
    ('Joshua', 'Zirkzee', 'ST', 3),
    ('Bruno', 'Fernandes', 'CM', 3),
    ('Harry', 'Maguire', 'CB', 3),
    ('Senne', 'Lammens', 'GK', 3),
    /* Bayern Munich (ID: 4) */
    ('Michael', 'Olise', 'RW', 4),
    ('Joshua', 'Kimmich', 'CDM', 4),
    ('Harry', 'Kane', 'ST', 4),
    ('Manuel', 'Neuer', 'GK', 4)"; 
    

    $conn->exec($sqllojtaret);
    echo "Lojtaret u insertuan me sukses! <br>";

} catch(PDOException $e) {
    echo "Gabim: " . $e->getMessage();
}
?>
    