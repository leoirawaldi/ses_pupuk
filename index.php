<?php
include 'functions.php';
//if(empty($_SESSION[login]))
//header("location:login.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="logo.png" />

  <title>UD. TANI MANDIRI</title>
  <link href="assets/css/solar-bootstrap.min.css" rel="stylesheet" />
  <link href="assets/css/general.css" rel="stylesheet" />
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <style type="text/css">
<!--
.style1 {
	font-family: "Times New Roman", Times, serif;
	font-weight: bold;
}
body {
	background-color: #FFFFFF;
}
-->
  </style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body>
  <nav class="navbar navbar-dark bg-dark navbar-static-top">
    <div class="container">
      <div class="navbar-header">
        <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>        </button>
        <a class="navbar-brand" href="?">Beranda</a>      </div>
      <div id="navbar" class="navbar-collapse collapse">
        <ul class="nav navbar-nav">
          <?php if ($_SESSION['login']) : ?>
            <li><a href="?m=jenis"><span class="glyphicon glyphicon-th-large"></span> Jenis Pupuk</a></li>
            <li><a href="?m=periode"><span class="glyphicon glyphicon-calendar"></span> Periode</a></li>
            <li><a href="?m=hitung"><span class="glyphicon glyphicon-signal"></span> Perhitungan Metode SES</a></li>
            
            <li><a href="?m=password"><span class="glyphicon glyphicon-lock"></span> Password</a></li>
            <li><a href="aksi.php?act=logout"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
          <?php else : ?>

            <li><a href="?m=login"><span class="glyphicon glyphicon-log-in"></span> Sign In Administrator</a></li>
          <?php endif ?>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <?php
    if (!$_SESSION['login'] && !in_array($mod, array('', 'home', 'hitung', 'login', 'tentang')))
      $mod = 'login';

    if (file_exists($mod . '.php'))
      include $mod . '.php';
    else
      include 'home.php';
    ?>
  </div>
  <footer class="footer bg-danger">
    <div class="container">
      <p>Copyright &copy; <?= date('Y') ?>
       GITA ANASTASYA <em class="pull-right">STMIK ROYAL KISARAN | AKREDITAS &quot;B&quot; | <span class="style1"></span> </em></p>
    </div>
  </footer>
  <script type="text/javascript">
    $('.form-control').attr('autocomplete', 'off');
  </script>
</body>
</html>