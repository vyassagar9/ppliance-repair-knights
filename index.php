<?php
require_once __DIR__ . '/config.php';

$base_url = defined('BASE_URL') ? BASE_URL : './';
$page_title = 'Same-Day Appliance Repair in GTA | Appliance Repair Knights';
$page_description = 'Fast, same-day appliance repair across the GTA, Kitchener-Waterloo & Hamilton. Certified technicians, upfront pricing & warranty. Book your repair today!';
$canonical_url = 'https://www.appliancerepairknights.com/';

// Unified Homepage Schema (@graph: Single LocalBusiness + Service + FAQPage)
$custom_head_schema = '
  <!-- Unified JSON-LD LocalBusiness, Service & FAQPage Schema for Homepage -->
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
        "currenciesAccepted": "CAD",
        "paymentAccepted": "Cash, Credit Card, Debit Card, Interac e-Transfer",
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
          "latitude": 43.6487,
          "longitude": -79.3817
        },
        "aggregateRating": {
          "@type": "AggregateRating",
          "ratingValue": "' . GMB_RATING_VALUE . '",
          "reviewCount": "' . GMB_REVIEW_COUNT . '"
        },
        "openingHoursSpecification": [
          {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            "opens": "08:00",
            "closes": "20:00"
          }
        ],
        "knowsAbout": [
          "Refrigerator Repair",
          "Washing Machine Repair",
          "Coffee Machine Repair",
          "Dryer Repair",
          "Dishwasher Repair",
          "Stove and Oven Repair",
          "Microwave Repair",
          "Samsung Appliance Repair",
          "LG Appliance Repair",
          "Whirlpool Appliance Repair",
          "Bosch Appliance Repair"
        ],
        "areaServed": [
          "Toronto", "Mississauga", "Brampton", "Caledon", "Vaughan", "Markham", "Oakville", 
          "Scarborough", "Richmond Hill", "Milton", "Burlington", "Hamilton", "Kitchener", 
          "Waterloo", "Cambridge", "Guelph", "Barrie", "Oshawa", "Ajax", "Pickering"
        ]
      },
      {
        "@type": "Service",
        "name": "Same-Day Appliance Repair",
        "provider": {
          "@id": "https://www.appliancerepairknights.com/#organization"
        },
        "areaServed": "Greater Toronto Area & Southern Ontario",
        "hasOfferCatalog": {
          "@type": "OfferCatalog",
          "name": "Appliance Repair Services",
          "itemListElement": [
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Refrigerator Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Washing Machine Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Coffee Machine Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Dryer Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Dishwasher Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Oven & Stove Repair"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Microwave Repair"}}
          ]
        }
      },
      {
        "@type": "FAQPage",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "How quickly can an appliance repair technician near me arrive?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Our mobile technicians are stationed throughout the Greater Toronto Area for prompt same-day service based on daily schedule availability. When you need appliance repair near you, our priority dispatch coordinates directly with you to arrange a fast, on-time service visit with fully equipped mobile units."
            }
          },
          {
            "@type": "Question",
            "name": "What is your pricing model and service call fee?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "We provide transparent upfront flat-rate pricing with zero hidden fees. The diagnostic service call fee is completely waived off with any completed appliance repair!"
            }
          },
          {
            "@type": "Question",
            "name": "What warranty do you offer on repairs?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "All repairs performed by Appliance Repair Knights come with a written warranty covering both genuine quality replacement parts and technician labour."
            }
          },
          {
            "@type": "Question",
            "name": "Do you carry replacement parts in your service vehicles?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes! Our service vans are fully stocked with common factory-grade quality replacement parts for Bosch, GE Appliances, KitchenAid, Frigidaire, Maytag, Sub-Zero, Miele and Samsung appliances to complete most repairs on the spot."
            }
          }
        ]
      }
    ]
  }
  </script>
';

