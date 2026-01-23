<!-- Roque, Daryl John Clark
    CYB-201
    6DWEB
    24 January 2026 -->
<?php

include 'includes/header.php';

$local = new DateTimeZone('Asia/Manila');
$nyt = new DateTimeZone('America/New_York');
$brt = new DateTimeZone('Europe/Berlin');
$kwt = new DateTimeZone('Asia/Kuwait');
$syt = new DateTimeZone('Australia/Sydney');

$current = new DateTime('now', $local);
$ny = new DateTime('now', $nyt);
$br = new DateTime('now', $brt);
$kw = new DateTime('now', $kwt);
$sy = new DateTime('now', $syt);

$intDep1 = new DateTime('today 5PM', $local);
$intArr1 = clone $intDep1;
$intArr1->modify('+2 hours 30 minutes');

$intDep2 = new DateTime('today 6:30PM', $local);
$intArr2 = clone $intDep2;
$intArr2->modify('+13 hours 25 minutes');

$intDep3 = new DateTime('today 6:45PM', $local);
$intArr3 = clone $intDep3;
$intArr3->modify('+3 hours 40 minutes');

$intDep4 = new DateTime('today 7:10PM', $local);
$intArr4 = clone $intDep4;
$intArr4->modify('+7 hours');

$intDep5 = new DateTime('today 8:00PM', $local);
$intArr5 = clone $intDep5;
$intArr5->modify('+8 hours 15 minutes');

$domDep1 = new DateTime('today 5AM', $local);
$domArr1 = clone $domDep1;
$domArr1->modify('+50 minutes');

$domDep2 = new DateTime('today 9:15AM', $local);
$domArr2 = clone $domDep2;
$domArr2->modify('+1 hour 10 minutes');

$domDep3 = new DateTime('today 12:20PM', $local);
$domArr3 = clone $domDep3;
$domArr3->modify('+2 hours 20 minutes');

$domDep4 = new DateTime('today 2:40PM', $local);
$domArr4 = clone $domDep4;
$domArr4->modify('+1 hour 50 minutes');

$domDep5 = new DateTime('today 4:10PM', $local);
$domArr5 = clone $domDep5;
$domArr5->modify('+1 hour 40 minutes');

?>

<div class='current'>
<strong>CURRENT TIME AND DATE (LOCAL)</strong>
<br>
<br>
<strong>
    <?= $current->format('h:i:s A');?> 
</strong> <br>
<strong>
    <?= $current->format('l, d F Y');?>
</strong> <br>
</div>
<br>

<h2>INTERNATIONAL FLIGHTS</h2>
<section>
<div class="container">
    <div class="cards grid-row">

        <div class="card">
        <div class="card-top">
          <img src='img/Osaka.jpg' alt="Osaka">
        </div>
         <div class="card-info">
          <h2>Osaka, Japan</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Kansai Int'l Airport (KIX)</div>
        </div>
                <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $intDep1->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intDep1->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $intArr1->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intArr1->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>JA 1967</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Kuwait.jpg' alt="Kuwait">
        </div>
        <div class="card-info">
          <h2>Kuwait</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Kuwait Int'l Airport (KWI)</div>
        </div>
                <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $intDep2->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intDep2->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $intArr2->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intArr2->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>PA 186</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Singapore.jpg' alt="Singapore">
        </div>
        <div class="card-info">
          <h2>Singapore</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Changi Airport (SIN)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $intDep3->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intDep3->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $intArr3->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intArr3->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>AK 915</strong></span>
        </div>
      </div>


      <div class="card">
        <div class="card-top">
          <img src='img/New Delhi.jpg' alt="New Delhi">
        </div>
        <div class="card-info">
          <h2>New Delhi, India</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Indira Gandhi Int'l Airport (DEL)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $intDep4->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intDep4->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $intArr4->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intArr4->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>AI 171</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Melbourne.jpg' alt="Melbourne">
        </div>
        <div class="card-info">
          <h2>Melbourne, Australia</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Melbourne Airport (MEL)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $intDep5->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intDep5->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $intArr5->format('h:i A');?></strong> (local time)<br>
          <strong><?= $intArr5->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>QF 143</strong></span>
        </div>
      </div>

</div>
</section>

<br>
<br>

