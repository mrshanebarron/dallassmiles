<?php get_header(); ?>

<!-- ── Hero ────────────────────────────────────────────────── -->
<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'About Prestige Dental',
    'subtitle' => 'Serving the Dallas community with comprehensive, comfort-focused dental care since 2009.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-hygienist.jpg',
)); ?>

<!-- ── Our Story ───────────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Story</span>
                <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-6">Built on Trust, Driven by Care</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Prestige Dental Dallas was founded in 2009 by Dr. Robert Chen with a clear vision: to create a dental practice where patients feel genuinely cared for, not just treated. What started as a single-chair office on Cedar Springs Road has grown into a full-service practice with four dedicated providers and a team that treats every patient like family.</p>
                    <p>Over the past fifteen years, we have served more than ten thousand patients from across the Dallas area — from Highland Park and Uptown to Oak Lawn, Lakewood, and beyond. Our growth has been driven entirely by word of mouth, because patients who feel the difference tell their friends.</p>
                    <p>Today, Prestige Dental offers everything from routine cleanings and preventive care to advanced cosmetic work, dental implants, and Invisalign. Our investment in modern technology means faster, more comfortable treatments. But the thing our patients mention most is not the equipment — it is how welcome they feel the moment they walk in.</p>
                </div>
            </div>
            <div class="relative">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-implants.jpg"
                     alt="Dentist examining patient at Prestige Dental Dallas"
                     class="rounded-xl shadow-xl w-full">
                <div class="absolute -bottom-4 -right-4 bg-primary rounded-xl p-5 text-white shadow-lg hidden md:block">
                    <p class="font-heading font-bold text-3xl">2009</p>
                    <p class="font-heading text-sm text-blue-200">Year Founded</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Mission & Values ────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">What Guides Us</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">Our Mission & Values</h2>
        </div>

        <div class="max-w-3xl mx-auto bg-white rounded-xl border border-border p-8 md:p-10 shadow-sm mb-12">
            <p class="text-center text-lg text-body font-body leading-relaxed italic">
                &ldquo;To provide exceptional dental care in an environment where every patient feels heard, comfortable, and confident in their treatment. We believe your smile is our craft — and we take that responsibility seriously.&rdquo;
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl border border-border p-6 text-center shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-primary-light rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="heart" class="w-7 h-7 text-primary"></i>
                </div>
                <h3 class="font-heading font-bold text-heading mb-2">Patient First</h3>
                <p class="text-sm text-muted font-body">Every decision we make starts with one question: what is best for this patient?</p>
            </div>
            <div class="bg-white rounded-xl border border-border p-6 text-center shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-secondary-light rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="gem" class="w-7 h-7 text-secondary"></i>
                </div>
                <h3 class="font-heading font-bold text-heading mb-2">Excellence</h3>
                <p class="text-sm text-muted font-body">Continuing education, modern techniques, and the highest standard of clinical care.</p>
            </div>
            <div class="bg-white rounded-xl border border-border p-6 text-center shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-primary-light rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="message-circle" class="w-7 h-7 text-primary"></i>
                </div>
                <h3 class="font-heading font-bold text-heading mb-2">Honesty</h3>
                <p class="text-sm text-muted font-body">Transparent treatment plans, honest recommendations, no unnecessary procedures.</p>
            </div>
            <div class="bg-white rounded-xl border border-border p-6 text-center shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="w-14 h-14 bg-secondary-light rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="hand-heart" class="w-7 h-7 text-secondary"></i>
                </div>
                <h3 class="font-heading font-bold text-heading mb-2">Comfort</h3>
                <p class="text-sm text-muted font-body">A calm environment, gentle hands, and a team that understands dental anxiety is real.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── Office Tour ──────────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Step Inside</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">Our Office</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">A modern, comfortable space designed with your experience in mind. Natural light, calming colors, and the latest dental technology.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-office-modern.jpg"
                     alt="Modern dental office interior"
                     class="w-full aspect-[4/3] object-cover hover:scale-105 transition-transform duration-500">
            </div>
            <div class="rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-hygienist.jpg"
                     alt="Dental treatment room with natural light"
                     class="w-full aspect-[4/3] object-cover hover:scale-105 transition-transform duration-500">
            </div>
            <div class="rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                <img src="<?php echo get_template_directory_uri(); ?>/images/dental-procedure.jpg"
                     alt="Treatment room with modern equipment"
                     class="w-full aspect-[4/3] object-cover hover:scale-105 transition-transform duration-500">
            </div>
        </div>
    </div>
</section>

<!-- ── Our Approach ─────────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-3xl mx-auto">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">How We Work</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-8">Our Approach to Dental Care</h2>

            <div class="space-y-8">
                <div class="flex gap-5">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shrink-0 mt-1">
                        <span class="font-heading font-bold text-white">1</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-heading text-lg mb-2">Listen First</h3>
                        <p class="text-body font-body leading-relaxed">Before we look at a single X-ray, we listen. We want to understand your goals, your concerns, and your dental history. This conversation shapes everything that follows.</p>
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shrink-0 mt-1">
                        <span class="font-heading font-bold text-white">2</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-heading text-lg mb-2">Comprehensive Diagnosis</h3>
                        <p class="text-body font-body leading-relaxed">Using digital imaging and thorough examination, we build a complete picture of your oral health. We explain what we find in plain language, never jargon, and walk you through every option.</p>
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shrink-0 mt-1">
                        <span class="font-heading font-bold text-white">3</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-heading text-lg mb-2">Personalized Treatment</h3>
                        <p class="text-body font-body leading-relaxed">No two patients are alike, and no two treatment plans should be either. We work with you to choose the best path forward for your health, your budget, and your comfort level.</p>
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shrink-0 mt-1">
                        <span class="font-heading font-bold text-white">4</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-heading text-lg mb-2">Ongoing Partnership</h3>
                        <p class="text-body font-body leading-relaxed">Your health does not stop when you leave our office. We schedule follow-ups, send reminders, and make sure you have everything you need to maintain a healthy smile between visits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Testimonials on About Page ──────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Patient Voices</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">Words From Our Community</h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $testimonials = array(
                array('quote' => 'Dr. Chen and his team made me feel completely at ease. I\'ve always been nervous about the dentist, but Prestige Dental changed that. My veneers look incredible.', 'name' => 'Sarah M.', 'location' => 'Highland Park'),
                array('quote' => 'The best dental experience I\'ve ever had. Professional, gentle, and they always run on time. My whole family comes here.', 'name' => 'James T.', 'location' => 'Uptown Dallas'),
                array('quote' => 'I came in for an emergency toothache on a Friday afternoon and they saw me right away. Dr. Okonkwo was amazing — explained everything and had me pain-free in an hour.', 'name' => 'Maria G.', 'location' => 'Oak Lawn'),
                array('quote' => 'Got my Invisalign through Prestige Dental and couldn\'t be happier with the results. Lisa checked in on my progress every visit. Highly recommend.', 'name' => 'David K.', 'location' => 'Knox-Henderson'),
                array('quote' => 'After years of avoiding the dentist, I finally found a practice where I feel comfortable. The office is beautiful and the staff is incredibly kind.', 'name' => 'Rachel W.', 'location' => 'Lakewood'),
                array('quote' => 'Dr. Chen did my dental implant and it looks and feels completely natural. The whole process was smoother than I expected. Five stars across the board.', 'name' => 'Michael B.', 'location' => 'Park Cities'),
            );
            foreach ($testimonials as $t) {
                get_template_part('template-parts/testimonial', null, $t);
            }
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
