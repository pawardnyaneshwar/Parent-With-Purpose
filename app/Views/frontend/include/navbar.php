<style>
    /* ====== MOBILE STYLES ====== */
  /* CLEAR (X) ICON INSIDE SEARCH INPUT */
#clearSearch {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    color: #000; /* blue like screenshot */
}

#clearSearch:hover {
    background: rgba(37, 99, 235, 0.08);
}

  /* Default hidden dropdown */
/* Bigger clickable area for arrow */
.submenu-arrow {
    width: 12px;
    height: 12px;
    border-left: 2px solid #333;
    border-bottom: 2px solid #333;
    position: absolute;
    right: 15px;
    top: 18px;
    transform: rotate(-45deg);
    cursor: pointer;
    transition: transform .25s ease;
    z-index: 10;
}

/* Add large invisible tap area */
.submenu-arrow::before {
    content: "";
    position: absolute;
    right: -12px;
    top: -12px;
    width: 35px;   /* tap area width */
    height: 35px;  /* tap area height */
    background: transparent;
}
.menu-link {
    justify-content: space-between;
}

.inner-dropdown {
    position: relative;
    left: 0;
    width: 100%;
    background: #f0f0f0;
    border-left: none;
    max-height: 0;
    overflow: visible !important;
    transition: max-height 0.3s ease;
}
/* Default hidden dropdown */
.inner-dropdown {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transition: max-height .3s ease, opacity .3s ease;
}

/* When submenu opens */
.submenu.open > .inner-dropdown {
    max-height: 500px;
    opacity: 1;
    visibility: visible;
}

/* When submenu is opened */
.submenu.open > .inner-dropdown {
    max-height: 300px;
    opacity: 1;
    visibility: visible;
}

/* Desktop hover dropdown */
@media (min-width: 901px) {
    .submenu {
        position: relative;
    }
    .inner-dropdown {
        position: absolute;
        left: 240px;
        top: 0;
        min-width: 240px;
        background: #fff;
        border-left: 1px solid #eee;
        max-height: none;
        opacity: 0;
        visibility: visible;
        transition: opacity .25s ease;
    }

    .submenu.has-children:hover > .inner-dropdown {
        opacity: 1;
        visibility: visible;
    }
}


    /* DESKTOP SUBMENU HOVER OPEN FIX */
@media (min-width: 901px) {

    /* show first level dropdown */
    .menu-item.open > .dropdown,
    .menu-item:hover > .dropdown {
        display: grid !important;
    }

    /* show second level dropdown */
    .submenu.has-children:hover > .inner-dropdown {
        display: block !important;
        opacity: 1;
        visibility: visible;
    }



    /* arrow rotation ONLY on hover */
  
}
.right-icons1 {
        display: none;
    }
