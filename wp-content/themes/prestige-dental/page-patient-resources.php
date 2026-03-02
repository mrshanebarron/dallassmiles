<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Patient Resources',
    'subtitle' => 'Everything you need to know before your visit — insurance, forms, and frequently asked questions.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-resources.jpg',
)); ?>

<!-- ── New Patient Info ────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <div>
                <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Welcome</span>
                <h2 class="font-heading font-bold text-3xl text-heading mb-6">New Patient Information</h2>
                <div class="space-y-4 text-body font-body leading-relaxed">
                    <p>We are thrilled you chose Prestige Dental for your dental care. To make your first visit as smooth as possible, here is what you need to know and what to bring.</p>
                </div>

                <div class="mt-8 space-y-4">
                    <div class="bg-surface-alt rounded-lg p-5 border border-border">
                        <h3 class="font-heading font-bold text-heading mb-3 flex items-center gap-2">
                            <i data-lucide="clipboard-list" class="w-5 h-5 text-primary"></i>
                            What to Bring
                        </h3>
                        <ul class="space-y-2 text-sm font-body text-body">
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A valid photo ID</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> Your dental insurance card (if applicable)</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A list of current medications</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> Any recent dental X-rays or records from a previous dentist</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> Completed patient forms (or arrive 15 minutes early to fill them out)</li>
                        </ul>
                    </div>

                    <div class="bg-surface-alt rounded-lg p-5 border border-border">
                        <h3 class="font-heading font-bold text-heading mb-3 flex items-center gap-2">
                            <i data-lucide="stethoscope" class="w-5 h-5 text-primary"></i>
                            What to Expect
                        </h3>
                        <ul class="space-y-2 text-sm font-body text-body">
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A warm welcome from our front desk team</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A comprehensive oral exam and digital X-rays</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A professional cleaning with your hygienist</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A one-on-one consultation with your dentist</li>
                            <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-secondary mt-0.5 shrink-0"></i> A personalized treatment plan with clear explanations</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Patient Forms -->
            <div>
                <div class="bg-primary-light rounded-xl p-8 border border-primary/10">
                    <h3 class="font-heading font-bold text-heading text-xl mb-4 flex items-center gap-2">
                        <i data-lucide="file-text" class="w-5 h-5 text-primary"></i>
                        Patient Forms
                    </h3>
                    <p class="text-sm font-body text-body mb-6">Save time at your first appointment by completing these forms before you arrive. Print them out, fill them in, and bring them with you.</p>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center justify-between bg-white rounded-lg p-4 border border-border hover:border-primary/30 hover:shadow-sm transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <i data-lucide="file-down" class="w-5 h-5 text-primary"></i>
                                <div>
                                    <p class="font-heading font-semibold text-heading text-sm group-hover:text-primary transition-colors duration-200">New Patient Registration</p>
                                    <p class="text-xs text-muted">PDF &middot; Personal information, medical history</p>
                                </div>
                            </div>
                            <i data-lucide="download" class="w-4 h-4 text-muted group-hover:text-primary transition-colors duration-200"></i>
                        </a>
                        <a href="#" class="flex items-center justify-between bg-white rounded-lg p-4 border border-border hover:border-primary/30 hover:shadow-sm transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <i data-lucide="file-down" class="w-5 h-5 text-primary"></i>
                                <div>
                                    <p class="font-heading font-semibold text-heading text-sm group-hover:text-primary transition-colors duration-200">Medical History Form</p>
                                    <p class="text-xs text-muted">PDF &middot; Current medications, conditions</p>
                                </div>
                            </div>
                            <i data-lucide="download" class="w-4 h-4 text-muted group-hover:text-primary transition-colors duration-200"></i>
                        </a>
                        <a href="#" class="flex items-center justify-between bg-white rounded-lg p-4 border border-border hover:border-primary/30 hover:shadow-sm transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <i data-lucide="file-down" class="w-5 h-5 text-primary"></i>
                                <div>
                                    <p class="font-heading font-semibold text-heading text-sm group-hover:text-primary transition-colors duration-200">HIPAA Privacy Notice</p>
                                    <p class="text-xs text-muted">PDF &middot; Privacy practices acknowledgment</p>
                                </div>
                            </div>
                            <i data-lucide="download" class="w-4 h-4 text-muted group-hover:text-primary transition-colors duration-200"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Insurance & Financing ───────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Affordable Care</span>
            <h2 class="font-heading font-bold text-3xl text-heading mb-4">Insurance & Financing</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">We believe cost should never be a barrier to good dental care. We accept most major insurance plans and offer flexible financing options.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            <!-- Insurance -->
            <div class="bg-white rounded-xl border border-border p-8 shadow-sm">
                <h3 class="font-heading font-bold text-heading text-xl mb-6 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-5 h-5 text-primary"></i>
                    Accepted Insurance Providers
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <?php
                    $insurers = array('Delta Dental', 'Cigna', 'Aetna', 'MetLife', 'United Healthcare', 'BlueCross BlueShield', 'Guardian', 'Humana');
                    foreach ($insurers as $insurer): ?>
                        <div class="flex items-center gap-2 text-sm font-body text-body bg-surface-alt rounded-lg px-4 py-3">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-secondary shrink-0"></i>
                            <?php echo esc_html($insurer); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="text-xs text-muted font-body mt-4">Do not see your provider? Call us — we work with many additional plans and will verify your coverage before your visit.</p>
            </div>

            <!-- Financing -->
            <div class="bg-white rounded-xl border border-border p-8 shadow-sm">
                <h3 class="font-heading font-bold text-heading text-xl mb-6 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-5 h-5 text-primary"></i>
                    Flexible Financing
                </h3>
                <div class="space-y-4 text-sm font-body text-body">
                    <p>For treatments not fully covered by insurance, we offer several ways to make dental care affordable:</p>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="credit-card" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading mb-1">CareCredit</h4>
                                <p class="text-xs text-muted">Interest-free financing on qualifying treatments with monthly payment plans that fit your budget.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="percent" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading mb-1">In-House Payment Plans</h4>
                                <p class="text-xs text-muted">For larger treatments, we can arrange a customized payment schedule with no third-party involvement.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-surface-alt rounded-lg p-4">
                            <i data-lucide="users" class="w-5 h-5 text-primary mt-0.5 shrink-0"></i>
                            <div>
                                <h4 class="font-heading font-semibold text-heading mb-1">No Insurance? No Problem</h4>
                                <p class="text-xs text-muted">Ask about our in-house dental savings plan — annual preventive care at a reduced flat rate.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── General FAQs ────────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-10">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Got Questions?</span>
            <h2 class="font-heading font-bold text-3xl text-heading mb-4">Frequently Asked Questions</h2>
        </div>

        <?php get_template_part('template-parts/faq-accordion', null, array('faqs' => array(
            array(
                'question' => 'Are you accepting new patients?',
                'answer'   => 'Yes! We are always welcoming new patients and families. You can book your first appointment online or by calling our office at (214) 555-0187.',
            ),
            array(
                'question' => 'How do I schedule an appointment?',
                'answer'   => 'The easiest way is through our online booking system — click any "Book Appointment" button on our website. You can also call us at (214) 555-0187 during office hours and our team will find a time that works for you.',
            ),
            array(
                'question' => 'What are your office hours?',
                'answer'   => 'We are open Monday through Thursday from 8:00am to 5:00pm, and Friday from 8:00am to 2:00pm. Saturday appointments are available by arrangement. We are closed on Sundays.',
            ),
            array(
                'question' => 'Do you see children?',
                'answer'   => 'Absolutely. We welcome patients of all ages, including children. We recommend bringing your child in for their first dental visit by their first birthday or when their first tooth appears. Our team is experienced at making young patients feel comfortable and even excited about their dental visits.',
            ),
            array(
                'question' => 'What if I need to cancel or reschedule?',
                'answer'   => 'We understand that plans change. We ask for at least 24 hours notice if you need to cancel or reschedule so we can offer your appointment time to another patient. You can call us or use our online booking system to make changes.',
            ),
            array(
                'question' => 'Is parking available?',
                'answer'   => 'Yes. Free parking is available in the building garage at 4521 Cedar Springs Rd. The entrance is on the north side of the building. Our office is on the second floor, accessible by elevator.',
            ),
            array(
                'question' => 'Do you offer sedation dentistry?',
                'answer'   => 'We offer nitrous oxide (laughing gas) for patients who experience dental anxiety. For more extensive sedation options, we can provide a referral to a trusted oral surgeon. Our team is also trained in gentle techniques and communication strategies that help even the most anxious patients feel at ease.',
            ),
            array(
                'question' => 'What safety protocols do you follow?',
                'answer'   => 'Patient safety is our top priority. We follow all CDC and OSHA guidelines for infection control, including sterilization of instruments, single-use supplies, and regular staff training. Our office is HIPAA certified and ADA compliant.',
            ),
        ))); ?>
    </div>
</section>

<?php get_footer(); ?>
