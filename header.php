<?php
// Determine base path depending on whether included from root or subfolder
$base_url = isset($base_url) ? $base_url : '';
$current_page = isset($current_page) ? $current_page : '';
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7B6FLPR"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<!-- TOP DISPATCH ANNOUNCEMENT BAR -->
<aside class="bg-brandDarkBlue text-white text-xs py-2 px-4 border-b border-brandBlue/30">
  <div class="max-w-7xl mx-auto flex justify-between items-center">
    <div class="flex items-center gap-2">
      <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
      <span class="font-medium text-slate-200">Same-Day Appliance Repair Across the GTA</span>
    </div>
    <div class="flex items-center gap-4 text-xs font-extrabold text-brandOrange">
      <span>Hours: 8:00 AM – 8:00 PM</span>
      <a href="tel:9057178905" class="gtm-web-call gtm-web-call-topbar hover:underline text-white hidden sm:inline">Call: 905-717-8905</a>
    </div>
  </div>
</aside>

<!-- MAIN NAVIGATION HEADER -->
<style>
  .mobile-subheader-cta {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    width: 100%;
    margin: 0;
    padding: 0;
  }
  @media (min-width: 768px) {
    .mobile-subheader-cta {
      display: none;
    }
  }
  .mobile-subheader-book {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    background-color: #0F4C81;
    color: #ffffff;
    margin: 0;
    padding: 0.6rem 0.65rem;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.2;
    text-decoration: none;
    text-align: center;
    transition: background-color 0.15s ease;
    white-space: nowrap;
  }
  .mobile-subheader-book:hover {
    background-color: #0A2E52;
  }
  .mobile-subheader-call-wrap {
    position: relative;
    display: flex;
    align-items: stretch;
    background-color: #FF6B00;
    color: #ffffff;
    min-width: 0;
  }
  .mobile-subheader-call {
    flex: 1 1 auto;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    background-color: #FF6B00;
    color: #ffffff;
    margin: 0;
    padding: 0.55rem 0.45rem 0.55rem 0.55rem;
    text-decoration: none;
    transition: background-color 0.15s ease;
  }
  .mobile-subheader-call:hover {
    background-color: #E05E00;
  }
  .mobile-subheader-call-toggle {
    flex: 0 0 auto;
    width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #E05E00;
    color: #ffffff;
    border: 0;
    padding: 0;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .mobile-subheader-call-toggle:hover {
    background-color: #C95300;
  }
  .mobile-subheader-call-toggle svg {
    transition: transform 0.2s ease;
  }
  .mobile-subheader-call-toggle[aria-expanded="true"] svg {
    transform: rotate(180deg);
  }
  .mobile-phone-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 100%;
    min-width: 255px;
    max-width: 100vw;
    background-color: #E05E00;
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.22);
    z-index: 60;
  }
  .mobile-phone-dropdown.hidden {
    display: none;
  }
  .mobile-phone-dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.7rem 0.9rem;
    color: #ffffff;
    text-decoration: none;
    transition: background-color 0.15s ease;
  }
  .mobile-phone-dropdown-item:hover {
    background-color: #C95300;
  }
  @keyframes subtlePhonePulse {
    0%, 100% { transform: rotate(0deg) scale(1); }
    12% { transform: rotate(-10deg) scale(1.08); }
    24% { transform: rotate(10deg) scale(1.08); }
    36% { transform: rotate(-6deg) scale(1.04); }
    48% { transform: rotate(0deg) scale(1); }
  }
  .mobile-subheader-call svg {
    animation: subtlePhonePulse 2.4s ease-in-out infinite;
    transform-origin: center;
  }
  @media (prefers-reduced-motion: reduce) {
    .mobile-subheader-call svg {
      animation: none;
    }
  }
  .mobile-subheader-call-label {
    display: block;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.15;
    color: rgba(255, 255, 255, 0.92);
  }
  .mobile-subheader-call .mobile-subheader-call-label {
    font-size: 10px;
  }
  .mobile-subheader-call-num {
    display: block;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff;
    white-space: nowrap;
  }
