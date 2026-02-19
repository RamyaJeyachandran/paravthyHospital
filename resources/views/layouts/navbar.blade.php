<!-- Navbar -->
<nav class="sticky top-0 z-50 w-full border-b bg-white/95 backdrop-blur shadow-sm animate-fade-in">
    <div class="container mx-auto px-4 h-20 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white font-serif font-bold text-2xl animate-pulse">
                P
            </div>
            <div class="flex flex-col">
                <span class="font-serif text-xl font-bold text-primary leading-none">Parvathy</span>
                <span class="text-[10px] uppercase tracking-widest text-muted-foreground">Hospital</span>
            </div>
        </a>

        <!-- Desktop Nav -->
        <div class="hidden md:flex items-center gap-8">
            <a href="/" class="text-sm font-medium text-foreground/80 hover:text-primary transition-colors">Home</a>
            <a href="#specialities" class="text-sm font-medium text-foreground/80 hover:text-primary transition-colors">Specialities</a>
            <a href="#doctors" class="text-sm font-medium text-foreground/80 hover:text-primary transition-colors">Doctors</a>
            <a href="#facilities" class="text-sm font-medium text-foreground/80 hover:text-primary transition-colors">Facilities</a>
            <a href="#contact" class="text-sm font-medium text-foreground/80 hover:text-primary transition-colors">Contact</a>
        </div>

        <div class="hidden md:flex items-center gap-4">
            <a href="tel:+911234567890" class="flex items-center gap-2 text-sm font-medium text-destructive transition-transform hover:scale-105">
                <i data-lucide="phone" class="w-4 h-4"></i>
                <span>Emergency: 108</span>
            </a>
            <button class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg shadow-lg shadow-primary/20 flex items-center gap-2 font-medium transition-all hover:-translate-y-0.5" onclick="openModal()">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                Book Appointment
            </button>
        </div>

        <!-- Mobile Menu Button -->
        <button class="md:hidden" onclick="toggleMobileMenu()">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <!-- Mobile Nav Menu -->
    <div id="mobile-menu" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden transition-all duration-300 opacity-0">
        <div class="absolute right-0 top-0 h-full w-[300px] bg-white p-8 flex flex-col gap-6 transform translate-x-full transition-transform duration-300 shadow-2xl">
            <button class="absolute top-4 right-4" onclick="toggleMobileMenu()">
                <i data-lucide="x" class="w-6 h-6 text-muted-foreground"></i>
            </button>
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white font-serif font-bold text-xl">P</div>
                <span class="font-serif text-lg font-bold text-primary">Parvathy</span>
            </div>
            <a href="/" class="text-lg font-medium py-2 border-b border-muted/20" onclick="toggleMobileMenu()">Home</a>
            <a href="#specialities" class="text-lg font-medium py-2 border-b border-muted/20" onclick="toggleMobileMenu()">Specialities</a>
            <a href="#doctors" class="text-lg font-medium py-2 border-b border-muted/20" onclick="toggleMobileMenu()">Doctors</a>
            <a href="#facilities" class="text-lg font-medium py-2 border-b border-muted/20" onclick="toggleMobileMenu()">Facilities</a>
            <a href="#contact" class="text-lg font-medium py-2 border-b border-muted/20" onclick="toggleMobileMenu()">Contact</a>
            <button class="w-full bg-primary hover:bg-primary/90 text-white py-3 rounded-lg mt-4" onclick="openModal()">Book Appointment</button>
            <a href="tel:108" class="w-full bg-destructive text-white py-3 rounded-lg text-center font-bold">Emergency Call</a>
        </div>
    </div>
</nav>
