<?php
/**
 * Template Part: Service Card
 *
 * Variables expected via $args:
 *   - title (string)
 *   - description (string)
 *   - icon (string) - lucide icon name
 *   - url (string)
 */
$title       = $args['title'] ?? '';
$description = $args['description'] ?? '';
$icon        = $args['icon'] ?? 'heart-pulse';
$url         = $args['url'] ?? '#';
?>
<a href="<?php echo esc_url($url); ?>"
   class="group bg-white border border-border rounded-xl p-6 shadow-sm hover:shadow-lg hover:border-primary/20 transition-all duration-300 block">
    <div class="w-12 h-12 bg-primary-light rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
        <i data-lucide="<?php echo esc_attr($icon); ?>" class="w-6 h-6 text-primary group-hover:text-white transition-colors duration-300"></i>
    </div>
    <h3 class="font-heading font-bold text-lg text-heading mb-2 group-hover:text-primary transition-colors duration-200"><?php echo esc_html($title); ?></h3>
    <p class="text-sm text-muted leading-relaxed font-body"><?php echo esc_html($description); ?></p>
    <span class="inline-flex items-center gap-1 text-primary font-heading font-semibold text-sm mt-4 group-hover:gap-2 transition-all duration-200">
        Learn more <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </span>
</a>
