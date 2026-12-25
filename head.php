<?php
require_once __DIR__ . '/config.php';
// Dynamic Head Variables with Fallbacks
$base_url = isset($base_url) ? $base_url : '';
$page_title = isset($page_title) ? $page_title : 'Same-Day Appliance Repair in GTA | Appliance Repair Knights';
$page_description = isset($page_description) ? $page_description : 'Fast, same-day appliance repair across the GTA, Kitchener-Waterloo & Hamilton. Certified technicians, upfront pricing & warranty. Book your repair today!';
$page_keywords = isset($page_keywords) ? $page_keywords : '';
$canonical_url = isset($canonical_url) ? $canonical_url : 'https://www.appliancerepairknights.com/';
$og_image = isset($og_image) ? $og_image : 'https://www.appliancerepairknights.com/img/appliance-repair-banner.webp';
$og_type = isset($og_type) ? $og_type : 'website';
$robots_meta = isset($robots_meta) ? $robots_meta : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
?>
<!DOCTYPE html>
<html lang="en-CA" class="scroll-smooth">

<head>
  <!-- Preconnect & DNS-Prefetch for High-Priority External Assets -->
  <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
  <link rel="dns-prefetch" href="https://www.googletagmanager.com">

  <!-- Google Tag Manager (Smart Deferred Loading - 100% Tracking Safe) -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function loadGTM() {
      if (window._gtmLoaded) return;
      window._gtmLoaded = true;
      (function(w,d,s,l,i){
        w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-M7B6FLPR');
    }
    // Load immediately on user interaction or when browser is idle
    ['scroll', 'mousemove', 'touchstart', 'click'].forEach(function(e) {
      window.addEventListener(e, loadGTM, { once: true, passive: true });
    });
    if ('requestIdleCallback' in window) {
      requestIdleCallback(function() { setTimeout(loadGTM, 1500); });
    } else {
      window.addEventListener('load', function() { setTimeout(loadGTM, 1500); });
    }
  </script>
  <!-- End Google Tag Manager -->
  <!-- 1. Technical Meta Tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="theme-color" content="#0F4C81">

  <!-- 2. Primary On-Page SEO Meta Tags -->
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
  <?php if (!empty($page_keywords)): ?>
  <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
  <?php endif; ?>
  <meta name="robots" content="<?php echo htmlspecialchars($robots_meta); ?>">
  <meta name="author" content="Appliance Repair Knights">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">

  <!-- 3. Local SEO Geo Tags (Crucial for GTA Service Business) -->
  <meta name="geo.region" content="CA-ON">
  <meta name="geo.placename" content="Toronto">
  <meta name="geo.position" content="43.6487;-79.3817">
  <meta name="ICBM" content="43.6487, -79.3817">

  <!-- 4. Complete Favicon & App Icons Set -->
  <link rel="icon" type="image/x-icon" href="<?php echo $base_url; ?>img/favicon.ico">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $base_url; ?>img/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $base_url; ?>img/favicon-16x16.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $base_url; ?>img/apple-touch-icon.png">
  <link rel="manifest" href="<?php echo $base_url; ?>img/site.webmanifest">
  <meta name="msapplication-TileColor" content="#0F4C81">

  <!-- 5. Open Graph Meta Tags (Social Media & WhatsApp Preview) -->
  <meta property="og:type" content="<?php echo htmlspecialchars($og_type); ?>">
  <meta property="og:site_name" content="Appliance Repair Knights">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_CA">

  <!-- Twitter Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">

  <!-- 7. Performance & Resource Preloading (Zero-Latency Self-Hosted Fonts & CSS) -->
  <link rel="preload" as="image" href="<?php echo $base_url; ?>img/logo.webp" type="image/webp" fetchpriority="high">
  <link rel="preload" href="<?php echo $base_url; ?>fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo $base_url; ?>fonts/montserrat-latin.woff2" as="font" type="font/woff2" crossorigin>

  <!-- Inlined Self-Hosted Zero-Latency Fonts (Zero Render-Blocking HTTP Roundtrip) -->
  <style>
    @font-face{font-family:'Inter';font-style:normal;font-weight:100 900;font-display:swap;src:url('<?php echo $base_url; ?>fonts/inter-latin.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
    @font-face{font-family:'Montserrat';font-style:normal;font-weight:100 900;font-display:swap;src:url('<?php echo $base_url; ?>fonts/montserrat-latin.woff2') format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
    @media (prefers-reduced-motion:reduce){html{scroll-behavior:auto!important}*,::before,::after{animation-duration:0.01ms!important;animation-iteration-count:1!important;transition-duration:0.01ms!important}}
  </style>

  <!-- Production Local Compiled Tailwind CSS (Fastest Load Speed & Cache-Busted) -->
  <link rel="stylesheet" href="<?php echo $base_url; ?>css/tailwind.min.css?v=<?php echo file_exists(__DIR__ . '/css/tailwind.min.css') ? filemtime(__DIR__ . '/css/tailwind.min.css') : '2.0'; ?>">

  <!-- Global Custom Stylesheet (Cache-Busted with filemtime) -->
  <link rel="stylesheet" href="<?php echo $base_url; ?>css/style.min.css?v=<?php echo file_exists(__DIR__ . '/css/style.min.css') ? filemtime(__DIR__ . '/css/style.min.css') : '1.1'; ?>">

  <?php if (!empty($custom_head_schema)): ?>
  <?php echo $custom_head_schema; ?>
  <?php elseif (empty($disable_global_schema)): ?>
  <!-- Central JSON-LD LocalBusiness Schema for Google SEO & Entity Matching -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": ["LocalBusiness", "HomeAndConstructionBusiness"],
    "@id": "https://www.appliancerepairknights.com/#organization",
    "name": "Appliance Repair Knights Ltd.",
    "url": "https://www.appliancerepairknights.com/",
    "logo": "https://www.appliancerepairknights.com/img/logo.webp",
    "image": "https://www.appliancerepairknights.com/img/appliance-repair-banner.webp",
    "telephone": "905-717-8905",
    "contactPoint": [
      {
        "@type": "ContactPoint",
        "telephone": "+1-905-717-8905",
        "contactType": "customer service",
        "areaServed": "CA",
        "availableLanguage": "English"
      },
      {
        "@type": "ContactPoint",
        "telephone": "+1-437-422-8905",
        "contactType": "customer service",
        "areaServed": "CA",
        "availableLanguage": "English"
      }
    ],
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
      "ratingValue": "<?php echo GMB_RATING_VALUE; ?>",
      "reviewCount": "<?php echo GMB_REVIEW_COUNT; ?>"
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
      "Dryer Repair",
      "Dishwasher Repair",
      "Stove and Oven Repair",
      "Microwave Repair",
      "Samsung Appliance Repair",
      "LG Appliance Repair",
      "Whirlpool Appliance Repair",
      "Bosch Appliance Repair"
    ]
  }
  </script>
  <?php endif; ?>
</head>
