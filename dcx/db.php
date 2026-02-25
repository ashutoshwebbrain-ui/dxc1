<?php
    $conn = new pdo("mysql:host=localhost;dbname=dxc;","root","",[
        PDO::ATTR_ERRMODE =>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // if($conn){
    //     echo"we are connected";
    // }