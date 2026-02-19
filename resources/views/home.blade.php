@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gradient-to-br from-white via-secondary/20 to-primary/5">
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-secondary/30 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3 animate-pulse" style="animation-delay: 1.5s"></div>

        <div class="container mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center relative z-10">
            <div class="space-y-8 animate-fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/80 backdrop-blur border border-primary/10 shadow-sm text-primary text-sm font-semibold">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                    </span>
                    #1 Healthcare Provider in the Region
                </div>
                
                <h1 class="text-5xl md:text-7xl font-serif font-bold text-foreground leading-[1.1]">
                    Advanced Care, <br />
                    <span class="text-primary italic">Human Touch.</span>
                </h1>
                
                <p class="text-xl text-muted-foreground max-w-lg leading-relaxed">
                    Experience world-class medical expertise driven by compassion and cutting-edge technology at Parvathy Hospital.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button class="h-14 px-8 text-lg bg-primary hover:bg-primary/90 text-white rounded-full shadow-lg shadow-primary/25 transition-all hover:scale-105 flex items-center gap-2 font-bold" onclick="openModal()">
                        Book Appointment <i data-lucide="calendar" class="w-5 h-5"></i>
                    </button>
                    <a href="#contact" class="h-14 px-8 text-lg rounded-full border border-primary/20 hover:bg-primary/5 hover:text-primary transition-all flex items-center gap-2 font-bold justify-center">
                        Contact Doctor <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-8 pt-8 border-t border-muted/50">
                    <div>
                        <h3 class="text-3xl font-bold text-primary font-serif">25+</h3>
                        <p class="text-muted-foreground text-sm">Years of Experience</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-primary font-serif">150+</h3>
                        <p class="text-muted-foreground text-sm">Expert Doctors</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-primary font-serif">24/7</h3>
                        <p class="text-muted-foreground text-sm">Emergency Care</p>
                    </div>
                </div>
            </div>

            <div class="relative hidden lg:block animate-fade-in" style="animation-duration: 1.5s">
                <div class="relative z-10 rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white/50 transform hover:rotate-1 transition-transform duration-700">
                    <img src="{{ asset('images/doctor-hero.png') }}" alt="Caring Doctor" class="w-full h-auto object-cover">
                    <!-- Floating Card -->
                    <div class="absolute bottom-8 left-8 bg-white/90 backdrop-blur p-4 rounded-2xl shadow-xl flex items-center gap-4 max-w-xs animate-bounce-slow">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-primary">
                            <i data-lucide="activity" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Top Cardiologists</p>
                            <p class="text-xs text-muted-foreground">Available for consultation</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -top-12 -right-12 w-24 h-24 bg-yellow-400/20 rounded-full blur-2xl animate-pulse"></div>
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-primary/20 rounded-full blur-2xl animate-pulse"></div>
            </div>
        </div>
    </section>

    <!-- Specialities Section -->
    <section id="specialities" class="py-24 bg-white relative">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <span class="text-primary font-semibold tracking-wider uppercase text-sm">Centers of Excellence</span>
                <h2 class="text-4xl font-serif font-bold mt-3 mb-6 text-foreground">Specialized Medical Care</h2>
                <p class="text-muted-foreground text-lg">
                    We provide specialized medical care through our centers of excellence, led by renowned experts and supported by advanced technology.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                @php
                    $specialities = [
                        ['title' => 'Cardiology', 'icon' => 'icon-cardiology.png', 'desc' => 'Comprehensive heart care with advanced diagnostic and treatment services.'],
                        ['title' => 'Neurology', 'icon' => 'icon-neurology.png', 'desc' => 'Expert care for disorders of the nervous system, brain, and spinal cord.'],
                        ['title' => 'Orthopedics', 'icon' => 'icon-orthopedics.png', 'desc' => 'Specialized treatment for bones, joints, ligaments, tendons, and muscles.'],
                        ['title' => 'Pediatrics', 'icon' => 'icon-pediatrics.png', 'desc' => 'Dedicated healthcare services for infants, children, and adolescents.'],
                        ['title' => 'Oncology', 'icon' => 'icon-oncology.png', 'desc' => 'Advanced cancer care including screening, diagnosis, and treatment.'],
                        ['title' => 'Oncology-2', 'icon' => 'icon-oncology.png', 'desc' => 'Advanced cancer care including screening, diagnosis, and treatment.'],
                    ];
                @endphp

                @foreach ($specialities as $index => $item)
                    <div class="group h-full p-6 flex flex-col bg-secondary border-none shadow-lg hover:shadow-xl transition-all duration-500 hover:-translate-y-2 rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="mb-6 relative">
                            <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center p-3 group-hover:scale-110 transition-transform duration-300">
                                <img src="{{ asset('images/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="w-full h-full object-contain">
                            </div>
                        </div>
                        <h3 class="text-xl font-bold font-serif mb-3 text-foreground group-hover:text-primary transition-colors">{{ $item['title'] }}</h3>
                        <p class="text-muted-foreground text-sm leading-relaxed mb-6 flex-1">{{ $item['desc'] }}</p>
                        <a href="#" class="inline-flex items-center text-primary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                            Learn more <i data-lucide="arrow-right" class="ml-1 w-4 h-4"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section id="doctors" class="py-24 bg-muted/30">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6" data-aos="fade-up">
                <div class="max-w-2xl">
                    <span class="text-primary font-semibold tracking-wider uppercase text-sm">Our Medical Team</span>
                    <h2 class="text-4xl font-serif font-bold mt-3 text-foreground">Meet Our Experts</h2>
                    <p class="text-muted-foreground text-lg mt-4">
                        Our team of highly qualified doctors brings years of experience and expertise to provide the best care for you.
                    </p>
                </div>
                <a href="#" class="text-primary font-semibold hover:underline underline-offset-4 group transition-all">
                    View All Doctors <i data-lucide="chevron-right" class="inline-block w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $doctors = [
                        ['name' => 'Dr. Sarah Johnson', 'role' => 'Chief Cardiologist', 'qual' => 'MD, DM (Cardiology)', 'img' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=400&h=400'],
                        ['name' => 'Dr. Rajesh Kumar', 'role' => 'Senior Neurologist', 'qual' => 'MBBS, MD, DNB', 'img' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=400&h=400'],
                        ['name' => 'Dr. Emily Chen', 'role' => 'Orthopedic Surgeon', 'qual' => 'MS (Ortho), Fellowship', 'img' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=400&h=400'],
                        ['name' => 'Dr. Michael Ross', 'role' => 'Pediatrician', 'qual' => 'MD (Pediatrics)', 'img' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&q=80&w=400&h=400'],
                    ];
                @endphp

                @foreach ($doctors as $index => $doctor)
                    <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 group" data-aos="zoom-in-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="aspect-[4/5] relative overflow-hidden bg-gray-100">
                            <img src="{{ $doctor['img'] }}" alt="{{ $doctor['name'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6 justify-center">
                                <button class="w-full bg-white text-primary font-bold py-3 rounded-xl shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500" onclick="openModal()">Book Appointment</button>
                            </div>
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="text-lg font-bold font-serif text-foreground">{{ $doctor['name'] }}</h3>
                            <p class="text-primary font-medium text-sm mt-1">{{ $doctor['role'] }}</p>
                            <p class="text-muted-foreground text-[10px] mt-2 uppercase tracking-widest font-bold">{{ $doctor['qual'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border-2 border-primary/5 group">
                        <img src="{{ asset('images/hero-hospital.png') }}" alt="Hospital Infrastructure" class="w-full h-auto object-cover transition-transform duration-1000 group-hover:scale-105">
                        <div class="absolute inset-0 bg-primary/10 mix-blend-multiply transition-opacity duration-500 group-hover:opacity-0"></div>
                    </div>
                </div>

                <div class="space-y-8" data-aos="fade-left">
                    <div>
                        <span class="text-primary font-semibold tracking-wider uppercase text-sm">Infrastructure</span>
                        <h2 class="text-4xl font-serif font-bold mt-3 mb-6 text-foreground">World-Class Facilities & Technology</h2>
                        <p class="text-muted-foreground text-lg leading-relaxed">
                            Parvathy Hospital is equipped with state-of-the-art infrastructure and cutting-edge medical technology to ensure precise diagnosis and effective treatment. We constantly upgrade our facilities to meet global standards.
                        </p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        @php
                            $facilities = [
                                'Advanced MRI & CT Scan Center', '24/7 Pharmacy & Laboratory',
                                'Modern Operation Theatres', 'Intensive Care Units (ICU)',
                                'Comfortable Private Rooms', 'Telemedicine Services'
                            ];
                        @endphp
                        @foreach ($facilities as $facility)
                            <div class="flex items-center gap-3 p-4 rounded-xl bg-secondary/50 border border-secondary shadow-sm hover:translate-x-1 transition-transform cursor-pointer">
                                <i data-lucide="check-circle-2" class="text-primary w-5 h-5 shrink-0"></i>
                                <span class="font-medium text-foreground text-sm">{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4">
                        <div class="grid grid-cols-2 gap-8 border-l-4 border-primary pl-6">
                            <div data-aos="fade-up" data-aos-delay="100">
                                <h4 class="text-4xl font-bold text-foreground">500+</h4>
                                <p class="text-muted-foreground font-medium">Beds Available</p>
                            </div>
                            <div data-aos="fade-up" data-aos-delay="200">
                                <h4 class="text-4xl font-bold text-foreground">50+</h4>
                                <p class="text-muted-foreground font-medium">Speciality Clinics</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-24 bg-primary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <span class="text-white/80 font-semibold tracking-wider uppercase text-sm">Testimonials</span>
                <h2 class="text-4xl font-serif font-bold mt-3 mb-6 text-white">What Our Patients Say</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @php
                    $testimonials = [
                        ['name' => 'Ramesh Gupta', 'role' => 'Patient', 'initials' => 'RG', 'text' => '"The care and attention I received at Parvathy Hospital was exceptional. The doctors were patient and the staff was very supportive throughout my recovery."'],
                        ['name' => 'Anita Desai', 'role' => 'Relative', 'initials' => 'AD', 'text' => '"World-class facilities and a truly compassionate team. They explained everything clearly and made us feel at ease during a difficult time."'],
                        ['name' => 'John Thomas', 'role' => 'Patient', 'initials' => 'JT', 'text' => '"I recovered faster than expected thanks to the excellent physiotherapy department. Highly recommend Parvathy Hospital for orthopedic treatments."'],
                    ];
                @endphp

                @foreach ($testimonials as $index => $t)
                    <div class="bg-white/10 border border-white/20 backdrop-blur-md p-8 rounded-3xl flex flex-col hover:bg-white/15 transition-colors duration-500 group" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div class="flex gap-1 mb-6 text-yellow-400">
                            @for ($i = 0; $i < 5; $i++)
                                <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                            @endfor
                        </div>
                        <p class="text-lg italic mb-8 flex-1 opacity-90 leading-relaxed">{{ $t['text'] }}</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center font-bold text-xl uppercase">{{ $t['initials'] }}</div>
                            <div>
                                <h4 class="font-bold font-serif text-xl">{{ $t['name'] }}</h4>
                                <p class="text-white/60 text-sm">{{ $t['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-muted/30">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 rounded-[2.5rem] overflow-hidden bg-white shadow-2xl border border-primary/5" data-aos="zoom-in">
                <div class="p-8 md:p-12 space-y-8">
                    <div>
                        <h2 class="text-3xl font-serif font-bold text-foreground">Get in Touch</h2>
                        <p class="text-muted-foreground mt-2">We are here to help you 24/7. Reach out to us for any queries.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4 hover:translate-x-1 transition-transform cursor-pointer group">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-foreground group-hover:text-primary transition-colors">Hospital Location</h4>
                                <p class="text-muted-foreground text-sm">123 Healthcare Avenue, Medical District, City, State 12345</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 hover:translate-x-1 transition-transform cursor-pointer group">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-foreground group-hover:text-primary transition-colors">Emergency Support</h4>
                                <p class="text-destructive font-black text-xl">+91 123 456 7890</p>
                                <p class="text-muted-foreground text-xs font-bold uppercase tracking-wider">Available 24/7</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 hover:translate-x-1 transition-transform cursor-pointer group">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-foreground group-hover:text-primary transition-colors">Email Us</h4>
                                <p class="text-muted-foreground text-sm">info@parvathyhospital.com</p>
                            </div>
                        </div>
                    </div>

                    <form class="space-y-4 pt-8 border-t border-muted">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" placeholder="First Name" class="w-full bg-secondary/30 border border-transparent px-5 py-4 rounded-2xl outline-none focus:border-primary/50 transition-all">
                            <input type="text" placeholder="Last Name" class="w-full bg-secondary/30 border border-transparent px-5 py-4 rounded-2xl outline-none focus:border-primary/50 transition-all">
                        </div>
                        <input type="email" placeholder="Email Address" class="w-full bg-secondary/30 border border-transparent px-5 py-4 rounded-2xl outline-none focus:border-primary/50 transition-all">
                        <textarea placeholder="How can we help you?" class="w-full bg-secondary/30 border border-transparent px-5 py-4 rounded-2xl outline-none focus:border-primary/50 transition-all min-h-[140px] resize-none"></textarea>
                        <button type="button" class="w-full bg-primary hover:bg-primary/90 text-white py-5 rounded-2xl font-bold shadow-xl shadow-primary/20 transition-all hover:scale-[1.01] active:scale-95">Send Message</button>
                    </form>
                </div>

                <div class="relative min-h-[400px]">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.063684109722!2d-122.4194154846819!3d37.77492927975926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c6c8f4459%3A0xb10ed6d9b5050fa5!2sTwitter+HQ!5e0!3m2!1sen!2sus!4v1530635465942" 
                        class="absolute inset-0 w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-1000"
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                    <!-- Opening Hours UI Overlay -->
                    <div class="absolute top-6 right-6 bg-white/95 backdrop-blur p-6 rounded-3xl shadow-2xl border border-primary/5 max-w-[220px] animate-fade-in">
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
                            <span class="font-black text-xs uppercase tracking-widest text-primary">Service Hours</span>
                        </div>
                        <div class="space-y-2 text-xs text-muted-foreground font-bold">
                            <div class="flex justify-between border-b border-muted pb-1"><span>Mon - Sat:</span> <span class="text-foreground">24 Hours</span></div>
                            <div class="flex justify-between border-b border-muted pb-1"><span>Sunday:</span> <span class="text-foreground">24 Hours</span></div>
                            <div class="mt-2 text-[10px] text-primary italic">Emergency Services Available 24/7</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
