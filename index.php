<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAIL - Employee Management System</title>
    <meta name="description" content="Official Employee Management Portal of Steel Authority of India Limited">
    <meta name="keywords" content="SAIL, Steel Plant, HRMS, Employee Portal, Ranchi">
    <meta name="author" content="Steel Authority of India Limited">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="image/sail_logo.png">
    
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
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
    
    <style>
        /* Custom animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        /* Preloader animation */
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
        
        /* Hero section gradient */
        .hero-gradient {
            background: linear-gradient(135deg, 
                rgba(0,26,51,0.95) 0%, 
                rgba(0,64,128,0.9) 100%);
        }
        
        /* Feature card styling */
        .feature-card {
            border-left: 4px solid #003366;
        }
        
        /* Smooth transitions */
        .transition-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Card hover effect */
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -5px rgba(0, 0, 0, 0.1), 
                        0 5px 5px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Plant card border effect */
        .plant-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #cc0000 0%, #003366 100%);
        }
    </style>
</head>
<body class="font-sans antialiased bg-sail-light">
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
                    <a href="index.html" class="flex items-center">
                        <img src="image/sail.png" alt="SAIL Logo" class="h-12 md:h-16">
                        <div class="ml-2 md:ml-3">
                            <div class="text-lg md:text-xl font-bold text-white hidden sm:block">Steel Authority of India</div>
                            <div class="text-xs md:text-sm text-blue-200 hidden sm:block">Employee Management System</div>
                        </div>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Home</a>
                    <a href="Account/registration.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Registration</a>
                    <a href="Employee/index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="Admin/index.php" class="text-white hover:text-sail-red font-medium transition-smooth text-sm">Admin Login</a>
                </div>
                
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-white focus:outline-none">
                    <i class="mdi mdi-menu text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-3 pb-3">
                <div class="flex flex-col space-y-2">
                    <a href="#home" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Home</a>
                    <a href="Account/registration.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Registration</a>
                    <a href="Employee/index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Employee Login</a>
                    <a href="Admin/index.php" class="text-white hover:text-sail-red px-3 py-2 font-medium transition-smooth text-sm">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Reduced height) -->
    <section id="home" class="relative pt-24 pb-16 md:pt-28 md:pb-20">
        <div class="absolute inset-0 overflow-hidden">
            <img src="https://sail.co.in/sites/default/files/2022-05/SAIL-Plant.jpg" 
                 alt="SAIL Steel Plant" 
                 class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative container mx-auto px-4 sm:px-6">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4 animate-fade-in leading-tight">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-white to-blue-100">SAIL Employee Portal</span>
                </h1>
                <p class="text-base sm:text-lg text-blue-100 mb-6 animate-fade-in" style="animation-delay: 0.2s;">
                    Integrated HR services and workforce management for India's premier steel manufacturer
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-3 animate-fade-in" style="animation-delay: 0.4s;">
                    <a href="Account/registration.php" class="px-6 py-3 bg-sail-red hover:bg-red-700 text-white font-medium rounded-lg transition-smooth shadow-md hover:shadow-lg text-sm sm:text-base">
                        <div class="flex items-center justify-center">
                            <i class="mdi mdi-account-plus mr-2"></i>
                            Employee Registration
                        </div>
                    </a>
                    <a href="Employee/index.php" class="px-6 py-3 bg-transparent border border-white hover:bg-white/10 text-white font-medium rounded-lg transition-smooth shadow-md hover:shadow-lg text-sm sm:text-base">
                        <div class="flex items-center justify-center">
                            <i class="mdi mdi-login mr-2"></i>
                            Employee Login
                        </div>
                    </a>
                </div>
                
                <div class="mt-8 flex justify-center animate-fade-in" style="animation-delay: 0.6s;">
                    <div class="flex items-center text-blue-100 text-sm">
                        <i class="mdi mdi-shield-check text-sail-red mr-2"></i>
                        <span>Secure & Government Certified Platform</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 sm:py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-sail-blue mb-3">Modern Workforce Solutions</h2>
                <p class="text-base text-gray-600 max-w-3xl mx-auto">
                    Designed specifically for the unique requirements of steel manufacturing operations
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="group relative overflow-hidden rounded-lg bg-white shadow-md transition-smooth card-hover h-full feature-card">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-sail-blue/10 flex items-center justify-center mr-4">
                                <i class="mdi mdi-account-group-outline text-sail-blue text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-sail-blue">Centralized Employee Database</h3>
                        </div>
                        <p class="text-gray-600 mb-4 text-sm">
                            Comprehensive employee profiles with plant-wise categorization, skill mapping, and advanced search capabilities.
                        </p>
                        <ul class="space-y-2 text-gray-600 text-sm">
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Biometric integration</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Document management</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Plant transfer history</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Feature 2 -->
                <div class="group relative overflow-hidden rounded-lg bg-white shadow-md transition-smooth card-hover h-full feature-card">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-sail-blue/10 flex items-center justify-center mr-4">
                                <i class="mdi mdi-calendar-account-outline text-sail-blue text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-sail-blue">Automated Leave Management</h3>
                        </div>
                        <p class="text-gray-600 mb-4 text-sm">
                            Streamlined leave processing with automated approvals and balance calculations.
                        </p>
                        <ul class="space-y-2 text-gray-600 text-sm">
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Mobile approval workflow</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Shift pattern integration</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Customizable leave policies</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Feature 3 -->
                <div class="group relative overflow-hidden rounded-lg bg-white shadow-md transition-smooth card-hover h-full feature-card">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-sail-blue/10 flex items-center justify-center mr-4">
                                <i class="mdi mdi-chart-bar text-sail-blue text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-sail-blue">Performance Analytics</h3>
                        </div>
                        <p class="text-gray-600 mb-4 text-sm">
                            Real-time dashboards and reports to track productivity and safety compliance.
                        </p>
                        <ul class="space-y-2 text-gray-600 text-sm">
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Department-wise metrics</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Custom report builder</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-check-circle text-sail-blue mr-2 mt-0.5"></i>
                                <span>Export to Excel/PDF</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Plants Section -->
    <section class="py-12 sm:py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-sail-blue mb-3">Our Integrated Steel Plants</h2>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Connecting our workforce across India's premier steel manufacturing facilities
                </p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                   <!-- Plant 1 -->

             <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-smooth card-hover plant-card">
                    <img src="image/ranchi.png" 
                         alt="Ranchi Corporate Office" 
                         class="w-full h-48 sm:h-56 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-sail-blue/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 text-white">
                        <h3 class="text-lg sm:text-xl font-bold mb-1">Ranchi Corporate Office</h3>
                        <p class="text-blue-100 text-sm sm:text-base mb-2">Jharkhand | Headquarters</p>
                        <div class="flex items-center text-sm">
                            <i class="mdi mdi-account-multiple text-sail-red mr-2"></i>
                            <span>2500+ Employees</span>
                        </div>
                    </div>
                </div>
                <!-- Plant 2 -->
                <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-smooth card-hover plant-card">
                    <img src="image/bokaro.jpg" 
                         alt="Bokaro Steel Plant" 
                         class="w-full h-48 sm:h-56 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-sail-blue/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 text-white">
                        <h3 class="text-lg sm:text-xl font-bold mb-1">Bokaro Steel Plant</h3>
                        <p class="text-blue-100 text-sm sm:text-base mb-2">Jharkhand | Established 1964</p>
                        <div class="flex items-center text-sm">
                            <i class="mdi mdi-account-multiple text-sail-red mr-2"></i>
                            <span>1,200+ Employees</span>
                        </div>
                    </div>
                </div>
                
                <!-- Plant 3 -->
                <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-smooth card-hover plant-card">
                    <img src="image/bhilai.jpg"  
                         alt="Bhilai Steel Plant" 
                         class="w-full h-48 sm:h-56 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-sail-blue/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 text-white">
                        <h3 class="text-lg sm:text-xl font-bold mb-1">Bhilai Steel Plant</h3>
                        <p class="text-blue-100 text-sm sm:text-base mb-2">Chhattisgarh | Established 1955</p>
                        <div class="flex items-center text-sm">
                            <i class="mdi mdi-account-multiple text-sail-red mr-2"></i>
                            <span>800+ Employees</span>
                        </div>
                    </div>
                </div>
                
                <!-- Plant 3 -->
               
            </div>
            
            <div class="mt-12 text-center">
                <a href="#" class="inline-flex items-center px-5 py-2 border border-sail-blue text-sail-blue rounded-lg hover:bg-sail-blue hover:text-white transition-smooth text-sm sm:text-base">
                    <span>View All SAIL Facilities</span>
                    <i class="mdi mdi-chevron-right ml-1"></i>
                </a>
            </div>
        </div>
    </section>

