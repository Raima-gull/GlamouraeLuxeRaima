<?php
include("./conn.php");

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $getImageQuery = "SELECT JewelleryImage FROM AddJewellery WHERE JewelleryId = $id";
    $imageResult = mysqli_query($connection, $getImageQuery);
    $imageRow = mysqli_fetch_assoc($imageResult);
    $imagePath = $imageRow['JewelleryImage'];

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    $deleteQuery = "DELETE FROM AddJewellery WHERE JewelleryId = $id";
    if (mysqli_query($connection, $deleteQuery)) {
        header("Location: ShowJewellery.php?successmsg=Product deleted successfully");
    } else {
        header("Location: ShowJewellery.php?errormsg=Failed to delete product");
    }
} else {
    header("Location: ShowJewellery.php?errormsg=Invalid Request");
}
?>
