<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Emergency Dental Care',
    'subtitle' => 'Same-day appointments for dental emergencies. Severe pain, trauma, or broken teeth — we are here when you need us.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-doctor-1.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Emergency Alert Banner -->
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-12 flex flex-col md:flex-row items-center gap-4">
            <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                <i data-lucide="phone-call" class="w-7 h-7 text-red-600"></i>
            </div>
            <div class="text-center md:text-left">
                <h3 class="font-heading font-bold text-red-800 text-lg mb-1">Having a Dental Emergency Right Now?</h3>
                <p class="text-sm text-red-700 font-body">Call us immediately at <a href="tel:+12145550187" class="font-bold underline">(214) 555-0187</a>. We see emergency patients the same day during office hours.</p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">Fast Relief When You Need It Most</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Dental emergencies rarely happen at convenient times. Whether it is a sudden, severe toothache at work, a knocked-out tooth during a weekend sports game, or a broken crown at a family dinner, the pain and anxiety can be overwhelming. At Prestige Dental, we reserve time in our daily schedule specifically for emergency patients because we believe nobody should have to wait days in pain.</p>
                    <p>When you call with an emergency, our team will assess the situation over the phone, provide immediate guidance, and get you into the office as quickly as possible — usually the same day. Dr. Okonkwo has extensive experience in emergency dentistry and will work quickly to diagnose the problem, relieve your pain, and begin treatment.</p>
                    <p>We handle everything from cracked and chipped teeth to abscesses, lost fillings, broken dentures, and dental trauma from injuries. Our first priority is always to get you out of pain. From there, we will discuss your treatment options clearly so you can make an informed decision without pressure.</p>
                </div>

                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">When to Seek Emergency Dental Care</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500 mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Severe Toothache</h4>
                                <p class="text-xs text-muted font-body">Persistent pain that does not respond to over-the-counter medication.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500 mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Knocked-Out Tooth</h4>
                                <p class="text-xs text-muted font-body">Time is critical — the sooner you come in, the better the chance of saving the tooth.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500 mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Broken or Cracked Tooth</h4>
                                <p class="text-xs text-muted font-body">Visible damage, sharp edges, or exposed nerve require prompt attention.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-500 mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Swelling or Abscess</h4>
                                <p class="text-xs text-muted font-body">Facial swelling, fever, or a pimple on the gums may indicate infection.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Emergency Services</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Same-day emergency appointments
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Toothache diagnosis & relief
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Broken tooth repair
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Knocked-out tooth treatment
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Lost filling or crown repair
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Abscess and infection treatment
                        </li>
                    </ul>
                </div>

                <div class="bg-red-700 rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">In Pain Right Now?</h3>
                    <p class="text-sm text-red-100 font-body mb-4">Do not wait. Call us now and we will get you in as quickly as possible.</p>
                    <a href="tel:+12145550187"
                       class="inline-flex items-center gap-2 bg-white text-red-700 font-heading font-bold text-sm px-5 py-2.5 rounded-lg hover:bg-red-50 transition-colors duration-200 w-full justify-center">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        Call (214) 555-0187
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-surface-alt py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About Emergency Dental Care</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'What should I do if my tooth gets knocked out?',
                'answer'   => 'Pick up the tooth by the crown (the top), not the root. If it is dirty, gently rinse with water but do not scrub. Try to place it back in the socket, or keep it moist in milk or saliva. Call us immediately — the best chance of saving the tooth is within thirty minutes of the injury.',
            ),
            array(
                'question' => 'Do you charge extra for emergency visits?',
                'answer'   => 'No. Emergency visits are billed the same as any other dental appointment. Your insurance coverage applies as usual. We will always discuss costs before beginning treatment so you know exactly what to expect.',
            ),
            array(
                'question' => 'What if my emergency happens after hours?',
                'answer'   => 'Call our office number and follow the after-hours instructions. For severe trauma, heavy bleeding, or difficulty breathing, go to the nearest emergency room. For non-life-threatening dental emergencies, we will get you in first thing the next business day.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
