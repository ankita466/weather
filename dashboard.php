<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$apiKey = "aacb7779c864629ac30a2310b5d177b8"; // put your API key
$weatherData = null;
$error = "";

// Default background
$bgImage = "https://images.unsplash.com/photo-1501973801540-537f08ccae7b";

if(isset($_POST['city'])){
    $city = trim($_POST['city']);

    if(!empty($city)){
        $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid=$apiKey&units=metric";
        $response = @file_get_contents($url);

        if($response === FALSE){
            $error = "City not found or API issue!";
        } else {
            $weatherData = json_decode($response, true);

            if($weatherData['cod'] != 200){
                $error = "City not found!";
            } else {

                $condition = strtolower($weatherData['weather'][0]['main']);

                if($condition == "clear"){
                    $bgImage = "https://images.unsplash.com/photo-1502082553048-f009c37129b9";
                }
                elseif($condition == "clouds"){
                    $bgImage = "https://images.unsplash.com/photo-1501630834273-4b5604d2ee31";
                }
                elseif($condition == "rain"){
                    $bgImage = "https://images.unsplash.com/photo-1501691223387-dd0500403074";
                }
                elseif($condition == "snow"){
                    $bgImage = "https://images.unsplash.com/photo-1608889175123-8ee362201f81";
                }
                elseif($condition == "thunderstorm"){
                    $bgImage = "https://images.unsplash.com/photo-1500673922987-e212871fec22";
                }
            }
        }
    } else {
        $error = "Please enter a city!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Weather Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body style="background: url('<?php echo $bgImage; ?>') no-repeat center center fixed; background-size: cover;">

<div class="overlay">

<h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
<a href="logout.php">Logout</a>

<h1>🌦 Weather Dashboard</h1>

<form method="POST">
    <input type="text" name="city" placeholder="Enter city name">
    <button>Search</button>
</form>

<?php
if(!empty($error)){
    echo "<p class='error'>$error</p>";
}

if($weatherData && $weatherData['cod']==200){

    echo "<h2>".$weatherData['name'].", ".$weatherData['sys']['country']."</h2>";

    echo "<div class='weather-top'>";

    echo "<div class='item'>
            <img src='https://cdn-icons-png.flaticon.com/512/869/869869.png'>
            <p>".$weatherData['main']['temp']." °C</p>
          </div>";

    echo "<div class='item'>
            <img src='https://cdn-icons-png.flaticon.com/512/1163/1163661.png'>
            <p>".$weatherData['weather'][0]['main']."</p>
          </div>";

    echo "<div class='item'>
            <img src='https://cdn-icons-png.flaticon.com/512/4148/4148460.png'>
            <p>".$weatherData['main']['humidity']."%</p>
          </div>";

    echo "<div class='item'>
            <img src='https://cdn-icons-png.flaticon.com/512/414/414927.png'>
            <p>".$weatherData['main']['pressure']." hPa</p>
          </div>";

    echo "<div class='item'>
            <img src='https://cdn-icons-png.flaticon.com/512/553/553416.png'>
            <p>".$weatherData['wind']['speed']." m/s</p>
          </div>";

    echo "</div>";
}
?>

</div>

</body>
</html>