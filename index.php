<html>
<head>
	<title> Podaci o studentima </title>
	<style type="text/css">
   .auto-style1 {
    border: 2px solid #0000FF;
    background-color: #C0C0C0;
  }
  <style>
  .button {
    background-color: #4CAF50; 
    border: none;
    color: white;
    padding: 16px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    -webkit-transition-duration: 0.4s; 
    transition-duration: 0.4s;
    cursor: pointer;
  }
 
  .button1 {
    background-color: white; 
    color: black; 
    border: 2px solid #4CAF50;
  }
 
  .button1:hover {
    background-color: #4CAF50;
    color: white;
  }
 
  .button2 {
    background-color: white; 
    color: black; 
    border: 2px solid #008CBA;
  }
 
  .button2:hover {
    background-color: #008CBA;
    color: white;
  }
 
  .button3 {
    background-color: white; 
    color: black; 
    border: 2px solid #f44336;
  }
 
  .button3:hover {
    background-color: #f44336;
    color: white;
  }
 
  .button4 {
    background-color: white;
    color: black;
    border: 2px solid #e7e7e7;
  }
 
  .button4:hover {background-color: #e7e7e7;}
 
  .button5 {
    background-color: white;
    color: black;
    border: 2px solid #555555;
  }
 
  .button5:hover {
    background-color: #555555;
    color: white;
  }
</style>

</head>
 
<body style="background-color:#F0E68C">
	<h2 style="font:arial color:blue"> 
		Unos azuriranje podataka o studentima.
	</h2>
	<fieldset>
		<legend>Studenti:</legend>
		<form method="post" action="index.php">
 
      <!-- PHP --> 
 
 
      <?php 
 
      // konekcija sa MySQL
      $mysqli = new mysqli("localhost", "root", "", "fakultet");
      if($mysqli->error)
 
        die("Greska u konekciji sa bazom!!! Nadjite resenje." . $mysqli->error);
 
      // deklaracija inicijalizacija promenljivih
 
 
      $brind = "";
      $prezime = "";
      $ime = "";
      $status = "";
      $sifra = "";
 
      // radimo pretragu kada je korisnik kliknuo na dugme TRAZI PO PREZIMENU
      // WHERE prezime LIKE '%a'      // svaka vrednost koja se zavrsava sa "a"
      // WHERE prezime LIKE 'a%'      // svaka vrednost koja se pocinje sa "a"
      // WHERE prezime LIKE 'a_%_%'   // svaka vrednost koja pocinje sa "a" sa minimum "tri" karaktera 
 
      if (isset($_POST['trazi'])) 
      {
        $upit = "SELECT * FROM student WHERE prezime LIKE '" . $_POST['prezime'] . "'";
 
        $rez = $mysqli->query($upit);
 
        if (!$rez) 
        {
          print("Ne mozemo da izvrsimo upit nad bazom --- Resite prblem!!!<br>");
          die($mysqli->error);
        }
 
        if (!($red=$rez->fetch_assoc())) 
        {
          print("Nema trazenog studenta prema zadatom upitu za prezime!!!<br>");
        }
        else
        {
           // key / value pair
          $brind = $red['broj_indeksa'];
          $prezime = $red['prezime'];
          $ime = $red['ime'];
          $status = $red['status'];
          $sifra = $red['sifra'];
        }
      }
 
      // pretraga prema broju indeksa
      elseif (isset($_POST['trazi2'])) 
      {
        $upit2 = "SELECT * FROM student WHERE broj_indeksa LIKE '" . $_POST['brind'] . "'";
 
        $rez = $mysqli->query($upit2);
 
        if (!$rez) 
        {
          print("Ne mozemo da izvrsimo upit nad bazom --- Resite prblem!!!<br>");
          die($mysqli->error);
        }
 
        if (!($red=$rez->fetch_assoc())) 
        {
          print("Nema trazenog studenta prema zadatom broju indeksa!!!<br>");
        }
        else
        {
           // key / value pair
          $brind = $red['broj_indeksa'];
          $prezime = $red['prezime'];
          $ime = $red['ime'];
          $status = $red['status'];
          $sifra = $red['sifra'];
        }
      }
 
      // pretraga po selektovanim kriterijumima
      if (isset($_POST['pretraga'])) 
      {
 
        $options = $_POST['polje'];
 
        $upit3 = "SELECT * FROM student WHERE $options LIKE '" . $_POST['polje_p'] . "'";
 
        $rez = $mysqli->query($upit3);
 
        if (!$rez) 
        {
          print("Ne mozemo da izvrsimo upit nad bazom --- Resite prblem!!!<br>");
          die($mysqli->error);
        }
 
        if (!($red=$rez->fetch_assoc())) 
        {
          print("Nema trazenog studenta prema selektovanom upitu<br>");
        }
        else
        {
           // key / value pair
          $brind = $red['broj_indeksa'];
          $prezime = $red['prezime'];
          $ime = $red['ime'];
          $status = $red['status'];
          $sifra = $red['sifra'];
        }
      }

      // kreiranje tabele
      if (isset($rez) && $rez->num_rows > 1)
        {
            echo "<table border='3px';><tr><th>Ime studenta: </th>
            <th>Ime studenta: </th><th>Broj indeksa studenta</th><th>Sifra smera</th><th>Status studenta</th></tr>";
            $rez->data_seek(0);
            while($rows = $rez->fetch_assoc())
                {
                    echo "<tr><td>" . 
                    $rows['ime'] . "</td>" . "<td>" .
                    $rows['prezime'] . "</td>" . "<td>" .
                    $rows['broj_indeksa'] . "</td>" . "<td>" .
                    $rows['sifra'] . "</td>" . "<td>" .
                    $rows['status'] . "</td>" . "</tr>";
                }
                echo "</table><br><br>";
        }elseif(isset($rez) && $rez->num_rows === 1)
            {
                echo "Imate samo jedan rezultat koji je ispisan u input tagvima.";
            }

            //dodavanje novog studenta u MySQL
            if(isset($_POST['dodaj']))
                {
                    //prvo proveravamo unete podatke
                    if ((!$_POST['ime']) || (!$_POST['prezime']) || (!$_POST['brind']) || (!$_POST['sifra']) || (!$_POST['status']))
                        {
                            echo "Mora biti uneto sve iz forme!!!, Ime,Prezime,Broj indeksa,Sifra i Status";
                        }
                        else
                            {
                                $queryins = "INSERT INTO student (ime,prezime,broj_indeksa,sifra,status)
                                VALUES ('" . $_POST['ime'] . "' , '"
                                . $_POST['prezime'] . "' , '"
                                . $_POST['brind'] . "' , '"
                                . $_POST['sifra'] . "' , '"
                                . $_POST['status'] . "')";

                                if(!$rezd = $mysqli->query($queryins))
                                    {
                                        print("Ne moze se izvrsiti upit!!!<br>");
                                        die($mysqli->errno);
                                    }
                                    $message = "DODALI STE SLOG U BAZU I SVE RADI OK!!!";
                            }
                }

                // Ažuriranje studenta po broju indeksa
if (isset($_POST['azuriraj'])) {
    $brojIndeksa = trim($_POST['brind'] ?? '');
    $novoIme = trim($_POST['ime'] ?? '');
    $novoPrezime = trim($_POST['prezime'] ?? '');
    $novaSifra = trim($_POST['sifra'] ?? '');
    $noviStatus = $_POST['status'] ?? '';

    if ($brojIndeksa === '' || $novoIme === '' || $novoPrezime === '' ||
        $novaSifra === '' || !in_array($noviStatus, ['B', 'S'], true)) {
        $message = "Popuni sva polja za ažuriranje.";
    } else {
        $stmt = $mysqli->prepare(
            "UPDATE student
             SET ime = ?, prezime = ?, sifra = ?, status = ?
             WHERE broj_indeksa = ?"
        );
        $stmt->bind_param('sssss', $novoIme, $novoPrezime, $novaSifra, $noviStatus, $brojIndeksa);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $message = "Podaci o studentu su ažurirani.";
        } else {
            $message = "Nema promena. Proveri broj indeksa i unete podatke.";
        }
    }
}

// Brisanje studenta po broju indeksa
if (isset($_POST['obrisi'])) {
    $brojIndeksa = trim($_POST['brind'] ?? '');

    if ($brojIndeksa === '') {
        $message = "Unesi broj indeksa studenta kog želiš da obrišeš.";
    } else {
        $stmt = $mysqli->prepare(
            "DELETE FROM student WHERE broj_indeksa = ?"
        );
        $stmt->bind_param('s', $brojIndeksa);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $message = "Student je obrisan.";
        } else {
            $message = "Nema studenta sa tim brojem indeksa.";
        }
    }
}

 
 
      ?>
 
 
 
      <!--  PHP -->
 
      <table class="auto-style1">
       <col span="1" align="left">
       <tr>
        <td> Broj indeksa:</td>
        <td>
         <input name="brind" type="text" size="7" value="<?php echo $brind ?>" style="width: 180px; border-radius: 4px; height: 30px;" align="left"></td>
       </tr>
       <tr>
         <td>prezime: </td>
         <td>
          <input name="prezime" type="text" size="7" value="<?php echo $prezime ?>" style="width: 180px; border-radius: 4px; height: 30px;" align="left"></td>
          <td>ime</td>
          <td>
           <input name="ime" type="text" size="7" value="<?php echo $ime ?>" style="width: 141px; border-radius: 4px; height: 30px;" align="left"></td>
         </tr>
 
         <tr>
           <td>status:</td>
           <td>
            <?php 
            if($status=="S"){?>   
              <label> B
               <input name="status" type="radio" value="B">
               S
               <input name="status" type="radio" value="S" checked="checked">
             </label>
             <?php
           } else{ ?>
            <label> B
             <input name="status" type="radio" value="B" checked="checked">
             S
             <input name="status" type="radio" value="S">
           </label>
         <?php }?>
       </td>
 
       <td>sifra smera:</td>
       <td>
         <input name="sifra" type="text" size="5" value="<?php echo $sifra ?>" style="width: 76px; border-radius: 4px; height: 30px;" align="left"></td>
       </tr>
     </table>
     <br>
     <input class="button button3" type="submit" name="dodaj" value="dodaj" style="background-color:blue color:yellow; font-weight:bold; width: 100px; height: 40px;">
     <input class="button button3" type="submit" name="azuriraj" value="azuriraj" style="background-color:blue color:yellow; font-weight:bold; width: 140px; height: 40px;">
     <input class="button button3" type="submit" name="obrisi" value="obrisi" style="background-color:blue color:yellow; font-weight:bold; width: 140px; height: 40px;">
     <br><br>
     <input type="submit" name="trazi" id="" value="trazi po prezimenu" style="background-color:blue color:yellow; font-weight:bold; width: 170px; height: 40px;">
     <input type="submit" name="trazi2" value="trazi po indexu" style="background-color:blue color:yellow; font-weight:bold; width: 150px; height: 40px;">
     <input type="reset" name="reset1" value="reset" onclick="window.location.href='index.php'" style="width: 180px; height: 40px;">
     <br><br>
     <select name="polje" style="width: 132px; height: 31px">
      <option value="broj_indeksa">Broj Indeksa</option>
      <option value="prezime">prezime</option>
      <option value="sifra">sifra</option>
      <option value="ime">ime</option>
    </select>
    <input name="polje_p" type="text" size="7"  style="width: 141px; border-radius: 4px; height: 30px;" align="left">
    <input type="submit" name="pretraga" value="pretraga" style="background-color:blue color:yellow; font-weight:bold; width: 100px; height: 40px;">
    <br>
    <br>
    <br>
    <br>
 
    <?php
    if(isset($message)){
      echo "<br><br>$message";
    }
    ?>
 
  </form>
</fieldset>
</body>
</html>	