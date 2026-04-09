<?php

    include("dbconnect.php");

    if(isset($_POST['send'])){
        $pname = $_POST['pname'];
        $desc = $_POST['pdesc'];

        $query = "INSERT INTO product_categories(category_name, description) VALUES('$pname','$desc')";
        if(mysqli_query($conn,$query)){
            echo "
                <script>
                    alert('Data Inserted Successfully')
                    window.open('Read.php','_self')
                </script>
            ";
        }
    }
        if(isset($_GET['deltbtn'])){
        $id = $_GET['deltbtn'];
        $que = "DELETE FROM product_categories WHERE id=$id"; 
        if(mysqli_query($conn,$que)){
            echo "
                <script>
                    alert('Data Delete Successfully')
                    window.open('Read.php','_self')
                </script>
            ";
        }
    }

    if(isset($_POST['update'])){
        $pname = $_POST['pname'];
        $pdesc = $_POST['pdesc'];
        $pid = $_POST['sid'];

        $updatequery = "UPDATE product_categories SET category_name='$pname', description='$pdesc' WHERE id=$pid";

        if(mysqli_query($conn,$updatequery)){
            echo "
                <script>
                    alert('Data Updated Successfully')
                    window.open('Read.php','_self')
                </script>
            ";
        }
    }
?>