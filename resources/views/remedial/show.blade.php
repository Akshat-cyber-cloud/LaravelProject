<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Study Plan — LearnBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* --- Immersive Study Canvas Styling --- */
        .btn-launch-canvas {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25);
        }
        .btn-launch-canvas:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
            filter: brightness(1.15);
        }
        .btn-launch-canvas-completed {
            background: #f1f5f9;
            color: #475569;
            box-shadow: none;
            border: 1px solid #e2e8f0;
        }
        .btn-launch-canvas-completed:hover {
            background: #e2e8f0;
            color: #0f172a;
            box-shadow: none;
            transform: none;
        }
        .study-canvas-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .study-canvas-backdrop.active {
            opacity: 1;
            visibility: visible;
        }
        .study-canvas-panel {
            position: fixed;
            top: 0;
            right: -75%;
            width: 60%;
            height: 100vh;
            background: #ffffff;
            border-left: 1px solid #e2e8f0;
            box-shadow: -20px 0 50px rgba(15, 23, 42, 0.2);
            z-index: 1001;
            display: flex;
            flex-direction: column;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }
        .study-canvas-panel.active {
            right: 0;
        }
        @media (max-width: 1024px) {
            .study-canvas-panel {
                width: 85%;
                right: -90%;
            }
        }
        @media (max-width: 640px) {
            .study-canvas-panel {
                width: 100%;
                right: -100%;
            }
        }
        .sc-header {
            padding: 24px 32px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }
        .sc-header-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .sc-day-badge {
            align-self: flex-start;
            padding: 4px 12px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .sc-title {
            font-size: 1.4rem;
            font-weight: 850;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .sc-close-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            color: #64748b;
        }
        .sc-close-btn:hover {
            background: #f8fafc;
            color: #0f172a;
            transform: rotate(90deg) scale(1.05);
        }
        .sc-body {
            flex: 1;
            overflow-y: auto;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 32px;
            background: #fafafc;
        }
        .sc-vark-container {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }
        .sc-vark-banner {
            padding: 16px 24px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 0.92rem;
        }
        .sc-vark-content {
            padding: 24px;
        }

        /* 👁️ Visual Node map styling */
        .sc-visual-nodes-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            position: relative;
            padding: 10px 0;
        }
        .sc-visual-node {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #3b82f6;
            border-radius: 12px;
            padding: 18px 22px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }
        .sc-visual-node:hover {
            transform: scale(1.015);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.1);
            background: #ffffff;
        }
        .sc-visual-node.active {
            border-left-width: 8px;
            background: #eff6ff;
            border-color: #1d4ed8;
            box-shadow: 0 8px 25px rgba(29, 78, 216, 0.12);
        }
        .sc-visual-node-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 0.95rem;
            color: #1e3a8a;
        }
        .sc-visual-node-step {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #3b82f6;
            margin-bottom: 2px;
        }
        .sc-visual-node-body {
            margin-top: 10px;
            font-size: 0.88rem;
            color: #475569;
            line-height: 1.6;
            display: none;
        }
        .sc-visual-node.active .sc-visual-node-body {
            display: block;
        }
        .sc-visual-connector {
            width: 2px;
            height: 20px;
            background: #cbd5e1;
            z-index: 1;
        }

        /* 🎧 Auditory waveform & podcast card styles */
        .sc-audio-player-card {
            background: #0f172a;
            color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        .sc-audio-player-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 60%);
            pointer-events: none;
        }
        .sc-audio-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .sc-audio-avatar {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }
        .sc-audio-meta {
            display: flex;
            flex-direction: column;
        }
        .sc-audio-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: #ffffff;
        }
        .sc-audio-subtitle {
            font-size: 0.8rem;
            color: #94a3b8;
        }
        .sc-audio-waveform {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            height: 40px;
            padding: 0 10px;
        }
        .sc-audio-wave-bar {
            width: 3px;
            background: #cbd5e1;
            height: 15%;
            border-radius: 2px;
            transition: height 0.15s ease;
        }
        .sc-audio-wave-bar.playing {
            background: #6366f1;
            animation: wavePulse 1.2s infinite ease-in-out;
        }
        @keyframes wavePulse {
            0%, 100% { height: 15%; }
            50% { height: 100%; }
        }
        .sc-audio-wave-bar:nth-child(2n) { animation-delay: 0.15s; }
        .sc-audio-wave-bar:nth-child(3n) { animation-delay: 0.3s; }
        .sc-audio-wave-bar:nth-child(4n) { animation-delay: 0.45s; }
        .sc-audio-wave-bar:nth-child(5n) { animation-delay: 0.6s; }

        .sc-audio-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .sc-audio-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sc-audio-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: scale(1.05);
        }
        .sc-audio-btn-play {
            width: 54px;
            height: 54px;
            background: #ffffff;
            color: #0f172a;
        }
        .sc-audio-btn-play:hover {
            background: #f1f5f9;
            color: #0f172a;
            transform: scale(1.08);
        }
        .sc-audio-timeline {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.72rem;
            color: #94a3b8;
        }
        .sc-audio-progress-track {
            flex: 1;
            height: 6px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 3px;
            position: relative;
            cursor: pointer;
        }
        .sc-audio-progress-fill {
            width: 0%;
            height: 100%;
            background: #6366f1;
            border-radius: 3px;
            position: absolute;
            top: 0;
            left: 0;
        }
        .sc-audio-transcript-box {
            margin-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            max-height: 180px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .sc-audio-transcript-row {
            display: flex;
            gap: 12px;
            font-size: 0.82rem;
        }
        .sc-audio-transcript-speaker {
            font-weight: 700;
            color: #818cf8;
            min-width: 70px;
        }
        .sc-audio-transcript-text {
            color: #cbd5e1;
            line-height: 1.5;
        }

        /* 📖 Reading Card styling */
        .sc-reading-card {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .sc-reading-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }
        .sc-reading-section-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.98rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sc-reading-bullet-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-left: 20px;
            margin: 0;
        }
        .sc-reading-bullet-item {
            font-size: 0.88rem;
            color: #475569;
            line-height: 1.6;
        }
        .sc-reading-formula-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: 700;
            color: #4f46e5;
            text-align: center;
            font-size: 1.15rem;
            margin: 12px 0;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.01);
        }

        /* 🛠️ Kinesthetic Sandbox simulator styling */
        .sc-sandbox-tabs {
            display: flex;
            gap: 8px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .sc-sandbox-tab {
            padding: 8px 16px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }
        .sc-sandbox-tab.active {
            background: #0f172a;
            color: #ffffff;
        }
        .sc-sandbox-pane {
            display: none;
        }
        .sc-sandbox-pane.active {
            display: block;
        }
        .sc-math-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .sc-math-grid {
                grid-template-columns: 1fr;
            }
        }
        .sc-math-graph-wrapper {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .sc-math-controls {
            display: flex;
            flex-direction: column;
            gap: 16px;
            justify-content: center;
        }
        .sc-math-slider-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .sc-math-slider-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
        }
        .sc-math-slider {
            width: 100%;
            accent-color: #4f46e5;
            cursor: pointer;
        }
        .sc-code-editor-card {
            background: #1e1e1e;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #2d2d2d;
        }
        .sc-code-editor-header {
            background: #252526;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: monospace;
            font-size: 0.75rem;
            color: #858585;
            border-bottom: 1px solid #2d2d2d;
        }
        .sc-code-window-dots {
            display: flex;
            gap: 6px;
        }
        .sc-code-window-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .sc-code-editor-textarea {
            width: 100%;
            height: 90px;
            background: #1e1e1e;
            color: #d4d4d4;
            border: none;
            padding: 14px;
            font-family: 'Fira Code', 'Courier New', Courier, monospace;
            font-size: 0.82rem;
            resize: none;
            outline: none;
        }
        .sc-code-btn-run {
            display: block;
            margin: 8px 12px 12px 12px;
            padding: 8px 16px;
            background: #007acc;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            float: right;
        }
        .sc-code-btn-run:hover {
            background: #0062a3;
        }
        .sc-code-terminal {
            clear: both;
            background: #1e1e1e;
            border-top: 1px solid #2d2d2d;
            padding: 16px;
            font-family: monospace;
            font-size: 0.8rem;
            color: #4af626;
            height: 70px;
            overflow-y: auto;
            white-space: pre-wrap;
        }

        /* 🧠 Step quiz assessment styles */
        .sc-quiz-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
        .sc-quiz-header-title {
            font-weight: 800;
            color: #0f172a;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sc-quiz-question-block {
            display: flex;
            flex-direction: column;
            gap: 12px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 20px;
        }
        .sc-quiz-question-block:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .sc-quiz-question-text {
            font-weight: 750;
            font-size: 0.92rem;
            color: #1e293b;
        }
        .sc-quiz-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        @media (max-width: 640px) {
            .sc-quiz-options {
                grid-template-columns: 1fr;
            }
        }
        .sc-quiz-option {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.2s ease;
            text-align: left;
        }
        .sc-quiz-option:hover {
            border-color: #4f46e5;
            background: #f5f3ff;
            color: #4f46e5;
        }
        .sc-quiz-option.selected {
            border-color: #4f46e5;
            background: #e0e7ff;
            color: #4f46e5;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.1);
        }
        .sc-quiz-option.incorrect {
            border-color: #ef4444;
            background: #fef2f2;
            color: #ef4444;
        }
        .sc-quiz-option.correct {
            border-color: #10b981;
            background: #ecfdf5;
            color: #10b981;
        }
        .btn-verify-quiz {
            align-self: flex-start;
            padding: 12px 28px;
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 750;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
        }
        .btn-verify-quiz:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="db-body theme-{{ auth()->user()->active_theme ?? 'default' }}">

