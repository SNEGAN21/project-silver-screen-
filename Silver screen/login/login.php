<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginstyle.css">
    <link rel="shortcut icon" href="../Silver screen/assets/images/final sillver screen logo.png"  type="image/svg+xml">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Silver Screen | Login</title>

    <style>
        .user-1 {
          animation: user-1 1s cubic-bezier(0.83, -0.07, 0, 1.04) both infinite alternate-reverse;
      }
      @keyframes user-1 {
        0% {
          transform: translateY(0) translateX(0);
        }
        100% {
          transform: translateY(-1px) translateX(-2px);
        }
      }
      </style>

</head>
<body>

    <video autoplay loop muted plays-inline class="back-video">

        <source src="./lv_0_20240526223816.mp4"  type="video/mp4">

    </video>



    <div class="wrapper">

    <?php
        if(array_key_exists('login', $_POST)) { 
            login(); 
        } 
        function login() {
          $servername = "localhost";
          $username = "Arun";
          $password = "ARUN";
          $dbname = "ssuser";
          
          // Create connection
          $conn = new mysqli($servername, $username, $password, $dbname);
          // Check connection
          if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
          } 
          else{
            $user = $_POST['user'];
            $pwd = $_POST['pass'];
            $sql = "SELECT * FROM users WHERE userid = '{$user}'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if (password_verify($pwd, $row["password"])) {
                    echo "correct password";
                    header("Location: http://localhost/SScreen/Silver%20screen/Silver%20screen/");
                }
                else{
                    echo "incorrect password";
                }
            }
            
            $conn->close();
          }
        } 
    ?>

        <form method="POST">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" required id="" name="user">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
               
                      <circle class="user-1" cx="12" cy="8.245" r="2.5" stroke="#fff" stroke-width="1.5"/>
                      <ellipse cx="12" cy="15.926" stroke="#fff" stroke-width="1.5" rx="5" ry="2.329"/>
                    </svg>
                    
                <!-- <i class='bx bxs-user'></i> -->
            </div>
            <div class="input-box">
                <input type="password" placeholder="password" required name="pass">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"><style>@keyframes lock{0%{transform:translateY(-2px)}to{transform:translateY(0)}}</style><path fill="#fff" d="M15.236 10.811a.736.736 0 01-.736-.736V8.811a2.5 2.5 0 00-5 0v5H8v-5a4 4 0 018 0v1.236a.764.764 0 01-.764.764z" style="animation:lock 1s cubic-bezier(1,-.43,0,1.29) both infinite alternate-reverse"/><path fill="#fff" d="M6.6 13.704a3 3 0 013-3h4.8a3 3 0 013 3v3a3 3 0 01-3 3H9.6a3 3 0 01-3-3v-3z"/><path fill="#fff" d="M9.6 11.454h4.8v-1.5H9.6v1.5zm7.05 2.25v3h1.5v-3h-1.5zm-2.25 5.25H9.6v1.5h4.8v-1.5zm-7.05-2.25v-3h-1.5v3h1.5zm2.25 2.25a2.25 2.25 0 01-2.25-2.25h-1.5a3.75 3.75 0 003.75 3.75v-1.5zm7.05-2.25a2.25 2.25 0 01-2.25 2.25v1.5a3.75 3.75 0 003.75-3.75h-1.5zm-2.25-5.25a2.25 2.25 0 012.25 2.25h1.5a3.75 3.75 0 00-3.75-3.75v1.5zm-4.8-1.5a3.75 3.75 0 00-3.75 3.75h1.5a2.25 2.25 0 012.25-2.25v-1.5zm1.543 5.198a.857.857 0 011.714 0v.104a.857.857 0 11-1.714 0v-.104z"/></svg>
                <!-- <i class='bx bxs-lock-alt'></i> -->
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox">Remember Me</label>
                <a href="#">Forgot Password</a>
            </div>

            <a>
                <input type="submit" name="login" class="btn" value="Login" />
            </a>
            
            <div class="register-link">
                <p>Don't have an account? <a href="../register/register.php">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>