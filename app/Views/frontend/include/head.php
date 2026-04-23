<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= esc($meta_title ?? 'Parent Purpose') ?></title>
    <meta name="description" content="<?= esc($meta_description ?? 'Parent Purpose | Parenting made meaningful') ?>">
    <meta name="keywords" content="<?= esc($meta_keywords ?? 'parenting, kids, family') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="icon" type="image/x-icon" href="<?= base_url('public/front/images/favicon.png') ?>">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Tenor+Sans&display=swap" rel="stylesheet">
 
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
  />
  <link rel="stylesheet" href="<?php echo base_url('back/dist/css/icons/tabler-icons/tabler-icons.min.css') ?>" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      font-weight: 400;
      font-size: 15px;
      line-height: 100%;
      background-color: #f6f6f6;
    }
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 25px;
      background-color: #fff;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
       position: relative;
      
      z-index: 1000;
    }
#btn-icon-desktop  {
    display: flex;
}
#btn-icon-mobile  {
    display: none;
}
    .logo {
      font-weight: 700;
      font-size: 18px;
      color: #4b0082;
      line-height: 1;
    }

/* ====== MENU ====== */
.menu {
  display: flex;
  align-items: center;
  gap: 1.7rem;
}

.menu-item {
  position: relative;
}
/* Active parent menu */
/* Dropdown visible ONLY when .open */
.menu-item .dropdown {
    display: none;
}

.menu-item.open > .dropdown {
    display: block;
}

/* Highlight parent menu */
.menu-item.active-highlight > .menu-link 
 {
    color: #4b0082;
    font-weight: 600;
}

.submenu > .inner-dropdown {
    display: none;
}

.submenu.open > .inner-dropdown {
    display: block;
}

/* Active styles */
.menu-item.active > .menu-link,
.menu-item.open > .menu-link {
    color: #4b0082;
    font-weight: 600;
}

.submenu.open > a {
    color: #4b0082;
    font-weight: 600;
}

/* MENU HEADING */
.menu-link {
  text-decoration: none;
  color: #000;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 5px;
  transition: color 0.3s ease;
  cursor: pointer;
}

.menu-link:hover {
  color: #4b0082;
}

/* Arrow beside menu name */
.arrow {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-left: 2px solid currentColor;
  border-bottom: 2px solid currentColor;
  transform: rotate(-45deg);
  margin: 0 0 5px 5px;
  transition: transform 0.3s ease;
}

/* MAIN DROPDOWN GRID */
.menu .dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  background: #ffffff;
  display: none;
  padding: 0;
  box-shadow: 0px 5px 20px rgba(0,0,0,0.15);
  z-index: 999;
  grid-template-columns: 250px auto;
  grid-gap: 0;
}

.menu-item:hover .dropdown {
  display: grid;
}

/* SUBMENU WRAPPER */
.dropdown .submenu,
.inner-dropdown .submenu {
  position: relative;
  background: #fff;
  cursor: pointer;
}

/* Make anchors block — THIS FIXES HOVER LEAK */
.dropdown .submenu > a,
.inner-dropdown .submenu > a {
  display: block;
  padding: 12px 18px;
  color: #000;
  text-decoration: none;
  transition: all 0.2s ease;
}

/* CLEAN HOVER — applies ONLY to hovered item */
.dropdown .submenu > a:hover,
.inner-dropdown .submenu > a:hover {
  background: #f8f8f8;
  color: #4b0082;
  padding-left: 22px;
}

/* REMOVE BACKGROUND from submenu wrapper 
   to prevent hover leaking to all levels */
.dropdown .submenu:hover,
.inner-dropdown .submenu:hover {
  background: none;
}

/* INNER DROPDOWN (right panel) */
.inner-dropdown {
  position: absolute;
  left: 250px;
  top: 0;
  width: 260px;
  background: #fff;
  border-left: 1px solid #e6e6e6;
  padding: 0;
  display: none;
  min-height: 100%;
}

/* Show sub-panel */
.submenu.has-children:hover > .inner-dropdown {
  display: block;
}

/* Right arrow for items with children */
.submenu.has-children > a::after {
 
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #4b0082;
  opacity: 0.6;
  font-size: 18px;
  transition: all 0.2s ease;
}

