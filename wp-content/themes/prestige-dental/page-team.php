<?php get_header(); ?>

<!-- ── Hero ────────────────────────────────────────────────── -->
<?php get_template_part('template-parts/hero', null, array(
    'title'    => 'Meet the Team',
    'subtitle' => 'Skilled, caring professionals who make Prestige Dental feel like home.',
    'image'    => '<?php echo get_template_directory_uri(); ?>/images/dental-team-group.jpg',
)); ?>

<!-- ── Team Grid ───────────────────────────────────────────── -->
<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="inline-block font-heading text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Providers</span>
            <h2 class="font-heading font-bold text-3xl md:text-4xl text-heading mb-4">The People Behind Your Smile</h2>
            <p class="text-muted font-body max-w-2xl mx-auto">Every member of our team is committed to making your dental experience comfortable, efficient, and genuinely caring.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <?php
            $team = array(
                array(
                    'name'        => 'Dr. Robert Chen, DDS',
                    'title'       => 'Lead Dentist & Founder',
                    'bio'         => 'Dr. Chen founded Prestige Dental in 2009 with a mission to bring exceptional, patient-centered care to the Dallas community. With fifteen years of clinical experience, he specializes in general and cosmetic dentistry, with particular expertise in veneers, smile makeovers, and dental implants. Patients consistently mention his calm demeanor, thorough explanations, and genuine commitment to their comfort.',
                    'education'   => 'UT Health San Antonio School of Dentistry',
                    'experience'  => '15 years of clinical practice',
                    'specialties' => 'General & Cosmetic Dentistry, Veneers, Implants',
                    'image'       => '<?php echo get_template_directory_uri(); ?>/images/dental-doctor-1.jpg',
                ),
                array(
                    'name'        => 'Dr. Amara Okonkwo, DMD',
                    'title'       => 'Associate Dentist',
                    'bio'         => 'Dr. Okonkwo joined Prestige Dental in 2018 and quickly became a patient favorite. Trained at Baylor College of Dentistry, she brings eight years of expertise in restorative dentistry and dental implants. She is known for her steady hands, warm personality, and ability to put even the most anxious patients at ease. She stays current with the latest advances in implant technology and minimally invasive techniques.',
                    'education'   => 'Baylor College of Dentistry',
                    'experience'  => '8 years specializing in restorative care',
                    'specialties' => 'Restorative Dentistry, Implants, Emergency Care',
                    'image'       => '<?php echo get_template_directory_uri(); ?>/images/dental-restorative.jpg',
                ),
                array(
                    'name'        => 'Lisa Martinez, RDH',
                    'title'       => 'Lead Dental Hygienist',
                    'bio'         => 'Lisa has been with Prestige Dental for over a decade, and many patients schedule their cleanings specifically with her. With twelve years of experience and certification in laser therapy, she provides thorough yet gentle cleanings while educating patients on maintaining their best oral health at home. Her friendly, approachable style makes routine visits something patients actually look forward to.',
                    'education'   => 'Certified in Laser Periodontal Therapy',
                    'experience'  => '12 years in dental hygiene',
                    'specialties' => 'Preventive Care, Laser Therapy, Patient Education',
                    'image'       => '<?php echo get_template_directory_uri(); ?>/images/dental-doctor-2.jpg',
                ),
                array(
                    'name'        => 'Jennifer Park',
                    'title'       => 'Office Manager',
                    'bio'         => 'Jennifer keeps Prestige Dental running smoothly behind the scenes. With ten years of dental practice management experience, she handles scheduling, insurance verification, treatment plan coordination, and patient billing. She is often the first voice you hear when you call and the person who ensures your visit goes seamlessly from check-in to checkout. Patients appreciate her patience in navigating insurance questions and finding flexible payment solutions.',
                    'education'   => 'Dental Practice Management Certification',
                    'experience'  => '10 years in dental administration',
                    'specialties' => 'Insurance & Billing, Scheduling, Patient Relations',
                    'image'       => '<?php echo get_template_directory_uri(); ?>/images/dental-team-group.jpg',
                ),
            );
            foreach ($team as $member) {
                get_template_part('template-parts/team-member', null, $member);
            }
            ?>
        </div>
    </div>
</section>

<!-- ── Join Our Team ───────────────────────────────────────── -->
<section class="bg-surface-alt py-16">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="font-heading font-bold text-2xl text-heading mb-4">Interested in Joining Our Team?</h2>
        <p class="text-body font-body leading-relaxed mb-6">We are always looking for talented, compassionate dental professionals who share our commitment to patient care. If that sounds like you, we would love to hear from you.</p>
        <a href="<?php echo home_url('/contact/'); ?>"
           class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white font-heading font-bold px-7 py-3 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
            <i data-lucide="mail" class="w-5 h-5"></i>
            Get in Touch
        </a>
    </div>
</section>

<?php get_footer(); ?>
