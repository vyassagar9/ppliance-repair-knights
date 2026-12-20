<?php
/**
 * Dedicated Location-Service Landing Page: Coffee & Espresso Machine Repair in Toronto
 * Appliance Repair Knights Ltd.
 * URL: /locations/toronto/coffee-machine-repair
 */

require_once __DIR__ . '/../../config.php';

$base_url = '../../';
$current_page = 'locations';

$page_title = 'Coffee & Espresso Machine Repair Toronto | On-Site Service';
$page_description = 'On-site coffee & espresso machine repair in Toronto for homes & offices. Breville, Jura, Gaggia, Bunn & De\'Longhi—fee waived w/ repair. Call 905-717-8905.';
$page_keywords = 'coffee machine repair toronto, espresso machine repair toronto, breville repair toronto, jura coffee machine repair toronto, gaggia repair toronto, bunn coffee maker repair toronto, commercial coffee machine service toronto, office espresso machine maintenance toronto, delonghi repair toronto, nespresso repair toronto';
$canonical_url = 'https://www.appliancerepairknights.com/locations/toronto/coffee-machine-repair';
$og_image = 'https://www.appliancerepairknights.com/img/coffee-repair-office.webp';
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
        "image": "https://www.appliancerepairknights.com/img/coffee-repair-office.webp",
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
          "addressLocality": "Toronto",
          "addressRegion": "ON",
          "addressCountry": "CA"
        },
        "geo": {
          "@type": "GeoCoordinates",
          "latitude": 43.6532,
          "longitude": -79.3832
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
            "name": "Toronto",
            "containedInPlace": {
              "@type": "AdministrativeArea",
              "name": "City of Toronto"
            }
          },
          { "@type": "Place", "name": "Financial District, Toronto" },
          { "@type": "Place", "name": "King West, Toronto" },
          { "@type": "Place", "name": "Liberty Village, Toronto" },
          { "@type": "Place", "name": "Yorkville, Toronto" },
          { "@type": "Place", "name": "Midtown Toronto" },
          { "@type": "Place", "name": "North York, ON" },
          { "@type": "Place", "name": "Etobicoke, ON" },
          { "@type": "Place", "name": "Scarborough, ON" }
        ],
        "knowsAbout": [
          "Coffee Machine Repair",
          "Espresso Machine Servicing",
          "Commercial Office Coffee Maintenance",
          "Built-In Coffee System Repair",
          "Breville Espresso Repair",
          "Jura Coffee Machine Service",
          "Gaggia Classic Repair",
          "Bunn Commercial Brewer Repair",
          "De'Longhi Espresso Service",
          "Brew Group Overhaul & Descaling"
        ]
      },
      {
        "@type": "Service",
        "@id": "{$canonical_url}#service",
        "name": "Coffee & Espresso Machine Repair in Toronto",
        "serviceType": "Coffee and Espresso Machine Repair Service",
        "provider": {
          "@id": "https://www.appliancerepairknights.com/#organization"
        },
        "areaServed": {
          "@type": "City",
          "name": "Toronto"
        },
        "description": "Independent on-site diagnostics, repair, descaling, and preventative maintenance for residential built-in, countertop, and commercial office coffee and espresso machines across Toronto, ON."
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
            "name": "Toronto Appliance Repair",
            "item": "https://www.appliancerepairknights.com/locations/toronto-appliance-repair"
          },
          {
            "@type": "ListItem",
            "position": 4,
            "name": "Coffee Machine Repair Toronto",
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
            "name": "Do you offer on-site coffee and espresso machine repair in Toronto?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. Our certified technicians come directly to your Toronto home, condo, or office for on-site diagnostics and repairs—no heavy shipping or drop-off counter wait times. Call 905-717-8905 or book online for prompt scheduling."
            }
          },
          {
            "@type": "Question",
            "name": "Which espresso and coffee machine brands do you service in Toronto?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "As independent specialists, we service out-of-warranty Breville, Jura, Gaggia, De'Longhi, Nespresso, Miele, Bosch, Saeco Professional, Bunn, Mastrena, Bravilor Bonamat, VKI, Keurig Commercial, Rocket, Rancilio, and La Marzocco systems across Toronto."
            }
          },
          {
            "@type": "Question",
            "name": "Do you service commercial office coffee stations in Downtown Toronto?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. We regularly visit corporate breakrooms, law firms, clinics, and studios across the Financial District, King West, Liberty Village, Yorkville, and North York for urgent brewer repairs, filter changes, descaling, and preventative maintenance."
            }
          },
          {
            "@type": "Question",
            "name": "Why is my espresso machine pumping slowly, leaking, or not heating?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Common causes include mineral scale inside the thermoblock or boiler, a fatigued vibration pump, worn brew-group O-rings, a clogged solenoid valve, or a tripped thermal fuse. Stop running the unit if water leaks near internal electrical connections and call for safe testing."
            }
          },
          {
            "@type": "Question",
            "name": "How does pricing work for coffee machine repair in Toronto?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "You receive a transparent, upfront written quote before any repair begins. Our diagnostic service call fee is completely waived when you proceed with the repair. If you choose not to repair the machine, only the standard diagnostic fee applies."
            }
          },
          {
            "@type": "Question",
            "name": "Do Toronto coffee and espresso machine repairs come with a warranty?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. Every completed coffee and espresso repair in Toronto is backed by a comprehensive written warranty covering genuine quality replacement parts and technician labour."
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
      <a href="<?php echo $base_url; ?>locations/toronto-appliance-repair" class="text-secondary hover:text-accent transition-colors">Toronto</a>
      <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <span class="text-primary font-bold">Coffee Machine Repair</span>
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
              On-Site <span class="text-brandOrange">Coffee &amp; Espresso Machine Repair</span> in Toronto
            </h1>

            <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed mx-auto lg:mx-0">
              Skip packing heavy espresso machines across town. Our certified Toronto technicians service built-in home systems, countertop espresso makers, and commercial office coffee brewers directly on-site—with transparent upfront quotes and genuine quality parts.
            </p>

            <!-- Common Symptoms Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 pt-1 text-left">

              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-brandOrange font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FF6B35" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"></path>
                  </svg>
                  <span>Not Heating</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Thermoblocks, boilers &amp; fuses</div>
              </div>

              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="font-bold text-xs sm:text-sm flex items-center gap-1.5" style="color: #38BDF8;">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#38BDF8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                  </svg>
                  <span>Water Leaks</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Brew-group seals &amp; O-rings</div>
              </div>

              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-emerald-400 font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2"></path>
                  </svg>
                  <span>Low Pressure</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Pumps, valves &amp; scale buildup</div>
              </div>

              <div class="bg-white/10 border border-white/15 rounded-xl p-3 backdrop-blur-sm transition-transform hover:-translate-y-0.5">
                <div class="text-amber-300 font-bold text-xs sm:text-sm flex items-center gap-1.5">
                  <svg class="w-4 h-4 flex-shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FCD34D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  </svg>
                  <span>Grinder &amp; Milk</span>
                </div>
                <div class="text-[11px] sm:text-xs text-slate-300 mt-0.5 leading-snug">Burrs, steam wands &amp; sensors</div>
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
              <span>Independent Toronto Coffee Specialists (Out-of-Warranty)</span>
            </div>

          </div>

          <!-- Hero Right: Interactive Quote Form (5 cols) -->
          <div class="lg:col-span-5">
            <?php
              $defaultAppliance = 'Coffee Machine';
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
          <span class="text-xs sm:text-sm font-bold text-primary">On-Site Toronto Dispatch</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-blue-50 text-brandBlue rounded-xl border border-blue-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Licensed &amp; Insured</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Home &amp; Office Systems</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2.5 bg-amber-50 text-amber-700 rounded-xl border border-amber-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-xs sm:text-sm font-bold text-primary">Fee Waived w/ Repair</span>
        </div>
      </div>
    </section>

    <!-- AI-OPTIMIZED QUICK ANSWER BOX -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 my-10">
      <div class="bg-gradient-to-br from-blue-50/90 to-slate-50 border-l-4 border-brandBlue rounded-r-2xl p-6 sm:p-7 shadow-xs border-y border-r border-slate-200/80">
        <div class="flex items-center gap-2.5 mb-2 text-brandNavy font-heading font-bold text-base sm:text-lg">
          <span class="w-8 h-8 rounded-lg bg-brandBlue/10 text-brandBlue inline-flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </span>
          <h2>Quick Answer: On-Site Coffee Machine Repair in Toronto</h2>
        </div>
        <p class="text-slate-700 text-sm sm:text-base leading-relaxed mb-4">
          Appliance Repair Knights provides independent, on-site coffee and espresso machine repair across Toronto for both residential kitchens and commercial offices. We fix scale-blocked thermoblocks, failing vibration pumps, leaking brew-group seals, and grinder faults on Breville, Jura, Gaggia, De'Longhi, Bunn, Saeco, Miele, and Nespresso systems—with transparent upfront quotes and the diagnostic fee completely waived when you proceed with the repair.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm text-slate-700 pt-3 border-t border-blue-200/70">
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Service:</strong> Direct home &amp; office visits</span></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Warranty:</strong> Written parts &amp; labour cover</span></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-brandBlue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <span><strong>Note:</strong> Independent out-of-warranty specialists</span></div>
        </div>
      </div>
    </section>

    <!-- DUAL FOCUS: RESIDENTIAL VS COMMERCIAL OFFICE -->
    <section class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-10">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Home &amp; Workplace Coverage</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-2">
            Built-In Home Espresso &amp; Commercial Office Coffee Service in Toronto
          </h2>
          <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
            Whether your morning espresso stalled in a Yorkville condo or a high-volume breakroom brewer stopped pouring in the Financial District, our technicians bring calibrated testing tools straight to your door.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

          <!-- Residential Card -->
          <div class="bg-lightbg border border-bordercolor rounded-2xl overflow-hidden shadow-xs flex flex-col justify-between">
            <div>
              <div class="h-56 sm:h-64 w-full bg-slate-200 overflow-hidden">
                <img src="../../img/coffee-repair-builtin.webp"
                     alt="Built-In Residential Espresso Machine Service in a Toronto Kitchen"
                     title="Residential Built-In & Countertop Coffee Machine Repair Toronto"
                     width="900"
                     height="672"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover">
              </div>
              <div class="p-6 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-brandBlue">Homes &amp; Luxury Condos</span>
                <h3 class="text-xl font-heading font-bold text-primary">Residential &amp; Built-In Espresso Systems</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                  We diagnose cabinet-mounted Miele and Bosch coffee centres alongside popular countertop machines including Breville, Jura, Gaggia Classic, De'Longhi, Rocket, Rancilio, and Nespresso—carefully protecting stone countertops and cabinetry.
                </p>
                <ul class="text-xs sm:text-sm text-slate-700 space-y-1.5 pt-1">
                  <li>• Brew-group seal kits, O-ring rebuilds &amp; lubrication</li>
                  <li>• Low brew pressure, solenoid &amp; vibration pump service</li>
                  <li>• Blocked milk frothers, steam valves &amp; grinder burr jams</li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Commercial Office Card -->
          <div class="bg-lightbg border border-bordercolor rounded-2xl overflow-hidden shadow-xs flex flex-col justify-between">
            <div>
              <div class="h-56 sm:h-64 w-full bg-slate-200 overflow-hidden">
                <img src="../../img/coffee-repair-office.webp"
                     alt="Commercial Office Coffee Brewer Diagnostics in Downtown Toronto"
                     title="Commercial Office Coffee Machine Maintenance Toronto"
                     width="900"
                     height="672"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover">
              </div>
              <div class="p-6 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-brandOrange">Offices, Clinics &amp; Studios</span>
                <h3 class="text-xl font-heading font-bold text-primary">Commercial &amp; Office Coffee Stations</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                  Keep your Toronto team productive with rapid on-site repairs and scheduled maintenance for Bunn batch brewers, Saeco Professional, Mastrena, Bravilor Bonamat, VKI, Keurig Commercial, and boutique café espresso units.
                </p>
                <ul class="text-xs sm:text-sm text-slate-700 space-y-1.5 pt-1">
                  <li>• Water-line filter replacements &amp; mineral descaling</li>
                  <li>• Heating element, thermostat &amp; flow-meter calibration</li>
                  <li>• Leak containment near under-counter shutoff valves</li>
                </ul>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- COMMON COFFEE MACHINE FAULTS (ZERO-DIY SAFETY) -->
    <section class="py-14 bg-lightbg border-y border-bordercolor">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-10">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Safety-First Diagnostics</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-2">
            Common Espresso &amp; Coffee Machine Problems We Fix
          </h2>
          <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
            Espresso boilers hold pressurized steam and boiling water directly next to live 120V/240V circuitry. Never open internal housings yourself—call for safe on-site testing when you notice:
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">No Heat or Lukewarm Shots</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Failed thermoblock coils, tripped thermal fuses, faulty NTC temperature probes, or control board relays stop boilers from reaching extraction temperature.</p>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">Weak Flow or No Pressure</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Worn Ulka vibration pumps, clogged 3-way solenoid valves, or hard-water scale inside narrow brass passages starve espresso extraction pressure.</p>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">Leaking Underneath Machine</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Hardened brew-group gaskets, cracked silicone tubing, or leaking water tank valves pool water beneath cabinetry and risk tripping GFCI outlets.</p>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">Grinder Jammed or Loud</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Oily dark-roast beans, worn conical burrs, or stripped nylon drive gears stop bean grinders from feeding clean dosing into the brew chamber.</p>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">No Steam or Milk Frothing</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Dried milk residue inside micro-air valves, weak steam boiler thermostats, or failed vacuum breakers halt latte foaming completely.</p>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-2xs space-y-2">
            <h3 class="font-heading font-bold text-primary text-lg">Persistent Error or Descale Loops</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Stuck flow meters, fouled brew-unit position switches, or oxidized PCB connectors lock automatic machines into nonstop fault prompts.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- BRANDS WE SERVICE -->
    <section class="py-12 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-8">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Independent Specialists</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-2">
            Coffee &amp; Espresso Brands We Repair in Toronto
          </h2>
          <p class="text-slate-600 text-sm sm:text-base mt-2">
            We service out-of-warranty residential and commercial models using genuine quality replacement parts (we are an independent service provider, not a factory warranty depot):
          </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 text-center text-sm">
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Breville</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Jura</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Gaggia</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">De'Longhi</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Bunn</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Saeco Pro</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Miele</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Bosch</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Nespresso</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Mastrena</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">Keurig Pro</div>
          <div class="bg-lightbg border border-bordercolor rounded-xl py-3.5 px-3 font-heading font-bold text-primary">La Marzocco</div>
        </div>
      </div>
    </section>

    <!-- TORONTO NEIGHBOURHOODS -->
    <section class="py-12 bg-lightbg border-t border-bordercolor">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <div class="lg:col-span-6 space-y-4">
            <span class="text-xs font-bold text-accent uppercase tracking-widest">Local Toronto Coverage</span>
            <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary">
              Mobile Coffee Technician Dispatch Across Toronto
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
              From executive towers in the Financial District to condo kitchens along Queen West and detached homes in North York and Etobicoke, our team coordinates concierge check-in, loading bays, and quiet on-site service windows smoothly.
            </p>
          </div>

          <div class="lg:col-span-6">
            <div class="bg-white rounded-2xl p-6 border border-bordercolor shadow-xs">
              <h3 class="font-heading font-bold text-primary text-sm mb-3 uppercase tracking-wider">Key Toronto Districts Serviced:</h3>
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs font-semibold text-secondary">
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Financial District</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">King West</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Liberty Village</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Yorkville</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Yonge &amp; Eglinton</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">North York</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Etobicoke</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Scarborough</span>
                <span class="p-2 rounded bg-slate-50 border border-slate-100">Leaside</span>
              </div>
              <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between flex-wrap gap-2">
                <span>All Toronto Postal Codes (M1–M9)</span>
                <div class="flex items-center gap-3">
                  <a href="<?php echo $base_url; ?>services/coffee-machine-repair" class="text-brandBlue font-bold hover:underline">All Service Details</a>
                  <a href="<?php echo $base_url; ?>locations/toronto-appliance-repair" class="text-accent font-bold hover:underline">Toronto Hub &rarr;</a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- FAQ ACCORDION -->
    <section class="py-16 bg-white border-t border-bordercolor" id="faqs">
      <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <div class="text-center mb-12">
          <span class="text-xs font-bold text-accent uppercase tracking-widest">Helpful Answers</span>
          <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-primary mt-1">
            Frequently Asked Questions – Toronto Coffee Machine Repair
          </h2>
        </div>

        <div class="space-y-4">

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-0')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>Do you offer on-site coffee and espresso machine repair in Toronto?</span></span>
              <span id="icon-loc-srv-faq-0" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">−</span>
            </button>
            <div id="loc-srv-faq-0" class="px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Yes. Our certified technicians come directly to your Toronto home, condo, or office for on-site diagnostics and repairs—no heavy shipping or drop-off counter wait times. Call <a href="tel:9057178905" class="gtm-web-call font-bold text-brandBlue hover:text-brandOrange underline">905-717-8905</a> or book online for prompt scheduling.
            </div>
          </div>

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-1')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>Which espresso and coffee machine brands do you service in Toronto?</span></span>
              <span id="icon-loc-srv-faq-1" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-1" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              As independent specialists, we service out-of-warranty Breville, Jura, Gaggia, De'Longhi, Nespresso, Miele, Bosch, Saeco Professional, Bunn, Mastrena, Bravilor Bonamat, VKI, Keurig Commercial, Rocket, Rancilio, and La Marzocco systems across Toronto.
            </div>
          </div>

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-2')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>Do you service commercial office coffee stations in Downtown Toronto?</span></span>
              <span id="icon-loc-srv-faq-2" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-2" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Yes. We regularly visit corporate breakrooms, law firms, clinics, and studios across the Financial District, King West, Liberty Village, Yorkville, and North York for urgent brewer repairs, filter changes, descaling, and preventative maintenance.
            </div>
          </div>

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-3')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>Why is my espresso machine pumping slowly, leaking, or not heating?</span></span>
              <span id="icon-loc-srv-faq-3" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-3" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Common causes include mineral scale inside the thermoblock or boiler, a fatigued vibration pump, worn brew-group O-rings, a clogged solenoid valve, or a tripped thermal fuse. Stop running the unit if water leaks near internal electrical connections and call for safe testing.
            </div>
          </div>

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-4')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>How does pricing work for coffee machine repair in Toronto?</span></span>
              <span id="icon-loc-srv-faq-4" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-4" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              You receive a transparent, upfront written quote before any repair begins. Our diagnostic service call fee is completely waived when you proceed with the repair. If you choose not to repair the machine, only the standard diagnostic fee applies.
            </div>
          </div>

          <div class="bg-white rounded-xl border border-bordercolor overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('loc-srv-faq-5')" class="w-full p-5 text-left font-heading font-bold text-primary text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer hover:text-brandOrange transition-colors">
              <span class="flex items-center gap-2"><span class="text-brandOrange font-bold">Q.</span><span>Do Toronto coffee and espresso machine repairs come with a warranty?</span></span>
              <span id="icon-loc-srv-faq-5" class="text-brandOrange font-black text-xl flex-shrink-0 ml-4">+</span>
            </button>
            <div id="loc-srv-faq-5" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
              Yes. Every completed coffee and espresso repair in Toronto is backed by a comprehensive written warranty covering genuine quality replacement parts and technician labour.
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
              <span class="whitespace-nowrap">Book Toronto Service</span>
            </a>
          </div>
          <p class="text-xs text-slate-700 font-semibold flex items-center justify-center gap-2 flex-wrap pt-1">
            <span>Diagnostic Fee Waived With Repairs</span>
            <span class="text-slate-400">•</span>
            <span>Home &amp; Commercial Service</span>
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
