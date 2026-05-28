<?php 
require "config.php";


try{

$sqlspitalet = "INSERT INTO Spitalet (emri_sptitalit, Qyteti, Adresa, numri_tel) VALUES 
('Barcelona Hospital', 'Barcelona', 'Calle Barcelona 1', 123456789),
('Real Madrid Hospital', 'Madrid', 'Calle Real Madrid 1', 987654321),
('Manchester United Hospital', 'Manchester', 'Calle Manchester United 1', 456789123),
('Bayern Munich Hospital', 'Munich', 'Calle Bayern Munich 1', 321654987)";

    $conn->exec($sqlspitalet);
    echo "Spitalet u insertuan me sukses! <br>";


    $sqldoktoret = "INSERT INTO doktoret (emri_doktorit, mbiemri_doktorit, Specializimi, spitali_id) VALUES
    /* Barcelona (ID: 1) */
    ('Dr. Smith', 'Johnson', 'Cardiology', 1),
    ('Dr. Williams', 'Brown', 'Neurology', 1),
    ('Dr. Davis', 'Miller', 'Orthopedics', 1),
    ('Dr. Wilson', 'Taylor', 'Pediatrics', 1),
    /* Real Madrid (ID: 2) */
    ('Dr. Rodriguez', 'Garcia', 'Cardiology', 2),
    ('Dr. Lopez', 'Martinez', 'Neurology', 2),
    ('Dr. Sanchez', 'Gonzalez', 'Orthopedics', 2),
    ('Dr. Ramirez', 'Torres', 'Pediatrics', 2),
    /* Manchester United (ID: 3) */
    ('Dr. Jones', 'Williams', 'Cardiology', 3),
    ('Dr. Brown', 'Davis', 'Neurology', 3),
    ('Dr. Miller', 'Wilson', 'Orthopedics', 3),
    ('Dr. Taylor', 'Anderson', 'Pediatrics', 3),
    /* Bayern Munich (ID: 4) */
    ('Dr. Müller', 'Fischer', 'Cardiology', 4),
    ('Dr. Schmidt', 'Weber', 'Neurology', 4),
    ('Dr. Wagner', 'Becker', 'Orthopedics', 4),
    ('Dr. Klein', 'Schmidt', 'Pediatrics', 4)"; 
    

    $conn->exec($sqldoktoret);
    echo "Doktoret u insertuan me sukses! <br>";

} catch(PDOException $e) {
    echo "Gabim: " . $e->getMessage();
}
?>
    