<?php
require_once __DIR__ . '/config.php';
$base_url = defined('BASE_URL') ? BASE_URL : './';
$page_title = 'About Appliance Repair Knights | Trusted Local Technicians';
$page_description = 'Learn about Appliance Repair Knights. Over 10+ years serving GTA with certified technicians, upfront pricing, and repair with warranty.';
$page_keywords = 'about appliance repair knights, appliance repair technicians GTA';
$canonical_url = 'https://www.appliancerepairknights.com/about';
$og_image = 'https://www.appliancerepairknights.com/img/appliance-repair-knight-at-work.webp';

$gmb_rating = GMB_RATING_VALUE;
$gmb_reviews = GMB_REVIEW_COUNT;

$custom_head_schema = <<<HTML
  <!-- UNIFIED JSON-LD SCHEMA (@graph: LocalBusiness + BreadcrumbList) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": ["LocalBusiness", "HomeAndConstructionBusiness"],
        "@id": "https://www.appliancerepairknights.com/#organization",
        "name": "Appliance Repair Knights Ltd.",
        "url": "https://www.appliancerepairknights.com/",
        "logo": "https://www.appliancerepairknights.com/img/logo.webp",
        "image": "https://www.appliancerepairknights.com/img/appliance-repair-knight-at-work.webp",
        "telephone": "905-717-8905",
        "email": "info@appliancerepairknights.com",
        "priceRange": "$$",
        "hasMap": "https://www.google.com/maps/place/Appliance+Repair+Knights+Ltd./@43.7836619,-79.5314951,9z/data=!3m1!4b1!4m6!3m5!1s0xe5ee0ed024e04c1:0x1cd11e5ae2d44b97!8m2!3d43.7836619!4d-79.5314952!16s%2Fg%2F11z82qh059",
        "sameAs": [
          "https://www.facebook.com/Appliancerepairknights",
          "https://www.instagram.com/appliancerepairknights/",
          "https://www.tiktok.com/@appliance.service1",
          "https://www.google.com/maps/place/Appliance+Repair+Knights+Ltd./@43.7836619,-79.5314951,9z/data=!3m1!4b1!4m6!3m5!1s0xe5ee0ed024e04c1:0x1cd11e5ae2d44b97!8m2!3d43.7836619!4d-79.5314952!16s%2Fg%2F11z82qh059"
        ],
        "knowsAbout": [
          "Refrigerator Repair",
          "Washing Machine Repair",
          "Dryer Repair",
          "Dishwasher Repair",
          "Stove and Oven Repair",
          "Microwave Repair"
        ],
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Toronto",
          "addressRegion": "ON",
          "addressCountry": "CA"
        },
        "geo": {
          "@type": "GeoCoordinates",
          "latitude": 43.6487,
          "longitude": -79.3817
        },
        "aggregateRating": {
          "@type": "AggregateRating",
          "ratingValue": "{$gmb_rating}",
          "reviewCount": "{$gmb_reviews}"
        }
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://www.appliancerepairknights.com/about#breadcrumb",
        "itemListElement": [
          {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://www.appliancerepairknights.com/"
          },
          {
            "@type": "ListItem",
            "position": 2,
            "name": "About Us",
            "item": "https://www.appliancerepairknights.com/about"
          }
        ]
      }
    ]
  }
  </script>
HTML;

include 'head.php';
?>

<body class="bg-lightbg text-secondary font-body min-h-screen flex flex-col">

