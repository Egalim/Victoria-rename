<?php

    $connect = mysqli_connect('localhost', 'root', 'root', 'victoria');

    if (!$connect) {
        die('Error connect to DataBase');
    }
