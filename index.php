<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NOVA — Dev Portfolio & Store</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Sora:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #08070c;
      --bg-soft: #0f0e17;
      --panel: #13121c;
      --cyan: #5ef1ff;
      --violet: #a06bff;
      --pink: #ff5ec4;
      --text: #eae8f5;
      --muted: #8b87a3;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Sora', sans-serif;
      overflow-x: hidden;
      position: relative;
    }

    #bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      opacity: 0.55;
    }

    body>*:not(#bg-canvas):not(#navbar) {
      position: relative;
      z-index: 1;
    }

    #navbar {
      z-index: 999 !important;
    }

    h1,
    h2,
    h3,
    .display {
      font-family: 'Space Grotesk', sans-serif;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg);
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(var(--cyan), var(--violet));
      border-radius: 4px;
    }

    /* Noise / grid bg */
    .grid-bg {
      background-image:
        linear-gradient(rgba(94, 241, 255, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(94, 241, 255, 0.04) 1px, transparent 1px);
      background-size: 48px 48px;
    }

    .glow-text {
      background: linear-gradient(90deg, var(--cyan), var(--violet) 60%, var(--pink));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .glass {
      background: rgba(19, 18, 28, 0.55);
      backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Navbar */
    #navbar {
      transition: all .45s cubic-bezier(.4, 0, .2, 1);
    }

    #navbar .nav-inner {
      transition: all .45s cubic-bezier(.4, 0, .2, 1);
      border-radius: 9999px;
      border: 1px solid transparent;
    }

    #navbar.scrolled {
      padding-top: 0.75rem;
    }

    #navbar.scrolled .nav-inner {
      background: rgba(13, 12, 20, 0.7);
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
      border: 1px solid rgba(94, 241, 255, 0.15);
      box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(94, 241, 255, 0.04);
      padding: 0.7rem 1.75rem;
    }

    .nav-link {
      position: relative;
      color: var(--muted);
      transition: color .3s ease;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -4px;
      width: 0;
      height: 1.5px;
      background: linear-gradient(90deg, var(--cyan), var(--violet));
      transition: width .35s ease;
    }

    .nav-link:hover {
      color: var(--text);
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .logo-mark {
      background: linear-gradient(135deg, var(--cyan), var(--violet));
      -webkit-mask-image: linear-gradient(black, black);
    }

    /* Cart bounce */
    @keyframes cartPop {
      0% {
        transform: scale(1);
      }

      30% {
        transform: scale(1.35) rotate(-8deg);
      }

      60% {
        transform: scale(0.92) rotate(4deg);
      }

      100% {
        transform: scale(1) rotate(0);
      }
    }

    .cart-pop {
      animation: cartPop .45s ease;
    }

    @keyframes badgeIn {
      0% {
        transform: scale(0);
        opacity: 0;
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .badge-in {
      animation: badgeIn .3s cubic-bezier(.34, 1.56, .64, 1);
    }

    /* Hero */
    #hero-canvas {
      position: absolute;
      inset: 0;
      z-index: 0;
    }

    .hero-fade {
      background: radial-gradient(ellipse at 50% 50%, transparent 0%, var(--bg) 78%);
    }

    @keyframes floatY {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-14px);
      }
    }

    .float {
      animation: floatY 4.5s ease-in-out infinite;
    }

    @keyframes pulseDot {

      0%,
      100% {
        opacity: .4;
        transform: scale(1);
      }

      50% {
        opacity: 1;
        transform: scale(1.4);
      }
    }

    .pulse-dot {
      animation: pulseDot 1.8s ease-in-out infinite;
    }

    /* Coverflow 3D carousel */
    #coverflow {
      perspective: 1300px;
    }

    #coverflow-stage {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .cf-card {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 230px;
      transition: transform .65s cubic-bezier(.4, 0, .2, 1), opacity .65s ease;
      cursor: pointer;
    }

    .cf-card:hover {
      filter: brightness(1.1);
    }

    .reveal {
      opacity: 0;
      transform: translateY(var(--rty, 70px)) scale(0.95);
      transition: opacity .85s cubic-bezier(.16, 1, .3, 1), transform .85s cubic-bezier(.16, 1, .3, 1);
      will-change: transform, opacity;
    }

    .reveal.in {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    .reveal-card {
      opacity: 0;
      transform: translateY(var(--rty, 50px)) scale(0.95);
      transition: opacity .6s cubic-bezier(.16, 1, .3, 1), transform .6s cubic-bezier(.16, 1, .3, 1);
    }

    .reveal-card.in {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    /* Carousel */
    #carousel-track {
      display: flex;
      gap: 1.5rem;
      transition: transform .6s cubic-bezier(.4, 0, .2, 1);
      will-change: transform;
    }

    .carousel-card {
      flex: 0 0 auto;
      transition: transform .5s ease, box-shadow .5s ease;
    }

    /* Product card tilt */
    .product-card {
      transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
      transform-style: preserve-3d;
    }

    .product-card:hover {
      transform: translateY(-8px) scale(1.015);
      box-shadow: 0 25px 60px -15px rgba(94, 241, 255, 0.25), 0 0 0 1px rgba(94, 241, 255, 0.15);
      border-color: rgba(94, 241, 255, 0.3);
    }

    .product-img-wrap {
      overflow: hidden;
    }

    .product-img-wrap img {
      transition: transform .6s cubic-bezier(.4, 0, .2, 1);
    }

    .product-card:hover .product-img-wrap img {
      transform: scale(1.08);
    }

    .add-cart-btn {
      transition: all .3s ease;
      overflow: hidden;
      position: relative;
    }

    .add-cart-btn::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(94, 241, 255, 0.85), rgba(160, 107, 255, 0.85));
      opacity: 0;
      transition: opacity .3s ease;
    }

    .add-cart-btn:hover {
      border-color: transparent;
    }

    .add-cart-btn:hover::before {
      opacity: 1;
    }

    .add-cart-btn span {
      position: relative;
      z-index: 1;
      transition: color .3s ease;
    }

    .add-cart-btn:hover span {
      color: #08070c;
      font-weight: 600;
    }

    /* Filter pills */
    .filter-pill {
      transition: all .3s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .filter-pill.active {
      background: linear-gradient(90deg, var(--cyan), var(--violet));
      color: #08070c;
      border-color: transparent;
      font-weight: 600;
    }

    .filter-pill:not(.active):hover {
      border-color: rgba(94, 241, 255, 0.4);
      color: var(--cyan);
    }

    .btn-primary {
      background: linear-gradient(90deg, var(--cyan), var(--violet));
      transition: filter .3s ease, transform .3s ease;
    }

    .btn-primary:hover {
      filter: brightness(1.15);
      transform: translateY(-2px);
    }

    .social-link {
      transition: all .3s ease;
    }

    .social-link:hover {
      color: var(--cyan);
      transform: translateY(-3px);
    }

    /* mobile menu */
    #mobile-menu {
      max-height: 0;
      overflow: hidden;
      transition: max-height .4s ease;
    }

    #mobile-menu.open {
      max-height: 400px;
    }

    .num-eyebrow {
      font-family: 'Space Grotesk', sans-serif;
      letter-spacing: 0.15em;
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        animation: none !important;
        transition: none !important;
      }
    }
  </style>
