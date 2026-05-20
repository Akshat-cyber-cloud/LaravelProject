<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cozy AI Focus Lounge — LearnBridge</title>
    
    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800;900&family=Fira+Code:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-base: #FAF4EB; /* Warm Beige */
            --bg-card: #FFFFFF;
            --border-glow: rgba(17, 24, 39, 0.08);
            --border-light: rgba(15, 23, 42, 0.08);
            --primary: #111827; /* Premium Dark */
            --primary-glow: rgba(17, 24, 39, 0.15);
            --teal: #10B981;
            --amber: #F59E0B;
            --rose: #F43F5E;
            
            --font-outfit: 'Outfit', sans-serif;
            --font-inter: 'Inter', sans-serif;
            --font-mono: 'Fira Code', monospace;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            user-select: none;
        }

        body {
            background-color: var(--bg-base);
            color: #334155;
            font-family: var(--font-inter);
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* 🌌 Atmospheric Glowing Backgrounds */
        .ambient-glow-1 {
            position: absolute;
            top: 10%;
            left: 5%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.06) 0%, rgba(0,0,0,0) 70%);
            filter: blur(80px);
            z-index: 0;
            pointer-events: none;
            animation: floatGlow 15s ease-in-out infinite alternate;
        }

        .ambient-glow-2 {
            position: absolute;
            bottom: 10%;
            right: 5%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, rgba(0,0,0,0) 70%);
            filter: blur(90px);
            z-index: 0;
            pointer-events: none;
            animation: floatGlow 20s ease-in-out infinite alternate-reverse;
        }

        @keyframes floatGlow {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.1); }
        }

        /* ═══════════════════════════════════════
             SHELL LAYOUT
        ════════════════════════════════════════ */
        .lounge-shell {
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Header Vibe */
        .lounge-header {
            height: 80px;
            background: transparent;
            border-bottom: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            flex-shrink: 0;
            margin-top: 10px;
        }

        .logo-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-mark {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3px;
            width: 32px;
            height: 32px;
        }

        @keyframes popIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            70% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .logo-mark span {
            border-radius: 4px;
            background: #FCE38A; /* Vibrant Yellow */
            box-shadow: 0 0 12px rgba(252, 227, 138, 0.2);
            animation: popIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        .logo-mark span:nth-child(1) { animation-delay: 0s; }
        .logo-mark span:nth-child(2) { animation-delay: 0.08s; }
        .logo-mark span:nth-child(3) { animation-delay: 0.16s; }
        .logo-mark span:nth-child(4) { animation-delay: 0.24s; }

        .logo-mark span:nth-child(2),
        .logo-mark span:nth-child(3) {
            background: #FFC6D9; /* Pastel pink */
            box-shadow: none;
        }

        .logo-text {
            font-family: var(--font-outfit);
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #0f172a, #334155);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .lounge-tag {
            padding: 4px 12px;
            border-radius: 100px;
            background: #111827;
            border: none;
            font-size: 0.72rem;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header-meta {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .student-capsule {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(15, 23, 42, 0.03);
            border: 1px solid var(--border-light);
            border-radius: 30px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .capsule-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--teal);
            box-shadow: 0 0 8px var(--teal);
        }

        .btn-exit {
            font-family: var(--font-outfit);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(15, 23, 42, 0.03);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-exit:hover {
            background: rgba(15, 23, 42, 0.06);
            color: #0f172a;
            border-color: rgba(15, 23, 42, 0.15);
        }

        /* 2-Column Grid Workspace */
        .lounge-workspace {
            display: grid;
            grid-template-columns: 360px 1fr;
            height: calc(100vh - 75px);
            max-height: calc(100vh - 75px);
            overflow: hidden;
            padding: 16px;
            gap: 16px;
            box-sizing: border-box;
        }

        @media (max-width: 1200px) {
            .lounge-workspace {
                grid-template-columns: 1fr;
                overflow-y: auto;
                height: auto;
                max-height: none;
            }
        }

        /* Generic Glassmorphic Card base */
        .lounge-card {
            background: var(--bg-card);
            border: none;
            border-radius: 28px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            position: relative;
            min-height: 0;
        }

        /* ═══════════════════════════════════════
             COLUMN 1: COZY POMODORO & AMBIENCE
        ════════════════════════════════════════ */
        .column-left {
            display: flex;
            flex-direction: column;
            gap: 16px;
            height: 100%;
            min-height: 0;
        }

        /* Circular Timer Station */
        .timer-station {
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .timer-card {
            background: #111827;
            color: #FFFFFF;
        }

        .timer-header {
            font-family: var(--font-outfit);
            font-weight: 750;
            font-size: 0.9rem;
            color: #9CA3AF;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .timer-circle-wrap {
            position: relative;
            width: 140px;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .timer-svg {
            transform: rotate(-90deg);
            width: 140px;
            height: 140px;
        }

        .timer-track {
            fill: none;
            stroke: rgba(255, 255, 255, 0.1);
            stroke-width: 6px;
        }

        .timer-fill {
            fill: none;
            stroke: #FCE38A;
            stroke-width: 6px;
            stroke-linecap: round;
            stroke-dasharray: 377; /* 2 * PI * r (r=60) -> ~377 */
            stroke-dashoffset: 0;
            transition: stroke-dashoffset 1s linear;
        }

        .timer-digits {
            position: absolute;
            font-family: var(--font-outfit);
            font-weight: 850;
            font-size: 1.8rem;
            color: #FFFFFF;
            letter-spacing: -0.5px;
            text-shadow: none;
        }

        .timer-controls {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }

        .btn-timer-action {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-timer-action:hover {
            background: #FCE38A;
            color: #111827;
            transform: scale(1.05);
        }

        .timer-presets {
            display: flex;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            padding: 4px;
            border-radius: 12px;
            border: none;
        }

        .preset-btn {
            font-family: var(--font-outfit);
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #9CA3AF;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .preset-btn.active {
            background: #FCE38A;
            color: #111827;
        }

        /* Cozy Noise Station */
        .ambience-station {
            flex-grow: 1;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-height: 0;
            overflow-y: auto;
        }

        .ambience-title {
            font-family: var(--font-outfit);
            font-weight: 750;
            font-size: 0.9rem;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ambience-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .ambience-btn {
            background: rgba(15, 23, 42, 0.02);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 10px 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .ambience-btn:hover {
            background: rgba(15, 23, 42, 0.04);
            border-color: rgba(15, 23, 42, 0.12);
        }

        .ambience-btn.active {
            background: rgba(20, 184, 166, 0.08);
            border-color: rgba(20, 184, 166, 0.3);
            color: #0d9488;
        }

        .ambience-icon {
            font-size: 1.2rem;
        }

        .ambience-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
        }

        .ambience-btn.active .ambience-label {
            color: #0d9488;
        }

        /* Animated Audio Spectrum equalizer visualizer */
        .audio-spectrum {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 3px;
            height: 24px;
            margin-top: 10px;
            opacity: 0.4;
            transition: opacity 0.3s;
        }

        .audio-spectrum.active {
            opacity: 1;
        }

        .spectrum-bar {
            width: 3px;
            background-color: var(--teal);
            height: 4px;
            border-radius: 1px;
        }

        .audio-spectrum.active .spectrum-bar {
            animation: bounceBar 0.8s ease-in-out infinite alternate;
        }

        .spectrum-bar:nth-child(2) { animation-delay: 0.1s; }
        .spectrum-bar:nth-child(3) { animation-delay: 0.25s; }
        .spectrum-bar:nth-child(4) { animation-delay: 0.05s; }
        .spectrum-bar:nth-child(5) { animation-delay: 0.3s; }
        .spectrum-bar:nth-child(6) { animation-delay: 0.15s; }
        .spectrum-bar:nth-child(7) { animation-delay: 0.4s; }

        @keyframes bounceBar {
            0% { height: 4px; }
            100% { height: 24px; }
        }

        /* ═══════════════════════════════════════
             COLUMN 2: AI TUTOR CHAT LOUNGE
        ════════════════════════════════════════ */
        .column-center {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .chat-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-light);
            background: rgba(15, 23, 42, 0.01);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .coach-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .coach-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .coach-identity {
            display: flex;
            flex-direction: column;
        }

        .coach-name {
            font-family: var(--font-outfit);
            font-weight: 800;
            font-size: 1.05rem;
            color: #0f172a;
        }

        .coach-status {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 550;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .coach-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--teal);
            animation: pulseState 2s infinite;
        }

        @keyframes pulseState {
            0% { opacity: 0.4; }
            50% { opacity: 1; }
            100% { opacity: 0.4; }
        }

        /* Chat History Messages Scrollable Container */
        .chat-scroller {
            flex-grow: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .chat-scroller::-webkit-scrollbar {
            width: 6px;
        }
        .chat-scroller::-webkit-scrollbar-track {
            background: transparent;
        }
        .chat-scroller::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.08);
            border-radius: 3px;
        }

        .chat-bubble {
            max-width: 80%;
            display: flex;
            flex-direction: column;
            gap: 6px;
            animation: slideInBubble 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(10px);
        }

        @keyframes slideInBubble {
            to { opacity: 1; transform: translateY(0); }
        }

        .chat-bubble.assistant {
            align-self: flex-start;
        }

        .chat-bubble.user {
            align-self: flex-end;
        }

        .bubble-sender {
            font-family: var(--font-outfit);
            font-size: 0.7rem;
            font-weight: 750;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: 12px;
        }

        .chat-bubble.user .bubble-sender {
            align-self: flex-end;
            margin-right: 12px;
        }

        .bubble-content {
            padding: 14px 18px;
            font-size: 0.88rem;
            line-height: 1.5;
            border-radius: 16px;
        }

        .chat-bubble.assistant .bubble-content {
            background: #FFFFFF;
            border: none;
            color: #1e293b;
            border-top-left-radius: 4px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        }

        .chat-bubble.user .bubble-content {
            background: var(--primary);
            color: #FFFFFF;
            border-top-right-radius: 4px;
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.2);
        }

        /* Styles inside assistants bubble markdown content */
        .bubble-content p {
            margin-bottom: 8px;
        }
        .bubble-content p:last-child {
            margin-bottom: 0;
        }
        .bubble-content ul {
            margin-left: 18px;
            margin-bottom: 8px;
        }
        .bubble-content li {
            margin-bottom: 4px;
        }
        .bubble-content code {
            font-family: var(--font-mono);
            background: rgba(15, 23, 42, 0.05);
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.78rem;
            color: #1e40af;
        }

        /* 💬 Typing indicator wave */
        .typing-indicator {
            align-self: flex-start;
            background: rgba(15, 23, 42, 0.02);
            border: 1px solid var(--border-light);
            padding: 12px 18px;
            border-radius: 16px;
            border-top-left-radius: 4px;
            display: none;
            align-items: center;
            gap: 4px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background-color: #94a3b8;
            border-radius: 50%;
            animation: bounceDot 0.8s infinite alternate;
        }

        .typing-dot:nth-child(2) { animation-delay: 0.15s; }
        .typing-dot:nth-child(3) { animation-delay: 0.3s; }

        @keyframes bounceDot {
            0% { transform: translateY(0); opacity: 0.4; }
            100% { transform: translateY(-5px); opacity: 1; }
        }

        /* Input Form Block */
        .chat-footer {
            padding: 20px 24px;
            border-top: 1px solid var(--border-light);
            background: rgba(15, 23, 42, 0.015);
        }

        .chat-form {
            display: flex;
            gap: 12px;
            position: relative;
        }

        .chat-input {
            flex-grow: 1;
            height: 52px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 100px;
            padding: 0 24px;
            color: #0f172a;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .chat-input:focus {
            border-color: var(--primary);
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.05);
        }

        .btn-send {
            height: 52px;
            padding: 0 24px;
            background: var(--primary);
            border: none;
            border-radius: 100px;
            color: white;
            cursor: pointer;
            font-family: var(--font-outfit);
            font-weight: 750;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.2);
        }

        .btn-send:hover {
            background: #1F2937;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(17, 24, 39, 0.25);
        }

        /* ═══════════════════════════════════════
             COLUMN 3: AI MARGIN NOTEPAD
        ════════════════════════════════════════ */
        .column-right {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .notepad-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notepad-title {
            font-family: var(--font-outfit);
            font-weight: 800;
            font-size: 1.05rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .notepad-badge {
            background: var(--primary);
            color: #0f172a;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .btn-clear-notes {
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.2s;
        }

        .btn-clear-notes:hover {
            color: var(--rose);
        }

        /* Notepad container paper */
        .notepad-content {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            position: relative;
        }

        .notepad-content::-webkit-scrollbar {
            width: 4px;
        }
        .notepad-content::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.06);
            border-radius: 2px;
        }

        /* Empty state sheet */
        .notepad-empty {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px;
            text-align: center;
            color: #64748b;
            gap: 12px;
        }

        .empty-icon {
            font-size: 2.5rem;
            opacity: 0.35;
        }

        .empty-text {
            font-size: 0.8rem;
            font-weight: 600;
            line-height: 1.4;
        }

        /* Snippet Margin cards */
        .note-card {
            background: rgba(15, 23, 42, 0.015);
            border: 1px solid rgba(15, 23, 42, 0.04);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            animation: noteSlide 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes noteSlide {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .note-card.formula {
            border-left-color: var(--amber);
            background: rgba(245, 158, 11, 0.02);
        }

        .note-card.code {
            border-left-color: var(--teal);
            background: rgba(20, 184, 166, 0.02);
        }

        .note-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .note-card-title {
            font-family: var(--font-outfit);
            font-weight: 750;
            font-size: 0.82rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .note-card-type-tag {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 1px 6px;
            border-radius: 4px;
        }

        .note-card.formula .note-card-type-tag {
            background: rgba(245, 158, 11, 0.1);
            color: var(--amber);
        }
        .note-card.code .note-card-type-tag {
            background: rgba(20, 184, 166, 0.1);
            color: var(--teal);
        }
        .note-card.note .note-card-type-tag {
            background: rgba(99, 102, 241, 0.1);
            color: #4f46e5;
        }

        .note-card-body {
            font-size: 0.78rem;
            color: #334155;
            line-height: 1.4;
            white-space: pre-wrap;
        }

        .note-card.code .note-card-body {
            font-family: var(--font-mono);
            background: #f8fafc;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid rgba(15,23,42,0.06);
            color: #1e40af;
            overflow-x: auto;
        }

        .note-card-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-note-action {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 6px;
            padding: 4px 10px;
            color: #64748b;
            font-size: 0.65rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-note-action:hover {
            background: rgba(255,255,255,0.05);
            color: #0f172a;
            border-color: rgba(255,255,255,0.12);
        }

        /* ☕ Pomodoro stats bar */
        .lounge-stats-bar {
            padding: 14px 20px;
            border-top: 1px solid var(--border-light);
            background: rgba(255,255,255,0.01);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Atmospheric Glowing backdrops -->
    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <div class="lounge-shell">
        
        <!-- ═══════════════════════════════════════
             HEADER VIBE
        ════════════════════════════════════════ -->
        <header class="lounge-header">
            <div class="logo-group">
                <div class="logo-mark">
                    <span></span><span></span>
                    <span></span><span></span>
                </div>
                <div class="logo-text">LearnBridge</div>
                <span class="lounge-tag">Focus Lounge</span>
            </div>
            
            <div class="header-meta">
                <div class="student-capsule">
                    <div class="capsule-dot"></div>
                    <span>{{ $user->name }}</span>
                    <span style="color: #64748b; font-size: 0.72rem; padding-left: 4px;">({{ $learningStyle }} Style)</span>
                </div>
                
                <a href="{{ route('dashboard') }}" class="btn-exit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                    Dashboard
                </a>
            </div>
        </header>

        <!-- ═══════════════════════════════════════
             3-COLUMN MAIN WORKSPACE
        ════════════════════════════════════════ -->
        <main class="lounge-workspace">
            
            <!-- COLUMN 1: POMODORO & AMBIENCE -->
            <div class="column-left">
                
                <!-- Circular Timer card -->
                <div class="lounge-card timer-card">
                    <div class="timer-station">
                        <div class="timer-header" id="timer-status-title">Study Vibe Session</div>
                        
                        <div class="timer-circle-wrap">
                            <svg class="timer-svg" width="140" height="140" viewBox="0 0 140 140">
                                <circle class="timer-track" cx="70" cy="70" r="60"></circle>
                                <circle class="timer-fill" id="timer-ring-fill" cx="70" cy="70" r="60"></circle>
                            </svg>
                            <div class="timer-digits" id="timer-text-display">25:00</div>
                        </div>

                        <div class="timer-controls">
                            <button class="btn-timer-action" id="btn-timer-toggle" onclick="toggleTimer()" title="Play/Pause">
                                <svg id="timer-play-svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                            </button>
                            <button class="btn-timer-action" onclick="resetTimer()" title="Reset Timer">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                            </button>
                        </div>

                        <div class="timer-presets">
                            <button class="preset-btn active" id="preset-study" onclick="setTimerPreset('study')">Study (25m)</button>
                            <button class="preset-btn" id="preset-break" onclick="setTimerPreset('break')">Break (5m)</button>
                        </div>
                    </div>
                </div>

                <!-- Study Session History panel card -->
                <div class="lounge-card history-card" style="flex-grow: 1; display: flex; flex-direction: column; background: #E2D5F8;">
                    <div class="history-station" style="padding: 16px 20px; display: flex; flex-direction: column; flex-grow: 1; height: 100%;">
                        <div class="history-header-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px;">
                            <div class="history-title" style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #111827;"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><polyline points="3 3 3 8 8 8"/><line x1="12" y1="7" x2="12" y2="12"/><line x1="12" y1="12" x2="16" y2="14"/></svg>
                                    <span style="font-family: var(--font-outfit); font-weight: 800; font-size: 1.05rem; color: #111827;">Study History</span>
                                </div>
                            </div>
                            <span style="font-size: 0.72rem; color: #4b5563; line-height: 1.4; font-weight: 500;">
                                Access your past AI coaching sessions from this device.
                            </span>
                        </div>

                        <!-- New Chat button -->
                        <button onclick="startNewChatSession()" class="btn-send" style="width: 100%; margin-bottom: 14px; height: 42px; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.85rem; border-radius: 100px; background: #111827; color: white; border: none; cursor: pointer; transition: all 0.2s; font-weight: 700; box-shadow: 0 8px 20px rgba(17, 24, 39, 0.15);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>New Session</span>
                        </button>
                        
                        <!-- History Sessions Scroller -->
                        <div class="history-list-box" id="chat-sessions-list" style="display: flex; flex-direction: column; gap: 8px; overflow-y: auto; max-height: 240px; flex-grow: 1; padding-right: 4px;">
                            <!-- Dynamically populated via javascript -->
                        </div>
                    </div>
                    
                    <div class="lounge-stats-bar" style="border-top: 1px solid var(--border-light); justify-content: space-between;">
                        <span>Active Session ID</span>
                        <span id="active-session-id-label" style="color: var(--primary); font-weight: 700; font-family: var(--font-outfit); font-size: 0.75rem;">None</span>
                    </div>
                </div>

            </div>

            <!-- COLUMN 2: AI TUTOR CHAT LOUNGE -->
            <div class="lounge-card column-center">
                
                <div class="chat-header">
                    <div class="coach-meta">
                        <div class="coach-avatar" id="coach-avatar-emoji" style="font-weight: 800; font-family: var(--font-outfit); background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(20, 184, 166, 0.1) 100%); color: var(--primary); font-size: 1.2rem; display: flex; align-items: center; justify-content: center;">A</div>
                        <div class="coach-identity">
                            <span class="coach-name" id="coach-fullname">Aria</span>
                            <span class="coach-status">
                                <div class="coach-status-dot"></div>
                                <span id="coach-status-desc">AI Tutor Active</span>
                            </span>
                        </div>
                    </div>
                    
                    <div class="lounge-tag" style="background: rgba(20, 184, 166, 0.1); border-color: rgba(20, 184, 166, 0.25); color: #2dd4bf;">
                        Topic: {{ $subject }}
                    </div>
                </div>

                <!-- Welcome empty state screen -->
                <div id="welcome-script-screen" style="display: flex; flex-direction: column; align-items: center; justify-content: center; flex-grow: 1; padding: 40px 24px; text-align: center; font-family: var(--font-outfit);">
                    <h1 style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; font-family: var(--font-outfit);">Welcome to LearnBridge AI</h1>
                    <p style="font-size: 0.95rem; color: #64748b; margin-bottom: 32px; max-width: 500px; line-height: 1.5; font-weight: 500;">
                        Get started by scripting a study task and Chat will do the rest. Not sure where to start?
                    </p>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; max-width: 600px; width: 100%;">
                        <!-- Card 1: Write copy -->
                        <div onclick="handleWelcomeCardClick('Draft a detailed summary of my active focus topics.')" style="background: #FCE38A; border: none; border-radius: 20px; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)';" onmouseout="this.style.transform='translateY(0)';">
                            <div style="display: flex; align-items: center; gap: 12px; text-align: left;">
                                <div style="width: 36px; height: 36px; background: rgba(0,0,0,0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #111827; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </div>
                                <span style="font-size: 0.88rem; font-weight: 700; color: #111827;">Write copy</span>
                            </div>
                            <div style="color: rgba(17,24,39,0.3); font-weight: 700; font-size: 1.2rem;">+</div>
                        </div>

                        <!-- Card 2: Explain concepts -->
                        <div onclick="handleWelcomeCardClick('Explain the mathematical concept of Slope and derivatives.')" style="background: #C8E6C9; border: none; border-radius: 20px; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)';" onmouseout="this.style.transform='translateY(0)';">
                            <div style="display: flex; align-items: center; gap: 12px; text-align: left;">
                                <div style="width: 36px; height: 36px; background: rgba(0,0,0,0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #111827; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zM22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                                </div>
                                <span style="font-size: 0.88rem; font-weight: 700; color: #111827;">Explain concepts</span>
                            </div>
                            <div style="color: rgba(17,24,39,0.3); font-weight: 700; font-size: 1.2rem;">+</div>
                        </div>

                        <!-- Card 3: Create study planner -->
                        <div onclick="handleWelcomeCardClick('Create a high-impact study plan for my active courses.')" style="background: #E2D5F8; border: none; border-radius: 20px; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)';" onmouseout="this.style.transform='translateY(0)';">
                            <div style="display: flex; align-items: center; gap: 12px; text-align: left;">
                                <div style="width: 36px; height: 36px; background: rgba(0,0,0,0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #111827; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </div>
                                <span style="font-size: 0.88rem; font-weight: 700; color: #111827;">Study planner</span>
                            </div>
                            <div style="color: rgba(17,24,39,0.3); font-weight: 700; font-size: 1.2rem;">+</div>
                        </div>

                        <!-- Card 4: Write code -->
                        <div onclick="handleWelcomeCardClick('Write a clean JavaScript loop that prints coordinate slopes.')" style="background: #FDE1D3; border: none; border-radius: 20px; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)';" onmouseout="this.style.transform='translateY(0)';">
                            <div style="display: flex; align-items: center; gap: 12px; text-align: left;">
                                <div style="width: 36px; height: 36px; background: rgba(0,0,0,0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #111827; flex-shrink: 0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                </div>
                                <span style="font-size: 0.88rem; font-weight: 700; color: #111827;">Write code</span>
                            </div>
                            <div style="color: rgba(17,24,39,0.3); font-weight: 700; font-size: 1.2rem;">+</div>
                        </div>
                    </div>
                </div>

                <!-- Chat history logs -->
                <div class="chat-scroller" id="chat-messages-box" style="display: none;">
                    
                    <!-- Welcome coach entry bubble -->
                    <div class="chat-bubble assistant">
                        <span class="bubble-sender" id="coach-name-label">Aria</span>
                        <div class="bubble-content">
                            <p>Greetings, <strong>{{ $user->name }}</strong>! Welcome to your custom <strong>Focus Lounge</strong>.</p>
                            <p>I am your personalized study mentor. Since you excel best as a <strong>{{ $learningStyle }} learner</strong>, I will shape our conceptual study maps, formulas, or codes to fit that precise sensory flow!</p>
                            <p>Start the Pomodoro timer, and let's explore. You can ask me to explain concepts like <strong>"Slope"</strong>, <strong>"Derivatives"</strong>, or write some <strong>"loops in code"</strong>!</p>
                        </div>
                    </div>

                </div>

                <!-- Chat typing indicator -->
                <div class="typing-indicator" id="chat-typing-widget">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>

                <!-- Message input block -->
                <div class="chat-footer" style="padding: 16px 24px;">
                    <form class="chat-form" onsubmit="submitChatMessage(event)" style="display: flex; flex-direction: column; background: white; border: none; border-radius: 24px; padding: 16px; gap: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);">
                        <div style="display: flex; gap: 12px; align-items: center; width: 100%;">
                            <input type="text" class="chat-input" id="chat-input-field" placeholder="Ask your Coach a math or coding concept..." autocomplete="off" required>
                            <button type="submit" class="btn-send" style="height: 52px; width: 52px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transform: rotate(45deg); margin-left: -2px; margin-top: -2px;"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid rgba(15,23,42,0.04); padding-top: 8px;">
                            <div style="display: flex; gap: 14px; align-items: center;">
                                <button type="button" style="background: transparent; border: none; display: flex; align-items: center; gap: 6px; font-size: 0.72rem; color: #64748b; cursor: pointer; font-weight: 600; padding: 0;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                    <span>Attach</span>
                                </button>
                                <button type="button" style="background: transparent; border: none; display: flex; align-items: center; gap: 6px; font-size: 0.72rem; color: #64748b; cursor: pointer; font-weight: 600; padding: 0;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v1a7 7 0 0 1-14 0v-1"/><line x1="12" y1="19" x2="12" y2="22"/></svg>
                                    <span>Voice Message</span>
                                </button>
                                <button type="button" style="background: transparent; border: none; display: flex; align-items: center; gap: 6px; font-size: 0.72rem; color: #64748b; cursor: pointer; font-weight: 600; padding: 0;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                    <span>Browse Prompts</span>
                                </button>
                            </div>
                            <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;" id="char-limit-badge">0 / 3,000</span>
                        </div>
                    </form>
                </div>

            </div>


        </main>
    </div>

    <!-- ═══════════════════════════════════════
         JAVASCRIPT ENGINES
    ════════════════════════════════════════ -->
    <script>
        // --- Global Session State & History Manager ---
        const userStyle = "{{ $learningStyle }}";
        const subject = "{{ $subject }}";
        
        let currentSessionId = null;
        let chatHistory = [];

        // Matched Coach details
        const coaches = {
            'Visual': { name: 'Aria', emoji: '👁️', title: 'Visual Concept Map Maker', initialStatus: 'Doodling flow maps...' },
            'Auditory': { name: 'Liam', emoji: '🎧', title: 'Acoustic Explainer & Podcaster', initialStatus: 'Tuning audio tracks...' },
            'Reading': { name: 'Maya', emoji: '📖', title: 'Textbook Summarizer & Analyst', initialStatus: 'Summarizing papers...' },
            'Kinesthetic': { name: 'Kai', emoji: '🛠️', title: 'Interactive Compiler & Graph Wizard', initialStatus: 'Calibrating graph sliders...' }
        };

        const activeCoach = coaches[userStyle] || coaches['Visual'];

        // --- On Page Load Initializer ---
        window.addEventListener('DOMContentLoaded', () => {
            // Apply coach visual details dynamically
            document.getElementById('coach-avatar-emoji').innerText = activeCoach.name.charAt(0);
            document.getElementById('coach-fullname').innerText = activeCoach.name;
            document.getElementById('coach-name-label').innerText = activeCoach.name;
            document.getElementById('coach-status-desc').innerText = activeCoach.initialStatus;

            // Load saved notes from LocalStorage
            loadPersistedNotepadCards();
            
            // Load saved chat sessions from LocalStorage
            loadChatSessions();

            // Sync Session minutes counters
            startSessionDurationCounter();

            // Character limit counter listener
            document.getElementById('chat-input-field').addEventListener('input', function() {
                document.getElementById('char-limit-badge').innerText = this.value.length + ' / 3,000';
            });
        });

        // Load all saved sessions from localStorage
        function loadChatSessions() {
            const listContainer = document.getElementById('chat-sessions-list');
            listContainer.innerHTML = '';

            const sessions = JSON.parse(localStorage.getItem('focus_chat_sessions') || '[]');
            
            if (sessions.length === 0) {
                listContainer.innerHTML = `<span style="font-size: 0.72rem; color: #94a3b8; text-align: center; display: block; margin-top: 20px;">No past sessions yet. Start typing to begin!</span>`;
                return;
            }

            sessions.forEach(session => {
                const item = document.createElement('div');
                item.className = `history-item ${currentSessionId === session.id ? 'active' : ''}`;
                item.onclick = () => selectChatSession(session.id);
                
                item.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 8px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; max-width: 80%;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #334155; overflow: hidden; text-overflow: ellipsis;">${session.title}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span style="font-size: 0.6rem; color: #94a3b8;">${session.time}</span>
                        <svg onclick="event.stopPropagation(); deleteChatSession('${session.id}')" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" style="cursor: pointer; opacity: 0.7;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.7"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    </div>
                `;

                listContainer.appendChild(item);
            });
        }

        // Switch to a selected chat session
        function selectChatSession(sessionId) {
            currentSessionId = sessionId;
            const sessions = JSON.parse(localStorage.getItem('focus_chat_sessions') || '[]');
            const session = sessions.find(s => s.id === sessionId);
            
            if (!session) return;

            chatHistory = session.history;

            // Update UI status
            document.getElementById('active-session-id-label').innerText = sessionId.substring(0, 12) + '...';

            // Hide Welcome screen & show Scroller
            document.getElementById('welcome-script-screen').style.display = 'none';
            const scroller = document.getElementById('chat-messages-box');
            scroller.style.display = 'flex';
            scroller.innerHTML = '';

            // Populate chat bubbles
            chatHistory.forEach(msg => {
                const label = msg.sender === 'user' ? 'You' : activeCoach.name;
                appendChatBubble(msg.sender, msg.text, label);
            });

            loadChatSessions();
        }

        // Create a new session
        function startNewChatSession() {
            currentSessionId = null;
            chatHistory = [];

            document.getElementById('active-session-id-label').innerText = 'None';

            // Show Welcome screen & hide Scroller
            document.getElementById('welcome-script-screen').style.display = 'flex';
            document.getElementById('chat-messages-box').style.display = 'none';
            document.getElementById('chat-input-field').value = '';
            document.getElementById('char-limit-badge').innerText = '0 / 3,000';

            loadChatSessions();
        }

        // Discard session
        function deleteChatSession(sessionId) {
            let sessions = JSON.parse(localStorage.getItem('focus_chat_sessions') || '[]');
            sessions = sessions.filter(s => s.id !== sessionId);
            localStorage.setItem('focus_chat_sessions', JSON.stringify(sessions));

            if (currentSessionId === sessionId) {
                startNewChatSession();
            } else {
                loadChatSessions();
            }
        }

        // Helper on prompt card clicking
        function handleWelcomeCardClick(promptText) {
            const input = document.getElementById('chat-input-field');
            input.value = promptText;
            document.getElementById('char-limit-badge').innerText = promptText.length + ' / 3,000';
            
            // Automatically submit message!
            submitChatMessage(new Event('submit'));
        }

        // --- ☕ Cozy Pomodoro Timer Script ---
        let timerSecondsTotal = 25 * 60; // 25 minutes
        let timerSecondsRemaining = 25 * 60;
        let timerActive = false;
        let timerInterval = null;

        function updateTimerRingFill() {
            const fill = document.getElementById('timer-ring-fill');
            const percent = timerSecondsRemaining / timerSecondsTotal;
            const offset = 377 * (1 - percent); // dasharray offset
            fill.style.strokeDashoffset = offset;
        }

        function displayTimerText() {
            const min = Math.floor(timerSecondsRemaining / 60);
            const sec = timerSecondsRemaining % 60;
            document.getElementById('timer-text-display').innerText = `${min}:${sec < 10 ? '0' : ''}${sec}`;
        }

        function toggleTimer() {
            const btn = document.getElementById('btn-timer-toggle');
            const svg = document.getElementById('timer-play-svg');
            
            timerActive = !timerActive;
            
            if (timerActive) {
                // Change to pause svg icon
                svg.innerHTML = `<rect x="6" y="4" width="4" height="16" fill="currentColor"></rect><rect x="14" y="4" width="4" height="16" fill="currentColor"></rect>`;
                
                timerInterval = setInterval(() => {
                    if (timerSecondsRemaining > 0) {
                        timerSecondsRemaining--;
                        displayTimerText();
                        updateTimerRingFill();
                    } else {
                        // Finished timer block! Trigger alarm effect
                        clearInterval(timerInterval);
                        timerActive = false;
                        svg.innerHTML = `<polygon points="5 3 19 12 5 21 5 3"></polygon>`;
                        alert('☕ Focus Block Completed! Take a cozy break.');
                        setTimerPreset('break');
                    }
                }, 1000);
            } else {
                // Change to play icon
                svg.innerHTML = `<polygon points="5 3 19 12 5 21 5 3"></polygon>`;
                clearInterval(timerInterval);
            }
        }

        function resetTimer() {
            timerSecondsRemaining = timerSecondsTotal;
            displayTimerText();
            updateTimerRingFill();
            
            // Enforce paused
            if (timerActive) {
                timerActive = false;
                document.getElementById('timer-play-svg').innerHTML = `<polygon points="5 3 19 12 5 21 5 3"></polygon>`;
                clearInterval(timerInterval);
            }
        }

        function setTimerPreset(presetType) {
            const btnStudy = document.getElementById('preset-study');
            const btnBreak = document.getElementById('preset-break');
            
            btnStudy.classList.remove('active');
            btnBreak.classList.remove('active');

            if (presetType === 'study') {
                btnStudy.classList.add('active');
                timerSecondsTotal = 25 * 60;
                document.getElementById('timer-status-title').innerText = 'Study Vibe Session';
            } else {
                btnBreak.classList.add('active');
                timerSecondsTotal = 5 * 60;
                document.getElementById('timer-status-title').innerText = 'Tea Break Vibe';
            }
            
            resetTimer();
        }



        // --- 💬 AI Tutor Async Messages and Dialogue Engine ---
        function submitChatMessage(event) {
            if (event) event.preventDefault();
            
            const input = document.getElementById('chat-input-field');
            const text = input.value.trim();
            if (!text) return;

            input.value = '';
            document.getElementById('char-limit-badge').innerText = '0 / 3,000';

            // Auto-create chat session if starting fresh
            if (!currentSessionId) {
                currentSessionId = 'session_' + Date.now();
                const cleanTitle = text.length > 25 ? text.substring(0, 25) + '...' : text;
                const formattedTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                
                const sessions = JSON.parse(localStorage.getItem('focus_chat_sessions') || '[]');
                sessions.unshift({
                    id: currentSessionId,
                    title: cleanTitle,
                    time: formattedTime,
                    history: []
                });
                localStorage.setItem('focus_chat_sessions', JSON.stringify(sessions));
                
                // Setup the container view
                document.getElementById('welcome-script-screen').style.display = 'none';
                const scroller = document.getElementById('chat-messages-box');
                scroller.style.display = 'flex';
                scroller.innerHTML = '';
                document.getElementById('active-session-id-label').innerText = currentSessionId.substring(0, 12) + '...';
            }

            // 1. Append Student message bubble
            appendChatBubble('user', text, 'You');
            chatHistory.push({ sender: 'user', text: text });
            saveActiveSessionHistory();

            // 2. Trigger typing states
            const typingWidget = document.getElementById('chat-typing-widget');
            typingWidget.style.display = 'flex';
            
            const chatScroller = document.getElementById('chat-messages-box');
            chatScroller.scrollTop = chatScroller.scrollHeight;

            const statusDesc = document.getElementById('coach-status-desc');
            statusDesc.innerText = 'brewing response...';

            // 3. Post to Laravel Backend focus message endpoint via AJAX!
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch("{{ route('focus-lounge.message') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    message: text,
                    history: chatHistory
                })
            })
            .then(res => res.json())
            .then(data => {
                // Hide typing
                typingWidget.style.display = 'none';
                statusDesc.innerText = 'AI Tutor Active';

                if (data.success) {
                    // Append AI reply bubble
                    appendChatBubble('assistant', data.reply, data.coach);
                    chatHistory.push({ sender: 'assistant', text: data.reply });
                    saveActiveSessionHistory();

                    // Auto inject new floating notes if provided in AI JSON response!
                    if (data.notes && data.notes.length > 0) {
                        data.notes.forEach(note => {
                            persistNotepadCard(note.type, note.title, note.content);
                        });
                    }
                } else {
                    const fallbackReply = 'I apologize, but my sensory networks experienced a tiny break. Take a sip of water, and let\'s try again!';
                    appendChatBubble('assistant', fallbackReply, activeCoach.name);
                    chatHistory.push({ sender: 'assistant', text: fallbackReply });
                    saveActiveSessionHistory();
                }
            })
            .catch(err => {
                typingWidget.style.display = 'none';
                statusDesc.innerText = 'AI Tutor Active';
                console.error(err);
                
                // Graceful instant simulated response in case of database or routing exceptions
                const mock = mockLocalVarkResponse(text);
                appendChatBubble('assistant', mock.reply, activeCoach.name);
                chatHistory.push({ sender: 'assistant', text: mock.reply });
                saveActiveSessionHistory();
                
                if (mock.notes && mock.notes.length > 0) {
                    mock.notes.forEach(n => persistNotepadCard(n.type, n.title, n.content));
                }
            });
        }

        // Commit active history to localStorage
        function saveActiveSessionHistory() {
            if (!currentSessionId) return;
            const sessions = JSON.parse(localStorage.getItem('focus_chat_sessions') || '[]');
            const session = sessions.find(s => s.id === currentSessionId);
            if (session) {
                session.history = chatHistory;
                localStorage.setItem('focus_chat_sessions', JSON.stringify(sessions));
            }
            loadChatSessions();
        }

        function appendChatBubble(sender, text, label) {
            const container = document.getElementById('chat-messages-box');
            const bubble = document.createElement('div');
            bubble.className = `chat-bubble ${sender}`;

            // Parse simple bold/markup texts
            let formattedText = text
                .replace(/\n/g, '<br>')
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`(.*?)`/g, '<code>$1</code>');

            bubble.innerHTML = `
                <span class="bubble-sender">${label}</span>
                <div class="bubble-content">
                    ${formattedText}
                </div>
            `;

            container.appendChild(bubble);
            container.scrollTop = container.scrollHeight;
        }

        // Simulated local responder matching focus coach strategy
        function mockLocalVarkResponse(text) {
            const msg = text.toLowerCase();
            let reply = "";
            let notes = [];

            const isSlope = msg.includes('slope') || msg.includes('equation') || msg.includes('y = mx');
            const isDerivative = msg.includes('derivative') || msg.includes('calculus') || msg.includes('rate');
            const isLoop = msg.includes('loop') || msg.includes('for') || msg.includes('code');

            if (userStyle === 'Visual') {
                if (isSlope) {
                    reply = "Slope ($m$) represents visual steepness! A positive slope climbs from left to right, like a beautiful mountain path. A zero slope is completely flat. Let's record this formula so you can see the relationship.";
                    notes.push({ type: 'formula', title: 'Slope Steepness', content: "y = mx + c\nm = rise / run\nc = vertical intercept" });
                } else if (isDerivative) {
                    reply = "A derivative is the steepness of a single point on a curved path, visually represented as a straight tangent line touching the curve! Imagine mapping the curves of a highway.";
                    notes.push({ type: 'note', title: 'Tangent Definition', content: "The tangent line shows exact velocity direction at a single point coordinate P on the graph curve." });
                } else {
                    reply = "I understand. Let's visualize this conceptual block by drawing an ASCII hierarchy map or structured flowchart in our notes shelf!";
                    notes.push({ type: 'note', title: 'Visual Organization Map', content: "Break complex terms into high-contrast diagram flows to enhance retention by 80%." });
                }
            } else if (userStyle === 'Kinesthetic') {
                if (isSlope) {
                    reply = "Let's build a mental sandbox. Slope ($m$) is a slider. Drag it to 3.0 and the conveyor belt tilts up heavily! Let's write a JavaScript function to solve coordinate slopes in real time.";
                    notes.push({ type: 'code', title: 'Kinesthetic Slope Calc', content: "const getM = (y2, y1, x2, x1) => (y2 - y1) / (x2 - x1);\nconsole.log(getM(10, 4, 3, 1)); // Outputs: 3" });
                } else if (isLoop) {
                    reply = "Loops are physical iterations. Like sorting 5 physical boxes on a table. Let's run a sandbox compiler conveyor code block right now to accumulate indices!";
                    notes.push({ type: 'code', title: 'conveyor Sandbox Loop', content: "let sum = 0;\nfor (let i = 1; i <= 5; i++) {\n  sum += i;\n}\nconsole.log('Total:', sum); // 15" });
                } else {
                    reply = "Let's code it out! Writing small isolated functions and executing variables is the fastest way to master this conceptual challenge.";
                    notes.push({ type: 'code', title: 'Sandbox Execution Template', content: "function runSimulation() {\n  let state = true;\n  console.log('State verified:', state);\n}\nrunSimulation();" });
                }
            } else if (userStyle === 'Auditory') {
                reply = "Let's listen to how this concept flows rhythmically. Picture a dialogue where we contrast steady beats against accelerating tempos. I have saved a cassette study tip card in your floating notes!";
                notes.push({ type: 'note', title: 'Vocal Rythmic Guide', content: "Read formulas aloud using varied vocal beats (high tempo vs slow pauses) to anchor memory triggers." });
            } else { // Reading/Writing
                reply = "Let's compile a concise summary list for your textbook study cards. Here are the core definitions and structures formatted clearly.";
                notes.push({ type: 'note', title: 'Summarized Cheatsheet', content: "1. Core Definition\n2. Primary Calculation steps\n3. Verification criteria" });
            }

            return { reply: reply, notes: notes };
        }

        // --- ✍️ Floating Notepad Persistency Engine ---
        function persistNotepadCard(type, title, content) {
            // Fetch existing
            let notes = JSON.parse(localStorage.getItem('focus_notes') || '[]');
            
            // Check for duplicates
            const isDuplicate = notes.some(n => n.title === title && n.content === content);
            if (isDuplicate) return;

            const newNote = {
                id: 'note_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                type: type,
                title: title,
                content: content,
                savedAt: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            };

            notes.unshift(newNote);
            localStorage.setItem('focus_notes', JSON.stringify(notes));

            // Highlight/Update UI
            renderNotepadCards();
        }

        function loadPersistedNotepadCards() {
            renderNotepadCards();
        }

        function renderNotepadCards() {
            const container = document.getElementById('notepad-cards-container');
            const emptyOverlay = document.getElementById('notepad-empty-overlay');
            const badgeCount = document.getElementById('notes-badge-count');
            const statsCards = document.getElementById('stats-cards-count');

            const notes = JSON.parse(localStorage.getItem('focus_notes') || '[]');

            // Clear previous cards (keeping empty overlay reference)
            const cards = container.querySelectorAll('.note-card');
            cards.forEach(c => c.remove());

            if (notes.length === 0) {
                emptyOverlay.style.display = 'flex';
                badgeCount.innerText = '0';
                statsCards.innerText = '0';
                return;
            }

            emptyOverlay.style.display = 'none';
            badgeCount.innerText = notes.length;
            statsCards.innerText = notes.length;

            notes.forEach(note => {
                const card = document.createElement('div');
                card.className = `note-card ${note.type}`;
                card.id = note.id;

                let iconSvg = '';
                if (note.type === 'formula') {
                    iconSvg = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--amber);"><path d="M4 19h6M4 5h16M14 5c0 7 0 14-6 14M14 5c1 3.5 3 6 6 6"/></svg>`;
                } else if (note.type === 'code') {
                    iconSvg = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--teal);"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>`;
                } else {
                    iconSvg = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #4f46e5;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`;
                }

                card.innerHTML = `
                    <div class="note-card-header">
                        <div class="note-card-title" style="display: flex; align-items: center; gap: 6px;">
                            ${iconSvg}
                            <span style="font-weight: 700; color: #0f172a;">${note.title}</span>
                        </div>
                        <span class="note-card-type-tag" style="text-transform: capitalize;">${note.type}</span>
                    </div>
                    <div class="note-card-body" style="white-space: pre-wrap;">${note.content}</div>
                    <div class="note-card-actions">
                        <button class="btn-note-action" onclick="copyNoteToClipboard('${note.id}')">Copy</button>
                        <button class="btn-note-action" onclick="downloadSingleNote('${note.id}')">Download</button>
                        <button class="btn-note-action" style="color: var(--rose);" onclick="deleteSingleNote('${note.id}')">Remove</button>
                    </div>
                `;

                container.appendChild(card);
            });
        }


        function deleteSingleNote(noteId) {
            let notes = JSON.parse(localStorage.getItem('focus_notes') || '[]');
            notes = notes.filter(n => n.id !== noteId);
            localStorage.setItem('focus_notes', JSON.stringify(notes));
            renderNotepadCards();
        }

        function clearLocalNotepad() {
            if (confirm('Clear all saved snippets from this session?')) {
                localStorage.removeItem('focus_notes');
                renderNotepadCards();
            }
        }

        function copyNoteToClipboard(noteId) {
            const notes = JSON.parse(localStorage.getItem('focus_notes') || '[]');
            const note = notes.find(n => n.id === noteId);
            if (!note) return;

            const textToCopy = `[${note.title}] (${note.type.toUpperCase()})\n\n${note.content}`;
            
            navigator.clipboard.writeText(textToCopy)
                .then(() => {
                    alert('📋 Snippet copied to clipboard successfully!');
                })
                .catch(err => {
                    console.error('Failed to copy text:', err);
                });
        }

        function downloadSingleNote(noteId) {
            const notes = JSON.parse(localStorage.getItem('focus_notes') || '[]');
            const note = notes.find(n => n.id === noteId);
            if (!note) return;

            const fileText = `======================================\nLEARNBRIDGE STUDY NOTE: ${note.title.toUpperCase()}\nType: ${note.type.toUpperCase()}\nSaved At: ${note.savedAt}\n======================================\n\n${note.content}\n\n======================================\nMastered via LearnBridge AI Focus Lounge\n`;
            
            const element = document.createElement("a");
            const file = new Blob([fileText], {type: 'text/plain'});
            element.href = URL.createObjectURL(file);
            element.download = `${note.title.replace(/\s+/g, '_').toLowerCase()}.txt`;
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }

        // --- ☕ Study Session Timer Tracker ---
        let studySecondsElapsed = 0;
        function startSessionDurationCounter() {
            setInterval(() => {
                studySecondsElapsed++;
                const mins = Math.floor(studySecondsElapsed / 60);
                document.getElementById('stats-study-timer').innerText = `${mins} min${mins !== 1 ? 's' : ''}`;
            }, 1000);
        }

    </script>
</body>
</html>