/* Rotate arrow on hover of ANCHOR only */
.submenu.has-children > a:hover::after {
  transform: translateY(-50%) rotate(90deg);
  opacity: 1;
}

/* Remove border on last child */
.inner-dropdown .submenu:last-child > a,
.dropdown .submenu:last-child > a {
  border-bottom: none;
}


  

.category-btn .tick {
  opacity: 0;
  transform: scale(0);
  transition: all 0.3s ease-in-out;
      bottom: 0.5rem;
}

.category-btn.active .tick {
  opacity: 1;
  transform: scale(1);
}

    /* Contact button */
.contact-btn {
    background-color: #FEE253;
    border: none;
    
    padding: 8px 15px;
    font-size: 15px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: all 0.2s ease;
     margin: 0;
    box-shadow: 0px 2px 2px 2px rgba(0, 0, 0, 35.9);
}


    /* Contact button */
.contact-btn {
  background-color: #FEE253;
  border: 0 solid transparent;
  padding: 8px 15px;
  font-size: 15px;
  cursor: pointer;
  font-family: 'DM Sans', sans-serif;
  transition: all 800ms cubic-bezier(0.19, 1, 0.22, 1);
  margin: 0;
  box-shadow: 0px 2px 2px 2px rgb(0 0 0 / 64%);
  position: relative;
  outline: 1px solid rgba(0, 0, 0, 0.4);
  outline-offset: 0;
}

/* Hover effect: move + animated black outline glow */
.contact-btn:hover {
            transform: translate(-4px, -4px);
        box-shadow: 4px 4px 0 0 #000;
        outline: 1px solid rgba(0, 0, 0, 0.4);;
}
.all-btn {
      transition: all 800ms cubic-bezier(0.19, 1, 0.22, 1);

}
.all-btn:hover {
            transform: translate(-4px, -4px);
        box-shadow: 4px 4px 0 0 #000;
        outline: 1px solid rgba(0, 0, 0, 0.4);;
}

    .right-icons {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    /* ====== MOBILE STYLES ====== */
    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      cursor: pointer;
      width: 24px;
      height: 18px;
      gap: 4px;
    }

    .hamburger span {
      display: block;
      height: 2px;
      width: 100%;
      background-color: #000;
      border-radius: 2px;
      transition: all 0.3s ease;
    }
    /* Hide all dropdowns */
.menu-item .dropdown {
    display: none;
}

/* Show dropdown when active */
.menu-item.active .dropdown {
    display: grid;
}

/* Highlight active menu */
.menu-item.active > .menu-link {
    color: #4b0082;
    font-weight: 600;
}

/* Rotate arrow when active */
.menu-item.active .arrow {
    transform: rotate(136deg);
    transition: 0.3s ease;
}

    
    /* ===== HAMBURGER TO X ANIMATION ===== */
.hamburger.active span:nth-child(1) {
  transform: rotate(45deg) translate(4px, 4px);
}

.hamburger.active span:nth-child(2) {
  opacity: 0;
}

.hamburger.active span:nth-child(3) {
  transform: rotate(-45deg) translate(4px, -4px);
}

/* Smooth transition */
.hamburger span {
  transition: all 0.3s ease;
}

/* Footer style */
    input, textarea {
      border: 1px solid #000;
      outline: none;
      padding: 8px;
      font-size: 14px;
      width: 100%;
    }

   .send-btn {
    background-color: #FEE253;
    border: none;
    padding: 8px 13px;
    font-size: 15px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: all 0.2s ease;
    box-shadow: 0px 2px 2px 2px rgb(0 0 0 / 82%);
    width: 45%;
}