</head>

<body class="grid-bg">

  <canvas id="bg-canvas"></canvas>

  <!-- NAVBAR -->
  <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 px-4 md:px-8 py-5">
    <div class="nav-inner max-w-6xl mx-auto flex items-center justify-between px-6 py-3">
      <a href="#home" class="flex items-center gap-2.5 group">
        <span class="logo-mark w-8 h-8 rounded-lg flex items-center justify-center transition-transform group-hover:rotate-12" style="-webkit-mask:none;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M3 12L12 3L21 12L12 21L3 12Z" fill="#08070c" />
          </svg>
        </span>
        <span class="display text-lg font-bold tracking-tight">NOVA<span class="glow-text">.dev</span></span>
      </a>

      <div class="hidden md:flex items-center gap-9 display text-sm font-medium">
        <a href="#home" class="nav-link">Home</a>
        <a href="#products" class="nav-link">Products</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#contact" class="nav-link">Contact</a>
        <a href="login.php" class="nav-link">Login</a>

      </div>

      <div class="flex items-center gap-3">
        <button id="cart-btn" class="relative w-10 h-10 rounded-full glass flex items-center justify-center hover:border-[var(--cyan)]/50 hover:scale-110 transition-all">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
          </svg>
          <span id="cart-count" class="hidden absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-[var(--pink)] text-[10px] font-bold flex items-center justify-center text-black">0</span>
        </button>
        <button id="menu-toggle" class="md:hidden w-9 h-9 flex items-center justify-center">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="18" x2="21" y2="18" />
          </svg>
        </button>
      </div>
    </div>

    <div id="mobile-menu" class="md:hidden mt-3 max-w-6xl mx-auto glass rounded-2xl">
      <div class="flex flex-col gap-1 p-4 display text-sm font-medium">
        <a href="#home" class="px-3 py-2.5 rounded-lg hover:bg-white/5">Home</a>
        <a href="#products" class="px-3 py-2.5 rounded-lg hover:bg-white/5">Products</a>
        <a href="#about" class="px-3 py-2.5 rounded-lg hover:bg-white/5">About</a>
        <a href="#contact" class="px-3 py-2.5 rounded-lg hover:bg-white/5">Contact</a>
        <a href="login.php" class="px-3 py-2.5 rounded-lg hover:bg-white/5">Login</a>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section id="home" class="relative min-h-screen flex items-center justify-center pt-20">
    <div class="hero-fade absolute inset-0 z-[1]"></div>
    <div class="relative z-10 text-center px-6 max-w-4xl mx-auto">
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass mb-7 reveal">
        <span class="w-1.5 h-1.5 rounded-full bg-[var(--cyan)] pulse-dot"></span>
        <span class="text-xs text-[var(--muted)] num-eyebrow tracking-widest">NEW DROPS WEEKLY</span>
      </div>
      <h1 class="display text-5xl md:text-7xl font-bold leading-[1.05] mb-6 reveal">
        Shop the future,<br /><span class="glow-text">built in 3D.</span>
      </h1>
      <p class="text-[var(--muted)] text-base md:text-lg max-w-xl mx-auto mb-10 leading-relaxed reveal">
        Curated tech, apparel and home pieces — wrapped in an interface that's as immersive as the products themselves.
      </p>
      <div class="flex items-center justify-center gap-4 flex-wrap reveal">
        <a href="#products" class="btn-primary text-black display font-semibold px-7 py-3.5 rounded-full text-sm">Trending Now</a>
        <a href="#products" class="display font-medium px-7 py-3.5 rounded-full text-sm border border-white/15 hover:border-[var(--cyan)]/40 transition-all">Browse Products</a>
      </div>
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 float">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="1.5">
        <path d="M12 5v14M5 12l7 7 7-7" />
      </svg>
    </div>
  </section>

  <!-- CAROUSEL -->
  <section class="relative py-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 mb-10 text-center">
      <span class="num-eyebrow text-xs text-[var(--cyan)]">FEATURED</span>
      <h2 class="display text-2xl md:text-3xl font-bold mt-1">Trending right now</h2>
    </div>

    <div id="coverflow" class="relative h-[380px] md:h-[420px] flex items-center justify-center">
      <div id="coverflow-stage"></div>
    </div>

    <div class="flex items-center justify-center gap-3 mt-8">
      <button id="car-prev" class="w-11 h-11 rounded-full glass flex items-center justify-center hover:border-[var(--cyan)]/50 hover:scale-110 transition-all"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M15 18l-6-6 6-6" />
        </svg></button>
      <button id="car-next" class="w-11 h-11 rounded-full glass flex items-center justify-center hover:border-[var(--cyan)]/50 hover:scale-110 transition-all"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 18l6-6-6-6" />
        </svg></button>
    </div>
  </section>

  <!-- PRODUCTS -->
  <section id="products" class="relative py-20 px-6">
    <div class="max-w-7xl mx-auto">
      <div class="reveal text-center mb-12">
        <span class="num-eyebrow text-xs text-[var(--violet)]">SHOP</span>
        <h2 class="display text-3xl md:text-4xl font-bold mt-1 mb-3">Browse the collection</h2>
        <p class="text-[var(--muted)] max-w-lg mx-auto">Hand-picked drops, updated weekly.</p>
      </div>

      <div class="reveal flex flex-wrap gap-3 justify-center mb-12" id="filter-bar">
        <button data-filter="all" class="filter-pill active px-5 py-2 rounded-full text-sm display font-medium">All</button>
        <button data-filter="apparel" class="filter-pill px-5 py-2 rounded-full text-sm display font-medium">Apparel</button>
        <button data-filter="tech" class="filter-pill px-5 py-2 rounded-full text-sm display font-medium">Tech</button>
        <button data-filter="accessories" class="filter-pill px-5 py-2 rounded-full text-sm display font-medium">Accessories</button>
        <button data-filter="home" class="filter-pill px-5 py-2 rounded-full text-sm display font-medium">Home</button>
      </div>

      <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
    </div>
  </section>

  <!-- WHY SHOP WITH US -->
  <section id="about" class="relative py-24 px-6">
    <div class="max-w-6xl mx-auto">
      <div class="reveal text-center mb-14">
        <span class="num-eyebrow text-xs text-[var(--cyan)]">WHY SHOP HERE</span>
        <h2 class="display text-3xl md:text-4xl font-bold mt-2">Built for people who notice details</h2>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="reveal glass rounded-2xl p-6 hover:border-[var(--cyan)]/30 transition-all">
          <div class="w-10 h-10 rounded-lg bg-[var(--cyan)]/10 flex items-center justify-center mb-4">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--cyan)" stroke-width="2">
              <rect x="1" y="3" width="15" height="13" />
              <path d="M16 8h4l3 3v5h-7V8z" />
              <circle cx="5.5" cy="18.5" r="2.5" />
              <circle cx="18.5" cy="18.5" r="2.5" />
            </svg>
          </div>
          <h3 class="display font-semibold mb-1.5">Fast shipping</h3>
          <p class="text-sm text-[var(--muted)]">Orders leave the warehouse within 24 hours, tracked door to door.</p>
        </div>
        <div class="reveal glass rounded-2xl p-6 hover:border-[var(--violet)]/30 transition-all">
          <div class="w-10 h-10 rounded-lg bg-[var(--violet)]/10 flex items-center justify-center mb-4">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2">
              <path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z" />
            </svg>
          </div>
          <h3 class="display font-semibold mb-1.5">Secure checkout</h3>
          <p class="text-sm text-[var(--muted)]">Encrypted payments and buyer protection on every single order.</p>
        </div>
        <div class="reveal glass rounded-2xl p-6 hover:border-[var(--pink)]/30 transition-all">
          <div class="w-10 h-10 rounded-lg bg-[var(--pink)]/10 flex items-center justify-center mb-4">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--pink)" stroke-width="2">
              <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
              <path d="M3 3v5h5" />
            </svg>
          </div>
          <h3 class="display font-semibold mb-1.5">Easy 30-day returns</h3>
          <p class="text-sm text-[var(--muted)]">Not the right fit? Send it back, no questions, full refund.</p>
        </div>
        <div class="reveal glass rounded-2xl p-6 hover:border-[var(--cyan)]/30 transition-all">
          <div class="w-10 h-10 rounded-lg bg-[var(--cyan)]/10 flex items-center justify-center mb-4">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--cyan)" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
          </div>
          <h3 class="display font-semibold mb-1.5">Real human support</h3>
          <p class="text-sm text-[var(--muted)]">Questions before or after you buy? We reply within hours.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER / CONTACT -->
  <footer id="contact" class="relative pt-16 pb-8 px-6 border-t border-white/5">
    <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-10 mb-12">
      <div class="md:col-span-1">
        <div class="flex items-center gap-2.5 mb-4">
          <span class="logo-mark w-8 h-8 rounded-lg flex items-center justify-center">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M3 12L12 3L21 12L12 21L3 12Z" fill="#08070c" />
            </svg>
          </span>
          <span class="display text-lg font-bold">NOVA<span class="glow-text">.dev</span></span>
        </div>
        <p class="text-sm text-[var(--muted)] leading-relaxed">Building animated, conversion-focused web experiences.</p>
      </div>

      <div>
        <h4 class="display font-semibold text-sm mb-4 tracking-wide">NAVIGATE</h4>
        <ul class="space-y-2.5 text-sm text-[var(--muted)]">
          <li><a href="#home" class="hover:text-[var(--cyan)] transition-colors">Home</a></li>
          <li><a href="#products" class="hover:text-[var(--cyan)] transition-colors">Products</a></li>
          <li><a href="#about" class="hover:text-[var(--cyan)] transition-colors">About</a></li>
          <li><a href="#contact" class="hover:text-[var(--cyan)] transition-colors">Contact</a></li>
        </ul>
      </div>

      <div>
        <h4 class="display font-semibold text-sm mb-4 tracking-wide">STORE</h4>
        <ul class="space-y-2.5 text-sm text-[var(--muted)]">
          <li><a href="#products" class="hover:text-[var(--cyan)] transition-colors">All Products</a></li>
          <li><a href="#products" class="hover:text-[var(--cyan)] transition-colors">New Arrivals</a></li>
          <li><a href="#products" class="hover:text-[var(--cyan)] transition-colors">Best Sellers</a></li>
        </ul>
      </div>

      <div>
        <h4 class="display font-semibold text-sm mb-4 tracking-wide">CONTACT DEVELOPER</h4>
        <div class="flex gap-3 flex-wrap">
          <a href="#" class="social-link w-10 h-10 rounded-full glass flex items-center justify-center text-[var(--muted)]" title="GitHub">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.57.1.78-.25.78-.55v-2.1c-3.2.7-3.87-1.36-3.87-1.36-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.71.08-.71 1.17.08 1.78 1.2 1.78 1.2 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.55-.29-5.23-1.28-5.23-5.69 0-1.26.45-2.29 1.19-3.09-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.05 11.05 0 0 1 5.79 0c2.2-1.49 3.17-1.18 3.17-1.18.64 1.59.24 2.76.12 3.05.74.8 1.18 1.83 1.18 3.09 0 4.42-2.69 5.39-5.25 5.68.41.36.78 1.08.78 2.18v3.23c0 .31.21.66.79.55A10.52 10.52 0 0 0 23.5 12c0-6.27-5.23-11.5-11.5-11.5z" />
            </svg>
          </a>
          <a href="#" class="social-link w-10 h-10 rounded-full glass flex items-center justify-center text-[var(--muted)]" title="LinkedIn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
              <path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-10h3v10zm-1.5-11.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 11.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-10h2.88v1.37h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v5.6z" />
            </svg>
          </a>
          <a href="#" class="social-link w-10 h-10 rounded-full glass flex items-center justify-center text-[var(--muted)]" title="Twitter / X">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
              <path d="M23.95 4.57a10 10 0 0 1-2.82.77 4.93 4.93 0 0 0 2.16-2.72c-.95.56-2 .97-3.13 1.19a4.92 4.92 0 0 0-8.39 4.48 13.94 13.94 0 0 1-10.11-5.13 4.92 4.92 0 0 0 1.52 6.57 4.9 4.9 0 0 1-2.23-.61v.06a4.92 4.92 0 0 0 3.95 4.83 4.93 4.93 0 0 1-2.21.08 4.93 4.93 0 0 0 4.6 3.42 9.87 9.87 0 0 1-6.1 2.1c-.4 0-.79-.02-1.17-.07a13.94 13.94 0 0 0 7.55 2.21c9.06 0 14.01-7.5 14.01-14.01 0-.21 0-.42-.02-.63a10.02 10.02 0 0 0 2.46-2.55z" />
            </svg>
          </a>
          <a href="mailto:hello@nova.dev" class="social-link w-10 h-10 rounded-full glass flex items-center justify-center text-[var(--muted)]" title="Email">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 6l-10 7L2 6" />
              <rect x="2" y="4" width="20" height="16" rx="2" />
            </svg>
          </a>
          <a href="#" class="social-link w-10 h-10 rounded-full glass flex items-center justify-center text-[var(--muted)]" title="Portfolio website">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10" />
              <line x1="2" y1="12" x2="22" y2="12" />
              <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[var(--muted)]">
      <p>© 2026 NOVA.dev — All rights reserved.</p>
      <p>Designed & built with <span class="text-[var(--pink)]">♥</span> using Three.js</p>
    </div>
  </footer>

  <script>
    /* ===== NAVBAR scroll + mobile menu ===== */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    });
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    menuToggle.addEventListener('click', () => mobileMenu.classList.toggle('open'));
    mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileMenu.classList.remove('open')));

    /* ===== Reveal on scroll (direction-aware stacking animation) ===== */
    let lastScrollY = window.scrollY;
    let scrollDir = 'down';
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      scrollDir = y > lastScrollY ? 'down' : 'up';
      lastScrollY = y;
    }, {
      passive: true
    });

    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        const el = e.target;
        if (e.isIntersecting) {
          // Coming into view: down-scroll -> rises up from below; up-scroll -> drops in from above
          el.style.setProperty('--rty', scrollDir === 'down' ? '70px' : '-70px');
          requestAnimationFrame(() => el.classList.add('in'));
        } else {
          // Leaving view: detach in the direction of travel
          el.style.setProperty('--rty', scrollDir === 'down' ? '-70px' : '70px');
          el.classList.remove('in');
        }
      });
    }, {
      threshold: 0.15,
      rootMargin: '-5% 0px -5% 0px'
    });

    function observeReveal(root = document) {
      root.querySelectorAll('.reveal, .reveal-card').forEach(el => io.observe(el));
    }
    observeReveal();

    /* ===== THREE.JS BACKGROUND (whole page) ===== */
    let scene, camera, renderer, mainShape, particles;

    function initBg() {
      const canvas = document.getElementById('bg-canvas');
      scene = new THREE.Scene();
      camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 1000);
      camera.position.set(0, 0, 7);

      renderer = new THREE.WebGLRenderer({
        canvas,
        antialias: true,
        alpha: true
      });
      renderer.setSize(window.innerWidth, window.innerHeight);
      renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

      const geo = new THREE.IcosahedronGeometry(1.8, 1);
      const mat = new THREE.MeshBasicMaterial({
        color: 0x5ef1ff,
        wireframe: true,
        transparent: true,
        opacity: 0.7
      });
      mainShape = new THREE.Mesh(geo, mat);
      scene.add(mainShape);

      const innerGeo = new THREE.IcosahedronGeometry(1.2, 0);
      const innerMat = new THREE.MeshBasicMaterial({
        color: 0xa06bff,
        wireframe: true,
        transparent: true,
        opacity: 0.4
      });
      const innerShape = new THREE.Mesh(innerGeo, innerMat);
      scene.add(innerShape);
      mainShape.userData.inner = innerShape;

      const pGeo = new THREE.BufferGeometry();
      const count = 900;
      const positions = new Float32Array(count * 3);
      for (let i = 0; i < count * 3; i++) {
        positions[i] = (Math.random() - 0.5) * 30;
      }
      pGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
      const pMat = new THREE.PointsMaterial({
        color: 0xff5ec4,
        size: 0.022,
        transparent: true,
        opacity: 0.5
      });
      particles = new THREE.Points(pGeo, pMat);
      scene.add(particles);

      let mouseX = 0,
        mouseY = 0;
      window.addEventListener('mousemove', (e) => {
        mouseX = (e.clientX / window.innerWidth - 0.5);
        mouseY = (e.clientY / window.innerHeight - 0.5);
      });

      let scrollY = 0;
      window.addEventListener('scroll', () => {
        scrollY = window.scrollY;
      });

      function animate() {
        requestAnimationFrame(animate);
        mainShape.rotation.x += 0.0018;
        mainShape.rotation.y += 0.0026;
        mainShape.userData.inner.rotation.x -= 0.0014;
        mainShape.userData.inner.rotation.y -= 0.002;
        particles.rotation.y += 0.0004;

        const scrollFactor = scrollY * 0.0007;
        mainShape.position.y = -scrollFactor * 1.2;
        innerShape.position.y = -scrollFactor * 1.2;
        particles.position.y = scrollFactor * 0.5;

        camera.position.x += (mouseX * 1.0 - camera.position.x) * 0.03;
        camera.position.y += (-mouseY * 1.0 - camera.position.y) * 0.03;
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
      }
      animate();

      window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
      });
    }
    initBg();

    /* ===== PRODUCT DATA ===== */
    const PRODUCTS = [{
        id: 1,
        name: 'Aero Hoodie',
        cat: 'apparel',
        price: 64,
        img: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=500&q=80',
        tag: 'New'
      },
      {
        id: 2,
        name: 'Pulse Earbuds',
        cat: 'tech',
        price: 89,
        img: 'https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?w=500&q=80',
        tag: 'Hot'
      },
      {
        id: 3,
        name: 'Glow Desk Lamp',
        cat: 'home',
        price: 42,
        img: 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500&q=80',
        tag: null
      },
      {
        id: 4,
        name: 'Nova Cap',
        cat: 'accessories',
        price: 28,
        img: 'https://images.unsplash.com/photo-1521369909029-2afed882baee?w=500&q=80',
        tag: null
      },
      {
        id: 5,
        name: 'Tech Backpack',
        cat: 'accessories',
        price: 75,
        img: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80',
        tag: 'New'
      },
      {
        id: 6,
        name: 'Mech Keyboard',
        cat: 'tech',
        price: 120,
        img: 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&q=80',
        tag: 'Hot'
      },
      {
        id: 7,
        name: 'Minimal Tee',
        cat: 'apparel',
        price: 32,
        img: 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=500&q=80',
        tag: null
      },
      {
        id: 8,
        name: 'Ceramic Mug Set',
        cat: 'home',
        price: 24,
        img: 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?w=500&q=80',
        tag: null
      },
    ];

    let cartCount = 0;

    function productCard(p, idx) {
      return `
  <div class="product-card reveal-card glass rounded-2xl overflow-hidden border border-white/5" data-cat="${p.cat}" style="transition-delay:${(idx%4)*0.08}s">
    <div class="product-img-wrap relative h-56">
      <img src="${p.img}" alt="${p.name}" class="w-full h-full object-cover" loading="lazy"/>
      ${p.tag ? `<span class="absolute top-3 left-3 text-[10px] display font-bold px-2.5 py-1 rounded-full ${p.tag==='Hot' ? 'bg-[var(--pink)]':'bg-[var(--cyan)]'} text-black">${p.tag}</span>` : ''}
    </div>
    <div class="p-5">
      <h3 class="display font-semibold mb-1">${p.name}</h3>
      <p class="text-[var(--muted)] text-sm mb-4">$${p.price.toFixed(2)}</p>
      <button class="add-cart-btn w-full py-2.5 rounded-full border border-white/15 display text-sm font-medium" data-id="${p.id}">
        <span>Add to Cart</span>
      </button>
    </div>
  </div>`;
    }

    function renderProducts(filter = 'all') {
      const grid = document.getElementById('product-grid');
      const list = filter === 'all' ? PRODUCTS : PRODUCTS.filter(p => p.cat === filter);
      grid.innerHTML = list.map((p, i) => productCard(p, i)).join('');
      bindAddToCart();
      observeReveal(grid);
    }

    function bindAddToCart() {
      document.querySelectorAll('.add-cart-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          cartCount++;
          const cartBtn = document.getElementById('cart-btn');
          const countEl = document.getElementById('cart-count');
          countEl.textContent = cartCount;
          countEl.classList.remove('hidden');
          countEl.classList.remove('badge-in');
          void countEl.offsetWidth;
          countEl.classList.add('badge-in');
          cartBtn.classList.remove('cart-pop');
          void cartBtn.offsetWidth;
          cartBtn.classList.add('cart-pop');
        });
      });
    }

    renderProducts();

    /* Filters */
    document.querySelectorAll('.filter-pill').forEach(pill => {
      pill.addEventListener('click', () => {
        document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        renderProducts(pill.dataset.filter);
      });
    });

    /* ===== 3D COVERFLOW CAROUSEL ===== */
    const stage = document.getElementById('coverflow-stage');
    const FEATURED = [PRODUCTS[1], PRODUCTS[5], PRODUCTS[4], PRODUCTS[0], PRODUCTS[2]];
    let activeIndex = 0;

    stage.innerHTML = FEATURED.map((p, i) => `
  <div class="cf-card glass rounded-2xl overflow-hidden border border-white/5" data-i="${i}">
    <div class="h-44 md:h-52 overflow-hidden">
      <img src="${p.img}" class="w-full h-full object-cover" loading="lazy"/>
    </div>
    <div class="p-4 text-center">
      <h4 class="display font-semibold text-sm mb-1">${p.name}</h4>
      <p class="text-[var(--cyan)] text-sm font-medium">$${p.price.toFixed(2)}</p>
    </div>
  </div>
`).join('');

    const cfCards = stage.querySelectorAll('.cf-card');

    function layoutCoverflow() {
      const n = cfCards.length;
      cfCards.forEach((card, i) => {
        let offset = i - activeIndex;
        if (offset > n / 2) offset -= n;
        if (offset < -n / 2) offset += n;

        const absOff = Math.abs(offset);
        const x = offset * 190;
        const z = -absOff * 140;
        const rotY = offset * -35;
        const scale = absOff === 0 ? 1.1 : 1 - absOff * 0.14;
        const opacity = absOff > 2 ? 0 : 1 - absOff * 0.25;
        const zIndex = 10 - absOff;

        card.style.transform = `translate(-50%,-50%) translateX(${x}px) translateZ(${z}px) rotateY(${rotY}deg) scale(${scale})`;
        card.style.opacity = opacity;
        card.style.zIndex = zIndex;
        card.style.pointerEvents = absOff > 2 ? 'none' : 'auto';
      });
    }
    layoutCoverflow();

    function cfNext() {
      activeIndex = (activeIndex + 1) % cfCards.length;
      layoutCoverflow();
    }

    function cfPrev() {
      activeIndex = (activeIndex - 1 + cfCards.length) % cfCards.length;
      layoutCoverflow();
    }

    document.getElementById('car-next').addEventListener('click', cfNext);
    document.getElementById('car-prev').addEventListener('click', cfPrev);
    cfCards.forEach(card => card.addEventListener('click', () => {
      activeIndex = parseInt(card.dataset.i);
      layoutCoverflow();
    }));

    let cfAuto = setInterval(cfNext, 2800);
    document.getElementById('coverflow').addEventListener('mouseenter', () => clearInterval(cfAuto));
    document.getElementById('coverflow').addEventListener('mouseleave', () => {
      cfAuto = setInterval(cfNext, 2800);
    });
  </script>
</body>

</html>