<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'General Dentistry',
    'subtitle' => 'Routine care that keeps your smile healthy for life. Cleanings, exams, X-rays, fillings, and preventive treatments.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-implants.jpg',
)); ?>

<!-- ── Service Content ─────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">The Foundation of a Healthy Smile</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>General dentistry is the cornerstone of everything we do at Prestige Dental. Regular checkups and cleanings are the most effective way to catch small problems before they become big ones — saving you time, money, and discomfort down the road. Our team recommends visits every six months, but we customize your care schedule based on your individual needs.</p>
                    <p>During a typical visit, your hygienist will perform a thorough cleaning to remove plaque and tartar buildup, followed by a comprehensive exam with one of our dentists. We use digital X-rays that emit significantly less radiation than traditional film, and intraoral cameras that let you see exactly what we see inside your mouth. No surprises, no guesswork.</p>
                    <p>If we find a cavity or other issue, we will explain your options clearly and schedule treatment at a time that works for you. Our fillings use tooth-colored composite resin that blends naturally with your existing teeth — no silver amalgam. For patients with dental anxiety, we offer a gentle approach with clear communication every step of the way.</p>
                </div>

                <!-- Benefits -->
                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">Why Regular Dental Visits Matter</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="search" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Early Detection</h4>
                                <p class="text-xs text-muted font-body">Catch cavities, gum disease, and oral cancer in the earliest stages when treatment is simplest.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="shield-check" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Preventive Care</h4>
                                <p class="text-xs text-muted font-body">Professional cleanings remove buildup that brushing and flossing alone cannot reach.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="piggy-bank" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Cost Savings</h4>
                                <p class="text-xs text-muted font-body">Preventing problems is always less expensive than treating them after they develop.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="smile" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Confidence</h4>
                                <p class="text-xs text-muted font-body">Clean, healthy teeth look great and help you feel confident in every conversation.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Services Include</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Comprehensive dental exams
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Professional cleanings
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Digital X-rays
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Tooth-colored fillings
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Fluoride treatments
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Dental sealants
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Oral cancer screening
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Gum disease treatment
                        </li>
                    </ul>
                </div>

                <div class="bg-primary rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">Due for a Checkup?</h3>
                    <p class="text-sm text-blue-100 font-body mb-4">Most dental insurance covers two cleanings and exams per year at no out-of-pocket cost.</p>
                    <a href="<?php echo prestige_booking_url(); ?>"
                       class="inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg transition-colors duration-200 w-full justify-center">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        Book a Cleaning
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── FAQs ────────────────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About General Dentistry</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'How often should I visit the dentist?',
                'answer'   => 'We recommend a checkup and cleaning every six months for most patients. If you have gum disease or other ongoing conditions, we may suggest more frequent visits. Regular appointments let us catch and address small issues before they become larger, more expensive problems.',
            ),
            array(
                'question' => 'Do you use digital X-rays?',
                'answer'   => 'Yes. Our digital X-rays use up to 80% less radiation than traditional film X-rays and produce instant, high-resolution images. They help us detect cavities, bone loss, and other issues that are not visible during a visual exam.',
            ),
            array(
                'question' => 'What if I have dental anxiety?',
                'answer'   => 'You are not alone — dental anxiety is extremely common. Our team is experienced in working with anxious patients. We take things at your pace, explain every step before we do it, and offer comfort measures including headphones and blankets. Many of our most anxious patients now say they actually look forward to their visits.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
