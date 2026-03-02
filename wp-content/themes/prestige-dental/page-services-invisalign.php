<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Invisalign Clear Aligners',
    'subtitle' => 'Straighten your teeth discreetly with custom clear aligners. Options for teens and adults.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-hero-smile.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">A Straighter Smile Without the Metal</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Invisalign uses a series of custom-made, virtually invisible aligners to gradually shift your teeth into the ideal position. Unlike traditional metal braces, Invisalign aligners are removable, comfortable, and nearly undetectable when worn. Whether you are an adult professional who wants to straighten your teeth without drawing attention, or a teen looking for a comfortable alternative to braces, Invisalign offers a modern solution.</p>
                    <p>At Prestige Dental, we begin every Invisalign case with a comprehensive digital scan of your teeth — no goopy impressions. Using advanced 3D modeling software, we map out your entire treatment plan so you can see a preview of your results before you even start. Most treatments take twelve to eighteen months, though simpler cases may be completed in as few as six months.</p>
                    <p>You will receive a new set of aligners every one to two weeks, each one making small adjustments to move your teeth closer to their final position. Because the aligners are removable, you can eat whatever you want, brush and floss normally, and take them out for special occasions. Regular check-ins at our office every six to eight weeks ensure your treatment stays on track.</p>
                </div>

                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">Why Patients Choose Invisalign</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="eye-off" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Nearly Invisible</h4>
                                <p class="text-xs text-muted font-body">Clear aligners that are virtually undetectable in daily life and conversation.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="utensils-crossed" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Eat What You Want</h4>
                                <p class="text-xs text-muted font-body">Remove aligners for meals — no food restrictions like traditional braces.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="hand-metal" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Comfortable</h4>
                                <p class="text-xs text-muted font-body">Smooth plastic means no metal wires or brackets irritating your mouth.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="scan-line" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Predictable Results</h4>
                                <p class="text-xs text-muted font-body">3D treatment planning shows your projected results before treatment begins.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Invisalign Treats</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Crowded teeth
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Gaps between teeth
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Overbite and underbite
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Crossbite
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Open bite
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Mild to moderate alignment issues
                        </li>
                    </ul>
                </div>

                <div class="bg-primary rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">Is Invisalign Right for You?</h3>
                    <p class="text-sm text-blue-100 font-body mb-4">Schedule a free consultation to find out if Invisalign is the best option for your smile goals.</p>
                    <a href="<?php echo prestige_booking_url(); ?>"
                       class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg transition-colors duration-200 w-full justify-center">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-alt py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About Invisalign</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'How long does Invisalign treatment take?',
                'answer'   => 'Most treatments take twelve to eighteen months, though simpler cases can be completed in as few as six months. The exact timeline depends on the complexity of your case. During your consultation, we will give you a personalized estimate based on your specific needs.',
            ),
            array(
                'question' => 'How many hours a day do I need to wear the aligners?',
                'answer'   => 'For the best results, aligners should be worn twenty to twenty-two hours per day. You remove them only to eat, drink anything other than water, brush, and floss. Consistent wear is the key to staying on schedule with your treatment plan.',
            ),
            array(
                'question' => 'Does insurance cover Invisalign?',
                'answer'   => 'Many dental insurance plans cover Invisalign the same way they cover traditional braces. Our office manager Jennifer will verify your benefits and provide a clear breakdown of your costs before you begin treatment. We also offer flexible payment plans to make treatment accessible.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
