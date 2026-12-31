<?php 
require __DIR__ . '/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  try{
  $name = htmlspecialchars($_POST['name' ??""] );
  $price = htmlspecialchars($_POST['price' ?? ""]);
  $city = htmlspecialchars($_POST['city'?? ""]);
    $sql = "INSERT INTO exam_hotels(hotel_name, price , city_id) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name,$price,$city]);
    header('Location:index.php');
    exit;
  }catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Something went wrong. Please try again.'); 
}
  }
?>
<!DOCTYPE html>
<html>
<head>>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Hotels</h1>
<form action="index.php" method="POST">
Name: <input type="text" name="name"><br>
Price: <input type="number" name="price"><br>
City ID :<input type="number" name="city"><br>
<button type="submit">Add</button>
</form>
<?php
 $sql = "SELECT exam_hotels.hotel_name, exam_hotels.price , exam_cities.city_name FROM exam_hotels 
          INNER JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id;";
 $stmt = $pdo->query($sql);
 $hotels = $stmt ->fetchall();
?>
<table>
  <tr>
    <th>Hotel Name</th>
    <th>Price</th>
    <th>City Name</th>
  </tr>
  <?php foreach($hotels as $hotel):?>
  <tr>
    <th><?=htmlspecialchars($hotel['hotel_name']);?></th>
    <th><?=htmlspecialchars($hotel['price']);?></th>
    <th><?=htmlspecialchars($hotel['city_name']);?></th>
    </tr>
    <?endforeach?>

</body>
</html>