<?php
/**
 * Template Part: Team Member Card
 *
 * Variables expected via $args:
 *   - name (string)
 *   - title (string)
 *   - bio (string)
 *   - education (string)
 *   - experience (string)
 *   - specialties (string)
 *   - image (string, URL)
 */
$name        = $args['name'] ?? '';
$title       = $args['title'] ?? '';
$bio         = $args['bio'] ?? '';
$education   = $args['education'] ?? '';
$experience  = $args['experience'] ?? '';
$specialties = $args['specialties'] ?? '';
$image       = $args['image'] ?? '';
$id          = sanitize_title($name);
?>
<div id="<?php echo esc_attr($id); ?>" class="bg-white rounded-xl border border-border shadow-sm overflow-hidden group hover:shadow-lg transition-shadow duration-300">
    <div class="aspect-[4/3] overflow-hidden bg-surface-alt">
        <img src="<?php echo esc_url($image); ?>"
             alt="<?php echo esc_attr($name); ?>"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
    </div>
    <div class="p-6">
        <h3 class="font-heading font-bold text-xl text-heading"><?php echo esc_html($name); ?></h3>
        <p class="font-heading text-primary font-semibold text-sm mb-3"><?php echo esc_html($title); ?></p>
        <p class="text-sm text-body font-body leading-relaxed mb-4"><?php echo esc_html($bio); ?></p>
        <div class="space-y-2 text-xs text-muted font-heading">
            <?php if ($education): ?>
                <div class="flex items-start gap-2">
                    <i data-lucide="graduation-cap" class="w-3.5 h-3.5 mt-0.5 text-secondary shrink-0"></i>
                    <span><?php echo esc_html($education); ?></span>
                </div>
            <?php endif; ?>
            <?php if ($experience): ?>
                <div class="flex items-start gap-2">
                    <i data-lucide="briefcase" class="w-3.5 h-3.5 mt-0.5 text-secondary shrink-0"></i>
                    <span><?php echo esc_html($experience); ?></span>
                </div>
            <?php endif; ?>
            <?php if ($specialties): ?>
                <div class="flex items-start gap-2">
                    <i data-lucide="award" class="w-3.5 h-3.5 mt-0.5 text-secondary shrink-0"></i>
                    <span><?php echo esc_html($specialties); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