@media (max-width: 900px) {
    nav {
        padding: 8px 12px;
        flex-wrap: wrap;
    }

    .logo {
        flex: 1;
    }

    /* Hide desktop icons in mobile */
    #btn-icon-desktop {
        display: none !important;
    }

    /* Show mobile icons (hamburger only) */
    #btn-icon-mobile {
        display: flex !important;
        margin-left: auto;
        gap: 15px;
    }

    /* Style hamburger */
    .hamburger {
        display: flex;
        flex-direction: column;
        justify-content: center;
        cursor: pointer;
        width: 24px;
        height: 18px;
        gap: 4px;
        margin-left: 15px;
    }

    .hamburger span {
        display: block;
        height: 2px;
        width: 100%;
        background-color: #000;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    /* Menu hidden by default */
    .menu {
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #fff;
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.4s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .menu.open {
        max-height: 80vh;
        overflow-y: auto;
    }

    /* Menu items - stacked like first image */
    .menu-item {
        width: 100%;
        border-bottom: 1px solid #f0f0f0;
        position: relative;
    }

    .menu-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 10px;
        font-size: 16px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .menu-link:hover {
        background-color: #f9f9f9;
        color: #4b0082;
    }

    /* Arrow for items with dropdown */
    .menu-link .arrow {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .menu-item.open > .menu-link .arrow {
        transform: rotate(135deg);
    }

    /* Dropdown for mobile */
    .dropdown {
        position: relative;
        width: 100%;
        background: #f8f8f8;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        box-shadow: none;
        top: 0;
        left: 0;
    }

    .menu-item.open .dropdown {
        max-height: 500px;
        overflow-y: auto;
    }

    /* Remove grid display for mobile */
    .menu .dropdown {
        display: block !important;
        grid-template-columns: 1fr;
        position: relative;
        box-shadow: none;
    }

    /* Submenu items in mobile */
    .dropdown .submenu,
    .inner-dropdown .submenu {
        border-bottom: 1px solid #eaeaea;
    }

   

    .dropdown .submenu > a:hover,
    .inner-dropdown .submenu > a:hover {
        background-color: #f0f0f0;
        color: #4b0082;
    }

    /* Inner dropdown for mobile */
  
    

    /* Remove absolute positioning for mobile */
    .submenu.has-children:hover > .inner-dropdown {
        position: relative;
    }

    /* Adjust arrow for mobile submenus */
    

    .submenu.has-children.open > a::after {
        transform: rotate(90deg);
    }

    /* Contact button in mobile */
    .right-icons {
        display: none;
    }
    .right-icons1 {
        display: block;
        padding: 20px;
        align-self: self-start;
    }
    /* Icons inside menu for mobile */
    .menu .menu-icons {
        display: none !important;
    }

    /* LOGIN/SIGN UP link styling */
    .menu > a.menu-link {
        border-bottom: 1px solid #f0f0f0;
        padding: 16px 20px;
        font-weight: 500;
        color: #333;
        text-decoration: none;
        display: block;
    }

    .menu > a.menu-link:hover {
        background-color: #f9f9f9;
        color: #4b0082;
    }
}
/* Submenu arrow - similar to main menu arrow but smaller */


.submenu-arrow {
    width: 8px;
    height: 8px;
    border-left: 2px solid #333;
    border-bottom: 2px solid #333;
    position: absolute;
    right: 15px;
    top: 14px;
    transform: rotate(-45deg);
    cursor: pointer;
    transition: transform .25s ease;
}

/* Rotate when submenu opens */
.submenu.open > .submenu-arrow {
    transform: rotate(135deg);
}


/* For very small screens */

</style>

<?php
function renderSubmenu($menuSlug, $catSlug, $subs)
{
    if (!is_array($subs) && !is_object($subs)) return;

    echo '<div class="inner-dropdown">';

    foreach ($subs as $s) {

        $hasChildren = !empty($s->children);
        $fullPath = isset($s->full_path) ? $s->full_path : $s->slug;
        $url = base_url($menuSlug . '/' . $catSlug . '/' . $fullPath);

        echo '<div class="submenu ' . ($hasChildren ? 'has-children' : '') . '">';

        // Link = redirect
        echo '<a href="' . $url . '">' . $s->name . '</a>';

        // Arrow (OUTSIDE link)
        if ($hasChildren) {
            echo '<span class="submenu-arrow toggle-submenu"></span>';
        }

        // Recursive dropdown
        if ($hasChildren) renderSubmenu($menuSlug, $catSlug, $s->children);

        echo '</div>';
    }

    echo '</div>';
}

?>



 <nav>
    <div class="logo">
        <a href="<?= base_url(); ?>">
            <img src="<?= base_url('public/front/images/logo_1.png'); ?>" alt="Parent Purpose Logo" class="pr-4 h-14 w-auto" />
        </a>
    </div>
    <div id="btn-icon-mobile" class="menu-icons items-center gap-4 ml-16">

<!--      <button class="p-1 hover:text-purple-700 transition relative">-->
<!--  <svg xmlns="http://www.w3.org/2000/svg" -->
<!--       class="h-5 w-5" -->
<!--       fill="none" -->
<!--       viewBox="0 0 24 24" -->
<!--       stroke="currentColor" -->
<!--       stroke-width="2">-->
<!--    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4" />-->
<!--    <circle cx="9" cy="21" r="1" />-->
<!--    <circle cx="20" cy="21" r="1" />-->
<!--  </svg>-->
<!--</button>-->


      <div class="relative">
  <button class="searchToggle p-1 transition">
    <!-- SEARCH ICON -->
    <svg class="icon-search h-5 w-5"
         xmlns="http://www.w3.org/2000/svg"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <circle cx="11" cy="11" r="8" />
        <line x1="21" y1="21" x2="16.65" y2="16.65" />
    </svg>

    <!-- CLOSE ICON -->
    <svg class="icon-close h-5 w-5 hidden"
         xmlns="http://www.w3.org/2000/svg"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18" />
        <line x1="6" y1="6" x2="18" y2="18" />
    </svg>
</button>




    <!-- SEARCH BOX -->
    
</div>

    </div>

    <!-- Hamburger Button -->
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <div class="menu" id="menu">
        <div class="menu-item <?= service('uri')->getSegment(1) == '' ? 'active' : '' ?>">
            <a href="<?= base_url(); ?>" class="menu-link">HOME</a>
        </div>

        <!-- ================= COURSES MENU ITEM ================= -->
        

<?php foreach ($menus as $m): ?>

<?php
// SPECIAL CASE → Screen-Free Parenting
if ($m->slug == 'screen-free-parenting' && !empty($m->categories)) {

    $cat = $m->categories[0];
?>

<div class="menu-item">

<a href="<?= base_url($m->slug.'/'.$cat->slug) ?>" class="menu-link">
<?= strtoupper($cat->name) ?>

<?php if (!empty($cat->subcategories)): ?>
<span class="arrow"></span>
<?php endif; ?>

</a>

<?php if (!empty($cat->subcategories)): ?>
<div class="dropdown">
<div class="dropdown-inner">

<?php foreach ($cat->subcategories as $sub): ?>

<div class="submenu">
<a href="<?= base_url($m->slug.'/'.$cat->slug.'/'.$sub->slug) ?>">
<?= $sub->name ?>
</a>
</div>

<?php endforeach; ?>

</div>
</div>
<?php endif; ?>

</div>

<?php
continue; // skip default menu code
}
?>

<!-- NORMAL MENU RENDERING -->
<div class="menu-item">

<a href="<?= base_url($m->slug) ?>" class="menu-link">
<?= strtoupper($m->menu_name) ?>
<?php if (!empty($m->categories)): ?>
<span class="arrow"></span>
<?php endif; ?>
</a>

<!-- FIXED DROPDOWN -->
<?php if (!empty($m->categories)): ?>
<div class="dropdown">

<div class="dropdown-inner">

<?php foreach ($m->categories as $cat): ?>

<?php $catHasChildren = !empty($cat->subcategories); ?>

<div class="submenu <?= $catHasChildren ? 'has-children' : '' ?>">

<a href="<?= base_url($m->slug . '/' . $cat->slug) ?>" class="category-title">
<?= $cat->name ?>
</a>

<?php if ($catHasChildren): ?>
<span class="submenu-arrow toggle-submenu"></span>
<?php endif; ?>


<?php if ($catHasChildren): ?>

<?php if (in_array($cat->id,[30,31,32,33,34,35])): ?>

<!-- show only first level -->
<div class="inner-dropdown">

<?php foreach ($cat->subcategories as $sub): ?>

<?php if ($sub->parent_sub_id == '["0"]'): ?>

<div class="submenu">
<a href="<?= base_url($m->slug.'/'.$cat->slug.'/'.$sub->slug) ?>">
<?= $sub->name ?>
</a>
</div>

<?php endif; ?>

<?php endforeach; ?>

</div>

<?php else: ?>

<!-- normal recursive submenu -->
<?php renderSubmenu($m->slug, $cat->slug, $cat->subcategories); ?>

<?php endif; ?>

<?php endif; ?>

</div>

<?php endforeach; ?>

</div>

</div>
<?php endif; ?>

</div>
<?php endforeach; ?>




        <!--<div class="menu-item">-->
        <!--    <a href="<?= base_url('courses') ?>" class="menu-link">-->
        <!--        COURSES-->
        <!--        <?php if (!empty($courseCategories)): ?>-->
        <!--            <span class="arrow"></span>-->
        <!--        <?php endif; ?>-->
        <!--    </a>-->
        <!--    <?php if (!empty($courseCategories)): ?>-->
        <!--        <div class="dropdown">-->
        <!--            <div class="dropdown-inner">-->
        <!--                <?php foreach ($courseCategories as $ccat): ?>-->
        <!--                    <div class="submenu">-->
        <!--                        <a href="<?= base_url('courses/' . $ccat->slug) ?>">-->
        <!--                            <?= $ccat->name ?>-->
        <!--                        </a>-->
        <!--                    </div>-->
        <!--                <?php endforeach; ?>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    <?php endif; ?>-->
        <!--</div>-->

  <div class="menu-item <?= service('uri')->getSegment(1) == 'about-us' ? 'active' : '' ?>">
    <a href="<?= base_url('about-us'); ?>" class="menu-link">
        ABOUT US
    </a>
</div>
<!-- ================= SHOP MENU ITEM ================= -->
<div class="menu-item <?= service('uri')->getSegment(1) == 'shop' ? 'active' : '' ?>">
    <a href="<?= base_url('shop'); ?>" class="menu-link">
        SHOP
    </a>
</div>

<!-- ================= KIDS NAMES MENU ITEM ================= -->
<div class="menu-item <?= service('uri')->getSegment(1) == 'kids-names' ? 'active' : '' ?>">
    <a href="<?= base_url('kids-names'); ?>" class="menu-link">
        KIDS NAMES
    </a>
</div>

<?php if (session()->get('isAuthorLoggedIn')): ?>

<!-- ================= PROFILE MENU ITEM ================= -->
<div class="menu-item has-profile">

    <a href="javascript:void(0)" class="menu-link uppercase">
        <?= esc(explode(' ', trim(session()->get('user_name')))[0]); ?>
        <span class="arrow"></span>
    </a>

    <div class="dropdown">
        <div class="dropdown-inner">

            <div class="submenu">
                <a href="<?= base_url('profile'); ?>">
                    My Profile
                </a>
            </div>

            <div class="submenu">
                <a href="<?= base_url('author-login/logout'); ?>">
                    Logout
                </a>
            </div>

        </div>
    </div>

</div>

<?php else: ?>

<!-- ================= LOGIN / SIGN UP MENU ITEM ================= -->
<div class="menu-item <?= service('uri')->getSegment(1) == 'login' ? 'active' : '' ?>">
    <a href="<?= base_url('authors-login'); ?>" class="menu-link">
        LOGIN / SIGN UP
    </a>
</div>

<?php endif; ?>


      <!--<a href="#" class="menu-link">LOGIN/SIGN UP</a>-->

<!-- Icons -->
    <div id="btn-icon-desktop" class="menu-icons flex items-center gap-4 ml-2">

    
<!--      <button class="p-1 hover:text-purple-700 transition relative">-->
<!--  <svg xmlns="http://www.w3.org/2000/svg" -->
<!--       class="h-5 w-5" -->
<!--       fill="none" -->
<!--       viewBox="0 0 24 24" -->
<!--       stroke="currentColor" -->
<!--       stroke-width="2">-->
<!--    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4" />-->
<!--    <circle cx="9" cy="21" r="1" />-->
<!--    <circle cx="20" cy="21" r="1" />-->
<!--  </svg>-->
<!--</button>-->


     <div class="relative">
 <button class="searchToggle p-1 transition">
    <!-- SEARCH ICON -->
    <svg class="icon-search h-5 w-5"
         xmlns="http://www.w3.org/2000/svg"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <circle cx="11" cy="11" r="8" />
        <line x1="21" y1="21" x2="16.65" y2="16.65" />
    </svg>

    <!-- CLOSE ICON -->
    <svg class="icon-close h-5 w-5 hidden"
         xmlns="http://www.w3.org/2000/svg"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18" />
        <line x1="6" y1="6" x2="18" y2="18" />
    </svg>
</button>



    <!-- SEARCH BOX -->
</div>

    </div>



 <div class="right-icons1">
 <a href="<?= base_url('contact-us'); ?>">
    <button class="all-btn click-sound contact-btn">Contact us</button>
  </a>    </div>
    </div>

    <div class="right-icons">
 <a href="<?= base_url('contact-us'); ?>">
    <button class="all-btn click-sound contact-btn">Contact us</button>
  </a>    </div>
  
  
  
  
  
  </nav>
  
  <!-- SEARCH OVERLAY -->
<!-- SEARCH BAR SECTION -->
<div id="navSearchSection"
     class="overflow-hidden max-h-0 opacity-0 transition-all duration-500 ease-in-out">

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">

<form action="<?= base_url('search-blog') ?>" method="get" class="relative">

    <!-- SEARCH ICON (LEFT) -->
    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
    </span>

    <!-- SEARCH INPUT -->
    <input
        type="text"
        name="q"
        value="<?= esc($_GET['q'] ?? '') ?>"
        placeholder="Get started with #SimplifyingParenting!"
        class="w-full pl-12 pr-40 py-3 rounded-md border border-gray-300
               focus:outline-none focus:ring-2 focus:ring-[#e8cefb]"
        autocomplete="off"
        required
    />

    <!-- CLEAR (X) BUTTON -->
 <!-- CLEAR (X) BUTTON -->
<button
    type="button"
    id="clearSearch"
    class="absolute right-[100px] top-1/2 -translate-y-1/2 hidden">
    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-4 w-4"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18"/>
        <line x1="6" y1="6" x2="18" y2="18"/>
    </svg>
</button>


    <!-- SEARCH BUTTON -->
    <button
        type="submit"
        class="absolute right-2 top-1/2 -translate-y-1/2
               bg-[#FEE253] text-black px-5 py-1.5 transition">
        Search
    </button>

</form>

        </div>
    </div>
</div>



<audio id="clickSound" preload="auto">
  <source src="<?= base_url('public/front/images/click.mp3'); ?>" type="audio/mpeg">
</audio>

<script>
    const box = document.getElementById('navSearchSection');
    const toggleBtns = document.querySelectorAll('.searchToggle');

    function openSearch() {
        box.style.maxHeight = box.scrollHeight + 'px';
        box.classList.remove('opacity-0');
        box.classList.add('opacity-100', 'open');

        toggleBtns.forEach(btn => {
            btn.querySelector('.icon-search')?.classList.add('hidden');
            btn.querySelector('.icon-close')?.classList.remove('hidden');
        });

        box.querySelector('input')?.focus();
    }

    function closeSearch() {
        box.style.maxHeight = '0px';
        box.classList.remove('opacity-100', 'open');
        box.classList.add('opacity-0');

        toggleBtns.forEach(btn => {
            btn.querySelector('.icon-search')?.classList.remove('hidden');
            btn.querySelector('.icon-close')?.classList.add('hidden');
        });
    }

    // Toggle click (mobile + desktop)
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            box.classList.contains('open') ? closeSearch() : openSearch();
        });
    });

    // Click outside closes search
    document.addEventListener('click', (e) => {
        if (!box.contains(e.target) &&
            ![...toggleBtns].some(btn => btn.contains(e.target))) {
            closeSearch();
        }
    });

    // ESC closes search
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeSearch();
        }
    });
