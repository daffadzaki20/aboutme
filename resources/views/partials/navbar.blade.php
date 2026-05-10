<nav class="fixed top-0 w-full z-50 bg-slate-900/80 backdrop-blur border-b border-slate-800">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div class="flex items-center justify-between">

            <!-- Logo -->
            <a href="/" class="text-2xl font-bold text-cyan-400">
                AboutMe
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">

                <a href="/"
                    class="hover:text-cyan-400 transition {{ request()->is('/') ? 'text-cyan-400' : 'text-white' }}">
                    Home
                </a>

                <a href="/about"
                    class="hover:text-cyan-400 transition {{ request()->is('about') ? 'text-cyan-400' : 'text-white' }}">
                    About
                </a>

                <a href="/skills"
                    class="hover:text-cyan-400 transition {{ request()->is('skills') ? 'text-cyan-400' : 'text-white' }}">
                    Skills
                </a>

                <a href="/projects"
                    class="hover:text-cyan-400 transition {{ request()->is('projects') ? 'text-cyan-400' : 'text-white' }}">
                    Projects
                </a>

                <a href="/learning"
                    class="hover:text-cyan-400 transition {{ request()->is('learning') ? 'text-cyan-400' : 'text-white' }}">
                    Learning
                </a>
                    <a href="/certificate"
                        class="hover:text-cyan-400 transition {{ request()->is('certificate') ? 'text-cyan-400' : 'text-white' }}">
                        Certificat
                <a href="/contact"
                    class="hover:text-cyan-400 transition {{ request()->is('contact') ? 'text-cyan-400' : 'text-white' }}">
                    Contact
                </a>

                

            </div>

            <!-- Mobile Button -->
            <button id="menu-btn"
                class="md:hidden text-white text-3xl">

                ☰

            </button>

        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu"
            class="hidden md:hidden flex-col gap-4 mt-6 pb-4 text-sm font-medium">

            <a href="/" class="block hover:text-cyan-400">
                Home
            </a>

            <a href="/about" class="block hover:text-cyan-400">
                About
            </a>

            <a href="/skills" class="block hover:text-cyan-400">
                Skills
            </a>

            <a href="/projects" class="block hover:text-cyan-400">
                Projects
            </a>

            <a href="/certificate" class="block hover:text-cyan-400">
                certificate
            </a>

            <a href="/learning" class="block hover:text-cyan-400">
                Learning
            </a>

            <a href="/contact" class="block hover:text-cyan-400">
                Contact
            </a>

        </div>

    </div>

</nav>

<script>

    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

</script>