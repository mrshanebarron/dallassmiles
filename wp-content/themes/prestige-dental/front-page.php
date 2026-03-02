<?php get_header(); ?>

<!-- ── Hero ────────────────────────────────────────────────── -->
<section class="relative bg-gray-900 overflow-hidden min-h-[600px] flex items-center">
    <img src="<?php echo get_template_directory_uri(); ?>/images/hero.jpg"
         alt="Modern dental equipment at Prestige Dental Dallas"
         class="absolute inset-0 w-full h-full object-cover opacity-25">
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 via-gray-900/70 to-primary/30"></div>
    <div class="relative max-w-7xl mx-auto px-6 py-24 md:py-32 w-full">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white text-sm font-heading px-4 py-1.5 rounded-full mb-6 border border-white/10">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                Serving Dallas Since 2009
            </div>
            <h1 class="font-heading font-bold text-4xl md:text-6xl text-white mb-5 leading-[1.1]">
                Your Smile,<br>Our Craft
            </h1>
            <p class="text-lg md:text-xl text-gray-300 font-body leading-relaxed mb-8 max-w-lg">
                Comprehensive dental care for the whole family. From routine cleanings to complete smile transformations, experience dentistry that puts your comfort first.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?php echo prestige_booking_url(); ?>"
                   class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-lg px-8 py-4 rounded-lg transition-colors duration-200 shadow-xl hover:shadow-2xl">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    Book Your Appointment
                </a>
                <a href="tel:+12145550187"
                   class="inline-flex items-center justify-center gap-2 border-2 border-white/30 text-white font-heading font-semibold px-8 py-4 rounded-lg hover:border-white/60 hover:bg-white/5 transition-all duration-200">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    (214) 555-0187
                </a>
            </div>
        </div>
    </div>
    <!-- Decorative bottom curve -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" class="w-full">
            <path d="M0 60V30C360 0 720 0 1080 30C1260 45 1380 52.5 1440 56V60H0Z" fill="white"/>
        </svg>
    </div>
</section>

<!-- ── Trust Bar ───────────────────────────────────────────── -->
<section class="bg-white py-6 border-b border-border">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-3 text-sm font-heading text-muted">
            <span class="flex items-center gap-2"><i data-lucide="award" class="w-4 h-4 text-primary"></i> ADA Member</span>
            <span class="flex items-center gap-2"><i data-lucide="star" class="w-4 h-4 text-amber-400"></i> 4.9 Rating on Google</span>
            <span class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-primary"></i> 10,000+ Patients Served</span>
            <span class="flex items-center gap-2"><i data-lucide="calendar" class="w-4 h-4 text-primary"></i> Same-Day Emergencies</span>
        </div>
    </div>
</section>

<!-- ── Services Overview ──────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">What We Offer</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">Comprehensive Dental Services</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">From preventive care to advanced restorative procedures, our team provides everything your smile needs under one roof.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $services = array(
                array('title' => 'General Dentistry', 'description' => 'Routine cleanings, exams, X-rays, and fillings to keep your smile healthy year after year.', 'icon' => 'shield-check', 'url' => home_url('/services/general-dentistry/')),
                array('title' => 'Cosmetic Dentistry', 'description' => 'Teeth whitening, veneers, and bonding to give you the smile you have always wanted.', 'icon' => 'sparkles', 'url' => home_url('/services/cosmetic-dentistry/')),
                array('title' => 'Restorative Dentistry', 'description' => 'Crowns, bridges, and dentures that restore full function and a natural appearance.', 'icon' => 'puzzle', 'url' => home_url('/services/restorative-dentistry/')),
                array('title' => 'Emergency Dental', 'description' => 'Same-day appointments for dental emergencies. Severe pain, trauma, or broken teeth handled fast.', 'icon' => 'siren', 'url' => home_url('/services/emergency-dental/')),
                array('title' => 'Invisalign', 'description' => 'Clear aligners that straighten your teeth without metal brackets. Options for teens and adults.', 'icon' => 'smile', 'url' => home_url('/services/invisalign/')),
                array('title' => 'Dental Implants', 'description' => 'Permanent tooth replacement that looks, feels, and functions like your natural teeth.', 'icon' => 'pin', 'url' => home_url('/services/dental-implants/')),
            );
            foreach ($services as $service) {
                get_template_part('template-parts/service-card', null, $service);
            }
            ?>
        </div>
    </div>
