<style type="text/css">
<!--
.style1 {
	font-family: "Times New Roman", Times, serif;
	font-weight: bold;
	font-size: 18px;
}
.style2 {
	font-family: "Times New Roman", Times, serif;
	font-size: 16px;
	font-weight: bold;
}
.style3 {font-size: 24px}
.style4 {font-size: 12px}
-->
</style>
<table width="1187" border="0" bordercolor="#FFFFFF">
  <tr>
    <td width="132" height="100"><img src="logo.png" width="128" height="109" /></td>
    <td width="1045" valign="top"><div align="center">
      <p><span class="style2">LAPORAN PERAMALAN PENJUALAN PUPUK<em></em></span><br />
      &#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;</p>
      <p class="style1"><span class="style3">UD. TANI MANDIRI</span><br />
        <span class="style4">Jalan  Belakang Kantor Pos Pulau Rakyat Dusun II Sei Piring, Kecamatan Pulau Rakyat,  Kabupaten Asahan, Sumatera Utara</span></p>
      </div></td>
  </tr>
</table>
<p>&nbsp;</p>
<p>
  <?php
$_POST = $_SESSION['POST'];

$awal = $_POST['awal'];
$akhir = $_POST['akhir'];
$next_periode = $_POST['next_periode'];
$alpha = $_POST['alpha'];
$count = $db->get_var("SELECT COUNT(*) FROM tb_periode");

$analisa = get_analisa($awal, $akhir, $periode);
$format_date = $periode == 'Bulanan' ? $format_date : 'Y';

//echo '<pre>' . print_r($analisa, 1) . '</pre>';

foreach ($analisa as $key_jenis => $val_jenis) :

    $ses = new SES($val_jenis, $next_periode, $alpha, $periode);
    $categories = array();
    $series = array();
?>
</p>
<div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title"><?= $JENIS[$key_jenis] ?></h3>
        </div>
        <div class="table-responsive collapse in" id="c_<?= $key_jenis ?>">
            <table class="table table-bordered table-hover table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Periode (t)</th>
                        <th>Y<sub>t</sub></th>
                        <th>&alpha;</th>
                        <th>1-&alpha;</th>
                        <th>&alpha;Y<sub>t</sub></th>
                        <th>F<sub>t</sub></th>
                        <th>e<sub>t</sub></th>
                        <th>e<sub>t</sub><sup>2</sup></th>
                        <th>|e<sub>t</sub>|</th>
                        <th>|e<sub>t</sub> / y<sub>t</sub>|</th>
                    </tr>
                </thead>
                <?php
                foreach ($val_jenis as $key => $val) :
                    $categories[$key] =  date($format_date, strtotime($key));
                    $series['aktual']['data'][$key] = $val * 1;
                    $series['prediksi']['data'][$key] = round($ses->ft[$key], 2); ?>
                    <tr>
                        <td><?= date($format_date, strtotime($key)) ?></td>
                        <td><?= number_format($val) ?></td>
                        <td><?= $alpha ?></td>
                        <td><?= 1 - $alpha ?></td>
                        <td><?= number_format($ses->alpha_yt[$key], 2) ?></td>
                        <td><?= number_format($ses->ft[$key], 2) ?></td>
                        <td><?= number_format($ses->et[$key], 2) ?></td>
                        <td><?= number_format($ses->et_square[$key], 2) ?></td>
                        <td><?= number_format($ses->et_abs[$key], 2) ?></td>
                        <td><?= number_format($ses->et_yt[$key], 2) ?></td>
                    </tr>
                <?php endforeach ?>
                <tr>
                    <td>Total</td>
                    <td><?= round(array_sum($ses->yt), 2) ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td><?= round(array_sum($ses->ft), 2) ?></td>
                    <td><?= round(array_sum($ses->et), 2) ?></td>
                    <td><?= round(array_sum($ses->et_square), 2) ?></td>
                    <td><?= round(array_sum($ses->et_abs), 2) ?></td>
                    <td><?= round(array_sum($ses->et_yt), 2) ?></td>
                </tr>
                <tr>
                    <td colspan="7" class="text-right">MSE (Mean Squared Error)</td>
                    <td><?= number_format($ses->error['MSE'], 2) ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="7" class="text-right">RMSE (Root Mean Squared Error)</td>
                    <td><?= number_format($ses->error['RMSE'], 2) ?></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="7" class="text-right">MAE (Mean Absolute Error)</td>
                    <td>&nbsp;</td>
                    <td><?= number_format($ses->error['MAE'], 2) ?></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="7" class="text-right">MAPE (Mean Absolute Percentage Error)</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td><?= number_format($ses->error['MAPE'], 2) ?> % </td>
                </tr>
            </table>
        </div>
        <div class="panel-body">
            Hasil Prediksi:
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Periode (n)</th>
                        <th>F<sub>t</sub></th>
                    </tr>
                </thead>
                <?php foreach ($ses->next_ft as $key => $val) :
                    $categories[$key] =  date($format_date, strtotime($key));
                    $series['aktual']['data'][$key] = null;
                    $series['prediksi']['data'][$key] = round($val, 2); ?>
                    <tr>
                        <td><?= date($format_date, strtotime($key)) ?></td>
                        <td><?= number_format($val, 2) ?></td>
                    </tr>
                <?php endforeach ?>
            </table>
        </div>
        <div class="panel-body">
            <script src="assets/js/highcharts.js"></script>
            <script src="assets/js/modules/exporting.js"></script>
            <script src="assets/js/modules/export-data.js"></script>
            <script src="assets/js/modules/accessibility.js"></script>
            <div id="container_<?= $key_jenis ?>"></div>
            <script>
                <?php
                $categories = array_values($categories);
                $series['aktual']['name'] = 'Aktual';
                $series['prediksi']['name'] = 'Prediksi';
                $series['aktual']['data'] = array_values($series['aktual']['data']);
                $series['prediksi']['data'] = array_values($series['prediksi']['data']);
                $series = array_values($series);
                ?>
                Highcharts.chart('container_<?= $key_jenis ?>', {
                    chart: {
                        type: 'line'
                    },
                    title: {
                        text: 'Grafik Data dan Hasil Prediksi ' + '<?= $JENIS[$key_jenis] ?>'
                    },
                    // subtitle: {
                    //     text: 'Source: WorldClimate.com'
                    // },
                    xAxis: {
                        categories: <?= json_encode($categories) ?>
                    },
                    yAxis: {
                        title: {
                            text: 'Total'
                        }
                    },
                    plotOptions: {
                        line: {
                            dataLabels: {
                                enabled: true
                            },
                            enableMouseTracking: false
                        }
                    },
                    series: <?= json_encode($series) ?>
                });
            </script>
        </div>
    </div>
<p>
  <?php endforeach ?>
</p>
<p>&nbsp;</p>
<p align="center"><strong>Pulau Rakyat,
  <?php $tgl=date('d-m-Y'); echo $tgl; ?>
</strong></p>
<p>&nbsp;</p>
<p align="center">Muhammad Agung</p>
<p>&nbsp; </p>
