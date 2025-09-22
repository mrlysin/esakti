<?php

if (!function_exists('Tgl_Indo')) {
  function Tgl_Indo($date)
  {
    $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    $tahun = substr($date, 0, 4);
    $bulan = substr($date, 5, 2);
    $tgl = substr($date, 8, 2);
    $result = $tgl . " " . $Bulan[(int) $bulan - 1] . " " . $tahun;
    return $result;
  }
}

if (!function_exists('Tgl_IndoMinimal')) {
  function Tgl_IndoMinimal($date)
  {
    if (empty($date) || $date == '0000-00-00' || !strtotime($date)) {
      return '-';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
      return '-';
    }

    return date('d/m/Y', $timestamp);
  }
}


if (!function_exists('TglWkt_Indo')) {
  function TglWkt_Indo($date)
  {
    $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    $tahun = substr($date, 0, 4);
    $bulan = substr($date, 5, 2);
    $tgl = substr($date, 8, 2);
    $waktu = substr($date, 11, 5);
    $result = $tgl . " " . $Bulan[(int) $bulan - 1] . " " . $tahun . " " . $waktu;
    return $result;
  }
}

if (!function_exists('HrTglWkt_Indo')) {
  function HrTglWkt_Indo($date)
  {
    $Hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
    $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    $tahun = substr($date, 0, 4);
    $bulan = substr($date, 5, 2);
    $tgl = substr($date, 8, 2);
    $waktu = substr($date, 11, 5);
    $hari = date("w", strtotime($date));
    $result = $Hari[$hari] . ", " . $tgl . " " . $Bulan[(int)$bulan - 1] . " " . $tahun . " " . $waktu;

    return $result;
  }
}

if (!function_exists('HrTgl_Indo')) {
  function HrTgl_Indo($date)
  {
    $Hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
    $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    $tahun = substr($date, 0, 4);
    $bulan = substr($date, 5, 2);
    $tgl = substr($date, 8, 2);
    $hari = date("w", strtotime($date));
    $result = $Hari[$hari] . ", " . $tgl . " " . $Bulan[(int)$bulan - 1] . " " . $tahun;
    return $result;
  }
}

if (!function_exists('Bln_Indo')) {
  function Bln_Indo($date)
  {

    $Bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    $bulan = substr($date, 5, 2);
    $result =  $Bulan[(int)$bulan - 1];
    return $result;
  }
}

if (!function_exists('Uang_Indo')) {
  function Uang_Indo($x)
  {
    $abil = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    if ($x < 12)
      return " " . $abil[$x];
    elseif ($x < 20)
      return Uang_Indo($x - 10) . " Belas";
    elseif ($x < 100)
      return Uang_Indo($x / 10) . " Puluh" . Uang_Indo($x % 10);
    elseif ($x < 200)
      return " Seratus" . Uang_Indo($x - 100);
    elseif ($x < 1000)
      return Uang_Indo($x / 100) . " Ratus" . Uang_Indo($x % 100);
    elseif ($x < 2000)
      return " Seribu" . Uang_Indo($x - 1000);
    elseif ($x < 1000000)
      return Uang_Indo($x / 1000) . " Ribu" . Uang_Indo($x % 1000);
    elseif ($x < 1000000000)
      return Uang_Indo($x / 1000000) . " Juta" . Uang_Indo($x % 1000000);
  }
}

if (!function_exists('Jumlah_Hari')) {
  function Jumlah_Hari($bulan, $tahun, $format)
  {
    $list = array();
    $day = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

    for ($d = 1; $d <= $day; $d++) {
      $list[] = $d;
    }

    if ($format == 'String') {
      return implode(',', $list);
    } else if ($format == 'Array') {
      return $list;
    }
  }
}

if (!function_exists('Jumlah_Tanggal')) {
  function Jumlah_Tanggal($bulan, $tahun, $format)
  {
    $list = array();
    $day = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

    for ($d = 1; $d <= $day; $d++) {
      $time = mktime(12, 0, 0, $bulan, $d, $tahun);
      if (date('m', $time) == $bulan)
        $list[] = date('Y-m-d', $time);
    }

    if ($format == 'String') {
      return implode(',', $list);
    } else if ($format == 'Array') {
      return $list;
    }
  }
}

if (!function_exists('Pass_Reg')) {
  function Pass_Reg($x)
  {
    $regex = "/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.* )(?=.*[^a-zA-Z0-9]).{8,}$/";
    if (preg_match($regex, $x)) {
      $return = "Ok";
    } else {
      $return = "No";
    }
    return $return;
  }
}

if (!function_exists('getBulan')) {
  function getBulan()
  {
    $bulan = [
      1 => 'Januari',
      2 => 'Februari',
      3 => 'Maret',
      4 => 'April',
      5 => 'Mei',
      6 => 'Juni',
      7 => 'Juli',
      8 => 'Agustus',
      9 => 'September',
      10 => 'Oktober',
      11 => 'November',
      12 => 'Desember'
    ];
    return $bulan;
  }
}

if (!function_exists('namaBulan')) {
  function namaBulan($value)
  {
    $bulan = [
      1 => 'Januari',
      2 => 'Februari',
      3 => 'Maret',
      4 => 'April',
      5 => 'Mei',
      6 => 'Juni',
      7 => 'Juli',
      8 => 'Agustus',
      9 => 'September',
      10 => 'Oktober',
      11 => 'November',
      12 => 'Desember'
    ];
    return isset($bulan[(int)$value]) ? $bulan[(int)$value] : '';
  }
}
