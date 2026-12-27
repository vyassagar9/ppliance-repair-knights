<?php
require_once __DIR__ . '/../config.php';
$base_url = '../';
$current_page = 'fridge';
$page_title = 'Fridge Repair & Installation | Appliance Repair Knights';
$page_description = 'Reliable refrigerator repair & installation. Fixing cooling issues, leaks, and strange noises. Same-day service available. Call 905-717-8905.';
$page_keywords = 'refrigerator repair near me, fridge installation, fix cooling issues';
$canonical_url = 'https://www.appliancerepairknights.com/services/fridge-repair';

$gmb_rating = GMB_RATING_VALUE;
$gmb_reviews = GMB_REVIEW_COUNT;

$custom_head_schema = <<<HTML
  <!-- UNIFIED JSON-LD SCHEMA (@graph: LocalBusiness + Service + BreadcrumbList + FAQPage) -->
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
          "Defrost Thermostat Replacement",
          "Compressor Diagnostics",
          "Ice Maker Repair"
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
        "@type": "Service",
        "@id": "https://www.appliancerepairknights.com/services/fridge-repair#service",
        "serviceType": "Fridge Repair & Installation Service",
        "provider": {
          "@id": "https://www.appliancerepairknights.com/#organization"
        },
        "areaServed": [
          { "@type": "AdministrativeArea", "name": "Greater Toronto Area" },
          { "@type": "AdministrativeArea", "name": "Hamilton" },
          { "@type": "AdministrativeArea", "name": "Oshawa" },
          { "@type": "AdministrativeArea", "name": "Kitchener-Waterloo" }
        ],
        "description": "Expert same-day refrigerator and freezer repair and installation services. We diagnose and fix cooling failures, ice maker leaks, broken thermostats, compressor issues, and built-in panel installs."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://www.appliancerepairknights.com/services/fridge-repair#breadcrumb",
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
            "name": "Services",
            "item": "https://www.appliancerepairknights.com/services"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "Fridge Repair",
            "item": "https://www.appliancerepairknights.com/services/fridge-repair"
          }
        ]
      }
    ]
  }
  </script>

  <!-- DEDICATED TOP-LEVEL FAQPage JSON-LD SCHEMA (Google Rich Results Tool Detection) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "@id": "https://www.appliancerepairknights.com/services/fridge-repair#faq",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "How much does refrigerator repair cost in the Greater Toronto Area?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The cost of refrigerator repair depends on the problem, appliance model, and parts required. A minor repair, such as replacing a sensor or thermostat, will generally cost less than a major component such as a compressor. For an accurate estimate, our technician can diagnose the issue and explain the repair options before work begins."
        }
      },
      {
        "@type": "Question",
        "name": "Why is my fridge running but not cooling?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "If your refrigerator is running but not cooling properly, several issues could be responsible. Common causes include dirty condenser coils, a faulty thermostat, a problem with the evaporator fan, or a failing compressor. If the temperature continues to rise, have your refrigerator inspected promptly — our refrigerator repair technicians in Toronto can quickly diagnose the issue."
        }
      },
      {
        "@type": "Question",
        "name": "Is it worth repairing an old refrigerator or should I replace it?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It depends on the refrigerator's age, condition, repair cost, and the price of a replacement. If the appliance is relatively new and the problem is a straightforward component failure, repair is often a practical choice. For an older refrigerator requiring an expensive major repair, replacement may make more financial sense. A technician can help you compare your options during a refrigerator repair service visit in Toronto."
        }
      },
      {
        "@type": "Question",
        "name": "Do you repair built-in and counter-depth refrigerators?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes. We service many types of refrigerators, including built-in and counter-depth models. Our technicians can diagnose problems with cooling, temperature control, ice makers, water systems, and other components. If you need service for a built-in or counter-depth model, our refrigerator repair technicians in Toronto can help."
        }
      },
      {
        "@type": "Question",
        "name": "How long does a refrigerator repair take?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The repair time depends on the problem and whether a replacement part is needed. Many common refrigerator problems can be diagnosed and repaired during the same service visit when the required part is available. We also offer same-day service options in the Greater Toronto Area, subject to availability."
        }
      },
      {
        "@type": "Question",
        "name": "What are the signs of a refrigerant leak in a refrigerator?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Possible signs include poor cooling, unusual hissing or bubbling sounds, or areas of the refrigerator becoming warmer than normal. Refrigerant-related problems should be diagnosed and handled by a qualified professional. If you notice these symptoms, contact our refrigerator repair technicians in Toronto for a professional inspection."
        }
      }
    ]
  }
  </script>
