<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased'); ?> x-data="{ mobileOpen: false, servicesOpen: false }">

<!-- ── Top Info Bar ────────────────────────────────────────── -->
<div class="bg-primary text-white text-sm hidden md:block">
    <div class="max-w-7xl mx-auto px-6 py-2 flex justify-between items-center">
        <div class="flex items-center gap-6">
            <span class="flex items-center gap-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                4521 Cedar Springs Rd, Suite 200, Dallas, TX 75219
            </span>
            <span class="flex items-center gap-1.5">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                Mon-Thu 8am-5pm | Fri 8am-2pm
            </span>
        </div>
        <a href="tel:+12145550187" class="flex items-center gap-1.5 hover:text-accent transition-colors duration-200">
            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
            (214) 555-0187
        </a>
    </div>
</div>

<!-- ── Sticky Header ──────────────────────────────────────── -->
<header
    x-data="{ scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
    :class="scrolled ? 'shadow-lg' : 'shadow-sm'"
    class="bg-white sticky top-0 z-50 transition-shadow duration-300 border-b border-border"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="<?php echo home_url('/'); ?>" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center group-hover:bg-primary-hover transition-colors duration-200">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8 2 6 5 6 8c0 2 1 3 2 4s2 3 2 5h4c0-2 1-4 2-5s2-2 2-4c0-3-2-6-6-6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19h6M10 22h4"/>
                    </svg>
                </div>
                <div>
                    <span class="font-heading font-bold text-lg text-heading leading-tight block">Prestige Dental</span>
                    <span class="text-xs text-muted font-heading tracking-wide">DALLAS</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-1 font-heading text-sm font-semibold">
                <a href="<?php echo home_url('/'); ?>"
                   class="px-3 py-2 rounded-md transition-colors duration-200 <?php echo is_front_page() ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>">
                    Home
                </a>
                <a href="<?php echo home_url('/about/'); ?>"
                   class="px-3 py-2 rounded-md transition-colors duration-200 <?php echo is_page('about') ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>">
                    About
                </a>

                <!-- Services Dropdown -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        class="px-3 py-2 rounded-md transition-colors duration-200 flex items-center gap-1 <?php echo (is_page() && ($post->post_parent && get_post($post->post_parent)->post_name === 'services')) ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>"
                        @click="open = !open"
                    >
                        Services
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="absolute top-full left-0 mt-1 w-64 bg-white rounded-xl shadow-xl border border-border py-2 z-50"
                    >
                        <a href="<?php echo home_url('/services/general-dentistry/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="shield-check" class="w-4 h-4 text-secondary"></i>
                            General Dentistry
                        </a>
                        <a href="<?php echo home_url('/services/cosmetic-dentistry/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="sparkles" class="w-4 h-4 text-secondary"></i>
                            Cosmetic Dentistry
                        </a>
                        <a href="<?php echo home_url('/services/restorative-dentistry/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="puzzle" class="w-4 h-4 text-secondary"></i>
                            Restorative Dentistry
                        </a>
                        <a href="<?php echo home_url('/services/emergency-dental/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="siren" class="w-4 h-4 text-secondary"></i>
                            Emergency Dental
                        </a>
                        <a href="<?php echo home_url('/services/invisalign/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="smile" class="w-4 h-4 text-secondary"></i>
                            Invisalign
                        </a>
                        <a href="<?php echo home_url('/services/dental-implants/'); ?>" class="flex items-center gap-3 px-4 py-2.5 text-sm text-heading hover:bg-primary-light hover:text-primary transition-colors duration-200">
                            <i data-lucide="pin" class="w-4 h-4 text-secondary"></i>
                            Dental Implants
                        </a>
                    </div>
                </div>

                <a href="<?php echo home_url('/team/'); ?>"
                   class="px-3 py-2 rounded-md transition-colors duration-200 <?php echo is_page('team') ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>">
                    Team
                </a>
                <a href="<?php echo home_url('/patient-resources/'); ?>"
                   class="px-3 py-2 rounded-md transition-colors duration-200 <?php echo is_page('patient-resources') ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>">
                    Patient Resources
                </a>
                <a href="<?php echo home_url('/contact/'); ?>"
                   class="px-3 py-2 rounded-md transition-colors duration-200 <?php echo is_page('contact') ? 'text-primary bg-primary-light' : 'text-heading hover:text-primary hover:bg-primary-light'; ?>">
                    Contact
                </a>
            </nav>

            <!-- Book CTA + Mobile Toggle -->
            <div class="flex items-center gap-3">
                <a href="<?php echo prestige_booking_url(); ?>"
                   class="hidden sm:inline-flex items-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i>
                    Book Appointment
                </a>
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden p-2 rounded-md text-heading hover:bg-surface-alt transition-colors duration-200"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle navigation menu"
                >
                    <i x-show="!mobileOpen" data-lucide="menu" class="w-6 h-6"></i>
                    <i x-show="mobileOpen" x-cloak data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="lg:hidden fixed inset-0 top-20 bg-white z-40 overflow-y-auto"
    >
        <nav class="max-w-lg mx-auto px-6 py-8 font-heading">
            <a href="<?php echo home_url('/'); ?>" class="block py-3 text-lg font-semibold text-heading border-b border-border hover:text-primary transition-colors duration-200">Home</a>
            <a href="<?php echo home_url('/about/'); ?>" class="block py-3 text-lg font-semibold text-heading border-b border-border hover:text-primary transition-colors duration-200">About</a>

            <!-- Mobile Services Accordion -->
            <div x-data="{ servOpen: false }" class="border-b border-border">
                <button @click="servOpen = !servOpen" class="flex items-center justify-between w-full py-3 text-lg font-semibold text-heading hover:text-primary transition-colors duration-200">
                    Services
                    <i data-lucide="chevron-down" class="w-5 h-5 transition-transform duration-200" :class="servOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="servOpen" x-cloak x-collapse class="pl-4 pb-2 space-y-1">
                    <a href="<?php echo home_url('/services/general-dentistry/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">General Dentistry</a>
                    <a href="<?php echo home_url('/services/cosmetic-dentistry/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">Cosmetic Dentistry</a>
                    <a href="<?php echo home_url('/services/restorative-dentistry/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">Restorative Dentistry</a>
                    <a href="<?php echo home_url('/services/emergency-dental/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">Emergency Dental</a>
                    <a href="<?php echo home_url('/services/invisalign/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">Invisalign</a>
                    <a href="<?php echo home_url('/services/dental-implants/'); ?>" class="block py-2 text-base text-muted hover:text-primary transition-colors duration-200">Dental Implants</a>
                </div>
            </div>

            <a href="<?php echo home_url('/team/'); ?>" class="block py-3 text-lg font-semibold text-heading border-b border-border hover:text-primary transition-colors duration-200">Team</a>
            <a href="<?php echo home_url('/patient-resources/'); ?>" class="block py-3 text-lg font-semibold text-heading border-b border-border hover:text-primary transition-colors duration-200">Patient Resources</a>
            <a href="<?php echo home_url('/contact/'); ?>" class="block py-3 text-lg font-semibold text-heading border-b border-border hover:text-primary transition-colors duration-200">Contact</a>

            <div class="mt-8 space-y-4">
                <a href="<?php echo prestige_booking_url(); ?>"
                   class="flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white font-heading font-bold text-lg px-6 py-3.5 rounded-lg transition-colors duration-200 shadow-md w-full">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    Book Appointment
                </a>
                <a href="tel:+12145550187"
                   class="flex items-center justify-center gap-2 border-2 border-primary text-primary font-heading font-bold text-lg px-6 py-3 rounded-lg hover:bg-primary-light transition-colors duration-200 w-full">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    (214) 555-0187
                </a>
            </div>
        </nav>
    </div>
</header>

<main>
