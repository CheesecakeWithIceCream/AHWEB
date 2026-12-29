<?php
$con = mysqli_connect("localhost","root","","volcanoes");
$name = $_GET['Name'];
$country = $_GET['Country'];
$sql = "SELECT * FROM volcanoes WHERE name LIKE '%" . $name . "%' AND Country = '". $country . "'";
echo $sql . "<br>";

if ($result = mysqli_query($con, $sql)) {
  if (mysqli_num_rows($result) > 0){
	echo "Returned rows are: " . mysqli_num_rows($result);
	
	// new code here
	echo "<br>";
	echo "<table border=1>";
	while($row = $result->fetch_assoc()) {
		echo "<tr>";
		echo "<td>" . $row["Volcano_ID"] . "</td>";
		echo "<td>" . $row["Name"] . "</td>";
		echo "<td>" . $row["Country"]. "</td>";
		echo "</tr>";
	}
  // end of new code 

  } else {
	  echo "There are no results.";
  }
} 
?>