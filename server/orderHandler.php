<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $game_id = $_POST['game_id'];
  $player_id = $_POST['player_id'];
  $nominal = $_POST['nominal'];
  $price = $_POST['price'];
  $method = $_POST['payment_method'];

  $query = "INSERT INTO orders (user_id, game_id, player_id, nominal, price, payment_method, status, created_at)
            VALUES (1, '$game_id', '$player_id', '$nominal', '$price', '$method', 'pending', NOW())";

  if (mysqli_query($conn, $query)) {
    header("Location: ../payment.html");
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
