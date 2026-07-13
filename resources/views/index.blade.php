@extends('layouts.layout')
@section('content')
<style>
    /* ==========================================================================
       Daadigital — Bold Marketplace Theme (Bootstrap-based)
       ========================================================================== */

    .dd-page {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: #1a1a2e;
        background: #F7F7FB;
    }

    .dd-page * { box-sizing: border-box; }

    .dd-page a { text-decoration: none; }

    /* Defensive reset: this project's global theme CSS (style.css/test.css) sets
       its own !important-free but still competing heading colors in some places.
       Force every heading inside this page to inherit our design colors. */
    .dd-page h1, .dd-page h2, .dd-page h3, .dd-page h4, .dd-page h5, .dd-page h6 {
        margin: 0;
        color: inherit;
    }

    /* ---------- Section title ---------- */
    .dd-section {
        padding: 55px 0;
    }

    .dd-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dd-section-head h2 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #1a1a2e !important;
        letter-spacing: -0.5px;
    }

    .dd-eyebrow {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #6C5CE7;
        background: rgba(108, 92, 231, 0.1);
        padding: 4px 12px;
        border-radius: 20px;
        margin-bottom: 8px;
    }

    .dd-browse-all {
        font-weight: 700;
        font-size: 14px;
        color: #6C5CE7;
        border: 2px solid #6C5CE7;
        padding: 8px 20px;
        border-radius: 30px;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .dd-browse-all:hover {
        background: #6C5CE7;
        color: #fff;
    }

    /* ---------- Hero ---------- */
    .dd-hero {
        background: linear-gradient(120deg, #1B0F3A 0%, #3D1A6B 45%, #6C2BD9 100%);
        position: relative;
        overflow: hidden;
    }

    .dd-hero::before {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(255,61,129,0.35) 0%, rgba(255,61,129,0) 70%);
        top: -150px;
        right: -100px;
        border-radius: 50%;
        pointer-events: none;
    }

    .dd-hero::after {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(46,134,255,0.25) 0%, rgba(46,134,255,0) 70%);
        bottom: -180px;
        left: -80px;
        border-radius: 50%;
        pointer-events: none;
    }

    .dd-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        padding: 70px 60px;
        gap: 40px;
    }

    .dd-hero-left {
        flex: 1 1 460px;
        color: #fff;
    }

    .dd-hero-badge {
        display: inline-block;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 16px;
        border-radius: 30px;
        margin-bottom: 18px;
    }

    .dd-hero-left h1 {
        font-size: 44px;
        font-weight: 800;
        line-height: 1.18;
        margin-bottom: 10px;
        letter-spacing: -1px;
        color: #ffffff !important;
    }

    .dd-hero-left h1 span {
        background: linear-gradient(120deg, #FF9CD4, #FFD36E);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
    }

    .dd-hero-left p.dd-hero-sub {
        color: rgba(255,255,255,0.75);
        font-size: 16.5px;
        margin-top: 16px;
        max-width: 480px;
        line-height: 1.6;
    }

    .dd-hero-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .dd-hero-tags span {
        font-size: 12.5px;
        font-weight: 700;
        color: #fff;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        padding: 6px 14px;
        border-radius: 20px;
    }

    .dd-search-form {
        margin-top: 26px;
        max-width: 480px;
    }

    .dd-search-form .input-group {
        background: #fff;
        border-radius: 50px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    .dd-search-form .form-control {
        border: none;
        padding: 16px 22px;
        font-size: 15px;
        box-shadow: none;
    }

    .dd-search-form .form-control:focus {
        box-shadow: none;
    }

    .dd-search-btn {
        background: linear-gradient(120deg, #FF3D81, #FF6B35);
        border: none;
        color: #fff;
        padding: 0 26px;
        font-weight: 700;
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    /* ---------- Hero illustrated slider ---------- */
    .dd-hero-right {
        flex: 1 1 380px;
        max-width: 460px;
        margin: 0 auto;
        position: relative;
    }

    .dd-hero-slider {
        border-radius: 22px;
    }

    .dd-hero-slider .slick-dots {
        bottom: -34px;
    }

    .dd-hero-slider .slick-dots li button:before {
        color: #fff;
        opacity: 0.4;
        font-size: 9px;
    }

    .dd-hero-slider .slick-dots li.slick-active button:before {
        opacity: 1;
        color: #FF9CD4;
    }

    .dd-mock-card {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.14);
        border-radius: 22px;
        padding: 22px;
        backdrop-filter: blur(6px);
        position: relative;
    }

    .dd-mock-chrome {
        display: flex;
        gap: 6px;
        margin-bottom: 14px;
    }

    .dd-mock-chrome span {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255,255,255,0.25);
    }

    .dd-mock-chrome span:nth-child(1) { background: #FF6B6B; }
    .dd-mock-chrome span:nth-child(2) { background: #FFD36E; }
    .dd-mock-chrome span:nth-child(3) { background: #6BFFB8; }

    /* Website template mock */
    .dd-mock-web {
        background: #fff;
        border-radius: 12px;
        padding: 14px;
    }

    .dd-mock-web .hero-block {
        height: 70px;
        border-radius: 8px;
        background: linear-gradient(120deg, #6C5CE7, #FF3D81);
        margin-bottom: 10px;
    }

    .dd-mock-web .card-row {
        display: flex;
        gap: 8px;
    }

    .dd-mock-web .card-row div {
        flex: 1;
        height: 46px;
        border-radius: 6px;
        background: #F0F0F7;
    }

    /* App template mock */
    .dd-mock-app {
        display: flex;
        justify-content: center;
    }

    .dd-mock-phone {
        width: 160px;
        background: #fff;
        border-radius: 20px;
        padding: 10px;
        box-shadow: 0 10px 24px rgba(0,0,0,0.25);
    }

    .dd-mock-phone .phone-bar {
        height: 8px;
        width: 50px;
        border-radius: 4px;
        background: #F0F0F7;
        margin: 0 auto 10px;
    }

    .dd-mock-phone .phone-header {
        height: 34px;
        border-radius: 8px;
        background: linear-gradient(120deg, #2E86FF, #6C5CE7);
        margin-bottom: 8px;
    }

    .dd-mock-phone .phone-line {
        height: 28px;
        border-radius: 6px;
        background: #F0F0F7;
        margin-bottom: 8px;
    }

    /* Code mock */
    .dd-mock-code {
        background: #14141F;
        border-radius: 12px;
        padding: 16px;
        font-family: 'Courier New', monospace;
        font-size: 12.5px;
        line-height: 1.9;
    }

    .dd-mock-code .c1 { color: #FF9CD4; }
    .dd-mock-code .c2 { color: #6BFFB8; }
    .dd-mock-code .c3 { color: #6ED0FF; }
    .dd-mock-code .c4 { color: #FFD36E; }
    .dd-mock-code .cm { color: #6c6c80; }

    /* Digital goods mock */
    .dd-mock-goods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .dd-mock-goods div {
        aspect-ratio: 1/1;
        border-radius: 10px;
    }

    .dd-mock-goods div:nth-child(1) { background: linear-gradient(140deg,#6C5CE7,#A66CFF); }
    .dd-mock-goods div:nth-child(2) { background: linear-gradient(140deg,#FF6B35,#FF3D81); }
    .dd-mock-goods div:nth-child(3) { background: linear-gradient(140deg,#00C48C,#00E0A4); }
    .dd-mock-goods div:nth-child(4) { background: linear-gradient(140deg,#2E86FF,#5DA8FF); }
    .dd-mock-goods div:nth-child(5) { background: linear-gradient(140deg,#FFD36E,#FF9CD4); }
    .dd-mock-goods div:nth-child(6) { background: linear-gradient(140deg,#A66CFF,#6ED0FF); }

    .dd-mock-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 16px;
    }

    .dd-mock-label span.name {
        color: #fff;
        font-weight: 800;
        font-size: 15px;
    }

    .dd-mock-label span.badge-pill {
        background: rgba(255,255,255,0.12);
        color: #FFD36E;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
    }

    .dd-mock-sticker {
        position: absolute;
        background: #fff;
        border-radius: 14px;
        padding: 8px 14px;
        box-shadow: 0 10px 24px rgba(0,0,0,0.25);
        font-size: 12.5px;
        font-weight: 800;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 6px;
        z-index: 3;
    }

    .dd-mock-sticker.top { top: -14px; right: 10px; }
    .dd-mock-sticker.bottom { bottom: 40px; left: -16px; }

    /* ---------- Recent activity ticker ---------- */
    .dd-ticker-wrap {
        background: #fff;
        border-bottom: 1px solid #F0F0F7;
        padding: 14px 0;
        overflow: hidden;
        position: relative;
    }

    .dd-ticker-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 800;
        color: #1a1a2e;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0 20px 0 24px;
        white-space: nowrap;
        flex: 0 0 auto;
        border-right: 1px solid #F0F0F7;
        margin-right: 20px;
    }

    .dd-ticker-viewport {
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .dd-ticker-track {
        display: flex;
        gap: 34px;
        white-space: nowrap;
        animation: dd-ticker-scroll 32s linear infinite;
    }

    .dd-ticker-wrap:hover .dd-ticker-track {
        animation-play-state: paused;
    }

    @keyframes dd-ticker-scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    .dd-ticker-item {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        color: #4a4a5e;
    }

    .dd-ticker-item img {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .dd-ticker-item strong {
        color: #1a1a2e;
    }

    .dd-ticker-item .dd-ticker-time {
        color: #a0a0b8;
        font-size: 12px;
    }
    .dd-category-section {
        background: #fff;
    }

    .dd-cat-scroll {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        padding-bottom: 10px;
        scroll-snap-type: x mandatory;
    }

    .dd-cat-scroll::-webkit-scrollbar { height: 6px; }
    .dd-cat-scroll::-webkit-scrollbar-thumb { background: #e0e0f0; border-radius: 10px; }

    .dd-cat-tile {
        flex: 0 0 200px;
        scroll-snap-align: start;
        background: linear-gradient(160deg, #F3F0FF 0%, #FFF0F6 100%);
        border-radius: 18px;
        padding: 18px;
        position: relative;
        transition: transform .25s ease, box-shadow .25s ease;
        border: 1px solid #ECE7FF;
        display: flex;
        flex-direction: column;
    }

    .dd-cat-tile:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 30px rgba(108,92,231,0.18);
    }

    .dd-cat-tile .dd-cat-img-wrap {
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 14px;
        aspect-ratio: 1/1;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 22px;
    }

    .dd-cat-tile .dd-cat-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .dd-cat-tile h2 { margin: 0; }

    .dd-cat-tile .tile-title {
        font-size: 17px;
        font-weight: 800;
        color: #1a1a2e !important;
    }

    .dd-cat-tile .tile-title:hover { color: #6C5CE7; }

    .dd-cat-tile .tile-subtitle {
        font-size: 13px;
        color: #6c6c80;
        margin: 4px 0 12px;
    }

    .dd-cat-tile .tile-links {
        display: flex;
        gap: 10px;
        margin-top: auto;
        flex-wrap: wrap;
    }

    .dd-cat-tile .tile-link {
        font-size: 11.5px;
        font-weight: 700;
        color: #6C5CE7;
        background: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .dd-cat-tile .tile-link:hover {
        background: #6C5CE7;
        color: #fff;
    }

    /* ---------- Product cards ---------- */
    .dd-product-item {
        margin-bottom: 26px;
    }

    .dd-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(20,20,50,0.06);
        transition: transform .22s ease, box-shadow .22s ease;
        height: 100%;
        display: block;
        border: 1px solid #F0F0F7;
    }

    .dd-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 34px rgba(20,20,50,0.14);
    }

    .dd-card-media {
        position: relative;
        aspect-ratio: 4/3;
        overflow: hidden;
        background: #F0F0F7;
    }

    .dd-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .dd-card:hover .dd-card-media img {
        transform: scale(1.08);
    }

    .dd-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.3px;
        padding: 6px 12px;
        border-radius: 20px;
        color: #fff;
        z-index: 3;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
    }

    .dd-badge-featured { background: linear-gradient(120deg,#6C5CE7,#A66CFF); }
    .dd-badge-topsell   { background: linear-gradient(120deg,#FF6B35,#FF3D81); }
    .dd-badge-free      { background: linear-gradient(120deg,#00C48C,#00E0A4); }
    .dd-badge-new       { background: linear-gradient(120deg,#2E86FF,#5DA8FF); }
    .dd-badge-sale      { background: linear-gradient(120deg,#FF3D57,#FF7A3D); }

    .dd-price {
        position: absolute;
        bottom: 12px;
        left: 12px;
        background: rgba(20,20,40,0.85);
        color: #fff;
        font-weight: 800;
        font-size: 14px;
        padding: 6px 14px;
        border-radius: 20px;
        z-index: 3;
        backdrop-filter: blur(4px);
    }

    .dd-price .dd-old-price {
        text-decoration: line-through;
        color: #ffb3c1;
        font-weight: 500;
        font-size: 12px;
        margin-right: 6px;
    }

    .dd-wish {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 5;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255,255,255,0.95) !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        color: #FF3D81 !important;
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        cursor: pointer;
        transition: transform .15s ease;
    }

    .dd-wish:hover { transform: scale(1.08); }

    .dd-wish.active { color: #fff !important; background: #FF3D81 !important; }

    .dd-card-actions {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        display: flex !important;
        flex-wrap: nowrap;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 14px 10px 12px;
        margin: 0 !important;
        list-style: none !important;
        background: linear-gradient(0deg, rgba(10,10,20,0.65), rgba(10,10,20,0));
        opacity: 0;
        transform: translateY(10px);
        transition: all .25s ease;
        z-index: 4;
    }

    .dd-card:hover .dd-card-actions {
        opacity: 1;
        transform: translateY(0);
    }

    .dd-card-actions a {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 50% !important;
        background: #fff !important;
        color: #1a1a2e !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: all .2s ease;
    }

    .dd-card-actions a:hover {
        background: #6C5CE7 !important;
        color: #fff !important;
        transform: translateY(-2px);
    }

    .dd-card-body {
        padding: 16px 16px 18px;
    }

    .dd-cat-name {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #6C5CE7;
        background: rgba(108,92,231,0.08);
        padding: 3px 10px;
        border-radius: 12px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .dd-card-body h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a2e !important;
        margin-bottom: 8px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        min-height: 42px;
    }

    .dd-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        color: #6c6c80;
    }

    .dd-card-meta a {
        color: #6C5CE7;
        font-weight: 600;
    }

    .dd-sales-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
        color: #6c6c80;
    }

    .dd-card-price-row {
        margin-top: 10px;
        font-weight: 800;
        font-size: 16px;
        color: #1a1a2e;
    }

    .dd-download-btn {
        display: block;
        width: 100%;
        text-align: center;
        margin-top: 12px;
        padding: 9px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        transition: all .2s ease;
    }

    .dd-download-btn.primary {
        background: linear-gradient(120deg,#6C5CE7,#8A6CFF);
        color: #fff;
    }

    .dd-download-btn.primary:hover { opacity: 0.9; color: #fff; }

    .dd-download-btn.secondary {
        background: #F0F0F7;
        color: #1a1a2e;
    }

    .dd-download-btn.secondary:hover { background: #E4E4F0; }

    /* ---------- Flash sale ---------- */
    .dd-flash-section {
        background: linear-gradient(120deg, #1B0F3A, #4A1A6B);
        border-radius: 24px;
        padding: 45px;
        margin: 0 15px;
        position: relative;
        overflow: hidden;
    }

    .dd-flash-section .dd-section-head h2,
    .dd-flash-section .dd-eyebrow {
        color: #fff !important;
    }

    .dd-flash-section .dd-eyebrow {
        background: rgba(255,255,255,0.15);
        color: #FFD36E !important;
    }

    .dd-flash-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 28px;
    }

    .dd-category-btn {
        background: rgba(255,255,255,0.08);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.2);
        padding: 9px 20px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 13px;
        transition: all .2s ease;
        cursor: pointer;
    }

    .dd-category-btn:hover {
        background: rgba(255,255,255,0.18);
        color: #fff;
    }

    .dd-category-btn.active {
        background: linear-gradient(120deg,#FF3D81,#FF6B35);
        border-color: transparent;
        color: #fff;
    }

    .dd-flash-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
    }

    .dd-flash-dates {
        border-top: 1px dashed #eee;
        margin-top: 10px;
        padding-top: 10px;
        font-size: 12.5px;
        color: #6c6c80;
    }

    .dd-flash-dates strong { color: #1a1a2e; }

    .dd-flash-price-row {
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dd-flash-price-row .old {
        text-decoration: line-through;
        color: #ff8a9b;
        font-weight: 600;
    }

    .dd-flash-price-row .new {
        color: #00C48C;
        font-weight: 800;
        font-size: 18px;
    }

    /* ---------- Weekly best split ---------- */
    .dd-weekly-promo {
        background: linear-gradient(160deg, #FFF4E5, #FFE8F0);
        border-radius: 20px;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        height: 100%;
    }

    .dd-weekly-promo h3 {
        font-size: 26px;
        font-weight: 800;
        color: #1a1a2e !important;
        margin-bottom: 10px;
    }

    .dd-weekly-promo p {
        color: #6c6c80;
        margin-bottom: 18px;
    }

    .dd-btn-solid {
        background: linear-gradient(120deg,#FF3D81,#FF6B35);
        color: #fff;
        font-weight: 700;
        padding: 12px 26px;
        border-radius: 30px;
        display: inline-block;
        transition: transform .2s ease;
    }

    .dd-btn-solid:hover {
        transform: translateY(-2px);
        color: #fff;
    }

    /* ---------- Blog ---------- */
    .dd-blog-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(20,20,50,0.06);
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .dd-blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 30px rgba(20,20,50,0.12);
    }

    .dd-blog-card .dd-card-media { aspect-ratio: 16/9; }

    .dd-blog-body { padding: 18px 20px 22px; }

    .dd-blog-tags {
        display: flex;
        gap: 14px;
        font-size: 12px;
        color: #a0a0b8;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .dd-blog-body h4 {
        font-size: 17px;
        font-weight: 800;
        color: #1a1a2e !important;
        margin-bottom: 8px;
    }

    .dd-blog-body h4:hover { color: #6C5CE7; }

    .dd-blog-body p {
        color: #6c6c80;
        font-size: 14px;
        margin: 0;
    }

    /* ---------- Why us section ---------- */
    .dd-why {
        background: #fff;
        border-radius: 24px;
        padding: 55px;
        margin: 0 15px;
    }

    .dd-why h2 {
        font-weight: 800;
        font-size: 30px;
        letter-spacing: -0.5px;
        margin-bottom: 30px;
        color: #1a1a2e !important;
    }

    .dd-why-item {
        display: flex;
        gap: 16px;
        margin-bottom: 26px;
    }

    .dd-why-icon {
        flex: 0 0 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(120deg, #6C5CE7, #A66CFF);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .dd-why-item h5 {
        font-weight: 700;
        margin-bottom: 4px;
        color: #1a1a2e !important;
    }

    .dd-why-item p {
        color: #6c6c80;
        margin: 0;
        font-size: 14.5px;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991px) {
        .dd-hero-inner { padding: 45px 30px; }
        .dd-hero-left h1 { font-size: 32px; }
        .dd-flash-section, .dd-why { margin: 0; border-radius: 0; padding: 30px 20px; }
    }

    @media (max-width: 767px) {
        .dd-hero-right { max-width: 320px; }
        .dd-ticker-label { display: none; }
    }
</style>

<div class="dd-page">

    <!-- Hero Section -->
    <section class="dd-hero">
        <div class="dd-hero-inner">
            <div class="dd-hero-left">
                <span class="dd-hero-badge">🚀 Pakistan's Digital Marketplace</span>
                <h1>Website, mobile &amp; <span>digital products</span> — built by creators like you</h1>
                <p class="dd-hero-sub">Daadigital is the marketplace to buy and sell website templates, mobile app kits, plugins, code and digital goods — all in one place.</p>
                <form action="{{ route('search.product') }}" method="post" class="dd-search-form">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search 'wordpress'" id="search" name="search" aria-label="Search 'wordpress'" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="dd-search-btn" id="basic-addon2" type="submit"><i class="ti-search"></i></button>
                        </div>
                    </div>
                </form>
                <div class="dd-hero-tags">
                    <span>Website Templates</span>
                    <span>Mobile Apps</span>
                    <span>Plugins &amp; Code</span>
                    <span>Digital Goods</span>
                </div>
            </div>

            <div class="dd-hero-right">
                <div class="dd-mock-sticker top">⭐ Best Seller</div>
                <div class="dd-mock-sticker bottom">🔥 Trending Now</div>

                <div class="dd-hero-slider">
                    <div class="dd-mock-card">
                        <div class="dd-mock-chrome"><span></span><span></span><span></span></div>
                        <div class="dd-mock-web">
                            <div class="hero-block"></div>
                            <div class="card-row">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        <div class="dd-mock-label">
                            <span class="name">Website Templates</span>
                            <span class="badge-pill">Popular</span>
                        </div>
                    </div>

                    <div class="dd-mock-card">
                        <div class="dd-mock-chrome"><span></span><span></span><span></span></div>
                        <div class="dd-mock-app">
                            <div class="dd-mock-phone">
                                <div class="phone-bar"></div>
                                <div class="phone-header"></div>
                                <div class="phone-line"></div>
                                <div class="phone-line"></div>
                                <div class="phone-line" style="width:70%;"></div>
                            </div>
                        </div>
                        <div class="dd-mock-label">
                            <span class="name">Mobile App Templates</span>
                            <span class="badge-pill">New</span>
                        </div>
                    </div>

                    <div class="dd-mock-card">
                        <div class="dd-mock-chrome"><span></span><span></span><span></span></div>
                        <div class="dd-mock-code">
                            <div><span class="c1">function</span> <span class="c3">initApp</span>() {</div>
                            <div>&nbsp;&nbsp;<span class="c4">const</span> user = <span class="c3">getUser</span>();</div>
                            <div>&nbsp;&nbsp;<span class="cm">// render dashboard</span></div>
                            <div>&nbsp;&nbsp;<span class="c2">render</span>(user);</div>
                            <div>}</div>
                        </div>
                        <div class="dd-mock-label">
                            <span class="name">Plugins &amp; Code</span>
                            <span class="badge-pill">Dev Picks</span>
                        </div>
                    </div>

                    <div class="dd-mock-card">
                        <div class="dd-mock-chrome"><span></span><span></span><span></span></div>
                        <div class="dd-mock-goods">
                            <div></div><div></div><div></div>
                            <div></div><div></div><div></div>
                        </div>
                        <div class="dd-mock-label">
                            <span class="name">Game &amp; Digital Assets</span>
                            <span class="badge-pill">Fresh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Activity Ticker -->
    @if($histories->count() > 0)
    <div class="dd-ticker-wrap">
        <div class="d-flex align-items-center">
            <span class="dd-ticker-label"><span class="dd-live-dot" style="width:6px;height:6px;background:#00C48C;border-radius:50%;display:inline-block;"></span> Live Activity</span>
            <div class="dd-ticker-viewport">
                <div class="dd-ticker-track">
                    @foreach($histories as $history)
                    <span class="dd-ticker-item">
                        @php $images = unserialize($history->product->images); @endphp
                        @if (!empty($images) && is_array($images) && count($images) > 0)
                        <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Product Image">
                        @else
                        <img src="https://i.ibb.co/h9c1Y1n/OWLS.png" alt="Product Image">
                        @endif
                        <span><strong>{{ $history->product_name }}</strong> — {{ $history->comment }}</span>
                        <span class="dd-ticker-time">{{ $history->created_at->diffForHumans() }}</span>
                    </span>
                    @endforeach
                </div>
                <div class="dd-ticker-track" aria-hidden="true">
                    @foreach($histories as $history)
                    <span class="dd-ticker-item">
                        @php $images = unserialize($history->product->images); @endphp
                        @if (!empty($images) && is_array($images) && count($images) > 0)
                        <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Product Image">
                        @else
                        <img src="https://i.ibb.co/h9c1Y1n/OWLS.png" alt="Product Image">
                        @endif
                        <span><strong>{{ $history->product_name }}</strong> — {{ $history->comment }}</span>
                        <span class="dd-ticker-time">{{ $history->created_at->diffForHumans() }}</span>
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Trending Categories -->
    <section class="dd-section dd-category-section">
        <div class="container-fluid">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">Explore</span>
                    <h2>Trending Categories</h2>
                </div>
            </div>
            <div class="dd-cat-scroll">
                @foreach ($subcategories as $category)
                <div class="dd-cat-tile">
                    <a class="dd-cat-img-wrap" title="View {{ $category->subcategory_name }}" href="{{ route('categories.products', ['slug' => $category->slug]) }}">
                        <img src="{{ asset('Upload/category/' . $category->subcategory_image) }}" alt="{{ $category->subcategory_name }}" loading="lazy">
                    </a>
                    <h2>
                        <a class="tile-title" title="View {{ $category->subcategory_name }}" href="{{ route('categories.products', ['slug' => $category->slug]) }}">
                            {{ $category->subcategory_name }}
                        </a>
                    </h2>
                    @if($category->subcategory_tagline)
                    <p class="tile-subtitle">{{ $category->subcategory_tagline }}</p>
                    @endif
                    <div class="tile-links">
                        <a class="tile-link" title="Newest {{ $category->subcategory_name }}" href="{{ route('categories.products', ['slug' => $category->slug, 'sort' => 'date']) }}">Newest</a>
                        <a class="tile-link" title="Bestselling {{ $category->subcategory_name }}" href="{{ route('categories.products', ['slug' => $category->slug, 'sort' => 'sale']) }}">Bestsellers</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Listings -->
    <section class="dd-section">
        <div class="container-fluid">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">Handpicked</span>
                    <h2>Featured Listings</h2>
                </div>
                <a href="#" class="dd-browse-all">Browse All</a>
            </div>
            <div class="row">
                @foreach ($featureProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 dd-product-item">
                    <div class="dd-card">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="dd-card-media">
                                @php $images = unserialize($product->images); @endphp
                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                @else
                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                @endif

                                <span class="dd-badge dd-badge-featured">Featured</span>

                                <div class="dd-price">
                                    @if($product->flash_sale==1)
                                    <span class="dd-old-price">${{ $product->regular_price }}</span>${{ $product->flashsale_price }}
                                    @else
                                    ${{ $product->regular_price }}
                                    @endif
                                </div>

                                @if($product->isWishlist())
                                <span class="dd-wish active" onclick="event.preventDefault(); removeFromWishlist({{ $product->id }})"><i class="fa fa-heart"></i></span>
                                @else
                                <span class="dd-wish" onclick="event.preventDefault(); addToWishlist({{ $product->id }})"><i class="fa fa-heart-o"></i></span>
                                @endif

                                <div class="dd-card-actions">
                                    <a href="{{ route('cart.add',$product->id) }}" title="Add to Cart"><i class="fa fa-shopping-cart"></i></a>
                                    <a href="{{ $product->url }}" target="_blank" title="Quick View"><i class="fa fa-eye"></i></a>
                                </div>
                            </div>
                        </a>
                        <div class="dd-card-body">
                            <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                            <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                            <div class="dd-card-meta">
                                <span class="dd-sales-tag"><i class="fa fa-bolt"></i> {{ $product->sales }} sales</span>
                                <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Top Selling -->
    <section class="dd-section" style="background:#fff;">
        <div class="container-fluid">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">Crowd Favorites</span>
                    <h2>Top Selling Products</h2>
                </div>
                <a href="#" class="dd-browse-all">Browse All</a>
            </div>
            <div class="row">
                @foreach ($topSellProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 dd-product-item">
                    <div class="dd-card">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="dd-card-media">
                                @php $images = unserialize($product->images); @endphp
                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                @else
                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                @endif

                                <span class="dd-badge dd-badge-topsell">🔥 Top Seller</span>

                                <div class="dd-price">
                                    @if($product->flash_sale==1)
                                    <span class="dd-old-price">${{ $product->regular_price }}</span>${{ $product->flashsale_price }}
                                    @else
                                    ${{ $product->regular_price }}
                                    @endif
                                </div>

                                @if($product->isWishlist())
                                <span class="dd-wish active" onclick="event.preventDefault(); removeFromWishlist({{ $product->id }})"><i class="fa fa-heart"></i></span>
                                @else
                                <span class="dd-wish" onclick="event.preventDefault(); addToWishlist({{ $product->id }})"><i class="fa fa-heart-o"></i></span>
                                @endif

                                <div class="dd-card-actions">
                                    <a href="{{ route('cart.add',$product->id) }}" title="Add to Cart"><i class="fa fa-shopping-cart"></i></a>
                                    <a href="{{ $product->url }}" target="_blank" title="Quick View"><i class="fa fa-eye"></i></a>
                                </div>
                            </div>
                        </a>
                        <div class="dd-card-body">
                            <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                            <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                            <div class="dd-card-meta">
                                <span class="dd-sales-tag"><i class="fa fa-bolt"></i> {{ $product->sales }} sales</span>
                                <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Freemium Listings -->
    <section class="dd-section" id="freemuim">
        <div class="container-fluid">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">On the house</span>
                    <h2>Freemium Listings</h2>
                </div>
            </div>
            <div class="row">
                @foreach ($freeProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 dd-product-item">
                    <div class="dd-card">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="dd-card-media">
                                @php $images = unserialize($product->images); @endphp
                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                @else
                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                @endif

                                <span class="dd-badge dd-badge-free">Weekly Free</span>

                                @if($product->isWishlist())
                                <span class="dd-wish active" onclick="event.preventDefault(); removeFromWishlist({{ $product->id }})"><i class="fa fa-heart"></i></span>
                                @else
                                <span class="dd-wish" onclick="event.preventDefault(); addToWishlist({{ $product->id }})"><i class="fa fa-heart-o"></i></span>
                                @endif
                            </div>
                        </a>
                        <div class="dd-card-body">
                            <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                            <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                            <div class="dd-card-meta">
                                <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                            </div>
                            @auth
                            <a href="{{ Str::startsWith($product->mainfile, 'http') ? $product->mainfile : asset($product->mainfile) }}" class="dd-download-btn primary" id="downloadButton" data-product-id="{{ $product->id }}" data-product-name="{{ $product->productname }}">Download</a>
                            @else
                            <a href="{{ route('login') }}" class="dd-download-btn secondary" id="loginButton">Sign Up for Download</a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- New Released -->
    <section class="dd-section" style="background:#fff;">
        <div class="container-fluid">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">Fresh drops</span>
                    <h2>New Released</h2>
                </div>
                <a href="#" class="dd-browse-all">Browse All</a>
            </div>
            <div class="row">
                @foreach ($newProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 dd-product-item">
                    <div class="dd-card">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="dd-card-media">
                                @php $images = unserialize($product->images); @endphp
                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                @else
                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                @endif

                                <span class="dd-badge dd-badge-new">New</span>

                                <div class="dd-price">
                                    @if($product->flash_sale==1)
                                    <span class="dd-old-price">${{ $product->regular_price }}</span>${{ $product->flashsale_price }}
                                    @else
                                    ${{ $product->regular_price }}
                                    @endif
                                </div>

                                @if($product->isWishlist())
                                <span class="dd-wish active" onclick="event.preventDefault(); removeFromWishlist({{ $product->id }})"><i class="fa fa-heart"></i></span>
                                @else
                                <span class="dd-wish" onclick="event.preventDefault(); addToWishlist({{ $product->id }})"><i class="fa fa-heart-o"></i></span>
                                @endif

                                <div class="dd-card-actions">
                                    <a href="{{ route('cart.add',$product->id) }}" title="Add to Cart"><i class="fa fa-shopping-cart"></i></a>
                                    <a href="{{ $product->url }}" target="_blank" title="Quick View"><i class="fa fa-eye"></i></a>
                                </div>
                            </div>
                        </a>
                        <div class="dd-card-body">
                            <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                            <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                            <div class="dd-card-meta">
                                <span class="dd-sales-tag"><i class="fa fa-bolt"></i> {{ $product->sales }} sales</span>
                                <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Flash Sale -->
    <section class="dd-section">
        <div class="dd-flash-section">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">⚡ Limited time</span>
                    <h2>Flash Sale</h2>
                </div>
            </div>

            <div class="dd-flash-filters">
                <a href="#" data-category-slug="all" class="dd-category-btn active">All</a>
                @foreach ($categories as $category)
                <a href="#" data-category-slug="{{ $category->slug }}" class="dd-category-btn">{{ $category->category_name }}</a>
                @endforeach
            </div>

            <div id="product-list-container" class="row">
                @foreach ($flashproducts as $product)
                <div class="col-lg-4 col-md-6 dd-product-item">
                    <div class="dd-card dd-flash-card">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="dd-card-media">
                                @php $images = unserialize($product->images); @endphp
                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                @else
                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                @endif

                                <span class="dd-badge dd-badge-sale">Sale</span>

                                @if($product->isWishlist())
                                <span class="dd-wish active" onclick="event.preventDefault(); removeFromWishlist({{ $product->id }})"><i class="fa fa-heart"></i></span>
                                @else
                                <span class="dd-wish" onclick="event.preventDefault(); addToWishlist({{ $product->id }})"><i class="fa fa-heart-o"></i></span>
                                @endif

                                <div class="dd-card-actions">
                                    <a href="{{ route('cart.add',$product->id) }}" title="Add to Cart"><i class="fa fa-shopping-cart"></i></a>
                                    <a href="{{ $product->url }}" target="_blank" title="Quick View"><i class="fa fa-eye"></i></a>
                                </div>
                            </div>
                        </a>
                        <div class="dd-card-body">
                            <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                            <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                            <div class="dd-card-meta">
                                <span class="dd-sales-tag"><i class="fa fa-bolt"></i> {{ $product->sales }} sales</span>
                                <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                            </div>
                            <div class="dd-flash-dates">
                                <strong>From:</strong> {{ \Carbon\Carbon::parse($product->flashsale_date)->format('d M Y') }}
                                &nbsp;·&nbsp;
                                <strong>To:</strong> {{ \Carbon\Carbon::parse($product->flashsale_expiry)->format('d M Y') }}
                            </div>
                            <div class="dd-flash-price-row">
                                <span class="old">${{ number_format($product->regular_price, 2) }}</span>
                                <span class="new">${{ number_format($product->flashsale_price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Weekly Best -->
    <section class="dd-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="dd-weekly-promo">
                        <span class="dd-eyebrow">This week</span>
                        <h3>Best Selling WordPress Themes</h3>
                        <p>Check out this week's best web themes &amp; templates, picked by our community.</p>
                        <a href="#" class="dd-btn-solid">View More Best Sellers</a>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="row">
                        @foreach ($weeklyproducts as $product)
                        <div class="col-md-6 dd-product-item">
                            <div class="dd-card">
                                <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                                    <div class="dd-card-media">
                                        @php $images = unserialize($product->images); @endphp
                                        @if (!empty($images) && is_array($images) && count($images) > 0)
                                        <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                                        @else
                                        <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                                        @endif
                                        <span class="dd-wish"><i class="fa fa-heart-o"></i></span>
                                        <div class="dd-card-actions">
                                    <a href="{{ route('cart.add',$product->id) }}" title="Add to Cart"><i class="fa fa-shopping-cart"></i></a>
                                    <a href="{{ $product->url }}" target="_blank" title="Quick View"><i class="fa fa-eye"></i></a>
                                </div>
                                    </div>
                                </a>
                                <div class="dd-card-body">
                                    <span class="dd-cat-name">{{ $product->category->category_name }}</span>
                                    <h5><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" style="color:inherit;">{{ $product->productname }}</a></h5>
                                    <div class="dd-card-meta">
                                        <span class="dd-sales-tag"><i class="fa fa-bolt"></i> {{ $product->sales }} sales</span>
                                        <a href="{{ route('seller.profile',$product->user->username) }}">{{ $product->user->username }}</a>
                                    </div>
                                    <div class="dd-card-price-row">${{ $product->regular_price }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function() {
            function loadProductsByCategory(categorySlug) {
                $.ajax({
                    type: 'GET',
                    url: '/get-products-by-category/' + categorySlug,
                    success: function(data) {
                        $('#product-list-container').html(data);
                    },
                    error: function(error) {
                        console.log('Error fetching products:', error);
                    }
                });
            }

            $('.dd-category-btn').on('click', function(e) {
                e.preventDefault();
                $('.dd-category-btn').removeClass('active');
                $(this).addClass('active');
                var categorySlug = $(this).data('category-slug');
                loadProductsByCategory(categorySlug);
            });
        });
    </script>

    <!-- Latest Blog -->
    <section class="dd-section" style="background:#fff;">
        <div class="container">
            <div class="dd-section-head">
                <div>
                    <span class="dd-eyebrow">From the blog</span>
                    <h2>Latest Articles</h2>
                </div>
            </div>
            <div class="row">
                @foreach ($blogs as $blog)
                <div class="col-lg-4 col-md-6 dd-product-item">
                    <div class="dd-blog-card">
                        <a href="{{ route('blogs.details', ['slug' => $blog->post_slug]) }}">
                            <div class="dd-card-media">
                                <img src="{{ asset('images/post_images/'.$blog->featured_image) }}" alt="{{ $blog->post_title }}">
                            </div>
                        </a>
                        <div class="dd-blog-body">
                            <div class="dd-blog-tags">
                                <span><i class="fa fa-calendar-o"></i> {{ $blog->created_at->format('M d, Y') }}</span>
                                <span><i class="fa fa-comment-o"></i> {{ $blog->allComments->count() }}</span>
                            </div>
                            <a href="{{ route('blogs.details', ['slug' => $blog->post_slug]) }}" style="color:inherit;">
                                <h4>{{ $blog->post_title }}</h4>
                            </a>
                            <p>
                                @php
                                $contentWords = str_word_count(strip_tags($blog->post_content), 1);
                                $limitedContent = implode(' ', array_slice($contentWords, 0, 15));
                                if (count($contentWords) > 15) {
                                    $limitedContent .= '...';
                                }
                                echo $limitedContent;
                                @endphp
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Daadigital -->
    <section class="dd-section">
        <div class="dd-why">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="dd-eyebrow">Why Daadigital</span>
                    <h2>Discover why millions of people deal on Daadigital</h2>

                    <div class="dd-why-item">
                        <div class="dd-why-icon"><i class="ti-search"></i></div>
                        <div>
                            <h5>Browse all types of products</h5>
                            <p>Discover products you didn't know existed — from sneaker bots and software to templates and courses.</p>
                        </div>
                    </div>

                    <div class="dd-why-item">
                        <div class="dd-why-icon"><i class="ti-headphone-alt"></i></div>
                        <div>
                            <h5>Get customer support</h5>
                            <p>Navigating this world is hard. We're here to make sure you're in the best hands.</p>
                        </div>
                    </div>

                    <div class="dd-why-item">
                        <div class="dd-why-icon"><i class="ti-settings"></i></div>
                        <div>
                            <h5>Manage your memberships</h5>
                            <p>Manage your digital subscriptions and memberships in one place.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-center mt-4 mt-md-0">
                    <img src="{{ asset('images/glob.png') }}" alt="Daadigital" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    document.getElementById("downloadButton") && document.getElementById("downloadButton").addEventListener("click", function(event) {
        event.preventDefault();

        var fileUrl = this.getAttribute("href");
        var productId = this.getAttribute("data-product-id");
        var productName = this.getAttribute("data-product-name");

        var downloadLink = document.createElement("a");
        downloadLink.href = fileUrl;
        downloadLink.download = fileUrl.split("/").pop();

        fetch("{{ route('log.download') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    product_name: productName
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                }
            })
            .catch(error => console.error('Error:', error));
    });
</script>
@endsection