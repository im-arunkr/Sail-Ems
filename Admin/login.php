<?php
include('../inc/topbar.php');

if(isset($_POST['btnlogin']))
{
    $username = $_POST['txtusername'];
    $password = $_POST['txtpassword'];

    $sql = "SELECT * FROM users WHERE username='".$username."' and password = '".$password."'";
    $result = mysqli_query($conn,$sql);
    $row  = mysqli_fetch_array($result);

    $_SESSION["admin-username"] = $row['username'];

    $count=mysqli_num_rows($result);
    if(isset($_SESSION["admin-username"])) {
        header("Location: index.php");
    }
    else {
        $_SESSION['error']=' Wrong Username and Password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo $sitename; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/employee_akpoly/image/sail_logo.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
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
                            <div class="text-xs md:text-sm text-blue-200 hidden sm:block">Admin Management System</div>
                        </div>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="../index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Home</a>
                    <a href="../Account/registration.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Registration</a>
                    <a href="../Employee/index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Admin Login</a>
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
                    <a href="../Account/registration.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Registration</a>
                    <a href="../Employee/index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col pt-16 bg-white">
        <!-- Blue Header Section (only for mobile) -->
        <div class="w-full gradient-bg text-white p-4 md:p-6 lg:hidden">
            <div class="flex flex-col justify-center items-center text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-16 mb-3">
                <h1 class="text-xl font-bold mb-2">Admin Login</h1>
                <p class="text-blue-100 text-xs">
                    Access the admin dashboard to manage the system
                </p>
            </div>
        </div>

        <!-- Login Form Section (consistent background) -->
        <div class="w-full bg-white p-4 md:p-8 lg:p-12 overflow-y-auto custom-scrollbar">
            <!-- Desktop-only header above form -->
            <div class="hidden lg:block mb-8 text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-sail-blue mb-2">Admin Login</h1>
                <p class="text-gray-600 max-w-md mx-auto">
                    Access the admin dashboard to manage the system
                </p>
            </div>

            <div class="max-w-md mx-auto">
                <!-- Success/Error Messages -->
                <?php if(!empty($_SESSION['success'])): ?>
                <div class="mb-4 md:mb-6 p-3 md:p-4 bg-green-100 border border-green-400 text-green-700 rounded animate-fade-in text-sm">
                    <div class="flex justify-between items-center">
                        <span><?php echo htmlspecialchars($_SESSION['success']); ?></span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-green-700 hover:text-green-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <?php unset($_SESSION['success']); endif; ?>
                
                <?php if(!empty($_SESSION['error'])): ?>
                <div class="mb-4 md:mb-6 p-3 md:p-4 bg-red-100 border border-red-400 text-red-700 rounded animate-fade-in text-sm">
                    <div class="flex justify-between items-center">
                        <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                        <button onclick="this.parentElement.parentElement.remove()" class="text-red-700 hover:text-red-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <?php unset($_SESSION['error']); endif; ?>
                
                <!-- Login Form -->
                <form method="post" class="space-y-4">
                    <!-- Username -->
                    <div class="animate-fade-in" style="animation-delay: 0.2s;">
                        <label for="txtusername" class="block text-sm font-medium text-gray-700 mb-1">Username *</label>
                        <div class="relative">
                            <input type="text" id="txtusername" name="txtusername" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter admin username">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Password -->
                    <div class="animate-fade-in" style="animation-delay: 0.4s;">
                        <label for="txtpassword" class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <div class="relative">
                            <input type="password" id="txtpassword" name="txtpassword" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter admin password">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <i class="fas fa-eye-slash text-gray-400 cursor-pointer toggle-password text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="animate-fade-in flex items-center" style="animation-delay: 0.5s;">
                        <input type="checkbox" id="remember" class="h-4 w-4 text-sail-blue focus:ring-sail-blue border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-xs text-gray-700">
                            Remember me
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="animate-fade-in flex justify-center" style="animation-delay: 0.6s;">
                        <button type="submit" name="btnlogin" 
                            class="w-full md:w-1/2 px-4 py-2 text-sm bg-sail-blue text-white rounded-md font-medium transition-all btn-hover">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer - Different for mobile/desktop -->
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