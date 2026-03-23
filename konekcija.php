<?php

$conn = new mysqli("localhost", "root", "", "web");

if($conn->connect_error){
    die("Konekcija nije uspjesna: " . $conn->connect_error);
}else{
    //echo "Konekcija je uspjesna";
}