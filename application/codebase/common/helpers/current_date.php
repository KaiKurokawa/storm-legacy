<?php
require_once __DIR__ . "/../bootstrap.php";

useAppLocale('windows');
$monthes = array(
    '01' => 'Январь',
    '02' => 'Февраль',
    '03' => 'Март',
    '04' => 'Апрель',
    '05' => 'Май',
    '06' => 'Июнь',
    '07' => 'Июль',
    '08' => 'Август',
    '09' => 'Сентябрь',
    '10' => 'Октябрь',
    '11' => 'Ноябрь',
    '12' => 'Декабрь'
);


//date.timezone;
useAppTimezone('utc');
$date_now = date('Y-m-d');


$date_array_now = explode("-", $date_now);

$month_now = $date_array_now[1];
$day_now = $date_array_now[0];
$year_now = $date_array_now[2];

$m_1 = $time_array_1[1];
$m1 = $time_array1[1];
$m3 = $time_array3[1];

$date_v4era = $time_array_1[0];
$date_zavtra = $time_array1[0];
$date_posle = $time_array3[0];
$segodnya = $date_array_now[0] . " " . $monthes[$month_now] . " " . $date_array_now[2] . " г.";
$zavtra = $date_zavtra . " " . $monthes[$m1] . " " . $date_array_now[2] . " г.";

echo $monthes[$month_now] . "-";
echo $day_now . "-";
echo $year_now;

if ($day_now < 10) {
    $day_now_without_0 = str_replace('0', '', $day_now);
}
echo "<br>" . $day_now_without_0;
