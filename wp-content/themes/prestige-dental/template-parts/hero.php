<?php
/**
 * Template Part: Service Page Hero
 *
 * Variables expected via $args:
 *   - title (string)
 *   - subtitle (string, optional)
 *   - image (string, URL)
 */
$title    = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? '';
$image    = $args['image'] ?? '';
?>
<section class="relative bg-gray-900 overflow-hidden">
    <?php if ($image): ?>
        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" class="absolute inset-0 w-full h-full object-cover opacity-30">
    <?php endif; ?>
    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/80 to-gray-900/40"></div>
    <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-28">
        <div class="max-w-2xl">
            <h1 class="font-heading font-bold text-3xl md:text-5xl text-white mb-4 leading-tight"><?php echo esc_html($title); ?></h1>
            <?php if ($subtitle): ?>
                <p class="text-lg md:text-xl text-gray-200 font-body leading-relaxed"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="<?php echo prestige_booking_url(); ?>"
                   class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold px-7 py-3 rounded-lg transition-colors duration-200 shadow-lg">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    Schedule a Consultation
                </a>
                <a href="tel:+12145550187"
                   class="inline-flex items-center justify-center gap-2 border-2 border-white/30 text-white font-heading font-semibold px-7 py-3 rounded-lg hover:border-white/60 transition-all duration-200">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    Call Us Today
                </a>
            </div>
        </div>
    </div>
</section>
