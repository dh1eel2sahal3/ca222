<?php
include "connection.php";

if (isset($_POST['save'])) {
    $id = $_POST['student_id'];
    $name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $class = $_POST['class_code'];

    $sql = "INSERT INTO just_students
    (student_id, full_name, gender, phone, address, reg_date, class_code)
    VALUES
    ('$id','$name','$gender','$phone','$address',NOW(),'$class')";

    mysqli_query($conn, $sql);
    header("Location: select.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Insert Student</title></head>
<body>

<h2>Add Student</h2>

<form method="POST">
    ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="full_name" required><br><br>
    Gender:
    <select name="gender">
        <option>male</option>
        <option>female</option>
    </select><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Address: <input type="text" name="address"><br><br>
    Class: <input type="text" name="class_code" value="CA222"><br><br>

    <button type="submit" name="save">Save</button>
</form>

</body>
</html>
