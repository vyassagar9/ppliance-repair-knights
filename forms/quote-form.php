<?php
/**
 * Reusable Form Component: Get your Appliance fixed today
 * Usage: <?php $defaultAppliance = 'Refrigerator'; include __DIR__ . '/forms/quote-form.php'; ?>
 */
$currentAppliance = isset($defaultAppliance) ? $defaultAppliance : '';
?>
<div id="quote-form-container" class="bg-white rounded-2xl p-5 sm:p-6 shadow-2xl border border-slate-200/80 relative">
  <div class="bg-brandBlue text-white text-[11px] font-black uppercase tracking-wider py-1 px-3 rounded-full inline-flex items-center gap-1.5 mb-2.5">
    <svg class="w-3 h-3 fill-current text-brandOrange" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
    <span>Same-Day Online Dispatch</span>
  </div>

  <h2 class="text-xl sm:text-2xl font-heading font-black text-brandDarkBlue mb-1">
    Get your Appliance fixed today
  </h2>
  <p class="text-slate-500 text-xs mb-3.5">
    Fill out the form below. A local technician will contact you promptly to confirm your appointment window.
  </p>

  <form id="site-quote-form" class="gtm-web-form-submit space-y-3" onsubmit="event.preventDefault(); handleSiteQuoteFormSubmit(this);">
    <input type="hidden" name="form_type" value="quote">
    
    <div>
      <label for="quote-name" class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Name *</label>
      <input type="text" id="quote-name" name="name" required autocomplete="name" placeholder="John Doe" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-slate-800 text-sm focus:ring-2 focus:ring-brandBlue outline-none transition-all">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="quote-phone" class="block text-xs font-bold text-slate-700 uppercase mb-1">Phone Number *</label>
        <input type="tel" id="quote-phone" name="phone" required autocomplete="tel" inputmode="tel" placeholder="(905) 717-8905" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-slate-800 text-sm focus:ring-2 focus:ring-brandBlue outline-none transition-all">
      </div>
      <div>
        <label for="quote-email" class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Address <span class="text-slate-400 font-normal lowercase">(optional)</span></label>
        <input type="email" id="quote-email" name="email" autocomplete="email" placeholder="john@example.com" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-slate-800 text-sm focus:ring-2 focus:ring-brandBlue outline-none transition-all">
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="quote-city" class="block text-xs font-bold text-slate-700 uppercase mb-1">Your City / Area <span class="text-slate-400 font-normal lowercase">(optional)</span></label>
        <select id="quote-city" name="city" autocomplete="address-level2" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-slate-800 text-sm focus:ring-2 focus:ring-brandBlue outline-none transition-all bg-white">
          <option value="Toronto" selected>Toronto</option>
          <option value="Mississauga">Mississauga</option>
          <option value="Brampton">Brampton</option>
          <option value="Hamilton">Hamilton</option>
          <option value="Kitchener">Kitchener-Waterloo</option>
          <option value="Oshawa">Oshawa / Durham</option>
          <option value="Burlington">Burlington &amp; Oakville</option>
          <option value="Other">Other</option>
        </select>
      </div>
      <div>
        <label for="quote-appliance" class="block text-xs font-bold text-slate-700 uppercase mb-1">Appliance *</label>
        <select id="quote-appliance" name="appliance" required class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-slate-800 text-sm focus:ring-2 focus:ring-brandBlue outline-none transition-all bg-white">
          <option value="Refrigerator" <?php echo (empty($currentAppliance) || $currentAppliance === 'Refrigerator') ? 'selected' : ''; ?>>Refrigerator / Freezer</option>
          <option value="Washing Machine" <?php echo ($currentAppliance === 'Washing Machine') ? 'selected' : ''; ?>>Washing Machine</option>
          <option value="Dryer" <?php echo ($currentAppliance === 'Dryer') ? 'selected' : ''; ?>>Clothes Dryer</option>
          <option value="Dishwasher" <?php echo ($currentAppliance === 'Dishwasher') ? 'selected' : ''; ?>>Dishwasher</option>
          <option value="Oven & Stove" <?php echo ($currentAppliance === 'Oven & Stove') ? 'selected' : ''; ?>>Oven / Stove / Range</option>
          <option value="Microwave" <?php echo ($currentAppliance === 'Microwave') ? 'selected' : ''; ?>>Microwave</option>
          <option value="Coffee Machine" <?php echo ($currentAppliance === 'Coffee Machine') ? 'selected' : ''; ?>>Coffee Machine (Home / Office)</option>
          <option value="Other" <?php echo ($currentAppliance === 'Other') ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>
    </div>

    <div class="quote-error-msg hidden rounded-lg border bg-red-50 px-3 py-2 text-xs font-semibold" style="border-color: #fca5a5; color: #b91c1c;" role="alert" aria-live="polite"></div>

    <button type="submit" class="quote-btn-submit gtm-web-btn-submit w-full bg-brandOrange hover:bg-brandOrangeHover text-white font-extrabold py-3.5 px-6 rounded-xl text-sm sm:text-base shadow-lg transition-all flex items-center justify-center gap-2 uppercase tracking-wider cursor-pointer mt-2">
      <span>Book Same-Day Repair</span>
    </button>

    <p class="text-[11px] text-center text-slate-400 mt-2 flex items-center justify-center gap-1">
      <svg class="w-3 h-3 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
      <span>Privacy Protected • Service Call Fee Waived With Repairs</span>
    </p>
  </form>

  <!-- Success View -->
  <div id="quote-success-msg" class="hidden bg-emerald-50 border-2 border-emerald-500 rounded-2xl p-6 text-center space-y-3 mt-4">
    <div class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>
    <h3 class="text-xl font-heading font-bold text-emerald-900">Quote Request Received!</h3>
    <p class="text-xs text-emerald-800">
      Thank you! A local technician will contact <strong class="display-user-phone">your phone</strong> promptly to confirm your visit.
    </p>
    <a href="tel:9057178905" class="gtm-web-call inline-block bg-brandDarkBlue text-white text-xs font-bold py-2 px-4 rounded-lg mt-2">Call Dispatch Directly: 905-717-8905</a>
  </div>
