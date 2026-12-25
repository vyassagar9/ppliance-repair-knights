<?php
/**
 * Dedicated Location-Service Landing Page: Washing Machine Repair in Vaughan
 * Appliance Repair Knights Ltd.
 * URL: /locations/vaughan/washing-machine-repair
 */

require_once __DIR__ . '/../../config.php';

$base_url = '../../';
$current_page = 'locations';

$page_title = 'Washing Machine Repair Vaughan | Same-Day Washer Service';
$page_description = 'Same-day washing machine repair in Vaughan, Woodbridge & Maple. Certified techs fix leaks, spin & drain faults—fee waived w/ repair. Call 905-717-8905.';
$page_keywords = 'washing machine repair vaughan, washer repair vaughan, washing machine repair woodbridge, washer repair maple, front load washer repair vaughan, washing machine not draining vaughan, lg washer repair vaughan, samsung washer repair vaughan, whirlpool washer repair vaughan';
$canonical_url = 'https://www.appliancerepairknights.com/locations/vaughan/washing-machine-repair';
$robots_meta = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

$gmb_rating = defined('GMB_RATING_VALUE') ? GMB_RATING_VALUE : '5.0';
$gmb_reviews = defined('GMB_REVIEW_COUNT') ? GMB_REVIEW_COUNT : '21';

$custom_head_schema = <<<HTML
  <!-- UNIFIED DYNAMIC CITY-SERVICE SCHEMA (@graph: LocalBusiness + Service + BreadcrumbList + FAQPage) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": ["LocalBusiness", "HomeAndConstructionBusiness"],
        "@id": "https://www.appliancerepairknights.com/#organization",
        "name": "Appliance Repair Knights Ltd.",
        "image": "https://www.appliancerepairknights.com/img/washing-machine-repair-technician-toronto.webp",
        "url": "https://www.appliancerepairknights.com/",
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
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Vaughan",
          "addressRegion": "ON",
          "addressCountry": "CA"
        },
        "geo": {
          "@type": "GeoCoordinates",
          "latitude": 43.8361,
          "longitude": -79.4982
        },
        "aggregateRating": {
          "@type": "AggregateRating",
          "ratingValue": "{$gmb_rating}",
          "reviewCount": "{$gmb_reviews}"
        },
        "openingHoursSpecification": [
          {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            "opens": "08:00",
            "closes": "20:00"
          }
        ],
        "areaServed": [
          {
            "@type": "City",
            "name": "Vaughan",
            "containedInPlace": {
              "@type": "AdministrativeArea",
              "name": "York Region"
            }
          },
          { "@type": "Place", "name": "Woodbridge, ON" },
          { "@type": "Place", "name": "Maple, ON" },
          { "@type": "Place", "name": "Thornhill, ON" },
          { "@type": "Place", "name": "Kleinburg, ON" },
          { "@type": "Place", "name": "Vellore Village, ON" },
          { "@type": "Place", "name": "Patterson, ON" },
          { "@type": "Place", "name": "Vaughan Metropolitan Centre, ON" }
        ],
        "knowsAbout": [
          "Washing Machine Repair",
          "Front-Load Washer Diagnostics",
          "Top-Load Washer Repair",
          "Drain Pump Replacement",
          "Door Boot Gasket Replacement",
          "Washer Suspension & Bearing Repair",
          "Stacked Condo Washer Service"
        ]
      },
      {
        "@type": "Service",
        "@id": "{$canonical_url}#service",
        "name": "Washing Machine Repair in Vaughan",
        "serviceType": "Washing Machine Repair Service",
        "provider": {
          "@id": "https://www.appliancerepairknights.com/#organization"
        },
        "areaServed": {
          "@type": "City",
          "name": "Vaughan"
        },
        "description": "Same-day front-load, top-load, and stacked condo washing machine diagnostics and repair across Vaughan, Woodbridge, Maple, Thornhill, and Kleinburg by certified technicians from Appliance Repair Knights Ltd."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "{$canonical_url}#breadcrumb",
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
            "name": "Service Areas",
            "item": "https://www.appliancerepairknights.com/locations"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "Vaughan Appliance Repair",
            "item": "https://www.appliancerepairknights.com/locations/vaughan-appliance-repair"
          },
          {
            "@type": "ListItem",
            "position": 4,
            "name": "Washing Machine Repair Vaughan",
            "item": "{$canonical_url}"
          }
        ]
      },
      {
        "@type": "FAQPage",
        "@id": "{$canonical_url}#faq",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "How quickly can a technician fix my washing machine in Vaughan?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Our certified technicians offer flexible same-day washing machine repair appointments across Vaughan, Woodbridge, Maple, Thornhill, and Kleinburg based on daily routing. Call 905-717-8905 or book online to confirm the earliest dispatch slot for your postal code."
            }
          },
          {
            "@type": "Question",
            "name": "How does washing machine repair pricing work in Vaughan?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "You receive a transparent, upfront written quote before any repair begins. Our diagnostic service call fee is completely waived when you proceed with the repair. If you choose not to repair the washer, you only pay the standard diagnostic fee."
            }
          },
          {
            "@type": "Question",
            "name": "Why is my LG or Samsung front-load washer not draining in Vaughan?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Error codes like LG OE or Samsung 5E almost always point to a blocked drain pump impeller, a kinked discharge hose, or a failing drain pump motor. Stop running new cycles right away to prevent standing water leaks and call our technicians for safe on-site testing."
            }
          },
          {
            "@type": "Question",
            "name": "Do you repair stacked condo washers in Vaughan Metropolitan Centre?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. Our mobile technicians regularly service compact stacked laundry pairs and closet-installed front-load washers in Vaughan Metropolitan Centre, Woodbridge, and Maple condominiums, carefully protecting hardwood flooring and coordinating building access."
            }
          },
          {
            "@type": "Question",
            "name": "Why does my washing machine shake violently or refuse to spin?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Heavy vibration, banging noises, or unbalance codes like LG UE and Samsung UB typically result from worn shock absorbers, stretched suspension rods, a failing hall sensor, or damaged drum bearings. Continuing to run an unbalanced washer can crack the outer tub and flood your laundry room."
            }
          },
          {
            "@type": "Question",
            "name": "Do washer repairs in Vaughan come with a warranty?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. Every completed washing machine repair in Vaughan includes a comprehensive written warranty on genuine quality replacement parts and technician labour."
            }
          }
        ]
      }
    ]
  }
  </script>
