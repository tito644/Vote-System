<?php
// Start the session
//session_start();
include 'includes/conn.php';
include 'includes/session.php';
include 'includes/header.php';
include 'includes/navbar.php';
//include 'includes/scripts.php';




// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "votesystem");

// Retrieve the voter data from the database
$voter_id = $_SESSION['voter'];
$sql = "SELECT * FROM voters WHERE id = '".$_SESSION['voter']."'";
$result = mysqli_query($conn, $sql);

// Check if the query executed successfully
if (!$result) {
   die("Query failed: " . mysqli_error($conn));
}

// Fetch the voter data
$voter = mysqli_fetch_assoc($result);
//
/*
echo "<table class >";
echo "<tr><th>First name</th><th>SSN</th><th>Mobile</th><th>Governorate</th><th>City</th></tr>";

    echo "<tr>";
    echo "<td>" . $voter['firstname'] . "</td>";
    echo "<td>" . $voter['SSN'] . "</td>";
    echo "<td>" . $voter['mobile'] . "</td>";
    echo "<td>" . $voter['Governorate'] . "</td>";
    echo "<td>" . $voter['city'] . "</td>";
    echo "</tr>";

echo "</table>";
*/
//
echo "<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        text-align: left;
        padding: 8px;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    th {
        background-color: #4CAF50;
        color: white;
    }
</style>";
echo "<table>";
echo "<tr>
<th>Name</th>
<th>SSN</th>
<th>Mobile</th>
<th>Governorate</th
><th>city</th>
</tr>";

    echo "<tr>";
    echo "<td>" . $voter['firstname'] . "</td>";
    echo "<td>" . $voter['SSN'] . "</td>";
    echo "<td>" . $voter['mobile'] . "</td>";
    echo "<td>" . $voter['Governorate'] . "</td>";
    echo "<td>" . $voter['city'] . "</td>";
    echo "</tr>";

echo "</table>";

//

// Display the voter data
/*
echo "Welcome, " . $voter['firstname'] . "!<br>";
echo "Your voter ID is: " . $voter['id'] . "<br>";
echo "Your city  is: " . $voter['city'] . "<br>";
echo "Your voter SSN is: " . $voter['SSN'] . "<br>";

echo "Your voter mobile is: " . $voter['mobile'] . "<br>";
echo "Your voter Governorate is: " . $voter['Governorate'] . "<br>";
//echo "Your voter SSN is: " . $voter['SSN'] . "<br>";
*/

?>
<?php include 'includes/footer.php'; ?>

