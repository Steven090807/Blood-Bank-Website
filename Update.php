<?php
	$conn = new mysqli('127.0.0.1:3307', 'root', '', 'test');

	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	$id = $_GET['id'] ?? null;

	if (!$id) {
		die("Error: No ID provided");
	}	

	if (!empty($_POST['email'])) {
        $Email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
            if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Please enter a valid email address.";
            }
            elseif (!preg_match('/@(gmail\.com)$/', $Email)) {
                $errors['email'] = "Email must end with gmail.com";
            }
        }
    }

    if (empty($_POST['phonenumber'])) {
        $errors['phonenumber'] = "Phone number is required.";
    } else {
        $Phonenumber = $_POST['phonenumber'];
        if (!preg_match('/^\+60[0-9]{9,10}$/', $Phonenumber)) {
            $errors['phonenumber'] = "Phone number must start with +60 and contain 9 or 10 digits.";
        }
    }

	if (empty($Age) || !is_numeric($Age) || $Age < 0 || $Age > 120) {
        $errors['age'] = "Please enter a valid age between 0 and 120.";
    }
	
	$DonateNumber = 1; 

	if ($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST['addDonateNumber'])) {
            $DonateNumber = $_POST['DonateNumber'] + 1;
            $stmt = $conn->prepare("UPDATE donor_info SET donorDonateNumber = ? WHERE id = ?");
            $stmt->bind_param("ii", $DonateNumber, $id);
            $stmt->execute();
            $stmt->close();
        } elseif (isset($_POST['minusDonateNumber'])) {
            $DonateNumber = $_POST['DonateNumber'] - 1;
            $stmt = $conn->prepare("UPDATE donor_info SET donorDonateNumber = ? WHERE id = ?");
            $stmt->bind_param("ii", $DonateNumber, $id);
            $stmt->execute();
            $stmt->close();

		}else {
            $DonorName = $conn->real_escape_string($_POST["name"]);
			$Email = $conn->real_escape_string($_POST["email"]);
			$PhoneNumber = $conn->real_escape_string($_POST["phonenumber"]);
			$Age = (int)$_POST["age"];
			$Gender = $conn->real_escape_string($_POST["gender"]);
			$BloodType = $conn->real_escape_string($_POST["bloodType"]);

            $stmt = $conn->prepare("UPDATE donor_info SET name = ?, email = ?, phonenumber = ?, age = ?, gender = ?, bloodType = ? WHERE id = ?");
        	$stmt->bind_param("ssiissi", $DonorName, $Email, $PhoneNumber, $Age, $Gender, $BloodType, $id);

            if ($stmt->execute()) {
                header("Location: DonorPage.php");
                $stmt->close();
                exit;
            } else {
                echo "Error: " . $stmt->error;
            }
        }
    }		

	$sql = "SELECT * FROM donor_info WHERE id = ? LIMIT 1";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("i", $id);
	$stmt->execute();
	$result = $stmt->get_result();
	$row = $result->fetch_assoc();

	if (!$row) {
		die("Error: Donor not found");
	}

	$stmt->close();
	$conn->close();
?>


