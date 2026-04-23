<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<?php
$s3Base = rtrim(getenv('AWS_S3_URL'), '/');

$categoryColors = [
    '#1a99ee','#fee253','#ffb3fa','#de3b6f','#4ade80',
    '#f97316','#22c55e','#06b6d4','#6366f1','#8b5cf6',
    '#ec4899','#f59e0b','#10b981','#84cc16','#0ea5e9',
    '#14b8a6','#9333ea','#eab308','#fb7185','#34d399',
    '#60a5fa','#f472b6','#a3e635','#f87171','#c084fc',
];
$categoryColorMap = [];
$index = 0;

foreach ($categories as $cat) {
    $slug = url_title($cat->name, '-', true);
    $categoryColorMap[$slug] = $categoryColors[$index % count($categoryColors)];
    $index++;
}

function catColor($slug, $map) {
    return $map[$slug] ?? '#ccc';
}
?>

<h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">
    Shop
</h2>

<section class="bg-white">
<div class="max-w-7xl xl:max-w-screen-2xl  mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10">

<!-- ================= CATEGORY BUTTONS ================= -->
<div class="flex flex-wrap items-center justify-between gap-6 mb-8">

  <!-- CATEGORY BUTTONS -->
  <div id="categoryRow" class="flex flex-wrap gap-10 justify-center lg:justify-start">

    <button class="category-btn active flex items-center gap-2" data-category="all">
      <span class="border border-black arrow-shadow w-6 h-5 flex items-center justify-center bg-[#B284BE]">
        <span class="tick text-white">✔</span>
      </span>
      <span class="text-[15px] font-[500]">All</span>
    </button>

    <?php foreach ($categories as $cat): ?>
    <?php
      $slug  = url_title($cat->name, '-', true);
      $color = catColor($slug, $categoryColorMap);
    ?>
    <button class="category-btn flex items-center gap-2" data-category="<?= esc($slug) ?>">
      <span class="border border-black rounded-sm arrow-shadow w-6 h-5 flex items-center justify-center"
            style="background-color:<?= $color ?>">
        <span class="tick hidden text-white">✔</span>
      </span>
      <span class="text-[15px] font-[500]"><?= esc($cat->name) ?></span>
    </button>
    <?php endforeach; ?>

  </div>
</div>

<!-- ================= SEARCH + GENDER + AGE ROW ================= -->
<div class="bg-gray-50 p-6 border border-gray-100 rounded-sm mb-12">
    <div class="grid grid-cols-2 md:grid-cols-11 gap-6 items-end">
      
      <!-- SEARCH BOX (3/11 desktop, full row mobile) -->
      <div class="col-span-2 md:col-span-3">
        <label class="block text-[14px] font-[600] text-gray-700 mb-1">Search</label>
        <div class="relative">
            <input
              type="text"
              id="productSearch"
              placeholder="Search products..."
              class="w-full border border-black px-4 py-2 pr-10 text-[15px] focus:outline-none bg-white"
            />
            <!-- CLEAR BUTTON -->
            <button
              type="button"
              id="clearSearch1"
              class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 text-[20px] leading-none">
              &times;
            </button>
        </div>
      </div>

      <!-- Gender Filter (3/11 desktop, full row mobile) -->
      <div class="col-span-2 md:col-span-3">
        <label class="block text-[14px] font-[600] text-gray-700 mb-1">Gender</label>
        <select id="genderFilter" class="w-full border border-black px-4 py-2 text-[15px] focus:outline-none bg-white cursor-pointer click-sound">
          <option value="all">All Genders</option>
          <option value="boys">Boys</option>
          <option value="girls">Girls</option>
        </select>
      </div>

      <!-- Age Group Filter (3/11 desktop, full row mobile) -->
      <div class="col-span-2 md:col-span-3">
        <label class="block text-[14px] font-[600] text-gray-700 mb-1">Age Group</label>
        <select id="ageFilter" class="w-full border border-black px-4 py-2 text-[15px] focus:outline-none bg-white cursor-pointer click-sound">
          <option value="all">All Ages</option>
          <option value="0-2 years (infants/babies)">0-2 Years (Infants/Babies)</option>
          <option value="3-5 years (toddlers)">3-5 Years (Toddlers)</option>
          <option value="6-12 years (kids)">6-12 Years (Kids)</option>
          <option value="13-19 years (teens)">13-19 Years (Teens)</option>
          <option value="adults">Adults</option>
        </select>
      </div>

      <!-- Search Button (1/11 desktop, 1/2 mobile) -->
      <div class="col-span-1 md:col-span-1">
        <button id="applyFiltersBtn" class="w-full all-btn click-sound custom-shadow bg-[#FEE253] border border-black text-[15px] px-4 py-[9px] font-[500] hover:bg-yellow-500">
          Search
        </button>
      </div>

      <!-- Reset Button (1/11 desktop, 1/2 mobile) -->
      <div class="col-span-1 md:col-span-1">
        <button id="resetFiltersBtn" class="w-full all-btn click-sound custom-shadow bg-white border border-black text-[15px] px-4 py-[9px] font-[500] hover:bg-gray-100">
          Reset
        </button>
      </div>

    </div>
