index.php
<?php

require __DIR__ . "/connect.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    try{
    $hotelName = $_POST['hotelName'];
    $price = $_POST['prices'];

    $sql  = "INSERT INTO exam_hotel (hotelNames, price) VALUES(?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hotelName,$price]);


    

    }catch (PDOException $e) {
    error_log($e->getMessage()); // the real error, kept private
    // exit('Something went wrong. Please try again.'); // a 
    
}

header('Location: index.php');
exit;


}

$sql = "SELECT * FROM exam_hotel";
$stmt = $pdo->query($sql);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel TABLE</title>

    <link rel="stylesheet" href="style.css">
</head>
<h1>Hotel Table Management</h1>
<body>
    <form method = "POST">
  <label for="hotelName">hotelName:</label><br>
  <input type="text" id="hotelName" name="hotelName"><br>

  <label for="prices">prices:</label><br>
  <input type="text" id="price" name="price">

    <input type="submit">
  <!-- <button type="submit">submit</button> -->

</form>





<div class="cards">
    <?php foreach($hotel as $city): ?>

        <div class="card">
            <h3>hotelName: <?= htmlspecialchars($hotel['hotelNames'])?></h3>
            <p>price : <?= htmlspecialchars($hotel['price'])?></p>

            <a href="update.php?id=<?= $hotel['cityId'] ?>">Update</a>

            <a href="delete.php?id=<?= $hotel['cityId'] ?>"
            onclick="return confirm('Are you sure you want to delete this city?')">
            Delete
            </a>

        </div>

    <?php endforeach; ?>
</div>


</body>
</html>

