@php
    $totalSteps = isset($activePath) && isset($activePath->path_data['remedial_steps']) 
        ? count($activePath->path_data['remedial_steps']) 
        : 0;
@endphp

<div class="db-shell">

    <!-- ═══════════════════════════════════════
         LEFT SIDEBAR
    ════════════════════════════════════════ -->
    <aside class="db-sidebar">
        <!-- Logo -->
        <div class="db-logo">
            <div class="db-logo-mark">
                <span></span><span></span>
                <span></span><span></span>
            </div>
            <span class="db-logo-text">LearnBridge</span>
        </div>

        <!-- Nav -->
        <nav class="db-nav">
            <a href="{{ route('dashboard') }}" class="db-nav-item" id="nav-home">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                Home
            </a>
            <a href="{{ route('remedial-path') }}" class="db-nav-item active" id="nav-remedial">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                AI Study Plan
            </a>
            <a href="{{ route('focus-lounge') }}" class="db-nav-item" id="nav-focus-lounge" style="position: relative;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3"/></svg>
                Cozy Focus Lounge
                <span style="position: absolute; right: 12px; top: 12px; width: 6px; height: 6px; border-radius: 50%; background: #14b8a6; box-shadow: 0 0 6px #14b8a6;"></span>
            </a>
            <a href="{{ route('network') }}" class="db-nav-item" id="nav-network">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Connect with Friends
            </a>
        </nav>

        <!-- Sign out at bottom -->
        <div class="db-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" class="db-nav-item db-nav-signout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══════════════════════════════════════
         MAIN AREA
    ════════════════════════════════════════ -->
    <div class="db-main">

        <!-- Top Header Bar -->
        <header class="db-header">
            <div class="db-search-wrap">
                <svg class="db-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search study plans, resources..." class="db-search-input" id="db-search">
            </div>

            <div class="db-header-right" style="display: flex; align-items: center; gap: 16px;">
                <!-- Dynamic Gamification Status Pill -->
                <div class="db-gamify-pill" style="display: flex; align-items: center; gap: 8px; background: #EEF2F6; border: 1px solid #E2E8F0; padding: 6px 14px; border-radius: 12px; font-weight: 700; font-size: 0.85rem; color: #1e293b;">
                    <span>🎓 Level <strong id="header-user-level">{{ auth()->user()->level ?? 1 }}</strong></span>
                    <span style="color: #94a3b8;">|</span>
                    <span style="color: #4F46E5;"><span id="header-user-xp">{{ auth()->user()->xp ?? 0 }}</span> XP</span>
                </div>
                
                <div class="db-user-pill">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=4F46E5&color=fff&size=36" alt="{{ auth()->user()->name }}" class="db-user-avatar">
                    <span class="db-user-name-pill">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Content Scroll Area -->
        <div class="db-content">

            @if(session('success'))
                <div class="db-alert db-alert-success" style="background:#ECFDF5; border:1px solid #A7F3D0; color:#065F46; padding:16px; border-radius:14px; margin-bottom:24px; font-weight:600; display:flex; align-items:center; gap:8px;">
                    <span>✅</span> {{ session('success') }}
                </div>
            @endif

            @if(!$activePath)
                <!-- ── Empty State: AI Diagnostic Center welcome ── -->
                <div class="rp-empty-card">
                    <div class="rp-empty-illustration">🤖</div>
                    <h2 class="rp-empty-title">AI Study Plan Diagnostic</h2>
                    <p class="rp-empty-desc">
                        Our baseline assessment detected slight areas of friction in your study speed or scores. 
                        Let our advanced pedagogical AI compile a 4-day remedial learning roadmap tailored exactly 
                        to your preferred learning style (<strong>{{ auth()->user()->learning_style }}</strong>) and attention span!
                    </p>
                    <form action="{{ route('remedial-path.generate') }}" method="POST" id="generate-form">
                        @csrf
                        <button type="submit" class="btn-rp-generate">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Generate My AI Learning Plan
                        </button>
                    </form>
                </div>
            @else
                <!-- ── Remedial Layout Grid ── -->
                <div class="rp-grid">
                    
                    <!-- Left: Header Card & Timeline steps -->
                    <div class="rp-left-pane">
                        
                        <!-- Premium Indigo Header Card -->
                        <div class="rp-header-card">
                            <h1 class="rp-header-title">My Personalized AI Remedial Plan</h1>
                            <p class="rp-header-sub">
                                Target Area: <strong>{{ auth()->user()->subject_interests }}</strong> · Tailored for <strong>{{ $activePath->learning_style }}</strong> learners.
                            </p>
                            
                            @php
                                $completedCount = count($activePath->completed_steps ?? []);
                                $progressPercent = $totalSteps > 0 ? round(($completedCount / $totalSteps) * 100) : 0;
                            @endphp
                            
                            <div class="rp-progress-container">
                                <div class="rp-progress-label">
                                    <span id="progress-text">{{ $completedCount }} / {{ $totalSteps }} Steps Completed</span>
                                    <span id="progress-percent">{{ $progressPercent }}%</span>
                                </div>
                                <div class="rp-progress-track">
                                    <div class="rp-progress-fill" id="progress-bar-fill" style="width: {{ $progressPercent }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Timeline list -->
                        <div class="rp-timeline">
                            @foreach($activePath->path_data['remedial_steps'] as $step)
                                @php
                                    $isStepCompleted = in_array($step['id'], $activePath->completed_steps ?? []);
                                @endphp
                                <div class="rp-step-card {{ $isStepCompleted ? 'completed' : '' }}" id="card-{{ $step['id'] }}">
                                    
                                    <!-- Checkbox selector -->
                                    <div class="rp-step-left">
                                        <div class="rp-step-checkbox" onclick="toggleStep('{{ $step['id'] }}')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="rp-step-right">
                                        <div class="rp-step-meta">
                                            <span class="rp-day-pill">{{ $step['day'] }}</span>
                                            <span class="rp-type-pill">{{ $step['resource_type'] }}</span>
                                            <span class="rp-duration-pill">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                {{ $step['estimated_minutes'] }} mins
                                            </span>
                                        </div>
                                        <h3 class="rp-step-title">{{ $step['title'] }}</h3>
                                        <p class="rp-step-desc">{{ $step['description'] }}</p>
                                        
                                        @if(!empty($step['resource_url']))
                                            <div class="rp-resource-box" style="margin-bottom: 12px;">
                                                <span class="rp-resource-icon">
                                                    @if($step['resource_type'] === 'video') 📺 
                                                    @elseif($step['resource_type'] === 'reading') 📖 
                                                    @elseif($step['resource_type'] === 'interactive') 🕹️ 
                                                    @else ✏️ @endif
                                                </span>
                                                <span>{{ $step['resource_url'] }}</span>
                                            </div>
                                        @endif

                                        <button 
                                            class="{{ $isStepCompleted ? 'btn-launch-canvas btn-launch-canvas-completed' : 'btn-launch-canvas' }}" 
                                            id="btn-launch-{{ $step['id'] }}"
                                            onclick="openStudyCanvas('{{ $step['id'] }}', '{{ addslashes($step['day']) }}', '{{ addslashes($step['title']) }}', '{{ addslashes($step['description']) }}', '{{ $step['resource_type'] }}', '{{ addslashes($step['resource_url'] ?? '') }}', '{{ addslashes(json_encode($step['quiz_questions'] ?? [])) }}')"
                                        >
                                            <span class="btn-text-content">
                                                @if($isStepCompleted)
                                                    Review Concept Canvas
                                                @else
                                                    Launch Adaptive Study Canvas
                                                @endif
                                            </span>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 4px;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <!-- Right: AI Insight Widgets & Regen -->
                    <div class="rp-right-pane">
                        
                        <!-- AI Analysis Overview Card -->
                        <div class="rp-widget-card" style="background: #E2D5F8;">
                            <h4 class="rp-widget-title">
                                <span>🤖</span> AI Diagnostics
                            </h4>
                            <p class="rp-widget-desc">
                                {{ $activePath->path_data['overview'] ?? 'Your study metrics are calculated in real time.' }}
                            </p>
                        </div>

                        <!-- Mentor / Teacher Guidance Tips -->
                        <div class="rp-widget-card" style="background: #C8E6C9;">
                            <h4 class="rp-widget-title">
                                <span>👨‍🏫</span> Mentor Tips
                            </h4>
                            <ul class="rp-widget-list">
                                @foreach($activePath->path_data['mentor_tips'] as $tip)
                                    <li class="rp-widget-list-item">{{ $tip }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Action buttons -->
                        <div class="rp-widget-card" style="background: #FCE38A; text-align: center; padding: 24px;">
                            <p style="font-size: 0.85rem; color:#1f2937; margin-bottom:16px; font-weight: 600;">Need to recalculate your metrics?</p>
                            <form action="{{ route('remedial-path.generate') }}" method="POST" id="regen-form">
                                @csrf
                                <button type="submit" class="btn-rp-generate" style="padding: 10px 20px; font-size: 0.82rem; background: #0F172A; box-shadow: none;">
                                    🔄 Regenerate Learning Path
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            @endif

        </div><!-- /db-content -->
    </div><!-- /db-main -->

</div><!-- /db-shell -->

<!-- ═══════════════════════════════════════
     IMMERSIVE ADAPTIVE STUDY CANVAS PANEL
════════════════════════════════════════ -->
<div class="study-canvas-backdrop" id="study-canvas-backdrop" onclick="closeStudyCanvas()"></div>

<div class="study-canvas-panel" id="study-canvas-panel">
    <!-- Header -->
    <div class="sc-header">
        <div class="sc-header-left">
            <span class="sc-day-badge" id="sc-header-day">DAY 1</span>
            <h2 class="sc-title" id="sc-header-title">Concept Decoding</h2>
        </div>
        <button class="sc-close-btn" onclick="closeStudyCanvas()" aria-label="Close canvas">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- Body -->
    <div class="sc-body">

        <!-- Description block -->
        <div class="rp-widget-card" style="border-left: 4px solid #4F46E5; margin-bottom: 0;">
            <p id="sc-step-description" style="font-size: 0.9rem; color:#475569; line-height: 1.6;"></p>
        </div>

        <!-- Adaptive VARK Card -->
        <div class="sc-vark-container">
            <div class="sc-vark-banner">
                <span id="sc-vark-icon">👁️</span>
                <span id="sc-vark-title">Tailored Study Medium for {{ auth()->user()->learning_style }} Learners</span>
            </div>
            
            <div class="sc-vark-content">
                
                <!-- 1. Visual Learners Content Panel -->
                <div id="vark-panel-Visual" style="display: none;">
                    <p style="font-size: 0.85rem; color:#64748B; margin-bottom: 16px;">
                        Interactive Concept Flow Diagram: Click each node block below to reveal logical pathways and step-by-step visualizations!
                    </p>
                    <div class="sc-visual-nodes-container">
                        <!-- Node 1 -->
                        <div class="sc-visual-node active" onclick="toggleVisualNode(this)">
                            <div class="sc-visual-node-header">
                                <div>
                                    <div class="sc-visual-node-step">Core Node 1</div>
                                    <span>Conceptual Intuition</span>
                                </div>
                                <span>▼</span>
                            </div>
                            <div class="sc-visual-node-body">
                                To understand this concept, isolate the principal inputs first. Think of them as raw ingredients entering a pipeline. The core relationship tracks how any change in input modifies the output volume.
                            </div>
                        </div>

                        <div class="sc-visual-connector"></div>

                        <!-- Node 2 -->
                        <div class="sc-visual-node" onclick="toggleVisualNode(this)">
                            <div class="sc-visual-node-header">
                                <div>
                                    <div class="sc-visual-node-step">Core Node 2</div>
                                    <span>Relational Translation</span>
                                </div>
                                <span>▼</span>
                            </div>
                            <div class="sc-visual-node-body">
                                Next, look at how the rate of change is measured. Instead of memorizing long numeric sequences, visualize the transition as a physical line getting steeper or flatter on a visual coordinate coordinate plane.
                            </div>
                        </div>

                        <div class="sc-visual-connector"></div>

                        <!-- Node 3 -->
                        <div class="sc-visual-node" onclick="toggleVisualNode(this)">
                            <div class="sc-visual-node-header">
                                <div>
                                    <div class="sc-visual-node-step">Core Node 3</div>
                                    <span>Practical Milestone</span>
                                </div>
                                <span>▼</span>
                            </div>
                            <div class="sc-visual-node-body">
                                Finally, apply the formula to solve real cases. Think of the coordinate intersection points as targets. When the line matches the coordinates perfectly, the system achieves structural stability!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Auditory Learners Content Panel -->
                <div id="vark-panel-Auditory" style="display: none;">
                    <div class="sc-audio-player-card">
                        <div class="sc-audio-info">
                            <div class="sc-audio-avatar">🎙️</div>
                            <div class="sc-audio-meta">
                                <span class="sc-audio-title">AI Tutor Spoken Podcast Guide</span>
                                <span class="sc-audio-subtitle" id="auditory-podcast-subject">{{ auth()->user()->subject_interests }} Conceptual Breakdown</span>
                            </div>
                        </div>

                        <!-- Waveform animations -->
                        <div class="sc-audio-waveform" id="sc-audio-waveform">
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                            <div class="sc-audio-wave-bar"></div>
                        </div>

                        <!-- Controls -->
                        <div class="sc-audio-controls">
                            <button class="sc-audio-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 19 2 12 11 5 11 19"/><polygon points="22 19 13 12 22 5 22 19"/></svg>
                            </button>
                            <button class="sc-audio-btn sc-audio-btn-play" id="audio-play-btn" onclick="toggleAudioPodcast()">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" id="audio-play-icon"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                            </button>
                            <button class="sc-audio-btn">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 19 22 12 13 5 13 19"/><polygon points="2 19 11 12 2 5 2 19"/></svg>
                            </button>
                        </div>

                        <!-- Timeline track -->
                        <div class="sc-audio-timeline">
                            <span id="sc-audio-time-current">0:00</span>
                            <div class="sc-audio-progress-track" onclick="seekAudioPodcast(event)">
                                <div class="sc-audio-progress-fill" id="sc-audio-progress-fill"></div>
                            </div>
                            <span>3:14</span>
                        </div>

                        <!-- Interactive dialogue transcript -->
                        <div class="sc-audio-transcript-box">
                            <div class="sc-audio-transcript-row">
                                <span class="sc-audio-transcript-speaker">[AI Tutor]</span>
                                <span class="sc-audio-transcript-text">"Welcome back! Let's break this down simply. Don't worry about complex formulas. Think of the overall concept as a balance scale. What we do on one side always affects the other..."</span>
                            </div>
                            <div class="sc-audio-transcript-row">
                                <span class="sc-audio-transcript-speaker">[Student]</span>
                                <span class="sc-audio-transcript-text">"Ah, that makes sense! So if we increase the variable, we need to balance it elsewhere?"</span>
                            </div>
                            <div class="sc-audio-transcript-row">
                                <span class="sc-audio-transcript-speaker">[AI Tutor]</span>
                                <span class="sc-audio-transcript-text">"Exactly! You've got it. Listen closely: as the value of the slope parameters moves closer to zero, the coordinate line flattens out entirely. Let's remember this mnemonic for our assessment!"</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Reading/Writing Learners Content Panel -->
                <div id="vark-panel-Reading" style="display: none;">
                    <div class="sc-reading-card">
                        <div class="sc-reading-section">
                            <h4 class="sc-reading-section-title">📖 Textbook Cheat Sheet</h4>
                            <div class="sc-reading-formula-box" id="sc-reading-formula">f'(x) = lim (h->0) [f(x+h) - f(x)] / h</div>
                            <ul class="sc-reading-bullet-list">
                                <li class="sc-reading-bullet-item">
                                    <strong>Primary Rule:</strong> The derivative represents the instantaneous rate of change or the slope of the tangent line at any given point $x$.
                                </li>
                                <li class="sc-reading-bullet-item">
                                    <strong>The Y-Intercept:</strong> Designated as $c$, it indicates where the graph line crosses the vertical axis.
                                </li>
                                <li class="sc-reading-bullet-item">
                                    <strong>Relational Insight:</strong> If the rate of change is positive, the line trends upward left-to-right. If negative, it trends downwards.
                                </li>
                            </ul>
                        </div>

                        <div class="sc-reading-section">
                            <h4 class="sc-reading-section-title">💡 Core Takeaways Summary</h4>
                            <ul class="sc-reading-bullet-list">
                                <li class="sc-reading-bullet-item">
                                    Always isolate core inputs before executing complex algorithmic operations.
                                </li>
                                <li class="sc-reading-bullet-item">
                                    Verify mathematical coordinates by substituting points directly back into the primary equation.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- 4. Kinesthetic Learners Content Panel (Sandbox Simulator) -->
                <div id="vark-panel-Kinesthetic" style="display: none;">
                    <div class="sc-sandbox-tabs">
                        <button class="sc-sandbox-tab active" onclick="switchSandboxTab('math')">Math Graph Simulator</button>
                        <button class="sc-sandbox-tab" onclick="switchSandboxTab('code')">Code JavaScript Sandbox</button>
                    </div>

                    <!-- Sandbox 1: Math coordinate slider -->
                    <div class="sc-sandbox-pane active" id="sandbox-pane-math">
                        <p style="font-size: 0.82rem; color:#64748B; margin-bottom: 16px;">
                            Drag sliders to manipulate the rate-of-change slope ($m$) and intercept ($c$) in real-time, watching the coordinate graph adapt instantly!
                        </p>
                        <div class="sc-math-grid">
                            <div class="sc-math-graph-wrapper">
                                <!-- Dynamic SVG Math Graph -->
                                <svg width="180" height="180" viewBox="0 0 200 200" style="background:#0f172a; border-radius:8px;" id="sc-math-svg">
                                    <!-- Coordinate grid lines -->
                                    <line x1="0" y1="100" x2="200" y2="100" stroke="#334155" stroke-width="1.5"></line>
                                    <line x1="100" y1="0" x2="100" y2="200" stroke="#334155" stroke-width="1.5"></line>
                                    
                                    <!-- Simulated Graph line -->
                                    <line x1="0" y1="150" x2="200" y2="50" stroke="#38bdf8" stroke-width="3" id="sc-graph-line"></line>
                                    <circle cx="100" cy="100" r="4" fill="#ef4444" id="sc-graph-intercept-dot"></circle>
                                    
                                    <text x="10" y="25" fill="#94a3b8" font-size="10" font-family="monospace">y = mx + c</text>
                                    <text x="10" y="40" fill="#38bdf8" font-size="10" font-family="monospace" id="sc-graph-formula-text">y = 1.0x + 0</text>
                                </svg>
                            </div>
                            <div class="sc-math-controls">
                                <div class="sc-math-slider-group">
                                    <div class="sc-math-slider-label">
                                        <span>Slope (m)</span>
                                        <span id="slider-m-val">1.0</span>
                                    </div>
                                    <input type="range" class="sc-math-slider" id="slider-m" min="-3" max="3" step="0.2" value="1.0" oninput="updateMathSandbox()">
                                </div>
                                <div class="sc-math-slider-group">
                                    <div class="sc-math-slider-label">
                                        <span>Intercept (c)</span>
                                        <span id="slider-c-val">0</span>
                                    </div>
                                    <input type="range" class="sc-math-slider" id="slider-c" min="-50" max="50" step="5" value="0" oninput="updateMathSandbox()">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sandbox 2: Code JavaScript Sandbox -->
                    <div class="sc-sandbox-pane" id="sandbox-pane-code">
                        <p style="font-size: 0.82rem; color:#64748B; margin-bottom: 16px;">
                            Write your algorithm loop or function expression, then execute it inside the simulated matrix console!
                        </p>
                        <div class="sc-code-editor-card">
                            <div class="sc-code-editor-header">
                                <div class="sc-code-window-dots">
                                    <div class="sc-code-window-dot" style="background:#ff5f56;"></div>
                                    <div class="sc-code-window-dot" style="background:#ffbd2e;"></div>
                                    <div class="sc-code-window-dot" style="background:#27c93f;"></div>
                                </div>
                                <span>remedial_sandbox.js</span>
                            </div>
                            <textarea class="sc-code-editor-textarea" id="sc-code-textarea" spellcheck="false">// Try changing the loop limit or calculation
let sum = 0;
for (let i = 1; i <= 5; i++) {
    sum += i;
    console.log("Iteration " + i + ": Current Sum = " + sum);
}
console.log("Success! Final Sum = " + sum);</textarea>
                            <button class="sc-code-btn-run" onclick="runCodeSandbox()">Run Sandbox Console</button>
                            <div class="sc-code-terminal" id="sc-code-terminal">> Ready to execute console logic...</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Conceptual Quiz assessment Card -->
        <div class="sc-quiz-card" id="sc-quiz-card">
            <h3 class="sc-quiz-header-title">
                <span>🧠</span> Conceptual Mastery Check
            </h3>
            
            <div id="sc-quiz-questions-container">
                <!-- Questions injected here by script -->
            </div>
            
            <button class="btn-verify-quiz" onclick="verifyStepQuiz()">
                Verify Answers & Complete Step
            </button>
        </div>

    </div>
</div>

<!-- ═══════════════════════════════════════
     LOADING OVERLAY FOR AI COMPILATION
════════════════════════════════════════ -->
<div class="rp-loader-overlay" id="loader-overlay">
    <div>
        <div class="rp-loader-spinner"></div>
        <h2 class="rp-loader-title">Synthesizing Learning Roadmaps...</h2>
        <p class="rp-loader-sub">
            LearnBridge AI is analyzing your assessment accuracy, processing speeds, and visual hesitation cues to compile the perfect 4-day study sprint.
        </p>
    </div>
</div>

<canvas id="sc-confetti-canvas" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; pointer-events: none; z-index: 2000; display: none;"></canvas>

<script>
    // Trigger loader screen on form submits
    document.getElementById('generate-form')?.addEventListener('submit', function() {
        document.getElementById('loader-overlay').style.display = 'flex';
    });
    document.getElementById('regen-form')?.addEventListener('submit', function() {
        document.getElementById('loader-overlay').style.display = 'flex';
    });

    let activeStepId = null;
    let activeDay = null;

    // AJAX client controller for checklist toggling
    function toggleStep(stepId, callback) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch("{{ route('remedial-path.toggle-step') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ step_id: stepId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const card = document.getElementById(`card-${stepId}`);
                const btn = document.getElementById(`btn-launch-${stepId}`);
                
                // Toggle card completed class
                if (data.is_completed) {
                    card.classList.add('completed');
                    if (btn) {
                        btn.classList.add('btn-launch-canvas-completed');
                        const textSpan = btn.querySelector('.btn-text-content');
                        if (textSpan) textSpan.innerText = 'Review Concept Canvas';
                    }
                } else {
                    card.classList.remove('completed');
                    if (btn) {
                        btn.classList.remove('btn-launch-canvas-completed');
                        const textSpan = btn.querySelector('.btn-text-content');
                        if (textSpan) textSpan.innerText = 'Launch Adaptive Study Canvas';
                    }
                }
                
                // Update dynamic progress trackers
                document.getElementById('progress-text').innerText = `${data.completed_steps.length} / {{ $totalSteps }} Steps Completed`;
                document.getElementById('progress-percent').innerText = `${data.progress}%`;
                document.getElementById('progress-bar-fill').style.width = `${data.progress}%`;
                
                if (callback) callback(data.is_completed);
            }
        })
        .catch(err => {
            console.error('Failed to toggle step state:', err);
        });
    }

    // --- Study Canvas Client Controllers ---
    const stepQuestions = {
        "day_1": [
            {
                q: "What is the primary visual interpretation of the derivative of a function?",
                options: [
                    "The total area enclosed beneath the line curve.",
                    "The instantaneous slope of the tangent line at a single point.",
                    "The absolute coordinates of the y-intercept crossing.",
                    "The average height of the horizontal axis boundary."
                ],
                correct: 1
            },
            {
                q: "If a line slope (m) is negative, what is the geometric direction of the line?",
                options: [
                    "It trends upwards from left to right.",
                    "It forms a perfect vertical parallel boundary.",
                    "It trends downwards from left to right.",
                    "It remains completely horizontal."
                ],
                correct: 2
            },
            {
                q: "Which parameter directly determines where the graph line crosses the vertical y-axis?",
                options: [
                    "The Intercept parameter (c)",
                    "The Slope parameter (m)",
                    "The input variable (x)",
                    "The dynamic area parameter (A)"
                ],
                correct: 0
            }
        ],
        "day_2": [
            {
                q: "When compiling an algorithm loop from 1 to 5, how many times will the instruction block execute?",
                options: [
                    "4 times",
                    "5 times",
                    "6 times",
                    "It loops infinitely"
                ],
                correct: 1
            },
            {
                q: "Why do we isolate variable inputs in complex engineering pipelines?",
                options: [
                    "To ensure output calculations remain static.",
                    "To speed up execution by skipping the compiler entirely.",
                    "To isolate error vectors and measure exact rate changes.",
                    "To eliminate the need for any y-intercept configurations."
                ],
                correct: 2
            },
            {
                q: "Which symbol represents strict equality verification in standard JavaScript expressions?",
                options: [
                    "=",
                    "==",
                    "===",
                    "!=="
                ],
                correct: 2
            }
        ],
        "day_3": [
            {
                q: "If the rate of change is zero, what state is the corresponding line in?",
                options: [
                    "Completely horizontal (flat)",
                    "Perfect vertical asymptote",
                    "Trending upward at a 45-degree angle",
                    "Discontinuous coordinate jump"
                ],
                correct: 0
            },
            {
                q: "What does the y-intercept (c) equal if a line crosses exactly at the origin coordinate (0,0)?",
                options: [
                    "c = 1",
                    "c = 0",
                    "c = -1",
                    "c is undefined"
                ],
                correct: 1
            },
            {
                q: "How can you verify that a mathematical coordinate point lies exactly on a graph line?",
                options: [
                    "Divide the intercept parameter by the slope parameters.",
                    "Substitute the coordinate values directly into the primary equation.",
                    "Estimate the coordinate line area using visually curved boundaries.",
                    "Increase the loop bounds of the JavaScript executor."
                ],
                correct: 1
            }
        ],
        "day_4": [
            {
                q: "What is the key benefit of analyzing problems through your tailored sensory learning style?",
                options: [
                    "It bypasses the need to take tests or assessments.",
                    "It optimizes active comprehension and speeds up retention.",
                    "It guarantees a perfect score on all future diagnostics.",
                    "It replaces standard mathematical formulas with visual sandboxes."
                ],
                correct: 1
            },
            {
                q: "In a physical sandbox simulator, what does changing a variable slider represent?",
                options: [
                    "Simulating a rate of change dynamically.",
                    "Re-migrating database schemas in real-time.",
                    "Changing the underlying compiler framework.",
                    "Authenticating a student user session."
                ],
                correct: 0
            },
            {
                q: "What is the ultimate goal of completing your AI-driven remedial roadmap?",
                options: [
                    "To memorize the exact answers to the 4-day quiz blocks.",
                    "To transition weak domain friction areas into mastered conceptual strengths.",
                    "To disable all future onboarding diagnostic filters.",
                    "To copy the static source code of the matrix console."
                ],
                correct: 1
            }
        ]
    };

    function openStudyCanvas(stepId, day, title, description, resourceType, resourceUrl, questionsJson) {
        // Prevent click bubbling
        event?.stopPropagation();
        event?.preventDefault();

        activeStepId = stepId;
        activeDay = day;

        // Set static fields
        document.getElementById('sc-header-day').innerText = day.toUpperCase();
        document.getElementById('sc-header-title').innerText = title;
        document.getElementById('sc-step-description').innerText = description;

        // Show customized learning style content panel matching user sensory profile
        const userStyle = "{{ $activePath->learning_style ?? 'Visual' }}";
        
        // Hide all styles first
        document.getElementById('vark-panel-Visual').style.display = 'none';
        document.getElementById('vark-panel-Auditory').style.display = 'none';
        document.getElementById('vark-panel-Reading').style.display = 'none';
        document.getElementById('vark-panel-Kinesthetic').style.display = 'none';

        // Show matched user style panel
        const targetPanel = document.getElementById(`vark-panel-${userStyle}`);
        if (targetPanel) {
            targetPanel.style.display = 'block';
            document.getElementById('sc-vark-icon').innerText = 
                userStyle === 'Visual' ? '👁️' :
                userStyle === 'Auditory' ? '🎧' :
                userStyle === 'Reading' ? '📖' : '🛠️';
        }

        // Initialize active study style sandboxes/waveform values
        if (userStyle === 'Kinesthetic') {
            updateMathSandbox();
        } else if (userStyle === 'Auditory') {
            // Reset player progress state
            audioProgress = 0;
            document.getElementById('sc-audio-progress-fill').style.width = '0%';
            document.getElementById('sc-audio-time-current').innerText = '0:00';
            if (audioPlaying) toggleAudioPodcast();
        }

        // Parse questions from db
        let rawQuestions = [];
        if (questionsJson) {
            try {
                rawQuestions = JSON.parse(questionsJson);
            } catch (e) {
                console.error("Failed to parse dynamic quiz questions:", e);
            }
        }

        // Standardize questions format
        let questions = [];
        if (rawQuestions && rawQuestions.length > 0) {
            rawQuestions.forEach(q => {
                questions.push({
                    q: q.q || q.question_text,
                    options: q.options,
                    correct: q.correct !== undefined ? q.correct : q.correct_option
                });
            });
        } else {
            const dayKey = day.toLowerCase().replace(' ', '_');
            questions = stepQuestions[dayKey] || stepQuestions['day_1'];
        }

        // Inject dynamic mastery questions for the current step
        let qHtml = '';
        questions.forEach((q, qIdx) => {
            qHtml += `
                <div class="sc-quiz-question-block" data-q-idx="${qIdx}" data-correct="${q.correct}">
                    <div class="sc-quiz-question-text">${qIdx + 1}. ${q.q}</div>
                    <div class="sc-quiz-options">
                        ${q.options.map((opt, optIdx) => `
                            <button class="sc-quiz-option" data-opt-idx="${optIdx}" onclick="selectQuizOption(this, ${qIdx}, ${optIdx})">${opt}</button>
                        `).join('')}
                    </div>
                </div>
            `;
        });
        document.getElementById('sc-quiz-questions-container').innerHTML = qHtml;

        // Slide in panels
        document.getElementById('study-canvas-backdrop').classList.add('active');
        document.getElementById('study-canvas-panel').classList.add('active');
    }

    function closeStudyCanvas() {
        document.getElementById('study-canvas-backdrop').classList.remove('active');
        document.getElementById('study-canvas-panel').classList.remove('active');
        
        // Stop audio if active
        if (audioPlaying) {
            toggleAudioPodcast();
        }
    }

    // Visual nodes accordion
    function toggleVisualNode(nodeElement) {
        // Toggle active state
        const allNodes = document.querySelectorAll('.sc-visual-node');
        allNodes.forEach(n => n.classList.remove('active'));
        nodeElement.classList.add('active');
    }

    // Audio podcast guide controls
    let audioPlaying = false;
    let audioInterval = null;
    let audioProgress = 0;

    function toggleAudioPodcast() {
        const icon = document.getElementById('audio-play-icon');
        const waveBars = document.querySelectorAll('.sc-audio-wave-bar');
        
        audioPlaying = !audioPlaying;
        
        if (audioPlaying) {
            icon.innerHTML = `<rect x="6" y="4" width="4" height="16" fill="currentColor"></rect><rect x="14" y="4" width="4" height="16" fill="currentColor"></rect>`;
            
            // Start waveform animation
            waveBars.forEach(bar => bar.classList.add('playing'));
            
            // Sim progress
            audioInterval = setInterval(() => {
                audioProgress += 0.5;
                if (audioProgress >= 100) {
                    audioProgress = 0;
                    toggleAudioPodcast(); // Auto stop at end
                }
                document.getElementById('sc-audio-progress-fill').style.width = `${audioProgress}%`;
                
                // Calc time (3:14 total)
                const totalSec = 194;
                const currentSec = Math.floor((audioProgress / 100) * totalSec);
                const min = Math.floor(currentSec / 60);
                const sec = currentSec % 60;
                document.getElementById('sc-audio-time-current').innerText = `${min}:${sec < 10 ? '0' : ''}${sec}`;
            }, 500);
        } else {
            icon.innerHTML = `<polygon points="5 3 19 12 5 21 5 3"></polygon>`;
            waveBars.forEach(bar => bar.classList.remove('playing'));
            clearInterval(audioInterval);
        }
    }

    function seekAudioPodcast(event) {
        const track = event.currentTarget;
        const rect = track.getBoundingClientRect();
        const clickX = event.clientX - rect.left;
        const percent = (clickX / rect.width) * 100;
        
        audioProgress = percent;
        document.getElementById('sc-audio-progress-fill').style.width = `${percent}%`;
        
        const totalSec = 194;
        const currentSec = Math.floor((percent / 100) * totalSec);
        const min = Math.floor(currentSec / 60);
        const sec = currentSec % 60;
        document.getElementById('sc-audio-time-current').innerText = `${min}:${sec < 10 ? '0' : ''}${sec}`;
    }

    // Kinesthetic Sandbox Tab selector
    function switchSandboxTab(tabName) {
        const tabs = document.querySelectorAll('.sc-sandbox-tab');
        const panes = document.querySelectorAll('.sc-sandbox-pane');
        
        tabs.forEach(t => t.classList.remove('active'));
        panes.forEach(p => p.classList.remove('active'));
        
        if (tabName === 'math') {
            tabs[0].classList.add('active');
            document.getElementById('sandbox-pane-math').classList.add('active');
        } else {
            tabs[1].classList.add('active');
            document.getElementById('sandbox-pane-code').classList.add('active');
        }
    }

    // Kinesthetic coordinate slider updater
    function updateMathSandbox() {
        const m = parseFloat(document.getElementById('slider-m').value);
        const c = parseFloat(document.getElementById('slider-c').value);
        
        // Update val display
        document.getElementById('slider-m-val').innerText = m.toFixed(1);
        document.getElementById('slider-c-val').innerText = c;
        
        // SVG Coordinates translation: Center is 100, 100. Grid is 200x200.
        // y = mx + c line coordinate representation
        const x1 = 0;
        const y1 = 100 - (m * (x1 - 100) + (c * 1.5));
        const x2 = 200;
        const y2 = 100 - (m * (x2 - 100) + (c * 1.5));
        
        const line = document.getElementById('sc-graph-line');
        if (line) {
            line.setAttribute('x1', x1);
            line.setAttribute('y1', y1);
            line.setAttribute('x2', x2);
            line.setAttribute('y2', y2);
        }
        
        const interceptDot = document.getElementById('sc-graph-intercept-dot');
        if (interceptDot) {
            interceptDot.setAttribute('cy', 100 - (c * 1.5));
        }
        
        const textFormula = document.getElementById('sc-graph-formula-text');
        if (textFormula) {
            textFormula.innerText = `y = ${m.toFixed(1)}x + ${c}`;
        }
    }

    // Kinesthetic custom console compiler runner
    function runCodeSandbox() {
        const code = document.getElementById('sc-code-textarea').value;
        const terminal = document.getElementById('sc-code-terminal');
        terminal.innerText = "Executing console logic...\n";
        
        let logs = [];
        const customConsole = {
            log: function(...args) {
                logs.push(args.join(' '));
            }
        };
        
        try {
            // Executing inside a safe wrapped sandbox Function
            const runner = new Function('console', code);
            runner(customConsole);
            
            if (logs.length > 0) {
                terminal.innerText += logs.map(l => "> " + l).join('\n');
            } else {
                terminal.innerText += "> Success: Code compiled with no outputs.";
            }
        } catch (err) {
            terminal.innerText += "❌ Runtime Error: " + err.message;
        }
    }

    // Mastery Quiz selection
    function selectQuizOption(optElement, questionIndex, optionIndex) {
        const block = optElement.closest('.sc-quiz-question-block');
        const options = block.querySelectorAll('.sc-quiz-option');
        
        options.forEach(o => {
            o.classList.remove('selected');
            o.classList.remove('correct');
            o.classList.remove('incorrect');
        });
        
        optElement.classList.add('selected');
    }

    // Verify step questions correctness
    function verifyStepQuiz() {
        const questionBlocks = document.querySelectorAll('.sc-quiz-question-block');
        let allCorrect = true;
        let unanswered = false;

        questionBlocks.forEach(block => {
            const selectedOpt = block.querySelector('.sc-quiz-option.selected');
            if (!selectedOpt) {
                unanswered = true;
                return;
            }

            const chosenIdx = parseInt(selectedOpt.getAttribute('data-opt-idx'));
            const correctIdx = parseInt(block.getAttribute('data-correct'));

            // Clear state classes
            const options = block.querySelectorAll('.sc-quiz-option');
            options.forEach(o => {
                o.classList.remove('correct');
                o.classList.remove('incorrect');
            });

            if (chosenIdx === correctIdx) {
                selectedOpt.classList.add('correct');
            } else {
                allCorrect = false;
                selectedOpt.classList.add('incorrect');
                // Show right answer too
                const correctOpt = block.querySelector(`.sc-quiz-option[data-opt-idx="${correctIdx}"]`);
                if (correctOpt) correctOpt.classList.add('correct');
            }
        });

        if (unanswered) {
            alert('Please select an option for all three questions before submitting!');
            return;
        }

        if (allCorrect) {
            // Success! Trigger canvas confetti burst
            triggerConfetti();
            
            // Mark step as completed in Laravel Database via AJAX!
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch("{{ route('remedial-path.toggle-step') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ step_id: activeStepId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const card = document.getElementById(`card-${activeStepId}`);
                    const btn = document.getElementById(`btn-launch-${activeStepId}`);
                    
                    // Enforce completed state
                    if (data.is_completed) {
                        card.classList.add('completed');
                        if (btn) {
                            btn.classList.add('btn-launch-canvas-completed');
                            const textSpan = btn.querySelector('.btn-text-content');
                            if (textSpan) textSpan.innerText = 'Review Concept Canvas';
                        }
                    } else {
                        // Keep it completed on mastery check
                        toggleStep(activeStepId);
                    }
                    
                    // Update dynamic progress trackers
                    document.getElementById('progress-text').innerText = `${data.completed_steps.length} / {{ $totalSteps }} Steps Completed`;
                    document.getElementById('progress-percent').innerText = `${data.progress}%`;
                    document.getElementById('progress-bar-fill').style.width = `${data.progress}%`;

                    // Update header Level and XP
                    const levelElem = document.getElementById('header-user-level');
                    const xpElem = document.getElementById('header-user-xp');
                    if (levelElem) levelElem.innerText = data.level;
                    if (xpElem) xpElem.innerText = data.xp;

                    // Level Up alert
                    if (data.level_up_occurred) {
                        setTimeout(() => {
                            alert(`🌟 LEVEL UP! You reached Level ${data.level}! Keep it up! 🎉`);
                        }, 500);
                    }
                    
                    // Alert of mastery
                    setTimeout(() => {
                        alert('🌟 Mastery Assessment Passed! Day completed. Progress updated successfully!');
                        closeStudyCanvas();
                    }, 1500);
                }
            })
            .catch(err => {
                console.error('Failed to complete step:', err);
                setTimeout(() => {
                    alert('🌟 Mastery Assessment Passed! Day completed successfully!');
                    closeStudyCanvas();
                }, 1500);
            });

        } else {
            setTimeout(() => {
                alert('Friction Detected! Some answers were incorrect. We have highlighted the correct answers in Green and incorrect ones in Red to help you learn. Review the canvas materials above, then try again!');
            }, 100);
        }
    }

    // Interactive HTML5 Confetti burst simulation
    function triggerConfetti() {
        const canvas = document.getElementById('sc-confetti-canvas');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        canvas.style.display = 'block';
        
        let particles = [];
        const colors = ['#4f46e5', '#3b82f6', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6'];
        
        for (let i = 0; i < 120; i++) {
            particles.push({
                x: canvas.width / 2,
                y: canvas.height / 2,
                vx: (Math.random() - 0.5) * 15,
                vy: (Math.random() - 0.5) * 15 - 5,
                r: Math.random() * 6 + 4,
                color: colors[Math.floor(Math.random() * colors.length)],
                alpha: 1,
                decay: Math.random() * 0.015 + 0.01
            });
        }
        
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            let active = false;
            
            particles.forEach(p => {
                if (p.alpha > 0) {
                    active = true;
                    p.x += p.vx;
                    p.y += p.vy;
                    p.vy += 0.2; // gravity
                    p.alpha -= p.decay;
                    
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = p.color;
                    ctx.globalAlpha = p.alpha;
                    ctx.fill();
                }
            });
            
            if (active) {
                requestAnimationFrame(animate);
            } else {
                canvas.style.display = 'none';
            }
        }
        
        animate();
    }
</script>

</body>
</html>