</div>

<!-- ================= PRODUCTS GRID ================= -->
<div id="productGrid"
     class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

<?php if (!empty($products)): ?>
<?php foreach ($products as $p): ?>

<?php
$img = $s3Base . '/uploads/products/' . $p->image;

$catNames = explode(',', $p->category_names ?? '');
$catSlugs = array_map(function ($n) {
    return url_title(trim($n), '-', true);
}, $catNames);
?>

<div class="rounded-lg product-card bg-white shadow-md overflow-hidden flex flex-col"
     data-categories="<?= esc(implode(' ', $catSlugs)) ?>"
     data-gender="<?= esc(strtolower($p->gender ?? '[]')) ?>"
     data-age-group="<?= esc(strtolower($p->age_group ?? '[]')) ?>"
     data-search="<?= esc(
        strtolower(
          $p->name . ' ' .
          strip_tags($p->description) . ' ' .
          $p->category_names
        )
     ) ?>">


<div class="overflow-hidden">
    <img src="<?= $img ?>"
         class="w-full h-56 object-cover transition-transform duration-500 ease-out hover:scale-105">
</div>

<div class="p-4 flex flex-col flex-grow">

<!-- CATEGORY LABELS -->
<div class="flex flex-wrap gap-4 mb-3">
<?php foreach ($catNames as $i => $name): ?>
<?php
$slug  = $catSlugs[$i];
$color = catColor($slug, $categoryColorMap);
?>
<button class="product-category-btn flex items-center gap-2"
        data-category="<?= esc($slug) ?>">
    <div class="w-6 h-5 border border-black rounded-sm arrow-shadow"
         style="background-color:<?= $color ?>"></div>
    <span class="text-[15px] font-[500]"><?= esc(trim($name)) ?></span>
</button>
<?php endforeach; ?>

</div>
<h3 class="text-[20px] font-[500] mb-2">
    <?= esc($p->name) ?>
</h3>
<p class="text-gray-600 text-[15px] mb-3">
    <?= word_limiter(strip_tags($p->description), 14) ?>
</p>



<div class="mt-auto">
    <p class="text-[18px] font-[600] mb-3">
        ₹<?= number_format($p->price, 2) ?>
    </p>

    <button
        class="buy-now-btn block w-full all-btn click-sound custom-shadow bg-[#FEE253] text-[16px] px-3 py-2 font-[400] hover:bg-yellow-500"
        data-id="<?= $p->id ?>"
        data-url="<?= esc($p->product_url) ?>">
        Buy Now
    </button>
</div>

</div>
</div>
<?php endforeach; ?>
<?php else: ?>
    <div class="col-span-full text-center py-16">
        <p class="text-[18px] text-gray-600 font-[500]">
            No products found
        </p>
    </div>
<?php endif; ?>


</div>

<div id="noProducts"
     class="hidden text-center py-16 col-span-full">
    <p id="noProductsText"
       class="text-[18px] text-gray-600 font-[500]">
        No products found
    </p>
</div>

</div>
</section>

