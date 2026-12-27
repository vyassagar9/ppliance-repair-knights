<?php
require_once __DIR__ . '/config.php';
$base_url = defined('BASE_URL') ? BASE_URL : './';
$page_title = 'Contact Us | Appliance Repair Knights';
$page_description = 'Need urgent appliance repair? Contact Appliance Repair Knights at 905-717-8905. Available daily from 8:00 AM – 8:00 PM across GTA, Kitchener, Hamilton & Oshawa.';
$page_keywords = 'appliance repair knights contact, appliance repair phone number';
$canonical_url = 'https://www.appliancerepairknights.com/contact';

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
        "image": "https://www.appliancerepairknights.com/img/appliance-repair-banner.webp",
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
        "openingHoursSpecification": [
          {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
              "Monday",
              "Tuesday",
              "Wednesday",
              "Thursday",
              "Friday",
              "Saturday",
              "Sunday"
            ],
            "opens": "08:00",
            "closes": "20:00"
          }
        ],
        "aggregateRating": {
          "@type": "AggregateRating",
          "ratingValue": "{$gmb_rating}",
          "reviewCount": "{$gmb_reviews}"
        }
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://www.appliancerepairknights.com/contact#breadcrumb",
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
            "name": "Contact Us",
            "item": "https://www.appliancerepairknights.com/contact"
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
$base_url = './';
$current_page = 'contact';
include 'header.php'; 
?>

  <!-- BREADCRUMBS -->
  <nav class="bg-white border-b border-bordercolor">
    <div class="max-w-7xl mx-auto px-4 py-3 text-xs font-semibold flex items-center gap-2">
      <a href="./" class="text-secondary hover:text-accent transition-colors">Home</a>
      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <span class="text-primary font-bold">Contact</span>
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
          <span class="text-xs font-black tracking-wider uppercase text-brandDarkBlue">Same-Day Dispatch &bull; <span class="text-brandOrange">Get in Touch</span></span>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-black tracking-tight leading-[1.18] text-slate-900">
          Get in Touch With <span class="text-brandBlue">Appliance Repair Knights</span>
        </h1>
        <p class="text-[14px] sm:text-base text-slate-700 max-w-2xl mx-auto leading-relaxed font-normal">
          Talk to a real dispatcher right now, or drop us an inquiry online. We're here to get your appliances back to working order fast.
        </p>
      </div>
    </section>

    <!-- CONTACT DETAILS & FORM -->
    <section class="py-16 max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-12">
      
      <!-- Contact Info Left -->
      <div class="lg:col-span-5 space-y-8">
        <h2 class="text-2xl font-heading font-bold text-primary">Direct Contact</h2>
        
        <div class="space-y-6">
          <div class="flex items-start gap-4">
            <div class="bg-accent/15 p-3 rounded-lg text-accent mt-1">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            </div>
            <div>
              <span class="text-xs uppercase tracking-wider text-slate-400 font-bold block">Phone Dispatch</span>
              <a href="tel:9057178905" class="gtm-web-call text-xl font-bold text-primary hover:text-accent transition-colors block">905-717-8905</a>
              <a href="tel:4374228905" class="gtm-web-call text-lg font-bold text-primary hover:text-accent transition-colors block mt-0.5">437-422-8905</a>
              <span class="text-xs text-slate-500 block mt-1">Monday – Sunday: 8:00 AM – 8:00 PM</span>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="bg-accent/15 p-3 rounded-lg text-accent mt-1">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
              <span class="text-xs uppercase tracking-wider text-slate-400 font-bold block">Email Inquiry</span>
              <a href="mailto:info@appliancerepairknights.com" class="text-sm font-semibold text-secondary hover:text-accent block transition-colors">info@appliancerepairknights.com</a>
              <a href="mailto:appliancerepairknights@gmail.com" class="text-sm font-semibold text-secondary hover:text-accent block transition-colors">appliancerepairknights@gmail.com</a>
            </div>
          </div>

          <div class="flex items-start gap-4">
            <div class="bg-accent/15 p-3 rounded-lg text-accent mt-1">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
              <span class="text-xs uppercase tracking-wider text-slate-400 font-bold block">Service Hours</span>
              <span class="text-sm font-semibold text-secondary block">Monday – Sunday: 8:00 AM – 8:00 PM</span>
              <span class="text-xs text-slate-500">Available daily for prompt dispatch and same-day diagnostics.</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Online Inquiry Form Right -->
      <div class="lg:col-span-7">
        <?php include __DIR__ . '/forms/contact-form.php'; ?>
      </div>

    </section>

    <!-- APPLIANCE REPAIR DISPATCH & SUPPORT SECTION -->
    <section class="py-16 bg-slate-900 text-white border-t border-bordercolor" id="dispatch-support-section">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-12 space-y-3">
          <span class="inline-flex items-center gap-2 bg-brandOrange/10 border border-brandOrange/30 text-brandOrange text-xs font-extrabold uppercase tracking-widest px-3.5 py-1 rounded-full">
            🛠️ Same-Day In-Home Service
          </span>
          <h2 class="text-3xl font-heading font-extrabold text-white">
            Expert Repair For <span class="text-brandOrange">All Major Appliances</span>
          </h2>
          <p class="text-slate-400 text-sm md:text-base">
            Prompt diagnostics and certified repairs for refrigerators, washers, dryers, dishwashers, and stoves across the Greater Toronto Area &amp; Southern Ontario.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
          
          <!-- Left: Dispatch Support Card -->
          <div class="lg:col-span-5 bg-slate-950 text-white p-8 rounded-2xl shadow-xl flex flex-col justify-between border border-slate-800 space-y-6">
            <div class="space-y-4">
              <div class="flex items-center gap-3">
                <img src="img/Appliance_Repair_Knights_Logo-white.avif" alt="Appliance Repair Knights Logo" width="723" height="345" loading="lazy" decoding="async" class="h-12 w-auto object-contain">
                <div>
                  <h3 class="text-xl font-extrabold text-white">Appliance Repair Knights Ltd.</h3>
                  <p class="text-xs text-amber-400 font-semibold">★ 5.0 Rated Local Appliance Technicians</p>
                </div>
              </div>

              <hr class="border-slate-800">

              <div class="space-y-3.5 text-xs sm:text-sm text-slate-300">
                <div class="flex items-start gap-3">
                  <svg class="w-5 h-5 text-brandOrange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                  <div>
                    <strong class="text-white block">Email Support:</strong>
                    <a href="mailto:info@appliancerepairknights.com" class="text-slate-300 hover:text-white transition-colors">info@appliancerepairknights.com</a>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 text-brandOrange flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                  <div>
                    <strong class="text-white block">Dispatch Phone:</strong>
                    <a href="tel:9057178905" class="gtm-web-call text-brandOrange font-bold text-base hover:underline block">905-717-8905</a>
                    <a href="tel:4374228905" class="gtm-web-call text-brandOrange font-bold text-base hover:underline block mt-0.5">437-422-8905</a>
                  </div>
                </div>

                <div class="flex items-start gap-3">
                  <svg class="w-5 h-5 text-brandOrange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                  <div>
                    <strong class="text-white block">Operating Hours:</strong>
                    <span>Available Daily: 8:00 AM – 8:00 PM</span>
                  </div>
                </div>
              </div>
            </div>

            <a href="schedule" class="w-full bg-brandOrange hover:bg-orange-600 text-white font-bold text-xs py-3 px-4 rounded-xl text-center flex items-center justify-center gap-2 transition-all shadow-md">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
              Schedule Repair Online
            </a>
          </div>

          <!-- Right: Appliance Showcase Image -->
          <div class="lg:col-span-7 bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 shadow-xl min-h-[380px] relative group">
            <img 
              src="img/appliance-repair-tips-toronto-gta.webp" 
              alt="Appliance Repair Knights - Refrigerator, Washer, Dryer, Dishwasher and Oven Repair across the Greater Toronto Area" 
              width="1024" 
              height="682" 
              loading="lazy" 
              decoding="async" 
              class="w-full h-full object-cover object-center min-h-[380px] group-hover:scale-[1.02] transition-transform duration-500">
          </div>

        </div>
      </div>
    </section>

  </main>

<?php 
$base_url = './';
include 'footer.php'; 
?>
