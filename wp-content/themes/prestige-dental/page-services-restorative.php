<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Restorative Dentistry',
    'subtitle' => 'Crowns, bridges, dentures, and root canals that restore your teeth to full function and natural appearance.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-restorative.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">Rebuilding Smiles, Restoring Confidence</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Teeth can suffer damage from decay, injury, wear, or age — but that does not mean you have to live with a compromised smile. Restorative dentistry at Prestige Dental focuses on repairing and replacing damaged or missing teeth so you can eat, speak, and smile with complete confidence. Dr. Okonkwo specializes in restorative procedures and brings meticulous attention to both function and aesthetics.</p>
                    <p>Modern dental materials and techniques have come a long way. Today's crowns, bridges, and dentures look remarkably natural and are more durable than ever. We use digital impressions instead of messy molds, which means more comfort during your appointment and a more precise fit for your restoration.</p>
                    <p>If you have been told you need a root canal, know that the procedure is far more comfortable than its reputation suggests. With modern anesthesia and techniques, most patients say it felt no different from getting a filling. Our goal is always to save your natural tooth when possible, and root canal therapy is one of the most effective ways to do that.</p>
                </div>

                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">Why Choose Restorative Treatment</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="utensils" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Full Function</h4>
                                <p class="text-xs text-muted font-body">Eat the foods you love again without pain or difficulty.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="shield" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Protection</h4>
                                <p class="text-xs text-muted font-body">Crowns and restorations protect weakened teeth from further damage or fracture.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="eye" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Natural Look</h4>
                                <p class="text-xs text-muted font-body">Tooth-colored materials that blend seamlessly with surrounding teeth.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="timer" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Durability</h4>
                                <p class="text-xs text-muted font-body">Modern restorations can last a decade or more with regular dental care.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Restorative Services</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Dental crowns
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Fixed bridges
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Full and partial dentures
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Root canal therapy
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Inlays and onlays
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Tooth extractions
                        </li>
                    </ul>
                </div>

                <div class="bg-primary rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">Need a Restoration?</h3>
                    <p class="text-sm text-blue-100 font-body mb-4">Let us evaluate your options and create a treatment plan that restores your smile comfortably.</p>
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
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About Restorative Dentistry</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'How long does a dental crown last?',
                'answer'   => 'With proper care, a dental crown can last ten to fifteen years or even longer. The lifespan depends on factors like the material used, the location of the crown, and your oral hygiene habits. We will help you choose the best material for your situation and provide care instructions to maximize longevity.',
            ),
            array(
                'question' => 'Is a root canal painful?',
                'answer'   => 'Modern root canals are no more uncomfortable than getting a filling. We use effective local anesthesia to ensure you feel no pain during the procedure. Most patients are surprised at how straightforward it is. Any mild soreness afterward typically resolves within a day or two with over-the-counter medication.',
            ),
            array(
                'question' => 'What are my options for replacing missing teeth?',
                'answer'   => 'We offer several options depending on your situation: dental implants provide a permanent, natural-feeling solution; fixed bridges anchor to adjacent teeth; and full or partial dentures offer a removable option. During your consultation, we will discuss the pros and cons of each approach for your specific case.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
