<?php 
require_once __DIR__ . '/config.php';
$base_url = defined('BASE_URL') ? BASE_URL : './';
$page_title = 'Disclaimer | Appliance Repair Knights';
$page_description = 'Official Disclaimer for Appliance Repair Knights. Important information regarding out-of-warranty repairs and brand servicing policies.';
$canonical_url = 'https://www.appliancerepairknights.com/disclaimer';
$current_page = 'disclaimer';
include 'head.php';
?>

<body class="bg-white text-slate-800 font-sans antialiased">

<?php include 'header.php'; ?>

  <!-- BREADCRUMBS -->
  <nav class="bg-slate-50 border-b border-brandBorder py-3">
    <div class="max-w-7xl mx-auto px-4 text-xs font-medium text-slate-500 flex items-center gap-2">
      <a href="./" class="hover:text-brandOrange">Home</a>
      <span>/</span>
      <span class="text-slate-800 font-semibold">Disclaimer</span>
    </div>
  </nav>

  <main class="py-12 lg:py-16">
    <div class="max-w-4xl mx-auto px-4 space-y-8">
      
      <div class="border-b border-brandBorder pb-6">
        <h1 class="text-3xl sm:text-4xl font-heading font-black text-brandDarkBlue tracking-tight">WEBSITE &amp; SERVICE DISCLAIMER</h1>
        <p class="text-xs text-slate-400 mt-2">Last Updated: September 2026</p>
      </div>

      <div class="prose prose-slate max-w-none text-sm leading-relaxed space-y-6 text-slate-600">
        <p>
          The information provided on <strong>Appliance Repair Knights</strong> (appliancerepairknights.com) is for general information and service booking purposes only.
        </p>

        <h2 class="text-lg font-heading font-bold text-brandDarkBlue">1. Out-of-Warranty Repair Notice</h2>
        <p class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg text-amber-900 font-medium">
          <strong>Note:</strong> Appliance Repair Knights specializes in professional repair and maintenance services for out-of-warranty residential appliances across the Greater Toronto Area.
        </p>

        <h2 class="text-lg font-heading font-bold text-brandDarkBlue">2. Brand Names &amp; Trademarks</h2>
        <p>
          All manufacturer brand names, logos, product models, and trademarks mentioned on this website (such as Samsung, LG, Whirlpool, GE, Maytag, Bosch, KitchenAid, Frigidaire, Kenmore, etc.) are the property of their respective owners. Mention of these brands is solely for descriptive purposes to identify appliance compatibility and service capabilities.
        </p>

        <h2 class="text-lg font-heading font-bold text-brandDarkBlue">3. Accuracy &amp; Availability</h2>
        <p>
          While we strive to ensure that all information on this site is accurate, service response times and technician arrival windows may vary depending on weather, traffic, and high-volume service periods across Southern Ontario.
        </p>
      </div>

    </div>
  </main>

<?php include 'footer.php'; ?>
