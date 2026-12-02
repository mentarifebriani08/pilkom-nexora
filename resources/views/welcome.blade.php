
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080d1c">

    <title>PILKOM NEXORA | Discover Your Future</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080d1c;
            --bg2: #101a31;
            --panel: rgba(19, 29, 54, .78);
            --blue: #4785ff;
            --cyan: #36d9f5;
            --purple: #9270ff;
            --green: #42e7c1;
            --text: #f4f7ff;
            --muted: #9ba9c4;
            --border: rgba(148, 170, 220, .15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* BACKGROUND */

        .background-glow {
            position: fixed;
            inset: 0;
            z-index: -2;
            pointer-events: none;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: .17;
            animation: orbFloat 10s ease-in-out infinite alternate;
        }

        .orb.one {
            background: #245bff;
            top: -180px;
            left: -130px;
        }

        .orb.two {
            background: #873cff;
            right: -180px;
            top: 25%;
            animation-delay: -4s;
        }

        .orb.three {
            background: #00c9e9;
            bottom: -250px;
            left: 30%;
            animation-delay: -7s;
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(108,145,220,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(108,145,220,.035) 1px, transparent 1px);
            background-size: 55px 55px;
            mask-image: linear-gradient(to bottom, black, transparent 90%);
        }

        @keyframes orbFloat {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(70px, 50px) scale(1.2); }
        }

        /* NAVBAR */

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
            background: rgba(8,13,28,.72);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            transition: .3s;
        }

        .nav-inner {
            height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -.8px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            box-shadow: 0 0 24px rgba(71,133,255,.4);
            font-size: 21px;
        }

        .brand-name {
            background: linear-gradient(90deg, #fff, #75b8ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .nav-links a {
            transition: .3s;
        }

        .nav-links a:hover {
            color: white;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 21px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid var(--border);
            color: white;
        }

        .btn-outline:hover {
            border-color: var(--blue);
            background: rgba(71,133,255,.1);
            transform: translateY(-2px);
        }

        .btn-primary {
            color: white;
            background: linear-gradient(110deg, #3477f5, #7856ed);
            box-shadow: 0 8px 25px rgba(65,105,255,.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(65,105,255,.45);
        }

        .menu-toggle {
            display: none;
            color: white;
            border: 0;
            background: none;
            font-size: 25px;
            cursor: pointer;
        }

        /* HERO */

        .hero {
            min-height: 760px;
            padding: 155px 0 90px;
            display: flex;
            align-items: center;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.03fr .97fr;
            align-items: center;
            gap: 55px;
        }

        .hero-copy {
            position: relative;
            min-width: 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border: 1px solid rgba(76,139,255,.25);
            background: rgba(48,100,210,.1);
            padding: 9px 15px;
            border-radius: 50px;
            color: #9fc4ff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.3px;
            margin-bottom: 27px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 12px var(--green);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            50% { opacity: .35; transform: scale(.75); }
        }

        .hero-slider {
            position: relative;
            min-height: 390px;
        }

        .hero-slide {
            display: none;
            animation: slideEnter .65s ease both;
        }

        .hero-slide.active {
            display: block;
        }

        @keyframes slideEnter {
            from {
                opacity: 0;
                transform: translateX(35px);
                filter: blur(5px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
                filter: blur(0);
            }
        }

        .hero-slide h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(42px, 5vw, 66px);
            line-height: 1.08;
            letter-spacing: -2.8px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .gradient-text {
            background: linear-gradient(95deg, #69a5ff, #8e7bff, #47d8ed);
            background-size: 200% auto;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            animation: textGradient 5s linear infinite;
        }

        @keyframes textGradient {
            to { background-position: 200% center; }
        }

        .hero-description {
            max-width: 500px;
            font-size: 15px;
            line-height: 1.9;
            color: var(--muted);
            margin-bottom: 33px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-buttons .btn {
            padding: 15px 24px;
        }

        .slider-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
        }

        .slider-arrow {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid var(--border);
            color: white;
            background: rgba(255,255,255,.05);
            cursor: pointer;
            font-size: 18px;
            transition: .3s;
        }

        .slider-arrow:hover {
            background: var(--blue);
            transform: scale(1.08);
        }

        .slider-dots {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .slider-dot {
            width: 8px;
            height: 8px;
            border: 0;
            border-radius: 20px;
            background: #42516e;
            cursor: pointer;
            transition: .35s;
        }

        .slider-dot.active {
            width: 28px;
            background: linear-gradient(90deg, var(--blue), var(--cyan));
            box-shadow: 0 0 12px rgba(54,217,245,.4);
        }

        .slider-counter {
            margin-left: auto;
            color: var(--muted);
            font-size: 11px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .slider-counter strong {
            color: white;
            font-size: 17px;
        }

        .hero-progress {
            height: 2px;
            width: 100%;
            background: rgba(255,255,255,.08);
            margin-top: 18px;
            overflow: hidden;
            border-radius: 10px;
        }

        .hero-progress span {
            display: block;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--blue), var(--cyan));
        }

        .hero-progress span.run {
            animation: progressRun 5s linear forwards;
        }

        @keyframes progressRun {
            from { width: 0; }
            to { width: 100%; }
        }

        .hero-note {
            margin-top: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #8392af;
            font-size: 11px;
        }

        .hero-note strong {
            color: #cbd8f4;
        }

        /* DASHBOARD PREVIEW */

        .dashboard-scene {
            position: relative;
            perspective: 1000px;
            animation: heroFloat 6s ease-in-out infinite;
        }

        @keyframes heroFloat {
            0%, 100% { transform: translateY(0) rotateY(-4deg); }
            50% { transform: translateY(-15px) rotateY(0deg); }
        }

        .dashboard {
            position: relative;
            padding: 22px;
            background: linear-gradient(145deg, rgba(25,39,72,.94), rgba(12,20,41,.97));
            border: 1px solid rgba(126,158,228,.23);
            border-radius: 20px;
            box-shadow: 0 35px 90px rgba(0,0,0,.4), 0 0 55px rgba(54,110,255,.12);
            overflow: hidden;
        }

        .dashboard::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            background: #286dff;
            opacity: .12;
            filter: blur(90px);
            top: -120px;
            right: -50px;
        }

        .dash-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
            margin-bottom: 26px;
        }

        .dash-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
        }

        .dash-subtitle {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .dash-status {
            color: #4be4b7;
            background: rgba(75,228,183,.1);
            border: 1px solid rgba(75,228,183,.18);
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 9px;
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            background: rgba(255,255,255,.035);
            border: 1px solid var(--border);
            border-radius: 13px;
            margin-bottom: 16px;
        }

        .avatar {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #3477f5, #a16cff);
            font-size: 20px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        .score {
            margin-left: auto;
            text-align: right;
        }

        .score strong {
            color: #66d9ff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 23px;
        }

        .score span {
            display: block;
            font-size: 9px;
            color: var(--muted);
        }

        .dash-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        .stat-box {
            background: rgba(255,255,255,.035);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 10px;
        }

        .stat-box small {
            color: var(--muted);
            font-size: 9px;
        }

        .stat-box strong {
            display: block;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 19px;
            margin-top: 8px;
        }

        .stat-box em {
            font-size: 9px;
            font-style: normal;
            color: #51dbb2;
        }

        .dash-bottom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .mini-panel {
            padding: 15px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,.025);
            border-radius: 12px;
        }

        .mini-panel h4 {
            font-size: 10px;
            margin-bottom: 13px;
        }

        .bar-item {
            margin-bottom: 11px;
        }

        .bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #a9b8d4;
            margin-bottom: 6px;
        }

        .bar-track {
            height: 5px;
            border-radius: 10px;
            background: #263653;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #3477f5, #49d7e9);
            animation: fillBar 2s ease both;
        }

        @keyframes fillBar {
            from { width: 0; }
        }

        .match-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--border);
            font-size: 9px;
        }

        .match-item:last-child {
            border: 0;
        }

        .match-percent {
            color: #55e1bd;
            font-weight: 700;
        }

        .floating-tag {
            position: absolute;
            z-index: 2;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(118,160,255,.28);
            background: rgba(20,36,68,.9);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
            font-size: 10px;
            animation: tagFloat 4s ease-in-out infinite;
        }

        .tag-one {
            top: 18%;
            right: -30px;
        }

        .tag-two {
            bottom: 7%;
            left: -35px;
            animation-delay: -2s;
        }

        @keyframes tagFloat {
            50% { transform: translateY(-12px); }
        }

        .tag-icon {
            color: #5ce5c4;
            font-size: 15px;
            margin-right: 5px;
        }

        /* TICKER */

        .ticker {
            overflow: hidden;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: rgba(18,29,53,.55);
            padding: 17px 0;
        }

        .ticker-track {
            display: flex;
            width: max-content;
            animation: tickerMove 28s linear infinite;
        }

        .ticker-track span {
            color: #a9badb;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            padding: 0 30px;
            white-space: nowrap;
        }

        .ticker-track b {
            color: var(--cyan);
            margin-right: 12px;
        }

        @keyframes tickerMove {
            to { transform: translateX(-50%); }
        }

        .ticker:hover .ticker-track {
            animation-play-state: paused;
        }

        /* GENERAL SECTIONS */

        section.content-section {
            padding: 100px 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #76aaff;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(30px, 4vw, 43px);
            letter-spacing: -1.4px;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .section-heading p {
            font-size: 14px;
            line-height: 1.8;
            color: var(--muted);
        }

        /* STATS */

        .stats-section {
            padding: 70px 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .stat-card {
            padding: 25px;
            border: 1px solid var(--border);
            background: rgba(20,31,57,.55);
            border-radius: 15px;
            text-align: center;
            transition: .35s;
        }

        .stat-card:hover {
            transform: translateY(-7px);
            border-color: rgba(85,145,255,.5);
            box-shadow: 0 15px 35px rgba(48,103,225,.12);
        }

        .stat-card strong {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 31px;
            color: #85b8ff;
        }

        .stat-card p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* FEATURES */

        .features-section {
            background: linear-gradient(180deg, transparent, rgba(28,43,80,.16), transparent);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .feature-card {
            position: relative;
            padding: 27px 23px;
            border-radius: 17px;
            background: linear-gradient(145deg, rgba(25,38,68,.8), rgba(14,23,43,.8));
            border: 1px solid var(--border);
            overflow: hidden;
            transition: .4s;
        }

        .feature-card::after {
            content: "";
            position: absolute;
            top: -90px;
            right: -90px;
            width: 160px;
            height: 160px;
            background: var(--blue);
            filter: blur(90px);
            opacity: 0;
            transition: .4s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(90,145,255,.45);
            box-shadow: 0 20px 45px rgba(0,0,0,.25);
        }

        .feature-card:hover::after {
            opacity: .25;
        }

        .feature-icon {
            width: 49px;
            height: 49px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(65,126,255,.25), rgba(141,94,255,.2));
            border: 1px solid rgba(106,151,255,.2);
            font-size: 22px;
            margin-bottom: 23px;
            transition: .4s;
        }

        .feature-card:hover .feature-icon {
            transform: rotate(-8deg) scale(1.1);
        }

        .feature-card h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        /* WORKFLOW */

        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .workflow-card {
            text-align: center;
            padding: 25px 18px;
            position: relative;
        }

        .workflow-number {
            width: 53px;
            height: 53px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #367af5, #855bfa);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 10px 30px rgba(70,112,255,.25);
            animation: numberGlow 3s infinite alternate;
        }

        @keyframes numberGlow {
            to { box-shadow: 0 0 30px rgba(75,125,255,.45); }
        }

        .workflow-card h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .workflow-card p {
            font-size: 11px;
            line-height: 1.8;
            color: var(--muted);
        }

        /* CTA */

        .cta-section {
            padding: 60px 0 110px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            text-align: center;
            padding: 70px 25px;
            border-radius: 25px;
            border: 1px solid rgba(113,155,255,.25);
            background: linear-gradient(115deg, rgba(32,76,160,.4), rgba(93,57,165,.35), rgba(22,95,137,.3));
            background-size: 200% 200%;
            animation: ctaGradient 8s ease infinite;
        }

        @keyframes ctaGradient {
            50% { background-position: 100% 100%; }
        }

        .cta-box h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(28px, 4vw, 42px);
            margin-bottom: 16px;
        }

        .cta-box p {
            max-width: 570px;
            margin: 0 auto 27px;
            color: #b3c1de;
            font-size: 13px;
            line-height: 1.8;
        }

        /* FOOTER */

        footer {
            border-top: 1px solid var(--border);
            padding: 35px 0;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer-inner p {
            font-size: 11px;
            color: var(--muted);
        }

        .footer-links {
            display: flex;
            gap: 20px;
            font-size: 11px;
            color: var(--muted);
        }

        .footer-links a:hover {
            color: white;
        }

        /* SCROLL REVEAL */

        .reveal {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        .features-grid .feature-card:nth-child(2),
        .stats-grid .stat-card:nth-child(2),
        .workflow-grid .workflow-card:nth-child(2) {
            transition-delay: .1s;
        }

        .features-grid .feature-card:nth-child(3),
        .stats-grid .stat-card:nth-child(3),
        .workflow-grid .workflow-card:nth-child(3) {
            transition-delay: .2s;
        }

        .features-grid .feature-card:nth-child(4),
        .stats-grid .stat-card:nth-child(4),
        .workflow-grid .workflow-card:nth-child(4) {
            transition-delay: .3s;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 65px;
            }

            .hero-copy {
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons,
            .hero-note {
                justify-content: center;
            }

            .slider-controls {
                justify-content: center;
            }

            .dashboard-scene {
                width: min(550px, 90%);
                margin: auto;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 720px) {
            .nav-inner {
                height: 68px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 68px;
                left: 0;
                width: 100%;
                background: #101a31;
                padding: 22px 5%;
                flex-direction: column;
                align-items: flex-start;
                gap: 23px;
                border-bottom: 1px solid var(--border);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-actions {
                display: none;
            }

            .hero {
                padding-top: 130px;
                min-height: auto;
            }

            .hero-slider {
                min-height: 430px;
            }

            .hero-slide h1 {
                font-size: 39px;
                letter-spacing: -1.7px;
            }

            .tag-one {
                right: -15px;
            }

            .tag-two {
                left: -15px;
            }

            section.content-section {
                padding: 75px 0;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .feature-card {
                padding: 20px 16px;
            }

            .workflow-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }

            .dash-bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 430px) {
            .brand {
                font-size: 19px;
            }

            .hero-slide h1 {
                font-size: 36px;
            }

            .hero-buttons .btn {
                width: 100%;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .dashboard {
                padding: 14px;
            }

            .floating-tag {
                font-size: 8px;
                padding: 9px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 19px 10px;
            }

            .workflow-grid {
                gap: 5px;
            }

            .slider-counter {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }

            .ticker-track {
                animation: none;
            }
        }
    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="background-glow">
        <div class="orb one"></div>
        <div class="orb two"></div>
        <div class="orb three"></div>
    </div>

    <div class="grid-bg"></div>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-inner">

            <a href="#beranda" class="brand">
                <div class="brand-icon">✦</div>
                <span class="brand-name">NEXORA</span>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
            </nav>

            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            Dashboard →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Mulai Sekarang →
                            </a>
                        @endif
                    @endauth
                @else
                    <a href="#fitur" class="btn btn-primary">
                        Jelajahi NEXORA →
                    </a>
                @endif
            </div>

            <button class="menu-toggle" id="menuToggle"
                    aria-label="Buka menu" aria-expanded="false">☰</button>

        </div>
    </header>

    <!-- MAIN -->
    <main>

        <!-- HERO -->
        <section class="hero" id="beranda">
            <div class="container hero-grid">

                <!-- HERO COPY + SLIDER -->
                <div class="hero-copy">

                    <div class="eyebrow">
                        <span class="live-dot"></span>
                        DIGITAL TALENT ECOSYSTEM
                    </div>

                    <div class="hero-slider" id="heroSlider">

                        <!-- SLIDE 1 -->
                        <div class="hero-slide active">
                            <h1>
                                Discover Your Talent.
                                <span class="gradient-text">
                                    Unlock Your Future.
                                </span>
                            </h1>

                            <p class="hero-description">
                                Kenali potensi, petakan kompetensi, dan temukan
                                peluang karier terbaik. NEXORA menghubungkan
                                talenta akademik dengan kebutuhan dunia industri
                                melalui teknologi yang cerdas dan terintegrasi.
                            </p>

                            <div class="hero-buttons">
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="btn btn-primary">
                                        Mulai Perjalanan →
                                    </a>
                                @else
                                    <a href="#fitur" class="btn btn-primary">
                                        Jelajahi Fitur →
                                    </a>
                                @endif

                                <a href="#tentang" class="btn btn-outline">
                                    Pelajari Lebih Lanjut
                                </a>
                            </div>
                        </div>

                        <!-- SLIDE 2 -->
                        <div class="hero-slide">
                            <h1>
                                Your Skills.
                                <span class="gradient-text">
                                    Your Identity.
                                </span>
                            </h1>

                            <p class="hero-description">
                                Bangun identitas talenta digital melalui profil,
                                portofolio, pengalaman, dan sertifikasi.
                                Tampilkan kemampuanmu dalam satu platform
                                yang profesional dan terintegrasi.
                            </p>

                            <div class="hero-buttons">
                                <a href="#fitur" class="btn btn-primary">
                                    Explore Talent Profile →
                                </a>

                                <a href="#cara-kerja" class="btn btn-outline">
                                    Lihat Cara Kerja
                                </a>
                            </div>
                        </div>

                        <!-- SLIDE 3 -->
                        <div class="hero-slide">
                            <h1>
                                Find Your Match.
                                <span class="gradient-text">
                                    Shape Tomorrow.
                                </span>
                            </h1>

                            <p class="hero-description">
                                Hubungkan kompetensi dengan peluang yang relevan.
                                Temukan potensi terbaik melalui pemetaan kemampuan
                                dan konsep smart talent matching.
                            </p>

                            <div class="hero-buttons">
                                <a href="#fitur" class="btn btn-primary">
                                    Discover Opportunities →
                                </a>

                                <a href="#tentang" class="btn btn-outline">
                                    Explore NEXORA
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- SLIDER CONTROLS -->
                    <div class="slider-controls">

                        <button class="slider-arrow" id="prevSlide"
                                aria-label="Slide sebelumnya">←</button>

                        <div class="slider-dots">
                            <button class="slider-dot active"
                                    data-slide="0" aria-label="Slide 1"></button>

                            <button class="slider-dot"
                                    data-slide="1" aria-label="Slide 2"></button>

                            <button class="slider-dot"
                                    data-slide="2" aria-label="Slide 3"></button>
                        </div>

                        <button class="slider-arrow" id="nextSlide"
                                aria-label="Slide berikutnya">→</button>

                        <div class="slider-counter">
                            <strong id="currentSlide">01</strong> / 03
                        </div>

                    </div>

                    <div class="hero-progress">
                        <span id="heroProgress"></span>
                    </div>

                    <div class="hero-note">
                        <span>✦</span>
                        <span>
                            Smart Platform for
                            <strong>Digital Talent Development</strong>
                        </span>
                    </div>

                </div>

                <!-- DASHBOARD ILUSTRASI -->
                <div class="dashboard-scene">

                    <div class="floating-tag tag-one">
                        <span class="tag-icon">✦</span>
                        Smart Talent Matching
                    </div>

                    <div class="dashboard">

                        <div class="dash-top">
                            <div>
                                <div class="dash-title">Talent Overview</div>
                                <div class="dash-subtitle">
                                    Your digital talent dashboard
                                </div>
                            </div>

                            <div class="dash-status">● Active</div>
                        </div>

                        <div class="profile-row">
                            <div class="avatar">👨‍💻</div>

                            <div>
                                <div class="profile-name">Digital Talent</div>
                                <div class="profile-role">
                                    Student / Professional
                                </div>
                            </div>

                            <div class="score">
                                <strong>92%</strong>
                                <span>Profile Score</span>
                            </div>
                        </div>

                        <div class="dash-stats">

                            <div class="stat-box">
                                <small>Competencies</small>
                                <strong>12</strong>
                                <em>↑ Skills</em>
                            </div>

                            <div class="stat-box">
                                <small>Portfolio</small>
                                <strong>08</strong>
                                <em>Verified</em>
                            </div>

                            <div class="stat-box">
                                <small>Matches</small>
                                <strong>24</strong>
                                <em>Opportunities</em>
                            </div>

                        </div>

                        <div class="dash-bottom">

                            <div class="mini-panel">
                                <h4>Competency Mapping</h4>

                                <div class="bar-item">
                                    <div class="bar-label">
                                        <span>Technical</span>
                                        <span>90%</span>
                                    </div>

                                    <div class="bar-track">
                                        <div class="bar-fill"
                                             style="width:90%"></div>
                                    </div>
                                </div>

                                <div class="bar-item">
                                    <div class="bar-label">
                                        <span>Communication</span>
                                        <span>80%</span>
                                    </div>

                                    <div class="bar-track">
                                        <div class="bar-fill"
                                             style="width:80%"></div>
                                    </div>
                                </div>

                                <div class="bar-item">
                                    <div class="bar-label">
                                        <span>Leadership</span>
                                        <span>75%</span>
                                    </div>

                                    <div class="bar-track">
                                        <div class="bar-fill"
                                             style="width:75%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mini-panel">
                                <h4>Smart Matching</h4>

                                <div class="match-item">
                                    <span>Software Developer</span>
                                    <span class="match-percent">95%</span>
                                </div>

                                <div class="match-item">
                                    <span>UI/UX Designer</span>
                                    <span class="match-percent">88%</span>
                                </div>

                                <div class="match-item">
                                    <span>Data Analyst</span>
                                    <span class="match-percent">82%</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="floating-tag tag-two">
                        <span class="tag-icon">✓</span>
                        Competency Profile Ready
                    </div>

                </div>

            </div>
        </section>

        <!-- TICKER -->
        <div class="ticker">
            <div class="ticker-track">
                <span><b>✦</b> DIGITAL TALENT</span>
                <span><b>✦</b> COMPETENCY MAPPING</span>
                <span><b>✦</b> SMART MATCHING</span>
                <span><b>✦</b> CAREER DEVELOPMENT</span>
                <span><b>✦</b> FUTURE INNOVATION</span>

                <span><b>✦</b> DIGITAL TALENT</span>
                <span><b>✦</b> COMPETENCY MAPPING</span>
                <span><b>✦</b> SMART MATCHING</span>
                <span><b>✦</b> CAREER DEVELOPMENT</span>
                <span><b>✦</b> FUTURE INNOVATION</span>
            </div>
        </div>

        <!-- TENTANG / STATISTIK -->
        <section class="stats-section" id="tentang">
            <div class="container">

                <div class="section-heading reveal">
                    <div class="section-label">ABOUT NEXORA</div>

                    <h2>
                        A New Way to
                        <span class="gradient-text">Discover Talent.</span>
                    </h2>

                    <p>
                        NEXORA merupakan konsep ekosistem digital untuk
                        membantu pengembangan talenta melalui profil,
                        pemetaan kompetensi, portofolio, dan pencocokan peluang.
                    </p>
                </div>

                <div class="stats-grid">

                    <div class="stat-card reveal">
                        <strong>01</strong>
                        <p>Digital Talent Profile</p>
                    </div>

                    <div class="stat-card reveal">
                        <strong>02</strong>
                        <p>Competency Mapping</p>
                    </div>

                    <div class="stat-card reveal">
                        <strong>03</strong>
                        <p>Smart Talent Matching</p>
                    </div>

                    <div class="stat-card reveal">
                        <strong>04</strong>
                        <p>Career Development</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- FITUR -->
        <section class="content-section features-section" id="fitur">
            <div class="container">

                <div class="section-heading reveal">
                    <div class="section-label">NEXORA ECOSYSTEM</div>

                    <h2>
                        One Platform.
                        <span class="gradient-text">
                            Endless Possibilities.
                        </span>
                    </h2>

                    <p>
                        Semua kebutuhan pengembangan talenta dalam satu
                        ekosistem digital yang terintegrasi, mulai dari
                        pemetaan kompetensi hingga rekomendasi karier.
                    </p>
                </div>

                <div class="features-grid">

                    <article class="feature-card reveal">
                        <div class="feature-icon">👤</div>
                        <h3>Digital Talent Profile</h3>
                        <p>
                            Membangun identitas digital talenta yang memuat
                            informasi, pengalaman, kemampuan, dan potensi individu.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">🎯</div>
                        <h3>Competency Mapping</h3>
                        <p>
                            Memetakan kemampuan individu berdasarkan kompetensi
                            dan kebutuhan dunia kerja.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">📁</div>
                        <h3>Digital Portfolio</h3>
                        <p>
                            Mengelola karya, pengalaman, sertifikat, dan
                            pencapaian dalam satu portofolio digital.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">🏢</div>
                        <h3>Company & Job Management</h3>
                        <p>
                            Memfasilitasi perusahaan dan mitra dalam mengelola
                            informasi perusahaan serta peluang pekerjaan.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">🤖</div>
                        <h3>Smart Talent Matching</h3>
                        <p>
                            Membantu mencocokkan profil talenta dengan
                            kebutuhan dan kualifikasi peluang karier.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">📊</div>
                        <h3>Skill Gap Analyzer</h3>
                        <p>
                            Mengidentifikasi kesenjangan antara kompetensi
                            yang dimiliki dan kompetensi yang dibutuhkan.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">🚀</div>
                        <h3>Career Recommendation</h3>
                        <p>
                            Memberikan rekomendasi pengembangan diri dan
                            peluang karier berdasarkan profil kompetensi.
                        </p>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon">💡</div>
                        <h3>Feedback & Resource Gap Monitor</h3>
                        <p>
                            Mendukung pemantauan umpan balik dan kebutuhan
                            pengembangan sumber daya talenta.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- CARA KERJA -->
        <section class="content-section" id="cara-kerja">
            <div class="container">

                <div class="section-heading reveal">
                    <div class="section-label">HOW NEXORA WORKS</div>

                    <h2>
                        From Potential to
                        <span class="gradient-text">Opportunity.</span>
                    </h2>

                    <p>
                        Perjalanan pengembangan talenta melalui proses
                        yang terarah, terukur, dan saling terhubung.
                    </p>
                </div>

                <div class="workflow-grid">

                    <div class="workflow-card reveal">
                        <div class="workflow-number">01</div>
                        <h3>Build Profile</h3>
                        <p>
                            Buat profil digital dan kenali potensi diri.
                        </p>
                    </div>

                    <div class="workflow-card reveal">
                        <div class="workflow-number">02</div>
                        <h3>Map Competency</h3>
                        <p>
                            Identifikasi dan petakan kompetensi yang dimiliki.
                        </p>
                    </div>

                    <div class="workflow-card reveal">
                        <div class="workflow-number">03</div>
                        <h3>Find Matching</h3>
                        <p>
                            Temukan peluang yang sesuai dengan kompetensi.
                        </p>
                    </div>

                    <div class="workflow-card reveal">
                        <div class="workflow-number">04</div>
                        <h3>Grow Your Future</h3>
                        <p>
                            Kembangkan kemampuan dan raih peluang karier.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta-section">
            <div class="container">

                <div class="cta-box reveal">

                    <div class="section-label">
                        YOUR FUTURE STARTS HERE
                    </div>

                    <h2>
                        Ready to Unlock
                        <span class="gradient-text">Your Potential?</span>
                    </h2>

                    <p>
                        Bangun profil talenta, kembangkan kompetensi,
                        dan temukan peluang masa depan bersama NEXORA.
                    </p>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="btn btn-primary">
                            Join NEXORA Now →
                        </a>
                    @else
                        <a href="#fitur" class="btn btn-primary">
                            Explore NEXORA →
                        </a>
                    @endif

                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container footer-inner">

            <a href="#beranda" class="brand">
                <div class="brand-icon">✦</div>
                <span class="brand-name">NEXORA</span>
            </a>

            <p>
                © {{ date('Y') }} PILKOM NEXORA. All Rights Reserved.
            </p>

            <div class="footer-links">
                <a href="#beranda">Dashboard</a>
                <a href="#fitur">Features</a>
                <a href="#cara-kerja">About</a>
            </div>

        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>

        // MOBILE MENU
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');

            const isOpen = navLinks.classList.contains('active');

            menuToggle.textContent = isOpen ? '✕' : '☰';
            menuToggle.setAttribute('aria-expanded', isOpen);
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                menuToggle.textContent = '☰';
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });


        // HERO SLIDER
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slider-dot');
        const currentSlide = document.getElementById('currentSlide');
        const progress = document.getElementById('heroProgress');

        const nextButton = document.getElementById('nextSlide');
        const prevButton = document.getElementById('prevSlide');

        const sliderDuration = 5000;
        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        let activeSlide = 0;
        let sliderTimer = null;

        function showSlide(index) {
            activeSlide = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === activeSlide);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === activeSlide);
            });

            currentSlide.textContent =
                String(activeSlide + 1).padStart(2, '0');

            // Reset progress bar
            progress.classList.remove('run');
            void progress.offsetWidth;

            if (!reduceMotion) {
                progress.classList.add('run');
            }
        }

        function nextSlide() {
            showSlide(activeSlide + 1);
        }

        function previousSlide() {
            showSlide(activeSlide - 1);
        }

        function startSlider() {
            clearInterval(sliderTimer);

            if (!reduceMotion) {
                sliderTimer = setInterval(nextSlide, sliderDuration);
            }
        }

        nextButton.addEventListener('click', () => {
            nextSlide();
            startSlider();
        });

        prevButton.addEventListener('click', () => {
            previousSlide();
            startSlider();
        });

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.slide));
                startSlider();
            });
        });

        // Pause autoplay saat tab tidak aktif
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                clearInterval(sliderTimer);
            } else {
                startSlider();
            }
        });

        showSlide(0);
        startSlider();


        // SCROLL REVEAL
        const revealElements = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12
            });

            revealElements.forEach(element => {
                observer.observe(element);
            });

        } else {
            revealElements.forEach(element => {
                element.classList.add('show');
            });
        }


        // NAVBAR SCROLL EFFECT
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                navbar.style.background = 'rgba(8,13,28,.94)';
                navbar.style.boxShadow = '0 8px 30px rgba(0,0,0,.2)';
            } else {
                navbar.style.background = 'rgba(8,13,28,.72)';
                navbar.style.boxShadow = 'none';
            }
        });

    </script>

</body>
</html>
