
<script src="https://elfsightcdn.com/platform.js" async></script>

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
document.querySelectorAll('.allSwiper').forEach((swiperEl) => {

    const isReverse = swiperEl.classList.contains('swiper-reverse');

    new Swiper(swiperEl, {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        speed: 900,

        autoplay: {
            delay: 3500,
            reverseDirection: isReverse // 🔥 THIS IS THE KEY
        },

        breakpoints: {
            768: {
                slidesPerView: 2
            },
            1024: {
                slidesPerView: 3
            }
        }
    });
});
</script>

<script>
const popularReadsSwiper = new Swiper(".popularReadsSwiper", {
  slidesPerView: 3,
  spaceBetween: 40,
  loop: true,
  speed: 1000,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  breakpoints: {
    1024: { slidesPerView: 3 },
    768: { slidesPerView: 2 },
    0: { slidesPerView: 1 },
  },
});

// ⏸ Pause on hover
const swiperEl = document.querySelector('.popularReadsSwiper');
swiperEl.addEventListener('mouseenter', () => popularReadsSwiper.autoplay.stop());
swiperEl.addEventListener('mouseleave', () => popularReadsSwiper.autoplay.start());
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const sound = document.getElementById("clickSound");
  document.querySelectorAll(".click-sound").forEach(btn => {
    btn.addEventListener("click", () => {
      sound.currentTime = 0;  // restart sound
      sound.play();           // play once
    });
  });
});
</script>
  
  <script>
document.querySelectorAll(".category-btn").forEach(btn => {
  btn.addEventListener("click", function () {

    // Remove active from all
    document.querySelectorAll(".category-btn").forEach(b => {
      b.classList.remove("active");
    });

    // Add active to clicked
    this.classList.add("active");
  });
});
</script>


  <script>
  // Optional JS: pause auto-scroll on hover
  const scrollArea = document.querySelector('.auto-scroll');
  if (scrollArea) {
    scrollArea.addEventListener('mouseenter', () => {
      scrollArea.style.animationPlayState = 'paused';
    });
    scrollArea.addEventListener('mouseleave', () => {
      scrollArea.style.animationPlayState = 'running';
    });
  }
</script>
  <!-- Featured post-->
<script>
document.addEventListener("DOMContentLoaded", function () {

  const buttons = document.querySelectorAll(".category-btn");
  const scrollContent = document.getElementById("scrollContent");
  let currentCategory = null;

  /* -----------------------------
     BUILD POST
  ------------------------------ */
  function buildPost(post) {
    return `
      <a href="${post.url}"
         class="click-sound post flex gap-4 items-start hover:opacity-90">

        <img src="${post.thumb}"
             onerror="this.src='<?= base_url('public/front/images/audio-placeholder.jpg') ?>'"
             class="rounded-lg w-20 h-20 lg:w-24 lg:h-24 object-cover flex-shrink-0" />

        <div class="flex-1">
          <h3 class="text-[20px] font-[400] leading-snug line-clamp-2">
            ${post.title}
          </h3>
          <p class="text-[14px] font-[500] text-gray-500 mt-1">
            ${post.date}
          </p>
        </div>
      </a>
    `;
  }

  function isMobileView() {
    return window.matchMedia("(max-width: 767px)").matches;
  }

  /* -----------------------------
     RENDER
  ------------------------------ */
  function render(category) {
    currentCategory = category;
    const posts = allPosts[category] || [];

    /* ✅ NO BLOGS */
    if (posts.length === 0) {
      scrollContent.innerHTML = `
        <div class="py-16 text-center text-gray-400 text-[18px] italic">
          No blogs found in this category.
        </div>
      `;
      scrollContent.classList.remove("auto-scroll");
      return;
    }

    /* GRID */
    let gridHTML = `<div class="posts-grid">`;
    posts.forEach(post => {
      gridHTML += buildPost(post);
    });
    gridHTML += `</div>`;

    const minPosts = isMobileView() ? 3 : 6;

    /* ✅ AUTO SCROLL ONLY IF ENOUGH POSTS */
    if (posts.length >= minPosts) {
      scrollContent.innerHTML = gridHTML + gridHTML; // duplicate
      scrollContent.classList.add("auto-scroll");
    } else {
      scrollContent.innerHTML = gridHTML;
      scrollContent.classList.remove("auto-scroll");
    }
  }

  /* -----------------------------
     DEFAULT LOAD
  ------------------------------ */
  if (buttons.length) {
    buttons[0].classList.add("active");
    render(buttons[0].dataset.category);
  }

  /* -----------------------------
     CATEGORY CLICK
  ------------------------------ */
  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      buttons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      render(btn.dataset.category);
    });
  });

  /* -----------------------------
     RESIZE RECHECK
  ------------------------------ */
  window.addEventListener("resize", () => {
    if (currentCategory) {
      render(currentCategory);
    }
  });

});
</script>




  </script>

  
