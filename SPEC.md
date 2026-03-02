# SPEC.md — Dental Office Website (Job #856)

## Job Summary
Professional website for a dental office in Dallas, TX. 8-10 pages covering services, team, patient resources, and contact. Booking system integration via external URL link (the client already has a third-party booking system). Clean, trustworthy, modern — not clinical or sterile.

## End User
Patients looking for a dentist in Dallas. They're comparing practices, checking services, reading about the team, and booking appointments. They need to feel trust quickly — this is someone putting instruments in their mouth. The site should feel like a practice that's been there 15 years and just modernized their web presence.

## Business Name
**Prestige Dental Dallas** — "Your Smile, Our Craft"

## Tech Stack
- WordPress 6.9 (custom theme — no page builders)
- Tailwind CSS (CDN)
- Alpine.js for interactivity (mobile menu, accordions, testimonial slider)
- No GSAP — keep it fast and simple
- No Livewire, no React

---

## Features

### 1. Authentication
- WordPress admin: `admin` / `Prestige!Demo2026`
- Admin dashboard accessible at `/wp-admin`
- Front-end is fully public (no login required for visitors)

### 2. Homepage (`/`)
- Hero section: large background image with overlay, practice name, tagline, "Book Appointment" CTA button (links to external booking URL)
- Services overview: 6 service cards in a grid (General, Cosmetic, Restorative, Emergency, Invisalign, Implants) — each links to its service page
- "Why Choose Us" section: 3-4 trust points with icons (Experienced Team, Modern Technology, Gentle Care, Flexible Scheduling)
- Testimonials section: 3 rotating patient testimonials with names, star ratings
- Team preview: 3 dentist/staff headshots with names and titles, "Meet the Team" link
- CTA banner: "Ready to smile with confidence? Book your appointment today."
- Dallas location section with embedded Google Maps placeholder (static map image)

### 3. About Page (`/about`)
- Practice story: established in 2009, grown to 4 providers
- Mission and values
- Office tour section: 3-4 interior photos in a grid
- "Our Approach" section: patient-first philosophy, modern technology, comfort-focused

### 4. Meet the Team (`/team`)
- Grid of team members: photo, name, title, short bio
- 4 providers: Lead Dentist (DDS), Associate Dentist, Dental Hygienist, Office Manager
- Each card links to a detailed bio section (anchor scroll or expanded view)
- Credentials, education, specializations listed

### 5. Services Pages (6 pages)
Each service page follows the same template:
- Hero banner with service name and photo
- Description: what the service is, who it's for, what to expect
- Benefits list (3-4 bullet points)
- "Common Questions" accordion (2-3 FAQs per service)
- CTA: "Schedule a Consultation" button → external booking URL

**Service pages:**
- `/services/general-dentistry` — Cleanings, exams, X-rays, fillings, preventive care
- `/services/cosmetic-dentistry` — Teeth whitening, veneers, bonding, smile makeover
- `/services/restorative-dentistry` — Crowns, bridges, dentures, root canals
- `/services/emergency-dental` — Same-day appointments, trauma, severe pain
- `/services/invisalign` — Clear aligner treatment, teen and adult options
- `/services/dental-implants` — Single tooth, full arch, implant-supported dentures

### 6. Patient Resources (`/patient-resources`)
- New Patient Information section: what to bring, what to expect on first visit
- Insurance & Financing section: accepted insurance providers list (Delta Dental, Cigna, Aetna, MetLife, United Healthcare, BlueCross), financing options (CareCredit mention)
- Patient Forms: "Download Forms" buttons (placeholder PDFs or text-only)
- FAQs accordion: 6-8 general practice questions

### 7. Contact Page (`/contact`)
- Contact form: name, email, phone, message, service interest (dropdown)
- Form submits to WordPress (stored as contact form entry, no email send in demo)
- Practice info: address, phone, email, hours
- Hours: Mon-Thu 8am-5pm, Fri 8am-2pm, Sat by appointment
- Address: 4521 Cedar Springs Rd, Suite 200, Dallas, TX 75219
- Phone: (214) 555-0187
- Static Google Maps image showing Dallas location
- "Book Appointment" CTA button → external booking URL

### 8. Navigation & Layout
- **Sticky header**: Logo (left), nav items (center), "Book Appointment" button (right, orange accent)
- **Nav items**: Home, About, Services (dropdown with 6 sub-pages), Team, Patient Resources, Contact
- **Mobile**: Hamburger menu with full-screen overlay, "Book Appointment" prominent
- **Footer**: 4 columns — About (brief + logo), Quick Links, Services, Contact Info + Hours
- **Booking button**: Every page has at least one "Book Appointment" CTA that links to `https://booking.example.com` (placeholder external URL)

