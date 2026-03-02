</main>

<!-- ── CTA Banner (every page) ────────────────────────────── -->
<?php get_template_part('template-parts/cta-banner'); ?>

<!-- ── Footer ─────────────────────────────────────────────── -->
<footer class="bg-gray-900 text-gray-300">
    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Column 1: About -->
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8 2 6 5 6 8c0 2 1 3 2 4s2 3 2 5h4c0-2 1-4 2-5s2-2 2-4c0-3-2-6-6-6z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19h6M10 22h4"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-heading font-bold text-white text-lg leading-tight block">Prestige Dental</span>
                        <span class="text-xs text-gray-500 font-heading tracking-wide">DALLAS</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-gray-400 mb-5 font-body">
                    Serving the Dallas community since 2009 with comprehensive dental care that combines modern technology with a gentle, patient-first approach.
                </p>
                <p class="text-xs text-gray-500 font-heading italic">"Your Smile, Our Craft"</p>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-5">Quick Links</h4>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo home_url('/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Home</a></li>
                    <li><a href="<?php echo home_url('/about/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">About the Practice</a></li>
                    <li><a href="<?php echo home_url('/team/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Meet the Team</a></li>
                    <li><a href="<?php echo home_url('/patient-resources/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Patient Resources</a></li>
                    <li><a href="<?php echo home_url('/contact/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Contact Us</a></li>
                    <li><a href="<?php echo prestige_booking_url(); ?>" class="text-sm text-accent hover:text-accent-hover transition-colors duration-200 font-semibold">Book Appointment</a></li>
                </ul>
            </div>

            <!-- Column 3: Services -->
            <div>
                <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-5">Our Services</h4>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo home_url('/services/general-dentistry/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">General Dentistry</a></li>
                    <li><a href="<?php echo home_url('/services/cosmetic-dentistry/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Cosmetic Dentistry</a></li>
                    <li><a href="<?php echo home_url('/services/restorative-dentistry/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Restorative Dentistry</a></li>
                    <li><a href="<?php echo home_url('/services/emergency-dental/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Emergency Dental Care</a></li>
                    <li><a href="<?php echo home_url('/services/invisalign/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Invisalign</a></li>
                    <li><a href="<?php echo home_url('/services/dental-implants/'); ?>" class="text-sm hover:text-white hover:pl-1 transition-all duration-200">Dental Implants</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div>
                <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-5">Contact & Hours</h4>
                <div class="space-y-3.5 text-sm">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 mt-0.5 text-primary shrink-0"></i>
                        <span>4521 Cedar Springs Rd<br>Suite 200, Dallas, TX 75219</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-primary shrink-0"></i>
                        <a href="tel:+12145550187" class="hover:text-white transition-colors duration-200">(214) 555-0187</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-4 h-4 text-primary shrink-0"></i>
                        <a href="mailto:info@prestigedentaldallas.com" class="hover:text-white transition-colors duration-200">info@prestigedentaldallas.com</a>
                    </div>
                    <div class="flex items-start gap-3 pt-2 border-t border-gray-800">
                        <i data-lucide="clock" class="w-4 h-4 mt-0.5 text-primary shrink-0"></i>
                        <div>
                            <p>Mon &ndash; Thu: 8:00am &ndash; 5:00pm</p>
                            <p>Friday: 8:00am &ndash; 2:00pm</p>
                            <p>Saturday: By Appointment</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-gray-500">&copy; <?php echo date('Y'); ?> Prestige Dental Dallas. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xs text-gray-500">
                <span>ADA Member Practice</span>
                <span class="text-gray-700">|</span>
                <span>OSHA Compliant</span>
                <span class="text-gray-700">|</span>
                <span>HIPAA Certified</span>
            </div>
        </div>
    </div>
</footer>

<script>
    // Initialize Lucide icons after page load
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