include 'head.php';
?>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-brandOrange selection:text-white">

  <?php
  $base_url = defined('BASE_URL') ? BASE_URL : './';
  $current_page = 'home';
  include 'header.php';
  ?>

  <main>
    <!-- HERO SECTION 1 (WITH ENQUIRY FORM & INTEGRATED TRUST PILLARS) -->
    <section
      class="bg-gradient-to-b from-slate-50 via-white to-slate-50 pt-8 sm:pt-10 lg:pt-12 pb-5 sm:pb-6 border-b border-brandBorder relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

          <!-- Hero Left Column: Minimalist Headline, Badges & CTAs (7 cols) -->
          <div class="lg:col-span-7 space-y-5 flex flex-col justify-center">

            <!-- Hero Pill Badge: Fast • Reliable • Professional -->
            <div
              class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-gradient-to-r from-orange-50 via-amber-50/60 to-orange-50 border border-brandOrange/25 shadow-sm w-fit hover:border-brandOrange/40 transition-all">
              <span class="relative flex h-2 w-2 flex-shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brandOrange opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-brandOrange"></span>
              </span>
              <div class="flex items-center gap-2 text-xs font-black tracking-wider uppercase">
                <span class="text-brandOrange">Fast</span>
                <span class="w-1 h-1 rounded-full bg-brandOrange/40"></span>
                <span class="text-brandDarkBlue">Reliable</span>
                <span class="w-1 h-1 rounded-full bg-brandOrange/40"></span>
                <span class="text-brandBlue">Professional</span>
              </div>
            </div>

            <h1
              class="text-3xl sm:text-4xl md:text-5xl font-heading font-black text-brandDarkBlue tracking-tight leading-[1.15]">
              Same-Day Appliance Repair Services in the <span class="text-brandBlue">Greater Toronto Area</span>
            </h1>

            <p class="text-slate-600 text-base md:text-lg max-w-xl font-normal leading-relaxed">
              Looking for reliable appliance repair near you? We serve homeowners across the Greater Toronto Area &amp; Southern Ontario with fast, certified, same-day repairs backed by warranty.
            </p>

            <!-- Minimalist Trust Highlights Bar with Highlighted Repair with Warranty Badge -->
            <div
              class="flex flex-wrap items-center gap-2 sm:gap-2.5 text-xs sm:text-sm text-slate-700 font-semibold pt-1">
              <div
                class="inline-flex items-center gap-1.5 bg-slate-100/90 text-slate-800 px-3 py-1.5 rounded-full border border-slate-200/80 shadow-2xs">
                <span class="text-amber-400 text-sm">★</span>
                <span class="font-extrabold text-slate-900">5.0/5</span>
                <span class="text-slate-500 font-medium text-xs">(Google Rated)</span>
              </div>
              <div
                class="inline-flex items-center gap-1.5 bg-slate-100/90 text-slate-800 px-3 py-1.5 rounded-full border border-slate-200/80 shadow-2xs">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Service Call Fee Waived with Repair</span>
              </div>
              <!-- Highlighted Repair with Warranty Shield Badge -->
              <div
                class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-900 px-3.5 py-1.5 rounded-full border border-emerald-200/90 shadow-xs font-extrabold">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                  </path>
                </svg>
                <span>Repair With Warranty</span>
                <span
                  class="text-[10px] bg-emerald-600 text-white font-extrabold px-1.5 py-0.5 rounded-md uppercase tracking-wider">Parts
                  & Labour</span>
              </div>
            </div>

            <!-- Main Hero Action Buttons -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-3 pt-2">
              <a href="#enquiry-form"
                class="bg-brandOrange hover:bg-brandOrangeHover text-white font-extrabold px-2.5 sm:px-6 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-base transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-1.5 sm:gap-2 uppercase tracking-wide whitespace-nowrap">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                BOOK REPAIR
              </a>
              <a href="tel:9057178905"
                class="gtm-web-call bg-brandDarkBlue hover:bg-brandNavy text-white font-extrabold px-2.5 sm:px-6 py-3 sm:py-3.5 rounded-xl text-[11px] sm:text-base transition-all shadow-md flex items-center justify-center gap-1.5 sm:gap-2 uppercase tracking-wide whitespace-nowrap">
                <svg class="w-4 h-4 flex-shrink-0 text-brandOrange pointer-events-none" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z">
                  </path>
                </svg>
                <span class="sm:hidden">Call for Repair</span><span class="hidden sm:inline">Call for Fast Repair</span>
              </a>
            </div>

          </div>

          <!-- Hero Right Column: ENQUIRY FORM CARD (5 cols) -->
          <div id="enquiry-form" class="lg:col-span-5 flex flex-col justify-center">
            <?php include __DIR__ . '/forms/quote-form.php'; ?>
          </div>

        </div>

        <!-- INTEGRATED TRUST PILLARS BAR (VERTICALLY CENTERED & BALANCED) -->
        <div class="mt-6 sm:mt-7 pt-3.5 sm:pt-4 border-t border-slate-200/80">
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3.5 md:gap-4">

            <!-- Pillar 1: Same-Day Repair Service (Primary Focus) -->
            <div class="group flex items-center gap-2.5 sm:gap-3 py-2.5 sm:py-3 px-3 sm:px-3.5 rounded-xl sm:rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:border-brandOrange/40 hover:shadow-md transition-all h-full">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-orange-50 border border-orange-100/80 text-brandOrange flex-shrink-0 flex items-center justify-center group-hover:bg-brandOrange group-hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div class="min-w-0 text-left">
                <span class="block text-xs sm:text-sm font-extrabold text-brandDarkBlue leading-tight group-hover:text-brandBlue transition-colors">Same-Day Repair Service</span>
              </div>
            </div>

            <!-- Pillar 2: Highly Skilled Technicians -->
            <div class="group flex items-center gap-2.5 sm:gap-3 py-2.5 sm:py-3 px-3 sm:px-3.5 rounded-xl sm:rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:border-brandOrange/40 hover:shadow-md transition-all h-full">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-orange-50 border border-orange-100/80 text-brandOrange flex-shrink-0 flex items-center justify-center group-hover:bg-brandOrange group-hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
              </div>
              <div class="min-w-0 text-left">
                <span class="block text-xs sm:text-sm font-extrabold text-brandDarkBlue leading-tight group-hover:text-brandBlue transition-colors">Highly Skilled Technicians</span>
              </div>
            </div>

            <!-- Pillar 3: All Major Brands -->
            <div class="group flex items-center gap-2.5 sm:gap-3 py-2.5 sm:py-3 px-3 sm:px-3.5 rounded-xl sm:rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:border-brandOrange/40 hover:shadow-md transition-all h-full">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-orange-50 border border-orange-100/80 text-brandOrange flex-shrink-0 flex items-center justify-center group-hover:bg-brandOrange group-hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
              </div>
              <div class="min-w-0 text-left">
                <span class="block text-xs sm:text-sm font-extrabold text-brandDarkBlue leading-tight group-hover:text-brandBlue transition-colors">All Major Brands</span>
              </div>
            </div>

            <!-- Pillar 4: Affordable Rates -->
            <div class="group flex items-center gap-2.5 sm:gap-3 py-2.5 sm:py-3 px-3 sm:px-3.5 rounded-xl sm:rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:border-brandOrange/40 hover:shadow-md transition-all h-full">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-orange-50 border border-orange-100/80 text-brandOrange flex-shrink-0 flex items-center justify-center group-hover:bg-brandOrange group-hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div class="min-w-0 text-left">
                <span class="block text-xs sm:text-sm font-extrabold text-brandDarkBlue leading-tight group-hover:text-brandBlue transition-colors">Affordable Rates</span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>

    <!-- SECTION 1: WE REPAIR ALL MAJOR APPLIANCES (GOOGLE STORE STYLE CAROUSEL) -->
    <section class="py-16 bg-white border-b border-brandBorder" id="services">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header (Centered with Brand Orange Accent) -->
        <div class="max-w-3xl mx-auto text-center mb-10">
          <span class="text-brandOrange font-extrabold text-xs uppercase tracking-widest block mb-1">SAME-DAY LOCAL DISPATCH</span>
          <h2 class="text-2xl sm:text-4xl font-heading font-black text-brandDarkBlue tracking-tight mb-2">
            We Repair All Major Appliances
          </h2>
          <p class="text-slate-600 text-xs sm:text-base max-w-2xl mx-auto mb-4 font-medium">
            Fast, reliable diagnostic &amp; repair services across the Greater Toronto Area. Diagnostic fee waived with repair.
          </p>
          <div class="w-20 h-1 bg-brandOrange mx-auto rounded-full"></div>
        </div>

        <style>
          /* Strict Google Store Carousel Styling - 6 Boxes Desktop Layout */
          .google-carousel-wrap {
            position: relative;
            width: 100%;
          }
          .google-carousel-track {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 16px !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            scroll-behavior: smooth !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
            padding: 6px 4px 20px 4px !important;
          }
          .google-carousel-track::-webkit-scrollbar {
            display: none !important;
          }
          
          /* Card Sizing: 6-Box Layout on Desktop */
          .google-card {
            flex: 0 0 200px !important;
            width: 200px !important;
            min-width: 200px !important;
            max-width: 200px !important;
            text-decoration: none !important;
            display: flex !important;
            flex-direction: column !important;
            transition: transform 0.25s ease;
            box-sizing: border-box !important;
          }
          @media (min-width: 640px) {
            .google-card {
              flex: 0 0 calc((100% - 48px) / 4) !important;
              width: calc((100% - 48px) / 4) !important;
              min-width: calc((100% - 48px) / 4) !important;
              max-width: calc((100% - 48px) / 4) !important;
            }
          }
          @media (min-width: 1024px) {
            .google-card {
              flex: 0 0 calc((100% - 80px) / 6) !important;
              width: calc((100% - 80px) / 6) !important;
              min-width: calc((100% - 80px) / 6) !important;
              max-width: calc((100% - 80px) / 6) !important;
            }
          }
          .google-card:hover {
            transform: translateY(-4px);
          }
          
          /* Top Image Stage - Crisp White Isolated Product Box */
          .google-card-stage {
            width: 100%;
            aspect-ratio: 1 / 1;
            height: auto;
            border-radius: 12px;
            background: #ffffff;
            position: relative;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box !important;
          }
          .google-card:hover .google-card-stage {
            background-color: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 10px 24px rgba(10, 46, 82, 0.1);
          }
          .google-img-box {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
          }
          .google-img-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transform: scale(1);
            transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
          }
          .google-card:hover .google-img-box img {
            transform: scale(1.05);
          }

          /* Floating Circular Arrows matching Google Store Reference */
          .google-floating-arrow {
            position: absolute;
            top: 112px;
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #dadce0;
            box-shadow: 0 3px 12px rgba(60, 64, 67, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #202124;
            cursor: pointer;
            z-index: 30;
            transition: all 0.2s ease;
          }
          .google-floating-arrow:hover {
            background: #ffffff;
            color: #1a73e8;
            border-color: #1a73e8;
            box-shadow: 0 5px 16px rgba(26, 115, 232, 0.25);
            transform: translateY(-50%) scale(1.08);
          }
          .google-floating-arrow:active {
            transform: translateY(-50%) scale(0.95);
          }

          /* Mobile: 2-column box grid with no horizontal scroll */
          @media (max-width: 639px) {
            .google-carousel-track {
              display: grid !important;
              grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
              gap: 12px !important;
              overflow-x: visible !important;
              overflow-y: visible !important;
              padding: 6px 0 12px 0 !important;
            }
            .google-card {
              flex: none !important;
              width: 100% !important;
              min-width: 0 !important;
              max-width: none !important;
              background: #ffffff;
              border: 1px solid #e5e7eb;
              border-radius: 12px;
              padding: 8px;
              box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            }
            .google-card:last-child:nth-child(odd) {
              grid-column: 1 / -1 !important;
            }
            .google-card-stage {
              height: auto !important;
              aspect-ratio: 1 / 1 !important;
              padding: 8px !important;
              border: none !important;
              box-shadow: none !important;
              border-radius: 8px !important;
            }
            .google-card:last-child:nth-child(odd) .google-card-stage {
              aspect-ratio: 16 / 9 !important;
            }
            .google-img-box {
              border-radius: 8px !important;
            }
            .google-card > div:last-child {
              padding-top: 8px !important;
              text-align: center !important;
            }
            .google-card h3 {
              font-size: 13px !important;
              line-height: 1.3 !important;
            }
            .google-card h3 + div {
              display: none !important;
            }
            .google-floating-arrow {
              display: none !important;
            }
          }
        </style>

        <div class="google-carousel-wrap">
          
          <!-- Prev Floating Circular Button (Floating Left) -->
          <button type="button" id="slider-prev-btn" onclick="slideGoogleCarousel('prev')" aria-label="Previous Appliance Services"
            class="google-floating-arrow -left-3 sm:-left-5 opacity-0 pointer-events-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
          </button>

          <!-- Next Floating Circular Button (Floating Right - Exact Google Store Arrow) -->
          <button type="button" id="slider-next-btn" onclick="slideGoogleCarousel('next')" aria-label="Next Appliance Services"
            class="google-floating-arrow -right-3 sm:-right-5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
          </button>

          <!-- Google Store Carousel Track (5 Boxes Layout) -->
          <div id="services-slider-track" class="google-carousel-track">
            
            <!-- 1. Refrigerator -->
            <a href="<?php echo $base_url; ?>services/fridge-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-refrigerator.webp" alt="Refrigerator Repair in the Greater Toronto Area" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Refrigerator Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Refrigerator</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 2. Stove & Oven -->
            <a href="<?php echo $base_url; ?>services/stove-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-stove.webp" alt="Oven and Stove Repair GTA" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Stove &amp; Oven Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Stove &amp; Oven</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 3. Coffee Machine -->
            <a href="<?php echo $base_url; ?>services/coffee-machine-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-coffee.webp" alt="Coffee Machine Repair Service Toronto" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Coffee Machine Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-brandOrange group-hover:text-brandOrangeHover transition-colors mt-1.5">
                  <span>Explore Coffee Repair</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 4. Washer -->
            <a href="<?php echo $base_url; ?>services/washer-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-washer.webp" alt="Washing Machine Repair GTA" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Washer Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Washer</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 5. Dryer -->
            <a href="<?php echo $base_url; ?>services/dryer-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-dryer.webp" alt="Clothes Dryer Repair Service" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Dryer Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Dryer</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 6. Dishwasher -->
            <a href="<?php echo $base_url; ?>services/dishwasher-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-dishwasher.webp" alt="Dishwasher Diagnostic and Repair" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Dishwasher Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Dishwasher</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

            <!-- 7. Microwave -->
            <a href="<?php echo $base_url; ?>services/microwave-repair" class="google-card group">
              <div class="google-card-stage">
                <div class="google-img-box">
                  <img src="img/service-card-microwave.webp" alt="Microwave Oven Repair Toronto" width="500" height="500" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="pt-3 text-center">
                <h3 class="font-heading font-extrabold text-slate-900 text-[16px] group-hover:text-brandOrange transition-colors leading-snug">Microwave Repair</h3>
                <div class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-[#1a73e8] group-hover:text-brandOrange transition-colors mt-1.5">
                  <span>Explore Microwave</span>
                  <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </div>
              </div>
            </a>

          </div>
        </div>

        <!-- Google Store Carousel JavaScript Engine -->
        <script>
          window.slideGoogleCarousel = function(direction) {
            var track = document.getElementById('services-slider-track');
            if (!track) return;
            var firstCard = track.querySelector('.google-card');
            var step = firstCard ? (firstCard.offsetWidth + 16) : 220;
            track.scrollBy({
              left: direction === 'next' ? step : -step,
              behavior: 'smooth'
            });
          };

          window.updateGoogleCarouselButtons = function() {
            var track = document.getElementById('services-slider-track');
            var prevBtn = document.getElementById('slider-prev-btn');
            var nextBtn = document.getElementById('slider-next-btn');
            if (!track) return;

            var scrollLeft = track.scrollLeft;
            var maxScroll = track.scrollWidth - track.clientWidth;
            var isAtStart = scrollLeft <= 10;
            var isAtEnd = scrollLeft >= (maxScroll - 15);

            if (prevBtn) {
              prevBtn.style.opacity = isAtStart ? '0' : '1';
              prevBtn.style.pointerEvents = isAtStart ? 'none' : 'auto';
            }
            if (nextBtn) {
              nextBtn.style.opacity = isAtEnd ? '0' : '1';
              nextBtn.style.pointerEvents = isAtEnd ? 'none' : 'auto';
            }
          };

          document.addEventListener('DOMContentLoaded', function () {
            var track = document.getElementById('services-slider-track');
            if (!track) return;

            track.addEventListener('scroll', window.updateGoogleCarouselButtons, { passive: true });
            window.addEventListener('resize', window.updateGoogleCarouselButtons, { passive: true });

            // Smooth touch and drag support
            var isDown = false;
            var startX = 0;
            var scrollStart = 0;
            var hasDragged = false;

            track.addEventListener('mousedown', function (e) {
              isDown = true;
              hasDragged = false;
              startX = e.pageX - track.offsetLeft;
              scrollStart = track.scrollLeft;
              track.style.cursor = 'grabbing';
            });

            window.addEventListener('mouseup', function () {
              if (!isDown) return;
              isDown = false;
              if (track) track.style.cursor = 'grab';
              setTimeout(function () { hasDragged = false; }, 50);
            });

            track.addEventListener('mousemove', function (e) {
              if (!isDown) return;
              var x = e.pageX - track.offsetLeft;
              var walk = x - startX;
              if (Math.abs(walk) > 5) {
                hasDragged = true;
                e.preventDefault();
                track.scrollLeft = scrollStart - (walk * 1.4);
              }
            });

            // Prevent link navigation if drag occurred
            var links = track.querySelectorAll('a');
            links.forEach(function (link) {
              link.addEventListener('click', function (e) {
                if (hasDragged) {
                  e.preventDefault();
                  e.stopPropagation();
                }
              });
            });

            window.updateGoogleCarouselButtons();
          });

          // Run immediately in case DOM is already ready
          setTimeout(function() {
            if (window.updateGoogleCarouselButtons) {
              window.updateGoogleCarouselButtons();
            }
          }, 150);
        </script>

      </div>
    </section>

    <!-- SECTION 2: WHY CHOOSE APPLIANCE REPAIR KNIGHTS? (UNMATCHED QUALITY) -->
    <section class="py-16 bg-slate-50 border-b border-brandBorder" id="why-choose-us">
      <div class="max-w-7xl mx-auto px-4 text-center">

        <span class="text-brandOrange font-extrabold text-xs uppercase tracking-widest block mb-1">UNMATCHED
          QUALITY</span>
        <h2 class="text-2xl sm:text-4xl font-heading font-black text-brandDarkBlue tracking-tight mb-2">
          Fast, Fair, and Finished Properly
        </h2>
        <p class="text-slate-600 text-xs sm:text-base max-w-2xl mx-auto mb-4 font-medium">
          We built our local service dispatch to resolve appliance breakdowns on the same day. No hold times, no vague
          schedules. Just reliable local technicians.
        </p>
        <div class="w-20 h-1 bg-brandOrange mx-auto mb-12 rounded-full"></div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 text-center">

          <!-- Feature 1: Same-Day Service -->
          <div
            class="bg-white p-4 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm hover-lift flex flex-col items-center text-center">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center mb-3 sm:mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="font-heading font-bold text-brandDarkBlue text-sm sm:text-lg leading-snug">Same-Day Service</h3>
          </div>

          <!-- Feature 2: Transparent Fixed Pricing -->
          <div
            class="bg-white p-4 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm hover-lift flex flex-col items-center text-center">
            <div
              class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center mb-3 sm:mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
              </svg>
            </div>
            <h3 class="font-heading font-bold text-brandDarkBlue text-sm sm:text-lg leading-snug">Transparent Fixed Pricing</h3>
          </div>

          <!-- Feature 3: Licensed and Insured -->
          <div
            class="bg-white p-4 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm hover-lift flex flex-col items-center text-center">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brandBlue/10 text-brandBlue flex items-center justify-center mb-3 sm:mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                </path>
              </svg>
            </div>
            <h3 class="font-heading font-bold text-brandDarkBlue text-sm sm:text-lg leading-snug">Licensed and Insured</h3>
          </div>

          <!-- Feature 4: Written Warranty -->
          <div
            class="bg-white p-4 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm hover-lift flex flex-col items-center text-center">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-purple-500/10 text-purple-600 flex items-center justify-center mb-3 sm:mb-4">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                </path>
              </svg>
            </div>
            <h3 class="font-heading font-bold text-brandDarkBlue text-sm sm:text-lg leading-snug">Written Warranty</h3>
          </div>

        </div>

      </div>
    </section>


    <!-- SECTION 3: BRANDS WE REPAIR (DUAL DIRECTION INFINITE MARQUEE TICKER) -->
    <style>
      @keyframes brandSlideLeft {
        0% {
          transform: translate3d(0, 0, 0);
        }

        100% {
          transform: translate3d(-50%, 0, 0);
        }
      }

      @keyframes brandSlideRight {
        0% {
          transform: translate3d(-50%, 0, 0);
        }

        100% {
          transform: translate3d(0, 0, 0);
        }
      }

      .brand-track-left {
        display: flex !important;
        width: max-content !important;
        animation: brandSlideLeft 20s linear infinite !important;
        will-change: transform;
      }

      .brand-track-right {
        display: flex !important;
        width: max-content !important;
        animation: brandSlideRight 22s linear infinite !important;
        will-change: transform;
      }

      .brand-track-left:hover,
      .brand-track-right:hover {
        animation-play-state: paused !important;
      }

      /* Authentic Brand Badges Styling */
      .brand-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        padding: 0.55rem 1.25rem !important;
        border-radius: 9999px !important;
        font-family: inherit !important;
        font-weight: 800 !important;
        font-size: 0.8125rem !important;
        letter-spacing: 0.05em !important;
        text-transform: uppercase !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        cursor: default !important;
        white-space: nowrap !important;
        border-width: 1.5px !important;
        border-style: solid !important;
      }
      .brand-pill .brand-dot {
        width: 7px !important;
        height: 7px !important;
        border-radius: 9999px !important;
        flex-shrink: 0 !important;
        transition: transform 0.25s ease, background-color 0.25s ease !important;
      }
      .brand-pill:hover {
        transform: translateY(-2px) scale(1.03) !important;
        box-shadow: 0 6px 18px rgba(10, 46, 82, 0.12) !important;
      }
      .brand-pill:hover .brand-dot {
        transform: scale(1.25) !important;
      }

      /* Specific Brand Color Palettes */
      .brand-samsung { color: #034ea2 !important; border-color: #c8daf2 !important; background: #f0f5fc !important; }
      .brand-samsung .brand-dot { background: #034ea2 !important; }
      .brand-samsung:hover { background: #034ea2 !important; color: #ffffff !important; border-color: #034ea2 !important; }
      .brand-samsung:hover .brand-dot { background: #ffffff !important; }

      .brand-lg { color: #a50034 !important; border-color: #fad0dc !important; background: #fdf0f4 !important; }
      .brand-lg .brand-dot { background: #a50034 !important; }
      .brand-lg:hover { background: #a50034 !important; color: #ffffff !important; border-color: #a50034 !important; }
      .brand-lg:hover .brand-dot { background: #ffffff !important; }

      .brand-whirlpool { color: #003865 !important; border-color: #cce0f0 !important; background: #f0f5fa !important; }
      .brand-whirlpool .brand-dot { background: #edaa00 !important; }
      .brand-whirlpool:hover { background: #003865 !important; color: #ffffff !important; border-color: #003865 !important; }
      .brand-whirlpool:hover .brand-dot { background: #edaa00 !important; }

      .brand-bosch { color: #e20015 !important; border-color: #facfd3 !important; background: #fdf0f1 !important; }
      .brand-bosch .brand-dot { background: #e20015 !important; }
      .brand-bosch:hover { background: #e20015 !important; color: #ffffff !important; border-color: #e20015 !important; }
      .brand-bosch:hover .brand-dot { background: #ffffff !important; }

      .brand-ge { color: #085a9c !important; border-color: #cbe2f5 !important; background: #f0f6fb !important; }
      .brand-ge .brand-dot { background: #085a9c !important; }
      .brand-ge:hover { background: #085a9c !important; color: #ffffff !important; border-color: #085a9c !important; }
      .brand-ge:hover .brand-dot { background: #ffffff !important; }

      .brand-maytag { color: #002f6c !important; border-color: #cad9ec !important; background: #f0f4fa !important; }
      .brand-maytag .brand-dot { background: #002f6c !important; }
      .brand-maytag:hover { background: #002f6c !important; color: #ffffff !important; border-color: #002f6c !important; }
      .brand-maytag:hover .brand-dot { background: #ffffff !important; }

      .brand-kitchenaid { color: #b71a2b !important; border-color: #f8cfd4 !important; background: #fdf1f3 !important; }
      .brand-kitchenaid .brand-dot { background: #b71a2b !important; }
      .brand-kitchenaid:hover { background: #b71a2b !important; color: #ffffff !important; border-color: #b71a2b !important; }
      .brand-kitchenaid:hover .brand-dot { background: #ffffff !important; }

      .brand-frigidaire { color: #004b87 !important; border-color: #c8ddf1 !important; background: #eff5fb !important; }
      .brand-frigidaire .brand-dot { background: #004b87 !important; }
      .brand-frigidaire:hover { background: #004b87 !important; color: #ffffff !important; border-color: #004b87 !important; }
      .brand-frigidaire:hover .brand-dot { background: #ffffff !important; }

      .brand-electrolux { color: #011e41 !important; border-color: #cad6e5 !important; background: #f0f3f8 !important; }
      .brand-electrolux .brand-dot { background: #011e41 !important; }
      .brand-electrolux:hover { background: #011e41 !important; color: #ffffff !important; border-color: #011e41 !important; }
      .brand-electrolux:hover .brand-dot { background: #ffffff !important; }

      .brand-miele { color: #c41230 !important; border-color: #f8ced5 !important; background: #fdf0f3 !important; }
      .brand-miele .brand-dot { background: #c41230 !important; }
      .brand-miele:hover { background: #c41230 !important; color: #ffffff !important; border-color: #c41230 !important; }
      .brand-miele:hover .brand-dot { background: #ffffff !important; }

      .brand-subzero { color: #1e2022 !important; border-color: #d8dce2 !important; background: #f5f6f8 !important; }
      .brand-subzero .brand-dot { background: #c8102e !important; }
      .brand-subzero:hover { background: #1e2022 !important; color: #ffffff !important; border-color: #1e2022 !important; }
      .brand-subzero:hover .brand-dot { background: #c8102e !important; }

      .brand-kenmore { color: #005a9c !important; border-color: #cbe2f4 !important; background: #f0f6fb !important; }
      .brand-kenmore .brand-dot { background: #005a9c !important; }
      .brand-kenmore:hover { background: #005a9c !important; color: #ffffff !important; border-color: #005a9c !important; }
      .brand-kenmore:hover .brand-dot { background: #ffffff !important; }

      .brand-viking { color: #6b1d2f !important; border-color: #eecfd6 !important; background: #fbf1f3 !important; }
      .brand-viking .brand-dot { background: #6b1d2f !important; }
      .brand-viking:hover { background: #6b1d2f !important; color: #ffffff !important; border-color: #6b1d2f !important; }
      .brand-viking:hover .brand-dot { background: #ffffff !important; }

      .brand-jennair { color: #111827 !important; border-color: #d1d5db !important; background: #f8f9fa !important; }
      .brand-jennair .brand-dot { background: #d97706 !important; }
      .brand-jennair:hover { background: #111827 !important; color: #ffffff !important; border-color: #111827 !important; }
      .brand-jennair:hover .brand-dot { background: #f59e0b !important; }

      .brand-dacor { color: #1f2937 !important; border-color: #d1d5db !important; background: #f3f4f6 !important; }
      .brand-dacor .brand-dot { background: #2563eb !important; }
      .brand-dacor:hover { background: #1f2937 !important; color: #ffffff !important; border-color: #1f2937 !important; }
      .brand-dacor:hover .brand-dot { background: #60a5fa !important; }

      .brand-amana { color: #006a4e !important; border-color: #c9e5db !important; background: #eff7f4 !important; }
      .brand-amana .brand-dot { background: #006a4e !important; }
      .brand-amana:hover { background: #006a4e !important; color: #ffffff !important; border-color: #006a4e !important; }
      .brand-amana:hover .brand-dot { background: #ffffff !important; }

      .brand-speedqueen { color: #ba0c2f !important; border-color: #f8ccd5 !important; background: #fdf0f3 !important; }
      .brand-speedqueen .brand-dot { background: #ba0c2f !important; }
      .brand-speedqueen:hover { background: #ba0c2f !important; color: #ffffff !important; border-color: #ba0c2f !important; }
      .brand-speedqueen:hover .brand-dot { background: #ffffff !important; }
    </style>
    <section class="py-12 bg-white border-b border-brandBorder overflow-hidden" id="brands">
      <div class="max-w-7xl mx-auto px-4 text-center mb-8">
        <span class="text-brandOrange font-extrabold text-xs uppercase tracking-widest block mb-1">FACTORY-TRAINED
          TECHNICIANS</span>
        <h2 class="text-2xl sm:text-3xl font-heading font-black text-brandDarkBlue tracking-tight mb-2">
          Major Appliance Brands We Service
        </h2>
        <p class="text-slate-600 text-xs sm:text-sm max-w-xl mx-auto font-medium">
          Licensed diagnostic & repair services for all top household appliance makes and models across the GTA and surrounding areas.
        </p>
        <div class="w-20 h-1 bg-brandOrange mx-auto mt-3 rounded-full"></div>
      </div>

      <!-- Infinite Dual-Marquee Wrapper -->
      <div class="relative w-full overflow-hidden space-y-4">
        <!-- Side Fade Gradient Masks -->
        <div
          class="pointer-events-none absolute inset-y-0 left-0 w-20 sm:w-36 bg-gradient-to-r from-white to-transparent z-10">
        </div>
        <div
          class="pointer-events-none absolute inset-y-0 right-0 w-20 sm:w-36 bg-gradient-to-l from-white to-transparent z-10">
        </div>

        <!-- Marquee Row 1 (Moves Left) -->
        <div class="brand-track-left space-x-4 py-1">
          <div class="flex space-x-3 sm:space-x-4 shrink-0 items-center">
            <a href="brands/samsung-appliance-repair" class="brand-pill brand-samsung" title="Samsung Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>SAMSUNG</a>
            <a href="brands/lg-appliance-repair" class="brand-pill brand-lg" title="LG Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>LG</a>
            <span class="brand-pill brand-whirlpool"><span class="brand-dot"></span>WHIRLPOOL</span>
            <a href="brands/bosch-appliance-repair" class="brand-pill brand-bosch" title="Bosch Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>BOSCH</a>
            <span class="brand-pill brand-ge"><span class="brand-dot"></span>GE APPLIANCES</span>
            <span class="brand-pill brand-maytag"><span class="brand-dot"></span>MAYTAG</span>
            <span class="brand-pill brand-kitchenaid"><span class="brand-dot"></span>KITCHENAID</span>
            <span class="brand-pill brand-frigidaire"><span class="brand-dot"></span>FRIGIDAIRE</span>
          </div>
          <!-- Duplicate Row 1 -->
          <div class="flex space-x-3 sm:space-x-4 shrink-0 items-center">
            <a href="brands/samsung-appliance-repair" class="brand-pill brand-samsung" title="Samsung Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>SAMSUNG</a>
            <a href="brands/lg-appliance-repair" class="brand-pill brand-lg" title="LG Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>LG</a>
            <span class="brand-pill brand-whirlpool"><span class="brand-dot"></span>WHIRLPOOL</span>
            <a href="brands/bosch-appliance-repair" class="brand-pill brand-bosch" title="Bosch Appliance Repair — Greater Toronto Area"><span class="brand-dot"></span>BOSCH</a>
            <span class="brand-pill brand-ge"><span class="brand-dot"></span>GE APPLIANCES</span>
            <span class="brand-pill brand-maytag"><span class="brand-dot"></span>MAYTAG</span>
            <span class="brand-pill brand-kitchenaid"><span class="brand-dot"></span>KITCHENAID</span>
            <span class="brand-pill brand-frigidaire"><span class="brand-dot"></span>FRIGIDAIRE</span>
          </div>
        </div>

        <!-- Marquee Row 2 (Moves Right) -->
        <div class="brand-track-right space-x-4 py-1">
          <div class="flex space-x-3 sm:space-x-4 shrink-0 items-center">
            <span class="brand-pill brand-electrolux"><span class="brand-dot"></span>ELECTROLUX</span>
            <span class="brand-pill brand-miele"><span class="brand-dot"></span>MIELE</span>
            <span class="brand-pill brand-subzero"><span class="brand-dot"></span>SUB-ZERO</span>
            <span class="brand-pill brand-kenmore"><span class="brand-dot"></span>KENMORE</span>
            <span class="brand-pill brand-viking"><span class="brand-dot"></span>VIKING</span>
            <span class="brand-pill brand-jennair"><span class="brand-dot"></span>JENNAIR</span>
            <span class="brand-pill brand-dacor"><span class="brand-dot"></span>DACOR</span>
            <span class="brand-pill brand-amana"><span class="brand-dot"></span>AMANA</span>
            <span class="brand-pill brand-speedqueen"><span class="brand-dot"></span>SPEED QUEEN</span>
          </div>
          <!-- Duplicate Row 2 -->
          <div class="flex space-x-3 sm:space-x-4 shrink-0 items-center">
            <span class="brand-pill brand-electrolux"><span class="brand-dot"></span>ELECTROLUX</span>
            <span class="brand-pill brand-miele"><span class="brand-dot"></span>MIELE</span>
            <span class="brand-pill brand-subzero"><span class="brand-dot"></span>SUB-ZERO</span>
            <span class="brand-pill brand-kenmore"><span class="brand-dot"></span>KENMORE</span>
            <span class="brand-pill brand-viking"><span class="brand-dot"></span>VIKING</span>
            <span class="brand-pill brand-jennair"><span class="brand-dot"></span>JENNAIR</span>
            <span class="brand-pill brand-dacor"><span class="brand-dot"></span>DACOR</span>
            <span class="brand-pill brand-amana"><span class="brand-dot"></span>AMANA</span>
            <span class="brand-pill brand-speedqueen"><span class="brand-dot"></span>SPEED QUEEN</span>
          </div>
        </div>
      </div>


    </section>



    <!-- SECTION 5: WE SERVICE THESE AREAS -->
    <section class="py-16 bg-slate-50 border-b border-brandBorder" id="service-areas">
      <div class="max-w-7xl mx-auto px-4">

        <div class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-heading font-black text-brandDarkBlue tracking-tight mb-2">
            We Service These Areas
          </h2>
          <div class="w-20 h-1 bg-brandOrange mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

          <!-- Cities List Grid (2 columns) -->
          <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-heading font-bold text-brandDarkBlue text-base mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-brandOrange" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                  clip-rule="evenodd"></path>
              </svg>
              Southern Ontario Cities We Cover:
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-3 gap-x-4 text-xs sm:text-sm text-slate-700 font-medium">
              <a href="<?php echo $base_url; ?>locations/toronto-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Toronto</a>
              <a href="<?php echo $base_url; ?>locations/mississauga-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Mississauga</a>
              <a href="<?php echo $base_url; ?>locations/brampton-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Brampton</a>
              <a href="<?php echo $base_url; ?>locations/caledon-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Caledon</a>
              <a href="<?php echo $base_url; ?>locations/vaughan-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Vaughan</a>
              <a href="<?php echo $base_url; ?>locations/markham-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Markham</a>
              <a href="<?php echo $base_url; ?>locations/oakville-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Oakville</a>
              <a href="<?php echo $base_url; ?>locations/scarborough-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Scarborough</a>
              <a href="<?php echo $base_url; ?>locations/richmond-hill-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Richmond Hill</a>
              <a href="<?php echo $base_url; ?>locations/burlington-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Burlington</a>
              <a href="<?php echo $base_url; ?>locations/milton-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Milton</a>
              <a href="<?php echo $base_url; ?>locations/hamilton-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Hamilton</a>
              <a href="<?php echo $base_url; ?>locations/kitchener-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Kitchener</a>
              <a href="<?php echo $base_url; ?>locations/waterloo-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Waterloo</a>
              <a href="<?php echo $base_url; ?>locations/cambridge-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Cambridge</a>
              <a href="<?php echo $base_url; ?>locations/guelph-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Guelph</a>
              <a href="<?php echo $base_url; ?>locations/barrie-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Barrie</a>
              <a href="<?php echo $base_url; ?>locations/oshawa-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Oshawa</a>
              <a href="<?php echo $base_url; ?>locations/ajax-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Ajax</a>
              <a href="<?php echo $base_url; ?>locations/pickering-appliance-repair"
                class="flex items-center gap-1.5 hover:text-brandOrange hover:underline transition-colors"><span
                  class="text-brandOrange">📍</span> Pickering</a>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
              <a href="<?php echo $base_url; ?>locations"
                class="inline-flex items-center gap-2 border border-slate-300 hover:border-brandBlue hover:bg-slate-50 text-brandBlue font-bold px-5 py-2.5 rounded-lg text-xs uppercase tracking-wider transition-all">
                <span>VIEW ALL LOCATIONS &amp; SERVICE AREAS</span>
                <span class="text-sm font-normal">&rarr;</span>
              </a>
            </div>
          </div>

          <!-- Interactive Graphic / Map Representation -->
          <div
            class="lg:col-span-6 bg-brandDarkBlue rounded-2xl p-6 sm:p-8 text-white relative overflow-hidden min-h-[300px] flex flex-col justify-between shadow-xl">
            <div class="relative z-10">
              <span
                class="bg-brandOrange text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md mb-2 inline-block">Dispatch
                Center</span>
              <h3 class="text-xl font-heading font-bold mb-2">Same-Day Tech Dispatch Across Ontario</h3>
              <p class="text-xs text-slate-300 max-w-md">
                We provide dedicated mobile dispatch across the GTA and surrounding regions to arrive promptly at your
                doorstep.
              </p>
            </div>

            <!-- Map Nodes Graphic -->
            <div class="grid grid-cols-3 gap-2 my-4 text-center text-xs font-semibold text-slate-200">
              <div class="p-2 bg-white/10 rounded-lg backdrop-blur-xs">GTA Central</div>
              <div class="p-2 bg-white/10 rounded-lg backdrop-blur-xs">Hamilton & West</div>
              <div class="p-2 bg-white/10 rounded-lg backdrop-blur-xs">Kitchener & Tri-City</div>
            </div>

            <div class="relative z-10 flex items-center justify-between pt-4 border-t border-white/10">
              <span class="text-xs text-brandOrange font-bold">● Prompt Dispatch Available</span>
              <a href="tel:9057178905"
                class="gtm-web-call text-xs font-bold text-white hover:text-brandOrange transition-colors">Call:
                905-717-8905</a>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- SECTION 6: FAQ ACCORDION SECTION (BOTTOM SECTION) -->
    <section class="py-16 bg-white border-b border-brandBorder" id="faq">
      <div class="max-w-4xl mx-auto px-4">

        <div class="text-center mb-10">
          <span class="text-brandOrange font-extrabold text-xs uppercase tracking-widest block mb-1">GOT
            QUESTIONS?</span>
          <h2 class="text-2xl sm:text-4xl font-heading font-black text-brandDarkBlue tracking-tight mb-2">
            Frequently Asked Questions
          </h2>
          <p class="text-slate-600 text-xs sm:text-base max-w-2xl mx-auto mb-4 font-medium">
            Clear answers to common questions about our Greater Toronto Area appliance repair services.
          </p>
          <div class="w-20 h-1 bg-brandOrange mx-auto rounded-full"></div>
        </div>

        <div class="space-y-4">

          <!-- FAQ 1 -->
          <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('faq-1')"
              class="w-full p-5 text-left font-heading font-bold text-brandDarkBlue text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer">
              <span>How quickly can an appliance repair technician near me arrive?</span>
              <span id="icon-faq-1" class="text-brandOrange font-black text-xl">+</span>
            </button>
            <div id="faq-1"
              class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/70 pt-3">
              Our mobile technicians are stationed throughout the Greater Toronto Area for prompt same-day service based on daily schedule availability. When you search for appliance repair near you and contact our priority dispatch team, a local technician coordinates directly with you to arrange a fast, on-time service visit with fully equipped mobile units.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('faq-2')"
              class="w-full p-5 text-left font-heading font-bold text-brandDarkBlue text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer">
              <span>What is your pricing model and service call fee?</span>
              <span id="icon-faq-2" class="text-brandOrange font-black text-xl">+</span>
            </button>
            <div id="faq-2"
              class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/70 pt-3">
              We provide transparent upfront flat-rate pricing with zero hidden fees. The diagnostic service call fee is
              completely waived off when you proceed with any appliance repair!
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('faq-3')"
              class="w-full p-5 text-left font-heading font-bold text-brandDarkBlue text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer">
              <span>What warranty do you offer on repairs?</span>
              <span id="icon-faq-3" class="text-brandOrange font-black text-xl">+</span>
            </button>
            <div id="faq-3"
              class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/70 pt-3">
              All completed repairs performed by Appliance Repair Knights include a written parts and labour warranty
              covering installed genuine quality replacement parts and technician labour.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <button onclick="toggleFAQ('faq-4')"
              class="w-full p-5 text-left font-heading font-bold text-brandDarkBlue text-sm sm:text-base flex justify-between items-center focus:outline-none cursor-pointer">
              <span>Do you carry replacement parts in your service vehicles?</span>
              <span id="icon-faq-4" class="text-brandOrange font-black text-xl">+</span>
            </button>
            <div id="faq-4"
              class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/70 pt-3">
              Yes! Our service vans are fully stocked with common factory-grade replacement parts for Bosch, GE Appliances,
              KitchenAid, Frigidaire, Maytag, Sub-Zero, Miele and Samsung appliances to complete most repairs on
              the spot.
            </div>
          </div>

        </div>

        <!-- Post-FAQ CTA & Trust Line -->
        <div class="mt-10 text-center">
          <div class="inline-flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 max-w-full mx-auto">
            <!-- Button 1: Call -->
            <a href="tel:<?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '905-717-8905'; ?>"
              class="gtm-web-call inline-flex items-center justify-center gap-2.5 bg-brandOrange hover:bg-orange-600 text-white font-extrabold px-6 sm:px-8 py-3.5 rounded-xl text-xs sm:text-sm md:text-[15px] whitespace-nowrap shadow-md hover:shadow-lg transition-all uppercase tracking-wider leading-none">
              <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z">
                </path>
              </svg>
              <span>Still Have Questions? Call <?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '905-717-8905'; ?></span>
            </a>

            <!-- Button 2: Schedule Repair -->
            <a href="<?php echo $base_url; ?>schedule"
              class="inline-flex items-center justify-center gap-2.5 bg-brandDarkBlue hover:bg-[#091e33] text-white font-extrabold px-6 sm:px-8 py-3.5 rounded-xl text-xs sm:text-sm md:text-[15px] whitespace-nowrap shadow-md hover:shadow-lg transition-all uppercase tracking-wider leading-none">
              <svg class="w-4 h-4 sm:w-5 sm:h-5 text-brandOrange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <span>Schedule Repair</span>
            </a>
          </div>

          <!-- Trust Badges Line -->
          <div class="mt-4 sm:mt-5">
            <p class="text-xs sm:text-[13px] text-slate-700 font-bold inline-flex items-center justify-center gap-2 sm:gap-2.5 flex-wrap">
              <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 text-brandOrange flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                Service Call Fee Waived With Repairs
              </span>
              <span class="text-slate-300">•</span>
              <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 text-brandOrange flex-shrink-0 fill-current" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                </svg>
                Speak Directly With a Technician
              </span>
              <span class="text-slate-300">•</span>
              <span class="whitespace-nowrap">Same-Day Availability</span>
            </p>
          </div>
        </div>

      </div>
    </section>
  </main>

  <?php
  $base_url = defined('BASE_URL') ? BASE_URL : './';
  include 'footer.php';
  ?>