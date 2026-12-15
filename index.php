<?php

//declare(strict_types=1);

require_once(__DIR__ . '/rooms.php');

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
            <?php foreach ($rooms as $room) : ?>
                <article class="room">
                    <h3><?php echo $room['type'] ?></h3>
                    <p>Price per night: <?php echo $room['price'] ?></p>
                </article>
            <?php
            endforeach; ?>

        </section>
    </main>
    <footer>

    </footer>
</body>

</html>