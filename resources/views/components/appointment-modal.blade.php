<!-- Appointment Modal (Hidden) -->
<div id="modal" class="fixed inset-0 z-[100] bg-black/70 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-[3rem] w-full max-w-xl overflow-hidden shadow-2xl scale-95 opacity-0 transition-all duration-300" id="modal-content">
        <div class="relative p-8 md:p-16">
            <button class="absolute top-8 right-8 text-muted-foreground hover:text-primary transition-colors transform hover:rotate-90 duration-300" onclick="closeModal()">
                <i data-lucide="x" class="w-8 h-8"></i>
            </button>
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-4xl font-serif font-bold text-primary mb-2">Book Appointment</h2>
                <p class="text-muted-foreground font-medium">Fill in the details below to schedule your visit.</p>
            </div>
            <form class="space-y-8">
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-primary">Full Name</label>
                        <input type="text" placeholder="John Doe" class="w-full bg-secondary/40 border-b-2 border-transparent focus:border-primary px-2 py-4 rounded-xl outline-none transition-all font-bold">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-primary">Phone Number</label>
                        <input type="tel" placeholder="+91 1234567890" class="w-full bg-secondary/40 border-b-2 border-transparent focus:border-primary px-2 py-4 rounded-xl outline-none transition-all font-bold">
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-primary">Speciality</label>
                    <select class="w-full bg-secondary/40 border-b-2 border-transparent focus:border-primary px-2 py-4 rounded-xl outline-none transition-all font-bold appearance-none cursor-pointer">
                        <option>Cardiology</option>
                        <option>Neurology</option>
                        <option>Orthopedics</option>
                        <option>Pediatrics</option>
                        <option>General Medicine</option>
                    </select>
                </div>
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-primary">Preferred Date</label>
                    <input type="date" class="w-full bg-secondary/40 border-b-2 border-transparent focus:border-primary px-2 py-4 rounded-xl outline-none transition-all font-bold cursor-pointer">
                </div>
                <button type="button" class="w-full bg-primary text-white py-6 rounded-[1.5rem] font-black text-xl shadow-2xl shadow-primary/40 transition-all hover:scale-[1.02] active:scale-95 uppercase tracking-widest mt-4" onclick="closeModal()">Confirm Appointment</button>
                <p class="text-[10px] text-center text-muted-foreground font-bold italic">By clicking confirm, you agree to our privacy policy and terms.</p>
            </form>
        </div>
    </div>
</div>
