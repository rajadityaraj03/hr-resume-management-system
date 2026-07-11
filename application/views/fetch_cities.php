<?php
$conn = mysqli_connect("localhost", "u502682158_makoons_hr", "p?IguW3718$9", "u502682158_makoons_hr");

$keyword = $_POST['keyword'];

$sql = "SELECT city_name, state_name FROM cities WHERE city_name LIKE '%$keyword%' LIMIT 50";
$res = mysqli_query($conn, $sql);
echo '<option value="">Select City</option>';

while ($row = mysqli_fetch_assoc($res)) {
    echo '<option value="'.$row['city_name'].'">
            '.$row['city_name'].' - '.$row['state_name'].'
          </option>';
}