HTML;

require_once __DIR__ . '/../../head.php';
?>

<body class="bg-lightbg text-secondary font-sans antialiased min-h-screen flex flex-col selection:bg-brandOrange selection:text-white overflow-x-clip w-full max-w-full">
  <?php require_once __DIR__ . '/../../header.php'; ?>

  <!-- BREADCRUMBS NAVIGATION -->
  <nav class="bg-white border-b border-bordercolor" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-xs font-semibold flex items-center gap-2 flex-wrap">
      <a href="<?php echo $base_url; ?>" class="text-secondary hover:text-accent transition-colors">Home</a>
      <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <a href="<?php echo $base_url; ?>locations" class="text-secondary hover:text-accent transition-colors">Service Areas</a>
      <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <a href="<?php echo $base_url; ?>locations/vaughan-appliance-repair" class="text-secondary hover:text-accent transition-colors">Vaughan</a>
      <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <span class="text-primary font-bold">Washing Machine Repair</span>
    </div>
  </nav>

  <main id="main-content" class="flex-grow">

    <!-- HERO SECTION WITH LIVE QUOTE FORM -->
    <section class="bg-primary text-white py-8 md:py-10 lg:py-12 overflow-hidden relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

          <!-- Hero Copy Left (7 cols) -->
          <div class="lg:col-span-7 space-y-4 sm:space-y-5 text-center lg:text-left">

            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-extrabold tracking-tight leading-tight text-white">
              Same-Day <span class="text-brandOrange">Washing Machine Repair</span> in Vaughan
            </h1>

            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed mx-auto lg:mx-0">
              Standing water in the drum, loud banging during spin cycles, or an error code on the display? Our certified technicians arrive across Vaughan, Woodbridge, Maple, and Thornhill stocked with genuine quality replacement parts to fix front-load, top-load, and stacked condo washers safely on-site.
            </p>

            <!-- Common Washer Symptoms Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 pt-1 text-left">

              <!-- Symptom 1: Not Draining -->
              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="font-bold text-xs sm:text-sm flex items-center gap-1.5" style="color: #38BDF8;">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#38BDF8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                  </svg>
                  <span>Won't Drain</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Drain pumps, hoses &amp; trap faults</div>
              </div>

              <!-- Symptom 2: Not Spinning -->
              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-brandOrange font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                  </svg>
                  <span>Won't Spin</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Drive belts, sensors &amp; rotor fixes</div>
              </div>

              <!-- Symptom 3: Leaking -->
              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-emerald-400 font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  </svg>
                  <span>Water Leaks</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Door boots, tub seals &amp; valves</div>
              </div>

              <!-- Symptom 4: Shaking / Error Codes -->
              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-amber-300 font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FCD34D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                  </svg>
                  <span>Error Codes</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">OE, 5E, UB, F21 &amp; lid locks</div>
              </div>

            </div>

            <!-- Primary Phone Call Action -->
            <div class="flex flex-col sm:flex-row items-center gap-3 pt-2 justify-center lg:justify-start">
              <a href="tel:9057178905" class="gtm-web-call w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-brandOrange hover:bg-orange-600 text-white font-extrabold px-7 py-3.5 rounded-xl text-base shadow-lg shadow-brandOrange/30 hover:shadow-xl transition-all uppercase tracking-wide">
                <svg class="w-5 h-5 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                <span>Call (905) 717-8905</span>
              </a>

              <a href="#quote-form-container" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold px-6 py-3.5 rounded-xl text-sm sm:text-base transition-all">
                <span>Request a Quote Below</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
              </a>
            </div>

            <!-- Verified Social Proof -->
            <div class="pt-1 flex items-center justify-center lg:justify-start gap-2.5 text-xs text-slate-300">
              <div class="flex items-center text-amber-400 gap-0.5">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
              </div>
              <span class="font-semibold text-white">5.0 Star Rating</span>
              <span class="text-slate-400">•</span>
              <span>Trusted by Homeowners &amp; Condo Residents in Vaughan</span>
            </div>

          </div>

          <!-- Hero Right: Interactive Quote Form (5 cols) -->
          <div class="lg:col-span-5">
            <?php
              $defaultAppliance = 'Washer';
              include __DIR__ . '/../../forms/quote-form.php';
            ?>
          </div>

        </div>

      </div>
    </section>

    <!-- TRUST PILLARS STRIP -->
    <section class="bg-white border-b border-bordercolor py-5 shadow-xs">
      <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-orange-50 text-brandOrange rounded-xl border border-orange-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Same-Day Repair</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-blue-50 text-brandBlue rounded-xl border border-blue-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Licensed &amp; Insured</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Certified Specialists</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-amber-50 text-amber-700 rounded-xl border border-amber-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Fee Waived w/ Repair</span>
        </div>
      </div>
    </section>

    <!-- AI-OPTIMIZED SUMMARY BOX (AEO & FEATURED SNIPPETS) -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 my-10">
      <div class="bg-gradient-to-br from-blue-50/90 to-slate-50 border-l-4 border-brandBlue rounded-r-2xl p-6 sm:p-7 shadow-xs border-y border-r border-slate-200/80">
        <div class="flex items-center gap-2.5 mb-2 text-brandNavy font-heading font-bold text-base sm:text-lg">
          <span class="w-8 h-8 rounded-lg bg-brandBlue/10 text-brandBlue inline-flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </span>
          <h2>Quick Answer: Vaughan Washing Machine Diagnostics &amp; Repair</h2>
        </div>
        <p class="text-slate-700 text-sm sm:text-base leading-relaxed mb-4">
          When a washing machine stops draining, leaking, or spinning in Vaughan, the most frequent culprits are a jammed drain pump impeller, a worn door lock switch, fatigued suspension rods or shock absorbers, or mineral buildup inside the water inlet valve. We deliver transparent, upfront written quotes before any repair begins, and we completely waive the diagnostic service call fee when you proceed with the repair.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm text-slate-700 pt-3 border-t border-blue-200/70">
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Dispatch:</strong> Daily same-day scheduling</span></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Warranty:</strong> Written parts &amp; labour cover</span></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Unit Types:</strong> Front-load, top-load &amp; stacked</span></div>
        </div>
      </div>
    </section>

    <!-- VISUAL EXPERTISE & VAUGHAN LAUNDRY ROOM DIAGNOSTICS -->
    <section class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

          <div class="lg:col-span-6 space-y-5">
            <span class="text-xs font-bold text-accent uppercase tracking-widest">York Region Laundry Specialists</span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary leading-snug">
              Precision Washer Repair for Vaughan Homes &amp; Condos
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              Large family homes in Woodbridge, Vellore Village, and Kleinburg run heavy daily laundry loads that accelerate wear on suspension rods, drain pumps, and drive motors. Meanwhile, compact condo suites near Vaughan Metropolitan Centre face tight closet clearances where even a minor hose weep can damage neighbouring units below. Our certified technicians handle both environments safely with floor protection and accurate diagnostics.
            </p>
            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
              <div class="flex items-start gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <svg class="w-4 h-4 text-brandOrange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <div><strong class="text-primary">Drain &amp; Pump Testing:</strong> We inspect clogged coin traps, seized drain pump impellers, and kinked standpipe hoses before water backs up onto your floor.</div>
              </div>
              <div class="flex items-start gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <svg class="w-4 h-4 text-brandOrange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <div><strong class="text-primary">Hard-Water Valve &amp; Pressure Checks:</strong> York Region mineral deposits often stick solenoid water inlet valves open or restrict flow, causing slow fills and overfill alerts.</div>
              </div>
              <div class="flex items-start gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <svg class="w-4 h-4 text-brandOrange flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                <div><strong class="text-primary">Spin, Rotor &amp; Electrical Safety:</strong> Modern washers combine pressurized water lines with high-voltage motor control boards—never open live panels yourself.</div>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="relative rounded-2xl overflow-hidden border border-bordercolor shadow-lg bg-slate-100">
              <img src="../../img/washing-machine-repair-technician-toronto.webp"
                   alt="Certified Technician Repairing a Front-Load Washing Machine in Vaughan"
                   title="Vaughan Washing Machine Repair & Diagnostic Service"
                   width="900"
                   height="1600"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-auto object-cover object-center max-h-[420px]">
              <div class="absolute bottom-3 left-3 right-3 bg-white/95 backdrop-blur-xs p-3 rounded-xl border border-slate-200/80 text-xs text-slate-700 flex items-center justify-between">
                <span class="font-bold text-primary">Certified Field Technicians</span>
                <span class="text-emerald-700 font-semibold flex items-center gap-1">
                  <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Genuine Quality Parts
                </span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- COMMON WASHER PROBLEMS (6 CARDS) -->
    <section class="py-14 bg-lightbg border-y border-bordercolor">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-12">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Symptom Diagnostics</span>
          <h2 class="text-2xl sm:text-3xl lg:text-4xl font-heading font-extrabold text-primary mt-2">
            Common Washing Machine Problems We Fix in Vaughan
          </h2>
          <p class="text-slate-600 text-sm sm:text-base mt-2.5 leading-relaxed">
            If your washer stops mid-cycle or shows water on the floor, shut off the unit immediately to prevent flood and electrical hazards. Here are the failures we resolve daily:
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

          <!-- Card 1 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-blue-50 text-brandBlue flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Standing Water &amp; Not Draining</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                When wet clothes sit submerged after a wash cycle, a coin, hairclip, or failed drain pump motor usually blocks water discharge. Read our <a href="../../blog/washing-machine-not-draining-toronto" class="text-brandBlue font-semibold hover:underline">drainage troubleshooting guide</a> for key warning signs.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Drain pump &amp; pressure switch</span>
              <span>&rarr;</span>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-orange-50 text-brandOrange flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 1 1-6.219-8.56"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Drum Not Spinning or Agitating</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                A washer that fills and drains yet leaves laundry soaking wet often suffers from a snapped drive belt, faulty rotor position (Hall) sensor, worn motor coupler, or defective control relay that stops high-speed extraction.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Drive belt / Hall sensor</span>
              <span>&rarr;</span>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Leaking From Front Door or Base</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                Torn rubber door boot gaskets, cracked dispenser hoses, and weeping tub-to-pump seals rapidly damage basement subfloors and condo ceilings. Shut off both water valves immediately if you spot pooling water.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Door boot / hose assembly</span>
              <span>&rarr;</span>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Violent Shaking &amp; Loud Banging</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                When your washer walks across the laundry room or roars like a jet engine during spin cycles, worn shock absorbers, weakened suspension rods, or failing rear drum bearings allow dangerous off-balance rotation.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Shock dampers / suspension</span>
              <span>&rarr;</span>
            </div>
          </div>

          <!-- Card 5 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Door Stuck Locked or Won't Start</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                Safety interlocks refuse to start cycles—or trap wet clothing inside—when the door lock actuator burns out or a strike tab bends. Never pry a locked washer door open, as force can crack the glass and switch housing.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Lid lock / door latch switch</span>
              <span>&rarr;</span>
            </div>
          </div>

          <!-- Card 6 -->
          <div class="bg-white rounded-2xl p-6 border border-bordercolor hover:border-brandBlue/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
              </div>
              <h3 class="font-heading font-bold text-primary text-lg mb-2">Musty Odour &amp; Overfilling</h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                Persistent mould odour around the door gasket or water entering the drum when powered off points to trapped drain residue or a stuck water inlet valve leaking mineral-heavy water into the tub.
              </p>
            </div>
            <div class="text-xs text-accent font-bold pt-3 border-t border-slate-100 flex items-center justify-between">
              <span>Target Fix: Inlet valve / gasket replacement</span>
              <span>&rarr;</span>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- ERROR CODES DIAGNOSTIC TABLE -->
    <section class="py-12 bg-white">
      <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-8">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Brand-Specific Diagnostics</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-2">
            Common Washer Error Codes We Decode in Vaughan
          </h2>
          <p class="text-slate-600 text-sm sm:text-base mt-2">
            Spot one of these codes on your washer display? Share it when you book so our technician arrives prepared with the right testing tools and replacement parts.
          </p>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-bordercolor shadow-xs">
          <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
              <tr class="bg-primary text-white">
                <th class="py-3.5 px-4 font-heading font-bold">Brand</th>
                <th class="py-3.5 px-4 font-heading font-bold">Error Code</th>
                <th class="py-3.5 px-4 font-heading font-bold">Likely Component Fault</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-bold text-primary"><a href="../../brands/lg-appliance-repair" class="hover:text-brandOrange hover:underline">LG</a></td>
                <td class="py-3 px-4 font-mono font-bold text-brandOrange">OE / UE / LE / dE</td>
                <td class="py-3 px-4 text-slate-600">Drain pump blockage (OE), unbalance/suspension wear (UE), locked Direct Drive motor or Hall sensor (LE), door latch failure (dE).</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-bold text-primary"><a href="../../brands/samsung-appliance-repair" class="hover:text-brandOrange hover:underline">Samsung</a></td>
                <td class="py-3 px-4 font-mono font-bold text-brandOrange">5E / 4E / UB / DC</td>
                <td class="py-3 px-4 text-slate-600">Drainage restriction or pump fault (5E), water fill inlet valve failure (4E), unbalanced drum load/rods (UB), door lock switch error (DC).</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-bold text-primary"><a href="../../brands/whirlpool-appliance-repair" class="hover:text-brandOrange hover:underline">Whirlpool</a></td>
                <td class="py-3 px-4 font-mono font-bold text-brandOrange">F21 / F02 / F5E2</td>
                <td class="py-3 px-4 text-slate-600">Extended drain time or clogged pump filter (F21/F02), door lock actuator refusing to engage before spin (F5E2).</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-bold text-primary"><a href="../../brands/bosch-appliance-repair" class="hover:text-brandOrange hover:underline">Bosch</a></td>
                <td class="py-3 px-4 font-mono font-bold text-brandOrange">E18 / E23</td>
                <td class="py-3 px-4 text-slate-600">Slow or blocked drain system (E18), basepan AquaStop leak detection triggered by internal seal or hose weep (E23).</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-bold text-primary"><a href="../../brands/ge-appliance-repair" class="hover:text-brandOrange hover:underline">GE</a> / Maytag</td>
                <td class="py-3 px-4 font-mono font-bold text-brandOrange">F05 / F21 / E31</td>
                <td class="py-3 px-4 text-slate-600">Drain pump timeout, pressure switch sensor drift, or motor control communication failure needing multimeter verification.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- REPAIR VS REPLACE FRAMEWORK -->
    <section class="py-12 bg-slate-50 border-t border-bordercolor">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-2xl p-7 sm:p-8 border border-bordercolor shadow-sm space-y-5">
          <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-brandNavy text-amber-400 flex items-center justify-center flex-shrink-0 shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
            </span>
            <div>
              <h2 class="text-xl sm:text-2xl font-heading font-bold text-primary">
                Repair or Replace Your Washing Machine?
              </h2>
              <p class="text-xs text-slate-500">Honest Mechanical Advice for Vaughan Homeowners</p>
            </div>
          </div>

          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Before investing in a replacement washer and paying for stacked condo hookup and haul-away, weigh your machine's age against the exact component causing trouble. We inspect first and give you an honest recommendation—never pressure.
          </p>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-sm">
            <div class="bg-emerald-50/70 border border-emerald-200/80 rounded-xl p-4 space-y-2">
              <h3 class="font-bold text-emerald-900 flex items-center gap-2 text-sm">
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 inline-flex items-center justify-center flex-shrink-0">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </span>
                <span>When Repair Is the Smarter Choice:</span>
              </h3>
              <ul class="space-y-1.5 text-slate-700">
                <li>• Washer is under 8 to 9 years old with a solid stainless drum.</li>
                <li>• Fault is a drain pump, door lock, inlet valve, belt, or gasket.</li>
                <li>• Repair quote stays well below half the price of a comparable unit.</li>
                <li>• Built-in or stacked laundry pair matches your existing dryer.</li>
              </ul>
            </div>

            <div class="bg-amber-50/70 border border-amber-200/80 rounded-xl p-4 space-y-2">
              <h3 class="font-bold text-amber-900 flex items-center gap-2 text-sm">
                <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-600 inline-flex items-center justify-center flex-shrink-0">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </span>
                <span>When Replacement May Be Wiser:</span>
              </h3>
              <ul class="space-y-1.5 text-slate-700">
                <li>• Machine is well past a decade of heavy household use.</li>
                <li>• Cracked outer tub shell or seized rear spider arm/bearing set.</li>
                <li>• Simultaneous motor, main PCB, and structural leaks.</li>
                <li>• Rust penetrating the cabinet frame or baseplate.</li>
              </ul>
            </div>
          </div>

          <p class="text-xs text-slate-500 pt-1">
            Need help deciding? Read our full <a href="../../blog/repair-or-replace-7-10-year-old-appliance" class="text-brandBlue font-semibold hover:underline">Repair vs Replace guide</a> or call our team directly for an upfront assessment.
          </p>
        </div>
      </div>
    </section>

    <!-- VAUGHAN NEIGHBOURHOODS & CONDO COVERAGE -->
    <section class="py-12 bg-lightbg border-t border-bordercolor">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="lg:col-span-6 space-y-4">
            <span class="text-xs font-bold text-accent uppercase tracking-widest">Local Coverage</span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary">
              Serving Every Vaughan Neighbourhood &amp; Postal Code
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              Our mobile service vans travel daily along Highway 400, Highway 7, Rutherford Road, and Major Mackenzie Drive—reaching both detached family homes and stacked high-rise condos quickly without travel surprises.
            </p>
            <div class="bg-white rounded-xl p-5 border border-bordercolor space-y-2.5 text-xs sm:text-sm text-slate-700 shadow-xs">
              <div class="flex items-center gap-2 font-bold text-primary">
                <span class="w-6 h-6 rounded-md bg-brandBlue/10 text-brandBlue inline-flex items-center justify-center flex-shrink-0">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </span>
                <span>Stacked Condo Laundry Experience (VMC &amp; Highway 7):</span>
              </div>
              <p class="text-slate-600 leading-relaxed">
                Compact stacked washers inside narrow utility closets require safe unstacking straps, moisture mats, and building access coordination. Our licensed technicians complete condo laundry diagnostics cleanly and safely.
              </p>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-xs">
              <h3 class="font-heading font-bold text-primary text-sm mb-3 uppercase tracking-wider">Vaughan Communities &amp; Postal Codes Covered:</h3>
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs font-semibold text-secondary">
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Woodbridge</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Maple</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Thornhill</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Kleinburg</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Vellore Village</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Patterson</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Concord</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">VMC Condos</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Sonoma Heights</span>
              </div>
              <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between flex-wrap gap-2">
                <span>Postal Codes: <strong class="text-primary">L4H, L4K, L4L, L6A</strong></span>
                <div class="flex items-center gap-3">
                  <a href="<?php echo $base_url; ?>services/washer-repair" class="text-brandBlue font-bold hover:underline">Washer Service Guide</a>
                  <a href="<?php echo $base_url; ?>locations/vaughan-appliance-repair" class="text-accent font-bold hover:underline">Vaughan Hub &rarr;</a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- CITY-SERVICE FAQ ACCORDION -->
    <section class="py-16 bg-white border-t border-bordercolor" id="faqs">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <div class="text-center mb-12">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Helpful Answers</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-1">
            Frequently Asked Questions – Vaughan Washing Machine Repair
          </h2>
        </div>

        <div class="space-y-4">

          <!-- FAQ 1 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-0')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>How quickly can a technician fix my washing machine in Vaughan?</span>
              </span>
              <span id="icon-loc-srv-faq-0" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">−</span>
            </button>
            <div id="loc-srv-faq-0" class="px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Our certified technicians offer flexible same-day washing machine repair appointments across Vaughan, Woodbridge, Maple, Thornhill, and Kleinburg based on daily routing. Call 905-717-8905 or book online to confirm the earliest dispatch slot for your postal code.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-1')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>How does washing machine repair pricing work in Vaughan?</span>
              </span>
              <span id="icon-loc-srv-faq-1" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-1" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              You receive a transparent, upfront written quote before any repair begins. Our diagnostic service call fee is completely waived when you proceed with the repair. If you choose not to repair the washer, you only pay the standard diagnostic fee.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-2')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>Why is my LG or Samsung front-load washer not draining in Vaughan?</span>
              </span>
              <span id="icon-loc-srv-faq-2" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-2" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Error codes like LG OE or Samsung 5E almost always point to a blocked drain pump impeller, a kinked discharge hose, or a failing drain pump motor. Stop running new cycles right away to prevent standing water leaks and call our technicians for safe on-site testing.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-3')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>Do you repair stacked condo washers in Vaughan Metropolitan Centre?</span>
              </span>
              <span id="icon-loc-srv-faq-3" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-3" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Yes. Our mobile technicians regularly service compact stacked laundry pairs and closet-installed front-load washers in Vaughan Metropolitan Centre, Woodbridge, and Maple condominiums, carefully protecting hardwood flooring and coordinating building access.
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-4')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>Why does my washing machine shake violently or refuse to spin?</span>
              </span>
              <span id="icon-loc-srv-faq-4" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-4" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Heavy vibration, banging noises, or unbalance codes like LG UE and Samsung UB typically result from worn shock absorbers, stretched suspension rods, a failing hall sensor, or damaged drum bearings. Continuing to run an unbalanced washer can crack the outer tub and flood your laundry room.
            </div>
          </div>

          <!-- FAQ 6 -->
          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-5')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2">
                <span class="text-brandOrange font-bold">Q.</span>
                <span>Do washer repairs in Vaughan come with a warranty?</span>
              </span>
              <span id="icon-loc-srv-faq-5" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-5" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Yes. Every completed washing machine repair in Vaughan includes a comprehensive written warranty on genuine quality replacement parts and technician labour.
            </div>
          </div>

        </div>

        <!-- Post-FAQ CTA Buttons -->
        <div class="mt-10 text-center space-y-4">
          <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
            <a href="tel:9057178905"
              class="gtm-web-call inline-flex items-center justify-center gap-2.5 bg-brandOrange hover:bg-orange-600 text-white font-extrabold px-6 py-3.5 sm:px-8 sm:py-4 rounded-xl text-xs sm:text-sm md:text-base shadow-lg hover:shadow-xl transition-all uppercase tracking-wide w-full sm:w-auto">
              <svg class="w-5 h-5 animate-pulse flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
              </svg>
              <span class="whitespace-nowrap">Call Now: 905-717-8905</span>
            </a>
            <a href="<?php echo $base_url; ?>schedule"
              class="gtm-web-lead inline-flex items-center justify-center gap-2.5 bg-primary hover:bg-brandDarkBlue text-white font-extrabold px-6 py-3.5 sm:px-8 sm:py-4 rounded-xl text-xs sm:text-sm md:text-base shadow-lg hover:shadow-xl transition-all uppercase tracking-wide w-full sm:w-auto">
              <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span class="whitespace-nowrap">Schedule Vaughan Repair</span>
            </a>
          </div>
          <p class="text-xs text-slate-700 font-semibold flex items-center justify-center gap-2 flex-wrap pt-1">
            <span>Diagnostic Fee Waived With Repairs</span>
            <span class="text-slate-400">•</span>
            <span>Genuine Quality Parts</span>
            <span class="text-slate-400">•</span>
            <span>Written Parts &amp; Labour Warranty</span>
          </p>
        </div>

      </div>
    </section>

  </main>

  <script>
  function toggleFAQ(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    if (!el) return;
    const isHidden = el.classList.contains('hidden');
    el.classList.toggle('hidden');
    if (icon) {
      icon.textContent = isHidden ? '−' : '+';
    }
  }
  </script>

  <?php require_once __DIR__ . '/../../footer.php'; ?>
</body>
</html>