<!-- ================= BUY MODAL ================= -->
<div id="buyModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
  <div class="bg-white w-full max-w-md p-6 relative m-4 md:m-0">

    <button id="closeModal" class="absolute top-2 right-3 text-[32px]">&times;</button>

    <h3 class="text-[22px] font-[500] mb-4">Enter your details</h3>

   <form id="buyForm" novalidate>

  <input type="hidden" name="product_id" id="product_id">
  <input type="hidden" name="redirect_url" id="redirect_url">

  <!-- NAME -->
  <div class="mb-3">
    <input type="text" name="name" id="name"
           placeholder="Your Name"
           class="w-full border p-2">
    <p class="text-red-600 text-sm mt-1 hidden" id="err-name"></p>
  </div>

  <!-- EMAIL -->
  <div class="mb-3">
    <input type="email" name="email" id="email"
           placeholder="Email"
           class="w-full border p-2">
    <p class="text-red-600 text-sm mt-1 hidden" id="err-email"></p>
  </div>

  <!-- PHONE -->
  <div class="mb-4">
    <input type="text" name="phone" id="phone"
           placeholder="Phone"
           class="w-full border p-2">
    <p class="text-red-600 text-sm mt-1 hidden" id="err-phone"></p>
  </div>


  <!-- SUBMIT -->
  <button type="submit"
          id="submitBtn"
          class="w-full bg-black text-white py-2 flex items-center justify-center gap-2">
      <span id="btnText">Continue</span>
      <span id="btnLoader"
            class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
  </button>

</form>


  </div>
</div>
<script>
let activeCategory = 'all';
let activeGender = 'all';
let activeAgeGroup = 'all';
</script>

<script>

// ================= PRODUCT SEARCH WITH CLEAR =================
const searchInput = document.getElementById('productSearch');
const clearBtn    = document.getElementById('clearSearch1');

searchInput.addEventListener('input', () => {
    const keyword = searchInput.value.trim();
    clearBtn.classList.toggle('hidden', keyword.length === 0);
});

// Apply Filters on Button Click
document.getElementById('applyFiltersBtn').addEventListener('click', function() {
    activeGender = document.getElementById('genderFilter').value;
    activeAgeGroup = document.getElementById('ageFilter').value;
    applyFilters();
});

// Reset Filters
document.getElementById('resetFiltersBtn').addEventListener('click', function() {
    searchInput.value = '';
    document.getElementById('genderFilter').value = 'all';
    document.getElementById('ageFilter').value = 'all';
    
    activeCategory = 'all';
    activeGender = 'all';
    activeAgeGroup = 'all';
    
    // Reset category buttons UI
    document.querySelectorAll('.category-btn').forEach(b => {
      b.classList.remove('active');
      b.querySelector('.tick')?.classList.add('hidden');
    });
    const allBtn = document.querySelector('.category-btn[data-category="all"]');
    if (allBtn) {
        allBtn.classList.add('active');
        allBtn.querySelector('.tick')?.classList.remove('hidden');
    }

    clearBtn.classList.add('hidden');
    applyFilters();
});

function applyFilters() {
  const keyword = searchInput.value.toLowerCase().trim();
  let visibleCount = 0;

  document.querySelectorAll('.product-card').forEach(card => {
    // Category Filter
    const inCategory =
      activeCategory === 'all' ||
      card.dataset.categories.includes(activeCategory);

    // Search Filter
    const matchSearch =
      keyword === '' || card.dataset.search.includes(keyword);

    // Gender Filter
    let matchGender = true;
    if (activeGender !== 'all') {
        try {
            const cardGenders = JSON.parse(card.dataset.gender);
            matchGender = cardGenders.length === 0 || cardGenders.includes(activeGender);
        } catch (e) {
            matchGender = true;
        }
    }

    // Age Group Filter
    let matchAge = true;
    if (activeAgeGroup !== 'all') {
        try {
            const cardAges = JSON.parse(card.dataset.ageGroup);
            matchAge = cardAges.length === 0 || cardAges.includes(activeAgeGroup);
        } catch (e) {
            matchAge = true;
        }
    }

    const show = inCategory && matchSearch && matchGender && matchAge;

    card.classList.toggle('hidden', !show);
    if (show) visibleCount++;
  });

  if (visibleCount === 0) {
    noProductsBox.classList.remove('hidden');
    noProductsText.textContent = 'No products match your filters';
  } else {
    noProductsBox.classList.add('hidden');
  }
}

// Clear Search X button
clearBtn.addEventListener('click', (e) => {
  e.preventDefault();
  e.stopPropagation();

  searchInput.value = '';
  clearBtn.classList.add('hidden');
  applyFilters();
});

</script>

<script>
let locationReady = false;
</script>

<!-- ================= FILTER + MODAL SCRIPT ================= -->
<script>
// ================= CATEGORY FILTER =================
const noProductsBox  = document.getElementById('noProducts');
const noProductsText = document.getElementById('noProductsText');

