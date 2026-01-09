<?php include 'db.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM weather_records WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $temp = $_POST['temperature'];
    $conn->query("UPDATE weather_records SET temperature='$temp' WHERE id=$id");
    header("Location:view.php");
}
?>

<form method="POST">
Temperature:
<input type="text" name="temperature" value="<?= $data['temperature'] ?>">
<button name="update">Update</button>
</form>
