<?php
// Coded by Fikiri Mwasenga - MUST
$servername = "localhost";
$username = "root";
$password = ""; // Acha wazi kama unatumia XAMPP ya kawaida
$dbname = "constitution_chatbot_db";

// Kutengeneza muunganisho (Connection)
$conn = new mysqli($servername, $username, $password, $dbname);

// Kuangalia kama muunganisho umefeli
if ($conn->connect_error) {
    die("Muunganisho wa Database Umefeli: " . $conn->connect_error);
}

// Kuhakikisha herufi za Kiswahili (mabano, lafudhi) zinasomeka vizuri
$conn->set_charset("utf8mb4");
?>