<!-- Footer -->
<!-- Responsive Footer - Compact Mobile/Full Desktop -->
<footer class="bg-gradient-to-b from-sail-gradient-start to-sail-gradient-end text-white">
    <!-- Desktop Footer (unchanged) -->
    <div class="hidden md:block">
        <div class="container mx-auto px-4 sm:px-6 pt-12 pb-6">
            <div class="flex flex-col md:flex-row justify-between items-start mb-8">
                <div class="mb-6 md:mb-0">
                    <div class="flex items-center">
                        <img src="image/sail.png" alt="SAIL Logo" class="h-12">
                        <div class="ml-3">
                            <h3 class="text-lg font-bold">Steel Authority of India Limited</h3>
                            <p class="text-blue-200 text-sm">Employee Management System</p>
                        </div>
                    </div>
                    <div class="mt-4 flex space-x-3">
                        <a href="https://www.facebook.com/SAILsteelofficial/" class="text-blue-200 hover:text-white transition-smooth">
                            <i class="mdi mdi-facebook text-xl"></i>
                        </a>
                        <a href="https://x.com/SAILsteel" class="text-blue-200 hover:text-white transition-smooth">
                            <i class="mdi mdi-twitter text-xl"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/steel-authority-of-india-limited/?originalSubdomain=in" class="text-blue-200 hover:text-white transition-smooth">
                            <i class="mdi mdi-linkedin text-xl"></i>
                        </a>
                        <a href="https://www.youtube.com/c/steelauthorityofindialtdsail" class="text-blue-200 hover:text-white transition-smooth">
                            <i class="mdi mdi-youtube text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 sm:gap-8">
                    <div>
                        <h4 class="font-bold text-base mb-3">Quick Links</h4>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-blue-200 hover:text-white transition-smooth text-sm">Home</a></li>
                            <li><a href="Account/registration.php" class="text-blue-200 hover:text-white transition-smooth text-sm">Registration</a></li>
                            <li><a href="Employee/index.php" class="text-blue-200 hover:text-white transition-smooth text-sm">Employee Login</a></li>
                            <li><a href="Admin/index.php" class="text-blue-200 hover:text-white transition-smooth text-sm">Admin Login</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-base mb-3">Resources</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-blue-200 hover:text-white transition-smooth text-sm">HR Policies</a></li>
                            <li><a href="#" class="text-blue-200 hover:text-white transition-smooth text-sm">Employee Handbook</a></li>
                            <li><a href="#" class="text-blue-200 hover:text-white transition-smooth text-sm">Training Materials</a></li>
                            <li><a href="#" class="text-blue-200 hover:text-white transition-smooth text-sm">FAQs</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-base mb-3">Contact</h4>
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <i class="mdi mdi-map-marker text-sail-red mr-2 mt-0.5"></i>
                                <span class="text-blue-200 text-sm">Ispat Bhawan, Lodhi Road, Ranchi - 835219</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-phone text-sail-red mr-2 mt-0.5"></i>
                                <span class="text-blue-200 text-sm">+91 11 2436 7171</span>
                            </li>
                            <li class="flex items-start">
                                <i class="mdi mdi-email text-sail-red mr-2 mt-0.5"></i>
                                <a href="mailto:hr@sail.co.in" class="text-blue-200 hover:text-white transition-smooth text-sm">hr@sail.co.in</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="pt-6 border-t border-blue-700 text-center">
                <p class="text-blue-300 text-xs sm:text-sm">
                    <?php include('inc/footer2.php'); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Mobile Footer (compact) -->
    <div class="md:hidden py-3">
        <div class="container mx-auto px-4">
            <!-- Social Icons -->
            <div class="flex justify-center space-x-4 mb-2">
                <a href="https://www.facebook.com/SAILsteelofficial/" class="text-blue-200 hover:text-white transition-smooth">
                    <i class="mdi mdi-facebook text-lg"></i>
                </a>
                <a href="https://x.com/SAILsteel" class="text-blue-200 hover:text-white transition-smooth">
                    <i class="mdi mdi-twitter text-lg"></i>
                </a>
                <a href="https://www.linkedin.com/company/steel-authority-of-india-limited/?originalSubdomain=in" class="text-blue-200 hover:text-white transition-smooth">
                    <i class="mdi mdi-linkedin text-lg"></i>
                </a>
                <a href="https://www.youtube.com/c/steelauthorityofindialtdsail" class="text-blue-200 hover:text-white transition-smooth">
                    <i class="mdi mdi-youtube text-lg"></i>
                </a>
            </div>
            
            <!-- Copyright -->
            <div class="text-center">
                <p class="text-blue-300 text-xs">
                    © 2025 C&IT-SAIL|Arun Kumar Mahto BITD'26 
                </p>
            </div>
        </div>
    </div>
</footer>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script>
        // Preloader
        $(window).on('load', function() {
            $('#preloader').fadeOut('slow');
        });
        
        // Mobile menu toggle
        $('#mobile-menu-button').click(function() {
            $('#mobile-menu').slideToggle();
            $(this).find('i').toggleClass('mdi-menu mdi-close');
        });
        
        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('#navbar').addClass('shadow-lg');
            } else {
                $('#navbar').removeClass('shadow-lg');
            }
        });
        
        // Smooth scrolling for anchor links
        $('a[href*="#"]').on('click', function(e) {
            e.preventDefault();
            $('html, body').animate(
                {
                    scrollTop: $($(this).attr('href')).offset().top - 80,
                },
                500,
                'easeInOutCubic'
            );
        });
    </script>
</body>
</html>