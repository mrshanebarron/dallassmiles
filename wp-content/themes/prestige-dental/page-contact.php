<?php get_header(); ?>

<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Contact Us',
    'subtitle' => 'Questions? Ready to book? Get in touch — we would love to hear from you.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-contact.jpg',
)); ?>

<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Contact Form -->
            <div class="lg:col-span-3" id="contact-form">
                <h2 class="font-heading font-bold text-2xl text-heading mb-6">Send Us a Message</h2>

                <?php
                $success = get_transient('prestige_contact_success');
                $error   = get_transient('prestige_contact_error');
                if ($success):
                    delete_transient('prestige_contact_success');
                ?>
                    <div class="bg-secondary-light border border-secondary/20 rounded-lg p-5 mb-6 flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-secondary mt-0.5 shrink-0"></i>
                        <div>
                            <p class="font-heading font-semibold text-heading text-sm"><?php echo esc_html($success); ?></p>
                        </div>
                    </div>
                <?php elseif ($error):
                    delete_transient('prestige_contact_error');
                ?>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-5 mb-6 flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 mt-0.5 shrink-0"></i>
                        <div>
                            <p class="font-heading font-semibold text-red-800 text-sm"><?php echo esc_html($error); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="space-y-5">
                    <input type="hidden" name="action" value="prestige_contact">
                    <?php wp_nonce_field('prestige_contact_submit', 'prestige_contact_nonce'); ?>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_name" class="block font-heading font-semibold text-heading text-sm mb-1.5">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="contact_name" name="contact_name" required
                                   class="w-full px-4 py-3 rounded-lg border border-border bg-white text-heading font-body text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors duration-200"
                                   placeholder="John Smith">
                        </div>
                        <div>
                            <label for="contact_email" class="block font-heading font-semibold text-heading text-sm mb-1.5">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" id="contact_email" name="contact_email" required
                                   class="w-full px-4 py-3 rounded-lg border border-border bg-white text-heading font-body text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors duration-200"
                                   placeholder="john@example.com">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact_phone" class="block font-heading font-semibold text-heading text-sm mb-1.5">Phone Number</label>
                            <input type="tel" id="contact_phone" name="contact_phone"
                                   class="w-full px-4 py-3 rounded-lg border border-border bg-white text-heading font-body text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors duration-200"
                                   placeholder="(214) 555-0000">
                        </div>
                        <div>
                            <label for="contact_service" class="block font-heading font-semibold text-heading text-sm mb-1.5">Service Interest</label>
                            <select id="contact_service" name="contact_service"
                                    class="w-full px-4 py-3 rounded-lg border border-border bg-white text-heading font-body text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors duration-200">
                                <option value="">Select a service...</option>
                                <option value="General Dentistry">General Dentistry</option>
                                <option value="Cosmetic Dentistry">Cosmetic Dentistry</option>
                                <option value="Restorative Dentistry">Restorative Dentistry</option>
                                <option value="Emergency Dental">Emergency Dental</option>
                                <option value="Invisalign">Invisalign</option>
                                <option value="Dental Implants">Dental Implants</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="contact_message" class="block font-heading font-semibold text-heading text-sm mb-1.5">Message <span class="text-red-500">*</span></label>
                        <textarea id="contact_message" name="contact_message" rows="5" required
                                  class="w-full px-4 py-3 rounded-lg border border-border bg-white text-heading font-body text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors duration-200 resize-y"
                                  placeholder="Tell us how we can help..."></textarea>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white font-heading font-bold px-8 py-3.5 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Info Sidebar -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-5">Practice Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="map-pin" class="w-5 h-5 text-primary"></i>
                            </div>
                            <div>
                                <p class="font-heading font-semibold text-heading text-sm">Address</p>
                                <p class="text-sm text-body font-body">4521 Cedar Springs Rd<br>Suite 200, Dallas, TX 75219</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="phone" class="w-5 h-5 text-primary"></i>
                            </div>
                            <div>
                                <p class="font-heading font-semibold text-heading text-sm">Phone</p>
                                <a href="tel:+12145550187" class="text-sm text-primary font-body hover:text-primary-hover transition-colors duration-200">(214) 555-0187</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="mail" class="w-5 h-5 text-primary"></i>
                            </div>
                            <div>
                                <p class="font-heading font-semibold text-heading text-sm">Email</p>
                                <a href="mailto:info@prestigedentaldallas.com" class="text-sm text-primary font-body hover:text-primary-hover transition-colors duration-200">info@prestigedentaldallas.com</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-alt rounded-xl border border-border p-6">
                    <h3 class="font-heading font-bold text-heading text-lg mb-5 flex items-center gap-2">
                        <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
                        Office Hours
                    </h3>
                    <div class="space-y-2.5">
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Monday</span>
                            <span class="text-body">8:00am &ndash; 5:00pm</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Tuesday</span>
                            <span class="text-body">8:00am &ndash; 5:00pm</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Wednesday</span>
                            <span class="text-body">8:00am &ndash; 5:00pm</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Thursday</span>
                            <span class="text-body">8:00am &ndash; 5:00pm</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Friday</span>
                            <span class="text-body">8:00am &ndash; 2:00pm</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Saturday</span>
                            <span class="text-body text-muted">By Appointment</span>
                        </div>
                        <div class="flex justify-between text-sm font-body">
                            <span class="text-heading font-heading font-semibold">Sunday</span>
                            <span class="text-body text-muted">Closed</span>
                        </div>
                    </div>
                </div>

                <a href="<?php echo prestige_booking_url(); ?>"
                   class="flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold px-6 py-3.5 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg w-full">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    Book Appointment Online
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ── Map Section ─────────────────────────────────────────── -->
<section class="bg-surface-alt py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-10">
            <h2 class="font-heading font-bold text-2xl text-heading mb-2">Find Us in Dallas</h2>
            <p class="text-muted font-body">Conveniently located on Cedar Springs Road, just minutes from Uptown, Highland Park, and Oak Lawn.</p>
        </div>
        <div class="relative rounded-xl overflow-hidden shadow-xl border border-border">
            <img src="<?php echo get_template_directory_uri(); ?>/images/dental-contact.jpg"
                 alt="Dallas skyline at sunset near Prestige Dental"
                 class="w-full aspect-[21/9] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/70 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="text-white">
                        <p class="font-heading font-bold text-xl flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-5 h-5 text-accent"></i>
                            Prestige Dental Dallas
                        </p>
                        <p class="text-sm text-gray-300 font-body">4521 Cedar Springs Rd, Suite 200 &middot; Dallas, TX 75219</p>
                    </div>
                    <a href="https://maps.google.com/?q=4521+Cedar+Springs+Rd+Suite+200+Dallas+TX+75219" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-lg hover:bg-white/30 transition-colors duration-200 border border-white/20">
                        <i data-lucide="navigation" class="w-4 h-4"></i>
                        Get Directions
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
