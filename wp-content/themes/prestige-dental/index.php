<?php get_header(); ?>

<section class="bg-white py-20">
    <div class="max-w-3xl mx-auto px-6">
        <?php if (have_posts()): while (have_posts()): the_post(); ?>
            <article>
                <h1 class="font-heading font-bold text-3xl text-heading mb-6"><?php the_title(); ?></h1>
                <div class="text-body font-body leading-relaxed prose prose-lg">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; else: ?>
            <h1 class="font-heading font-bold text-3xl text-heading mb-4">Page Not Found</h1>
            <p class="text-body font-body">The page you are looking for could not be found.</p>
            <a href="<?php echo home_url('/'); ?>" class="inline-flex items-center gap-2 mt-6 text-primary font-heading font-semibold hover:text-primary-hover transition-colors duration-200">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Home
            </a>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
