<!-- Roque, Daryl John Clark
    CYB-201
    6DWEB
    22 January 2026 -->
<?php

include 'includes/header.php';

$local = new DateTimeZone('Asia/Manila');
$current = new DateTime('now', $local);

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
?>

<div class='current'>
<strong>CURRENT TIME AND DATE (LOCAL)</strong>
<br>
<br>
<strong>
    <?= $current->format('H:i:s');?> 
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
          <h2>Osaka</h2>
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
          <span class="date">Flight: <strong>JA 1967</strong></span>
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
          <span class="date">Flight: <strong>PA 186</strong></span>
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
          <span class="date">Flight: <strong>AK 915</strong></span>
        </div>
      </div>


      <div class="card">
        <div class="card-top">
          <img src='img/New Delhi.jpg' alt="New Delhi">
        </div>
        <div class="card-info">
          <h2>New Delhi</h2>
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
          <span class="date">Flight: <strong>AK 915</strong></span>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src="img2.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>How to Build HTML Minifier</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-sky">Blog</a>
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
          <img src="img1.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>JavaScript Quote Generator</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-yellow">Blog</a>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src="img2.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>How to Build HTML Minifier</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-sky">Blog</a>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src="img3.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>How to Build Signature Pad</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-dpink">Blog</a>
        </div>
      </div>


      <div class="card">
        <div class="card-top">
          <img src="img1.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>JavaScript Quote Generator</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-yellow">Blog</a>
        </div>
      </div>

      <div class="card">
        <div class="card-top">
          <img src="img2.jpg" alt="Blog Name">
        </div>
        <div class="card-info">
          <h2>How to Build HTML Minifier</h2>
          <span class="date">Monday, Jan 20, 2021</span>
          <p class="excerpt">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
        </div>
        <div class="card-bottom flex-row">
          <a href="#" class="read-more">Read Full Blog</a>
          <a href="#" class="button btn-sky">Blog</a>
        </div>
      </div>
</div>

  </section>
</body>

  </html>