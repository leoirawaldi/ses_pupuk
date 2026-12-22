<style type="text/css">
<!--
.style1 {
	font-family: "Times New Roman", Times, serif;
	font-size: 24px;
	font-weight: bold;
}
-->
</style>
<div class="page-header">
    <h1><span class="style1">Perhitungan Dengan Metode  <em>Single Exponential Smoothing</em></span></h1>
</div>
<?php
$success = false;

$awal = $db->get_var("SELECT MIN(tanggal) FROM tb_periode");
$akhir = $db->get_var("SELECT MAX(tanggal) FROM tb_periode");

if ($_POST) {
    $periode = $_POST['periode'];
    $awal = $_POST['awal'];
    $akhir = $_POST['akhir'];
    $next_periode = $_POST['next_periode'];
    $alpha = $_POST['alpha'];
    $count = $db->get_var("SELECT COUNT(*) FROM tb_periode");

    if ($alpha < 0 || $alpha > 1) {
        print_msg("Isikan alpha antara 0 dan 1");
    } else if ($next_periode == '') {
        print_msg('Isikan next periode');
    } elseif ($next_periode <= $max_periode) {
        print_msg('Masukkan periode minimal 3');
    } else {
        $success = true;
    }

    $_SESSION['POST'] = $_POST;
}
?>
<form method="post">
    <div class="panel panel-success">
        <div class="panel-heading">
            <h3 class="panel-title">Masukkan Periode Bulanan</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Periode <span class="text-danger">*</span></label>
                        <select class="form-control" name="periode">
                            <?= get_periode_option(set_value('periode')) ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Awal <span class="text-danger">*</span></label>
                        <input class="form-control" type="date" name="awal" value="<?= set_value('awal', $awal) ?>" />
                    </div>
                    <div class="form-group">
                        <label>Akhir <span class="text-danger">*</span></label>
                        <input class="form-control" type="date" name="akhir" value="<?= set_value('akhir', $akhir) ?>" />
                    </div>
                    <div class="form-group">
                        <label>Alpha (&alpha;) <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="alpha" value="<?= set_value('alpha', 0.1) ?>" />
                    </div>
                    <div class="form-group">
                        <label>Next Periode <span class="text-danger">*</span></label>
                        <input class="form-control" type="number" name="next_periode" value="<?= set_value('next_periode', 3) ?>" />
                    </div>
                    <button class="btn btn-danger"><span class="glyphicon glyphicon-signal"></span> Hitung</button>
                </div>
            </div>
        </div>
    </div>
</form>
<?php
$c = $db->get_results("SELECT * FROM tb_relasi WHERE nilai < 0");
if (!$PERIODE || !$JENIS) :
    echo "Tampaknya anda belum mengatur periode dan jenis. Silahkan tambahkan minimal 3 periode dan 3 jenis.";
elseif ($c) :
    echo "Tampaknya anda belum mengatur nilai periode. Silahkan atur pada menu <strong>Nilai Periode</strong>.";
elseif ($success) :
    include 'hitung_hasil.php';
endif ?>