document.querySelectorAll('.category-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.category-btn').forEach(b => {
      b.classList.remove('active');
      b.querySelector('.tick')?.classList.add('hidden');
    });

    btn.classList.add('active');
    btn.querySelector('.tick')?.classList.remove('hidden');

    activeCategory = btn.dataset.category;
    applyFilters();
  });
});


// ================= CARD CATEGORY CLICK =================
document.querySelectorAll('.product-category-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document
      .querySelector(`.category-btn[data-category="${btn.dataset.category}"]`)
      ?.click();
  });
});

// ================= BUY MODAL =================
const modal = document.getElementById('buyModal');
const form = document.getElementById('buyForm');
const submitBtn = document.getElementById('submitBtn');
const btnText = document.getElementById('btnText');
const btnLoader = document.getElementById('btnLoader');

const nameInput  = document.getElementById('name');
const emailInput = document.getElementById('email');
const phoneInput = document.getElementById('phone');

const errName  = document.getElementById('err-name');
const errEmail = document.getElementById('err-email');
const errPhone = document.getElementById('err-phone');

function resetErrors() {
  [errName, errEmail, errPhone].forEach(e => {
    e.textContent = '';
    e.classList.add('hidden');
  });
}

function showError(el, msg) {
  el.textContent = msg;
  el.classList.remove('hidden');
}

function validateForm() {
  let valid = true;
  resetErrors();

  if (nameInput.value.trim().length < 2) {
    showError(errName, 'Please enter your name');
    valid = false;
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(emailInput.value.trim())) {
    showError(errEmail, 'Please enter a valid email');
    valid = false;
  }

  const phoneRegex = /^[6-9]\d{9}$/;
  if (!phoneRegex.test(phoneInput.value.trim())) {
    showError(errPhone, 'Enter valid 10-digit mobile number');
    valid = false;
  }

  return valid;
}

// Open modal
document.querySelectorAll('.buy-now-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    form.reset();
    resetErrors();

    document.getElementById('product_id').value = btn.dataset.id;
    document.getElementById('redirect_url').value = btn.dataset.url;

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // 🔥 Fetch location when modal opens
    resolveUserLocation();
  });
});


// Close modal
document.getElementById('closeModal').onclick = () => {
  modal.classList.add('hidden');
  modal.classList.remove('flex');
};

// ================= FORM SUBMIT WITH VALIDATION + LOADER =================
form.addEventListener('submit', e => {
  e.preventDefault();

  if (!validateForm()) return;

  // Loader ON
  submitBtn.disabled = true;
  btnText.textContent = 'Please wait';
  btnLoader.classList.remove('hidden');

  fetch('<?= base_url("shop/enquiry") ?>', {
    method: 'POST',
    body: new FormData(form)
  })
  .then(res => res.json())
  .then(res => {
    if (res.status === 'success') {
      window.open(res.url, '_blank');
      modal.classList.add('hidden');
      form.reset();
      resetErrors();
    }
  })
  .catch(() => {
    alert('Something went wrong. Please try again.');
  })
  .finally(() => {
    // Loader OFF
    submitBtn.disabled = false;
    btnText.textContent = 'Continue';
    btnLoader.classList.add('hidden');
  });
});
</script>
<script>
// ===== GET EXACT ADDRESS USING GPS + REVERSE GEOCODING =====
async function fetchFullAddress(lat, lng) {
  const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;

  const res = await fetch(url, {
    headers: {
      'Accept': 'application/json',
      'User-Agent': 'ParentPurposeShop/1.0'
    }
  });

  const data = await res.json();
  return data.display_name || '';
}

</script>
<script>
async function resolveUserLocation() {
  locationReady = false;

  if (!navigator.geolocation) {
    locationReady = true;
    return;
  }

  navigator.geolocation.getCurrentPosition(
    async position => {
      const lat = position.coords.latitude;
      const lng = position.coords.longitude;

      document.getElementById('latitude').value = lat;
      document.getElementById('longitude').value = lng;

      try {
        const res = await fetch(
          `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`,
          { headers: { 'User-Agent': 'ParentPurposeShop/1.0' } }
        );
        const data = await res.json();
        document.getElementById('address').value = data.display_name || '';
      } catch (e) {
        console.warn('Reverse geocoding failed');
      }

      locationReady = true;
    },
    err => {
      console.warn('Location permission denied');
      locationReady = true; // allow submit without location
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}
</script>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