</style>
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-brandBorder shadow-sm">
  <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">

    <!-- Brand Logo -->
    <a href="<?php echo $base_url ? $base_url : './'; ?>" class="flex items-center gap-2 group focus:outline-none flex-shrink-0" aria-label="Appliance Repair Knights Homepage">
      <img src="<?php echo $base_url; ?>img/logo.webp" alt="Appliance Repair Knights Logo" width="220" height="88" fetchpriority="high" style="aspect-ratio: 220 / 88;" class="h-14 sm:h-16 w-auto object-contain transition-transform group-hover:scale-105">
    </a>

    <!-- Desktop Nav Menu -->
    <nav class="hidden lg:flex items-center gap-4 xl:gap-6 font-semibold text-slate-700 text-sm">
      <a href="<?php echo $base_url ? $base_url : './'; ?>" class="<?php echo ($current_page == 'home') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange transition-colors">Home</a>

      <!-- Services Dropdown -->
      <div class="relative group">
        <button class="flex items-center gap-1.5 <?php echo ($current_page == 'services') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange py-2 transition-colors focus:outline-none font-semibold" aria-haspopup="true" aria-expanded="false">
          <span>Services</span>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-brandOrange transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="absolute top-full left-0 w-64 bg-white border border-brandBorder shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-2">
          <a href="<?php echo $base_url; ?>services" class="block px-4 py-2 text-xs font-bold uppercase tracking-wider text-brandOrange bg-slate-50 border-b border-slate-100">All Repair Services &rarr;</a>
          <a href="<?php echo $base_url; ?>services/fridge-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'fridge') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Refrigerator Repair</a>
          <a href="<?php echo $base_url; ?>services/washer-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'washer') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Washing Machine Repair</a>
          <a href="<?php echo $base_url; ?>services/coffee-machine-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'coffee-machine') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Coffee Machine Repair</a>
          <a href="<?php echo $base_url; ?>services/dishwasher-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'dishwasher') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Dishwasher Repair</a>
          <a href="<?php echo $base_url; ?>services/dryer-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'dryer') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Dryer Repair &amp; Venting</a>
          <a href="<?php echo $base_url; ?>services/stove-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'stove') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Oven &amp; Stove Repair</a>
          <a href="<?php echo $base_url; ?>services/microwave-repair" class="block px-4 py-2.5 text-sm <?php echo ($current_page == 'microwave') ? 'text-brandOrange bg-slate-50 font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium'; ?>">Microwave Repair</a>
        </div>
      </div>

      <!-- Service Areas Dropdown -->
      <div class="relative group">
        <button class="flex items-center gap-1.5 hover:text-brandOrange py-2 transition-colors focus:outline-none font-semibold" aria-haspopup="true" aria-expanded="false">
          <span>Service Areas</span>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-brandOrange transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="absolute top-full left-0 w-64 bg-white border border-brandBorder shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-2 max-h-[75vh] overflow-y-auto">
          <a href="<?php echo $base_url; ?>locations" class="block px-4 py-2 text-xs font-bold uppercase tracking-wider text-brandOrange bg-slate-50 border-b border-slate-100">All Service Areas (GTA) &rarr;</a>
          
          <!-- Top Initial Locations -->
          <a href="<?php echo $base_url; ?>locations/toronto-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Toronto Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/mississauga-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Mississauga Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/brampton-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Brampton Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/caledon-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Caledon Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/vaughan-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Vaughan Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/markham-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Markham Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/oakville-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Oakville Appliance Repair</a>
          <a href="<?php echo $base_url; ?>locations/scarborough-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Scarborough Appliance Repair</a>

          <!-- Toggle Button for Remaining Locations -->
          <button type="button" id="header-more-loc-btn" onclick="toggleHeaderLocations()" class="w-full text-left px-4 py-2 text-xs font-bold text-brandOrange hover:bg-slate-50 transition-colors flex items-center justify-between border-t border-slate-100 mt-1">
            <span>+ More Locations...</span>
            <svg id="header-more-loc-icon" class="w-3.5 h-3.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>

          <!-- Hidden Remaining Locations -->
          <div id="header-more-loc-list" class="hidden border-t border-slate-100 bg-slate-50/50">
            <a href="<?php echo $base_url; ?>locations/richmond-hill-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Richmond Hill Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/burlington-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Burlington Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/hamilton-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Hamilton Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/kitchener-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Kitchener Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/waterloo-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Waterloo Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/cambridge-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Cambridge Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/guelph-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Guelph Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/milton-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Milton Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/barrie-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Barrie Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/ajax-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Ajax Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/pickering-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Pickering Appliance Repair</a>
            <a href="<?php echo $base_url; ?>locations/oshawa-appliance-repair" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">Oshawa Appliance Repair</a>
          </div>
        </div>
      </div>

      <!-- Brands Dropdown -->
      <div class="relative group">
        <a href="<?php echo $base_url; ?>brands" class="flex items-center gap-1.5 <?php echo ($current_page == 'brands') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange py-2 transition-colors focus:outline-none font-semibold" aria-haspopup="true" aria-expanded="false">
          <span>Brands</span>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-brandOrange transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </a>
        <div class="absolute top-full left-0 w-64 bg-white border border-brandBorder shadow-xl rounded-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-2">
          <a href="<?php echo $base_url; ?>brands" class="block px-4 py-2 text-xs font-bold uppercase tracking-wider text-brandOrange bg-slate-50 border-b border-slate-100">All Appliance Brands &rarr;</a>
          <a href="<?php echo $base_url; ?>brands/samsung-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">Samsung Repair</span>
            <span class="text-xs text-slate-500 font-normal">Fridges, Washers, Dryers &amp; Ranges</span>
          </a>
          <a href="<?php echo $base_url; ?>brands/lg-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">LG Repair</span>
            <span class="text-xs text-slate-500 font-normal">DirectDrive Washers, ThinQ Fridges &amp; Dryers</span>
          </a>
          <a href="<?php echo $base_url; ?>brands/bosch-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">Bosch Repair</span>
            <span class="text-xs text-slate-500 font-normal">800/500 Series Dishwashers, Ovens &amp; Cooktops</span>
          </a>
          <a href="<?php echo $base_url; ?>brands/whirlpool-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">Whirlpool Repair</span>
            <span class="text-xs text-slate-500 font-normal">Cabrio &amp; Duet Washers, Fridges &amp; Dryers</span>
          </a>
          <a href="<?php echo $base_url; ?>brands/ge-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">GE &amp; Profile Repair</span>
            <span class="text-xs text-slate-500 font-normal">Profile, Cafe, TwinChill Fridges &amp; Washers</span>
          </a>
          <a href="<?php echo $base_url; ?>brands/kitchenaid-appliance-repair" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-brandOrange font-medium">
            <span class="font-bold text-slate-900 block">KitchenAid Repair</span>
            <span class="text-xs text-slate-500 font-normal">ProWash Dishwashers, Preserva Fridges &amp; Ovens</span>
          </a>
        </div>
      </div>

      <a href="<?php echo $base_url; ?>about" class="<?php echo ($current_page == 'about') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange transition-colors">About</a>
      <a href="<?php echo $base_url; ?>blog" class="<?php echo ($current_page == 'blog') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange transition-colors">Blog</a>
      <a href="<?php echo $base_url; ?>contact" class="<?php echo ($current_page == 'contact') ? 'text-brandBlue font-bold' : ''; ?> hover:text-brandOrange transition-colors">Contact</a>
    </nav>

    <!-- Right CTAs -->
    <div class="flex items-center gap-2 sm:gap-3">
      <!-- Phone Call Button CTA -->
      <a href="tel:9057178905" class="gtm-web-call gtm-web-call-header hidden md:flex bg-brandDarkBlue hover:bg-brandNavy text-white font-black px-3 py-1.5 sm:px-5 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm transition-all items-center gap-1.5 sm:gap-2 shadow-md whitespace-nowrap">
        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-brandOrange pointer-events-none flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
        <span class="hidden sm:inline pointer-events-none">CALL:</span> 
        <span class="pointer-events-none">905-717-8905</span>
      </a>

      <!-- Fast Service Booking CTA -->
      <a href="<?php echo $base_url; ?>schedule" class="gtm-web-lead-header hidden sm:flex bg-brandOrange hover:bg-brandOrangeHover text-white font-extrabold px-4 py-2.5 rounded-xl text-xs sm:text-sm transition-all shadow-lg uppercase tracking-wider items-center gap-1.5">
        <span class="pointer-events-none">BOOK ONLINE</span>
      </a>

      <!-- Mobile Menu Toggle Button -->
      <button type="button" id="mobile-menu-btn" class="lg:hidden text-slate-700 hover:text-brandOrange p-2 focus:outline-none" aria-label="Toggle Mobile Menu" aria-expanded="false" aria-controls="mobile-menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
    </div>

  </div>

  <!-- Mobile Nav Menu (Collapsible & Scrollable) -->
  <div id="mobile-menu" class="hidden lg:hidden bg-white border-b border-brandBorder shadow-xl px-4 pt-2 pb-5 max-h-[calc(100dvh-115px)] overflow-y-auto overscroll-contain">
    <div class="divide-y divide-slate-100">
      <a href="<?php echo $base_url ? $base_url : './'; ?>" class="flex items-center justify-between py-3 font-bold text-brandBlue">
        <span>Home</span>
      </a>
      
      <!-- Mobile Services Accordion -->
      <details name="mobile-nav" class="group py-1.5">
        <summary class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden font-semibold text-slate-800 hover:text-brandOrange py-2 min-h-[44px]">
          <span class="flex items-center gap-2">
            <span class="w-1.5 h-4 rounded-full bg-brandOrange"></span>
            <span>Services</span>
            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">7</span>
          </span>
          <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 group-open:rotate-180 group-open:text-brandOrange" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </summary>
        <div class="mt-1 mb-2 pl-3.5 pr-2 py-2 bg-slate-50/80 rounded-xl border border-slate-100 space-y-1">
          <a href="<?php echo $base_url; ?>services" class="block py-1.5 text-sm font-bold text-brandOrange">All Repair Services &rarr;</a>
          <a href="<?php echo $base_url; ?>services/fridge-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Refrigerator Repair</a>
          <a href="<?php echo $base_url; ?>services/washer-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Washing Machine Repair</a>
          <a href="<?php echo $base_url; ?>services/coffee-machine-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Coffee Machine Repair</a>
          <a href="<?php echo $base_url; ?>services/dishwasher-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Dishwasher Repair</a>
          <a href="<?php echo $base_url; ?>services/dryer-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Dryer Repair</a>
          <a href="<?php echo $base_url; ?>services/stove-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Oven &amp; Stove Repair</a>
          <a href="<?php echo $base_url; ?>services/microwave-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Microwave Repair</a>
        </div>
      </details>

      <!-- Mobile Service Areas Accordion -->
      <details name="mobile-nav" class="group py-1.5">
        <summary class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden font-semibold text-slate-800 hover:text-brandOrange py-2 min-h-[44px]">
          <span class="flex items-center gap-2">
            <span class="w-1.5 h-4 rounded-full bg-brandBlue"></span>
            <span>Service Areas</span>
            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">20+</span>
          </span>
          <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 group-open:rotate-180 group-open:text-brandBlue" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </summary>
        <div class="mt-1 mb-2 pl-3.5 pr-2 py-2 bg-slate-50/80 rounded-xl border border-slate-100 space-y-1">
          <a href="<?php echo $base_url; ?>locations" class="block py-1.5 text-sm font-bold text-brandOrange">All Service Areas &amp; Locations &rarr;</a>
          
          <!-- Top Mobile Locations -->
          <div class="grid grid-cols-2 gap-x-2">
            <a href="<?php echo $base_url; ?>locations/toronto-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Toronto</a>
            <a href="<?php echo $base_url; ?>locations/mississauga-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Mississauga</a>
            <a href="<?php echo $base_url; ?>locations/brampton-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Brampton</a>
            <a href="<?php echo $base_url; ?>locations/caledon-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Caledon</a>
            <a href="<?php echo $base_url; ?>locations/vaughan-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Vaughan</a>
            <a href="<?php echo $base_url; ?>locations/markham-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Markham</a>
            <a href="<?php echo $base_url; ?>locations/oakville-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Oakville</a>
            <a href="<?php echo $base_url; ?>locations/scarborough-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Scarborough</a>
          </div>

          <button type="button" id="mobile-more-loc-btn" onclick="toggleMobileLocations()" class="text-xs font-bold text-brandOrange hover:underline pt-1.5 pb-1 flex items-center gap-1">
            <span>+ More Locations...</span>
          </button>

          <div id="mobile-more-loc-list" class="hidden grid grid-cols-2 gap-x-2 pt-1.5 border-t border-slate-200/70">
            <a href="<?php echo $base_url; ?>locations/richmond-hill-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Richmond Hill</a>
            <a href="<?php echo $base_url; ?>locations/burlington-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Burlington</a>
            <a href="<?php echo $base_url; ?>locations/hamilton-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Hamilton</a>
            <a href="<?php echo $base_url; ?>locations/kitchener-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Kitchener</a>
            <a href="<?php echo $base_url; ?>locations/waterloo-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Waterloo</a>
            <a href="<?php echo $base_url; ?>locations/cambridge-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Cambridge</a>
            <a href="<?php echo $base_url; ?>locations/guelph-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Guelph</a>
            <a href="<?php echo $base_url; ?>locations/milton-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Milton</a>
            <a href="<?php echo $base_url; ?>locations/barrie-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Barrie</a>
            <a href="<?php echo $base_url; ?>locations/ajax-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Ajax</a>
            <a href="<?php echo $base_url; ?>locations/pickering-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Pickering</a>
            <a href="<?php echo $base_url; ?>locations/oshawa-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Oshawa</a>
          </div>
        </div>
      </details>

      <!-- Mobile Brands Accordion -->
      <details name="mobile-nav" class="group py-1.5">
        <summary class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden font-semibold text-slate-800 hover:text-brandOrange py-2 min-h-[44px]">
          <span class="flex items-center gap-2">
            <span class="w-1.5 h-4 rounded-full bg-emerald-500"></span>
            <span>Brands</span>
            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">6</span>
          </span>
          <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 group-open:rotate-180 group-open:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </summary>
        <div class="mt-1 mb-2 pl-3.5 pr-2 py-2 bg-slate-50/80 rounded-xl border border-slate-100 space-y-1">
          <a href="<?php echo $base_url; ?>brands" class="block py-1.5 text-sm font-bold text-brandOrange">All Major Brands &rarr;</a>
          <a href="<?php echo $base_url; ?>brands/samsung-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Samsung Appliance Repair</a>
          <a href="<?php echo $base_url; ?>brands/lg-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">LG Appliance Repair</a>
          <a href="<?php echo $base_url; ?>brands/bosch-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Bosch Appliance Repair</a>
          <a href="<?php echo $base_url; ?>brands/whirlpool-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">Whirlpool Appliance Repair</a>
          <a href="<?php echo $base_url; ?>brands/ge-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">GE Appliance Repair</a>
          <a href="<?php echo $base_url; ?>brands/kitchenaid-appliance-repair" class="block py-1.5 text-sm text-slate-700 hover:text-brandOrange">KitchenAid Appliance Repair</a>
        </div>
      </details>

      <a href="<?php echo $base_url; ?>blog" class="flex items-center py-3 font-medium text-slate-700 hover:text-brandOrange min-h-[44px]">Blog &amp; Guides</a>
      <a href="<?php echo $base_url; ?>about" class="flex items-center py-3 font-medium text-slate-700 hover:text-brandOrange min-h-[44px]">About Us</a>
      <a href="<?php echo $base_url; ?>contact" class="flex items-center py-3 font-medium text-slate-700 hover:text-brandOrange min-h-[44px]">Contact</a>
    </div>

    <div class="pt-3 mt-1 border-t border-slate-200 grid grid-cols-2 gap-2.5 sm:hidden">
      <a href="tel:9057178905" class="gtm-web-call flex items-center justify-center gap-1.5 bg-brandBlue hover:bg-brandDarkBlue text-white font-bold px-3 py-3 rounded-xl text-xs shadow-sm">
        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
          <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
        </svg>
        <span>Call Now</span>
      </a>
      <a href="<?php echo $base_url; ?>schedule" class="gtm-web-lead-header flex items-center justify-center bg-brandOrange hover:bg-brandOrangeHover text-white font-extrabold px-3 py-3 rounded-xl text-xs shadow-md uppercase tracking-wide">
        Book Online &rarr;
      </a>
    </div>
  </div>

  <!-- Mobile 2-Button Subheader Action Bar (< 768px) -->
  <div class="mobile-subheader-cta">
    <a href="<?php echo $base_url; ?>schedule" class="gtm-web-lead-header mobile-subheader-book">
      <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
      </svg>
      <span>Book An Appointment</span>
    </a>

    <div class="mobile-subheader-call-wrap">
      <a href="tel:2899491048" class="gtm-web-call gtm-web-call-header mobile-subheader-call">
        <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
          <rect x="6.5" y="2.5" width="11" height="19" rx="2"></rect>
          <line x1="12" y1="18" x2="12.01" y2="18" stroke-linecap="round" stroke-width="2.2"></line>
        </svg>
        <span>
          <span class="mobile-subheader-call-label">Toronto &amp; Eastern GTA</span>
          <span class="mobile-subheader-call-num">289-949-1048</span>
        </span>
      </a>
      <button type="button" id="mobile-phone-toggle" class="mobile-subheader-call-toggle" aria-label="Show more phone numbers" aria-expanded="false" aria-controls="mobile-phone-dropdown">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
        </svg>
      </button>

      <div id="mobile-phone-dropdown" class="mobile-phone-dropdown hidden" role="menu" aria-label="Phone numbers">
        <a href="tel:2899491048" class="gtm-web-call mobile-phone-dropdown-item" role="menuitem">
          <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="6.5" y="2.5" width="11" height="19" rx="2"></rect>
            <line x1="12" y1="18" x2="12.01" y2="18" stroke-linecap="round" stroke-width="2.2"></line>
          </svg>
          <span>
            <span class="mobile-subheader-call-label">Toronto &amp; Eastern GTA</span>
            <span class="mobile-subheader-call-num">289-949-1048</span>
          </span>
        </a>
        <a href="tel:4374228905" class="gtm-web-call mobile-phone-dropdown-item" role="menuitem">
          <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="6.5" y="2.5" width="11" height="19" rx="2"></rect>
            <line x1="12" y1="18" x2="12.01" y2="18" stroke-linecap="round" stroke-width="2.2"></line>
          </svg>
          <span>
            <span class="mobile-subheader-call-label">Western GTA &amp; Waterloo Region</span>
            <span class="mobile-subheader-call-num">437-422-8905</span>
          </span>
        </a>
      </div>
    </div>
  </div>
</header>
<script>
  (function () {
    const toggle = document.getElementById('mobile-phone-toggle');
    const menu = document.getElementById('mobile-phone-dropdown');
    if (!toggle || !menu) return;
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      const isHidden = menu.classList.toggle('hidden');
      toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
    });
    document.addEventListener('click', function (e) {
      if (!menu.classList.contains('hidden') && !menu.contains(e.target) && !toggle.contains(e.target)) {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  })();
</script>
