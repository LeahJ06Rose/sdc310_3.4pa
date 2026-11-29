<?php
//Connect to the database
$hostname = "localhost";
$username = "ecpi_user";
$password = "Password1";
$dbname = "sdc310_wk3pa";
$conn = mysqli_connect($hostname, $username, $password, $dbname);

//Establish variables to support add/update/delete
$name = -1;
$dob = "";
$favColor = "";
$favPlace = "";
$nickName = "";

//Variables to determine the type of operation
$add = false;
$edit = false;
$update = false;
$delete = false;

if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $add = isset($_POST['add']);
    $edit = isset($_POST['edit']);
    $update = isset($_POST['update']);
    $delete = isset($_POST['delete']);
}

if($add) {
    //Need to add personal info
    $name = $_POST['name'];
    $dob = $_POST['d_o_b'];
    $favColor = $_POST['fav_color'];
    $favPlace = $_POST['fav_place'];
    $nickName = $_POST['nickname'];

    $addQuery = "INSERT INTO
        personal (Name, DateofBirth, FavoriteColor, FavoritePlace, NickName)
        VALUES ('$name', '$dob', '$favColor', '$favPlace', '$nickName')";
    mysqli_query($conn, $addQuery);

    //Clear all fields
    $name = -1;
    $dob = "";
    $favColor = "";
    $favPlace = "";
    $nickName = "";
}

else if($edit) {
    //Get the user information
    $selQuery = "SELECT * FROM personal WHERE Name = $name";
    $result = mysqli_query($conn, $selQuery);
    $userInfo = mysqli_fetch_assoc($result);

    //Fill in the values to allow for edit
    $name = $userInfo['name'];
    $dob = $userInfo['d_o_b'];
    $favColor = $userInfo['fav_color'];
    $favPlace = $userInfo['fav_place'];
    $nickName = $userInfo['nickname'];
}

else if($update) {
    //Updated values submitted
    $name = $_POST['name'];
    $dob = $_POST['d_o_b'];
    $favColor = $_POST['fav_color'];
    $favPlace = $_POST['fav_place'];
    $nickName = $_POST['nickname'];

    $updQuery = "UPDATE personal SET
        Name = '$name', DateofBirth = '$dob',
        FavoriteColor = '$favColor', FavoritePlace = '$favPlace',
        NickNane = '$nickName' WHERE Name = $name";
    mysqli_query($conn, $updQuery);

    //Clear the fields
    $name = -1;
    $dob = "";
    $favColor = "";
    $favPlace = "";
    $nickName = "";
}

else if ($delete) {
    //Need to delete the selected name
    $delQuery = "DELETE FROM personal WHERE name = $name";
    mysqli_query($conn, $delQuery);
    $name = -1;
}

//Query for all users
$query = "SELECT * FROM personal";
$result = mysqli_query($conn, $query);
?>

<style>
    table {
        border-spacing: 5px;
    }
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    th, td {
        padding: 15px;
        text-align: center;
    }
</style>

<html>
    <head>
        <title>Leah Jones - Week 3 PA</title>
    </head>

    <body>
        <table>
            <tr style="font-size:large;">
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Favorite Color</th>
                <th>Favorite place to visit</th>
                <th>Nick name</th>
                <th></th>
                <th></th>
            </tr>

            <?php while($row = mysqli_fetch_array($result)):; ?>
            <tr>
                <td><?php echo $row["Name"];?></td>
                <td><?php echo $row["DateofBirth"];?></td>
                <td><?php echo $row["FavoriteColor"];?></td>
                <td><?php echo $row["FavoritePlace"];?></td>
                <td><?php echo $row["NickName"];?></td>
                <td>
                    <form method='POST'>
                        <input type="submit" value="Update" name="update">
                        <input type="hidden" 
                        value="<?php echo $row["Name"]; ?>" name = "name">
                    </form>
                </td>
                <td>
                    <form method='POST'>
                        <input type="submit" value="Delete" name="delete">
                        <input type="hidden" 
                        value="<?php echo $row["Name"]; ?>" name = "name">
                    </form>
                </td>
            </tr>
            <?php endwhile;?>
        </table>
        <form method='POST'>
            <input type="hidden" value="<?php echo $name; ?>" name="name">
            <h3>Enter your name: <input type="text" name="name" 
                value="<?php echo $name; ?>"></h3>
            <input type="hidden" value="<?php echo $dob; ?>" name="d_o_b">
            <h3>Enter your date of birth: <input type="text" name="d_o_b" 
                value="<?php echo $dob; ?>"></h3>
            <input type="hidden" value="<?php echo $favColor; ?>" name="fav_color">
            <h3>Enter your favorite color: <input type="text" name="fav_color" 
                value="<?php echo $favColor; ?>"></h3>
            <input type="hidden" value="<?php echo $favPlace; ?>" name="fav_place">
            <h3>Enter your favorite place: <input type="text" name="fav_place" 
                value="<?php echo $favPlace; ?>"></h3>
            <input type="hidden" value="<?php echo $NickName; ?>" name="nickName">
            <h3>Enter your nick name: <input type="text" name="nickName" 
                value="<?php echo $nickName; ?>"></h3>
            <?php if (!$edit): ?>
                <input type="submit" value="Add personal info" value="add">
            <?php else: ?>
                <input type="submit" value="Update personal info" value="update">
            <?php endif; ?>
    </body>
</html>