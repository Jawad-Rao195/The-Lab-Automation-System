<?php
session_start();
include 'Connection.php';

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE (email='$email' || full_name='$email') AND password='$password'";
    $result = mysqli_query($conn,$query);

    if($result && mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if($row['role'] == "Manufacturer"){
            $_SESSION['Manufacturer'] = $row['full_name']; 
            $_SESSION['ManufacturerId'] = $row['user_id']; 
            echo "<script>alert('Login Successful'); window.location.href='./'</script>";
        }else if($row['role'] == "Admin"){
            $_SESSION['Admin'] = $row['full_name']; 
            $_SESSION['AdminId'] = $row['user_id']; 
            echo "<script>alert('Login Successful'); window.location.href='./Admin/'</script>";
        }else if($row['role'] == "Tester"){
            $_SESSION['Tester'] = $row['full_name']; 
            $_SESSION['TesterId'] = $row['user_id']; 
            echo "<script>alert('Login Successful'); window.location.href='./Tester/'</script>";
        }else if($row['role'] == "CPRI"){
            $_SESSION['CPRI'] = $row['full_name']; 
            $_SESSION['CPRIId'] = $row['user_id']; 
            echo "<script>alert('Login Successful'); window.location.href='./CPRI/'</script>";
        }
    } else {
        echo "<script>alert('Invalid Credentials!'); window.location.href='login.php'</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Lab Automation - Professional Login</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #EB1616;
            --secondary: #191C24;
            --accent: #FF3D3D;
            --glass: rgba(25, 28, 36, 0.85);
            --border: rgba(255, 255, 255, 0.1);
        }

        body {
            background: radial-gradient(circle at top right, #1a0505, #000000);
            color: #d1d4db;
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* Animated Background Elements */
        .bg-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(235, 22, 22, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            filter: blur(40px);
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-20%, -20%); }
            to { transform: translate(20%, 20%); }
        }

        .login-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3.5rem;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            z-index: 10;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-section {
            margin-bottom: 2.5rem;
            animation: fadeIn 1s ease-out 0.3s backwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .brand-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: inline-block;
            filter: drop-shadow(0 0 10px rgba(235, 22, 22, 0.4));
        }

        .brand-title {
            font-weight: 700;
            letter-spacing: 2px;
            color: white;
            text-transform: uppercase;
            font-size: 1.75rem;
        }

        .form-label {
            font-weight: 500;
            color: #bdbecc;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
            display: block;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 1.8rem;
            animation: fadeIn 1s ease-out 0.5s backwards;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.3);
            border: 1.5px solid var(--border);
            color: white;
            padding: 1rem 1.25rem 1rem 3.25rem;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.5);
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(235, 22, 22, 0.15);
            color: white;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.1rem;
            pointer-events: none;
            transition: 0.3s;
        }

        .eye-btn {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #62646c;
            transition: 0.3s;
            z-index: 5;
        }

        .eye-btn:hover {
            color: var(--primary);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), #b01010);
            border: none;
            padding: 1.1rem;
            font-weight: 700;
            border-radius: 12px;
            color: white;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 1rem;
            box-shadow: 0 10px 20px -5px rgba(235, 22, 22, 0.3);
            animation: fadeIn 1s ease-out 0.7s backwards;
        }

        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 25px -5px rgba(235, 22, 22, 0.4);
            filter: brightness(1.1);
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.85rem;
            color: #62646c;
            animation: fadeIn 1s ease-out 0.9s backwards;
        }

        .footer-text span {
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .footer-text span:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="bg-blob"></div>
    
    <div class="login-card">
        <div class="brand-section text-center">
            <div class="brand-icon"><i class="fa-solid fa-microscope"></i></div>
            <h2 class="brand-title">Lab System</h2>
            <p class="text-muted mt-2">Precision. Quality. Performance.</p>
        </div>

        <form method="POST" autocomplete="off">
            <div class="mb-4">
                <label class="form-label">Username or Email</label>
                <div class="position-relative">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" name="email" class="form-control" placeholder="Enter your identity" required>
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label">Secure Password</label>
                <div class="position-relative">
                    <i class="fa-solid fa-shield-halved input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <i class="fa-solid fa-eye eye-btn" id="togglePassword"></i>
                </div>
            </div>

            <div class="d-grid shadow-lg">
                <button type="submit" name="login" class="btn btn-submit">ACCESS PORTAL</button>
            </div>
            
            <div class="footer-text">
                Authorized access only. Need help? <span>Contact Administrator</span>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#togglePassword').on('mousedown touchstart', function() {
                $('#password').attr('type', 'text');
                $(this).removeClass('fa-eye').addClass('fa-eye-slash');
            }).on('mouseup mouseleave touchend', function() {
                $('#password').attr('type', 'password');
                $(this).removeClass('fa-eye-slash').addClass('fa-eye');
            });

            // Smooth input icon activity
            $('.form-control').focus(function() {
                $(this).siblings('.input-icon').css('transform', 'translateY(-50%) scale(1.1)');
            }).blur(function() {
                $(this).siblings('.input-icon').css('transform', 'translateY(-50%) scale(1)');
            });
        });
    </script>
</body>
</html>