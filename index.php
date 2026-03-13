<?php
$datasiswa = [
    ["nama"=>"Raka","kelas"=>"12","email"=>"raka@gmail.com","photo"=>"p1.jpg","video"=>"https://www.youtube.com/embed/oUZN2p-hMEQ"],
    ["nama"=>"Risma","kelas"=>"10","email"=>"risma@gmail.com","photo"=>"p2.png","video"=>"https://www.youtube.com/embed/s0-XXscE6uo"]
];
var_dump($datasiswa);
echo"<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bingkai.css">
    <title>Document</title>
</head>
<body>
    
    <?php
    foreach ($datasiswa as $siswa){
        echo $siswa['nama']."<br>";
    }
    
    ?>
    <?php  foreach ($datasiswa as $siswa):?>
        <ul>
            <li>
                <img src="<?php echo $siswa['photo'] ?>"  class="pht">
            </li>
            <li class="bingkai">
                Nama : <a href="home.php?kirim=<?php echo$siswa['nama'];?>&gbr=<?php echo $siswa['photo'];?>&vid=<?php echo $siswa['video'];?>"><?php echo $siswa['nama']; ?></a>
            </li>
            <li class="bingkai2">
                kelas : <?php echo $siswa['kelas']; ?>
            </li>
            <li class="bingkai">
                kelas : <?php echo $siswa['email']; ?>
            </li>
        </ul>
    
    
    <?php endforeach ;?>
    
    
</body>
</html>