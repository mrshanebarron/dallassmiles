<?php
/**
 * Template Part: CTA Banner
 * Appears at the bottom of every page above the footer.
 */
?>
<section class="relative bg-primary overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-6 py-16 text-center">
        <h2 class="font-heading font-bold text-2xl md:text-3xl text-white mb-4">Ready to Smile with Confidence?</h2>
        <p class="text-blue-100 text-lg mb-8 font-body max-w-2xl mx-auto">Whether you need a routine cleaning or a complete smile makeover, our team is here to help. Schedule your appointment today and experience the Prestige difference.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo prestige_booking_url(); ?>"
               class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-lg px-8 py-3.5 rounded-lg transition-colors duration-200 shadow-lg hover:shadow-xl">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
                Book Your Appointment
            </a>
            <a href="tel:+12145550187"
               class="inline-flex items-center gap-2 border-2 border-white/30 hover:border-white/60 text-white font-heading font-semibold px-8 py-3.5 rounded-lg transition-all duration-200">
                <i data-lucide="phone" class="w-5 h-5"></i>
                (214) 555-0187
            </a>
        </div>
    </div>
</section>