</section>

<!-- ── Why Choose Us ───────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">The Prestige Difference</span>
                <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-6">Why Dallas Families Choose Us</h2>
                <p class="text-body font-body leading-relaxed mb-8">Since 2009, we have built our practice on a simple idea: exceptional dental care should feel personal, not clinical. Our patients return year after year because they trust our team and feel genuinely cared for the moment they walk through our doors.</p>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-heading text-sm mb-1">Experienced Team</h4>
                            <p class="text-xs text-muted font-body">Four providers with over 45 years of combined dental experience.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-secondary-light rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="monitor-check" class="w-5 h-5 text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-heading text-sm mb-1">Modern Technology</h4>
                            <p class="text-xs text-muted font-body">Digital X-rays, intraoral cameras, and the latest dental equipment.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="heart-handshake" class="w-5 h-5 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-heading text-sm mb-1">Gentle Care</h4>
                            <p class="text-xs text-muted font-body">A patient-first approach focused on your comfort at every step.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-secondary-light rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="calendar-clock" class="w-5 h-5 text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-heading text-sm mb-1">Flexible Scheduling</h4>
                            <p class="text-xs text-muted font-body">Early morning, lunch hour, and Saturday appointments available.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-office-modern.jpg"
                     alt="Modern dental office at Prestige Dental Dallas"
                     class="rounded-xl shadow-xl w-full">
                <div class="absolute -bottom-5 -left-5 bg-white rounded-xl shadow-lg p-5 border border-border hidden md:block">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-secondary-light rounded-full flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-6 h-6 text-secondary"></i>
                        </div>
                        <div>
                            <p class="font-heading font-bold text-heading text-lg">15+ Years</p>
                            <p class="text-xs text-muted font-heading">Serving Dallas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Testimonials ────────────────────────────────────────── -->
