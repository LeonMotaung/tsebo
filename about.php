<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Tsebolwazi Technical School</title>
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
                }
            }
        }
    </script>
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

    <header class="h-[50vh] relative flex flex-col justify-center items-center text-center text-white p-5 overflow-hidden bg-cover bg-center bg-[linear-gradient(rgba(179,0,0,0.8),rgba(179,0,0,0.8)),url('PICTURES/2.jpg')]">
        <h1 class="text-[4rem] font-serif mb-2.5 tracking-[3px] max-lg:text-5xl max-md:text-[2.5rem]">ABOUT US</h1>
        <p class="text-2xl font-light max-md:text-xl">Building a Future of Excellence</p>
    </header>

    <section class="flex items-center gap-[60px] py-[100px] px-[8%] max-lg:flex-col">
        <div class="flex-1 h-[400px] bg-[#ccc] rounded overflow-hidden relative w-full after:content-[''] after:absolute after:top-0 after:left-0 after:w-full after:h-full after:bg-primary after:opacity-40 after:pointer-events-none max-lg:h-[300px]">
            <img src="https://images.unsplash.com/photo-1544531320-985054378036?q=80&w=1587&auto=format&fit=crop" alt="Principal" class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
            <h2 class="font-serif text-[2.5rem] mb-5 text-primary">Principal's Welcome</h2>
            <p>Welcome to Tsebolwazi Technical School. It is my distinctive privilege to lead this institution into a new era of technical innovation and academic achievement.</p>
            <br>
            <p>Our school stands as a testament to the power of community, resilience, and the unwavering belief that every child deserves quality education. We are not just a school; we are a family dedicated to nurturing the next generation of leaders.</p>
            <p class="mt-5 font-bold italic text-secondary">- Mr. S. Mokoena, Principal</p>
        </div>
    </section>

    <section class="flex gap-[50px] bg-lightGrey py-[100px] px-[8%] max-lg:flex-col">
        <div class="flex-1 bg-white p-10 border-b-[5px] border-primary text-center transition-all duration-300 hover:-translate-y-[5px] hover:shadow-lg">
            <i class="fas fa-bullseye text-[3rem] mb-5 text-secondary"></i>
            <h3 class="mb-[15px] text-[1.5rem] font-bold">Our Mission</h3>
            <p>To provide high-quality technical education that empowers learners with the skills, values, and knowledge to succeed in a dynamic industrial world.</p>
        </div>
        <div class="flex-1 bg-white p-10 border-b-[5px] border-primary text-center transition-all duration-300 hover:-translate-y-[5px] hover:shadow-lg">
            <i class="fas fa-eye text-[3rem] mb-5 text-secondary"></i>
            <h3 class="mb-[15px] text-[1.5rem] font-bold">Our Vision</h3>
            <p>To be a leading educational institution that produces holistic, globally competitive, and socially responsible citizens who contribute positively to society.</p>
        </div>
    </section>

    <section class="bg-primary text-white text-center py-[100px] px-[8%]">
        <h2 class="text-[2.5rem] mb-[50px] font-serif border-b border-[#444] inline-block pb-[10px]">Our History</h2>
        <p class="max-w-[800px] mx-auto mb-5 text-[1.1rem] text-accent">Founded in 1995, Tsebolwazi Technical School began with just 3 classrooms and 120 students. Through the dedication of our founding educators and the support of the Frankfort community, we have expanded to serve over 1,200 learners correctly.</p>
        <p class="max-w-[800px] mx-auto mb-5 text-[1.1rem] text-accent">Over the decades, we have maintained a 95% pass rate, producing engineers, artisans, technicians, and leaders who now serve our nation with pride.</p>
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
