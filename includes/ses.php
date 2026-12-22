<?php

class SES
{
    public $yt;
    public $alpha_yt;
    public $next_periode;
    public $alpha;
    public $ft;
    public $et;
    public $x_kuadrat;
    public $max_periode;

    public $periode;

    function __construct($yt, $next_periode, $alpha, $periode = 'Bulanan')
    {
        $this->yt = $yt;
        $this->next_periode = $next_periode;
        $this->alpha = $alpha;
        $this->periode = $periode;
        $this->hitung();
        $this->error();
    }

    function error()
    {
        $a = 1;
        foreach ($this->ft as $key => $val) {
            if ($a > $this->alpha) {
                $this->et[$key] = $this->ft[$key] - $this->yt[$key];
                $this->et_square[$key] = $this->et[$key] * $this->et[$key];
                $this->et_abs[$key] = abs($this->et[$key]);
                $this->et_yt[$key] = abs($this->et[$key] / $this->yt[$key]);
            }
            $a++;
        }
        $this->error['MSE'] = array_sum($this->et_square) / count($this->et_square);
        $this->error['RMSE'] = sqrt($this->error['MSE']);
        $this->error['MAE'] = array_sum($this->et_abs) / count($this->et_abs);
        $this->error['MAPE'] = array_sum($this->et_yt) / count($this->et_yt) * 100;
        //echo ' <pre>' . print_r($this->error, 1) . '</pre>';
    }

    function hitung()
    {
        $prev = array();

        $no = 1;
        $temp_yt = 0;
        $temp_alpha_yt = 0;
        $temp_ft = 0;

        foreach ($this->yt as $key => $val) {
            if ($no > 1)
                $this->alpha_yt[$key] = $this->alpha * $this->yt[$key];

            if ($no > 1)
                $this->ft[$key] = $temp_yt;
            if ($no > 2) {
                $this->ft[$key] = $temp_alpha_yt + (1 - $this->alpha) * $temp_ft;
            }

            $temp_alpha_yt = $this->alpha_yt[$key];
            $temp_yt = $this->yt[$key];
            $temp_ft = $this->ft[$key];
            $no++;
        }
        $this->max_periode = max(array_keys($this->yt));
        for ($a = 1; $a <= $this->next_periode; $a++) {
            $adds = $this->periode == 'Bulanan' ? "+$a month" : "+$a year";
            $key = date('Y-m-d', strtotime($adds, strtotime($this->max_periode)));
            $this->next_ft[$key] = $temp_alpha_yt + (1 - $this->alpha) * $temp_ft;
            //$temp_alpha_yt = $temp_ft * $this->alpha; 
            $temp_ft = $this->next_ft[$key];
        }

        // echo ' <pre>' . print_r($this, 1) . '</pre>';
    }
}