<h2>DOMESTIC FLIGHTS</h2>
<section>
<div class="container">
    <div class="cards grid-row">

    <div class="card">
        <div class="card-top">
          <img src='img/Legazpi.jpg' alt="Legazpi">
        </div>
        <div class="card-info">
          <h2>Legazpi, Albay</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Daraga Int'l Aiport (DRP)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $domDep1->format('h:i A');?></strong><br>
          <strong><?= $domDep1->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $domArr1->format('h:i A');?></strong><br>
          <strong><?= $domArr1->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>PA 139</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Kalibo.jpg' alt="Kalibo">
        </div>
        <div class="card-info">
          <h2>Kalibo, Aklan</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Kalibo Int'l Aiport (KLO)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $domDep2->format('h:i A');?></strong><br>
          <strong><?= $domDep2->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $domArr2->format('h:i A');?></strong><br>
          <strong><?= $domArr2->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>PA 295</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Davao.jpg' alt="Davao">
        </div>
        <div class="card-info">
          <h2>Davao City</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Francisco Bangoy Int'l Aiport (DVO)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $domDep3->format('h:i A');?></strong><br>
          <strong><?= $domDep3->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $domArr3->format('h:i A');?></strong><br>
          <strong><?= $domArr3->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>5J 918</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Cebu.jpg' alt="Cebu">
        </div>
        <div class="card-info">
          <h2>Cebu</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Mactan-Cebu Int'l Aiport (CEB)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $domDep4->format('h:i A');?></strong><br>
          <strong><?= $domDep4->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $domArr4->format('h:i A');?></strong><br>
          <strong><?= $domArr4->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>5J 742</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src='img/Bacolod.jpg' alt="Bacolod">
        </div>
        <div class="card-info">
          <h2>Bacolod City</h2>
        </div>
        <div class="card-bottom flex-row">
          <div class="button btn-sky">Clark Int'l Airport (CRK)</div>
         <strong>--></strong>
         <div class="button btn-sky">Bacolod-Silay Int'l Aiport (BCD)</div>
        </div>
        <br>
        <div class="card-info">
          <span class='excerpt'>Departure: </span>
          <strong><?= $domDep5->format('h:i A');?></strong><br>
          <strong><?= $domDep5->format('l, d F Y');?></strong><br><br>
          <span class='excerpt'>Arrival: </span>
          <strong><?= $domArr5->format('h:i A');?></strong><br>
          <strong><?= $domArr5->format('l, d F Y');?></strong><br><br>
          <span class="flight">Flight: <strong>5J 660</strong></span>
        </div>
      </div>

</div>
</div>

  </section>

  <br>
  <hr>
  <br>

  <h2>TIME ZONES</h2>
  <section>
    <div class="container">
    <div class="cards grid-row">

    <div class="card">
        <div class="card-info">
          <h2 style='text-align:center;'>New York</h2>
        </div>
        <div class="card-info">
          <p style='text-align:center; font-size: 18px;'><?= $ny->format('h:i:s A'); ?></p>
          <p style='text-align:center; font-size: 18px;'><?= $ny->format('l, d F Y');?></p>
        </div>
      </div>

      <div class="card">
        <div class="card-info">
          <h2 style='text-align:center;'>Berlin</h2>
        </div>
        <div class="card-info">
          <p style='text-align:center; font-size: 18px;'><?= $br->format('h:i:s A'); ?></p>
          <p style='text-align:center; font-size: 18px;'><?= $br->format('l, d F Y');?></p>
        </div>
      </div>

      <div class="card">
        <div class="card-info">
          <h2 style='text-align:center;'>Kuwait</h2>
        </div>
        <div class="card-info">
          <p style='text-align:center; font-size: 18px;'><?= $kw->format('h:i:s A'); ?></p>
          <p style='text-align:center; font-size: 18px;'><?= $kw->format('l, d F Y');?></p>
        </div>
      </div>

      <div class="card">
        <div class="card-info">
          <h2 style='text-align:center;'>Sydney</h2>
        </div>
        <div class="card-info">
          <p style='text-align:center; font-size: 18px;'><?= $sy->format('h:i:s A'); ?></p>
          <p style='text-align:center; font-size: 18px;'><?= $sy->format('l, d F Y');?></p>
        </div>
      </div>

</div>
</div>
</section>
<br>
<?php include 'includes/footer.php'; ?>