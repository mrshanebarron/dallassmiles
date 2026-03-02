<?php get_header(); ?>

<section class="bg-white py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h1 class="font-heading font-bold text-3xl text-heading mb-6"><?php the_title(); ?></h1>
        <div class="text-body font-body leading-relaxed">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