</div>

<script>
window.handleSiteQuoteFormSubmit = async function(formEl) {
  const nameEl = (formEl && formEl.querySelector) ? (formEl.querySelector('[name="name"]') || formEl.querySelector('#quote-name')) : document.querySelector('#quote-name');
  const phoneEl = (formEl && formEl.querySelector) ? (formEl.querySelector('[name="phone"]') || formEl.querySelector('#quote-phone')) : document.querySelector('#quote-phone');
  const emailEl = (formEl && formEl.querySelector) ? (formEl.querySelector('[name="email"]') || formEl.querySelector('#quote-email')) : document.querySelector('#quote-email');
  const cityEl = (formEl && formEl.querySelector) ? (formEl.querySelector('[name="city"]') || formEl.querySelector('#quote-city')) : document.querySelector('#quote-city');
  const applianceEl = (formEl && formEl.querySelector) ? (formEl.querySelector('[name="appliance"]') || formEl.querySelector('#quote-appliance')) : document.querySelector('#quote-appliance');

  const name = nameEl ? nameEl.value.trim() : '';
  const phone = phoneEl ? phoneEl.value.trim() : '';
  const email = emailEl ? emailEl.value.trim() : '';
  const city = (cityEl && cityEl.value) ? cityEl.value : 'Toronto';
  const appliance = (applianceEl && applianceEl.value) ? applianceEl.value : 'Refrigerator';
  const submitBtn = (formEl && formEl.querySelector) ? formEl.querySelector('.quote-btn-submit') : document.querySelector('.quote-btn-submit');

  const errorBox = (formEl && formEl.querySelector) ? formEl.querySelector('.quote-error-msg') : document.querySelector('.quote-error-msg');
  const showError = function(msg) {
    if (errorBox) {
      errorBox.textContent = msg;
      errorBox.classList.remove('hidden');
    } else {
      alert(msg);
    }
  };
  if (errorBox) {
    errorBox.textContent = '';
    errorBox.classList.add('hidden');
  }

  if (!name || !phone) {
    showError('Please enter your Name and Phone Number.');
    return;
  }

  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
      <svg class="animate-spin h-5 w-5 text-white inline-block mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span>SENDING REQUEST...</span>
    `;
  }

  const payload = {
    name: name,
    phone: phone,
    email: email,
    city: city,
    appliance: appliance,
    form_type: 'quote',
    page: window.location.pathname.split('/').pop() || 'site-quote'
  };

  try {
    const baseUrl = '<?php echo isset($base_url) ? $base_url : ""; ?>';
    const isSubfolder = window.location.pathname.includes('/services/') || window.location.pathname.includes('/locations/') || window.location.pathname.includes('/blog/');
    const scriptPath = isSubfolder ? (baseUrl ? baseUrl + 'send-lead.php' : '../send-lead.php') : (baseUrl ? baseUrl + 'send-lead.php' : 'send-lead.php');
    
    const response = await fetch(scriptPath, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const resData = await response.json();
    console.log('Lead Submission Result:', resData);

    if (response.ok && (resData.status === 'success' || resData.status === 'partial_success')) {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'event': 'web_form_success',
        'appliance': appliance,
        'city': city,
        'value': 1
      });

      const container = formEl.closest('#quote-form-container') || formEl.parentElement;
      const phoneDisp = container.querySelector('.display-user-phone');
      if (phoneDisp) phoneDisp.innerText = phone;
      formEl.classList.add('hidden');
      const successView = container.querySelector('#quote-success-msg');
      if (successView) successView.classList.remove('hidden');
    } else {
      showError('Error sending request: ' + (resData.message || 'Server error. Please call 905-717-8905.'));
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<span>Book Same-Day Repair</span>';
      }
    }
  } catch (err) {
    console.error('Submission error:', err);
    showError('Network error: Could not reach server. Please check your internet or call 905-717-8905.');
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<span>Book Same-Day Repair</span>';
    }
  }
};
</script>