/*css  for  1  st  section  header */

  .btn-group {
      display: inline-flex;
      align-items: center;
      gap: 0;
      box-shadow: 2px 3px 6px rgba(0, 0, 0, 0.2);
      transition: all 0.2s ease;
    }
    .btn-group:hover {
      transform: translateY(-2px);
      box-shadow: 3px 4px 8px rgba(0, 0, 0, 0.3);
    }
    .btn-main {
      background-color: #fee253;
      color: black;
      font-family: 'DM Sans', sans-serif;
      font-size: 15px;
      font-weight: 500;
      padding: 10px 20px;
      border: none;
      outline: none;
    }
    .btn-arrow {
      background-color: white;
      border: 1px solid black;
      padding: 10px 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .btn-arrow svg {
      width: 18px;
      height: 18px;
    }
.custom-shadow {
  box-shadow: 0 2px 2px 2px rgb(0 0 0 / 72%);
}


.customcard {
    box-shadow:0px 4px 4px 0px rgb(0 0 0 / 94%);
}
 .arrow-shadow {
    filter: drop-shadow(2px 3px 1px rgba(0, 0, 0, 0.6)); /* bottom-right shadow */
  }

  /* Optional: gives subtle 3D look */
  .arrow-border {
    stroke: black;
    stroke-width: 1.5;
  }
  
  
 
/* smooth zoom-in hover effect */
.pregnancy-image {
  transition: transform 0.6s ease;
  transform: scale(1);
}

.pregnancy-image:hover {
  transform: scale(1.05);
}

/*featured post  section*/
     @keyframes scrollUp {
      0% { transform: translateY(0); }
      100% { transform: translateY(-50%); }
    }

    .scroll-container {
      overflow: hidden;
      height: 520px;
      position: relative;
    }

    .scroll-content {
      display: flex;
      flex-direction: column;
      animation: scrollUp 22s linear infinite;
    }

    /* pause both on hover */
  .scroll-container {
  overflow: hidden;
  height: 400px;
  position: relative;
}

.scroll-content {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  animation: continuousScroll 25s linear infinite;
}

.scroll-container:hover .scroll-content {
  animation-play-state: paused;
}

.scroll-row {
  display: flex;
  gap: 1rem;
}

.post {
  flex: 1;
  background: white;
  padding: 1rem;

  display: flex;
  align-items: center;
  gap: 1rem;
  transition: transform 0.3s ease;
}

.post:hover {
  transform: scale(1.03);
}

/* Smooth continuous upward scroll */
@keyframes continuousScroll {
  0% { transform: translateY(0); }
  100% { transform: translateY(-50%); }
}




  /* Hide Elfsight watermark / attribution link */
  a[title*="Free Instagram Feed widget"] {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
  }

/* Mobile responsive */
@media (max-width: 640px) {
  .scroll-row {
    flex-direction: column;
  }
}



    /* Menu hidden by default in mobile */
    @media (max-width: 900px) {
      .menu {
        position: absolute;
        top: 90%;
        left: 0;
        background-color: #fff;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        gap: 0;
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.4s ease;
      }
    .contact-btn {
        padding: 6px 12px;
        font-size: 13px;
        display: block;
        margin: 0 auto;
    }

      .menu.open {
        max-height: 600px; /* adjust for number of items */
      }

      .menu-item,
      .menu-link {
        width: 100%;
        padding: 4px 10px;
      }

      .dropdown {
        position: relative;
        box-shadow: none;
        opacity: 1;
        top:0;
        visibility: visible;
        background: #fafafa;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        
      }

      .menu-item.open .dropdown {
        max-height: 200px;
      }

      .menu-item.open .arrow {
        transform: rotate(135deg);
      }

      .hamburger {
        display: flex;
      }

      .right-icons {
        display: none;
      }
      #btn-icon-desktop  {
    display: none;
}
#btn-icon-mobile  {
    display: flex;
}
    }
    
   
    .cs-overlay-content a {
    position: relative;
    z-index: 1;
}

.post-format-icon > a {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    line-height: 40px;
    font-size: 0.875rem;
    color: #000000;
    background: rgb(255 255 255);
    border-radius: 100%;
    transition: .2s ease all;
}
.post-format-icon > a.cs-format-video {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    transition: .2s ease all;
background-image: url('<?= base_url('public/front/play1.svg') ?>');
    background-repeat: no-repeat;
    background-size: 30px;
    background-position: center;
}

.post-format-icon > a.cs-format-audio {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    transition: .2s ease all;
background-image: url('<?= base_url('public/front/music4.png') ?>');
    background-repeat: no-repeat;
    background-size: 30px;
    background-position: center;
}

.post-format-icon > a:after {
    position: relative;
    font-family: "cs-icons";
    font-style: normal;
    opacity: 1;
    width: auto;
}

.post-format-icon:hover > a {
    background-color: #FEE253;   /* Only change color */
    transform: scale(1.15);
}

  </style>
</head>
<body>