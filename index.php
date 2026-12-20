<?php

declare(strict_types=1);

require_once(__DIR__ . '/rooms.php');
require_once(__DIR__ . '/features.php');

$error = '';
$roomAvailabilityDates = '';
$totalNights = '';
$arrivalDate = '';
$departureDate = '';
$totalDates = '';

if (isset($_POST['roomType'], $_POST['arrival'], $_POST['departure'])) :
    //htmlspecialchars()
    $arrival = $_POST['arrival'];
    $departure = $_POST['departure'];
    $roomType = $_POST['roomType'];
    if ($_POST['departure'] <= $_POST['arrival']) {
        $error = "Departure-date must be later than arrival-date";
    } elseif ($_POST['departure'] < '2027-01-01' || $_POST['departure'] > '2027-01-31' || $_POST['arrival'] < '2027-01-01' || $_POST['arrival'] > '2027-01-31') {
        $error = 'We only have rooms in january!';
    } else {
        //$roomAvailabilityDates = 'The dates are valid!';
        $arrivalDate = new dateTime($_POST['arrival']);
        $departureDate = new dateTime($_POST['departure']);
        $totalDates = date_diff($arrivalDate, $departureDate);
        $totalNights = $totalDates->days;
    }
endif;

//$database = new PDO('sqlite:' . __DIR__ . '/hotelBookings.db');
$database = new PDO('sqlite:hotelBookings.db');

$database->exec("CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY,
    room_type VARCHAR(10) NOT NULL,
    arrival DATE NOT NULL,
    departure DATE NOT NULL
)");

if ($totalNights != '') :

    $statement = $database->prepare(
        "SELECT * FROM bookings 
    WHERE room_type = :roomType 
    AND arrival < :departure 
    AND departure > :arrival"
    );
    $statement->bindParam(':roomType', $roomType, PDO::PARAM_STR);
    $statement->bindParam(':departure', $departure, PDO::PARAM_STR);
    $statement->bindParam(':arrival', $arrival, PDO::PARAM_STR);
    $statement->execute();

    $bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
    //var_dump($bookings);
    if (count($bookings) > 0) {
        $error = "The room is booked unfortunately";
    } else {
        $roomAvailabilityDates = "The room is free!";
    }
endif;



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlantis-hotel</title>
    <link rel="stylesheet" href="/stylesheet.css">
</head>

<body>
    <header>
        <nav>
            <a href="#rooms">Rooms</a>
            <a href="/about.php">About</a>
            <a href="/contact.php">Contact</a>
        </nav>
    </header>
    <main>
        <section class="hero">
            <h1>Welcome to Atlantis-hotel!</h1>
        </section>
        <section class="rooms" id="rooms">
            <h2>The rooms of Atlantis</h2>
            <div class="cards">
                <?php foreach ($rooms as $room) : ?>
                    <article class="room">

                        <div class="roomImage">
                            <img src="<?php echo $room['image']; ?>" alt="<?php echo $room['type'] . 'room image'; ?>">
                        </div>
                        <div class="roomInfo">
                            <h3><?php echo $room['type']; ?></h3>
                            <p>Price per night: <?php echo $room['price']; ?></p>
                            <p>Description: <?php echo $room['description']; ?></p>
                        </div>
                    </article>
                <?php
                endforeach; ?>
            </div>
            <div class="booking" id="booking">
                <h4>Booking:</h4>
                <form action="#booking" method="post">
                    <label for="roomType">Room type:</label>
                    <select name="roomType" id="roomType">
                        <?php foreach ($rooms as $room) : ?>
                            <option value="<?php echo $room['type']; ?>"><?php echo $room['type']; ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="arrival">Select arrival date:</label>
                    <input type="date" id="arrival" name="arrival" min="2027-01-01" max="2027-01-31" required>
                    <label for="departure">Select departure date:</label>
                    <input type="date" id="departure" name="departure" min="2027-01-01" max="2027-01-31" required>
                    <br>
                    <!--DRY-->
                    <?php foreach ($featureGrids as $category => $features) :
                        echo $category . ': '; ?>
                        <ul>
                            <?php foreach ($features as $key => $value) : ?>
                                <label for="<?php echo $category . ': ' . $key; ?>"><?php echo $value ?></label>
                                <input type="checkbox" id="<?php echo $category . ': ' . $key; ?>" name="features[]" value="<?php echo $value; ?>">
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                    <button type="submit">Check if the room is free</button>
                    <p><?php echo $error; ?></p>
                    <p><?php echo $roomAvailabilityDates ?></p>
                    <p><?php if ($totalNights != '') :
                            echo 'Total nights: ' . $totalNights . '.';
                            foreach ($rooms as $room) :
                                $reservedRoom = $_POST['roomType'];
                                if ($room['type'] === $reservedRoom) :
                                    $reservedPrice = ($room['price'] * $totalNights);
                                    echo ' Price: ' . $reservedPrice . '. ';
                                endif;
                            endforeach;
                            echo 'Room type: ' . $reservedRoom . '.';
                        endif; ?> </p>
                </form>
            </div>

        </section>
    </main>
    <footer>
        <p>asdsa</p>
        <p>adsadas</p>
        <p>adsadas</p>
        <p>adsadas</p>
        <p>adsadas</p>
        <p>adsadas</p>
        <p>adsadas</p>
    </footer>
</body>

</html>