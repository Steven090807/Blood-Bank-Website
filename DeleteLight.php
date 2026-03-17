<?php
    $conn = new mysqli('127.0.0.1:3307', 'root', '', 'test');

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);        
        $sql = "DELETE FROM `donor_info` WHERE id = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>window.alert('Data deleted successfully.');window.location.href='DonorPageLight.php';</script>";                
                exit();
            } else {
                echo "Failed: " . mysqli_stmt_error($stmt);
            }
            
            mysqli_stmt_close($stmt);
        } else {
            echo "Failed to prepare statement: " . mysqli_error($conn);
        }
    }
?>
