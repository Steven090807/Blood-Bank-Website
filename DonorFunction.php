
<?php
    $conn = new mysqli('127.0.0.1:3307', 'root', '', 'test');

	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

    if (isset($_POST['addDonateNumber'])) {
            $DonateNumber = $_POST['DonateNumber'] + 1;
        } else {
            $DonateNumber = 1;
        }

        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            if (isset($_POST['addDonateNumber'])) {
                $DonateNumber = $_POST['DonateNumber'] + 1;
            } else {
                $DonorName = $_POST['name'];
                $Email = $_POST['email'];
                $Phonenumber = $_POST['phonenumber'];
                $Age = $_POST['age']; 
                $Gender = $_POST['gender']; 
                $BloodType = $_POST['bloodType']; 
                $DonateNumber = $_POST['DonateNumber']; 

                $stmt = $conn->prepare("INSERT INTO donor_info (name, email, phonenumber, age, gender, bloodType, donorDonateNumber) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiissi", $DonorName, $Email, $Phonenumber, $Age, $Gender, $BloodType, $DonateNumber);

                if ($stmt->execute()) {
                    header("Location: DonorPage.php");
                    $stmt->close();
                } else {
                    echo "Error: " . $stmt->error;
                }      
            }
        }
?>