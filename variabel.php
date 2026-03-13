<?php
$siswa = "dani";
echo $siswa;
$namasiswa = ["Doyok","Jaka","Dika"];
echo "<br>";
echo $namasiswa[0]." ";
echo $namasiswa[1]." ";
echo $namasiswa[2]." ";

$namaguru =["Budi","Indah","Dona"];
   
    

echo "<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variabel GET</title>
</head>
<body>
    <?php
    for ($i=0;$i<count($namaguru);$i++){
        echo $namaguru[$i]."<br>";
    }
    
    echo count($namaguru);
    ?>
</body>
</html>