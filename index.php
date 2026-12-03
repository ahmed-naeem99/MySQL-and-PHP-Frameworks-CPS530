<?php
require 'vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/views');

Flight::route('/', function () {
    $base = 'https://webdev.cs.torontomu.ca/~a10naeem';

    $tasks = [
        ['code' => 'LAB 09A', 'title' => 'Populate Database', 'desc' => 'Creates the travel_photos MySQL table and seeds 10 travel records via procedural mysqli_.', 'url' => "$base/lab09a.php"],
        ['code' => 'LAB 09B', 'title' => 'Chronological Directory', 'desc' => 'Displays all 5 database columns sorted in descending order by date taken.', 'url' => "$base/lab09b.php"],
        ['code' => 'LAB 09C', 'title' => 'Ontario Featured Gallery', 'desc' => 'Filters database rows regionally to display only Ontario travel photos with captions.', 'url' => "$base/lab09c.php"],
        ['code' => 'LAB 09D', 'title' => 'Dynamic Search & Filter', 'desc' => 'Builds live location dropdowns and year radio buttons straight from MySQL.', 'url' => "$base/lab09d.php"],
        ['code' => 'LAB 09E', 'title' => 'Responsive Gallery & Counter', 'desc' => 'Renders an image-only responsive grid paired with a live SQL total asset counter.', 'url' => "$base/lab09e.php"]
    ];

    Flight::render('home', ['tasks' => $tasks]);
});

Flight::start();