<section class="bg-white py-20" x-data="{ current: 0, testimonials: 6 }" x-init="setInterval(() => { current = (current + 1) % testimonials }, 6000)">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Patient Stories</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">What Our Patients Say</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">Real reviews from real patients across the Dallas community.</p>
        </div>

        <?php
        $testimonials = array(
            array('quote' => 'Dr. Chen and his team made me feel completely at ease. I\'ve always been nervous about the dentist, but Prestige Dental changed that. My veneers look incredible.', 'name' => 'Sarah M.', 'location' => 'Highland Park'),
            array('quote' => 'The best dental experience I\'ve ever had. Professional, gentle, and they always run on time. My whole family comes here.', 'name' => 'James T.', 'location' => 'Uptown Dallas'),
            array('quote' => 'I came in for an emergency toothache on a Friday afternoon and they saw me right away. Dr. Okonkwo was amazing — explained everything and had me pain-free in an hour.', 'name' => 'Maria G.', 'location' => 'Oak Lawn'),
            array('quote' => 'Got my Invisalign through Prestige Dental and couldn\'t be happier with the results. Lisa checked in on my progress every visit. Highly recommend.', 'name' => 'David K.', 'location' => 'Knox-Henderson'),
            array('quote' => 'After years of avoiding the dentist, I finally found a practice where I feel comfortable. The office is beautiful and the staff is incredibly kind.', 'name' => 'Rachel W.', 'location' => 'Lakewood'),
            array('quote' => 'Dr. Chen did my dental implant and it looks and feels completely natural. The whole process was smoother than I expected. Five stars across the board.', 'name' => 'Michael B.', 'location' => 'Park Cities'),
        );
        ?>

        <!-- Desktop: 3-column grid -->
        <div class="hidden md:grid md:grid-cols-3 gap-6">
            <?php
            // Show first 3, then next 3, cycling
            foreach ($testimonials as $i => $t): ?>
                <div x-show="Math.floor(current / 3) === <?php echo floor($i / 3); ?>"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0">
                    <?php get_template_part('template-parts/testimonial', null, $t); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Mobile: Single testimonial -->
        <div class="md:hidden">
            <?php foreach ($testimonials as $i => $t): ?>
                <div x-show="current === <?php echo $i; ?>"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0">
                    <?php get_template_part('template-parts/testimonial', null, $t); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Dots -->
        <div class="flex items-center justify-center gap-2 mt-8">
            <?php for ($i = 0; $i < 6; $i++): ?>
                <button
                    @click="current = <?php echo $i; ?>"
                    :class="current === <?php echo $i; ?> ? 'bg-primary w-8' : 'bg-gray-300 w-2'"
                    class="h-2 rounded-full transition-all duration-300 hover:bg-primary/50"
                ></button>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ── Team Preview ────────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Providers</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">Meet Your Dental Team</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">Skilled professionals dedicated to your comfort and care.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <!-- Dr. Chen -->
            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-surface-alt">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/dental-doctor-1.jpg"
                         alt="Dr. Robert Chen"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-heading font-bold text-lg text-heading">Dr. Robert Chen, DDS</h3>
                    <p class="font-heading text-primary font-semibold text-sm mb-1">Lead Dentist</p>
                    <p class="text-xs text-muted font-body">15 years of experience in general and cosmetic dentistry</p>
                </div>
            </div>
            <!-- Dr. Okonkwo -->
            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-surface-alt">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/dental-restorative.jpg"
                         alt="Dr. Amara Okonkwo"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-heading font-bold text-lg text-heading">Dr. Amara Okonkwo, DMD</h3>
                    <p class="font-heading text-primary font-semibold text-sm mb-1">Associate Dentist</p>
                    <p class="text-xs text-muted font-body">8 years specializing in restorative care and implants</p>
                </div>
            </div>
            <!-- Lisa Martinez -->
            <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                <div class="aspect-[4/3] overflow-hidden bg-surface-alt">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/dental-doctor-2.jpg"
                         alt="Lisa Martinez"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-heading font-bold text-lg text-heading">Lisa Martinez, RDH</h3>
                    <p class="font-heading text-primary font-semibold text-sm mb-1">Lead Dental Hygienist</p>
                    <p class="text-xs text-muted font-body">12 years of experience, certified in laser therapy</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="<?php echo home_url('/team/'); ?>"
               class="inline-flex items-center gap-2 font-heading font-semibold text-primary hover:text-primary-hover transition-colors duration-200 border-b-2 border-primary/20 hover:border-primary pb-1">
                Meet the Full Team
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

<!-- ── Dallas Location ─────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Visit Us</span>
                <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-6">Conveniently Located in Dallas</h2>
                <p class="text-body font-body leading-relaxed mb-6">Our office is located in the heart of Dallas near Cedar Springs, with easy access from Uptown, Highland Park, Oak Lawn, and the Park Cities. Free parking is available in the building garage.</p>

                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                        <div>
                            <p class="font-heading font-semibold text-heading text-sm">4521 Cedar Springs Rd, Suite 200</p>
                            <p class="text-sm text-muted font-body">Dallas, TX 75219</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-primary shrink-0"></i>
                        <a href="tel:+12145550187" class="font-heading font-semibold text-heading text-sm hover:text-primary transition-colors duration-200">(214) 555-0187</a>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="clock" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                        <div class="text-sm font-body text-body">
                            <p>Monday &ndash; Thursday: 8:00am &ndash; 5:00pm</p>
                            <p>Friday: 8:00am &ndash; 2:00pm</p>
                            <p>Saturday: By Appointment</p>
                        </div>
                    </div>
                </div>

                <a href="<?php echo home_url('/contact/'); ?>"
                   class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white font-heading font-bold px-7 py-3 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                    <i data-lucide="navigation" class="w-5 h-5"></i>
                    Get Directions
                </a>
            </div>

            <!-- Map placeholder with Dallas skyline -->
            <div class="relative rounded-xl overflow-hidden shadow-xl border border-border">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-patient-smile.jpg"
                     alt="Dallas, Texas skyline near Prestige Dental"
                     class="w-full aspect-[4/3] object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <div class="flex items-center gap-2 text-white font-heading font-semibold">
                        <i data-lucide="map-pin" class="w-5 h-5 text-accent"></i>
                        Cedar Springs Rd &middot; Dallas, TX 75219
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
