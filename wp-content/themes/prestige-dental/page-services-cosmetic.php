<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Cosmetic Dentistry',
    'subtitle' => 'Teeth whitening, veneers, bonding, and smile makeovers that transform the way you look and feel.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-hero-smile.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">The Smile You Have Always Wanted</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Cosmetic dentistry is about more than aesthetics — it is about confidence. When you love the way your smile looks, it changes the way you carry yourself in every conversation, every meeting, every photo. At Prestige Dental, Dr. Chen brings over fifteen years of cosmetic expertise to help you achieve a smile that looks natural, feels comfortable, and reflects who you are.</p>
                    <p>Whether you are looking to brighten your smile with professional whitening, correct chips and gaps with porcelain veneers, or completely transform your appearance with a full smile makeover, we start every cosmetic case with a thorough consultation. We discuss your goals, show you examples of similar cases, and create a personalized treatment plan that fits your timeline and budget.</p>
                    <p>Our cosmetic treatments use the highest quality materials and the latest techniques to ensure results that look natural and last for years. We believe in enhancing your natural beauty, not creating a one-size-fits-all look. Your smile should look like yours — just the best version of it.</p>
                </div>

                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">Benefits of Cosmetic Dentistry</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="sparkles" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Immediate Impact</h4>
                                <p class="text-xs text-muted font-body">Professional whitening can brighten your smile up to eight shades in a single visit.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="clock" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Long-Lasting Results</h4>
                                <p class="text-xs text-muted font-body">Porcelain veneers can last fifteen years or more with proper care.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="palette" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Natural Appearance</h4>
                                <p class="text-xs text-muted font-body">Custom-matched materials that blend perfectly with your existing teeth.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="trending-up" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Boosted Confidence</h4>
                                <p class="text-xs text-muted font-body">Patients consistently report feeling more confident and outgoing after treatment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Cosmetic Services</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Professional teeth whitening
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Porcelain veneers
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Dental bonding
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Smile makeovers
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Gum contouring
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Tooth-colored fillings
                        </li>
                    </ul>
                </div>

                <div class="bg-primary rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">Free Cosmetic Consultation</h3>
                    <p class="text-sm text-blue-100 font-body mb-4">Not sure which option is right for you? Schedule a consultation to discuss your goals and explore your options.</p>
                    <a href="<?php echo prestige_booking_url(); ?>"
                       class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg transition-colors duration-200 w-full justify-center">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        Schedule a Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-alt py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About Cosmetic Dentistry</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'How long does teeth whitening last?',
                'answer'   => 'Professional whitening results typically last one to three years, depending on your diet and oral hygiene habits. Coffee, tea, red wine, and tobacco can cause staining over time. We provide take-home trays for touch-ups between visits to help maintain your results.',
            ),
            array(
                'question' => 'Are veneers permanent?',
                'answer'   => 'Veneers are considered a permanent cosmetic treatment because a thin layer of enamel is removed to place them. However, modern porcelain veneers are incredibly durable and can last fifteen years or more with proper care. When they eventually need replacement, the process is straightforward.',
            ),
            array(
                'question' => 'Will cosmetic work look natural?',
                'answer'   => 'Absolutely. Dr. Chen takes great care to match the color, shape, and translucency of your natural teeth. The goal is always a result that looks like your own teeth at their best — not an obvious cosmetic procedure. We use high-quality porcelain and composite materials that mimic natural tooth structure.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
