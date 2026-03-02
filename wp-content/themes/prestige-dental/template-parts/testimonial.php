<?php
/**
 * Template Part: Testimonial Card
 *
 * Variables expected via $args:
 *   - quote (string)
 *   - name (string)
 *   - location (string)
 */
$quote    = $args['quote'] ?? '';
$name     = $args['name'] ?? '';
$location = $args['location'] ?? '';
?>
<div class="bg-white rounded-xl border border-border p-8 shadow-sm">
    <div class="flex items-center gap-0.5 mb-4">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        <?php endfor; ?>
    </div>
    <blockquote class="text-body text-base leading-relaxed font-body mb-5">&ldquo;<?php echo esc_html($quote); ?>&rdquo;</blockquote>
    <div class="border-t border-border pt-4">
        <p class="font-heading font-bold text-heading text-sm"><?php echo esc_html($name); ?></p>
        <?php if ($location): ?>
            <p class="text-xs text-muted font-heading"><?php echo esc_html($location); ?></p>
        <?php endif; ?>
    </div>
</div>
