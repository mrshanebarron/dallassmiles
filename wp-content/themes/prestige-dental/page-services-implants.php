<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Dental Implants',
    'subtitle' => 'Permanent tooth replacement that looks, feels, and functions like your natural teeth.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-implants.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h2 class="font-heading font-bold text-2xl md:text-3xl text-heading mb-6">The Gold Standard in Tooth Replacement</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>Dental implants are the closest thing modern dentistry offers to growing a new natural tooth. An implant is a small titanium post that is placed into the jawbone, where it fuses with the bone over a few months to create a permanent, rock-solid foundation. Once healed, a custom-made crown is attached that matches the color, shape, and size of your surrounding teeth. The result is a replacement tooth that looks and functions exactly like the one you lost.</p>
                    <p>Dr. Okonkwo has advanced training in implant placement and restoration, and has successfully placed hundreds of implants over her career. She uses 3D imaging to plan each procedure with precision, ensuring optimal placement for both function and aesthetics. Whether you are missing a single tooth, several teeth, or need a full-arch solution, implants can restore your smile permanently.</p>
                    <p>Unlike dentures, implants do not slip, click, or require adhesives. Unlike bridges, they do not require modification of adjacent healthy teeth. Implants also preserve your jawbone by providing the stimulation it needs to maintain density — preventing the sunken facial appearance that can occur after tooth loss. With proper care, dental implants can last a lifetime.</p>
                </div>

                <div class="mt-10">
                    <h3 class="font-heading font-bold text-xl text-heading mb-5">Why Dental Implants</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="infinity" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Permanent Solution</h4>
                                <p class="text-xs text-muted font-body">With proper care, implants can last a lifetime — no replacements needed.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="bone" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Preserves Bone</h4>
                                <p class="text-xs text-muted font-body">Stimulates the jawbone to prevent deterioration and maintain facial structure.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="lock" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Secure and Stable</h4>
                                <p class="text-xs text-muted font-body">No slipping, clicking, or adhesives — eat and speak with complete confidence.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="scan-eye" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading text-sm mb-1">Natural Look and Feel</h4>
                                <p class="text-xs text-muted font-body">Custom crowns matched to your teeth — nobody will know it is not your natural tooth.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-4">Implant Options</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Single tooth implants
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Multiple tooth implants
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Implant-supported bridges
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Implant-supported dentures
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Full arch replacement (All-on-4)
                        </li>
                        <li class="flex items-center gap-2 text-sm font-body text-body">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            Bone grafting (when needed)
                        </li>
                    </ul>
                </div>

                <div class="bg-primary rounded-xl p-6 text-white">
                    <h3 class="font-heading font-bold text-lg mb-2">Ready to Explore Implants?</h3>
                    <p class="text-sm text-blue-100 font-body mb-4">Schedule a consultation with Dr. Okonkwo to discuss whether dental implants are right for your situation.</p>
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
        <h2 class="font-heading font-bold text-2xl text-heading mb-8 text-center">Common Questions About Dental Implants</h2>
        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'How long does the implant process take?',
                'answer'   => 'The complete process typically takes three to six months. After the implant post is placed, it needs time to fuse with your jawbone — a process called osseointegration that takes about three to four months. Once healed, the custom crown is placed in a separate appointment. During the healing period, you will have a temporary restoration so you are never without a tooth.',
            ),
            array(
                'question' => 'Is implant surgery painful?',
                'answer'   => 'Most patients are surprised at how comfortable the procedure is. We use local anesthesia to ensure you feel no pain during placement. Post-procedure discomfort is typically mild and manageable with over-the-counter pain medication for a few days. Many patients return to work the next day.',
            ),
            array(
                'question' => 'Am I a candidate for dental implants?',
                'answer'   => 'Most adults with good general health are candidates for dental implants. The key requirements are adequate jawbone density to support the implant and healthy gums. If you have experienced bone loss, bone grafting may be an option to build up the area. The best way to find out is through a consultation with Dr. Okonkwo, who will evaluate your specific situation with a thorough exam and 3D imaging.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
