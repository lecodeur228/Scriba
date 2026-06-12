<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scriba - Générateur de Posts IA</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS: High-End Custom Vanilla Design System -->
    <style>
        :root {
            --bg-color: #070913;
            --card-bg: rgba(18, 22, 40, 0.45);
            --card-border: rgba(255, 255, 255, 0.07);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --primary: #3b82f6;
            --primary-glow: rgba(59, 130, 246, 0.3);
            --accent-linkedin: #0a66c2;
            --accent-tiktok: #fe2c55;
            --accent-tiktok-cyan: #25f4ee;
            --success: #10b981;
            --radius-lg: 18px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-col: column;
            justify-content: flex-start;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Glowing Background Orbs */
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(150px);
            z-index: 0;
            pointer-events: none;
            opacity: 0.6;
        }

        .orb-linkedin {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(10, 102, 194, 0.25) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: -100px;
            animation: float-orb 12s infinite alternate ease-in-out;
        }

        .orb-tiktok {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(254, 44, 85, 0.18) 0%, rgba(0,0,0,0) 70%);
            bottom: -100px;
            right: -100px;
            animation: float-orb-reverse 15s infinite alternate ease-in-out;
        }

        @keyframes float-orb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 40px) scale(1.1); }
        }

        @keyframes float-orb-reverse {
            0% { transform: translate(0, 0) scale(1.1); }
            100% { transform: translate(-40px, -60px) scale(0.9); }
        }

        .app-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
            z-index: 1;
            position: relative;
        }

        /* Header Styles */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent-linkedin) 0%, var(--accent-tiktok) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .brand-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-title p {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .api-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.04);
            padding: 0.5rem 0.85rem;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--success);
            box-shadow: 0 0 8px var(--success);
        }

        .status-dot.warning {
            background-color: #f59e0b;
            box-shadow: 0 0 8px #f59e0b;
        }

        /* Workspace Grid Layout */
        .workspace {
            display: grid;
            grid-template-columns: 1.1fr 1.4fr;
            gap: 2rem;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace {
                grid-template-columns: 1fr;
            }
        }

        /* Card panels */
        .panel {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-lg);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Visual Platform Selection Grid */
        .platform-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .platform-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            transition: var(--transition);
            position: relative;
        }

        .platform-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .platform-card.active[data-platform="linkedin"] {
            border-color: var(--accent-linkedin);
            background: rgba(10, 102, 194, 0.08);
            box-shadow: 0 0 15px rgba(10, 102, 194, 0.2);
        }

        .platform-card.active[data-platform="tiktok"] {
            border-color: var(--accent-tiktok);
            background: rgba(254, 44, 85, 0.08);
            box-shadow: 0 0 15px rgba(254, 44, 85, 0.2);
        }

        .platform-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.04);
        }

        .platform-card.active[data-platform="linkedin"] .platform-icon {
            background: var(--accent-linkedin);
            color: white;
        }

        .platform-card.active[data-platform="tiktok"] .platform-icon {
            background: var(--accent-tiktok);
            color: white;
            box-shadow: 2px 2px 0 var(--accent-tiktok-cyan);
        }

        .platform-card span {
            font-weight: 600;
            font-size: 0.95rem;
        }

        /* Subject Input area */
        .input-wrapper {
            position: relative;
        }

        .input-textarea {
            width: 100%;
            height: 120px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius-md);
            padding: 1rem;
            color: var(--text-primary);
            font-size: 0.95rem;
            resize: none;
            transition: var(--transition);
            line-height: 1.5;
        }

        .input-textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .char-counter {
            position: absolute;
            bottom: 0.75rem;
            right: 0.75rem;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Segmented buttons for tone */
        .tone-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: rgba(0, 0, 0, 0.2);
            padding: 0.25rem;
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .tone-btn {
            background: transparent;
            border: none;
            padding: 0.75rem 0.5rem;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.85rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
        }

        .tone-btn:hover {
            color: var(--text-primary);
        }

        .tone-btn.active {
            background: rgba(255, 255, 255, 0.07);
            color: var(--text-primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* Accordion Advanced options */
        .accordion {
            margin-top: 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.04);
            background: rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .accordion-header {
            padding: 1rem 1.25rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
            font-size: 0.875rem;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .accordion-header:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.02);
        }

        .accordion-icon {
            width: 16px;
            height: 16px;
            transition: transform 0.3s;
        }

        .accordion.open .accordion-icon {
            transform: rotate(180deg);
        }

        .accordion-content {
            padding: 0 1.25rem;
            height: 0;
            overflow: hidden;
            transition: height 0.3s ease-out, padding 0.3s ease-out;
        }

        .accordion.open .accordion-content {
            padding: 1.25rem;
            height: auto;
        }

        .select-input {
            width: 100%;
            background: rgba(18, 22, 40, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            padding: 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            outline: none;
        }

        .slider-group {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .slider {
            flex-grow: 1;
            height: 5px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            outline: none;
            -webkit-appearance: none;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--primary);
            cursor: pointer;
            box-shadow: 0 0 10px var(--primary-glow);
            transition: var(--transition);
        }

        .slider-value {
            font-family: monospace;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.05);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            min-width: 32px;
            text-align: center;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            border-radius: var(--radius-md);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: var(--transition);
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.25);
            margin-top: 1.5rem;
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(59, 130, 246, 0.4);
            filter: brightness(1.1);
        }

        .btn-submit:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-muted);
            cursor: not-allowed;
            box-shadow: none;
        }

        /* RIGHT PANEL: RESULTS & PREVIEWS */
        .results-panel {
            min-height: 560px;
            display: flex;
            flex-direction: column;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            text-align: center;
            padding: 3rem;
            color: var(--text-secondary);
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        /* Results Display Grid */
        .results-container {
            display: none;
            flex-direction: column;
            gap: 2rem;
            animation: fadeIn 0.4s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Toggle tabs for outputs */
        .tab-headers {
            display: flex;
            gap: 0.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            padding-bottom: 0.5rem;
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            padding: 0.5rem 1rem;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            position: relative;
            transition: var(--transition);
        }

        .tab-btn:hover {
            color: var(--text-primary);
        }

        .tab-btn.active {
            color: var(--text-primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }

        .tab-content {
            display: none;
            padding-top: 1rem;
        }

        .tab-content.active {
            display: block;
        }

        /* Post Text Output wrapper */
        .output-card {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            position: relative;
            margin-top: 0.5rem;
        }

        .output-text {
            font-size: 0.95rem;
            line-height: 1.6;
            white-space: pre-wrap;
            color: var(--text-primary);
        }

        .copy-overlay-btn {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .copy-overlay-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text-primary);
            transform: scale(1.05);
        }

        .copy-overlay-btn:active {
            transform: scale(0.95);
        }

        /* Hashtag pills */
        .hashtag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .hashtag-pill {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            padding: 0.35rem 0.75rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Variants grid */
        .variants-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .variant-box h4 {
            font-size: 0.85rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        /* FEED MOCKUPS (The visual highlight) */
        .mockup-wrapper {
            margin-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 1.5rem;
        }

        .mockup-title {
            font-size: 0.85rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Simulated LinkedIn Card */
        .linkedin-mockup {
            background: #1d2226; /* LinkedIn Dark Mode background */
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1.25rem;
            color: #e9e9e9;
            font-size: 0.9rem;
            max-width: 550px;
            margin: 0 auto;
        }

        .li-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.85rem;
        }

        .li-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #3b82f6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 1.1rem;
        }

        .li-user-details h4 {
            font-weight: 600;
            color: white;
            font-size: 0.925rem;
            margin-bottom: 1px;
        }

        .li-user-details p {
            font-size: 0.75rem;
            color: #aaa;
        }

        .li-user-details span {
            font-size: 0.725rem;
            color: #888;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .li-content {
            line-height: 1.5;
            white-space: pre-line;
        }

        .li-see-more {
            color: #70b5f9;
            cursor: pointer;
            font-weight: 600;
            border: none;
            background: transparent;
            font-size: 0.875rem;
            margin-left: 0.25rem;
        }

        .li-actions {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #2f3437;
            margin-top: 1rem;
            padding-top: 0.5rem;
            color: #b2b2b2;
            font-size: 0.8rem;
        }

        .li-action-btn {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            padding: 0.4rem 0.5rem;
            border-radius: 4px;
            transition: var(--transition);
        }

        .li-action-btn:hover {
            background: rgba(255,255,255,0.05);
            color: white;
        }

        /* Simulated TikTok Device View */
        .tiktok-mockup {
            background: #010101; /* TikTok vertical simulator dark theme */
            width: 320px;
            height: 520px;
            border-radius: 36px;
            border: 8px solid #222;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        /* TikTok Simulated Video Overlay Graphic */
        .tiktok-video-sim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.2) 50%, rgba(0,0,0,0.85) 90%), 
                        linear-gradient(135deg, rgba(254,44,85,0.3) 0%, rgba(37,244,238,0.3) 100%);
            z-index: 1;
        }

        .tiktok-content {
            position: relative;
            z-index: 2;
            padding: 1.25rem;
            display: grid;
            grid-template-columns: 1fr 50px;
            align-items: end;
            gap: 0.5rem;
        }

        .tiktok-text-info {
            color: white;
            font-size: 0.825rem;
        }

        .tiktok-handle {
            font-weight: 700;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .tiktok-desc {
            line-height: 1.4;
            max-height: 80px;
            overflow-y: auto;
            scrollbar-width: none;
            padding-right: 0.5rem;
        }

        .tiktok-desc::-webkit-scrollbar {
            display: none;
        }

        .tiktok-music {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.65rem;
            font-size: 0.75rem;
            color: #e5e5e5;
            white-space: nowrap;
            overflow: hidden;
        }

        .tiktok-music span {
            animation: textLoop 10s linear infinite;
        }

        @keyframes textLoop {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .tiktok-right-bar {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.25rem;
            color: white;
        }

        .tiktok-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid white;
            background: linear-gradient(45deg, var(--accent-tiktok) 0%, var(--accent-tiktok-cyan) 100%);
            position: relative;
            margin-bottom: 0.25rem;
        }

        .tiktok-avatar::after {
            content: '+';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent-tiktok);
            border-radius: 50%;
            width: 14px;
            height: 14px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .tiktok-action-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.2rem;
            font-size: 0.7rem;
            font-weight: 500;
        }

        .tiktok-action-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .tiktok-vinyl {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: radial-gradient(circle, #333 30%, #111 80%);
            border: 4px solid #222;
            animation: rotateVinyl 4s linear infinite;
        }

        @keyframes rotateVinyl {
            100% { transform: rotate(360deg); }
        }

        /* LOADING SCREEN / SKELETON */
        .skeleton-loader {
            display: none;
            flex-direction: column;
            gap: 1.5rem;
            flex-grow: 1;
            justify-content: center;
            padding: 2rem;
        }

        .skeleton-bar {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.03) 25%, rgba(255, 255, 255, 0.08) 50%, rgba(255, 255, 255, 0.03) 75%);
            background-size: 200% 100%;
            animation: loading-pulse 1.5s infinite;
            border-radius: 6px;
        }

        @keyframes loading-pulse {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Toast system */
        .toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
        }

        .toast {
            background: rgba(18, 22, 40, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--primary);
            backdrop-filter: var(--glass-blur);
            -webkit-backdrop-filter: var(--glass-blur);
            color: var(--text-primary);
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 300px;
            max-width: 400px;
            pointer-events: auto;
            animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            font-size: 0.9rem;
        }

        .toast.error {
            border-left-color: var(--accent-tiktok);
        }

        .toast.success {
            border-left-color: var(--success);
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .toast.fade-out {
            animation: fadeOut 0.3s ease-out forwards;
        }

        @keyframes fadeOut {
            to { opacity: 0; transform: translateY(-10px); }
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <div class="glow-orb orb-linkedin"></div>
    <div class="glow-orb orb-tiktok"></div>

    <div class="app-container">
        <!-- HEADER -->
        <header>
            <div class="brand">
                <div class="brand-logo">S</div>
                <div class="brand-title">
                    <h1>Scriba</h1>
                    <p>Générateur de Posts pour LinkedIn & TikTok</p>
                </div>
            </div>

            <div class="api-status">
                <div class="status-dot @if(config('rodiumai.api_key') === 'rd_sk_your_secret_key') warning @endif" id="statusDot"></div>
                <span id="statusLabel">
                    @if(config('rodiumai.api_key') === 'rd_sk_your_secret_key')
                        Config requise (.env)
                    @else
                        RodiumAI Connecté
                    @endif
                </span>
            </div>
        </header>

        <!-- MAIN WORKSPACE -->
        <div class="workspace">
            <!-- INPUT PANEL (LEFT) -->
            <div class="panel">
                <div class="section-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    Créer un nouveau post
                </div>

                <form id="generatorForm" autocomplete="off">
                    <!-- Platform select -->
                    <div class="form-group">
                        <label class="form-label">Plateforme cible</label>
                        <div class="platform-selector">
                            <div class="platform-card active" data-platform="linkedin">
                                <div class="platform-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                                </div>
                                <span>LinkedIn</span>
                            </div>
                            <div class="platform-card" data-platform="tiktok">
                                <div class="platform-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.07-2.89-.52-4.06-1.41a6.666 6.666 0 0 1-1.92-2.18c-.01.58-.02 1.17-.02 1.75 0 2.25-.07 4.5-.47 6.72-.5 2.76-2.13 5.4-4.8 6.57-2.35 1.03-5.22.95-7.5-.22a9.123 9.123 0 0 1-4.75-6.73c-.56-3.32.74-6.93 3.39-9 2.15-1.69 5.06-2.18 7.68-1.28.01.99-.02 1.98-.01 2.97-1.62-.64-3.55-.38-4.95.66-1.39 1.04-1.95 2.95-1.36 4.61.57 1.6 2.25 2.74 3.95 2.66 1.68-.07 3.16-1.28 3.52-2.92.19-1.02.15-2.07.15-3.12V.02h.01z"/></svg>
                                </div>
                                <span>TikTok</span>
                            </div>
                        </div>
                        <input type="hidden" name="platform" id="platformInput" value="linkedin">
                    </div>

                    <!-- Subject / Topic input -->
                    <div class="form-group">
                        <label class="form-label" for="subject">Sujet ou Thématique</label>
                        <div class="input-wrapper">
                            <textarea id="subject" name="subject" class="input-textarea" placeholder="De quoi doit parler votre post ? Donnez des détails, des chiffres ou des anecdotes pour un meilleur résultat..." required></textarea>
                            <div class="char-counter" id="charCounter">0 / 500</div>
                        </div>
                    </div>

                    <!-- Tone segmented picker -->
                    <div class="form-group">
                        <label class="form-label">Ton de communication</label>
                        <div class="tone-selector">
                            <button type="button" class="tone-btn active" data-tone="professionnel">Professionnel</button>
                            <button type="button" class="tone-btn" data-tone="marketing">Marketing</button>
                            <button type="button" class="tone-btn" data-tone="viral">Viral</button>
                        </div>
                        <input type="hidden" name="tone" id="toneInput" value="professionnel">
                    </div>

                    <!-- Collapsible Advanced settings accordion -->
                    <div class="accordion" id="advancedAccordion">
                        <div class="accordion-header">
                            <span>Paramètres avancés</span>
                            <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                        <div class="accordion-content">
                            <div class="form-group">
                                <label class="form-label" for="model">Modèle IA</label>
                                <select id="model" name="model" class="select-input">
                                    @foreach($models as $val => $label)
                                        <option value="{{ $val }}" @if($val === config('rodiumai.default_model')) selected @endif>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="temperature">Créativité (Temperature)</label>
                                <div class="slider-group">
                                    <input type="range" id="temperature" name="temperature" class="slider" min="0" max="1.5" step="0.1" value="0.7">
                                    <div class="slider-value" id="temperatureVal">0.7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span>Générer avec l'IA</span>
                    </button>
                </form>
            </div>

            <!-- RESULTS & PREVIEW PANEL (RIGHT) -->
            <div class="panel results-panel">
                <!-- EMPTY STATE -->
                <div class="empty-state" id="emptyState">
                    <div class="empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A5 5 0 0 0 8 8c0 1 .3 2.5 1 3.5C9.8 12.3 10 13 10 14"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                    </div>
                    <h3>Prêt à rédiger ?</h3>
                    <p>Renseignez les champs à gauche et cliquez sur "Générer" pour créer vos variations de posts.</p>
                </div>

                <!-- PULSING SKELETON LOADER -->
                <div class="skeleton-loader" id="skeletonLoader">
                    <div style="display:flex; gap: 1rem; align-items:center; margin-bottom: 1rem;">
                        <div class="skeleton-bar" style="width: 44px; height: 44px; border-radius:50%;"></div>
                        <div style="display:flex; flex-direction:column; gap:0.5rem; flex-grow:1;">
                            <div class="skeleton-bar" style="width: 40%; height: 14px;"></div>
                            <div class="skeleton-bar" style="width: 25%; height: 10px;"></div>
                        </div>
                    </div>
                    <div class="skeleton-bar" style="width: 100%; height: 20px;"></div>
                    <div class="skeleton-bar" style="width: 95%; height: 20px;"></div>
                    <div class="skeleton-bar" style="width: 80%; height: 20px;"></div>
                    <div class="skeleton-bar" style="width: 100%; height: 70px; margin-top:1rem; border-radius:8px;"></div>
                </div>

                <!-- OUTPUT RESULTS -->
                <div class="results-container" id="resultsContainer">
                    <div class="tab-headers">
                        <button type="button" class="tab-btn active" data-tab="main">Post principal</button>
                        <button type="button" class="tab-btn" data-tab="variants">Variations</button>
                        <button type="button" class="tab-btn" data-tab="hashtags">Hashtags</button>
                    </div>

                    <!-- Tab 1: Main Post -->
                    <div class="tab-content active" id="tab-main">
                        <div class="output-card">
                            <div class="output-text" id="mainPostText">Le post généré s'affichera ici.</div>
                            <button type="button" class="copy-overlay-btn" id="copyMainBtn" title="Copier le post">
                                <svg class="copy-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Tab 2: Variants -->
                    <div class="tab-content" id="tab-variants">
                        <div class="variants-grid">
                            <div class="variant-box">
                                <h4>Version Courte (Twitter / Threads / Fast Read)</h4>
                                <div class="output-card">
                                    <div class="output-text" id="shortPostText">Version courte...</div>
                                    <button type="button" class="copy-overlay-btn" id="copyShortBtn" title="Copier la version courte">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="variant-box">
                                <h4>Version Longue (Guide détaillé)</h4>
                                <div class="output-card">
                                    <div class="output-text" id="longPostText">Version longue...</div>
                                    <button type="button" class="copy-overlay-btn" id="copyLongBtn" title="Copier la version longue">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Hashtags -->
                    <div class="tab-content" id="tab-hashtags">
                        <div class="output-card">
                            <div class="hashtag-container" id="hashtagsList">
                                <!-- dynamic tags -->
                            </div>
                            <button type="button" class="copy-overlay-btn" id="copyHashBtn" title="Copier tous les hashtags">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- LIVE SOCIAL FEED PREVIEW MOCKUP -->
                    <div class="mockup-wrapper">
                        <div class="mockup-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            Aperçu du Flux en Direct
                        </div>

                        <!-- LinkedIn Live Preview -->
                        <div class="linkedin-mockup" id="linkedinMockup">
                            <div class="li-header">
                                <div class="li-avatar">IA</div>
                                <div class="li-user-details">
                                    <h4>Votre Profil Professionnel</h4>
                                    <p>Créateur de contenu intelligent & Growth Specialist</p>
                                    <span>
                                        1 h • 
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/></svg>
                                    </span>
                                </div>
                            </div>
                            <div class="li-content">
                                <span id="linkedinMockupContent">Le contenu se mettra à jour en fonction du post généré...</span>
                                <button type="button" class="li-see-more" id="liSeeMoreBtn">...voir plus</button>
                            </div>
                            <div class="li-actions">
                                <div class="li-action-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
                                    <span>J'aime</span>
                                </div>
                                <div class="li-action-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    <span>Commenter</span>
                                </div>
                                <div class="li-action-btn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                    <span>Partager</span>
                                </div>
                            </div>
                        </div>

                        <!-- TikTok Live Preview -->
                        <div class="tiktok-mockup" id="tiktokMockup" style="display: none;">
                            <div class="tiktok-video-sim"></div>
                            <div class="tiktok-content">
                                <div class="tiktok-text-info">
                                    <div class="tiktok-handle">
                                        @creation_ia
                                        <svg width="12" height="12" fill="#25f4ee" viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                    </div>
                                    <div class="tiktok-desc" id="tiktokMockupContent">
                                        Votre légende s'affichera ici, optimisée pour retenir l'attention des utilisateurs...
                                    </div>
                                    <div class="tiktok-music">
                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                                        <span>Son original - Créateur IA Scriba</span>
                                    </div>
                                </div>
                                <div class="tiktok-right-bar">
                                    <div class="tiktok-avatar"></div>
                                    <div class="tiktok-action-item">
                                        <div class="tiktok-action-icon" style="color:#fe2c55;">❤</div>
                                        <span>32.5K</span>
                                    </div>
                                    <div class="tiktok-action-item">
                                        <div class="tiktok-action-icon">💬</div>
                                        <span>584</span>
                                    </div>
                                    <div class="tiktok-action-item">
                                        <div class="tiktok-action-icon">⭐</div>
                                        <span>2.8K</span>
                                    </div>
                                    <div class="tiktok-vinyl"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION STACK -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- JAVASCRIPT: Dynamic Flow Control & Event System -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // DOM Elements
            const form = document.getElementById('generatorForm');
            const submitBtn = document.getElementById('submitBtn');
            const subjectInput = document.getElementById('subject');
            const charCounter = document.getElementById('charCounter');
            const platformInput = document.getElementById('platformInput');
            const toneInput = document.getElementById('toneInput');
            const modelInput = document.getElementById('model');
            const temperatureInput = document.getElementById('temperature');
            const temperatureVal = document.getElementById('temperatureVal');
            
            const emptyState = document.getElementById('emptyState');
            const skeletonLoader = document.getElementById('skeletonLoader');
            const resultsContainer = document.getElementById('resultsContainer');
            
            const mainPostText = document.getElementById('mainPostText');
            const shortPostText = document.getElementById('shortPostText');
            const longPostText = document.getElementById('longPostText');
            const hashtagsList = document.getElementById('hashtagsList');
            
            const linkedinMockup = document.getElementById('linkedinMockup');
            const linkedinMockupContent = document.getElementById('linkedinMockupContent');
            const liSeeMoreBtn = document.getElementById('liSeeMoreBtn');
            const tiktokMockup = document.getElementById('tiktokMockup');
            const tiktokMockupContent = document.getElementById('tiktokMockupContent');
            
            const toastContainer = document.getElementById('toastContainer');

            // Interactive character counter
            subjectInput.addEventListener('input', () => {
                const len = subjectInput.value.length;
                charCounter.textContent = `${len} / 500`;
                if(len > 450) {
                    charCounter.style.color = '#ef4444';
                } else {
                    charCounter.style.color = 'var(--text-muted)';
                }
            });

            // Platform selections switcher
            document.querySelectorAll('.platform-card').forEach(card => {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.platform-card').forEach(c => c.classList.remove('active'));
                    card.classList.add('active');
                    const plat = card.getAttribute('data-platform');
                    platformInput.value = plat;

                    // Toggle Live Preview formats
                    if(plat === 'linkedin') {
                        linkedinMockup.style.display = 'block';
                        tiktokMockup.style.display = 'none';
                    } else {
                        linkedinMockup.style.display = 'none';
                        tiktokMockup.style.display = 'flex';
                    }
                });
            });

            // Tone picker switcher
            document.querySelectorAll('.tone-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.tone-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    toneInput.value = btn.getAttribute('data-tone');
                });
            });

            // Temperature slider slider event
            temperatureInput.addEventListener('input', () => {
                temperatureVal.textContent = temperatureInput.value;
            });

            // Accordion expand/collapse
            const accordion = document.getElementById('advancedAccordion');
            const accordionHeader = accordion.querySelector('.accordion-header');
            const accordionContent = accordion.querySelector('.accordion-content');
            
            accordionHeader.addEventListener('click', () => {
                accordion.classList.toggle('open');
                if (accordion.classList.contains('open')) {
                    accordionContent.style.height = accordionContent.scrollHeight + "px";
                } else {
                    accordionContent.style.height = "0";
                }
            });

            // View tab switching
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    btn.classList.add('active');
                    const tabId = 'tab-' + btn.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Toast feedback mechanism
            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.innerHTML = `
                    <div class="toast-indicator"></div>
                    <span>${message}</span>
                `;
                toastContainer.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('fade-out');
                    toast.addEventListener('animationend', () => toast.remove());
                }, 4000);
            }

            // Copy to clipboard system
            function bindCopyAction(btnId, textGetter) {
                const btn = document.getElementById(btnId);
                btn.addEventListener('click', () => {
                    const text = textGetter();
                    if (!text || text.trim() === "") return;

                    navigator.clipboard.writeText(text).then(() => {
                        showToast('Texte copié dans le presse-papier !');
                        const originalSvg = btn.innerHTML;
                        btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="${window.getComputedStyle(btn).getPropertyValue('--success') || '#10b981'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
                        setTimeout(() => {
                            btn.innerHTML = originalSvg;
                        }, 2000);
                    }).catch(err => {
                        showToast('Impossible de copier le texte.', 'error');
                    });
                });
            }

            bindCopyAction('copyMainBtn', () => mainPostText.textContent);
            bindCopyAction('copyShortBtn', () => shortPostText.textContent);
            bindCopyAction('copyLongBtn', () => longPostText.textContent);
            bindCopyAction('copyHashBtn', () => {
                const tags = Array.from(hashtagsList.querySelectorAll('.hashtag-pill'))
                    .map(el => el.textContent)
                    .join(' ');
                return tags;
            });

            // See more toggle in LinkedIn mockup
            let isExpanded = false;
            liSeeMoreBtn.addEventListener('click', () => {
                isExpanded = !isExpanded;
                if(isExpanded) {
                    linkedinMockupContent.style.whiteSpace = 'pre-wrap';
                    liSeeMoreBtn.textContent = '...voir moins';
                } else {
                    linkedinMockupContent.style.whiteSpace = 'pre-line';
                    liSeeMoreBtn.textContent = '...voir plus';
                }
            });

            // Form Submit AJAX generate logic
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                // Show loader state
                emptyState.style.display = 'none';
                resultsContainer.style.display = 'none';
                skeletonLoader.style.display = 'flex';
                submitBtn.disabled = true;
                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = `<div class="spinner"></div> <span>Génération en cours...</span>`;

                const payload = {
                    subject: subjectInput.value,
                    platform: platformInput.value,
                    tone: toneInput.value,
                    model: modelInput.value,
                    temperature: temperatureInput.value
                };

                try {
                    const response = await fetch('{{ route("generator.generate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        const data = result.data;
                        
                        // Populate results
                        mainPostText.textContent = data.post;
                        shortPostText.textContent = data.short_variant;
                        longPostText.textContent = data.long_variant;
                        
                        // Populate hashtags
                        hashtagsList.innerHTML = '';
                        if(data.hashtags && data.hashtags.length > 0) {
                            data.hashtags.forEach(tag => {
                                const pill = document.createElement('span');
                                pill.className = 'hashtag-pill';
                                pill.textContent = tag.startsWith('#') ? tag : '#' + tag;
                                hashtagsList.appendChild(pill);
                            });
                        } else {
                            hashtagsList.innerHTML = '<span style="color:var(--text-muted)">Aucun hashtag généré</span>';
                        }

                        // Feed previews content
                        // LinkedIn
                        linkedinMockupContent.textContent = data.post;
                        
                        // TikTok
                        tiktokMockupContent.innerHTML = `${data.post.replace(/\n/g, '<br>')}<br><br>${(data.hashtags || []).map(t => t.startsWith('#') ? t : '#'+t).join(' ')}`;

                        // Reveal Container
                        skeletonLoader.style.display = 'none';
                        resultsContainer.style.display = 'flex';
                        showToast('Post généré avec succès !');

                    } else {
                        // Error returned by API validation or logic
                        skeletonLoader.style.display = 'none';
                        emptyState.style.display = 'flex';
                        showToast(result.message || 'Une erreur est survenue lors de la génération.', 'error');
                    }

                } catch (err) {
                    skeletonLoader.style.display = 'none';
                    emptyState.style.display = 'flex';
                    showToast('Erreur réseau ou serveur. Veuillez réessayer.', 'error');
                    console.error(err);
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            });
        });
    </script>
</body>
</html>
