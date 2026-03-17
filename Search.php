<?php
	$conn = new mysqli('127.0.0.1:3307', 'root', '', 'test');

	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	$sql = "SELECT * FROM donor_info";
	$result = $conn->query($sql);

    if (isset($_POST['addDonateNumber'])) {
		$DonateNumber = $_POST['DonateNumber'] + 1;
	} else {
		$DonateNumber = 1;
	}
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
				margin-top: 10px;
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
				margin-top: -5px;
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
				margin: 1px 1;				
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
			.context2 form {
            max-width: 80rem;
            margin-top: 5px;
			margin-right: 470px;
			}
			.context2 form .input-box2 {
				position: relative;
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
			}
			.context2 form .input-box2 .input-field2 {
				position: relative;
				width: 50%;				
			}
			.context2 form .input-box2 .input-field2 input,
			.context2 form .textarea-field textarea {
				width: 100%;
				padding: 0.5rem;
				font-size: 10px;
				color: #000000;
				border: 2px solid #512da8;
			}
			.Tablebackground {
				color: white;                     
                width: 1370px;                
                height: 100px;
				margin-bottom: 30px;  
				overflow: auto;                                 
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
			.UpdateBtn a{
				position: relative;
				display: inline-flex;
                align-items: center;
				justify-content: center;	
				background-color: #EC2626;
				border-radius: 10px;			
				text-decoration: none;
				font-weight: 600;
				width: 80px; 
				height: 32px;
				color: #FFFFFF;
				z-index: 1;	
			}	
        </style>
    </head>
    <body>
		<header>
            <div class="Logo" style="margin-top: 17px; margin-right: 10px;">
                <a href=#><img src="/IMG/blood-24.png" alt="Light Mode"></a>
            </div>
            <h1 style="color: white; margin-top: 13px; font-family: 'Times New Roman'">Blood Bank</h1>
			<a href="DonorPage.html" style="font-weight: 500; font-size: 20px; color: #48269B; margin-left: 50px; margin-top: 21px; text-decoration: none;">Home</a>  
			<a href="#" style="color: white; margin-left: 40px;  margin-top: 25px; text-decoration: none;">Donor Data</a>  
			<a href="LoginPage.php" style="margin-left: 832px;  margin-top: 19px;"><img src="/IMG/Logout.png"></a>  
			<a href="LoginPage.php" style="color: white; margin-left: 5px; margin-top: 20px; text-decoration: none;">Logout</a>  
            <div class="LightMode" style="margin-top: 15px;">
                <a href="DonorPageLight.php"><img src="/IMG/light.png" alt="Light Mode"></a> 				              
            </div>                  
        </header>
		<p style='font-family: Arial Black; color: #B41C1C; font-size: 25px; margin-top: 90px; margin-right: 1190px;'>HEALTHCARE</p>  					
        <div class="background">                                                         
            <p style='font-family: Arial Black; color: white; font-size: 50px; margin-top: 50px; margin-left: 265px;'>Personal Information</p>         
			<p style='color: white; font-size: 20px; margin-top: -40px; margin-left: 320px;'>Complete the form below to add a new donor</p>
			 
            <section class="context">
				<form action="#" method="post">
					<div class="input-box">
						<div class="input-field">								
							<input type="text" name="name" placeholder="Name" required>
						</div>
						<div class="input-field" style="margin-left: 15px;">
							<input type="email" name="email" placeholder="Email" required>
						</div>						
					</div>
					<div class="input-box">	
						<div class="input-field">
							<input type="Number" name="phonenumber" placeholder="Phone Number" required>
						</div>
						<div class="input-field" style="margin-left: 15px;">
							<input type="Number" name="age" placeholder="Age" required>
						</div>
					</div>
					<div style="color: #FFFFFF; margin-left: 17px; margin-top: 3px;">
					<label>Gender:</label>
					<label>
                        <input type="radio" name="gender" value="Male" required> Male
                    </label>
                    <label>
                        <input type="radio" name="gender" value="Female" required> Female
                    </label>
					</div>
					<p style="margin-top: -20px; color: #FFFFFF; margin-left: 260px;">DonateNumber: <?php echo $DonateNumber; ?></p>
					<input type="hidden" name="DonateNumber" value="<?php echo $DonateNumber; ?>">
        			<button name="addDonateNumber" style="margin-left: 410px; margin-top: -35px; position: relative; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; background-color: #FFFFFF; text-decoration: none; font-weight: 100; width: 20px; height: 20px; color: black;">+</button>
					<div style="color: #FFFFFF; margin-left: 460px; margin-top: -35px;">
					<label for="bloodType">Blood Type</label>
						<select id="bloodType" name="bloodType" required>							
							<option value="A+">A+</option>
							<option value="A-">A-</option>
							<option value="B+">B+</option>
							<option value="B-">B-</option>
							<option value="AB+">AB+</option>
							<option value="AB-">AB-</option>
							<option value="O+">O+</option>
							<option value="O-">O-</option>
						</select>
					</div>					
						<button style="color: #FFFFFF; margin-left: 245px; margin-top: 27px; position: relative; display: inline-flex; align-items: center; justify-content: center; width: 130px; height: 50px; background-color: #512da8; border-radius: 10px; text-decoration: none; font-weight: 600; z-index: 1; font-size: 15px;">Submit</button>	
				</form>
			</section>            
        </div>    
			<p style='font-family: Arial Black; color: white; font-size: 30px; margin-top: 90px; margin-right: 990px;'>List of All Donors Data</p>
			
			<a href="" style="margin-left: 960px; margin-top: -80px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 25px;">A</p></a>
			<a href="" style="margin-left: 1080px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 25px;">B</p></a>
			<a href="" style="margin-left: 1195px; margin-top: -60px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 25px;">O</p></a>
			<a href="" style="margin-left: 1310px; margin-top: -59px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -40px; margin-left: 21px;">AB</p></a>		
			<section class="context2">
				<form action="#" method="post">
					<div class="input-box2" style="margin-right: 600px;">
						<div class="input-field2">
							<input type="text" name="shName" placeholder="Donor Name" required>
						</div>
						<div class="input-field2">
							<input type="number" name="shPhoneNumber" placeholder="Phone Number">
						</div>
					</div>
					<button name="searchBtn" style="width: 80px; height: 32px; color: #FFFFFF; margin-left: 303px; margin-top: -31px; border-radius: 0px; position: relative; display: inline-flex; align-items: center; justify-content: center; background-color: #512da8; text-decoration: none; font-weight: 600; z-index: 1; font-size: 15px;">Search</button>
				</form>
			</section>			
			<?php             
                if (isset($_POST["searchBtn"])) {
                    $Name = $_POST["shName"];
                    $Phonenumber = $_POST["shPhoneNumber"];					
                    $sql = "SELECT id, name, email, phonenumber, age, gender, bloodType, donorDonateNumber FROM donor_info WHERE name=? AND phonenumber=?";
                    
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ss", $Name, $Phonenumber); 
                        
                    $stmt->execute();
                    $results = $stmt->get_result();
                    
                    if ($results->num_rows > 0) {
                        while ($row = $results->fetch_assoc()) {														
                            ?>
                            <a href="DonorPage.php" style="margin-left: 1150px; margin-top: -30px; text-decoration: none;"><img src="/IMG/water.png"><p style="color: white; margin-top: -38px; margin-left: 25px;">X</p></a>
                            <form action="#" method="POST">								
                            <p style='font-family: Arial Black; color: white; font-size: 35px; margin-top: -50px; margin-left: 500px;'>Search Donor Data</p>
                            <Table class="Tablebackground" border = "1" cellpadding = 20  align-items = "center" style="margin-bottom: 120px;" >
                                <thead style="font-family: Arial Black; font-size: 18px; background: #B41C1C; border: 1px solid #C51F1F;">
                                    <tr>
                                        <th><h3>Donor ID</h3></th>
                                        <th><h3>Donor Name</h3></th>
                                        <th><h3>Gender</h3></th>
                                        <th><h3>Age</h3></th>
                                        <th><h3>Phone Number</h3></th>
                                        <th><h3>Email</h3></th>
                                        <th><h3>Blood Type</h3></th>
                                        <th><h3>Donate Number</h3></th>
                                        <th><h3>Edit</h3></th>
                                        <th><h3>Delete</h3></th>
                                    </tr>
                                </thead>
                                <tbody>								
                                <tr>
                                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["gender"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["age"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["phonenumber"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["bloodType"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["donorDonateNumber"]); ?></td>
                                    <td class='UpdateBtn'>
                                        <a href="Update.php?id=<?php echo htmlspecialchars($row['id']) ?>">Update</a>
                                    </td>
                                    <td class='DeleteBtn'>
                                        <a href="Delete.php?id=<?php echo htmlspecialchars($row['id']) ?>">Delete</a>
                                    </td>
                                </tr>
                                </tbody>
                            </Table>
                            </form>
                            <?php
                        }
                    } else {
                        
                    }
                    $stmt->close();
                }
                $conn->close();                 
			?>	
            <p style='font-family: Arial Black; color: white; font-size: 35px; margin-top: -75px;'>Donor Data</p>
			<Table class="Tablebackground" border = "1" cellpadding = 20  align-items = "center" style="margin-bottom: 120px;">
				<thead style="font-family: Arial Black; font-size: 18px; background: #B41C1C; border: 1px solid #C51F1F;">
					<tr>
						<th><h3>Donor ID</h3></th>
						<th><h3>Donor Name</h3></th>
						<th><h3>Gender</h3></th>
						<th><h3>Age</h3></th>
						<th><h3>Phone Number</h3></th>
						<th><h3>Email</h3></th>
						<th><h3>Blood Type</h3></th>
						<th><h3>Donate Number</h3></th>
						<th><h3>Edit</h3></th>
						<th><h3>Delete</h3></th>
					</tr>
				</thead>
				<tbody>
					<?php 
						while ($row = $result->fetch_assoc()) { 
					?>
						<tr>
							<td><?php echo $row["id"]; ?></td>
							<td><?php echo $row["name"]; ?></td>
							<td><?php echo $row["gender"]; ?></td>
							<td><?php echo $row["age"]; ?></td>
							<td><?php echo $row["phonenumber"]; ?></td>
							<td><?php echo $row["email"]; ?></td>
							<td><?php echo $row["bloodType"]; ?></td>
							<td><?php echo $row["donorDonateNumber"]; ?></td>
							<td class='UpdateBtn'>
								<a href="Update.php?id=<?php echo $row['id'] ?>">Update</a>
							</td>
							<td class='DeleteBtn'>
								<a href="Update.php?id=<?php echo $row['id'] ?>">Delete</a>
							</td>
						</tr>
						<?php
						}					
					?>
                </tbody>									
            </Table>	
    </body>
</html>