<html>
    <head>
        <title>Blood Bank</title>
        <style>
            body {
                background-image: url('DarkPage2.jpeg');                
                background-repeat: no-repeat;
                font-family: 'Montserrat'; 
                background-size: cover;                             
                flex-direction: column;  
				justify-content: center;
				align-items: center;                
                display: flex;             
                margin: 0;  				                                            
            }
            header {
                position: fixed;
                width: 100%;
                padding: 0% 5%;
                height: 8%;
                top: 0;
                left: 0;
                display: flex;
                background-color: #B41C1C;  
				box-shadow: 0 0px 10px rgba(255, 255, 255, 0.35);            
                z-index: 100;
            }
			.background {
				margin-top: -10px;
                border-radius: 35px;
                box-shadow: 0 5px 35px rgba(255, 255, 255, 0.35);                     
                width: 1100px;                
                min-height: 460px;                                   
            }
            .LightMode {
				display: inline-flex;
				justify-content: center;
                align-items: center;	
				width: 30px;
				height: 30px;
				background: #fff;
				border-radius: 100px;			
				margin-left: 30px;
                margin-top: 24px;
			}
            .Logo{
                display: flex;
				justify-content: center;	
                align-items: center;
				width: 30px;
				height: 30px;
				background: #FFFFFF;
				border-radius: 100px;			
                margin-top: 24px;
            }	
            .context form {
				max-width: 40rem;
				margin-top: -10px;
                margin-left: 240px;		
			}
			.context form .input-box {
				position: relative;
				display: flex;				
				flex-wrap: wrap;
			}
			.context form .input-box .input-field {
				position: relative;
				width: 48%;
				margin: -5px 1;				
			}
			.context form .input-box .input-field input,
			.context form .textarea-field textarea {
				width: 100%;
				height: 40%;
				padding: 1.5rem;
				font-size: 18px;
				color: #000000;
				border-radius: 7px;
				border: 3px solid #512da8;
			}
			.DeleteBtn a {
				position: relative;
				display: inline-flex;
                align-items: center;
				justify-content: center;	
				background-color: #512da8;
				border-radius: 10px;			
				text-decoration: none;
				font-weight: 600;
				width: 80px; 
				height: 32px;
				color: #FFFFFF;
				z-index: 1;				
			}
            .bottom {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                box-shadow: 0 0px 10px rgba(255, 255, 255, 0.35);  
                background-color: #E51D1D;
                color: white;
                text-align: center;
                padding: 15px 0;
                z-index: 100;
            }
        </style>
    </head>
    <body>
		<header>
            <div class="Logo" style="margin-top: 17px; margin-right: 10px;">
                <a href=""><img src="/IMG/blood-24.png" alt="Light Mode"></a>
            </div>
            <h1 style="color: white; margin-top: 13px; font-family: 'Times New Roman'">Blood Bank</h1>
			<a href="DonorPage.html" style="font-weight: 500; font-size: 20px; color: #48269B; margin-left: 50px; margin-top: 21px; text-decoration: none;">Home</a>  
			<a href="#" style="color: white; margin-left: 40px;  margin-top: 25px; text-decoration: none;">Donor Data</a>  
			<a href="LoginPage.php" style="margin-left: 832px;  margin-top: 19px;"><img src="/IMG/Logout.png"></a>  
			<a href="LoginPage.php" style="color: white; margin-left: 5px; margin-top: 20px; text-decoration: none;">Logout</a>  
            <div class="LightMode" style="margin-top: 15px;">
                <a href="UpdateLight.php"><img src="/IMG/light.png" alt="Light Mode"></a> 	
            </div>                  
        </header>		
		<p style='font-family: Arial Black; color: #B41C1C; font-size: 25px; margin-top: 90px; margin-right: 1190px;'>HEALTHCARE</p>		
        <div class="background">        
			<a href="DonorPage.php" style="margin-left: 980px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: #FFFFFF; margin-top: -40px; margin-left: 1007px;">X</p></a>
        	<p style='font-family: Arial Black; color: white; font-size: 50px; margin-top: -7px; margin-left: 235px;'>Edit Donor Information</p>                    
			<p style='color: white; font-size: 20px; margin-top: -40px; margin-left: 330px;'>Click update after changing any infomation</p><br>	
			
            <section class="context">
				<form method="POST" action="">
					<div class="input-box">
						<div class="input-field">
							<input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>">
						</div>
						<div class="input-field" style="margin-left: 15px;">
							<input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
						</div>
					</div>
					<div class="input-box">
						<div class="input-field">
							<input type="Number" name="phonenumber"
								value="<?php echo htmlspecialchars($row['phonenumber']); ?>">
						</div>
						<div class="input-field" style="margin-left: 15px;">
							<input type="Number" name="age" value="<?php echo htmlspecialchars($row['age']); ?>">
						</div>
					</div>
					<div>
						<p style="margin-top: 10px; color: #FFFFFF; margin-left: 260px;">DonateNumber: <?php echo htmlspecialchars($row['donorDonateNumber']); ?></p>
						<input type="hidden" name="DonateNumber" value="<?php echo htmlspecialchars($row['donorDonateNumber']); ?>">
						<button name="addDonateNumber" style="margin-left: 407px; margin-top: -35px; position: relative; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; background-color: #FFFFFF; text-decoration: none; font-weight: 100; width: 20px; height: 20px; color: black;">+</button>
						<button name="minusDonateNumber" style="margin-left: 427px; margin-top: -35px; position: relative; font-size: 18px; display: inline-flex; align-items: center; justify-content: center; background-color: #FFFFFF; text-decoration: none; font-weight: 100; width: 20px; height: 20px; color: black;">-</button>
					</div>
					<div style="color: #FFFFFF; margin-left: 20px; margin-top: -37px;">
						<label>Gender:</label>
						<label>
							<input type="radio" name="gender" id="male"
								value="Male" <?php echo($row['gender'] == 'Male') ? "checked" : ""; ?>> Male
						</label>
						<label>
							<input type="radio" name="gender" id="female"
								value="Female" <?php echo($row['gender'] == 'Female') ? "checked" : ""; ?>> Female
						</label>
					</div>
					<div style="color: #FFFFFF; margin-left: 460px; margin-top: -19px;">
						<label for="bloodType">Blood Type</label>
						<select id="bloodType" name="bloodType">
							<option value="A+" <?php echo($row['bloodType'] == 'A+') ? "selected" : ""; ?>>A+</option>
							<option value="A-" <?php echo($row['bloodType'] == 'A-') ? "selected" : ""; ?>>A-</option>
							<option value="B+" <?php echo($row['bloodType'] == 'B+') ? "selected" : ""; ?>>B+</option>
							<option value="B-" <?php echo($row['bloodType'] == 'B-') ? "selected" : ""; ?>>B-</option>
							<option value="AB+" <?php echo($row['bloodType'] == 'AB+') ? "selected" : ""; ?>>AB+</option>
							<option value="AB-" <?php echo($row['bloodType'] == 'AB-') ? "selected" : ""; ?>>AB-</option>
							<option value="O+" <?php echo($row['bloodType'] == 'O+') ? "selected" : ""; ?>>O+</option>
							<option value="O-" <?php echo($row['bloodType'] == 'O-') ? "selected" : ""; ?>>O-</option>
						</select>
					</div>
					<button name="update" style="color: #FFFFFF; margin-left: 250px; margin-top: 25px; position: relative; display: inline-flex; align-items: center; justify-content: center; width: 130px; height: 50px; background-color: #512da8; border-radius: 10px; text-decoration: none; font-weight: 600; z-index: 1; font-size: 15px;">Update</button>
				</form>
			</section>  
        </div>
        <a href="#" style="margin-left: 960px; margin-top: 35px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 22px;">A-</p></a>
        <a href="#" style="margin-left: 1080px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 22px;">B-</p></a>
        <a href="#" style="margin-left: 1195px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 22px;">O-</p></a>
        <a href="#" style="margin-left: 1310px; margin-top: -59px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 18px;">AB-</p></a>					
        
		<a href="#" style="margin-right: 930px; margin-top: -55px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 18px;">AB+</p></a>
        <a href="#" style="margin-right: 1065px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 21px;">O+</p></a>
        <a href="#" style="margin-right: 1185px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 21px;">B+</p></a>
        <a href="#" style="margin-right: 1320px; margin-top: -59px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 21px;">A+</p></a>					              
        <div class="bottom"></div>             			
    </body>
</html>
