<?php
// Allow API access
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Get city name
$cityname = $_GET['cityname'] ?? 'Putalibazar';

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'Weather');

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Create table if not exists
$sql1 = "CREATE TABLE IF NOT EXISTS weather (
    cityname VARCHAR(200) PRIMARY KEY,
    citytemp VARCHAR(200),
    citytime VARCHAR(200),
    citydate VARCHAR(200),
    windspeed VARCHAR(200),
    feelslike VARCHAR(200),
    humidity VARCHAR(200),
    pressure VARCHAR(200),
    weathercondition VARCHAR(200)
)";
mysqli_query($conn, $sql1);

// Check if city already exists
$sql_check = "SELECT * FROM weather WHERE cityname = '$cityname'";
$check_result = mysqli_query($conn, $sql_check);

$city_exists = false;

if ($row = mysqli_fetch_assoc($check_result)) {
    $city_exists = true;
    $stored_time = strtotime($row['citydate'] . ' ' . $row['citytime']);

    // If data is less than 2 hours old → return cached data
    if (time() - $stored_time < 7200) {
        echo json_encode([
            'cityname'  => $row['cityname'],
            'temp'      => $row['citytemp'],
            'time'      => $row['citytime'],
            'date'      => $row['citydate'],
            'windspeed' => $row['windspeed'],
            'feels'     => $row['feelslike'],
            'humidity'  => $row['humidity'],
            'pressure'  => $row['pressure'],
            'condition' => $row['weathercondition']
        ]);
        mysqli_close($conn);
        exit;
    }
}

// Fetch fresh data from OpenWeather API
$json = file_get_contents(
    "https://api.openweathermap.org/data/2.5/weather?q=$cityname&appid=09ac49799922bd9132c4af2b26e52268&units=metric"
);

$result = json_decode($json, true);

if (!$result || $result['cod'] != 200) {
    echo json_encode(['error' => 'City not found']);
    exit;
}

// Extract data
$fulltime  = $result['dt'] + $result['timezone'];
$city      = $result['name'];
$citytemp  = $result['main']['temp'];
$citytime  = date('H:i:s', $fulltime);
$citydate  = date('Y-m-d', $fulltime);
$windspeed = $result['wind']['speed'];
$feelslike = $result['main']['feels_like'];
$humidity  = $result['main']['humidity'];
$pressure  = $result['main']['pressure'];
$condition = $result['weather'][0]['main'];

// UPDATE if city exists, else INSERT
if ($city_exists) {
    $sql2 = "UPDATE weather SET
        citytemp = '$citytemp',
        citytime = '$citytime',
        citydate = '$citydate',
        windspeed = '$windspeed',
        feelslike = '$feelslike',
        humidity = '$humidity',
        pressure = '$pressure',
        weathercondition = '$condition'
        WHERE cityname = '$city'";
} else {
    $sql2 = "INSERT INTO weather (
        cityname, citytemp, citytime, citydate,
        windspeed, feelslike, humidity, pressure, weathercondition
    ) VALUES (
        '$city', '$citytemp', '$citytime', '$citydate',
        '$windspeed', '$feelslike', '$humidity', '$pressure', '$condition'
    )";
}

mysqli_query($conn, $sql2);

// Return updated data
echo json_encode([
    'cityname'  => $city,
    'temp'      => $citytemp,
    'time'      => $citytime,
    'date'      => $citydate,
    'windspeed' => $windspeed,
    'feels'     => $feelslike,
    'humidity'  => $humidity,
    'pressure'  => $pressure,
    'condition' => $condition
]);

mysqli_close($conn);
?>
