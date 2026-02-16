<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tsebolwazi Technical School | Excellence in Technical Education</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#b30000',
                        secondary: '#800000',
                        accent: '#ffe6e6',
                        darkGrey: '#2d2d2d',
                        midGrey: '#757575',
                        lightGrey: '#f5f5f5',
                        white: '#ffffff',
                        black: '#000000',
                    },
                    fontFamily: {
                        sans: ['Segoe UI', 'sans-serif'],
                        serif: ['Georgia', 'serif'],
                    },
                    keyframes: {
                        heroSlide: {
                            '0%': { opacity: '0', transform: 'scale(1)' },
                            '5%': { opacity: '1' },
                            '33%': { opacity: '1' },
                            '38%': { opacity: '0', transform: 'scale(1.05)' },
                            '100%': { opacity: '0' },
                        }
                    },
                    animation: {
                        heroSlide: 'heroSlide 15s infinite',
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styles that are harder to replicate with just utility classes or for specific overrides */
        .hero-slide:nth-child(1) { animation-delay: 0s; }
        .hero-slide:nth-child(2) { animation-delay: 5s; }
        .hero-slide:nth-child(3) { animation-delay: 10s; }
    </style>
</head>
<body class="bg-white text-black leading-relaxed font-sans">

    <nav class="flex justify-between items-center py-10 px-[8%] bg-white border-b border-[#eee] sticky top-0 z-[1000] max-md:flex-col max-md:gap-5 max-md:py-5 max-md:px-[5%]">
        <div class="logo font-extrabold text-4xl tracking-[2px] flex items-center gap-5 text-primary max-md:text-[28px]">
            <img src="logo.png" alt="Tsebolwazi Technical School Logo" class="h-[120px] w-auto max-md:h-[80px]"> 
            TSEBOLWAZI TECHNICAL SCHOOL
        </div>
        <ul class="nav-links flex list-none absolute left-1/2 -translate-x-1/2 max-md:relative max-md:left-0 max-md:translate-x-0 max-md:flex-wrap max-md:justify-center">
            <li class="mx-[15px]"><a href="index.php" class="text-black text-sm font-semibold uppercase transition-all duration-300 hover:text-secondary no-underline">Home</a></li>
            <li class="mx-[15px]"><a href="about.php" class="text-black text-sm font-semibold uppercase transition-all duration-300 hover:text-secondary no-underline">About</a></li>
            <li class="mx-[15px]"><a href="staff.php" class="text-black text-sm font-semibold uppercase transition-all duration-300 hover:text-secondary no-underline">Staff</a></li>
            <li class="mx-[15px]"><a href="#" class="text-black text-sm font-semibold uppercase transition-all duration-300 hover:text-secondary no-underline">Academics</a></li>
            <li class="mx-[15px]"><a href="#" class="text-black text-sm font-semibold uppercase transition-all duration-300 hover:text-secondary no-underline">Activities</a></li>
        </ul>
    </nav>

    <section class="h-[80vh] relative flex flex-col justify-center items-center text-center text-white p-5 overflow-hidden">
        <div class="hero-slideshow absolute top-0 left-0 w-full h-full -z-20">
            <div class="hero-slide absolute top-0 left-0 w-full h-full bg-cover bg-center opacity-0 animate-heroSlide" style="background-image: url('PICTURES/1.jpg');"></div>
            <div class="hero-slide absolute top-0 left-0 w-full h-full bg-cover bg-center opacity-0 animate-heroSlide" style="background-image: url('PICTURES/2.jpg');"></div>
            <div class="hero-slide absolute top-0 left-0 w-full h-full bg-cover bg-center opacity-0 animate-heroSlide" style="background-image: url('PICTURES/3.jpg');"></div>
        </div>
        <div class="hero-overlay absolute top-0 left-0 w-full h-full -z-10 bg-gradient-to-b from-[rgba(179,0,0,0.7)] to-[rgba(179,0,0,0.7)]"></div>
        <h1 class="text-[4rem] font-serif mb-2.5 tracking-[3px] max-lg:text-5xl max-md:text-[2.5rem]">TSEBOLWAZI TECHNICAL SCHOOL</h1>
        <p class="text-2xl font-light mb-[30px] max-md:text-xl">Matric Class of 2026: Innovating for the Future</p>
        <div class="flex gap-5 max-md:flex-col max-md:gap-4">
            <a href="#" class="btn py-4 px-9 border-none cursor-pointer font-bold uppercase transition-all duration-300 no-underline inline-block hover:opacity-90 hover:-translate-y-[3px] hover:shadow-lg bg-white text-primary">Application Form</a>
            <a href="#" class="btn py-4 px-9 border-none cursor-pointer font-bold uppercase transition-all duration-300 no-underline inline-block hover:opacity-90 hover:-translate-y-[3px] hover:shadow-lg bg-transparent border-2 border-white text-white">Latest Newsletter</a>
        </div>
    </section>

    <section class="flex justify-around py-[60px] px-[8%] bg-primary text-white text-center max-md:flex-wrap max-md:gap-8">
        <div class="stat-item">
            <h2 class="text-5xl mb-[5px]">1.2K+</h2>
            <p class="uppercase text-xs text-accent tracking-[1px]">Current Enrollments</p>
        </div>
        <div class="stat-item">
            <h2 class="text-5xl mb-[5px]">45+</h2>
            <p class="uppercase text-xs text-accent tracking-[1px]">Qualified Educators</p>
        </div>
        <div class="stat-item">
            <h2 class="text-5xl mb-[5px]">25+</h2>
            <p class="uppercase text-xs text-accent tracking-[1px]">Clubs &amp; Sports</p>
        </div>
        <div class="stat-item">
            <h2 class="text-5xl mb-[5px]">100%</h2>
            <p class="uppercase text-xs text-accent tracking-[1px]">Dedication</p>
        </div>
    </section>

    <section class="flex py-[100px] px-[8%] gap-[50px] items-center max-lg:flex-col">
        <div class="flex-1">
            <h2 class="font-serif text-5xl mb-5 text-primary">Our Legacy</h2>
            <p>Established with the vision of intellectual and industrial liberation, Tsebolwazi Technical School has grown from a local initiative into a beacon of technical excellence. We believe that practical skills and quality education are the pillars of a successful life.</p>
            <br>
            <p>Our history is built on the strength of our community, overcoming challenges to rank among the top-performing institutions in the region.</p>
            <br>
            <a href="#" class="text-primary font-bold no-underline transition-all duration-300 hover:text-secondary hover:underline">LEARN MORE →</a>
        </div>
        <div class="flex-1 bg-lightGrey h-[400px] rounded overflow-hidden relative w-full after:content-[''] after:absolute after:top-0 after:left-0 after:w-full after:h-full after:bg-primary after:opacity-40 after:pointer-events-none">
            <img src="https://images.unsplash.com/photo-1577891748550-6997f0d3a9a7?q=80&amp;w=2070&amp;auto=format&amp;fit=crop" alt="School Hall" class="w-full h-full object-cover">
        </div>
    </section>

    <section class="py-[100px] px-[8%] bg-lightGrey text-center">
        <h2 class="text-[2.5rem] mb-[50px] font-serif text-primary">Technical & Academic Streams</h2>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(300px,1fr))] gap-[30px]">
            <div class="bg-white p-10 rounded text-left border-b-[5px] border-primary transition-all duration-400 hover:-translate-y-[10px] hover:bg-primary hover:text-white group">
                <i class="fas fa-microscope text-[2rem] mb-5 text-secondary group-hover:text-white"></i>
                <h3 class="text-xl font-bold mb-2">Engineering & Science</h3>
                <p>Physical Sciences and Laboratory Research.</p>
            </div>
            <div class="bg-white p-10 rounded text-left border-b-[5px] border-primary transition-all duration-400 hover:-translate-y-[10px] hover:bg-primary hover:text-white group">
                <i class="fas fa-calculator text-[2rem] mb-5 text-secondary group-hover:text-white"></i>
                <h3 class="text-xl font-bold mb-2">Mathematics</h3>
                <p>Pure Mathematics and Engineering Statistics.</p>
            </div>
            <div class="bg-white p-10 rounded text-left border-b-[5px] border-primary transition-all duration-400 hover:-translate-y-[10px] hover:bg-primary hover:text-white group">
                <i class="fas fa-hard-hat text-[2rem] mb-5 text-secondary group-hover:text-white"></i>
                <h3 class="text-xl font-bold mb-2">Civil Engineering</h3>
                <p>Construction, Woodworking, and Civil Services.</p>
            </div>
            <div class="bg-white p-10 rounded text-left border-b-[5px] border-primary transition-all duration-400 hover:-translate-y-[10px] hover:bg-primary hover:text-white group">
                <i class="fas fa-bolt text-[2rem] mb-5 text-secondary group-hover:text-white"></i>
                <h3 class="text-xl font-bold mb-2">Electrical Engineering</h3>
                <p>Power Systems, Electronics, and Digital Systems.</p>
            </div>
            <div class="bg-white p-10 rounded text-left border-b-[5px] border-primary transition-all duration-400 hover:-translate-y-[10px] hover:bg-primary hover:text-white group">
                <i class="fas fa-language text-[2rem] mb-5 text-secondary group-hover:text-white"></i>
                <h3 class="text-xl font-bold mb-2">Languages</h3>
                <p>English, Afrikaans, Sesotho, and isiZulu.</p>
            </div>
        </div>
    </section>

    <section class="py-[100px] px-[8%] flex gap-[60px] max-lg:flex-col">
        <div class="flex-1 bg-lightGrey h-[500px] rounded overflow-hidden relative w-full after:content-[''] after:absolute after:top-0 after:left-0 after:w-full after:h-full after:bg-primary after:opacity-40 after:pointer-events-none max-lg:w-full">
            <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&amp;w=2070&amp;auto=format&amp;fit=crop" alt="Student Activities" class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
            <h2 class="text-[2.5rem] mb-[50px] font-serif text-primary text-left">Co-Curricular</h2>
            <div class="mb-[30px] pb-[15px] border-b border-[#eee]">
                <h4 class="text-[1.2rem] mb-[10px] flex items-center gap-[10px] text-secondary"><i class="fas fa-running"></i> Athletics</h4>
                <p>Competitive track and field programs focused on discipline and health.</p>
            </div>
            <div class="mb-[30px] pb-[15px] border-b border-[#eee]">
                <h4 class="text-[1.2rem] mb-[10px] flex items-center gap-[10px] text-secondary"><i class="fas fa-paint-brush"></i> Performing Arts</h4>
                <p>Drama, choir, and traditional dance groups that celebrate our heritage.</p>
            </div>
            <div class="mb-[30px] pb-[15px] border-b border-[#eee]">
                <h4 class="text-[1.2rem] mb-[10px] flex items-center gap-[10px] text-secondary"><i class="fas fa-code"></i> Dev Club</h4>
                <p>Learning modern web development, robotics, and software engineering.</p>
            </div>
            <div class="mb-[30px] pb-[15px] border-b border-[#eee]">
                <h4 class="text-[1.2rem] mb-[10px] flex items-center gap-[10px] text-secondary"><i class="fas fa-pen-nib"></i> Publications</h4>
                <p>The "Tsebolwazi Times" student-led magazine and journalism society.</p>
            </div>
        </div>
    </section>

    <section class="bg-secondary text-white py-[80px] px-[8%] text-center">
        <h2 class="text-4xl mb-5">Stay Updated</h2>
        <p class="mb-5">Subscribe to receive admissions updates and school news.</p>
        <form class="flex justify-center items-center gap-[10px] flex-wrap max-md:flex-col">
            <input type="email" placeholder="Your Email Address" required class="p-[15px] w-[300px] max-w-full border-none text-base max-md:w-full text-black">
            <button type="submit" class="py-[15px] px-[35px] bg-white text-secondary border-none font-bold uppercase transition-all duration-300 hover:bg-accent cursor-pointer">Subscribe</button>
        </form>
    </section>

    <footer class="bg-primary text-white py-[80px] px-[8%] pb-5">
        <div class="grid grid-cols-3 gap-10 mb-[50px] max-md:grid-cols-1 max-md:gap-[30px]">
            <div class="footer-col">
                <h4 class="border-b border-secondary pb-[10px] mb-5 uppercase">Tsebolwazi Technical</h4>
                <p>1221 Knowledge Street<br>Frankfort, 9830</p>
            </div>
            <div class="footer-col">
                <h4 class="border-b border-secondary pb-[10px] mb-5 uppercase">Main Office</h4>
                <p>Mon - Fri: 07:00 - 16:00<br>Sat: 08:00 - 12:00</p>
            </div>
            <div class="footer-col">
                <h4 class="border-b border-secondary pb-[10px] mb-5 uppercase">Contact Us</h4>
                <p>058 500 0000<br>admin@peolanops.edu.za</p>
            </div>
        </div>
        <div class="text-center border-t border-[rgba(255,255,255,0.1)] pt-5 text-xs text-accent">
            © 2026 Tsebolwazi Technical School. All Rights Reserved. | <a href="https://detwet.com" class="text-inherit no-underline hover:underline">Developed by DEWET Technologies</a>
        </div>
    </footer>

    <a href="#" class="fixed bottom-[30px] right-[30px] bg-[#25d366] text-white w-[60px] h-[60px] rounded-full flex justify-center items-center text-[30px] shadow-lg no-underline z-[1000]"><i class="fab fa-whatsapp"></i></a>

</body>
</html>