</script>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const currentPath = window.location.pathname;

    // 1. Highlight and Toggle Logic for Menu Items
    document.querySelectorAll(".menu-item").forEach(item => {
        const link = item.querySelector(".menu-link");
        const dropdown = item.querySelector(".dropdown");

        if (link) {
            // ✅ Highlighting
            try {
                const linkPath = new URL(link.href).pathname;
                if (currentPath.startsWith(linkPath) && linkPath !== '/') {
                    item.classList.add("active-highlight");
                }
            } catch (e) {}
            
            if (dropdown) {
                // ✅ Click Behavior
                link.addEventListener("click", function(e) {
                    const href = link.getAttribute("href");
                    const isDirectLink = href && (href.includes("screen-free-parenting") || href.includes("/courses"));
                    
                    if (window.innerWidth <= 900) {
                        // MOBILE (<= 900px)
                        if (isDirectLink) {
                            // DIRECT LINK: Navigate on text, toggle only on arrow
                            if (e.target.classList.contains('arrow')) {
                                e.preventDefault();
                                e.stopPropagation();
                                item.classList.toggle("open");
                            }
                        } else {
                            // OTHER MENUS: Toggle dropdown on click
                            e.preventDefault();
                            item.classList.toggle("open");
                        }
                    } else {
                        // DESKTOP (> 900px)
                        if (!isDirectLink) {
                            // Prevent navigation for items with dropdowns on desktop
                            e.preventDefault();
                        }
                    }
                });

                // ✅ Desktop Hover Behavior (> 900px)
                item.addEventListener("mouseenter", () => {
                    if (window.innerWidth > 900) item.classList.add("open");
                });
                item.addEventListener("mouseleave", () => {
                    if (window.innerWidth > 900) item.classList.remove("open");
                });
            }
        }
    });

    // 2. Hamburger Menu Toggle (Mobile)
    const hamburger = document.getElementById("hamburger");
    const menu = document.getElementById("menu");
    if (hamburger && menu) {
        hamburger.addEventListener("click", () => {
            menu.classList.toggle("open");
            hamburger.classList.toggle("active");
            document.body.classList.toggle("no-scroll");
        });
    }

    // 3. Sub-level (Inner) Dropdown Toggles
    document.querySelectorAll(".submenu.has-children .toggle-submenu").forEach(arrow => {
        arrow.addEventListener("click", function(e) {
            if (window.innerWidth <= 900) {
                e.preventDefault();
                e.stopPropagation();
                arrow.parentElement.classList.toggle("open");
            }
        });
    });

    // 4. Search Bar Highlighting / Clearing Logic
    const searchInput = document.querySelector('#navSearchSection input[name="q"]');
    const clearSearchBtn = document.getElementById('clearSearch');
    const searchBox = document.getElementById('navSearchSection');

    if (searchInput && clearSearchBtn && searchBox) {
        const toggleClearBtn = () => {
            if (searchInput.value.trim() !== '') {
                clearSearchBtn.classList.remove('hidden');
            } else {
                clearSearchBtn.classList.add('hidden');
            }
        };

        toggleClearBtn(); // Initial check
        searchInput.addEventListener('input', toggleClearBtn);

        clearSearchBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            searchInput.value = '';
            toggleClearBtn();
            searchInput.focus();
        });
    }
});
</script>