<!-- pregnancy  section -->
   <script>
    document.querySelectorAll('.mySwiper').forEach((el) => {
      new Swiper(el, {
        slidesPerView: 3,
        spaceBetween: 50,
        loop: true,
        speed: 1500,
        autoplay: {
          delay: 1500,
          disableOnInteraction: false,
        },
        freeMode: false,
        grabCursor: false,
        allowTouchMove: false,
        breakpoints: {
          1024: { slidesPerView: 3 },
          768: { slidesPerView: 2 },
          0: { slidesPerView: 1 },
        },
      });
    });
  </script>


<!--toddler section--> 
 <script>
const swiperToddler = new Swiper(".mytoddler", {
    slidesPerView: 3,
    spaceBetween: 40,
    loop: true,
    speed: 1500,
    autoplay: {
      delay: 1500,
      reverseDirection: true, // 👈 opposite direction
      disableOnInteraction: false,
    },
    grabCursor: true,
    allowTouchMove: true,
    breakpoints: {
      1024: { slidesPerView: 3 },
      768: { slidesPerView: 2 },
      0: { slidesPerView: 1 },
    },
  });
</script>


 <script>
//   const hamburger = document.getElementById('hamburger');
//   const menu = document.getElementById('menu');
//   const menuItems = document.querySelectorAll('.menu-item');

//   // Toggle main menu (mobile)
//   hamburger.addEventListener('click', () => {
//     menu.classList.toggle('open');
//     hamburger.classList.toggle('active'); // this triggers the X animation
//   });

//   menuItems.forEach((item) => {
//     // Mobile click dropdown toggle
//     item.addEventListener('click', () => {
//       if (window.innerWidth <= 900) {
//         item.classList.toggle('open');
//       }
//     });

//     // Desktop hover dropdown
//     item.addEventListener('mouseenter', () => {
//       if (window.innerWidth > 900) {
//         item.classList.add('open');
//       }
//     });
//     item.addEventListener('mouseleave', () => {
//       if (window.innerWidth > 900) {
//         item.classList.remove('open');
//       }
//     });
//   });
</script>


    <script>
    const slider = document.getElementById("slider");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");

    nextBtn.addEventListener("click", () => {
      slider.scrollBy({ left: 300, behavior: "smooth" });
    });

    prevBtn.addEventListener("click", () => {
      slider.scrollBy({ left: -300, behavior: "smooth" });
    });
  </script>
  
  
     <script>
        // Smooth scroll navigation
        const container = document.querySelector('.cards-container');
        const dots = document.querySelectorAll('.w-2.h-2');

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                const cards = document.querySelectorAll('.card');
                cards[index].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
                
                dots.forEach(d => d.classList.remove('bg-blue-500'));
                dots.forEach(d => d.classList.add('bg-gray-300'));
                dot.classList.remove('bg-gray-300');
                dot.classList.add('bg-blue-500');
            });
        });

        // Update active dot on scroll
        container.addEventListener('scroll', () => {
            const cards = document.querySelectorAll('.card');
            let activeIndex = 0;

            cards.forEach((card, index) => {
                const rect = card.getBoundingClientRect();
                if (rect.left < container.clientWidth / 2) {
                    activeIndex = index;
                }
            });

            dots.forEach((dot, index) => {
                if (index === activeIndex) {
                    dot.classList.remove('bg-gray-300');
                    dot.classList.add('bg-blue-500');
                } else {
                    dot.classList.remove('bg-blue-500');
                    dot.classList.add('bg-gray-300');
                }
            });
        });
    </script>
    
    
    
<script>
const swiperPodcast = new Swiper(".mypodcast", {
  slidesPerView: 3,
  spaceBetween: 40,
  loop: true,
  speed: 1200,
  autoplay: {
    delay: 2000,
    disableOnInteraction: false, // keep autoplay after interactions
  },
  grabCursor: true,
  allowTouchMove: true,
  breakpoints: {
    1024: { slidesPerView: 3 },
    768: { slidesPerView: 2 },
    0: { slidesPerView: 1 },
  },
});

/* ⏸ Pause autoplay on hover */
const podcastEl = document.querySelector(".mypodcast");

podcastEl.addEventListener("mouseenter", () => {
  swiperPodcast.autoplay.stop();
});

podcastEl.addEventListener("mouseleave", () => {
  swiperPodcast.autoplay.start();
});
</script>
<script>
// document.addEventListener('DOMContentLoaded', () => {

//     const overlay  = document.getElementById('searchOverlay');
//     const toggles  = document.querySelectorAll('.searchToggle');
//     const closeBtn = document.getElementById('searchClose');
//     const input    = overlay.querySelector('.searchInput');
//     const results  = overlay.querySelector('.searchResults');

//     if (!overlay || !input || !results) {
//         console.error('Search overlay elements missing');
//         return;
//     }

