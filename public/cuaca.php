<section>
    <?php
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

    curl_close($ch);
    $data = json_decode($response);
    // print_r($data);

    $currentTime = time();
    ?>
    <style>
        body {
            font-family: Arial;
            font-size: 0.95em;
            color: #929292;
        }

        .report-container {
            border: #e0e0e0 1px solid;
            padding: 20px 40px 40px 40px;
            border-radius: 2px;
            width: 550px;
            margin: 0 auto;
        }

        .weather-icon {
            vertical-align: middle;
            margin-right: 20px;
        }

        .weather-forecast {
            color: #212121;
            font-size: 1.2em;
            font-weight: bold;
            margin: 20px 0px;
        }

        span.min-temperature {
            margin-left: 15px;
            color: #929292;
        }

        .time {
            line-height: 25px;
        }
    </style>
    <div class=" report-container">
        <!-- <h2><?php echo $data->name; ?> Cuaca Hari Ini</h2> -->
        <h2> Cuaca Hari Ini</h2>
        <div class="time">
            <div><?php echo date("l g:i a", $currentTime); ?></div>
            <div><?php echo date("jS F, Y", $currentTime); ?></div>
            <div><?php echo ucwords($data->weather[0]->description); ?></div>
        </div>
        <div class="weather-forecast">
            <img src="http://openweathermap.org/img/w/<?php echo $data->weather[0]->icon; ?>.png" class="weather-icon" />
            <?php echo round($data->main->temp_max - 273.15); ?>&deg; C
            <span class="min-temperature"><?php echo round($data->main->temp_min - 273.15); ?>&deg; C</span>
        </div>
        <div class="time">
            <div>Humidity: <?php echo $data->main->humidity; ?> 8
            </div>
            <div>Wind: <?php echo $data->wind->speed; ?> km/h
            </div>
        </div>
    </div>
</section>