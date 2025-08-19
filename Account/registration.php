<?php 
include('../inc/topbar.php');

if(isset($_POST["btnsubmit"])) {
    // Generate employee ID
    $employeeID = 'STAFF/FKP/'.date("Y").'/'.rand(1000,5009);  
    
    // Calculate gross pay (basic salary + 20%)
    $basicSalary = (float)$_POST['txtbasic_salary'];
    $grossPay = $basicSalary * 1.2;
    
    // Hash password securely
    $password = $_POST['txtpassword'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Debug output
    error_log("Registration - Plain Password: ".$password);
    error_log("Registration - Hashed Password: ".$hashedPassword);
    
    // Prepare SQL query
    $sql = 'INSERT INTO tblemployee(
                employeeID, fullname, password, sex, email, dob, phone, address, 
                qualification, dept, employee_type, date_appointment, basic_salary, 
                gross_pay, status, leave_status, photo
            ) VALUES(
                :employeeID, :fullname, :password, :sex, :email, :dob, :phone, :address, 
                :qualification, :dept, :employee_type, :date_appointment, :basic_salary, 
                :gross_pay, :status, :leave_status, :photo
            )';
    
    try {
        $statement = $dbh->prepare($sql);
        
        // Execute with parameters
        $result = $statement->execute([
            ':employeeID' => $employeeID,
            ':fullname' => htmlspecialchars($_POST['txtfullname']),
            ':password' => $hashedPassword,
            ':sex' => htmlspecialchars($_POST['cmdsex']),
            ':email' => filter_var($_POST['txtemail'], FILTER_SANITIZE_EMAIL),
            ':dob' => '',
            ':phone' => htmlspecialchars($_POST['txtphone']),
            ':address' => '',
            ':qualification' => '',
            ':dept' => htmlspecialchars($_POST['cmddept']),
            ':employee_type' => htmlspecialchars($_POST['cmdemployeetype']),
            ':date_appointment' => '',
            ':basic_salary' => $basicSalary,
            ':gross_pay' => $grossPay,
            ':status' => '1',
            ':leave_status' => 'Pending',
            ':photo' => 'uploadImage/Profile/default.png'
        ]);

        if ($result) {
            $_SESSION['success'] = 'Registration was Successful';
            header("Location: registration.php");
            exit();
        } else {
            $_SESSION['error'] = 'Registration failed';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        error_log("Database Error: ".$e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration - <?php echo $sitename; ?></title>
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
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        .input-focus:focus {
            border-color: #003366;
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.2);
        }
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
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
        .gradient-bg {
            background: linear-gradient(135deg, rgba(0,26,51,0.95) 0%, rgba(0,64,128,0.9) 100%);
        }
        .footer-desktop {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
        }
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
        <!-- Blue Header Section (only for mobile) -->
        <div class="w-full gradient-bg text-white p-4 md:p-6 lg:hidden">
            <div class="flex flex-col justify-center items-center text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-16 mb-3">
                <h1 class="text-xl font-bold mb-2">Employee Registration</h1>
                <p class="text-blue-100 text-xs">
                    Join the Steel Authority of India Limited workforce
                </p>
            </div>
        </div>

        <!-- Login Form Section (white background) -->
        <div class="w-full bg-white p-4 md:p-8 lg:p-12 overflow-y-auto custom-scrollbar">
            <!-- Desktop-only header above form -->
            <div class="hidden lg:block mb-8 text-center">
                <img src="../image/sail_logo.png" alt="SAIL Logo" class="h-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-sail-blue mb-2">Employee Registration</h1>
                <p class="text-gray-600 max-w-md mx-auto">
                    Register to access all employee services and benefits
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
                
                <!-- Registration Form -->
                <form method="post" class="space-y-4">
                    <!-- Full Name -->
                    <div class="animate-fade-in" style="animation-delay: 0.2s;">
                        <label for="txtfullname" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <div class="relative">
                            <input type="text" id="txtfullname" name="txtfullname" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter your full name">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mobile Number -->
                    <div class="animate-fade-in" style="animation-delay: 0.3s;">
                        <label for="txtphone" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Mobile Number *</label>
                        <div class="relative">
                            <input type="tel" id="txtphone" name="txtphone" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter mobile number">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-phone text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Gender -->
                    <div class="animate-fade-in" style="animation-delay: 0.4s;">
                        <label for="cmdsex" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Gender *</label>
                        <select id="cmdsex" name="cmdsex" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    
                    <!-- Email -->
                    <div class="animate-fade-in" style="animation-delay: 0.5s;">
                        <label for="txtemail" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <div class="relative">
                            <input type="email" id="txtemail" name="txtemail" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter email address">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Password -->
                    <div class="animate-fade-in" style="animation-delay: 0.6s;">
                        <label for="txtpassword" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <div class="relative">
                            <input type="password" id="txtpassword" name="txtpassword" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Create password">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <i class="fas fa-eye-slash text-gray-400 text-sm cursor-pointer toggle-password"></i>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Must contain uppercase, lowercase, number (6-12 chars)
                        </p>
                    </div>
                    
                    <!-- Department -->
                    <div class="animate-fade-in" style="animation-delay: 0.7s;">
                        <label for="cmddept" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Department *</label>
                        <select id="cmddept" name="cmddept" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all">
                            <option value="">Select Department</option>
                            <option value="Security">Security</option>
                            <option value="Bursary">Bursary</option>
                            <option value="Student Affairs">Student Affairs</option>
                            <option value="Clinic">Clinic</option>
                            <option value="ICT">ICT</option>
                            <option value="Admin">Admin</option>
                            <option value="Science & Technology">Science & Technology</option>
                            <option value="Management Technology">Management Technology</option>
                            <option value="Engineering Technology">Engineering Technology</option>
                        </select>
                    </div>
                    
                    <!-- Employee Type -->
                    <div class="animate-fade-in" style="animation-delay: 0.8s;">
                        <label for="cmdemployeetype" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Employee Type *</label>
                        <select id="cmdemployeetype" name="cmdemployeetype" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all">
                            <option value="">Select Employee Type</option>
                            <option value="Academic">Academic</option>
                            <option value="Non-Academic">Non-Academic</option>
                        </select>
                    </div>
                    
                    <!-- Basic Salary -->
                    <div class="animate-fade-in" style="animation-delay: 0.9s;">
                        <label for="txtbasic_salary" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Basic Salary *</label>
                        <div class="relative">
                            <input type="number" step="0.01" id="txtbasic_salary" name="txtbasic_salary" required
                                class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md input-focus transition-all"
                                placeholder="Enter basic salary">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-rupee-sign text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="animate-fade-in flex justify-center" style="animation-delay: 1s;">
                        <button type="submit" name="btnsubmit" 
                            class="w-1/2 px-4 py-2 text-sm bg-sail-blue text-white rounded-md font-medium transition-all btn-hover">
                            <i class="fas fa-user-plus mr-2"></i> Register
                        </button>
                    </div>
                    
                    <!-- Login Link -->
                    <div class="text-center animate-fade-in" style="animation-delay: 1.1s;">
                        <p class="text-xs text-gray-600">
                            Already have an account? 
                            <a href="../Employee/index.php" class="text-sail-blue hover:text-sail-red font-medium">Login here</a>
                        </p>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
    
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
        
        // Form validation
        $("form").validate({
            rules: {
                txtfullname: "required",
                txtphone: {
                    required: true,
                    minlength: 10,
                    maxlength: 15
                },
                cmdsex: "required",
                txtemail: {
                    required: true,
                    email: true
                },
                txtpassword: {
                    required: true,
                    minlength: 6,
                    maxlength: 12,
                    pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/
                },
                cmddept: "required",
                cmdemployeetype: "required",
                txtbasic_salary: {
                    required: true,
                    min: 0
                }
            },
            messages: {
                txtpassword: {
                    pattern: "Must contain uppercase, lowercase and number"
                }
            },
            errorElement: "span",
            errorPlacement: function(error, element) {
                error.addClass("text-red-500 text-xs mt-1");
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("border-red-500").removeClass("border-gray-300");
            },
            unhighlight: function(element) {
                $(element).removeClass("border-red-500").addClass("border-gray-300");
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