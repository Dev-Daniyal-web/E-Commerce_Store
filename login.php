<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — NOVA.dev</title>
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

        body>*:not(#bg-canvas) {
            position: relative;
            z-index: 1;
        }

        h1,
        h2,
        h3,
        .display {
            font-family: 'Space Grotesk', sans-serif;
        }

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

        .glass-strong {
            background: rgba(19, 18, 28, 0.75);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Navbar - NOT fixed */
        #navbar {
            position: relative;
            z-index: 999;
        }

        #navbar .nav-inner {
            border-radius: 9999px;
            border: 1px solid rgba(94, 241, 255, 0.15);
            background: rgba(13, 12, 20, 0.7);
            backdrop-filter: blur(22px);
        }

        .logo-mark {
            background: linear-gradient(135deg, var(--cyan), var(--violet));
        }

        /* Card entrance */
        @keyframes cardIn {
            0% {
                opacity: 0;
                transform: translateY(36px) scale(0.96);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card-in {
            animation: cardIn .8s cubic-bezier(.16, 1, .3, 1) both;
        }

        @keyframes floatY {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float {
            animation: floatY 5s ease-in-out infinite;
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

        /* Inputs */
        .field-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all .3s ease;
        }

        .field-input:focus {
            outline: none;
            border-color: var(--cyan);
            background: rgba(94, 241, 255, 0.04);
            box-shadow: 0 0 0 3px rgba(94, 241, 255, 0.08);
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            transition: color .3s ease;
            pointer-events: none;
        }

        .field-wrap:focus-within .field-icon {
            color: var(--cyan);
        }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            cursor: pointer;
            transition: color .3s ease;
        }

        .toggle-pass:hover {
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

        .btn-primary:active {
            transform: translateY(0);
        }

        .link-accent {
            color: var(--cyan);
            transition: color .3s ease;
            position: relative;
        }

        .link-accent::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 0;
            height: 1px;
            background: var(--cyan);
            transition: width .3s ease;
        }

        .link-accent:hover::after {
            width: 100%;
        }

        /* Custom checkbox */
        .chk {
            appearance: none;
            width: 17px;
            height: 17px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.03);
            display: inline-grid;
            place-content: center;
            cursor: pointer;
            transition: all .25s ease;
        }

        .chk::before {
            content: '';
            width: 9px;
            height: 9px;
            transform: scale(0);
            transition: transform .2s ease;
            background: linear-gradient(135deg, var(--cyan), var(--violet));
            border-radius: 2px;
        }

        .chk:checked {
            border-color: var(--cyan);
        }

        .chk:checked::before {
            transform: scale(1);
        }

        .divider-line {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            height: 1px;
        }

        /* Reveal animation */
        .reveal {
            opacity: 0;
            transform: translateY(50px) scale(0.95);
            transition: opacity .85s cubic-bezier(.16, 1, .3, 1), transform .85s cubic-bezier(.16, 1, .3, 1);
        }

        .reveal.in {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Feature cards */
        .feature-card {
            transition: all .35s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: rgba(94, 241, 255, 0.25);
            box-shadow: 0 20px 50px -15px rgba(94, 241, 255, 0.15);
        }

        .social-link {
            transition: all .3s ease;
        }

        .social-link:hover {
            color: var(--cyan);
            transform: translateY(-3px);
            border-color: rgba(94, 241, 255, 0.3);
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

    <!-- NAVBAR (NOT fixed) -->
    <nav id="navbar" class="px-4 md:px-8 py-5">
        <div class="nav-inner max-w-6xl mx-auto flex items-center justify-between px-6 py-3">
            <a href="index.html" class="flex items-center gap-2.5 group">
                <span class="logo-mark w-8 h-8 rounded-lg flex items-center justify-center transition-transform group-hover:rotate-12">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M3 12L12 3L21 12L12 21L3 12Z" fill="#08070c" />
                    </svg>
                </span>
                <span class="display text-lg font-bold tracking-tight">NOVA<span class="glow-text">.dev</span></span>
            </a>
            <a href="index.php" class="display text-sm font-medium px-5 py-2 rounded-full border border-white/10 hover:border-[var(--cyan)]/40 hover:text-[var(--cyan)] transition-all">Back to store</a>
        </div>
    </nav>

    <!-- LOGIN -->
    <main class="relative px-6 pt-2 pb-20">
        <div class="w-full max-w-md mx-auto card-in">

            <div class="text-center mb-8">
                
                <h1 class="display text-3xl md:text-4xl font-bold mb-2">Welcome <span class="glow-text">back.</span></h1>
                <p class="text-[var(--muted)] text-sm">Log in to track orders, manage your cart and checkout faster.</p>
            </div>

            <div class="glass-strong rounded-3xl p-7 md:p-9">
                <form class="space-y-5" onsubmit="return false;">

                    <div>
                        <label class="block text-xs font-medium text-[var(--muted)] mb-2 ml-1">Email address</label>
                        <div class="field-wrap">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 6l-10 7L2 6" />
                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                </svg>
                            </span>
                            <input type="email" required placeholder="you@example.com" class="field-input w-full rounded-xl pl-11 pr-4 py-3 text-sm text-[var(--text)] placeholder:text-[var(--muted)]/60" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[var(--muted)] mb-2 ml-1">Password</label>
                        <div class="field-wrap">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input id="pw" type="password" required placeholder="••••••••" class="field-input w-full rounded-xl pl-11 pr-11 py-3 text-sm text-[var(--text)] placeholder:text-[var(--muted)]/60" />
                            <span class="toggle-pass" onclick="togglePass()">
                                <svg id="eye-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center text-sm">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none text-[var(--muted)]">
                            <input type="checkbox" class="chk" />
                            Remember me
                        </label>
                    </div>

                    <button type="submit" class="btn-primary w-full text-black display font-semibold py-3.5 rounded-xl text-sm mt-2">
                        Log In
                    </button>

                </form>
            </div>

            <p class="text-center text-sm text-[var(--muted)] mt-7">
                Don't have an account? <a href="#" class="link-accent font-medium">Create one</a>
            </p>
        </div>

    <script>
        function togglePass() {
            const pw = document.getElementById('pw');
            const icon = document.getElementById('eye-icon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                pw.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }

        /* Scroll reveal */
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) e.target.classList.add('in');
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.reveal').forEach(el => io.observe(el));

        /* ===== THREE.JS BACKGROUND ===== */
        function initBg() {
            const canvas = document.getElementById('bg-canvas');
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.set(0, 0, 7);

            const renderer = new THREE.WebGLRenderer({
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
                opacity: 0.55
            });
            const mainShape = new THREE.Mesh(geo, mat);
            mainShape.position.x = 3.2;
            scene.add(mainShape);

            const innerGeo = new THREE.IcosahedronGeometry(1.2, 0);
            const innerMat = new THREE.MeshBasicMaterial({
                color: 0xa06bff,
                wireframe: true,
                transparent: true,
                opacity: 0.4
            });
            const innerShape = new THREE.Mesh(innerGeo, innerMat);
            innerShape.position.x = -3.4;
            innerShape.position.y = -1;
            scene.add(innerShape);

            const pGeo = new THREE.BufferGeometry();
            const count = 700;
            const positions = new Float32Array(count * 3);
            for (let i = 0; i < count * 3; i++) {
                positions[i] = (Math.random() - 0.5) * 26;
            }
            pGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
            const pMat = new THREE.PointsMaterial({
                color: 0xff5ec4,
                size: 0.022,
                transparent: true,
                opacity: 0.45
            });
            const particles = new THREE.Points(pGeo, pMat);
            scene.add(particles);

            let mouseX = 0,
                mouseY = 0;
            window.addEventListener('mousemove', (e) => {
                mouseX = (e.clientX / window.innerWidth - 0.5);
                mouseY = (e.clientY / window.innerHeight - 0.5);
            });

            function animate() {
                requestAnimationFrame(animate);
                mainShape.rotation.x += 0.0018;
                mainShape.rotation.y += 0.0026;
                innerShape.rotation.x -= 0.0014;
                innerShape.rotation.y -= 0.002;
                particles.rotation.y += 0.0004;

                camera.position.x += (mouseX * 0.8 - camera.position.x) * 0.03;
                camera.position.y += (-mouseY * 0.8 - camera.position.y) * 0.03;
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
    </script>
</body>

</html>