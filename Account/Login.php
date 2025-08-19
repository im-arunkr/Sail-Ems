<?php
session_start();
error_reporting(1);
include('../connect.php');
include('../inc/topbar.php');

if(isset($_POST['btnlogin'])) {
    // Get inputs
    $email = mysqli_real_escape_string($conn, $_POST['txtemail']);
    $password = $_POST['txtpassword'];
    $status = '1';

    // Debug input
    error_log("Login attempt for email: ".$email);

    // 1. Find user by email and status
    $sql = "SELECT * FROM tblemployee WHERE email = ? AND status = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        error_log("Prepare failed: ".$conn->error);
        $_SESSION['error'] = 'System error. Please try again.';
        header("Location: login.php");
        exit();
    }
    
    $stmt->bind_param("ss", $email, $status);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Debug password verification
        error_log("Stored password: ".$user['password']);
        error_log("Password verify result: ".(password_verify($password, $user['password']) ? 'true' : 'false'));
        
        // 2. Verify password
        if (password_verify($password, $user['password'])) {
            // Login success
            $_SESSION["login_email"] = $user['email'];
            $_SESSION["employee_id"] = $user['id'];
            $_SESSION["employee_name"] = $user['fullname'];
            
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            header("Location: ../Employee/index.php");
            exit();
        }
        // 3. Handle legacy plain text passwords (temporary)
        elseif ($password === $user['password']) {
            // Upgrade to hashed password
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $updateSql = "UPDATE tblemployee SET password = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("si", $newHash, $user['id']);
            
            if ($updateStmt->execute()) {
                $_SESSION["login_email"] = $user['email'];
                $_SESSION["employee_id"] = $user['id'];
                header("Location: ../Employee/index.php");
                exit();
            }
        }
        
        $_SESSION['error'] = 'Invalid email or password';
    } else {
        $_SESSION['error'] = 'User not found or account not active';
    }
    
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - <?php echo $sitename; ?></title>
    <link rel="icon" type="image/png" href="/employee_akpoly/image/sail_logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sail: {
                            blue: '#003366',
                            red: '#cc0000',
                            steel: '#4a5c66',
                            light: '#f5f7fa',
                            gradient: {
                                start: '#001a33',
                                end: '#004080'
                            }
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Custom CSS -->
    <style>
        /* Form animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        /* Input focus effects */
        .input-focus:focus {
            border-color: #003366;
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.2);
        }
        
        /* Button hover effects */
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #003366;
            border-radius: 3px;
        }
        
        /* Gradient background */
        .gradient-bg {
            background: linear-gradient(135deg, rgba(0,26,51,0.95) 0%, rgba(0,64,128,0.9) 100%);
        }
        
        /* Full width footer */
        .footer-desktop {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
        }
        
        /* Spinner animation */
        .spinner {
            width: 64px;
            height: 64px;
            border: 4px solid rgba(0, 51, 102, 0.1);
            border-radius: 50%;
            border-top-color: #003366;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Ensure footer stays at bottom */
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
    </style>
</head>

<body class="font-sans antialiased bg-sail-light flex flex-col min-h-screen">
    <!-- Preloader -->
    <div id="preloader" class="fixed inset-0 z-50 flex items-center justify-center bg-white">
        <div class="spinner"></div>
    </div>

    <!-- Navigation -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-sail-gradient-start to-sail-gradient-end shadow-sm transition-all duration-300">
        <div class="container mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
               <div class="flex items-center">
                    <a href="../index.php" class="flex items-center">
                        <img src="../image/sail.png" alt="SAIL Logo" class="h-12 md:h-16">
                        <div class="ml-2 md:ml-3">
                            <div class="text-lg md:text-xl font-bold text-white hidden sm:block">Steel Authority of India</div>
                            <div class="text-xs md:text-sm text-blue-200 hidden sm:block">Employee Management System</div>
                        </div>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="../index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Home</a>
                    <a href="registration.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Registration</a>
                    <a href="../Employee/index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="../Admin/index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Admin Login</a>
                </div>
                
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-3 pb-3">
                <div class="flex flex-col space-y-2">
                    <a href="../index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Home</a>
                    <a href="registration.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Registration</a>
                    <a href="../Employee/index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="../Admin/index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col pt-16 bg-white">
        <!-- Left Section - Now placed above form on desktop -->
        <div class="w-full gradient-bg text-white p-4 md:p-6 lg:hidden">
            <div class="flex flex-col justify-center items-center text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-16 mb-3">
                <h1 class="text-xl font-bold mb-2">Employee Login</h1>
                <p class="text-blue-100 text-xs">
                    Access your employee account to manage your profile and benefits
                </p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full bg-white p-4 md:p-8 lg:p-12 overflow-y-auto custom-scrollbar">
            <!-- Desktop-only header above form -->
            <div class="hidden lg:block mb-8 text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-sail-blue mb-2">Employee Login</h1>
                <p class="text-gray-600 max-w-md mx-auto">
                    Access your employee account to manage your profile and benefits
                </p>
            </div>

            <div class="max-w-md mx-auto">
                <!-- Success/Error Messages -->
                <?php if(!empty($_SESSION['success'])): ?>
                <div class="mb-4 md:mb-6 p-3 md:p-4 bg-green-100 border border-green-400 text-green-700 rounded animate-fade-in text-sm md:text-base">
                    <div class="flex justify-between items-center">
                        <span><?php echo htmlspecialchars($_SESSION['success']); ?></span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-green-700 hover:text-green-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <?php unset($_SESSION['success']); endif; ?>
                
                <?php if(!empty($_SESSION['error'])): ?>
                <div class="mb-4 md:mb-6 p-3 md:p-4 bg-red-100 border border-red-400 text-red-700 rounded animate-fade-in text-sm md:text-base">
                    <div class="flex justify-between items-center">
                        <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-red-700 hover:text-red-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <?php unset($_SESSION['error']); endif; ?>
                
                <!-- Login Form -->
                <form method="post" class="space-y-4 md:space-y-6">
                    <!-- Email -->
                    <div class="animate-fade-in" style="animation-delay: 0.2s;">
                        <label for="txtemail" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <div class="relative">
                            <input type="email" id="txtemail" name="txtemail" required
                                class="w-full px-3 py-2 text-sm md:text-base md:px-4 md:py-2 border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter your email address"
                                value="<?= isset($_POST['txtemail']) ? htmlspecialchars($_POST['txtemail']) : '' ?>">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm md:text-base"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Password -->
                    <div class="animate-fade-in" style="animation-delay: 0.4s;">
                        <label for="txtpassword" class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <div class="relative">
                            <input type="password" id="txtpassword" name="txtpassword" required
                                class="w-full px-3 py-2 text-sm md:text-base md:px-4 md:py-2 border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter your password">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <i class="fas fa-eye-slash text-gray-400 cursor-pointer toggle-password text-sm md:text-base"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="animate-fade-in flex justify-center" style="animation-delay: 0.6s;">
                        <button type="submit" name="btnlogin" 
                            class="w-1/2 px-4 py-2 text-sm md:text-base md:px-6 md:py-3 bg-sail-blue text-white rounded-md font-medium transition-all btn-hover">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </button>
                    </div>
                    
                    <!-- Registration Link -->
                    <div class="text-center animate-fade-in" style="animation-delay: 0.8s;">
                        <p class="text-xs md:text-sm text-gray-600">
                            Not an employee yet? 
                            <a href="registration.php" class="text-sail-blue hover:text-sail-red font-medium">Register here</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer - Full width on desktop -->
    <footer class="bg-sail-gradient-start text-white py-4 md:py-6 footer-desktop mt-auto">
        <div class="container mx-auto px-4 text-center">
            <div class="hidden md:block">
                <?php include('../inc/footer2.php'); ?>
            </div>
            <div class="md:hidden text-xs">
                © 2025 C&IT-SAIL|Arun Kumar Mahto BITD'26
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Preloader
        $(window).on('load', function() {
            $('#preloader').fadeOut('slow');
        });
        
        // Mobile menu toggle
        $('#mobile-menu-button').click(function() {
            $('#mobile-menu').slideToggle();
            $(this).find('i').toggleClass('fa-bars fa-times');
        });
        
        // Toggle password visibility
        $('.toggle-password').click(function() {
            const input = $(this).parent().prev();
            const icon = $(this);
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            }
        });
        
        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('#navbar').addClass('shadow-lg');
            } else {
                $('#navbar').removeClass('shadow-lg');
            }
        });
    </script>
</body>
</html>