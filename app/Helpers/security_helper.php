<?php

function encrypt($string)
{

    $output = false;
    /*
     * read security.ini file & get encryption_key | iv | encryption_mechanism value for generating encryption code
     */
    $security = parse_ini_file("security.ini");
    $secret_key = $security["encryption_key"];
    $secret_iv = $security["iv"];
    $encrypt_method = $security["encryption_mechanism"];

    // hash
    $key = hash("sha256", $secret_key);

    // iv – encrypt method AES-256-CBC expects 16 bytes – else you will get a warning
    $iv = substr(hash("sha256", $secret_iv), 0, 16);

    //do the encryption given text/string/number
    $result = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
    $output = base64_encode($result);
    return $output;
}

function decrypt($string)
{

    $output = false;
    /*
     * read security.ini file & get encryption_key | iv | encryption_mechanism value for generating encryption code
     */

    $security = parse_ini_file("security.ini");
    $secret_key = $security["encryption_key"];
    $secret_iv = $security["iv"];
    $encrypt_method = $security["encryption_mechanism"];

    // hash
    $key = hash("sha256", $secret_key);

    // iv – encrypt method AES-256-CBC expects 16 bytes – else you will get a warning
    $iv = substr(hash("sha256", $secret_iv), 0, 16);

    //do the decryption given text/string/number

    $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    return $output;
}

function slug($string)
{
    $slug = url_title($string, '-', true);
    return $slug;
}

function short_string($string, $wordsreturned)
{
    $retval = $string;
    $string = preg_replace('/(?<=\S,)(?=\S)/', ' ', $string);
    $string = str_replace("\n", " ", $string);
    $array = explode(" ", $string);
    if (count($array) <= $wordsreturned) {
        $retval = $string;
    } else {
        array_splice($array, $wordsreturned);
        $retval = implode(" ", $array) . " ...";
    }
    return strip_tags($retval);
}

function youtube_id($string)
{
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $string, $match)) {
        $video_id = $match[1];
    }
    return $video_id;
}

function youtube_thumnail($video_id, $quality)
{
    //QUALITY
    //sddefault
    //mqdefault
    //hqdefault
    //maxresdefault

    $thumnail = "https://img.youtube.com/vi/$video_id/$quality.jpg";
    return $thumnail;
}

function thisIP()
{
    $ip = 'none';
    //ip from share internet
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    //ip pass from proxy
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    //remot ip
    if (!empty($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function suhu($string)
{
    $apiKey = "8af2fd9bcfadd44c1b2e7a3e28d3fe79";
    $lat = "-6.923711585938405";
    $lon = "110.20384999575218";
    $googleApiUrl = "https://api.openweathermap.org/data/2.5/weather?lat=" . $lat . "&lon=" . $lon . "&appid=" . $apiKey . "&lang=id";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, $googleApiUrl);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_VERBOSE, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);

    // ucwords($data->weather[0]->description); 

    curl_close($ch);
    $data = json_decode($response);
    if ($string == 'icon') {
        return "http://openweathermap.org/img/w/" . $data->weather[0]->icon . ".png";
    } else if ($string == 'temp') {
        return round($data->main->temp_max - 273.15) . ' &deg; C';
    }
}

function useragent($string)
{
    $agent = \Config\Services::request()->getUserAgent();
    if ($string == 'agent') {
        if ($agent->isBrowser()) {
            $currentAgent = $agent->getBrowser() . ' ' . $agent->getVersion();
        } elseif ($agent->isRobot()) {
            $currentAgent = $agent->getRobot();
        } elseif ($agent->isMobile()) {
            $currentAgent = $agent->getMobile();
        } else {
            $currentAgent = 'Unidentified User Agent';
        }
        return $currentAgent;
    } else if ($string == 'platform') {
        return $agent->getPlatform();
    } else if ($string == 'referrer') {
        return $agent->getReferrer();
    } else if ($string == 'all') {
        return $agent->getAgentString();
    } else {
        return 'Function not suport';
    }
}

function iconfile($string)
{
    if ($string == 'jpg' || $string == 'JPG' || $string == 'jpeg' || $string == 'JPEG' || $string == 'png' || $string == 'PNG') {
        $i = '<i class="fa fa-image text-success"></i>';
    } else if ($string == 'mp4' || $string == 'MP4') {
        $i = '<i class="fa fa-video text-info"></i>';
    } else if ($string == 'pdf' || $string == 'PDF') {
        $i = '<i class="fa fa-file-pdf text-danger"></i>';
    } else if ($string == 'doc' || $string == 'DOC' || $string == 'docx' || $string == 'DOCX') {
        $i = '<i class="fa fa-file-word text-primary"></i>';
    } else if ($string == 'xls' || $string == 'XLS' || $string == 'xlsx' || $string == 'XLSX') {
        $i = '<i class="fa fa-file-excel"></i>';
    } else if ($string == 'mp3' || $string == 'MP3') {
        $i = '<i class="fa fa-file-audio text-warning"></i>';
    }
    return $i;
}

function showblob($string, $blob)
{
    if ($string == 'jpg' || $string == 'JPG' || $string == 'jpeg' || $string == 'JPEG') {
        $i = '<img src="data:image/jpeg;base64,' . base64_encode($blob) . '"/>';
    } else if ($string == 'png' || $string == 'PNG') {
        $i = '<img src="data:image/png;base64,' . base64_encode($blob) . '"/>';
    } else if ($string == 'mp4' || $string == 'MP4') {
        $i = '<video width="320" height="240" controls>
        <source src="data:video/mp4;base64,' . base64_encode($blob) . '" type="video/mp4">
        Your browser does not support the video tag.</video>';
    } else if ($string == 'pdf' || $string == 'PDF') {
        $i = '<iframe src="data:application/pdf;base64,' . base64_encode($blob) . '"/></iframe>';
    } else if ($string == 'doc' || $string == 'DOC' || $string == 'docx' || $string == 'DOCX') {
        $i = '<iframe src="data:application/word;base64,' . base64_encode($blob) . '"/></iframe>';
    } else if ($string == 'xls' || $string == 'XLS' || $string == 'xlsx' || $string == 'XLSX') {
        $i = '<iframe src="data:application/excel;base64,' . base64_encode($blob) . '"/></iframe>';
    } else if ($string == 'mp3' || $string == 'MP3') {
        $i = ' <audio controls>
        <source src=""data:audio/mpeg;base64,' . base64_encode($blob) . '"" type="audio/mpeg">
        Your browser does not support the audio element. </audio> ';
    }
    return $i;
}

function randString($length)
{
    $string = '';
    $possible = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRTUVWXYZ";
    $maxlength = strlen($possible);
    if ($length > $maxlength) {
        $length = $maxlength;
    }
    $i = 0;
    while ($i < $length) {
        $char = substr($possible, mt_rand(0, $maxlength - 1), 1);
        if (!strstr($string, $char)) {
            $string .= $char;
            $i++;
        }
    }
    return $string;
}