### 9. Testimonials
- 6 patient testimonials with names, star ratings (all 5 stars), and short quotes
- Displayed in rotating carousel on homepage
- Full testimonials page or section on About page
- Realistic quotes mentioning specific services, staff names, comfort level

---

## Pages & Routes

| Route | Page |
|-------|------|
| `/` | Homepage |
| `/about` | About the Practice |
| `/team` | Meet the Team |
| `/services/general-dentistry` | General Dentistry |
| `/services/cosmetic-dentistry` | Cosmetic Dentistry |
| `/services/restorative-dentistry` | Restorative Dentistry |
| `/services/emergency-dental` | Emergency Dental Care |
| `/services/invisalign` | Invisalign |
| `/services/dental-implants` | Dental Implants |
| `/patient-resources` | Patient Resources & Insurance |
| `/contact` | Contact & Location |

**Total: 11 pages** (homepage + about + team + 6 services + patient resources + contact)

---

## Design

### Typography
- **Headings**: Lato (600, 700) — clean, warm, approachable
- **Body**: Merriweather (400, 500) — serif readability, trustworthy, not cold
- **CDN**: `<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Merriweather:wght@400;500;700&display=swap" rel="stylesheet">`

### Color Palette
| Role | Hex | Usage |
|------|-----|-------|
| Primary | `#1159AF` | Headers, links, buttons, trust blue |
| Primary Hover | `#0D4785` | Button hover states |
| Primary Light | `#EBF4FF` | Selected states, light backgrounds |
| Secondary | `#13612E` | Accents, health/calm green, borders |
| Secondary Light | `#E8F5EC` | Success states, green badges |
| Accent | `#F7630C` | "Book Appointment" CTA, warm orange |
| Accent Hover | `#D9520A` | CTA hover state |
| Background | `#FFFFFF` | Primary background |
| Background Alt | `#F5F5F5` | Alternating sections, card backgrounds |
| Text Primary | `#1A1A1A` | Headings, body text |
| Text Secondary | `#6B7280` | Labels, metadata, muted text |
| Text Muted | `#9CA3AF` | Placeholders, timestamps |
| Border | `#E5E7EB` | Dividers, card borders |

### Layout
- **Full-width** — no sidebar, dentist websites are content-forward
- **Sticky header** (white bg, subtle shadow on scroll): Logo + Nav + Book CTA
- **Sections alternate**: white bg → light gray bg → white bg for visual rhythm
- **Cards**: white with subtle border and shadow, rounded corners
- **Generous whitespace** — dental sites need breathing room to feel clean

### Photos
| # | Description | URL |
|---|-------------|-----|
| 1 | Modern dental office | `https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=1200&q=80` |
| 2 | Dental treatment room with skylight | `https://images.unsplash.com/photo-1643916800611-1302e8d27c38?w=1200&q=80` |
| 3 | Dental treatment room with desk | `https://images.unsplash.com/photo-1704455306251-b4634215d98f?w=1200&q=80` |
| 4 | Dentist examining patient | `https://images.unsplash.com/photo-1758205308181-d52b41e00cef?w=1200&q=80` |
| 5 | Man getting teeth checked | `https://images.unsplash.com/photo-1631596577204-53ad0d6e6978?w=1200&q=80` |
| 6 | Woman dentist with mirror | `https://images.unsplash.com/photo-1565090567208-c8038cfcf6cd?w=1200&q=80` |
| 7 | Woman in blue scrubs smiling | `https://images.unsplash.com/photo-1770134223774-13b735e29201?w=1200&q=80` |
| 8 | Dallas skyline reflected in river | `https://images.unsplash.com/photo-1631660975301-b2b65e80c98a?w=1200&q=80` |
| 9 | Dallas skyline sunset | `https://plus.unsplash.com/premium_photo-1694475113251-064c85cc8d64?w=1200&q=80` |
| 10 | Patient in dental chair smiling | `https://images.unsplash.com/photo-1681939283065-011297ba26eb?w=1200&q=80` |
| 11 | Dental professionals working | `https://images.unsplash.com/photo-1588776814546-daab30f310ce?w=1200&q=80` |
| 12 | Modern waiting room | `https://images.unsplash.com/photo-1762625570087-6d98fca29531?w=1200&q=80` |

