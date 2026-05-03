<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ONIC Olu - Pro Player Delta Force | ONIC Esports</title>
    <meta name="description" content="Profile resmi ONIC Olu, pro player & streamer Delta Force dari tim ONIC Esports Indonesia.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --neon-blue: #00f0ff;
            --neon-purple: #b026ff;
            --neon-pink: #ff2d75;
            --neon-green: #39ff14;
            --dark-bg: #0a0a0f;
            --dark-card: #12121a;
            --dark-card-hover: #1a1a2e;
            --gold: #ffd700;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: #e0e0e0;
            overflow-x: hidden;
        }

        /* Animated background */
        .bg-grid {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image:
                linear-gradient(rgba(0, 240, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 240, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            pointer-events: none;
        }

        .particles {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 2px; height: 2px;
            background: var(--neon-blue);
            border-radius: 50%;
            animation: float-up linear infinite;
            opacity: 0;
        }

        @keyframes float-up {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 0.5; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            background: rgba(10, 10, 15, 0.85);
            border-bottom: 1px solid rgba(0, 240, 255, 0.1);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(10, 10, 15, 0.95);
            box-shadow: 0 4px 30px rgba(0, 240, 255, 0.1);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .nav-logo {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--neon-blue);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 20px rgba(0, 240, 255, 0.5);
        }

        .nav-links { display: flex; gap: 2rem; list-style: none; }

        .nav-links a {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            color: #888;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--neon-blue);
            text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 2px;
            background: var(--neon-blue);
            transition: width 0.3s ease;
            box-shadow: 0 0 10px var(--neon-blue);
        }

        .nav-links a:hover::after { width: 100%; }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
        }

        .mobile-toggle span {
            display: block;
            width: 25px; height: 2px;
            background: var(--neon-blue);
            margin: 6px 0;
            transition: all 0.3s ease;
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 100px 1.5rem 2rem;
        }

        .hero-bg {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(176, 38, 255, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 50%, rgba(0, 240, 255, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 100%, rgba(255, 45, 117, 0.1) 0%, transparent 40%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .team-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0, 240, 255, 0.1);
            border: 1px solid rgba(0, 240, 255, 0.3);
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            margin-bottom: 1.5rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--neon-blue);
            text-transform: uppercase;
            letter-spacing: 2px;
            animation: pulse-border 2s ease-in-out infinite;
        }

        @keyframes pulse-border {
            0%, 100% { border-color: rgba(0, 240, 255, 0.3); box-shadow: 0 0 15px rgba(0, 240, 255, 0.1); }
            50% { border-color: rgba(0, 240, 255, 0.6); box-shadow: 0 0 25px rgba(0, 240, 255, 0.2); }
        }

        .player-avatar {
            width: 180px; height: 180px;
            border-radius: 50%;
            margin: 0 auto 2rem;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-ring {
            position: absolute;
            width: 100%; height: 100%;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: var(--neon-blue);
            border-right-color: var(--neon-purple);
            animation: spin 3s linear infinite;
        }

        .avatar-ring-2 {
            position: absolute;
            width: 90%; height: 90%;
            border-radius: 50%;
            border: 2px solid transparent;
            border-bottom-color: var(--neon-pink);
            border-left-color: var(--neon-green);
            animation: spin 2s linear infinite reverse;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .avatar-inner {
            width: 150px; height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 2.5rem;
            color: white;
            text-shadow: 0 0 20px rgba(255,255,255,0.5);
            position: relative;
            overflow: hidden;
        }

        .avatar-inner::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: linear-gradient(transparent, rgba(255,255,255,0.1), transparent);
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .hero h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: clamp(3rem, 8vw, 5.5rem);
            line-height: 1.1;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #fff 0%, var(--neon-blue) 50%, var(--neon-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            filter: drop-shadow(0 0 30px rgba(0, 240, 255, 0.3));
        }

        .hero .subtitle {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 1.3rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 1.5rem;
        }

        .hero .tagline {
            font-size: 1.1rem;
            color: #aaa;
            max-width: 600px;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 0 20px rgba(0, 240, 255, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(0, 240, 255, 0.5);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--neon-blue);
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border: 2px solid rgba(0, 240, 255, 0.4);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-outline:hover {
            background: rgba(0, 240, 255, 0.1);
            border-color: var(--neon-blue);
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 240, 255, 0.2);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(10px); }
        }

        .scroll-indicator svg { width: 24px; height: 24px; color: rgba(0, 240, 255, 0.5); }

        /* Section styles */
        .section {
            position: relative;
            z-index: 1;
            padding: 6rem 1.5rem;
        }

        .section-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-title {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 1rem;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .section-title span {
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            text-align: center;
            color: #888;
            font-size: 1rem;
            margin-bottom: 3.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-line {
            width: 60px; height: 3px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-purple));
            margin: 1rem auto 1.5rem;
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        }

        /* About section */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-image {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 4/5;
            background: linear-gradient(135deg, rgba(0, 240, 255, 0.1), rgba(176, 38, 255, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(0, 240, 255, 0.15);
        }

        .about-image-content {
            text-align: center;
            padding: 2rem;
        }

        .about-image-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            filter: drop-shadow(0 0 20px rgba(0, 240, 255, 0.5));
        }

        .about-image-text {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--neon-blue);
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .about-text h3 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 1rem;
        }

        .about-text p {
            color: #aaa;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .info-list {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .info-list li {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #ccc;
            font-size: 0.95rem;
        }

        .info-list li .label {
            color: #888;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
        }

        .info-list li .value {
            color: var(--neon-blue);
            font-weight: 600;
        }

        .info-card {
            background: var(--dark-card);
            border: 1px solid rgba(0, 240, 255, 0.08);
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            border-color: rgba(0, 240, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Stats section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .stat-card {
            background: var(--dark-card);
            border: 1px solid rgba(0, 240, 255, 0.08);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-purple));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover::before { opacity: 1; }

        .stat-card:hover {
            border-color: rgba(0, 240, 255, 0.2);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* Game section */
        .game-card {
            background: var(--dark-card);
            border: 1px solid rgba(0, 240, 255, 0.08);
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .game-visual {
            background: linear-gradient(135deg, rgba(0, 240, 255, 0.15), rgba(176, 38, 255, 0.15));
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 350px;
            position: relative;
            overflow: hidden;
        }

        .game-visual::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background:
                repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,240,255,0.03) 2px, rgba(0,240,255,0.03) 4px);
        }

        .game-title-big {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 3rem;
            color: var(--neon-blue);
            text-transform: uppercase;
            text-shadow: 0 0 40px rgba(0, 240, 255, 0.5);
            position: relative;
            z-index: 1;
            text-align: center;
            line-height: 1.2;
        }

        .game-info {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .game-info h3 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff;
            margin-bottom: 1rem;
        }

        .game-info p {
            color: #aaa;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .game-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .game-tag {
            background: rgba(0, 240, 255, 0.08);
            border: 1px solid rgba(0, 240, 255, 0.15);
            border-radius: 50px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            color: var(--neon-blue);
            font-weight: 500;
        }

        /* Achievements */
        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .achievement-card {
            background: var(--dark-card);
            border: 1px solid rgba(0, 240, 255, 0.08);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .achievement-card:hover {
            border-color: rgba(255, 215, 0, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .achievement-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .achievement-card h4 {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .achievement-card p {
            color: #888;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Social links section */
        .social-section {
            background: linear-gradient(180deg, transparent, rgba(0, 240, 255, 0.03), transparent);
        }

        .social-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .social-card {
            background: var(--dark-card);
            border: 1px solid rgba(0, 240, 255, 0.08);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.4s ease;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }

        .social-card::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.03), transparent);
            transition: left 0.5s ease;
        }

        .social-card:hover::before { left: 100%; }

        .social-card.instagram:hover {
            border-color: rgba(225, 48, 108, 0.4);
            box-shadow: 0 20px 50px rgba(225, 48, 108, 0.15);
            transform: translateY(-8px);
        }

        .social-card.tiktok:hover {
            border-color: rgba(0, 242, 234, 0.4);
            box-shadow: 0 20px 50px rgba(0, 242, 234, 0.15);
            transform: translateY(-8px);
        }

        .social-card.discord:hover {
            border-color: rgba(88, 101, 242, 0.4);
            box-shadow: 0 20px 50px rgba(88, 101, 242, 0.15);
            transform: translateY(-8px);
        }

        .social-icon {
            width: 60px; height: 60px;
            margin: 0 auto 1.5rem;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-icon svg { width: 32px; height: 32px; }

        .social-card.instagram .social-icon {
            background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }

        .social-card.tiktok .social-icon {
            background: linear-gradient(135deg, #00f2ea, #ff0050);
        }

        .social-card.discord .social-icon {
            background: #5865f2;
        }

        .social-card h4 {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 1.3rem;
            color: #fff;
            margin-bottom: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .social-card .handle {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .social-card .social-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: gap 0.3s ease;
        }

        .social-card.instagram .social-cta { color: #e1306c; }
        .social-card.tiktok .social-cta { color: #00f2ea; }
        .social-card.discord .social-cta { color: #5865f2; }

        .social-card:hover .social-cta { gap: 0.8rem; }

        /* Quote section */
        .quote-section {
            text-align: center;
            padding: 5rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        .quote-mark {
            font-size: 4rem;
            color: var(--neon-blue);
            opacity: 0.3;
            font-family: Georgia, serif;
            line-height: 1;
        }

        .quote-text {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 500;
            font-size: 1.8rem;
            color: #ddd;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.5;
            font-style: italic;
        }

        .quote-author {
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            color: var(--neon-blue);
            margin-top: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        /* Footer */
        .footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid rgba(0, 240, 255, 0.08);
            padding: 3rem 1.5rem;
            text-align: center;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .footer-logo {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--neon-blue);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .footer-text {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .footer-socials {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .footer-socials a {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(0, 240, 255, 0.05);
            border: 1px solid rgba(0, 240, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-socials a:hover {
            border-color: var(--neon-blue);
            color: var(--neon-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 240, 255, 0.15);
        }

        .footer-socials a svg { width: 18px; height: 18px; }

        .footer-copy {
            color: #444;
            font-size: 0.8rem;
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .mobile-toggle { display: block; }

            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 70px; left: 0; right: 0;
                background: rgba(10, 10, 15, 0.98);
                padding: 1.5rem;
                border-bottom: 1px solid rgba(0, 240, 255, 0.1);
                gap: 1rem;
            }

            .about-grid { grid-template-columns: 1fr; }
            .about-image { max-height: 300px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .game-card { grid-template-columns: 1fr; }
            .game-visual { min-height: 200px; }
            .achievements-grid { grid-template-columns: 1fr; }
            .social-grid { grid-template-columns: 1fr; }
            .info-list { grid-template-columns: 1fr; }
            .hero { padding-top: 80px; }

            .hero h1 { font-size: 2.5rem; }
            .quote-text { font-size: 1.3rem; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .hero-cta { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <!-- Background effects -->
    <div class="bg-grid"></div>
    <div class="particles" id="particles"></div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-inner">
            <a href="#" class="nav-logo">ONIC Olu</a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#stats">Stats</a></li>
                <li><a href="#game">Game</a></li>
                <li><a href="#achievements">Achievements</a></li>
                <li><a href="#connect">Connect</a></li>
            </ul>
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="hero-content">
            <div class="team-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                ONIC Esports
            </div>
            <div class="player-avatar">
                <div class="avatar-ring"></div>
                <div class="avatar-ring-2"></div>
                <div class="avatar-inner">OLU</div>
            </div>
            <h1>ONIC OLU</h1>
            <p class="subtitle">Pro Player &amp; Streamer</p>
            <p class="tagline">Pro Player Delta Force dari tim ONIC Esports Indonesia. Mendominasi setiap pertandingan dengan skill dan strategi yang luar biasa. Content creator & streamer yang menghibur ribuan fans setiap harinya.</p>
            <div class="hero-cta">
                <a href="#connect" class="btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4-4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    Follow Me
                </a>
                <a href="#about" class="btn-outline">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    Learn More
                </a>
            </div>
        </div>
        <div class="scroll-indicator">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="7 13 12 18 17 13"/><polyline points="7 6 12 11 17 6"/></svg>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="section-inner">
            <h2 class="section-title fade-in">Tentang <span>ONIC Olu</span></h2>
            <div class="section-line"></div>
            <p class="section-subtitle fade-in">Mengenal lebih dekat salah satu pro player terbaik Delta Force dari tim ONIC Esports.</p>

            <div class="about-grid">
                <div class="about-image fade-in">
                    <div class="about-image-content">
                        <div class="about-image-icon">🎮</div>
                        <div class="about-image-text">ONIC<br>OLU</div>
                    </div>
                </div>
                <div class="about-text fade-in">
                    <h3>Pro Player &amp; Content Creator</h3>
                    <p>ONIC Olu adalah seorang pro player dan streamer berbakat yang berkompetisi di game Delta Force sebagai bagian dari tim ONIC Esports, salah satu organisasi esports terbesar di Indonesia. Dengan dedikasi tinggi dan jam terbang yang luar biasa, Olu terus mengasah kemampuannya untuk menjadi yang terbaik di kancah kompetitif Delta Force.</p>
                    <p>Selain berkompetisi di turnamen profesional, Olu juga aktif sebagai content creator dan streamer yang menghibur para penggemar dengan gameplay, tips & trik, serta interaksi yang seru di berbagai platform media sosial.</p>

                    <div class="info-list">
                        <div class="info-card">
                            <span class="label">Nama In-Game</span>
                            <span class="value">ONIC Olu</span>
                        </div>
                        <div class="info-card">
                            <span class="label">Tim</span>
                            <span class="value">ONIC Esports</span>
                        </div>
                        <div class="info-card">
                            <span class="label">Game</span>
                            <span class="value">Delta Force</span>
                        </div>
                        <div class="info-card">
                            <span class="label">Role</span>
                            <span class="value">Pro Player / Streamer</span>
                        </div>
                        <div class="info-card">
                            <span class="label">Region</span>
                            <span class="value">Indonesia</span>
                        </div>
                        <div class="info-card">
                            <span class="label">Platform</span>
                            <span class="value">PC</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section" id="stats" style="background: linear-gradient(180deg, transparent, rgba(176, 38, 255, 0.03), transparent);">
        <div class="section-inner">
            <h2 class="section-title fade-in">Player <span>Stats</span></h2>
            <div class="section-line"></div>
            <p class="section-subtitle fade-in">Statistik dan pencapaian dalam perjalanan karir esports.</p>

            <div class="stats-grid">
                <div class="stat-card fade-in">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-value" data-count="500">0</div>
                    <div class="stat-label">Matches Played</div>
                </div>
                <div class="stat-card fade-in">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-value" data-count="50">0</div>
                    <div class="stat-label">Tournament Wins</div>
                </div>
                <div class="stat-card fade-in">
                    <div class="stat-icon">⚡</div>
                    <div class="stat-value" data-count="10000">0</div>
                    <div class="stat-label">Total Kills</div>
                </div>
                <div class="stat-card fade-in">
                    <div class="stat-icon">📺</div>
                    <div class="stat-value" data-count="1000">0</div>
                    <div class="stat-label">Hours Streamed</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Game Section -->
    <section class="section" id="game">
        <div class="section-inner">
            <h2 class="section-title fade-in">Main <span>Game</span></h2>
            <div class="section-line"></div>
            <p class="section-subtitle fade-in">Game utama yang dimainkan secara kompetitif.</p>

            <div class="game-card fade-in">
                <div class="game-visual">
                    <div class="game-title-big">DELTA<br>FORCE</div>
                </div>
                <div class="game-info">
                    <h3>Delta Force</h3>
                    <p>Delta Force adalah game tactical shooter terbaru yang menguji kemampuan pemain dalam strategi, kerja tim, dan skill individu. Sebagai pro player, ONIC Olu menguasai setiap aspek permainan dari gunplay yang presisi hingga strategi tingkat tinggi dalam setiap pertandingan kompetitif.</p>
                    <p>Bermain di bawah naungan ONIC Esports, Olu bersaing di level tertinggi kompetisi Delta Force di Indonesia dan Asia Tenggara.</p>
                    <div class="game-tags">
                        <span class="game-tag">Tactical Shooter</span>
                        <span class="game-tag">FPS</span>
                        <span class="game-tag">Competitive</span>
                        <span class="game-tag">Team-Based</span>
                        <span class="game-tag">Esports</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements Section -->
    <section class="section" id="achievements" style="background: linear-gradient(180deg, transparent, rgba(255, 215, 0, 0.02), transparent);">
        <div class="section-inner">
            <h2 class="section-title fade-in">Career <span>Highlights</span></h2>
            <div class="section-line"></div>
            <p class="section-subtitle fade-in">Pencapaian dan momen penting dalam karir esports.</p>

            <div class="achievements-grid">
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">🏅</div>
                    <h4>ONIC Esports Member</h4>
                    <p>Bergabung dengan salah satu organisasi esports terbesar di Indonesia sebagai pro player Delta Force.</p>
                </div>
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">🎖️</div>
                    <h4>Competitive Excellence</h4>
                    <p>Konsisten menunjukkan performa luar biasa di berbagai turnamen kompetitif Delta Force.</p>
                </div>
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">🌟</div>
                    <h4>Rising Star</h4>
                    <p>Diakui sebagai salah satu talenta muda yang berkembang pesat di skena Delta Force Indonesia.</p>
                </div>
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">📱</div>
                    <h4>Content Creator</h4>
                    <p>Aktif membagikan konten gaming berkualitas di TikTok dan Instagram untuk para penggemar.</p>
                </div>
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">🤝</div>
                    <h4>Community Builder</h4>
                    <p>Membangun komunitas gaming yang aktif dan supportif melalui platform Discord.</p>
                </div>
                <div class="achievement-card fade-in">
                    <div class="achievement-icon">🔥</div>
                    <h4>Stream Highlights</h4>
                    <p>Menghibur ribuan penonton dengan streaming gameplay Delta Force yang intens dan seru.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Social/Connect Section -->
    <section class="section social-section" id="connect">
        <div class="section-inner">
            <h2 class="section-title fade-in">Connect <span>With Me</span></h2>
            <div class="section-line"></div>
            <p class="section-subtitle fade-in">Follow dan ikuti ONIC Olu di berbagai platform media sosial.</p>

            <div class="social-grid">
                <a href="https://www.instagram.com/itzzzolu?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="social-card instagram fade-in">
                    <div class="social-icon">
                        <svg viewBox="0 0 24 24" fill="white">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                        </svg>
                    </div>
                    <h4>Instagram</h4>
                    <p class="handle">@itzzzolu</p>
                    <span class="social-cta">Follow Now <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
                </a>

                <a href="https://www.tiktok.com/@itzzzolu?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" class="social-card tiktok fade-in">
                    <div class="social-icon">
                        <svg viewBox="0 0 24 24" fill="white">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.48 6.3 6.3 0 001.86-4.48V8.73a8.26 8.26 0 004.84 1.56v-3.4a4.85 4.85 0 01-1.12-.2z"/>
                        </svg>
                    </div>
                    <h4>TikTok</h4>
                    <p class="handle">@itzzzolu</p>
                    <span class="social-cta">Follow Now <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
                </a>

                <a href="https://tr.ee/TSvPqKQXpU" target="_blank" rel="noopener noreferrer" class="social-card discord fade-in">
                    <div class="social-icon">
                        <svg viewBox="0 0 24 24" fill="white">
                            <path d="M20.317 4.37a19.791 19.791 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128 10.2 10.2 0 00.372-.292.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.098.246.198.373.292a.077.077 0 01-.006.127 12.299 12.299 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.839 19.839 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/>
                        </svg>
                    </div>
                    <h4>Discord</h4>
                    <p class="handle">Join Community</p>
                    <span class="social-cta">Join Now <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
                </a>
            </div>
        </div>
    </section>

    <!-- Quote Section -->
    <div class="quote-section fade-in">
        <div class="quote-mark">"</div>
        <p class="quote-text">Setiap pertandingan adalah kesempatan untuk membuktikan bahwa kerja keras dan dedikasi selalu membuahkan hasil. Game on!</p>
        <p class="quote-author">— ONIC Olu</p>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-logo">ONIC OLU</div>
            <p class="footer-text">Pro Player Delta Force &bull; ONIC Esports Indonesia</p>
            <div class="footer-socials">
                <a href="https://www.instagram.com/itzzzolu?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="https://www.tiktok.com/@itzzzolu?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05A6.34 6.34 0 003.15 15.2a6.34 6.34 0 0010.86 4.48 6.3 6.3 0 001.86-4.48V8.73a8.26 8.26 0 004.84 1.56v-3.4a4.85 4.85 0 01-1.12-.2z"/></svg>
                </a>
                <a href="https://tr.ee/TSvPqKQXpU" target="_blank" rel="noopener noreferrer" aria-label="Discord">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.791 19.791 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128 10.2 10.2 0 00.372-.292.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.098.246.198.373.292a.077.077 0 01-.006.127 12.299 12.299 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.839 19.839 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                </a>
            </div>
            <p class="footer-copy">&copy; 2025 ONIC Olu. All rights reserved. Powered by ONIC Esports.</p>
        </div>
    </footer>

    <script>
        // Particles
        (function() {
            const container = document.getElementById('particles');
            for (let i = 0; i < 30; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDuration = (Math.random() * 8 + 6) + 's';
                p.style.animationDelay = (Math.random() * 10) + 's';
                p.style.width = p.style.height = (Math.random() * 3 + 1) + 'px';
                const colors = ['var(--neon-blue)', 'var(--neon-purple)', 'var(--neon-pink)'];
                p.style.background = colors[Math.floor(Math.random() * colors.length)];
                container.appendChild(p);
            }
        })();

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Mobile menu toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
        });

        // Close mobile menu on link click
        document.querySelectorAll('.nav-links a').forEach(function(link) {
            link.addEventListener('click', function() {
                document.getElementById('navLinks').classList.remove('active');
            });
        });

        // Active nav link on scroll
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', function() {
            const scrollY = window.scrollY + 100;
            sections.forEach(function(section) {
                const top = section.offsetTop;
                const height = section.offsetHeight;
                const id = section.getAttribute('id');
                const link = document.querySelector('.nav-links a[href="#' + id + '"]');
                if (link) {
                    if (scrollY >= top && scrollY < top + height) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                }
            });
        });

        // Fade-in on scroll
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.fade-in').forEach(function(el) {
            observer.observe(el);
        });

        // Counter animation
        function animateCounters() {
            document.querySelectorAll('[data-count]').forEach(function(counter) {
                if (counter.dataset.animated) return;
                const target = parseInt(counter.dataset.count);
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                function update() {
                    current += step;
                    if (current >= target) {
                        counter.textContent = target >= 1000 ? (target / 1000).toFixed(0) + 'K+' : target + '+';
                        counter.dataset.animated = 'true';
                        return;
                    }
                    counter.textContent = Math.floor(current) >= 1000 ? Math.floor(current / 1000) + 'K+' : Math.floor(current) + '+';
                    requestAnimationFrame(update);
                }

                update();
            });
        }

        const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounters();
                }
            });
        }, { threshold: 0.3 });

        const statsSection = document.getElementById('stats');
        if (statsSection) statsObserver.observe(statsSection);
    </script>
</body>
</html>
