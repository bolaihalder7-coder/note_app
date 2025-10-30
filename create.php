<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    include 'db.php';

     if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $sql = "INSERT INTO users (name) VALUES ('$name')";

        if($conn->query($sql) === true)
        {
            echo "Record inserted successfully.";
         }else{
           echo "Error inserting record: " . $conn->error;

        }
    }
    $conn->close();
   ?>
    <form method="POST">
        <input type="text" name="name" required placeholder="Enter item name">
        <button type="submit">Save</button>
    </form>

</body>
</html>
<head>