Use photo #8 or #9 as a subtle background for the About page Dallas section. Use #1, #2, #3 for office tour. Use #4, #5, #6 for service pages. Use #7, #11 for team page. Use #10, #12 for homepage hero and patient sections.

---

## Seed Data

### Team Members
- **Dr. Robert Chen, DDS** — Lead Dentist, UT Health San Antonio School of Dentistry, 15 years experience, general & cosmetic focus
- **Dr. Amara Okonkwo, DMD** — Associate Dentist, Baylor College of Dentistry, 8 years experience, restorative & implant specialist
- **Lisa Martinez, RDH** — Lead Dental Hygienist, 12 years experience, certified in laser therapy
- **Jennifer Park** — Office Manager, 10 years in dental practice management, insurance & scheduling expert

### Testimonials (6)
1. "Dr. Chen and his team made me feel completely at ease. I've always been nervous about the dentist, but Prestige Dental changed that. My veneers look incredible." — **Sarah M., Highland Park**
2. "The best dental experience I've ever had. Professional, gentle, and they always run on time. My whole family comes here." — **James T., Uptown Dallas**
3. "I came in for an emergency toothache on a Friday afternoon and they saw me right away. Dr. Okonkwo was amazing — explained everything and had me pain-free in an hour." — **Maria G., Oak Lawn**
4. "Got my Invisalign through Prestige Dental and couldn't be happier with the results. Lisa checked in on my progress every visit. Highly recommend." — **David K., Knox-Henderson**
5. "After years of avoiding the dentist, I finally found a practice where I feel comfortable. The office is beautiful and the staff is incredibly kind." — **Rachel W., Lakewood**
6. "Dr. Chen did my dental implant and it looks and feels completely natural. The whole process was smoother than I expected. Five stars across the board." — **Michael B., Park Cities**

### Services Content
Pre-write full content for each of the 6 service pages:
- 2-3 paragraphs describing the service in patient-friendly language
- 3-4 key benefits
- 2-3 FAQ items per service
- Zero medical jargon without explanation

### Insurance Providers
Delta Dental, Cigna, Aetna, MetLife, United Healthcare, BlueCross BlueShield, Guardian, Humana

---

## WordPress Implementation Notes

### Theme Structure
```
dallassmiles/
  wp-content/themes/prestige-dental/
    style.css (theme header)
    functions.php (enqueue CDN resources, register menus, theme supports)
    header.php (sticky nav with booking CTA)
    footer.php (4-column footer)
    front-page.php (homepage)
    page-about.php
    page-team.php
    page-contact.php
    page-patient-resources.php
    page-services-general.php
    page-services-cosmetic.php
    page-services-restorative.php
    page-services-emergency.php
    page-services-invisalign.php
    page-services-implants.php
    template-parts/
      hero.php
      service-card.php
      testimonial.php
      team-member.php
      faq-accordion.php
      cta-banner.php
```

### WP-CLI Commands
All WP-CLI commands must use this prefix (PHP 8.5 compatibility):
```bash
php -d memory_limit=512M -d error_reporting=0 $(which wp) [command] --allow-root 2>/dev/null
```

### Key WordPress Setup
- Set front page to static (Homepage)
- Permalink structure: `/%postname%/`
- Create all pages via WP-CLI
- Register primary menu + footer menu
- Contact form: use a simple custom form handler (store in custom post type or options) — no plugin dependency
- Services dropdown in nav via WordPress menu system

### External Booking Integration
All "Book Appointment" buttons link to: `https://booking.example.com`
This simulates the third-party booking system integration. The URL is a placeholder — the client would replace it with their actual booking portal (RevenueWell, NexHealth, etc.).

---

## What Makes This Demo Win
1. **It looks like their actual practice website.** Not a template. Not a generic "dental" theme. Specific to Dallas, specific to their services.
2. **Every page has real content.** Service descriptions a patient would actually read. Team bios that feel real. Testimonials with Dallas neighborhoods.
3. **Booking integration is exactly what they asked for.** External URL link, prominent CTA on every page. Simple, correct, no over-engineering.
4. **8-10 pages of substance.** Not filler pages. Each one serves the patient journey: discover → trust → book.
5. **Mobile-first.** Dallas patients are Googling "dentist near me" on their phones. The site works perfectly at 375px.
6. **WordPress — they can update it themselves.** Clean custom theme, no page builder lock-in. Content editable via wp-admin.
