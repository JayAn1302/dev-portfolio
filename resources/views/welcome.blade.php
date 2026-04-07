<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DevPortfolio</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-orange': '#ff8a00',
                        'brand-dark-gray': '#18181b',
                    },
                    boxShadow: {
                        'orange-button-glow': '0 0 15px rgba(255, 138, 0, 0.4)',
                        'orange-glow': '0 0 40px rgba(255, 138, 0, 0.3)',
                    }
                }
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-[#0f0f11] text-gray-100 font-sans selection:bg-brand-orange selection:text-white">

    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

        <nav class="flex justify-between items-center py-8">
            <div class="text-2xl font-bold tracking-tight">
                <span class="text-brand-orange">Dev</span>Portfolio
            </div>
            
            <div class="flex items-center gap-8">
                <div class="hidden lg:flex items-center space-x-8 text-sm font-medium text-gray-300">
                    <a href="#about" class="hover:text-brand-orange transition">About Me</a>
                    <a href="#skills" class="hover:text-brand-orange transition">Skills</a>
                    <a href="#projects" class="hover:text-brand-orange transition">Projects</a>
                    <a href="#contact" class="hover:text-brand-orange transition">Contact</a>
                </div>

                <a href="#contact" class="px-6 py-2 bg-brand-orange text-white rounded-full font-semibold shadow-orange-button-glow hover:bg-orange-600 transition duration-200 inline-block">
                    Let's Talk
                </a>
            </div>
        </nav>

        <header class="py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative">
            <div class="relative z-10 space-y-6">
                <h1 class="text-5xl lg:text-6xl font-bold tracking-tight leading-tight">
                    Hi, I'm <span class="text-brand-orange whitespace-nowrap">Jay-an 👋</span>
                </h1>
                
                <h2 class="text-xl lg:text-2xl font-bold text-brand-orange tracking-wide">
                    Full-Stack Developer
                </h2>
                
                <p class="text-base text-gray-400 max-w-lg leading-relaxed">
                    Specializing in PHP, Laravel, and React, I engineer full-stack solutions that solve real-world problems. I craft clean code and intuitive user interfaces for everything from robust database managers to interactive web apps.
                </p>
                
                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="#contact" class="px-8 py-3 bg-brand-orange text-white rounded-full font-semibold shadow-orange-button-glow hover:bg-orange-600 transition duration-200 flex items-center gap-2">
                        Contact Me &rarr;
                    </a>
                    <a href="/assets/Jay-an_CV.pdf" download="Jay-an_FullStack_CV.pdf" class="px-8 py-3 border border-gray-600 text-gray-300 rounded-full font-semibold hover:border-brand-orange hover:text-brand-orange transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download CV
                    </a>
                </div>
            </div> 
            
            <div class="relative z-10 flex justify-center lg:justify-end">
                <div class="absolute top-0 right-10 w-32 h-32 bg-brand-orange opacity-30 blur-3xl rounded-full"></div>
                
                <div class="relative bg-brand-orange w-[280px] h-[280px] sm:w-[380px] sm:h-[380px] overflow-hidden shadow-orange-glow border-4 border-[#0f0f11]" 
     style="border-radius: 61% 39% 52% 48% / 44% 59% 41% 56%;">
    <img src="{{ asset('images/profile-pic.jpeg') }}" 
         alt="Jay-an Portrait" 
         class="w-full h-full object-cover object-center">
</div>
            </div>
        </header>

        <section id="about" class="py-20">
            <div class="container mx-auto">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    
                    <div class="w-full lg:w-1/2 relative">
                        <div class="grid grid-cols-2 gap-4 border-2 border-brand-orange rounded-3xl p-4">
                            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=400&auto=format&fit=crop" class="rounded-xl w-full h-48 object-cover" alt="Coding">
                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=400&auto=format&fit=crop" class="rounded-xl w-full h-48 object-cover" alt="Logic">
                            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=400&auto=format&fit=crop" class="rounded-xl w-full h-48 object-cover" alt="Security">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=400&auto=format&fit=crop" class="rounded-xl w-full h-48 object-cover" alt="Analytics">
                            
                            <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-brand-orange text-white px-6 py-2 rounded-full font-bold shadow-xl whitespace-nowrap">
                                Willing to learn
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-1/2">
                        <h2 class="text-4xl font-bold mb-4">About <span class="text-brand-orange">Me</span></h2>
                        <h3 class="text-xl font-semibold mb-6">Full-Stack Developer</h3>
                        
                        <p class="text-gray-400 leading-relaxed mb-8">
                            Specializing in PHP, Laravel, and React, I engineer full-stack solutions that solve real-world problems. I craft clean code and intuitive user interfaces for everything from robust database managers to interactive web apps. I thrive in fast-paced environments and am constantly pushing myself to adopt new technologies.
                        </p>

                        <div class="flex flex-wrap items-center gap-4 mt-8">
                            <a href="#projects" class="px-8 py-3 bg-brand-orange text-white rounded-full font-semibold hover:bg-orange-600 transition duration-200 inline-block text-center">
                                View Portfolio
                            </a>
                            
                            <a href="#contact" class="px-8 py-3 bg-transparent border border-gray-600 text-gray-300 rounded-full font-semibold hover:border-brand-orange hover:text-brand-orange transition duration-200 flex items-center gap-2 inline-block text-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Contact Me
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="skills" class="py-20">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">My <span class="text-brand-orange">Technical Skills</span></h2>
                <p class="text-gray-400 text-sm max-w-xl mx-auto">The tools and technologies I use to bring digital products to life.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-brand-dark-gray p-6 rounded-2xl border border-[#27272a] hover:border-brand-orange/50 transition duration-300">
                    <div class="w-12 h-12 bg-brand-orange/10 rounded-lg flex items-center justify-center mb-4 text-brand-orange">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Frontend</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> React.js</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Tailwind CSS</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> JavaScript (ES6+)</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Bootstrap</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> HTML5 / CSS3</li>
                    </ul>
                </div>

                <div class="bg-brand-dark-gray p-6 rounded-2xl border border-[#27272a] hover:border-brand-orange/50 transition duration-300">
                    <div class="w-12 h-12 bg-brand-orange/10 rounded-lg flex items-center justify-center mb-4 text-brand-orange">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-7 0V4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Backend</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> PHP</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Laravel</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Node.js</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Express.js</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> RESTful APIs</li>
                    </ul>
                </div>

                <div class="bg-brand-dark-gray p-6 rounded-2xl border border-[#27272a] hover:border-brand-orange/50 transition duration-300">
                    <div class="w-12 h-12 bg-brand-orange/10 rounded-lg flex items-center justify-center mb-4 text-brand-orange">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Database</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> MySQL</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Relational Design</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Query Optimization</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Data Modeling</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Eloquent ORM</li>
                    </ul>
                </div>

                <div class="bg-brand-dark-gray p-6 rounded-2xl border border-[#27272a] hover:border-brand-orange/50 transition duration-300">
                    <div class="w-12 h-12 bg-brand-orange/10 rounded-lg flex items-center justify-center mb-4 text-brand-orange">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2H3m16 4v1a2 2 0 01-2 2H6.711a2 2 0 01-1.764-1.065l-1.046-2.094A2 2 0 015.665 7H11"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">Tools & Version Control</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Git & GitHub</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> VS Code</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Postman</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Composer</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> NPM / Yarn</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="projects" class="py-20">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Featured <span class="text-brand-orange">Projects</span></h2>
                <p class="text-gray-400 text-sm max-w-xl mx-auto">A selection of my recent full-stack applications and digital solutions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-brand-dark-gray rounded-2xl border border-[#27272a] overflow-hidden hover:border-brand-orange/50 transition duration-300 group flex flex-col">
                    <div class="h-48 overflow-hidden relative border-b border-[#27272a]">
                        <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=800&auto=format&fit=crop" 
                             alt="DormFix" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-brand-orange transition">DormFix</h3>
                        <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                            A dedicated maintenance request platform for dormitory residents, streamlining the reporting and tracking of facility issues for faster resolutions.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Laravel</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Tailwind CSS</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">MySQL</span>
                        </div>
                        <div class="flex items-center gap-4 text-sm font-semibold mt-auto">
                            <a href="#" onclick="alert('Live demo is currently being provisioned. Please check back later!'); return false;" class="text-brand-orange hover:text-orange-400 flex items-center gap-1 transition">
                                Live Demo <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                            <a href="#" onclick="alert('Source code will be published to GitHub shortly after submission!'); return false;" class="text-gray-400 hover:text-white flex items-center gap-1 transition">
                                GitHub <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-[#18181b] rounded-2xl border border-[#27272a] overflow-hidden hover:border-brand-orange/50 transition duration-300 group flex flex-col">
                    <div class="h-48 overflow-hidden relative border-b border-[#27272a]">
                        <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800&auto=format&fit=crop" 
                             alt="PlayEnigma" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 right-4 bg-brand-orange text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-widest">
                            Digital Heist
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold group-hover:text-brand-orange transition">PlayEnigma</h3>
                        </div>
                        <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                            A high-energy, Kahoot-style social puzzle game where players act as elite hackers. Race against a ticking clock to isolate "secure nodes" and top the live leaderboard in a neon-soaked digital heist.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Socket.io</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">React</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Node.js</span>
                        </div>
                        <div class="flex items-center gap-4 text-sm font-semibold mt-auto">
                            <a href="#" onclick="alert('Live demo is currently being provisioned. Please check back later!'); return false;" class="text-brand-orange hover:text-orange-400 flex items-center gap-1 transition">
                                Join Lobby <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </a>
                            <a href="#" onclick="alert('Source code will be published to GitHub shortly after submission!'); return false;" class="text-gray-400 hover:text-white flex items-center gap-1 transition">
                                GitHub <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-brand-dark-gray rounded-2xl border border-[#27272a] overflow-hidden hover:border-brand-orange/50 transition duration-300 group flex flex-col">
                    <div class="h-48 overflow-hidden relative border-b border-[#27272a]">
                        <img src="https://images.unsplash.com/photo-1506521781263-d8422e82f27a?q=80&w=800&auto=format&fit=crop" 
                             alt="Vehicle Parking CRUD" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-brand-orange transition">Parking Management System</h3>
                        <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                            A robust CRUD application designed to manage vehicle parking logs, allowing administrators to track entries, exits, and spot availability in real-time.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">PHP</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Laravel</span>
                            <span class="text-xs font-medium bg-[#27272a] text-gray-300 px-3 py-1 rounded-md">Bootstrap</span>
                        </div>
                        <div class="flex items-center gap-4 text-sm font-semibold mt-auto">
                            <a href="#" onclick="alert('Source code will be published to GitHub shortly after submission!'); return false;" class="text-gray-400 hover:text-white flex items-center gap-1 transition">
                                GitHub <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-20 relative">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-brand-orange opacity-10 blur-3xl rounded-full z-0 pointer-events-none"></div>
            
            <div class="max-w-4xl mx-auto relative z-10">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold mb-4">Get In <span class="text-brand-orange">Touch</span></h2>
                    <p class="text-gray-400 text-sm max-w-xl mx-auto">Have a project in mind or just want to say hi? Feel free to send me a message!</p>
                </div>

                <div class="bg-[#18181b] p-8 md:p-12 rounded-3xl border border-[#27272a] shadow-xl">
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-500/20 border border-green-500 rounded-xl text-green-400 text-center font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf 
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Your Name</label>
                                <input type="text" id="name" name="name" required placeholder="John Doe" class="w-full px-4 py-3 bg-[#0f0f11] border border-[#27272a] rounded-xl text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Your Email</label>
                                <input type="email" id="email" name="email" required placeholder="john@example.com" class="w-full px-4 py-3 bg-[#0f0f11] border border-[#27272a] rounded-xl text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition">
                            </div>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-400 mb-2">Your Message</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Let's talk about..." class="w-full px-4 py-3 bg-[#0f0f11] border border-[#27272a] rounded-xl text-white focus:outline-none focus:border-brand-orange focus:ring-1 focus:ring-brand-orange transition resize-none"></textarea>
                        </div>
                        
                        <div class="text-center pt-4">
                            <button type="submit" class="px-10 py-4 bg-brand-orange text-white rounded-full font-bold shadow-orange-button-glow hover:bg-orange-600 transition duration-200 w-full sm:w-auto">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>

    <footer class="py-8 mt-12 border-t border-[#27272a] text-center">
        <p class="text-sm text-gray-500 mb-2">&copy; {{ date('Y') }} Jay-an. All rights reserved.</p>
        <div class="text-xs text-gray-600">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:text-brand-orange transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-brand-orange transition">Admin Login</a>
                @endauth
            @endif
        </div>
    </footer>

</body>
</html>