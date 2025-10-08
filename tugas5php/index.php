<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Latihan Soal Algoritma Bahasa PHP</title>

    <style>
    body   { text-align: center; font-family: "Trebuchet MS", serif; }
    h1,h2  { margin-bottom: 0; }
    hr     { width: 80%; }
    form   { margin-top: 2rem; }
    canvas { margin: 1.4rem; }
    p      { margin:0.1rem }
    .result {
      margin: 1rem auto; 
      padding: 0.25rem 0.25rem 1rem 0.25rem;
      background-color: ghostwhite;
      width: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
  </style>

  <h1>Kode Program PHP - Keliling dan Luas Segitiga</h1>
  <hr>
  <form action="" method="post">
    <div>
      Alas segitiga: <input type="text" name="alas" size="1">
      Tinggi segitiga: <input type="text" name="tinggi" size="1">
      <input type="submit" name="submit">
    </div>
  </form>
   
    <?php
      if (isset($_POST['submit'])) {
        $alas = $_POST['alas'];
        $tinggi = $_POST['tinggi'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
        echo "<span>(alas: $alas, tinggi: $tinggi)</span>";
    ?>
        <canvas id="myCanvas" width="100px" height="100px"></canvas>
        <script>
          var c = document.getElementById("myCanvas");
          var ctx = c.getContext("2d");
          ctx.beginPath();
          ctx.moveTo(100,100);
          ctx.lineTo(0,100);
          ctx.lineTo(0,0);
          ctx.closePath();
          ctx.stroke();
        </script> 
    <?php
        $sisi_miring = sqrt(($alas * $alas) + ($tinggi * $tinggi));
        $keliling_segitiga = $alas + $tinggi + $sisi_miring;
        $luas_segitiga = 1/2 * $alas * $tinggi;
 
        echo "<p>Sisi miring segitiga = ". round($sisi_miring,2) ." </p>";
        echo "<p>Keliling segitiga = ".round($keliling_segitiga,2)."</p>";
        echo "<p>Luas segitiga = ". round($luas_segitiga,2) ."</p>";
        echo "</div>";
      }
    ?>


     <h1>Kode Program PHP -  Luas Lingkaran</h1>
  <hr>
  <form action="" method="post">
    <div>
      Jari-jari lingkaran: <input type="text" name="jari2" size="1">
      <input type="submit" name="submit1">
    </div>

  </form>
   
    <?php
      if (isset($_POST['submit1'])) {
        $jari2 = $_POST['jari2'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
        echo "<span>(jari-jari: $jari2)</span>";
    ?>
        <canvas id="myCanvas1" width="100px" height="100px"></canvas>
        <script>
          var c = document.getElementById("myCanvas1");
          var ctx = c.getContext("2d");
          ctx.beginPath();
          ctx.arc(50, 50, 49, 0, 2 * Math.PI);
          ctx.stroke();
        </script> 
    <?php
       $keliling_lingkaran = 22/7 * 2 * $jari2;
       $luas_lingkaran = 22/7 * $jari2 * $jari2;
 
       echo "<p>Keliling lingkaran = ".round($keliling_lingkaran,2)."</p>";
       echo "<p>Luas lingkaran = ". round($luas_lingkaran,2) ."</p>";
 
       echo "</div>";
      }
    ?>

        <h1>Kode Program PHP - VOLUME TABUNG</h1>
  <hr>
  <form action="" method="post">
    <div>
      Jari-jari: <input type="text" name="jari_jari1" size="1">
      Jari-jari tinggi: <input type="text" name="tinggij" size="1">
      <input type="submit" name="submit3">
    </div>

  </form>
   <?php
      if (isset($_POST['submit3'])) {
        $jari_jari1 = $_POST['jari_jari1'];
        $tinggij = $_POST['tinggij'];
 
        echo "<div class='result'>";
        echo "<h2>Hasil Kode Program</h2>";
          echo "<span> jari jari: $jari_jari1, tinggi: $tinggij </span>";
          
    ?>
    <canvas id="myCanvas2" width="400" height="200"></canvas>

<script>
  const canvas = document.getElementById('myCanvas2');
  const ctx = canvas.getContext('2d');


  function drawCylinder(x, y, radius, height, color) {
   
    ctx.beginPath();
    ctx.ellipse(x, y + height / 2, radius, radius / 3, 0, 0, Math.PI); // Elips atas
    ctx.fillStyle = color;
    ctx.fill();
    ctx.stroke();

    ctx.beginPath();
    ctx.ellipse(x, y - height / 2, radius, radius / 3, 0, 0, Math.PI); // Elips bawah (dibuat terbalik)
    ctx.fill();
    ctx.stroke();

  
    ctx.beginPath();
    ctx.moveTo(x - radius, y + height / 2);
    ctx.lineTo(x - radius, y - height / 2);
    ctx.moveTo(x + radius, y + height / 2);
    ctx.lineTo(x + radius, y - height / 2);
    ctx.stroke();
  }


  drawCylinder(200, 100, 50, 100, 'blue');
</script>
   <?php
       $volume = $phi = 3.14 * pow($jari_jari1, 2) * $tinggij;
 
       echo "<p>jari jari = ".round($jari_jari1,2)."</p>";
       echo "<p>tinggi = ". round($tinggij,2) ."</p>";
       echo "<p>volume tabung= ". round($volume,2) ."</p>";
       echo "</div>";
      }
    ?>
    <!-- yang telakhir ini -->
<h1>Kode Program PHP - prime</h1>
  <hr>
    <?php


  # Clue : Syarat Bilangan Prima yaitu bilangan yang habis di bagi bilangan itu sendiri dan dibagi 1, tapi angka 1 bukan bilangan prima

 echo "Deret Fibonacci hingga suku ke 20:<br>";
  for($i=1;$i<=71;$i++){ // angka awal variable i adalah 1 , set sampai kurang dari sama dengan 50 , i increment
        $a = 0; //variable a sama dengan 0
        for($j=1;$j<=$i;$j++){ // angka awal variable j adalah i , jika variable j kurang dari sama dengan (hasil dari variable i) brarti juga 50 , j increment
            if($i % $j == 0){ // jika i dibagi j sama dengan 0 /habis dibagi
                $a++; //// variable a increment
            }
        }
        if($a == 2){ //menyeleksi bilangan prima atau bukan, dikatakan bilangan prima jika bilangan itu hanya bisa dibagi oleh bilangan satu atau dibagi bilangan itu sendiri
         echo $i.' '; // mengeluarkan nilai var $i dengan whitespace
        }
    }
    
    ?>

<!-- yang telakhir ini -->
<h1>Kode Program PHP - Fencribe</h1>
  <hr>
<?php
function deretFibonacciIteratif($n) {
    $num1 = 0;
    $num2 = 1;
    $counter = 0;

    // Memastikan $n tidak negatif
    if ($n < 0) {
        echo "Input harus bilangan non-negatif.";
        return;
    }

    // Mengeluarkan angka pertama dan kedua
    echo "Deret Fibonacci hingga suku ke-$n:<br>";
    while ($counter < $n) {
        echo $num1 . " ";
        $nextNum = $num1 + $num2;
        $num1 = $num2;
        $num2 = $nextNum;
        $counter = $counter + 1;
    }
}

// Memanggil fungsi untuk 10 suku pertama
deretFibonacciIteratif(20);


?>
</body>
</html>