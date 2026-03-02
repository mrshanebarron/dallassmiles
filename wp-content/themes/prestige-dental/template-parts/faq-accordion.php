<?php
/**
 * Template Part: FAQ Accordion
 *
 * Variables expected via $args:
 *   - faqs (array of ['question' => '', 'answer' => ''])
 */
$faqs = $args['faqs'] ?? array();
if (empty($faqs)) return;
?>
<div class="space-y-3" x-data="{ openFaq: null }">
    <?php foreach ($faqs as $i => $faq): ?>
        <div class="border border-border rounded-lg overflow-hidden bg-white">
            <button
                @click="openFaq = openFaq === <?php echo $i; ?> ? null : <?php echo $i; ?>"
                class="w-full flex items-center justify-between px-6 py-4 text-left font-heading font-semibold text-heading hover:bg-surface-alt transition-colors duration-200"
            >
                <span class="pr-4"><?php echo esc_html($faq['question']); ?></span>
                <i data-lucide="chevron-down" class="w-5 h-5 text-muted shrink-0 transition-transform duration-200" :class="openFaq === <?php echo $i; ?> ? 'rotate-180' : ''"></i>
            </button>
            <div
                x-show="openFaq === <?php echo $i; ?>"
                x-cloak
                x-collapse
                class="px-6 pb-5"
            >
                <p class="text-body font-body text-sm leading-relaxed border-t border-border pt-4"><?php echo esc_html($faq['answer']); ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