HTML;

include __DIR__ . '/../head.php';
?>
<body class="bg-lightbg text-secondary font-sans antialiased min-h-screen flex flex-col selection:bg-brandOrange selection:text-white">

<?php include __DIR__ . '/../header.php'; ?>

  <!-- BREADCRUMBS -->
  <nav class="bg-white border-b border-bordercolor">
    <div class="max-w-7xl mx-auto px-4 py-3 text-xs font-semibold flex items-center gap-2">
      <a href="../" class="text-secondary hover:text-accent transition-colors">Home</a>
      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <a href="../services" class="text-secondary hover:text-accent transition-colors">Services</a>
      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      <span class="text-primary font-bold">Fridge Repair & Installation</span>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    
    <!-- SERVICE HERO -->
    <section class="border-b border-slate-200/80 py-10 md:py-14 overflow-hidden relative" style="background: linear-gradient(122deg, #ffffff 0%, #ffffff 34%, #f1f5fa 34%, #f1f5fa 100%);">
      <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center relative z-10">
        <div class="lg:col-span-7 space-y-5">
          <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-gradient-to-r from-orange-50 via-amber-50/60 to-orange-50 border border-brandOrange/25 shadow-2xs w-fit">
            <span class="relative flex h-2 w-2 flex-shrink-0">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brandOrange opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-brandOrange"></span>
            </span>
            <span class="text-xs font-black tracking-wider uppercase text-brandDarkBlue">Same-Day Dispatch &bull; <span class="text-brandOrange">Fridge Specialists</span></span>
          </div>
          <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-heading font-black tracking-tight leading-[1.18] text-slate-900">
            Reliable <span class="text-brandBlue">Refrigerator Repair</span> <br>&amp; Installation Services
          </h1>
          <p class="text-[14px] sm:text-base text-slate-700 max-w-xl leading-relaxed font-normal">
            Is your refrigerator not cooling, leaking water from the freezer, or experiencing noisy compressor faults? We repair French doors, side-by-sides, built-in column systems, and standalone freezers on the spot.
          </p>
          <div class="space-y-2.5 text-sm sm:text-base">
            <div class="flex items-center gap-2.5 text-slate-700 font-medium">
              <svg class="w-4 h-4 text-brandOrange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
              <span>Common start relays, fan motors, and control boards fully stocked</span>
            </div>
            <div class="flex items-center gap-2.5 text-slate-700 font-medium">
              <svg class="w-4 h-4 text-brandOrange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
              <span>Repair with written warranty on labour &amp; parts</span>
            </div>
          </div>
          <div class="flex pt-2">
            <a href="tel:9057178905" class="gtm-web-call bg-brandOrange hover:bg-brandOrangeHover text-white font-extrabold px-8 py-4 rounded-xl transition-all text-center flex items-center justify-center gap-2 cursor-pointer shadow-md">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
              Call 905-717-8905
            </a>
          </div>
        </div>

        <!-- Reusable Quote Form -->
        <div class="lg:col-span-5">
          <?php $defaultAppliance = 'Refrigerator'; include __DIR__ . '/../forms/quote-form.php'; ?>
        </div>
      </div>
    </section>

    <!-- TRUST PILLARS BAR -->
    <section class="bg-white border-b border-bordercolor py-6">
      <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="flex items-center justify-center gap-3">
          <div class="p-2 bg-slate-100 rounded-lg text-accent">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          </div>
          <span class="text-sm font-bold text-primary">Licensed & Insured</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2 bg-slate-100 rounded-lg text-accent">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-sm font-bold text-primary">Affordable Rates</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2 bg-slate-100 rounded-lg text-accent">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
          </div>
          <span class="text-sm font-bold text-primary">Same-Day Repair</span>
        </div>
        <div class="flex items-center justify-center gap-3">
          <div class="p-2 bg-slate-100 rounded-lg text-accent">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
          </div>
          <span class="text-sm font-bold text-primary">Skilled Technicians</span>
        </div>
      </div>
    </section>

    <!-- CONTENT / PROBLEMS SECTION -->
    <section class="py-16 max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-12">
      <div class="lg:col-span-8 space-y-12">
        <div class="space-y-4">
          <h2 class="text-2xl font-heading font-bold text-primary">Fridge Repair & Diagnostics</h2>
          <p class="text-slate-600 leading-relaxed text-sm md:text-base">
            Your refrigerator is the most vital appliance in your home, running continuously to protect your food supplies. When a compressor relay fails, frost clogs the evaporator, or a door seal gaps, temperatures quickly rise. Our licensed, local technicians carry original replacement parts to handle any breakdown.
          </p>
        </div>

        <!-- Image -->
        <div class="h-64 md:h-96 bg-slate-200 rounded-xl overflow-hidden flex items-center justify-center border border-bordercolor">
          <img src="../img/refrigerator-repair-service.webp" alt="Same-Day Refrigerator Repair and Diagnostic Details" title="Refrigerator & Freezer Diagnostics — Greater Toronto Area" width="798" height="448" loading="lazy" decoding="async" class="object-cover w-full h-full">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
          <!-- Left: Symptoms -->
          <div class="space-y-6">
            <h3 class="text-xl font-heading font-bold text-primary">Common Fridge Problems We Fix</h3>
            <ul class="space-y-3.5">
              <li class="flex items-start gap-2 text-sm text-slate-600">
                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-2 flex-shrink-0"></span>
                <span><strong>Not Cooling:</strong> Faulty evaporator fans, clogged defrost drain lines, or failed compressor start relays.</span>
              </li>
              <li class="flex items-start gap-2 text-sm text-slate-600">
                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-2 flex-shrink-0"></span>
                <span><strong>Leaking Water:</strong> Clogged defrost drain tube dripping water onto the interior floor or under the vegetable drawers.</span>
              </li>
              <li class="flex items-start gap-2 text-sm text-slate-600">
                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-2 flex-shrink-0"></span>
                <span><strong>Ice Maker Not Working:</strong> Blocked water inlet valve, frozen fill tube, or faulty modular ice maker assembly.</span>
              </li>
              <li class="flex items-start gap-2 text-sm text-slate-600">
                <span class="w-1.5 h-1.5 rounded-full bg-accent mt-2 flex-shrink-0"></span>
                <span><strong>Constant Buzzing/Humming:</strong> Failing evaporator fan motor or worn compressor motor coils.</span>
              </li>
            </ul>
          </div>

          <!-- Right: Models We Repair -->
          <div class="space-y-6">
            <h3 class="text-xl font-heading font-bold text-primary">Fridge Types We Service</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              We repair and install all configurations and major manufacturer brands:
            </p>
            <ul class="space-y-2 text-sm text-slate-700 font-semibold">
              <li class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                French Door & Side-by-Side Refrigerators
              </li>
              <li class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                Built-In Column & Bottom-Freezer Models
              </li>
              <li class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                Stand-Alone Freezers & Under-Counter Wine Coolers
              </li>
              <li class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                Top-Mount Freezer Refrigerators
              </li>
            </ul>
          </div>
        </div>

        <!-- DIAGNOSTIC & TROUBLESHOOTING GUIDE (AEO & RICH SNIPPET TABLE) -->
        <div class="space-y-4 pt-2">
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-bordercolor pb-3">
            <div>
              <span class="text-accent text-xs font-bold uppercase tracking-wider block mb-1">Quick Diagnostic Guide</span>
              <h3 class="text-xl sm:text-2xl font-heading font-bold text-primary">Common Refrigerator Symptoms & Solutions</h3>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg self-start sm:self-auto">
              <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              Service Call Fee Waived with Repair
            </span>
          </div>

          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            Use our field diagnostic matrix below to identify likely causes for your cooling, ice maker, or electrical issues before booking your technician:
          </p>

          <div class="overflow-x-auto rounded-2xl border border-bordercolor bg-white shadow-xs">
            <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[620px]">
              <thead class="bg-slate-50 border-b border-bordercolor text-primary font-heading font-bold uppercase tracking-wider text-[11px]">
                <tr>
                  <th scope="col" class="p-4">Observed Problem</th>
                  <th scope="col" class="p-4">Probable Root Cause</th>
                  <th scope="col" class="p-4">Certified Technician Action</th>
                  <th scope="col" class="p-4 text-center">Dispatch Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-slate-700">
                <tr class="hover:bg-slate-50/70 transition-colors">
                  <td class="p-4 font-semibold text-primary">
                    Fridge warm, but freezer cold
                    <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Airflow blocked or frost buildup</span>
                  </td>
                  <td class="p-4 text-slate-600">Faulty evaporator fan motor or defective defrost thermostat</td>
                  <td class="p-4 text-slate-600">Sensor load testing, coil thaw & genuine quality fan motor replacement</td>
                  <td class="p-4 text-center">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                      Prompt Same-Day
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition-colors">
                  <td class="p-4 font-semibold text-primary">
                    Water leaking under crisper drawers
                    <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Puddle inside bottom cabinet</span>
                  </td>
                  <td class="p-4 text-slate-600">Clogged, frozen, or cracked defrost drain tube</td>
                  <td class="p-4 text-slate-600">Thorough drain line flush, thermal thaw & drain trough reseal</td>
                  <td class="p-4 text-center">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                      Routine On-Site Fix
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition-colors">
                  <td class="p-4 font-semibold text-primary">
                    Clicking / buzzing sound every 3 mins
                    <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Compressor attempts start then clicks off</span>
                  </td>
                  <td class="p-4 text-slate-600">Burned PTC start relay, run capacitor, or compressor overload</td>
                  <td class="p-4 text-slate-600">Electrical ohm testing & genuine quality starter relay/capacitor replacement</td>
                  <td class="p-4 text-center">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                      Priority Dispatch
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition-colors">
                  <td class="p-4 font-semibold text-primary">
                    Ice maker stopped producing ice
                    <span class="block text-[11px] text-slate-400 font-normal mt-0.5">No ice in bucket or undersized cubes</span>
                  </td>
                  <td class="p-4 text-slate-600">Jammed ejector arm, blocked water inlet valve, or frozen line</td>
                  <td class="p-4 text-slate-600">Water pressure testing, dual solenoid replacement & cycle reset</td>
                  <td class="p-4 text-center">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                      In-Stock Genuine Parts
                    </span>
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/70 transition-colors">
                  <td class="p-4 font-semibold text-primary">
                    Excessive frost buildup on freezer walls
                    <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Snowy frost coating food packages</span>
                  </td>
                  <td class="p-4 text-slate-600">Torn magnetic door gasket or failed defrost heater element</td>
                  <td class="p-4 text-slate-600">Door alignment & gasket replacement or defrost heater repair</td>
                  <td class="p-4 text-center">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                      Written Warranty
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-4 bg-slate-50 rounded-xl border border-bordercolor flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-600">
            <span class="flex items-center gap-2">
              <span class="text-accent font-bold">🛡️ Written Warranty:</span>
              All completed refrigerator repairs include genuine quality parts & technician labour warranty.
            </span>
            <a href="tel:9057178905" class="font-bold text-accent hover:underline flex items-center gap-1 flex-shrink-0">
              Book Diagnosis Window &rarr;
            </a>
          </div>
        </div>

        <!-- WHY CHOOSE US BENTO STYLE -->
        <div class="space-y-6 pt-6">
          <h3 class="text-xl font-heading font-bold text-primary text-center">Quality & Reliable Services at Reasonable Prices</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 bg-slate-900 text-white rounded-xl space-y-3">
              <h4 class="font-heading font-bold text-lg text-accent">Time</h4>
              <p class="text-xs text-slate-300 leading-relaxed">
                We understand how valuable your time is. That's why we offer same-day appliance repair services. We arrive on time, respecting your schedule so you can return to normal routines.
              </p>
            </div>
            <div class="p-6 bg-white border border-bordercolor rounded-xl space-y-3 shadow-sm">
              <h4 class="font-heading font-bold text-lg text-primary">Quality</h4>
              <p class="text-xs text-slate-500 leading-relaxed">
                Our technicians bring factory certification and original parts. We aim to identify and solve the root cause of the malfunction by the end of the appointment.
              </p>
            </div>
            <div class="p-6 bg-white border border-bordercolor rounded-xl space-y-3 shadow-sm">
              <h4 class="font-heading font-bold text-lg text-primary">Price</h4>
              <p class="text-xs text-slate-500 leading-relaxed">
                We maintain complete transparency with flat-rate quotes presented upfront after diagnostic checks. No hidden charges or surprise hourly fees.
              </p>
            </div>
          </div>
        </div>

      </div>

      <!-- SIDEBAR -->
      <aside class="lg:col-span-4 space-y-8">
        <!-- GTA Areas Widget (Clean & Natural Semantic Linking) -->
        <div class="bg-white border border-bordercolor rounded-xl p-6 shadow-sm space-y-4">
          <h4 class="font-heading font-bold text-primary text-base border-b border-slate-100 pb-2">Fridge Repair Service Areas</h4>
          <p class="text-xs text-slate-500 leading-relaxed">Same-day technician dispatch across:</p>
          <div class="grid grid-cols-2 gap-2 text-xs font-semibold text-secondary">
            <a href="../locations/toronto/refrigerator-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Toronto</a>
            <a href="../locations/mississauga-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Mississauga</a>
            <a href="../locations/brampton-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Brampton</a>
            <a href="../locations/vaughan-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Vaughan</a>
            <a href="../locations/hamilton-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Hamilton</a>
            <a href="../locations/oakville-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Oakville</a>
            <a href="../locations/barrie-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Barrie</a>
            <a href="../locations/burlington-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Burlington</a>
            <a href="../locations/milton-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Milton</a>
            <a href="../locations/oshawa-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Oshawa</a>
            <a href="../locations/pickering-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Pickering</a>
            <a href="../locations/ajax-appliance-repair" class="flex items-center gap-1.5 hover:text-brandOrange transition-colors"><span class="w-1.5 h-1.5 rounded-full bg-accent flex-shrink-0"></span> Ajax</a>
          </div>
          <a href="../locations" class="block bg-primary text-white font-bold py-2.5 rounded-lg text-center text-xs hover:bg-brandDarkBlue transition-colors cursor-pointer">
            View All 20+ Service Cities &rarr;
          </a>
          <div class="pt-3 border-t border-slate-100 text-xs text-slate-600 leading-relaxed">
            Deciding whether to fix or replace? Read our <a href="../blog/refrigerator-repair-cost-toronto" class="text-brandBlue font-semibold hover:underline">Toronto Refrigerator Repair vs Replace Guide &rarr;</a>
          </div>
        </div>

        <!-- Brands Widget -->
        <div class="bg-white border border-bordercolor rounded-xl p-6 shadow-sm space-y-4">
          <h4 class="font-heading font-bold text-primary text-base border-b border-slate-100 pb-2">Brands We Repair</h4>
          <p class="text-xs text-slate-500 leading-relaxed">Expert service &amp; genuine quality parts for:</p>
          <div class="grid grid-cols-3 gap-2.5 text-center text-[11px] font-bold">
            <a href="<?php echo $base_url; ?>brands/samsung-appliance-repair" class="brand-link-pill brand-link-samsung" title="Samsung Refrigerator Repair">Samsung</a>
            <a href="<?php echo $base_url; ?>brands/lg-appliance-repair" class="brand-link-pill brand-link-lg" title="LG Refrigerator Repair">LG</a>
            <a href="<?php echo $base_url; ?>brands/bosch-appliance-repair" class="brand-link-pill brand-link-bosch" title="Bosch Refrigerator Repair">Bosch</a>
            <span class="p-2 border border-slate-100 rounded text-slate-500 bg-slate-50/50 flex items-center justify-center">Sub-Zero</span>
            <a href="<?php echo $base_url; ?>brands/whirlpool-appliance-repair" class="brand-link-pill brand-link-whirlpool" title="Whirlpool Refrigerator Repair">Whirlpool</a>
            <span class="p-2 border border-slate-100 rounded text-slate-500 bg-slate-50/50 flex items-center justify-center">KitchenAid</span>
          </div>
          <a href="<?php echo $base_url; ?>brands" class="text-[11px] font-bold text-brandOrange hover:underline block text-center pt-2 border-t border-slate-100">All Appliance Brands &rarr;</a>
        </div>
      </aside>
    </section>

    <!-- FAQS ACCORDION -->
    <section class="bg-slate-50 border-y border-bordercolor py-16">
      <div class="max-w-4xl mx-auto px-4 space-y-8">
        <div class="text-center space-y-2">
          <h3 class="text-xs uppercase tracking-widest text-brandOrange font-extrabold">Got Questions?</h3>
          <h2 class="text-2xl sm:text-3xl font-heading font-bold text-primary">Refrigerator Repair FAQ – GTA</h2>
        </div>
        
        <div class="space-y-4">
          <!-- FAQ 1 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. How much does refrigerator repair cost in the Greater Toronto Area?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              The cost of refrigerator repair depends on the problem, appliance model, and parts required. A minor repair, such as replacing a sensor or thermostat, will generally cost less than a major component such as a compressor. For an accurate estimate, our technician can diagnose the issue and explain the repair options before work begins.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. Why is my fridge running but not cooling?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              If your refrigerator is running but not cooling properly, several issues could be responsible. Common causes include dirty condenser coils, a faulty thermostat, a problem with the evaporator fan, or a failing compressor. If the temperature continues to rise, have your refrigerator inspected promptly — our refrigerator repair technicians in Toronto can quickly diagnose the issue.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. Is it worth repairing an old refrigerator or should I replace it?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              It depends on the refrigerator's age, condition, repair cost, and the price of a replacement. If the appliance is relatively new and the problem is a straightforward component failure, repair is often a practical choice. For an older refrigerator requiring an expensive major repair, replacement may make more financial sense. A technician can help you compare your options during a refrigerator repair service visit in Toronto.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. Do you repair built-in and counter-depth refrigerators?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              Yes. We service many types of refrigerators, including built-in and counter-depth models. Our technicians can diagnose problems with cooling, temperature control, ice makers, water systems, and other components. If you need service for a built-in or counter-depth model, our refrigerator repair technicians in Toronto can help.
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. How long does a refrigerator repair take?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              The repair time depends on the problem and whether a replacement part is needed. Many common refrigerator problems can be diagnosed and repaired during the same service visit when the required part is available. We also offer same-day service options in the Greater Toronto Area, subject to availability.
            </div>
          </div>

          <!-- FAQ 6 -->
          <div class="bg-white border border-bordercolor rounded-xl overflow-hidden shadow-sm">
            <button class="w-full px-6 py-5 text-left font-semibold text-primary flex justify-between items-center hover:text-accent focus:outline-none transition-colors" onclick="toggleFaq(this)">
              <span>Q. What are the signs of a refrigerant leak in a refrigerator?</span>
              <svg class="w-5 h-5 text-slate-400 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div class="hidden px-6 pb-5 text-xs md:text-sm text-slate-600 leading-relaxed">
              Possible signs include poor cooling, unusual hissing or bubbling sounds, or areas of the refrigerator becoming warmer than normal. Refrigerant-related problems should be diagnosed and handled by a qualified professional. If you notice these symptoms, contact our refrigerator repair technicians in Toronto for a professional inspection.
            </div>
          </div>
        </div>

        <!-- Post-FAQ CTA & Trust Line -->
        <div class="mt-10 text-center space-y-4">
          <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
            <a href="tel:<?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '905-717-8905'; ?>"
              class="gtm-web-call inline-flex items-center justify-center gap-2.5 bg-brandOrange hover:bg-orange-600 text-white font-extrabold px-6 py-3.5 sm:px-8 sm:py-4 rounded-xl text-xs sm:text-sm md:text-base shadow-lg hover:shadow-xl transition-all uppercase tracking-wide w-full sm:w-auto">
              <svg class="w-5 h-5 animate-pulse flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
              </svg>
              <span class="whitespace-nowrap">Still Have Questions? Call <?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '905-717-8905'; ?></span>
            </a>
            <a href="<?php echo $base_url; ?>schedule"
              class="gtm-web-lead inline-flex items-center justify-center gap-2.5 bg-primary hover:bg-brandDarkBlue text-white font-extrabold px-6 py-3.5 sm:px-8 sm:py-4 rounded-xl text-xs sm:text-sm md:text-base shadow-lg hover:shadow-xl transition-all uppercase tracking-wide w-full sm:w-auto">
              <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span class="whitespace-nowrap">Schedule Repair</span>
            </a>
          </div>
          <p class="text-xs text-slate-700 font-semibold flex items-center justify-center gap-2 flex-wrap pt-1">
            <span>🛡️ Service Call Fee Waived With Repairs</span>
            <span class="text-slate-400">•</span>
            <span>Speak Directly With a Technician</span>
            <span class="text-slate-400">•</span>
            <span>Same-Day Availability</span>
          </p>
        </div>

      </div>
    </section>

    <!-- UNIFIED CUSTOMER REVIEWS -->
    <?php include __DIR__ . '/../reviews-widget.php'; ?>
  </main>

<?php include __DIR__ . '/../footer.php'; ?>
