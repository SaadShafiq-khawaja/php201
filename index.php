<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "curd";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management System</title>
</head>
<body>
    <h1>Product Management System</h1>
    <div>
        <?php
        if(isset($_POST['product-add'])){
            $name = $_POST['name'];
            $size= $_POST['size'];
            $color = $_POST['color'];
            $imageName = $_FILES['image']['name'];
            $imageTmp  = $_FILES['image']['tmp_name'];
            $imageSize = $_FILES['image']['size'];
            $imageErr  = $_FILES['image']['error'];
            $uploadpath = "assets/images/" . $imageName;
            move_uploaded_file($imageTmp,$uploadpath);


            $query = "INSERT INTO products(name,size,color,image) VALUES ('$name', '$size', '$color', '$uploadpath')";
            $data = mysqli_query($conn, $query);
            echo "Your Product has been updated";
        }
        
        ?>
        <form action="" method = "post" enctype="multipart/form-data">
        <div>
        <label for="name">Product Name</label>
        <input type="text" name="name" placeholder="Enter Product Name">
        </div>
        <div>
        <label for="price">Product Size</label>
        <input type="text" name="size" placeholder="Enter Product Size">
        </div>
        <div>
        <label for="color">Product Color</label>
        <input type="text" name="color" placeholder="Enter Product Color">
        </div>
        <div>
        <label for="image">Upload Image</label>
        <input type="file" name="image" placeholder="Enter Product Image">
        </div>
        <div>
            <button type = "submit" name="product-add"> Add Product</button>
        </div>

        </form>
    </div>
    <div>
        <table border="1px black">
        <tr>
            <th>Product Name</th>
            <th>Product Size</th>
            <th>Product Color</th>
        </tr>
        <?php
        $query = "SELECT * FROM products";
        $data = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($data)){
            ?>
            <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['size']; ?></td>
            <td><?php echo $row['color']; ?></td>
            <td>
                <img src="<?= $row['image'] ?>" width="100">
            </td>
        </tr>
        <?php
        }
        ?>

        </table>
    </div>
</body>
</html>