//     // OPEN
//     toggles.forEach(btn => {
//         btn.addEventListener('click', () => {
//             overlay.classList.remove('hidden');
//             input.focus();
//         });
//     });

//     // CLOSE
//     closeBtn.addEventListener('click', () => {
//         overlay.classList.add('hidden');
//         input.value = '';
//         results.innerHTML = '';
//     });

//     // SEARCH
//     let timer;
//     input.addEventListener('keyup', () => {

//         clearTimeout(timer);
//         const q = input.value.trim();

//         if (q.length < 2) {
//             results.innerHTML = '';
//             return;
//         }

//         timer = setTimeout(() => {
//             fetch(`<?= base_url('blog-search') ?>?q=${encodeURIComponent(q)}`)
//                 .then(res => res.text())
//                 .then(html => {
//                     results.innerHTML = html;
//                 });
//         }, 300);

//     });

// });
</script>
<script>

function validateKidsAge() {

  const kidsCount = document.querySelector('[name="kids_count"]').value;
  const kidsAge = document.getElementById('kidsAge').value;
  const errorEl = document.getElementById('kidsAgeError');

  errorEl.style.display = 'none';
  errorEl.textContent = '';

  if (!kidsCount || !kidsAge) return true;

  const ages = kidsAge.split(',').map(a => a.trim()).filter(a => a !== '');

  if (ages.length != kidsCount) {
    errorEl.textContent = `Please enter ${kidsCount} ages separated by commas (e.g. 3,6).`;
    errorEl.style.display = 'block';
    return false;
  }

  return true;
}
const ASK_BASE_URL = '<?= base_url() ?>';

function toggleAskChat() {
      resetAskChooser(); 

  const chooser = document.getElementById('askChooserModal');
  
  if (chooser.classList.contains('active')) {
    closeAllAskModals();
  } else {
    closeAllAskModals();
    chooser.classList.add('active');
  }
}

function openAskChooser() {
  closeAllAskModals();
  document.getElementById('askChooserModal').classList.add('active');
}

function openAskParent() {
  document.getElementById('askChooserModal').classList.remove('active');
  document.getElementById('askParentModal').classList.add('active');
}

function openAskChild() {
  document.getElementById('askChooserModal').classList.remove('active');
  document.getElementById('askChildModal').classList.add('active');
}

function closeAllAskModals() {
  document.querySelectorAll('.ask-chat-popup').forEach(m => m.classList.remove('active'));
}

function backToChooser(currentModalId) {
  document.getElementById(currentModalId).classList.remove('active');
  document.getElementById('askChooserModal').classList.add('active');
}

function resetAskChooser() {
  document.getElementById('askChooserSuccess').style.display = 'none';
  document.getElementById('askChooserDefault').style.display = 'block';
}

function showAskSuccess() {
  document.getElementById('askChooserDefault').style.display = 'none';
  document.getElementById('askChooserSuccess').style.display = 'block';
}

function submitAskForm(e, type) {
  e.preventDefault();

  const formId   = (type === 'parent') ? 'askParentForm' : 'askChildForm';
  const btnId    = (type === 'parent') ? 'askParentSubmitBtn' : 'askChildSubmitBtn';
  const errorId  = (type === 'parent') ? 'askParentError' : 'askChildError';
  const modalId  = (type === 'parent') ? 'askParentModal' : 'askChildModal';

  const form    = document.getElementById(formId);
  const btn     = document.getElementById(btnId);
  const btnText = btn.querySelector('.btn-text');
  const loader = btn.querySelector('.btn-loader');

  errorEl.style.display = 'none';
  errorEl.textContent = '';

  btn.disabled = true;
  if(btnText) btnText.classList.add('hidden');
  if(loader) loader.classList.remove('hidden');

  const formData = new FormData(form);

  fetch(ASK_BASE_URL + 'ask/' + type, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData,
  })
  .then(res => res.json())
  .then(data => {
    // Clear previous field errors
    form.querySelectorAll('.ask-field-error').forEach(el => {
      el.textContent = '';
    });

    if (data.status === 'success') {
      form.reset();
      document.getElementById(modalId).classList.remove('active');
      document.getElementById('askChooserModal').classList.add('active');
      showAskSuccess();
    } else if (data.errors) {
      // Show field-specific errors
      for (const field in data.errors) {
        const fieldErrorEl = form.querySelector(`.ask-field-error[data-field="${field}"]`);
        if (fieldErrorEl) {
          fieldErrorEl.textContent = data.errors[field];
        }
      }
    } else {
      errorEl.textContent = data.message || 'Something went wrong. Please try again.';
      errorEl.style.display = 'block';
    }
  })
  .catch(() => {
    errorEl.textContent = 'Network error. Please try again.';
    errorEl.style.display = 'block';
  })
  .finally(() => {
    btn.disabled = false;
    if(btnText) btnText.classList.remove('hidden');
    if(loader) loader.classList.add('hidden');
  });
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeAllAskModals();
});
</script>



