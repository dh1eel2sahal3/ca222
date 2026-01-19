<?php
include "connection.php";

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT * FROM just_students
        WHERE id LIKE '%$search%'
        OR fullname LIKE '%$search%'
        OR class LIKE '%$search%'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Students</title>
</head>
<body>

<h2>Students List (Live Search)</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search by ID, Name, Class"
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Sex</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Reg Date</th>
    <th>Class</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['sex']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><?php echo $row['reg_date']; ?></td>
    <td><?php echo $row['class']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