<?php 
$base_url = defined('BASE_URL') ? BASE_URL : './';
$current_page = 'about';
include 'header.php'; 
?>

  <!-- BREADCRUMBS -->
  <nav class="bg-white border-b border-bordercolor">
    <div class="max-w-7xl mx-auto px-4 py-3 text-xs font-semibold flex items-center gap-2">
      <a href="./" class="text-secondary hover:text-accent transition-colors">Home</a>
      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <span class="text-primary font-bold">About Us</span>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    
    <!-- HERO SECTION -->
    <section class="border-b border-slate-200/80 py-16 md:py-24 relative overflow-hidden" style="background: linear-gradient(122deg, #ffffff 0%, #ffffff 34%, #f1f5fa 34%, #f1f5fa 100%);">
      <div class="max-w-4xl mx-auto px-4 text-center space-y-5 relative z-10">
        <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-gradient-to-r from-orange-50 via-amber-50/60 to-orange-50 border border-brandOrange/25 shadow-2xs w-fit mx-auto">
          <span class="relative flex h-2 w-2 flex-shrink-0">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brandOrange opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-brandOrange"></span>
          </span>
          <span class="text-xs font-black tracking-wider uppercase text-brandDarkBlue">Trusted Local Technicians &bull; <span class="text-brandOrange">Our Company</span></span>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-black tracking-tight leading-[1.18] text-slate-900">
          About <span class="text-brandBlue">Appliance Repair Knights</span>
        </h1>
        <p class="text-[14px] sm:text-base text-slate-700 max-w-2xl mx-auto leading-relaxed font-normal">
          We are dedicated to providing same-day appliance repair services across the Greater Toronto Area, Hamilton, Oshawa, and Kitchener-Waterloo.
        </p>
      </div>
    </section>

    <!-- STORY & MISSION -->
    <section class="py-16 max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6">
        <h2 class="text-2xl font-heading font-bold text-primary">Our Story & Mission</h2>
        <p class="text-slate-600 leading-relaxed text-sm md:text-base">
          Appliance Repair Knights was founded with a clear goal: to take the stress out of appliance breakdowns. A malfunctioning refrigerator or laundry unit is a major disruption, yet finding a trustworthy technician who arrives on time shouldn't be a challenge.
        </p>
        <p class="text-slate-600 leading-relaxed text-sm">
          We built our team around core standards of quick dispatch, transparent pricing, and quality repairs. Our factory-certified technicians arrive in fully-stocked vans, allowing us to solve over 85% of repair requests on our first visit.
        </p>

        <!-- CTA Action Buttons after paragraphs -->
        <div class="pt-2 flex flex-wrap gap-4 items-center">
          <a href="schedule" class="bg-brandOrange hover:bg-orange-600 text-white font-bold px-6 py-3.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2 text-xs uppercase tracking-wider">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Book Online
          </a>
          <a href="tel:9057178905" class="gtm-web-call bg-primary hover:bg-brandDarkBlue text-white font-bold px-6 py-3.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2 text-xs uppercase tracking-wider">
            <svg class="w-4 h-4 text-accent" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
            Call 905-717-8905
          </a>
        </div>
      </div>
      <div class="h-64 md:h-96 bg-slate-200 rounded-xl overflow-hidden flex items-center justify-center border border-bordercolor shadow-md">
        <img src="<?php echo $base_url; ?>img/appliance-repair-knight-at-work.webp" alt="Appliance Repair Knight technician repairing oven appliance in the Greater Toronto Area" title="Appliance Repair Knight at Work - Expert Certified Technician" width="1536" height="1024" loading="lazy" decoding="async" class="object-cover w-full h-full" onerror="this.onerror=null; this.parentNode.innerHTML='<div class=\'text-slate-400 flex flex-col items-center\'><svg class=\'w-16 h-16 mb-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\' xmlns=\'http://www.w3.org/2000/svg\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\'></path></svg><span class=\'text-xs font-bold uppercase tracking-wider\'>Appliance Repair Knight at Work</span></div>';">
      </div>
    </section>

    <!-- VALUES SECTION -->
    <section class="bg-slate-50 border-y border-bordercolor py-16">
      <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-heading font-bold text-primary mb-12">Our Core Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          
          <div class="bg-white p-6 rounded-xl border border-bordercolor shadow-sm space-y-4">
            <div class="bg-accent/15 w-12 h-12 rounded-lg flex items-center justify-center text-accent mx-auto">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="font-heading font-bold text-lg text-primary">Responsive Speed</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
              We respond quickly to repair emergencies. Most of our service slots are dispatched and completed on the same day.
            </p>
          </div>

          <div class="bg-white p-6 rounded-xl border border-bordercolor shadow-sm space-y-4">
            <div class="bg-accent/15 w-12 h-12 rounded-lg flex items-center justify-center text-accent mx-auto">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="font-heading font-bold text-lg text-primary">Integrity First</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
              We diagnose and quote flat rates upfront. You approve the exact cost before our technicians start any repair.
            </p>
          </div>

          <div class="bg-white p-6 rounded-xl border border-bordercolor shadow-sm space-y-4">
            <div class="bg-accent/15 w-12 h-12 rounded-lg flex items-center justify-center text-accent mx-auto">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="font-heading font-bold text-lg text-primary">Quality Craftsmanship</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
              All repairs utilize genuine quality parts and are backed by our comprehensive written parts and labour warranty.
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- UNIFIED CUSTOMER REVIEWS -->
    <?php include __DIR__ . '/reviews-widget.php'; ?>

  </main>

<?php 
$base_url = defined('BASE_URL') ? BASE_URL : './';
include 'footer.php'; 
?>
