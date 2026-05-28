<?php 
require "config.php";


try{

$sqlautoret = "INSERT INTO autoret (emri, mbiemri) VALUES 
('Ismail', 'Kadare'),
('Naim', 'Frasheri'),
('Sami', 'Frasheri'),
('Dritero', 'Agolli')";

    $conn->exec($sqlautoret);
    echo "Autoret u insertuan me sukses! <br>";


    $sqllibrat = "INSERT INTO librat ( titulli, viti_publikimit,autoret_id) VALUES
    ('Besa', 1875, 3),
    ('Dheshkronje', 1888, 3),
    ('Prilli i thyer', 1980, 1),

    ('Gjenerali i ushtrisë së vdekur', 1963, 1),
    ('Kronikë në gur', 1971, 1),
    ('Pallati i ëndrrave', 1981, 1),
    ('Ura me tri harqe', 1978, 1),

-- Naim Frashëri (ID: 2)
    ('Bagëti e Bujqësi', 1886, 2),
    ('Lulet e verës', 1890, 2),
    ('Histori e Skënderbeut', 1898, 2),
    ('Ëndërrimet', 1885, 2),

-- Sami Frashëri (ID: 3)
    ('Shqipëria ç’ka qenë, ç’është e ç’do të bëhet', 1899, 3),
    ('Taashshuk-u Tal’at ve Fitnat', 1872, 3), -- Romani i parë në letërsinë turke

-- Dritëro Agolli (ID: 4)
    ('Shkëlqimi dhe rënia e shokut Zylo', 1973, 4),
    ('Komisari Memo', 1970, 4),
    ('Nënë Shqipëri', 1974, 4),
    ('Trëndafili në gotë', 1980, 4)";

        $conn->exec($sqllibrat);
        echo "Librat u insertuan me sukses! <br>";

}catch(PDOException $e){
    echo "Gabim: " . $e->getMessage();
}
?>