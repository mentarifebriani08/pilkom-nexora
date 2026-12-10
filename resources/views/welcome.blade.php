<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1710">

    <title>NEXORA | Digital Talent Ecosystem</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #0b1710;
            --bg2: #14251a;
            --panel: rgba(23, 47, 30, .82);
            --green: #087a3d;
            --green-light: #43a66a;
            --lime: #c5e63b;
            --yellow: #f2e51b;
            --white: #f5f8f2;
            --text: #f4f8f2;
            --muted: #a9b8aa;
            --border: rgba(190, 224, 150, .17);
            --heading: 'Space Grotesk', sans-serif;
            --body: 'DM Sans', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--body);
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        .container {
            width: min(1180px, 90%);
            margin: auto;
        }

        .gradient-text {
            background: linear-gradient(100deg, var(--lime), var(--yellow), #8edc69);
            -webkit-background-clip: text;
            color: transparent;
        }

        /* NAVBAR */

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            padding: 20px 0;
            transition: .35s;
        }

        .navbar.scrolled {
            background: rgba(8, 22, 13, .92);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            padding: 13px 0;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-family: var(--heading);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: var(--bg);
            background: linear-gradient(135deg, var(--lime), var(--green-light));
            box-shadow: 0 0 25px rgba(197, 230, 59, .2);
        }

        .brand small {
            display: block;
            font-family: var(--body);
            font-size: 8px;
            color: var(--muted);
            letter-spacing: 2px;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            font-size: 12px;
            color: var(--muted);
            font-weight: 700;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--lime);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 22px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            border: 1px solid transparent;
            transition: .3s;
        }

        .btn-primary {
            color: #102016;
            background: linear-gradient(110deg, var(--lime), var(--yellow));
            box-shadow: 0 8px 25px rgba(197, 230, 59, .15);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(197, 230, 59, .3);
        }

        .btn-outline {
            color: var(--white);
            border-color: rgba(197, 230, 59, .4);
            background: rgba(255,255,255,.04);
        }

        .btn-outline:hover {
            border-color: var(--lime);
            background: rgba(197,230,59,.1);
            transform: translateY(-3px);
        }

        .menu-toggle {
            display: none;
            border: 1px solid var(--border);
            color: var(--lime);
            background: var(--panel);
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 20px;
        }

        /* HERO SLIDER */

        .hero {
            min-height: 760px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            isolation: isolate;
            background: var(--bg);
        }

        .hero-bg-slides,
        .hero-bg,
        .hero-overlay {
            position: absolute;
            inset: 0;
        }

        .hero-bg {
            opacity: 0;
            background-size: cover;
            background-position: center;
            transform: scale(1.14);
            transition: opacity 1.2s ease, transform 7s ease;
        }

        .hero-bg.active {
            opacity: 1;
            transform: scale(1);
        }

        .hero-overlay {
            z-index: 1;
            background:
                linear-gradient(90deg,
                    rgba(5, 18, 10, .97) 0%,
                    rgba(5, 18, 10, .86) 43%,
                    rgba(5, 18, 10, .48) 78%,
                    rgba(5, 18, 10, .32) 100%),
                linear-gradient(0deg,
                    rgba(5, 18, 10, .9),
                    transparent 60%);
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            opacity: .13;
            background-image: radial-gradient(rgba(197,230,59,.7) .7px, transparent .7px);
            background-size: 28px 28px;
        }

        .hero-content-wrap {
            width: 100%;
            position: relative;
            z-index: 3;
            padding-top: 120px;
            padding-bottom: 70px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            margin-bottom: 30px;
            border: 1px solid rgba(197,230,59,.35);
            border-radius: 30px;
            color: var(--lime);
            background: rgba(10,30,16,.55);
            backdrop-filter: blur(12px);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 12px var(--lime);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(197,230,59,.5); }
            50% { box-shadow: 0 0 0 8px rgba(197,230,59,0); }
        }

        .hero-slide {
            display: none;
            max-width: 760px;
        }

        .hero-slide.active {
            display: block;
            animation: slideEnter .85s cubic-bezier(.2,.8,.2,1) both;
        }

        @keyframes slideEnter {
            from {
                opacity: 0;
                transform: translateY(35px);
                filter: blur(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        .hero-slide h1 {
            font-family: var(--heading);
            font-size: clamp(45px, 6.3vw, 79px);
            font-weight: 700;
            letter-spacing: -3.5px;
            line-height: 1.08;
            margin-bottom: 25px;
            text-shadow: 0 5px 25px rgba(0,0,0,.2);
        }

        .hero-slide p {
            max-width: 620px;
            color: rgba(245,248,242,.86);
            font-size: 16px;
            font-weight: 500;
            letter-spacing: .2px;
            line-height: 2;
            margin-bottom: 32px;
            text-shadow: 0 2px 12px rgba(0,0,0,.4);
        }

        .hero-slide.active h1 {
            animation: textReveal .8s .12s both;
        }

        .hero-slide.active p {
            animation: textReveal .8s .3s both;
        }

        .hero-slide.active .hero-buttons {
            animation: textReveal .8s .48s both;
        }

        @keyframes textReveal {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-controls {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 48px;
        }

        .hero-dots {
            display: flex;
            gap: 8px;
        }

        .hero-dot {
            width: 9px;
            height: 9px;
            border: 0;
            border-radius: 20px;
            background: rgba(255,255,255,.4);
            transition: .4s;
        }

        .hero-dot.active {
            width: 38px;
            background: var(--lime);
            box-shadow: 0 0 15px rgba(197,230,59,.7);
        }

        .hero-counter {
            color: var(--lime);
            font-family: var(--heading);
            font-size: 12px;
            font-weight: 700;
        }

        .hero-arrows {
            display: flex;
            gap: 8px;
        }

        .round-btn {
            width: 39px;
            height: 39px;
            border: 1px solid rgba(197,230,59,.35);
            background: rgba(10,30,16,.55);
            backdrop-filter: blur(10px);
            color: var(--lime);
            border-radius: 50%;
            transition: .3s;
        }

        .round-btn:hover {
            color: var(--bg);
            background: var(--lime);
            transform: scale(1.1);
        }

        /* MARQUEE */

        .marquee {
            overflow: hidden;
            background: linear-gradient(90deg, var(--green), #164f2d, var(--green));
            border-top: 1px solid rgba(197,230,59,.2);
            border-bottom: 1px solid rgba(197,230,59,.2);
            padding: 16px 0;
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee 28s linear infinite;
        }

        .marquee-track span {
            padding: 0 30px;
            font-family: var(--heading);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--white);
            white-space: nowrap;
        }

        .marquee-track b {
            color: var(--lime);
            margin-right: 30px;
        }

        @keyframes marquee {
            to { transform: translateX(-50%); }
        }

        /* SECTION GLOBAL */

        .section {
            padding: 110px 0;
            position: relative;
        }

        .section-heading {
            max-width: 690px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .section-label {
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-family: var(--heading);
            font-size: clamp(32px, 4.5vw, 49px);
            letter-spacing: -1.8px;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* FEATURES BENTO */

        .features-section {
            background:
                radial-gradient(ellipse at 10% 20%, rgba(8,122,61,.15), transparent 45%),
                var(--bg);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 17px;
        }

        .feature-card {
            grid-column: span 4;
            position: relative;
            min-height: 265px;
            padding: 29px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: linear-gradient(145deg, rgba(28,58,36,.85), rgba(15,32,20,.93));
            transition: .4s cubic-bezier(.2,.8,.2,1);
        }

        .feature-card:nth-child(1),
        .feature-card:nth-child(7) {
            grid-column: span 5;
        }

        .feature-card:nth-child(8) {
            grid-column: span 7;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            top: -110px;
            right: -90px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(197,230,59,.16), transparent 70%);
            transition: .5s;
        }

        .feature-card::after {
            content: attr(data-index);
            position: absolute;
            right: 22px;
            bottom: -15px;
            font-family: var(--heading);
            font-size: 95px;
            font-weight: 700;
            color: rgba(197,230,59,.045);
            pointer-events: none;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            border-color: rgba(197,230,59,.55);
            box-shadow: 0 22px 50px rgba(0,0,0,.23);
        }

        .feature-card:hover::before {
            transform: scale(1.5);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            color: var(--lime);
            background: rgba(197,230,59,.1);
            border: 1px solid rgba(197,230,59,.2);
            margin-bottom: 25px;
            transition: .35s;
        }

        .feature-card:hover .feature-icon {
            color: var(--bg);
            background: var(--lime);
            transform: rotate(-7deg) scale(1.08);
        }

        .feature-icon svg {
            width: 25px;
            height: 25px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature-kicker {
            color: var(--green-light);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 9px;
        }

        .feature-card h3 {
            position: relative;
            z-index: 1;
            font-family: var(--heading);
            font-size: 19px;
            margin-bottom: 12px;
            letter-spacing: -.5px;
        }

        .feature-card p {
            position: relative;
            z-index: 1;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            max-width: 390px;
        }



        /* FEATURE DETAIL PAGE TRANSITION */
        .feature-card { cursor: pointer; }
        .feature-card:focus-visible { outline: 2px solid var(--lime); outline-offset: 4px; }
        .feature-detail {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: none;
            overflow-y: auto;
            padding: 110px 5% 60px;
            background:
                radial-gradient(ellipse at 15% 10%, rgba(8,122,61,.24), transparent 45%),
                linear-gradient(145deg, #102116, #0b1710 65%);
            opacity: 0;
            transform: translateX(35px);
            transition: opacity .38s ease, transform .48s cubic-bezier(.2,.8,.2,1);
        }
        .feature-detail.active {
            display: block;
        }
        .feature-detail.show {
            opacity: 1;
            transform: translateX(0);
        }
        .detail-inner {
            width: min(900px, 100%);
            margin: 0 auto;
        }
        .detail-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 17px;
            margin-bottom: 55px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--lime);
            background: rgba(255,255,255,.04);
            font-weight: 700;
            transition: .3s;
        }
        .detail-back:hover { background: rgba(197,230,59,.1); transform: translateX(-4px); }
        .detail-number { color: var(--green-light); font-size: 11px; font-weight: 800; letter-spacing: 3px; margin-bottom: 18px; }
        .detail-icon {
            width: 72px; height: 72px; display: grid; place-items: center;
            border: 1px solid rgba(197,230,59,.25); border-radius: 20px;
            color: var(--lime); background: rgba(197,230,59,.1); margin-bottom: 28px;
        }
        .detail-icon svg { width: 34px; height: 34px; stroke: currentColor; fill: none; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .detail-inner h1 { max-width: 780px; font-family: var(--heading); font-size: clamp(38px, 6vw, 65px); line-height: 1.1; letter-spacing: -2px; margin-bottom: 22px; }
        .detail-description { max-width: 720px; color: var(--muted); font-size: 16px; line-height: 2; margin-bottom: 38px; }
        .detail-info { max-width: 720px; padding: 27px; border: 1px solid var(--border); border-radius: 18px; background: rgba(255,255,255,.035); }
        .detail-info h2 { font-family: var(--heading); font-size: 19px; margin-bottom: 12px; }
        .detail-info p { color: var(--muted); font-size: 13px; line-height: 1.9; }
        @media (max-width: 700px) {
            .feature-detail { padding: 95px 5% 40px; }
            .detail-back { margin-bottom: 40px; }
            .detail-description { font-size: 14px; }
        }


        /* PUBLIC HOMEPAGE SECTIONS */
        .intro-section {
            padding: 105px 0;
            background: linear-gradient(180deg, #102116, #0b1710);
        }
        .intro-grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 55px;
        }
        .intro-copy .section-label { text-align: left; }
        .intro-copy h2 {
            font-family: var(--heading);
            font-size: clamp(32px, 4.2vw, 48px);
            line-height: 1.15;
            letter-spacing: -1.8px;
            margin: 12px 0 20px;
        }
        .intro-copy p { color: var(--muted); font-size: 14px; line-height: 2; margin-bottom: 24px; }
        .intro-points { display: grid; gap: 13px; margin: 25px 0 30px; }
        .intro-point { display: flex; align-items: flex-start; gap: 12px; color: #eaf1e8; font-size: 13px; line-height: 1.7; }
        .intro-point span { color: var(--lime); font-weight: 900; }
        .intro-visual {
            min-height: 390px; position: relative; overflow: hidden;
            border: 1px solid var(--border); border-radius: 24px;
            background: #14251a;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
            isolation: isolate;
        }
        .intro-slides { position: absolute; inset: 0; }
        .intro-slide {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; object-position: center;
            opacity: 0; transform: scale(1.045);
            transition: opacity 1.15s ease, transform 5.5s ease;
        }
        .intro-slide.active { opacity: 1; transform: scale(1); }
        .intro-visual::after {
            content: ''; position: absolute; inset: 0; z-index: 1;
            background: linear-gradient(0deg, rgba(5,18,10,.92), rgba(5,18,10,.04) 75%);
            pointer-events: none;
        }
        .visual-caption { position: absolute; z-index: 1; left: 25px; right: 25px; bottom: 25px; }
        .visual-caption strong { display: block; font: 700 22px var(--heading); margin-bottom: 7px; }
        .visual-caption span { color: #d3dfd2; font-size: 12px; }
        .audience-section { padding: 95px 0; background: #0d1c12; }
        .audience-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .audience-card { padding: 28px; border: 1px solid var(--border); border-radius: 18px; background: rgba(255,255,255,.025); transition: .3s; }
        .audience-card:hover { transform: translateY(-6px); border-color: rgba(197,230,59,.45); background: rgba(197,230,59,.045); }
        .audience-card .audience-icon { font-size: 25px; margin-bottom: 18px; }
        .audience-card h3 { font: 700 18px var(--heading); margin-bottom: 11px; }
        .audience-card p { color: var(--muted); font-size: 12px; line-height: 1.9; }
        .opportunity-section { padding: 100px 0; background: radial-gradient(ellipse at 90% 30%, rgba(8,122,61,.13), transparent 45%), var(--bg); }
        .opportunity-head { display: flex; align-items: end; justify-content: space-between; gap: 25px; margin-bottom: 35px; }
        .opportunity-head .section-heading { margin: 0; text-align: left; }
        .opportunity-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 17px; }
        .opportunity-card { padding: 24px; border: 1px solid var(--border); border-radius: 17px; background: linear-gradient(145deg, rgba(28,58,36,.7), rgba(15,32,20,.9)); }
        .opportunity-type { display: inline-block; padding: 6px 10px; border-radius: 30px; color: var(--lime); background: rgba(197,230,59,.1); font-size: 9px; font-weight: 800; letter-spacing: 1px; margin-bottom: 18px; }
        .opportunity-card h3 { font: 700 17px var(--heading); margin-bottom: 9px; }
        .opportunity-card p { color: var(--muted); font-size: 12px; line-height: 1.8; margin-bottom: 18px; }
        .opportunity-meta { color: #d5e0d4; font-size: 11px; display: flex; justify-content: space-between; gap: 10px; border-top: 1px solid var(--border); padding-top: 14px; }
        .opportunity-note { color: var(--muted); font-size: 10px; margin-top: 18px; }
        .partners-section { padding: 85px 0; background: #102116; }
        .partners-panel { display: grid; grid-template-columns: 1fr 1.3fr; align-items: center; gap: 40px; padding: 35px; border: 1px solid var(--border); border-radius: 22px; background: rgba(255,255,255,.025); }
        .partners-panel h2 { font: 700 clamp(26px, 3vw, 36px) var(--heading); line-height: 1.2; margin: 12px 0; }
        .partners-panel p { color: var(--muted); font-size: 13px; line-height: 1.9; }
        .partner-tags { display: flex; flex-wrap: wrap; gap: 10px; }
        .partner-tags span { padding: 12px 15px; border: 1px solid var(--border); border-radius: 10px; color: #dce8d9; background: rgba(255,255,255,.035); font-size: 11px; font-weight: 700; }
        @media (max-width: 950px) {
            .intro-grid, .partners-panel { grid-template-columns: 1fr; }
            .opportunity-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 700px) {
            .intro-section, .audience-section, .opportunity-section, .partners-section { padding: 75px 0; }
            .intro-visual { min-height: 280px; }
            .audience-grid, .opportunity-grid { grid-template-columns: 1fr; }
            .opportunity-head { align-items: flex-start; flex-direction: column; }
            .partners-panel { padding: 25px; }
        }

        /* WORKFLOW */

        .workflow-section {
            background: linear-gradient(180deg, #102116, #0b1710);
        }

        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .workflow-card {
            position: relative;
            padding: 30px 23px;
            min-height: 230px;
            background: rgba(255,255,255,.025);
            border: 1px solid var(--border);
            border-radius: 18px;
            transition: .35s;
        }

        .workflow-card:hover {
            transform: translateY(-7px);
            background: rgba(197,230,59,.06);
            border-color: rgba(197,230,59,.4);
        }

        .workflow-number {
            font-family: var(--heading);
            color: var(--lime);
            font-size: 35px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .workflow-card h3 {
            font-family: var(--heading);
            font-size: 17px;
            margin-bottom: 12px;
        }

        .workflow-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        /* CTA */

        .cta-section {
            padding: 100px 0;
            background:
                radial-gradient(ellipse at 50% 0%, rgba(197,230,59,.13), transparent 60%),
                var(--bg);
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            text-align: center;
            padding: 75px 30px;
            border: 1px solid rgba(197,230,59,.3);
            border-radius: 28px;
            background: linear-gradient(135deg, #183c24, #102116);
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(197,230,59,.12);
            border-radius: 50%;
        }

        .cta-box::before {
            top: -150px;
            left: -100px;
        }

        .cta-box::after {
            bottom: -160px;
            right: -90px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 1;
            font-family: var(--heading);
            font-size: clamp(30px, 5vw, 48px);
            letter-spacing: -1.5px;
            margin-bottom: 17px;
        }

        .cta-box p {
            position: relative;
            z-index: 1;
            color: var(--muted);
            max-width: 570px;
            margin: 0 auto 28px;
            font-size: 14px;
            line-height: 1.9;
        }

        .cta-box .btn {
            position: relative;
            z-index: 1;
        }

        /* FOOTER */

        .footer {
            border-top: 1px solid var(--border);
            padding: 45px 0;
            background: #08130c;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .footer p {
            color: var(--muted);
            font-size: 11px;
        }

        .footer-links {
            display: flex;
            gap: 22px;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 11px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: var(--lime);
        }

        /* SCROLL ANIMATION */

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .nav-links {
                gap: 17px;
            }

            .workflow-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .feature-card:nth-child(n) {
                grid-column: span 6;
            }

            .feature-card:nth-child(8) {
                grid-column: span 12;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 14px 0;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 75px;
                left: 5%;
                width: 90%;
                padding: 22px;
                border: 1px solid var(--border);
                border-radius: 16px;
                background: #102116;
                flex-direction: column;
                align-items: flex-start;
                gap: 22px;
            }

            .nav-links.open {
                display: flex;
            }

            .nav-actions .btn {
                padding: 10px 12px;
                font-size: 10px;
            }

            .hero {
                min-height: 710px;
            }

            .hero-overlay {
                background:
                    linear-gradient(90deg, rgba(5,18,10,.93), rgba(5,18,10,.72)),
                    linear-gradient(0deg, rgba(5,18,10,.93), transparent);
            }

            .hero-content-wrap {
                padding-top: 120px;
            }

            .hero-slide h1 {
                font-size: clamp(39px, 10vw, 55px);
                letter-spacing: -2px;
            }

            .hero-slide p {
                font-size: 14px;
                line-height: 1.9;
            }

            .section {
                padding: 80px 0;
            }

            .feature-card:nth-child(n) {
                grid-column: span 12;
                min-height: 230px;
            }

            .workflow-grid {
                grid-template-columns: 1fr;
            }

            .cta-box {
                padding: 55px 22px;
            }

            .footer-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar" id="navbar">
        <div class="container nav-inner">

            <a href="#beranda" class="brand">
                <span class="brand-icon">N</span>
                <span>
                    NEXORA
                    <small>DIGITAL TALENT ECOSYSTEM</small>
                </span>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="#beranda">Beranda</a>
                <a href="#tentang-nexora">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#peluang">Peluang</a>
                <a href="#mitra">Mitra</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar ↗</a>
                <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
            </div>

        </div>
    </header>

    <!-- HERO SLIDER -->

    <section class="hero" id="beranda">

        <div class="hero-bg-slides">

            <div class="hero-bg active"
                style="background-image:url('https://images.pexels.com/photos/7644060/pexels-photo-7644060.jpeg?auto=compress&dpr=1&h=750&w=1260')">
            </div>

            <div class="hero-bg"
                style="background-image:url('https://images.pexels.com/photos/7643742/pexels-photo-7643742.jpeg?auto=compress&dpr=1&h=750&w=1260')">
            </div>

            <div class="hero-bg"
                style="background-image:url('https://images.pexels.com/photos/22046266/pexels-photo-22046266/free-photo-of-office-workers-working-together-using-a-laptop.jpeg?auto=compress&dpr=1&h=750&w=1260')">
            </div>

        </div>

        <div class="hero-overlay"></div>

        <div class="container hero-content-wrap">

            <div class="hero-label">
                <span class="pulse-dot"></span>
                DIGITAL TALENT ECOSYSTEM
            </div>

            <div class="hero-slide active">
                <h1>
                    Your Career Starts Here.
                    <span class="gradient-text">Find Your Future.</span>
                </h1>

                <p>
                    Temukan peluang karier yang sesuai dengan kemampuanmu.
                    Bangun profil profesional, tunjukkan potensimu, dan
                    persiapkan langkah terbaik menuju dunia kerja bersama NEXORA.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Mulai Perjalanan ↗
                    </a>

                    <a href="#fitur" class="btn btn-outline">
                        Jelajahi Fitur
                    </a>
                </div>
            </div>

            <div class="hero-slide">
                <h1>
                    Great Things Happen
                    <span class="gradient-text">When We Connect.</span>
                </h1>

                <p>
                    Kolaborasi membuka lebih banyak kesempatan.
                    Hubungkan kemampuan, pengalaman, dan ide bersama
                    ekosistem talenta yang terus berkembang.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Bangun Koneksi ↗
                    </a>

                    <a href="#alur" class="btn btn-outline">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>

            <div class="hero-slide">
                <h1>
                    Turn Your Skills Into
                    <span class="gradient-text">Real Opportunities.</span>
                </h1>

                <p>
                    Kompetensi adalah awal dari sebuah perjalanan.
                    Temukan peluang yang relevan, kembangkan kemampuan,
                    dan wujudkan potensi profesionalmu bersama NEXORA.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Temukan Peluang ↗
                    </a>

                    <a href="#fitur" class="btn btn-outline">
                        Lihat Fitur
                    </a>
                </div>
            </div>

            <div class="hero-controls">

                <div class="hero-dots">
                    <button class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
                    <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
                    <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
                </div>

                <span class="hero-counter" id="heroCounter">01 / 03</span>

                <div class="hero-arrows">
                    <button class="round-btn" id="heroPrev" aria-label="Sebelumnya">←</button>
                    <button class="round-btn" id="heroNext" aria-label="Berikutnya">→</button>
                </div>

            </div>

        </div>
    </section>

    <!-- MARQUEE -->

    <div class="marquee">
        <div class="marquee-track">
            <span><b>✦</b> DIGITAL TALENT</span>
            <span><b>✦</b> COMPETENCY MAPPING</span>
            <span><b>✦</b> CAREER DEVELOPMENT</span>
            <span><b>✦</b> SMART MATCHING</span>
            <span><b>✦</b> FUTURE READY</span>

            <span><b>✦</b> DIGITAL TALENT</span>
            <span><b>✦</b> COMPETENCY MAPPING</span>
            <span><b>✦</b> CAREER DEVELOPMENT</span>
            <span><b>✦</b> SMART MATCHING</span>
            <span><b>✦</b> FUTURE READY</span>
        </div>
    </div>


    <!-- ABOUT NEXORA -->
    <section class="intro-section" id="tentang-nexora">
        <div class="container intro-grid">
            <div class="intro-copy reveal">
                <div class="section-label">ABOUT NEXORA</div>
                <h2>Menghubungkan <span class="gradient-text">Talenta</span> dengan Masa Depan.</h2>
                <p>NEXORA merupakan platform pengelolaan talenta dan peluang karier yang dirancang untuk mendukung mahasiswa serta alumni Pendidikan Ilmu Komputer UPI dalam mengenali kompetensi, membangun portofolio, dan menemukan peluang yang relevan dengan kebutuhan industri.</p>
                <div class="intro-points">
                    <div class="intro-point"><span>✦</span> Pengelolaan profil dan portofolio talenta dalam satu tempat.</div>
                    <div class="intro-point"><span>✦</span> Pemetaan kompetensi berdasarkan kebutuhan dunia kerja.</div>
                    <div class="intro-point"><span>✦</span> Penghubung mahasiswa, alumni, program studi, dan mitra industri.</div>
                </div>
                <a href="#fitur" class="btn btn-outline">Kenali Ekosistem NEXORA ↗</a>
            </div>
            <div class="intro-visual reveal" aria-label="Galeri kolaborasi dan pengembangan talenta">
                <div class="intro-slides">
                    <img class="intro-slide active" src="https://images.pexels.com/photos/3184436/pexels-photo-3184436.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Tim bekerja sama dalam sebuah diskusi">
                    <img class="intro-slide" src="https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Kolaborasi tim dalam lingkungan kerja">
                    <img class="intro-slide" src="https://images.pexels.com/photos/3184325/pexels-photo-3184325.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Diskusi dan kerja sama profesional">
                </div>
                <div class="visual-caption">
                    <strong>Skills meet opportunities.</strong>
                    <span>Kenali potensi, tunjukkan kemampuan, dan temukan peluang.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO IS NEXORA FOR -->
    <section class="audience-section">
        <div class="container">
            <div class="section-heading reveal">
                <div class="section-label">ONE CONNECTED ECOSYSTEM</div>
                <h2>Satu Ekosistem, <span class="gradient-text">Tiga Peran Utama.</span></h2>
                <p>NEXORA menghadirkan ruang kolaborasi dengan kebutuhan dan akses yang disesuaikan untuk setiap pengguna.</p>
            </div>
            <div class="audience-grid">
                <article class="audience-card reveal"><div class="audience-icon">🎓</div><h3>Mahasiswa & Alumni</h3><p>Bangun profil talenta, dokumentasikan pengalaman, kelola portofolio, dan temukan peluang magang maupun pekerjaan.</p></article>
                <article class="audience-card reveal"><div class="audience-icon">🏢</div><h3>Perusahaan & Mitra</h3><p>Publikasikan peluang, tentukan kompetensi yang dibutuhkan, dan temukan kandidat berdasarkan kecocokan profil.</p></article>
                <article class="audience-card reveal"><div class="audience-icon">🏛️</div><h3>Admin Program Studi</h3><p>Kelola data talenta, verifikasi informasi, pantau aktivitas, dan dukung evaluasi perkembangan karier lulusan.</p></article>
            </div>
        </div>
    </section>

    <!-- FEATURES -->

    <section class="section features-section" id="fitur">

        <div class="container">

            <div class="section-heading reveal">
                <div class="section-label">NEXORA ECOSYSTEM</div>

                <h2>
                    One Platform.
                    <span class="gradient-text">Endless Possibilities.</span>
                </h2>

                <p>
                    Semua kebutuhan pengembangan talenta dalam satu ekosistem
                    digital yang terintegrasi, mulai dari pemetaan kompetensi
                    hingga rekomendasi karier.
                </p>
            </div>

            <div class="features-grid">

                <!-- FEATURE 1 -->

                <article class="feature-card reveal" data-index="01" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M19 8h2M20 7v2"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">IDENTITY SYSTEM</div>
                    <h3>Digital Talent Profile</h3>
                    <p>
                        Membangun identitas digital talenta yang memuat
                        informasi, pengalaman, kemampuan, dan potensi individu.
                    </p>
                </article>

                <!-- FEATURE 2 -->

                <article class="feature-card reveal" data-index="02" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="5"/>
                            <circle cx="12" cy="12" r="1"/>
                            <path d="m16 8 5-5"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">COMPETENCY SYSTEM</div>
                    <h3>Competency Mapping</h3>
                    <p>
                        Memetakan kemampuan individu berdasarkan kompetensi
                        dan kebutuhan dunia kerja.
                    </p>
                </article>

                <!-- FEATURE 3 -->

                <article class="feature-card reveal" data-index="03" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <path d="M3 11h18"/>
                            <path d="M8 15h5"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">PORTFOLIO SYSTEM</div>
                    <h3>Digital Portfolio</h3>
                    <p>
                        Mengelola karya, pengalaman, sertifikat, dan
                        pencapaian dalam satu portofolio digital.
                    </p>
                </article>

                <!-- FEATURE 4 -->

                <article class="feature-card reveal" data-index="04" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="7" width="18" height="14" rx="2"/>
                            <path d="M8 7V4h8v3M3 12h18M10 12v2h4v-2"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">BUSINESS NETWORK</div>
                    <h3>Company &amp; Job Management</h3>
                    <p>
                        Memfasilitasi perusahaan dan mitra dalam mengelola
                        informasi perusahaan serta peluang pekerjaan.
                    </p>
                </article>

                <!-- FEATURE 5 -->

                <article class="feature-card reveal" data-index="05" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="5" cy="12" r="3"/>
                            <circle cx="19" cy="5" r="3"/>
                            <circle cx="19" cy="19" r="3"/>
                            <path d="m8 11 8-5M8 13l8 5"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">INTELLIGENT MATCHING</div>
                    <h3>Smart Talent Matching</h3>
                    <p>
                        Membantu mencocokkan profil talenta dengan kebutuhan
                        dan kualifikasi peluang karier.
                    </p>
                </article>

                <!-- FEATURE 6 -->

                <article class="feature-card reveal" data-index="06" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 3v18h18"/>
                            <path d="m7 14 4-4 3 3 6-7"/>
                            <path d="M16 6h4v4"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">SKILL ANALYTICS</div>
                    <h3>Skill Gap Analyzer</h3>
                    <p>
                        Mengidentifikasi kesenjangan antara kompetensi yang
                        dimiliki dan kompetensi yang dibutuhkan.
                    </p>
                </article>

                <!-- FEATURE 7 -->

                <article class="feature-card reveal" data-index="07" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m14.5 9.5-5 5"/>
                            <path d="m9.5 9.5 5 5"/>
                            <path d="M12 3v2M12 19v2M3 12h2M19 12h2"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">CAREER INTELLIGENCE</div>
                    <h3>Career Recommendation</h3>
                    <p>
                        Memberikan rekomendasi pengembangan diri dan peluang
                        karier berdasarkan profil kompetensi.
                    </p>
                </article>

                <!-- FEATURE 8 -->

                <article class="feature-card reveal" data-index="08" role="button" tabindex="0" aria-label="Lihat detail fitur">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>
                            <path d="M8 10h8M8 14h5"/>
                        </svg>
                    </div>

                    <div class="feature-kicker">FEEDBACK & MONITORING</div>
                    <h3>Feedback &amp; Resource Gap Monitor</h3>
                    <p>
                        Mendukung pemantauan umpan balik dan kebutuhan
                        pengembangan sumber daya talenta.
                    </p>
                </article>

            </div>
        </div>
    </section>



    <!-- FEATURE DETAIL VIEW: tetap dalam satu halaman -->
    <section class="feature-detail" id="featureDetail" aria-hidden="true">
        <div class="detail-inner">
            <button class="detail-back" id="detailBack" type="button">← Kembali ke semua fitur</button>
            <div class="detail-number" id="detailNumber">FEATURE 01</div>
            <div class="detail-icon" id="detailIcon"></div>
            <h1 id="detailTitle"></h1>
            <p class="detail-description" id="detailDescription"></p>
            <div class="detail-info">
                <h2>Peran fitur dalam NEXORA</h2>
                <p id="detailInfo"></p>
            </div>
        </div>
    </section>

    <!-- WORKFLOW -->

    <section class="section workflow-section" id="alur">

        <div class="container">

            <div class="section-heading reveal">
                <div class="section-label">HOW NEXORA WORKS</div>

                <h2>
                    Your Journey To
                    <span class="gradient-text">Success.</span>
                </h2>

                <p>
                    Perjalanan pengembangan talenta dimulai dari mengenali
                    potensi hingga menemukan peluang yang tepat.
                </p>
            </div>

            <div class="workflow-grid">

                <article class="workflow-card reveal">
                    <div class="workflow-number">01</div>
                    <h3>Create Your Profile</h3>
                    <p>
                        Bangun identitas digital dan lengkapi informasi
                        kemampuan serta pengalaman.
                    </p>
                </article>

                <article class="workflow-card reveal">
                    <div class="workflow-number">02</div>
                    <h3>Discover Your Skills</h3>
                    <p>
                        Kenali kompetensi dan potensi melalui pemetaan
                        kemampuan secara terstruktur.
                    </p>
                </article>

                <article class="workflow-card reveal">
                    <div class="workflow-number">03</div>
                    <h3>Find Your Match</h3>
                    <p>
                        Temukan peluang karier yang sesuai dengan
                        profil dan kompetensi.
                    </p>
                </article>

                <article class="workflow-card reveal">
                    <div class="workflow-number">04</div>
                    <h3>Grow Your Future</h3>
                    <p>
                        Kembangkan kemampuan dan persiapkan diri
                        menghadapi dunia kerja.
                    </p>
                </article>

            </div>
        </div>
    </section>


    <!-- OPPORTUNITIES PREVIEW -->
    <section class="opportunity-section" id="peluang">
        <div class="container">
            <div class="opportunity-head">
                <div class="section-heading reveal">
                    <div class="section-label">CAREER OPPORTUNITIES</div>
                    <h2>Explore Your <span class="gradient-text">Next Move.</span></h2>
                    <p>Temukan gambaran peluang yang dapat diakses melalui ekosistem NEXORA.</p>
                </div>
                <a href="{{ route('job-board.index') }}" class="btn btn-outline">Lihat Semua Peluang ↗</a>
            </div>
            <div class="opportunity-grid">
                <article class="opportunity-card reveal"><span class="opportunity-type">INTERNSHIP</span><h3>Software Developer Intern</h3><p>Kesempatan mengembangkan aplikasi dan berkolaborasi dalam tim pengembangan perangkat lunak.</p><div class="opportunity-meta"><span>Teknologi Informasi</span><span>Contoh tampilan</span></div></article>
                <article class="opportunity-card reveal"><span class="opportunity-type">FULL-TIME</span><h3>Junior Web Developer</h3><p>Peluang bagi talenta pemula untuk menerapkan kemampuan pengembangan web pada proyek nyata.</p><div class="opportunity-meta"><span>Web Development</span><span>Contoh tampilan</span></div></article>
                <article class="opportunity-card reveal"><span class="opportunity-type">PROJECT</span><h3>UI/UX Design Collaborator</h3><p>Kolaborasi dalam merancang pengalaman pengguna dan antarmuka produk digital.</p><div class="opportunity-meta"><span>UI/UX Design</span><span>Contoh tampilan</span></div></article>
            </div>
            <p class="opportunity-note">*Kartu di atas merupakan contoh konten antarmuka. Data lowongan aktual akan ditampilkan setelah modul lowongan terhubung ke database.</p>
        </div>
    </section>

    <!-- INDUSTRY PARTNERS -->
    <section class="partners-section" id="mitra">
        <div class="container">
            <div class="partners-panel reveal">
                <div>
                    <div class="section-label">INDUSTRY CONNECTION</div>
                    <h2>Build Connections.<br><span class="gradient-text">Create Opportunities.</span></h2>
                    <p>NEXORA membuka ruang bagi perusahaan dan mitra industri untuk terhubung dengan talenta Pendidikan Ilmu Komputer melalui informasi kompetensi dan portofolio yang terstruktur.</p>
                </div>
                <div>
                    <div class="partner-tags">
                        <span>Technology Company</span><span>Software House</span><span>Startup</span><span>Education Partner</span><span>Digital Agency</span><span>Industry Partner</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT / CTA -->

    <section class="cta-section" id="tentang">

        <div class="container">

            <div class="cta-box reveal">

                <div class="section-label">YOUR FUTURE STARTS NOW</div>

                <h2>
                    Discover Your Potential.
                    <span class="gradient-text">Create Your Future.</span>
                </h2>

                <p>
                    Jadilah bagian dari ekosistem digital yang menghubungkan
                    talenta, kompetensi, dan peluang karier dalam satu platform.
                    Saatnya mengembangkan potensimu bersama NEXORA.
                </p>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Bergabung Sekarang ↗
                </a>

            </div>

        </div>
    </section>

    <!-- FOOTER -->

    <footer class="footer">

        <div class="container footer-inner">

            <a href="#beranda" class="brand">
                <span class="brand-icon">N</span>
                <span>
                    NEXORA
                    <small>DIGITAL TALENT ECOSYSTEM</small>
                </span>
            </a>

            <p>
                © {{ date('Y') }} NEXORA. All Rights Reserved.
            </p>

            <div class="footer-links">
                <a href="#beranda">Beranda</a>
                <a href="#tentang-nexora">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#peluang">Peluang</a>
            </div>

        </div>
    </footer>

    <script>
        /* NAVBAR SCROLL */

        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 30);
        });


        /* MOBILE MENU */

        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');

            menuToggle.textContent =
                navLinks.classList.contains('open') ? '✕' : '☰';
        });

        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('open');
                menuToggle.textContent = '☰';
            });
        });


        /* ABOUT NEXORA: AUTOMATIC IMAGE SLIDER */
        const introSlides = Array.from(document.querySelectorAll('.intro-slide'));
        let introSlideIndex = 0;

        if (introSlides.length > 1) {
            window.setInterval(function () {
                introSlides[introSlideIndex].classList.remove('active');
                introSlideIndex = (introSlideIndex + 1) % introSlides.length;
                introSlides[introSlideIndex].classList.add('active');
            }, 4500);
        }


        /* HERO SLIDER WITH ANIMATION */

        const heroSlides = Array.from(
            document.querySelectorAll('.hero-slide')
        );

        const heroBackgrounds = Array.from(
            document.querySelectorAll('.hero-bg')
        );

        const heroDots = Array.from(
            document.querySelectorAll('.hero-dot')
        );

        const heroCounter = document.getElementById('heroCounter');

        const heroSection = document.querySelector('.hero');

        let heroIndex = 0;
        let heroTimer;

        function showHero(index) {

            heroIndex = (index + heroSlides.length) % heroSlides.length;

            heroSlides.forEach(function (slide, i) {
                slide.classList.toggle('active', i === heroIndex);
            });

            heroBackgrounds.forEach(function (background, i) {
                background.classList.toggle('active', i === heroIndex);
            });

            heroDots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === heroIndex);
            });

            heroCounter.textContent =
                String(heroIndex + 1).padStart(2, '0') + ' / ' +
                String(heroSlides.length).padStart(2, '0');
        }

        function startHeroTimer() {

            clearInterval(heroTimer);

            heroTimer = setInterval(function () {
                showHero(heroIndex + 1);
            }, 6500);
        }

        document.getElementById('heroNext').addEventListener('click', function () {
            showHero(heroIndex + 1);
            startHeroTimer();
        });

        document.getElementById('heroPrev').addEventListener('click', function () {
            showHero(heroIndex - 1);
            startHeroTimer();
        });

        heroDots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                showHero(i);
                startHeroTimer();
            });
        });

        /* PAUSE AUTO SLIDER WHEN HOVER */

        heroSection.addEventListener('mouseenter', function () {
            clearInterval(heroTimer);
        });

        heroSection.addEventListener('mouseleave', function () {
            startHeroTimer();
        });

        startHeroTimer();




        /* FEATURE DETAIL: FADE + SLIDE TRANSITION */
        const featureDetail = document.getElementById('featureDetail');
        const detailBack = document.getElementById('detailBack');
        const detailNumber = document.getElementById('detailNumber');
        const detailIcon = document.getElementById('detailIcon');
        const detailTitle = document.getElementById('detailTitle');
        const detailDescription = document.getElementById('detailDescription');
        const detailInfo = document.getElementById('detailInfo');
        const featureCards = document.querySelectorAll('.feature-card');

        const featureDetails = [
            ['Digital Talent Profile', 'Membangun identitas digital talenta yang memuat informasi, pengalaman, kemampuan, dan potensi individu.', 'Mahasiswa dan alumni dapat menyusun profil profesional sebagai gambaran kemampuan dan pengalaman yang dimiliki.'],
            ['Competency Mapping', 'Memetakan kemampuan individu berdasarkan kompetensi dan kebutuhan dunia kerja.', 'Pemetaan membantu pengguna memahami kompetensi yang sudah dikuasai serta keterampilan yang relevan dengan bidang karier yang dituju.'],
            ['Digital Portfolio', 'Mengelola karya, pengalaman, sertifikat, dan pencapaian dalam satu portofolio digital.', 'Portofolio menjadi tempat terpusat untuk menampilkan bukti pengalaman dan hasil karya kepada perusahaan atau mitra industri.'],
            ['Company & Job Management', 'Memfasilitasi perusahaan dan mitra dalam mengelola informasi perusahaan serta peluang pekerjaan.', 'Perusahaan dapat memperkenalkan profil organisasi, mempublikasikan lowongan, dan menjelaskan kompetensi yang dibutuhkan.'],
            ['Smart Talent Matching', 'Membantu mencocokkan profil talenta dengan kebutuhan dan kualifikasi peluang karier.', 'Sistem membandingkan kompetensi pada profil pengguna dengan persyaratan lowongan untuk menampilkan tingkat kecocokan.'],
            ['Skill Gap Analyzer', 'Mengidentifikasi kesenjangan antara kompetensi yang dimiliki dan kompetensi yang dibutuhkan.', 'Pengguna dapat mengetahui keterampilan yang masih perlu dikembangkan berdasarkan persyaratan peluang yang diminati.'],
            ['Career Recommendation', 'Memberikan rekomendasi pengembangan diri dan peluang karier berdasarkan profil kompetensi.', 'Rekomendasi membantu pengguna menemukan peluang yang relevan sekaligus menentukan arah pengembangan kompetensi berikutnya.'],
            ['Feedback & Resource Gap Monitor', 'Mendukung pemantauan umpan balik dan kebutuhan pengembangan sumber daya talenta.', 'Masukan dan kebutuhan pengembangan dapat dipantau sebagai bahan evaluasi agar ekosistem talenta terus berkembang.']
        ];

        function openFeatureDetail(card, index) {
            const data = featureDetails[index];
            if (!data) return;

            detailNumber.textContent = 'FEATURE ' + String(index + 1).padStart(2, '0');
            detailIcon.innerHTML = card.querySelector('.feature-icon').innerHTML;
            detailTitle.textContent = data[0];
            detailDescription.textContent = data[1];
            detailInfo.textContent = data[2];

            featureDetail.classList.add('active');
            featureDetail.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    featureDetail.classList.add('show');
                });
            });
        }

        function closeFeatureDetail() {
            featureDetail.classList.remove('show');
            featureDetail.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            setTimeout(function () {
                featureDetail.classList.remove('active');
                document.getElementById('fitur').scrollIntoView({ behavior: 'smooth' });
            }, 480);
        }

        featureCards.forEach(function (card, index) {
            card.addEventListener('click', function () {
                openFeatureDetail(card, index);
            });
            card.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openFeatureDetail(card, index);
                }
            });
        });

        detailBack.addEventListener('click', closeFeatureDetail);


        /* SCROLL REVEAL */

        const revealObserver = new IntersectionObserver(
            function (entries) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        revealObserver.unobserve(entry.target);
                    }

                });

            },
            {
                threshold: 0.12
            }
        );

        document.querySelectorAll('.reveal').forEach(function (element) {
            revealObserver.observe(element);
        });


        /* STAGGER FEATURE ANIMATION */

        document.querySelectorAll('.feature-card').forEach(function (card, i) {
            card.style.transitionDelay = (i % 4) * 70 + 'ms';
        });

    </script>

</body>
</html>