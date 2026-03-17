<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $conn = new mysqli('127.0.0.1:3307', 'root', '', 'test');  
                
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $query = "SELECT * FROM register WHERE email = '$email' AND password = '$password'";
        

        $result = $conn->query($query);
        
        if($result->num_rows==1) {
            header("Location: DonorPage.php");
            exit();
        } else {
            echo "<script>window.alert('Password or email got wrong, please enter again.');</script>";            
        }
        $conn->close();
    }
?>

<html>
    <head>
        <title>Blood Bank</title>
        <style>
            body {
                background-color: #FEFAFA;                        
                justify-content: center; 
                font-family: 'Montserrat'; 
                align-items: center;
                display: flex;              
                height: 87vh;
                margin: 0;
            }
            header {
                border-bottom: 1px solid black;
                background: #E51D1D;
                position: fixed;
                width: 100%;
                padding: 0% 5%;
                height: 8%;
                top: 0;
                left: 0;
                display: flex;                                           
                z-index: 100;
            }
            .background {
                position: absolute;             
                background-color: #fff;
                border-radius: 35px;
                box-shadow:0 5px 35px rgba(0, 0, 0, 0.35);                              
                width: 790px;
                max-width: 100%;
                min-height: 480px;
                margin-top: 100px;                    
            }
            .SideBackground {
                position: absolute;
                overflow: hidden;
                background-color: #512da8;
                border-radius: 150px 31px 31px 130px;
                margin-left: 420px;
                width: 370px;
                max-width: 100%;
                min-height: 480px;               
                margin-top: 100px;
            }
            .DarkMode {
				display: inline-flex;
				justify-content: center;
                align-items: center;	
				width: 30px;
				height: 30px;
				background: #FFFFFF;
				border-radius: 100px;			
				margin-left: 1190px;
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
            .UpButton a {
				position: relative;
				display: inline-flex;
                align-items: center;
				justify-content: center;	
				width: 130px;
				height: 50px;
				border: 2px solid #FFFFFF;
				border-radius: 10px;			
				text-decoration: none;
				font-weight: 600;
				margin-left: 122px;
                margin-top: 12px;
				z-index: 1;
            }
            .icon {          						                		                
				display: inline-flex;    
                margin-top: -20;            
				justify-content: center;	
				width: 40px;
                margin-left: 105px;
				height: 35px;
                align-items: center;
				border: 2px solid #8C7676;
				border-radius: 10px;	
            }
            .context form {
				max-width: 40rem;
				margin-top: 20px;
                margin-left: 55px;			
			}
			.context form .input-box {
				position: relative;
				display: flex;
				justify-content: space-between;
				flex-wrap: wrap;
			}
			.context form .input-box .input-field {
				position: relative;
				width: 50%;
				margin: 1px 0;
			}
			.context form .input-box .input-field input,
			.context form .textarea-field textarea {
				width: 100%;
				height: 40%;
				padding: 1.5rem;
				font-size: 18px;
				color: #000000;
				border-radius: 7px;
				border: 2px solid #512da8;
			}
            .bottom {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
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
                <a href=#><img src="/IMG/blood-24.png" alt="Light Mode"></a>
            </div>
            <h1 style='color: black; margin-top: 13px; font-family: "Times New Roman"'>Blood Bank</h1>
            <div class="DarkMode" style="margin-top: 15px;">
                <a href="LoginPage.php"><img src="/IMG/moon.png" alt="Dark Mode"></a>                
            </div>
        </header>            
            <div class="background">                                                         
                <p style='color: black; font-size: 45px; margin-top: 50px; margin-left: 135px;'>Sign In</p>
                <a href="#" class="icon"><img src="/IMG/Google.png"></a>
                <a href="#" class="icon" style="margin-left: 10px;"><img src="/IMG/facebook01.png"></a>
                <a href="#" class="icon" style="margin-left: 10px;"><img src="/IMG/twitter01.png"></a>
                <a href="#" class="icon" style="margin-left: 10px;"><img src="/IMG/github.png"></a>
                <p style='color: #8C7676; font-size: 15px; margin-top: 18px; margin-left: 105px;'>or use your email password</p>
                <section class="context" id="context">
                    <form action="#" method="post">                       
                        <div class="input-box">
                            <div class="input-field">
                                <input type="email" name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="input-box">
                            <div class="input-field">
                                <input type="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                        <p style="color: #8C7676; font-size: 15px; margin-left: 60px; margin-top: -4px; text-decoration: none;">Forget Your Password?</p>                        
                        <button type="submit" name="login" style="font-size: 15px; color: #FFFFFF; margin-top: -1px; position: relative; display: inline-flex; align-items: center; justify-content: center; width: 130px; height: 50px; background-color: #512da8; border-radius: 10px; text-decoration: none; font-weight: 700; margin-left: 80px; z-index: 1;">SIGN IN</button>                    
                    </form>
                </section>                
            </div>   
            <div class="SideBackground">
                <p style='color: white; font-size: 43px; margin-top: 140px; margin-left: 30px;'>Go To Register</p>                                                   
                <p style='color: #E5DEDE; font-size: 15px; margin-top: -25px; margin-left: 55px;'>
                Register with your personal details<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; to use all of site features<br></p>                                    
                <div class="UpButton">
                    <a href="SignUpPageLight.php" style='color: #FFFFFF;'>SIGN UP</a>                    
                </div>                 
            </div>                      
            <div class="bottom"></div>            
    </body>
</html>