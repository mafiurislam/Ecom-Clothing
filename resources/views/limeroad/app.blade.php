<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111827">
    <title>MDX Fashion - অনলাইন ফ্যাশন শপিং | শাড়ি, কুর্তি, ড্রেস ও ট্রেন্ডি পোশাক</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,800;1,900&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --lr-pink: {{ $settings['primary_color'] ?? '#D3145A' }};
            --lr-coral: #E05A5A;
            --lr-lime: {{ $settings['accent_color'] ?? '#99CC33' }};
            --lr-bg: {{ $settings['bg_color'] ?? '#EEEEEE' }};
            --lr-card: #FFFFFF;
            --lr-text: #212121;
            --lr-muted: #757575;
            --lr-border: #E0E0E0;
            --main-container: 1320px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            max-width: 100vw;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
            background: var(--lr-bg);
            color: var(--lr-text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        img {
            max-width: 100%;
            display: block;
        }

        /* =====================================================
           1. EXACT LIMEROAD WHITE STICKY TOP HEADER BAR
           ===================================================== */
        .lr-top-header {
            position: sticky;
            top: 0;
            z-index: 500;
            background: #FFFFFF;
            height: 58px;
            width: 100%;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        .lr-header-container {
            max-width: var(--main-container);
            height: 100%;
            margin: 0 auto;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .lr-header-left {
            display: flex;
            align-items: center;
            height: 100%;
            gap: 24px;
        }

        .lr-brand-logo {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-style: italic;
            font-weight: 900;
            font-size: 27px;
            color: #000000;
            text-decoration: none;
            letter-spacing: -0.6px;
            line-height: 1;
            user-select: none;
            padding-right: 6px;
        }

        .lr-primary-nav {
            display: flex;
            align-items: center;
            height: 100%;
            gap: 4px;
        }
        .lr-nav-item {
            position: static;
            height: 100%;
            display: flex;
            align-items: center;
        }
        .lr-nav-link {
            height: 100%;
            display: inline-flex;
            align-items: center;
            padding: 0 15px;
            font-size: 13px;
            font-weight: 700;
            color: #212121;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 4px solid transparent;
            transition: border-color 0.15s, color 0.15s;
        }
        .lr-nav-link:hover,
        .lr-nav-item:hover > .lr-nav-link,
        .lr-nav-link.active {
            border-bottom-color: var(--lr-pink);
            color: var(--lr-pink);
        }
        .lr-nav-link.offers-color {
            color: #D85757;
        }
        .lr-nav-link.vmart-color {
            color: #E11B5A;
        }

        /* =====================================================
           2. 5-COLUMN MEGA MENU DROPDOWN WITH GREY PILL HEADERS
              (Instant Open on Menu Hover & Instant Close on Blank Display)
           ===================================================== */
        .mega-page-dimmer {
            position: fixed;
            top: 58px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.48);
            display: none;
            z-index: 480;
            pointer-events: auto;
        }
        .mega-page-dimmer.active {
            display: block;
        }
        .mega-dropdown-box {
            position: fixed;
            top: 58px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 1220px;
            max-height: 78vh;
            overflow-y: auto;
            background: #FFFFFF;
            padding: 22px 28px 28px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.22);
            display: none;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px;
            z-index: 495;
        }
        .lr-nav-item.mega-open > .lr-nav-link {
            border-bottom-color: var(--lr-pink);
            color: var(--lr-pink);
        }
        .lr-nav-item.mega-open > .mega-dropdown-box {
            display: grid;
        }
        .mega-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .mega-pill-heading {
            display: inline-block;
            align-self: flex-start;
            background: #EFEFEF;
            color: #212121;
            font-size: 12.5px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 5px;
            margin-bottom: 10px;
            margin-top: 12px;
            text-decoration: none;
        }
        .mega-pill-heading:first-child {
            margin-top: 0;
        }
        .mega-links-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding-left: 4px;
        }
        .mega-links-list a {
            text-decoration: none;
            color: #4A4A4A;
            font-size: 12.5px;
            font-weight: 400;
            line-height: 1.35;
        }
        .mega-links-list a:hover {
            color: var(--lr-pink);
            font-weight: 500;
        }

        /* =====================================================
           3. TOP-RIGHT UTILITY ICONS + PROFILE POPOVER
           ===================================================== */
        .lr-header-right {
            display: flex;
            align-items: center;
            height: 100%;
            gap: 26px;
        }
        .lr-util-item {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #212121;
            background: none;
            border: none;
            border-bottom: 4px solid transparent;
            cursor: pointer;
            gap: 3px;
            padding: 4px 6px 0;
        }
        .lr-util-item:hover {
            border-bottom-color: var(--lr-pink);
        }
        .lr-util-item span.u-label {
            font-size: 10.5px;
            font-weight: 400;
            color: #333333;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .util-badge {
            position: absolute;
            top: 4px;
            right: -2px;
            background: var(--lr-pink);
            color: #fff;
            font-size: 9.5px;
            font-weight: 800;
            min-width: 16px;
            height: 16px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        .profile-popover-wrap {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
        }
        .profile-popover {
            position: absolute;
            top: 58px;
            right: 0;
            width: 315px;
            background: #FFFFFF;
            border-radius: 0 0 6px 6px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.22);
            padding: 22px 24px;
            display: none;
            z-index: 600;
            text-align: left;
            cursor: default;
        }
        .profile-popover-wrap:hover .profile-popover,
        .profile-popover-wrap.open .profile-popover {
            display: block;
        }
        .profile-popover-wrap:hover > .lr-util-item {
            border-bottom-color: var(--lr-pink);
        }
        .pp-welcome {
            font-size: 14px;
            font-weight: 700;
            color: #212121;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .pp-sub {
            font-size: 13.5px;
            color: #555555;
            margin-top: 4px;
        }
        .pp-login-btn {
            display: inline-block;
            margin-top: 14px;
            margin-bottom: 18px;
            background: linear-gradient(90deg, #D81B60 0%, #F4511E 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 5px;
            padding: 9px 20px;
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: 0.6px;
            cursor: pointer;
            text-transform: uppercase;
        }
        .pp-divider {
            height: 1px;
            background: #EEEEEE;
            margin: 14px 0;
        }
        .pp-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .pp-links a, .pp-links button {
            background: none;
            border: none;
            text-align: left;
            font-size: 12.5px;
            color: #616161;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            cursor: pointer;
            padding: 0;
        }
        .pp-links a:hover, .pp-links button:hover {
            color: var(--lr-pink);
        }
        .pp-hindi-pill {
            display: inline-block;
            background: #808080;
            color: #FFFFFF;
            border: none;
            border-radius: 16px;
            padding: 4px 16px;
            font-size: 13px;
            cursor: pointer;
        }

        /* =====================================================
           4. SUB-HEADER TABS & 14 CIRCULAR CATEGORY BUBBLES
              (Strictly Contained Inside Main Container)
           ===================================================== */
        .lr-subnav-section {
            max-width: 1140px;
            width: 100%;
            margin: 0 auto;
            padding: 14px 16px 6px;
            overflow: hidden;
        }
        .sub-gender-tabs {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 14px;
            padding-left: 88px;
        }
        .sub-gender-tab {
            font-size: 12.5px;
            font-weight: 500;
            color: #9E9E9E;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding-bottom: 3px;
            border-bottom: 2px solid transparent;
        }
        .sub-gender-tab.active {
            color: #212121;
            border-bottom-color: var(--lr-lime);
        }

        .bubbles-row-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            overflow-x: auto;
            padding-bottom: 6px;
            scrollbar-width: none;
        }
        .bubbles-row-wrap::-webkit-scrollbar { display: none; }

        .my-feed-bubble-group {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }
        .my-feed-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
        }
        .my-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            border: 1.8px solid var(--lr-lime);
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        .my-circle-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #FDEEF2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: 700;
            color: #212121;
        }
        .my-vertical-divider {
            width: 1px;
            height: 58px;
            background: #CCCCCC;
        }

        .cat-bubble-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            width: 64px;
            flex-shrink: 0;
            cursor: pointer;
            transition: transform 0.15s;
        }
        .cat-bubble-item:hover {
            transform: translateY(-2px);
        }
        .cat-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #FFFFFF;
            overflow: hidden;
            position: relative;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 2px solid #FFFFFF;
        }
        .cat-bubble-item.active .cat-circle {
            border-color: var(--lr-pink);
        }
        .cat-circle img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .bubble-label {
            margin-top: 7px;
            font-size: 9.5px;
            font-weight: 500;
            color: #333333;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 66px;
        }
        .cat-bubble-item.active .bubble-label {
            color: var(--lr-pink);
            font-weight: 700;
        }

        .bubbles-scrollbar-track {
            width: 88%;
            height: 8px;
            background: #BDBDBD;
            border-radius: 1px;
            margin: 4px 0 14px 4px;
        }

        /* =====================================================
           5. 2-UP PROMOTIONAL BANNERS (STRICT CONTAINER BOUNDS)
           ===================================================== */
        .banners-strip-wrap {
            max-width: 1080px;
            width: 100%;
            margin: 0 auto 20px;
            padding: 0 16px;
            overflow: hidden;
        }
        .banners-two-up {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
        }
        .promo-banner-card {
            position: relative;
            width: 100%;
            height: 205px;
            min-width: 0;
            border-radius: 2px;
            overflow: hidden;
            cursor: pointer;
            background: #D7CCC8;
        }
        .promo-banner-card img.banner-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .banner-left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(78, 65, 58, 0.94) 0%, rgba(78, 65, 58, 0.68) 55%, rgba(0,0,0,0) 100%);
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #FFFFFF;
        }
        .banner-left-overlay .b-pink-title {
            font-size: 25px;
            font-weight: 700;
            color: #F8BBD0;
            line-height: 1.05;
        }
        .banner-left-overlay .b-white-title {
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.15;
            margin-bottom: 4px;
        }
        .banner-left-overlay .b-sub {
            font-size: 11px;
            color: #E0E0E0;
            margin-bottom: 10px;
        }
        .banner-pink-box {
            align-self: flex-start;
            background: #F8C8D4;
            color: #3E1C24;
            padding: 5px 14px;
            border-radius: 5px;
            text-align: center;
        }
        .banner-pink-box b {
            font-size: 19px;
            font-weight: 900;
            display: block;
            line-height: 1;
        }
        .banner-pink-box span {
            font-size: 10px;
            font-weight: 600;
        }
        .banner-dots {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 5px;
        }
        .banner-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255,255,255,0.75);
        }
        .banner-dot.active {
            background: var(--lr-lime);
        }

        /* =====================================================
           6. EXACT 4-COLUMN "By Ankita Manot / LIMEROAD EXCLUSIVE STOR"
              4-PHOTO COLLAGE CARDS GRID (Screenshot 2, 3, 7 & New Screenshot)
              Strictly Contained Inside Main Container (Zero Overflow!)
           ===================================================== */
        .lr-feed-container {
            max-width: var(--main-container);
            width: 100%;
            margin: 0 auto;
            padding: 0 16px 48px;
            overflow: hidden;
        }
        .stories-four-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
        }
        .lr-story-card {
            background: #FFFFFF;
            border-radius: 6px;
            padding: 10px 10px 12px;
            border: 1px solid #E4E4E4;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            min-width: 0;
            width: 100%;
            overflow: hidden;
        }
        .story-author-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            padding: 0 2px;
            min-width: 0;
        }
        .story-author-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .story-author-text {
            font-size: 11.5px;
            color: #888888;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .story-author-text b {
            color: #212121;
            font-weight: 700;
        }

        /* 4-Photo Collage Inside Each Card:
           Left Main Vertical Image (2fr) + Right 3 Stacked Thumbnails (1fr)
           Using strict CSS Grid + position:absolute images so zero overflow is guaranteed! */
        .story-collage-box {
            display: grid;
            grid-template-columns: minmax(0, 2.05fr) minmax(0, 1fr);
            gap: 5px;
            height: 325px;
            width: 100%;
            min-width: 0;
            overflow: hidden;
            cursor: pointer;
        }
        .story-main-photo {
            position: relative;
            width: 100%;
            height: 100%;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
            background: #F4F4F4;
        }
        .story-main-photo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.25s ease;
        }
        .lr-story-card:hover .story-main-photo img {
            transform: scale(1.02);
        }
        .story-right-thumbs {
            display: grid;
            grid-template-rows: repeat(3, minmax(0, 1fr));
            gap: 5px;
            width: 100%;
            height: 100%;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
        }
        .story-thumb-item {
            position: relative;
            width: 100%;
            height: 100%;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
            background: #F4F4F4;
        }
        .story-thumb-item img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .story-plus-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.32);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        /* Bottom Row of Card: "LIMEROAD EXCLUSIVE STOR" + Pink Outline Heart + Share Icon */
        .story-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 11px;
            margin-top: auto;
            min-width: 0;
            gap: 6px;
        }
        .story-footer-title {
            font-size: 11.5px;
            font-weight: 400;
            color: #212121;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
            min-width: 0;
        }
        .story-footer-icons {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .story-icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1px;
            transition: transform 0.15s;
        }
        .story-icon-btn:hover {
            transform: scale(1.12);
        }
        .story-icon-btn.liked svg {
            fill: var(--lr-pink);
        }

        /* Floating Scroll-To-Top Circle Button (Bottom Right) */
        .scroll-top-fab {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 300;
            color: #424242;
        }

        .search-modal-bar {
            position: fixed;
            top: 58px;
            left: 0;
            right: 0;
            background: #FFFFFF;
            padding: 16px 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            z-index: 550;
            display: none;
            justify-content: center;
        }
        .search-modal-bar.open { display: flex; }

        @media (max-width: 1024px) {
            .stories-four-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .banners-two-up {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* =====================================================================
           EXACT LIMEROAD MOBILE APP UI (MATCHING 00:00 - 02:30 VIDEO 1:1)
           Desktop (>768px) keeps the desktop website untouched;
           Mobile (<=768px) switches seamlessly to the exact Mobile App UI!
           ===================================================================== */
        .mobile-app-root {
            display: none;
        }
        @media (max-width: 768px) {
            .lr-top-header,
            .lr-subnav-section,
            .banners-strip-wrap,
            .lr-feed-container,
            .scroll-top-fab,
            .lr-desktop-footer,
            footer {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                overflow: hidden !important;
            }
            html, body {
                background: #FFFFFF !important;
            }
            .mobile-app-root {
                display: block;
                width: 100%;
                max-width: 100vw;
                min-height: 100vh;
                background: #FFFFFF;
                padding-bottom: 68px;
                overflow-x: hidden;
            }
        }

        /* Mobile App Top Bar (00:00 - 00:08) */
        .m-topbar {
            position: sticky;
            top: 0;
            z-index: 400;
            background: #FFFFFF;
            height: 54px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #F3F4F6;
        }
        .m-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .m-MenuBtn {
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #111;
        }
        .m-logo-stack {
            display: flex;
            flex-direction: column;
            text-decoration: none;
        }
        .m-logo-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 900;
            font-size: 22px;
            color: #000;
            line-height: 1;
            letter-spacing: -0.4px;
        }
        .m-logo-sub {
            font-size: 9.5px;
            color: #6B7280;
            font-weight: 400;
            margin-top: 2px;
        }
        .m-topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .m-icon-btn {
            background: none;
            border: none;
            color: #111;
            cursor: pointer;
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Rounded Search Pill (00:00 - 00:04) */
        .m-search-wrap {
            padding: 8px 14px 10px;
            background: #FFFFFF;
        }
        .m-search-pill {
            display: flex;
            align-items: center;
            height: 42px;
            border: 1px solid #D1D5DB;
            border-radius: 24px;
            padding: 0 14px;
            background: #FFFFFF;
            gap: 10px;
        }
        .m-search-pill input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 13.5px;
            color: #111;
            background: transparent;
        }
        .m-search-pill .m-s-divider {
            width: 1px;
            height: 18px;
            background: #D1D5DB;
        }

        /* Gender Pill Tabs: Women | Men | Girls | Boys with LimeRoad Signature Green Animation */
        .m-gender-bar {
            background: #F4F9E9;
            padding: 8px 12px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            border-top: 1px solid #E5E7EB;
            border-bottom: 1px solid #E5E7EB;
        }
        .m-gender-pill {
            text-align: center;
            padding: 8px 4px;
            font-size: 13.5px;
            font-weight: 700;
            color: #4B5563;
            border-radius: 24px;
            border: 1.2px solid #E5E7EB;
            background: #FFFFFF;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .m-gender-pill.active {
            background: linear-gradient(135deg, #84CC16 0%, #65A30D 100%) !important;
            border-color: #65A30D !important;
            color: #FFFFFF !important;
            font-weight: 900;
            box-shadow: 0 4px 12px rgba(132, 204, 22, 0.45);
            transform: scale(1.04);
        }

        /* Voice Search Listening Animation */
        @keyframes pulseMic {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .mic-listening {
            animation: pulseMic 1.2s infinite;
            background: #D1FAE5 !important;
            border-radius: 50%;
        }

        /* Voice Search Modal & Wave Animations */
        .voice-mic-outer {
            position: relative;
            width: 104px;
            height: 104px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .voice-mic-btn {
            position: relative;
            z-index: 3;
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: linear-gradient(135deg, #059669 0%, #10B981 100%);
            border: 3.5px solid #FFFFFF;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.45);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .voice-mic-btn.listening {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.6);
            transform: scale(1.06);
        }
        .voice-wave {
            position: absolute;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.28);
            pointer-events: none;
            z-index: 1;
            width: 100%;
            height: 100%;
            transform: scale(0.9);
            opacity: 0;
        }
        .voice-mic-outer.active .voice-wave-1 {
            animation: voiceWavePulse 1.8s infinite cubic-bezier(0, 0.2, 0.8, 1);
        }
        .voice-mic-outer.active .voice-wave-2 {
            animation: voiceWavePulse 1.8s infinite cubic-bezier(0, 0.2, 0.8, 1) 0.6s;
        }
        @keyframes voiceWavePulse {
            0% { transform: scale(0.85); opacity: 0.85; background: rgba(16, 185, 129, 0.4); }
            100% { transform: scale(2.4); opacity: 0; background: rgba(16, 185, 129, 0); }
        }
        .voice-chips-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }
        .voice-chip {
            background: #F3F4F6;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 6px 12px;
            font-size: 11.5px;
            color: #374151;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .voice-chip:hover, .voice-chip:active {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #065F46;
            transform: translateY(-1px);
        }

        /* Sub-Category Cutout Thumbnails Row (All, Winter, Sweatshirts, Shackets, Jeans) */
        .m-subcats-row {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 10px 14px 0;
            background: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
            scrollbar-width: none;
        }
        .m-subcats-row::-webkit-scrollbar { display: none; }
        .m-subcat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 62px;
            cursor: pointer;
            padding-bottom: 8px;
            border-bottom: 3px solid transparent;
            text-decoration: none;
        }
        .m-subcat-item.active {
            border-bottom-color: #84CC16;
        }
        .m-subcat-thumb {
            width: 56px;
            height: 60px;
            border-radius: 10px;
            background: #F3F8EA;
            overflow: hidden;
            position: relative;
        }
        .m-subcat-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-subcat-label {
            margin-top: 5px;
            font-size: 11.5px;
            color: #374151;
            font-weight: 500;
            max-width: 64px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
        }
        .m-subcat-item.active .m-subcat-label {
            font-weight: 700;
            color: #111;
        }

        /* Sticky 5-Square Sub-Category Bar on Scroll (00:08 - 00:44) */
        .m-sticky-catstrip {
            position: sticky;
            top: 54px;
            z-index: 350;
            background: #FFFFFF;
            padding: 8px 10px;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            border-bottom: 1px solid #E5E7EB;
            scrollbar-width: none;
        }
        .m-sticky-catstrip::-webkit-scrollbar { display: none; }
        .m-sq-cat {
            min-width: 66px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
        }
        .m-sq-cat-img {
            width: 62px;
            height: 62px;
            border-radius: 6px;
            background: #F3F4F6;
            overflow: hidden;
        }
        .m-sq-cat-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-sq-cat span {
            margin-top: 4px;
            font-size: 10.5px;
            color: #1F2937;
            text-align: center;
            line-height: 1.15;
            font-weight: 500;
        }

        /* Mobile Hero Editorial Banner (00:00 - 00:05, 01:12, 01:27) */
        .m-hero-box {
            position: relative;
            width: 100%;
            height: 360px;
            overflow: hidden;
            background: #27272A;
        }
        .m-hero-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.05) 30%, rgba(0,0,0,0.72) 100%);
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: #FFFFFF;
        }
        .m-hero-tag {
            align-self: flex-start;
            background: rgba(0,0,0,0.55);
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 12px;
            letter-spacing: 0.6px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .m-hero-title {
            font-family: Georgia, serif;
            font-size: 34px;
            font-weight: 700;
            line-height: 1.05;
            margin-bottom: 6px;
        }
        .m-hero-sub {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            opacity: 0.95;
        }
        .m-hero-btn {
            align-self: flex-start;
            background: #84CC16;
            color: #111827;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }
        .m-lime-ticker {
            background: #A3E635;
            color: #111827;
            font-size: 9.5px;
            font-weight: 800;
            padding: 6px 10px;
            white-space: nowrap;
            overflow: hidden;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* 3-Column Category Offer Grid (00:06, 01:17, 01:28) */
        .m-cat-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding: 12px;
            background: #FFFFFF;
        }
        .m-cg-card {
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }
        .m-cg-img {
            width: 100%;
            height: 125px;
            border-radius: 6px;
            overflow: hidden;
            background: #F3F4F6;
        }
        .m-cg-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-cg-name {
            font-size: 11px;
            color: #374151;
            margin-top: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .m-cg-offer {
            font-size: 11.5px;
            font-weight: 800;
            color: #111827;
        }

        /* LimeRoad EXCLUSIVE Neon Banner + Editorial Banners (00:06 - 00:08, 01:29) */
        .m-exclusive-header {
            background: linear-gradient(90deg, #84CC16 0%, #A3E635 50%, #84CC16 100%);
            padding: 12px 16px;
            text-align: center;
            color: #111827;
        }
        .m-exclusive-header h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 900;
            font-size: 24px;
            line-height: 1;
        }
        .m-exclusive-header .m-ex-sub {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-top: 2px;
        }
        .m-exclusive-header .m-ex-pill {
            display: inline-block;
            margin-top: 4px;
            font-size: 9.5px;
            font-weight: 800;
            border-bottom: 1.5px solid #111;
        }
        .m-editorial-card {
            position: relative;
            width: 100%;
            height: 200px;
            margin-bottom: 6px;
            overflow: hidden;
            cursor: pointer;
        }
        .m-editorial-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-editorial-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.05) 35%, rgba(0,0,0,0.72) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding-bottom: 14px;
            color: #FFFFFF;
        }
        .m-editorial-overlay h4 {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-shadow: 0 2px 8px rgba(0,0,0,0.5);
        }
        .m-editorial-btn {
            margin-top: 6px;
            background: #FFFFFF;
            color: #111827;
            font-size: 10.5px;
            font-weight: 800;
            padding: 4px 14px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Mobile 2-Column Product Cards with Rating Pill, Best Price & Color Swatch Dots (00:09 - 00:44) */
        .m-prod-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding: 10px;
            background: #FFFFFF;
        }
        .m-prod-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #FFFFFF;
        }
        .m-prod-imgbox {
            position: relative;
            width: 100%;
            height: 240px;
            border-radius: 8px;
            overflow: hidden;
            background: #F3F4F6;
        }
        .m-prod-imgbox img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .m-rating-badge {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: #ECFDF5;
            color: #065F46;
            font-size: 10.5px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
        }
        .m-rating-badge.amber {
            background: #FFFBEB;
            color: #92400E;
        }
        .m-prod-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-top: 7px;
        }
        .m-prod-name {
            font-size: 12px;
            color: #374151;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
        }
        .m-prod-price-row {
            display: flex;
            align-items: baseline;
            gap: 5px;
            margin-top: 3px;
            flex-wrap: wrap;
        }
        .m-prod-price-row b {
            font-size: 14px;
            color: #111827;
        }
        .m-prod-price-row del {
            font-size: 11.5px;
            color: #9CA3AF;
        }
        .m-prod-price-row span.m-disc {
            font-size: 11.5px;
            color: #92400E;
            font-weight: 700;
        }
        .m-best-price-row {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 3px;
            font-size: 11.5px;
            font-weight: 700;
            color: #4338CA;
        }
        .m-bp-icon {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #E0E7FF;
            color: #4338CA;
            font-size: 9.5px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .m-color-dots {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 6px;
        }
        .m-cdot {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            border: 1px solid #D1D5DB;
        }
        .m-cdot.active {
            outline: 1.5px solid #374151;
            outline-offset: 1px;
        }

        /* Mobile Community Look Card ("Kriti 16,414 followers" - 01:58 - 02:01) */
        .m-kriti-look-card {
            background: #FFFFFF;
            padding: 12px;
            border-top: 6px solid #F3F4F6;
            border-bottom: 6px solid #F3F4F6;
        }
        .m-kriti-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .m-kriti-header img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
        }
        .m-kriti-collage {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 6px;
            height: 270px;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Floating Bottom-Right GREEN FRIDAY Mini PiP Card (00:00 - 02:08) */
        .m-pip-promo {
            position: fixed;
            bottom: 70px;
            right: 12px;
            width: 86px;
            height: 58px;
            border-radius: 6px;
            background: #111827;
            box-shadow: 0 4px 14px rgba(0,0,0,0.35);
            z-index: 380;
            overflow: hidden;
            border: 1.5px solid #84CC16;
            cursor: pointer;
        }
        .m-pip-close {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(0,0,0,0.75);
            color: #fff;
            border: none;
            font-size: 10px;
            line-height: 1;
            z-index: 5;
        }

        /* Dark Charcoal Left Hamburger Drawer (00:56 - 01:01) */
        .m-dark-drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 800;
            display: none;
        }
        .m-dark-drawer-backdrop.open { display: block; }
        .m-dark-drawer {
            width: 82%;
            max-width: 320px;
            height: 100%;
            background: #1C1C1E;
            color: #FFFFFF;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .m-dd-header {
            padding: 16px;
            border-bottom: 1px solid #2C2C2E;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .m-dd-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #E5E7EB;
            color: #65A30D;
            font-family: Georgia, serif;
            font-weight: 900;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .m-dd-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 16px;
            border-bottom: 1px solid #2C2C2E;
            color: #F3F4F6;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            background: none;
            border-left: none;
            border-right: none;
            border-top: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
        .m-dd-item-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .m-dd-circle-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #E5E7EB;
            color: #1C1C1E;
            font-size: 13px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Sticky 5-Tab Bottom Navigation Bar: Home | Store | Categories | Offers | Bag */
        .m-bottom-tabs {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #FFFFFF;
            border-top: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 450;
        }
        .m-btab {
            flex: 1;
            border: none;
            background: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            cursor: pointer;
            color: #6B7280;
            font-size: 10.5px;
            font-weight: 500;
        }
        .m-btab-icon-pill {
            padding: 3px 14px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.15s;
        }
        .m-btab.active {
            color: #111827;
            font-weight: 700;
        }
        .m-btab.active .m-btab-icon-pill {
            background: #D9F99D;
            color: #365314;
        }

        /* Floating WhatsApp Helpline Button */
        .floating-whatsapp-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 18px rgba(37, 211, 102, 0.45);
            z-index: 550;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
        }
        .floating-whatsapp-btn:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 24px rgba(37, 211, 102, 0.65);
        }
        @media (max-width: 900px) {
            .floating-whatsapp-btn {
                bottom: 74px;
                right: 14px;
                width: 48px;
                height: 48px;
            }
        }

        /* WhatsApp Order Button for Cards and PDP */
        .m-wa-order-btn {
            width: 100%;
            margin-top: 6px;
            background: #25D366;
            color: #FFFFFF !important;
            border: none;
            border-radius: 6px;
            padding: 7px 10px;
            font-size: 11.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(37, 211, 102, 0.28);
            transition: background 0.15s, transform 0.1s;
            text-decoration: none;
            box-sizing: border-box;
        }
        .m-wa-order-btn:hover {
            background: #1EBE5D;
            transform: translateY(-1px);
        }
        .m-wa-order-btn:active {
            transform: scale(0.98);
        }
        .btn-wa-order-full {
            width: 100%;
            background: #25D366;
            color: #FFFFFF !important;
            border: none;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(37, 211, 102, 0.35);
            margin-top: 10px;
            transition: background 0.15s, transform 0.1s;
            box-sizing: border-box;
        }
        .btn-wa-order-full:hover {
            background: #1EBE5D;
            transform: translateY(-1px);
        }



        /* Mobile Screen Views (Home / Store / Categories / Offers / SignIn / MobilePDP) */
        .m-screen-view {
            display: none;
        }
        .m-screen-view.active {
            display: block;
        }

        /* =====================================================
           SLIDE-OVER SHEETS (PDP, LOGIN, CART, SCRAPBOOK, ORDERS)
           ===================================================== */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 700;
            display: none;
            align-items: center;
            justify-content: flex-end;
        }
        .drawer-backdrop.open { display: flex; }
        .drawer-sheet {
            width: 100%;
            max-width: 480px;
            height: 100vh;
            background: #FFFFFF;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: -6px 0 30px rgba(0,0,0,0.25);
        }
        .drawer-sheet.pdp-wide { max-width: 860px; }
        .sheet-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #fff;
            padding: 14px 18px;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sheet-header h4 { font-size: 15px; font-weight: 800; color: #212121; }
        .close-x {
            background: #F3F4F6;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .pdp-grid-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
            gap: 20px;
            padding: 18px;
        }
        @media (max-width: 720px) {
            .pdp-grid-layout { grid-template-columns: minmax(0, 1fr); padding: 10px; }
        }
        .pdp-gallery {
            position: relative;
            width: 100%;
            height: 440px;
            background: #F9FAFB;
            border-radius: 6px;
            overflow: hidden;
        }
        .pdp-gallery img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .size-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
        .size-pill {
            min-width: 42px;
            height: 36px;
            padding: 0 12px;
            border-radius: 18px;
            border: 1.5px solid #D1D5DB;
            background: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .size-pill.active {
            border-color: var(--lr-pink);
            background: #FFF0F5;
            color: var(--lr-pink);
        }
        .btn-outline-pink {
            flex: 1;
            padding: 12px;
            border-radius: 5px;
            border: 1.5px solid var(--lr-pink);
            background: #fff;
            color: var(--lr-pink);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-fill-pink {
            flex: 1.3;
            padding: 12px;
            border-radius: 5px;
            border: none;
            background: linear-gradient(90deg, #D3145A 0%, #F15A24 100%);
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #D1D5DB;
            border-radius: 5px;
            font-size: 13px;
            margin-bottom: 10px;
            outline: none;
        }
        .cart-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            border-bottom: 1px solid #F1F2F4;
            background: #fff;
        }
        .cart-item img { width: 70px; height: 90px; object-fit: cover; border-radius: 4px; flex-shrink: 0; }
        .qty-ctrl {
            display: inline-flex;
            align-items: center;
            border: 1px solid #D1D5DB;
            border-radius: 4px;
        }
        .qty-ctrl button { width: 26px; height: 26px; border: none; background: #F9FAFB; font-weight: 800; cursor: pointer; }
        .qty-ctrl span { padding: 0 10px; font-size: 12px; font-weight: 700; }

        .lr-toast {
            position: fixed;
            top: 70px;
            left: 50%;
            transform: translateX(-50%);
            background: #212121;
            color: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            z-index: 2500;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
            display: none;
        }
        .lr-toast.show { display: inline-block; }
    
        /* =====================================================================
           EXACT VIDEO PARITY MOBILE ENHANCEMENTS (Video 00:00 - 02:30 1:1)
           ===================================================================== */

        /* Center Circular Lime-Green Loading Spinner (Video 00:48, 00:52, 00:54, 01:24) */
        .m-center-spinner-overlay {
            position: fixed;
            top: 48%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 650;
            display: none;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .m-center-spinner-overlay.active {
            display: flex;
        }
        .m-lime-spinner {
            width: 38px;
            height: 38px;
            border: 3.5px solid rgba(132, 204, 22, 0.22);
            border-top-color: #84CC16;
            border-radius: 50%;
            animation: lrSpin 0.65s linear infinite;
            filter: drop-shadow(0 2px 6px rgba(132,204,22,0.3));
        }
        @keyframes lrSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Animated Shimmer Skeleton Loader (Video 00:14, 00:20, 00:27, 00:30, 00:34) */
        .m-skeleton-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #FFFFFF;
        }
        .m-skeleton-box {
            width: 100%;
            height: 240px;
            border-radius: 8px;
            background: linear-gradient(90deg, #F3F4F6 25%, #E5E7EB 50%, #F3F4F6 75%);
            background-size: 200% 100%;
            animation: mShimmer 1.4s infinite;
        }
        .m-skeleton-line {
            height: 12px;
            border-radius: 4px;
            margin-top: 8px;
            background: linear-gradient(90deg, #F3F4F6 25%, #E5E7EB 50%, #F3F4F6 75%);
            background-size: 200% 100%;
            animation: mShimmer 1.4s infinite;
        }
        .m-skeleton-line.short {
            width: 55%;
            height: 10px;
            margin-top: 5px;
        }
        @keyframes mShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Google Phone Number Selector Bottom Sheet (Video 01:05 - 01:10) */
        .m-google-phone-sheet-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 950;
            display: none;
            align-items: flex-end;
        }
        .m-google-phone-sheet-backdrop.open {
            display: flex;
        }
        .m-google-phone-sheet {
            width: 100%;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            padding: 20px 18px 24px;
            animation: mSlideUpSheet 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes mSlideUpSheet {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .m-gps-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .m-gps-title {
            font-size: 18px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 6px;
        }
        .m-gps-desc {
            font-size: 12px;
            color: #6B7280;
            line-height: 1.45;
            margin-bottom: 16px;
        }
        .m-gps-number-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            background: #F9FAFB;
            cursor: pointer;
            transition: 0.15s;
        }
        .m-gps-number-card:hover {
            background: #F3F4F6;
            border-color: #D1D5DB;
        }
        .m-gps-phone-num {
            font-size: 15px;
            font-weight: 800;
            color: #111827;
            letter-spacing: 0.5px;
        }
        .m-gps-phone-sub {
            font-size: 11px;
            color: #6B7280;
            margin-top: 1px;
        }

        /* Wishlist Heart Pulse Animation */
        @keyframes heartPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.35); }
            100% { transform: scale(1); }
        }
        .m-heart-btn.liked {
            color: #EF4444 !important;
            animation: heartPulse 0.3s ease;
        }

        /* Video PDP Floating Call Button (02:11 - 02:25) */
        .m-call-help-btn {
            position: fixed;
            right: 14px;
            bottom: 125px;
            z-index: 460;
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            filter: drop-shadow(0 3px 10px rgba(37,99,235,0.3));
        }

        /* Top Notification Bell Red Dot Badge */
        .m-notif-dot {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 7.5px;
            height: 7.5px;
            background: #EF4444;
            border-radius: 50%;
            border: 1.5px solid #FFFFFF;
        }

        /* Wishlist Badge Counter */
        .m-wish-badge {
            position: absolute;
            top: -3px;
            right: -6px;
            background: #84CC16;
            color: #111827;
            font-size: 9px;
            font-weight: 900;
            padding: 1px 4.5px;
            border-radius: 10px;
            line-height: 1.2;
        }

        /* Pulsing Green Microphone Circle for Voice Search */
        @keyframes lrMicPulse {
            0% { box-shadow: 0 0 0 0 rgba(132, 204, 22, 0.55); transform: scale(1); }
            70% { box-shadow: 0 0 0 18px rgba(132, 204, 22, 0); transform: scale(1.06); }
            100% { box-shadow: 0 0 0 0 rgba(132, 204, 22, 0); transform: scale(1); }
        }

    </style>
</head>
<body>
    <div id="lrToast" class="lr-toast"></div>

    <!-- =====================================================
         1. LIMEROAD STICKY HEADER (1:1 Match with Screenshot 1 & 4)
         ===================================================== -->
    <header class="lr-top-header">
        <div class="lr-header-container">
            <div class="lr-header-left">
                <a href="{{ route('home') }}" class="lr-brand-logo" style="font-family:Georgia, 'Times New Roman', serif;font-style:italic;font-weight:900;font-size:28px;color:#111111;letter-spacing:-0.5px;text-decoration:none;" title="LimeRoad">
                    LimeRoad
                </a>

                <nav class="lr-primary-nav" id="primaryMegaNav">
                    <!-- WOMEN -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'women']) }}" class="lr-nav-link {{ $segment === 'women' ? 'active' : '' }}">WOMEN</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-ethnic-sets']) }}" class="mega-pill-heading">Ethnic Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Kurta Kurtis', 'Sarees', 'Ethnic Sets', 'Ethnic Co Ord Sets', 'Lehengas And Blouse', 'Ethnic Dresses', 'Skirts', 'Leggings, Salwar & Churidaar', 'Shawls & Dupattas', 'Tapered Pants', 'Woolen Kurta', 'Unstitched & Semi Stitched Suits'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-winter']) }}" class="mega-pill-heading" style="margin-top:16px;">Winter Wear Accessories Combo</a>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-dresses']) }}" class="mega-pill-heading">Western Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Dresses', 'Jeans', 'Jeggings', 'Tops', 'Tunics', 'T-Shirts', 'Trousers', 'Co Ord Set', 'Shirts', 'Jumpsuits', 'Shorts', 'Kaftans', 'Shrugs', 'Cargos', 'Joggers', 'Shackets', 'Sweaters & Sweatshirts', 'Jackets, Blazers & Coats', 'Mufflers,Gloves & Caps', 'Stoles'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'q' => 'Sports']) }}" class="mega-pill-heading">Sports & Activewear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Swim Wear', 'Tights', 'Track Pants', 'Sports Bra'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-lingerie']) }}" class="mega-pill-heading">Lingerie & Sleepwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Bra', 'Panties', 'Lingerie Sets', 'Sleepwear & Loungewear', 'Shape Wear', 'Camisoles & Thermals'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'q' => 'Plus Size']) }}" class="mega-pill-heading">Western Wear Plus Size</a>
                                <ul class="mega-links-list">
                                    @foreach(['Dresses', 'Tops', 'Co Ords', 'T-Shirts'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-accessories']) }}" class="mega-pill-heading">Jewellery</a>
                                <ul class="mega-links-list">
                                    @foreach(['Imitation Jewellery', 'Earrings', 'Necklace & Pendants', 'Rings, Bangles & Bracelets'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-footwear']) }}" class="mega-pill-heading">Footwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Flats', 'Heels', 'Casual Shoes', 'Flip Flops', 'Sport Shoes & Sneakers', 'Boots'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'q' => 'Watch']) }}" class="mega-pill-heading">Electronics</a>
                                <ul class="mega-links-list">
                                    @foreach(['Smart Watches', 'Bluetooth Speaker', 'Earbuds', 'Bluetooth Neckband'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">Brands</span>
                                <ul class="mega-links-list">
                                    @foreach(['3Buddy Fashion', 'Anubhutte', 'Aurelia', 'Azira', 'Baggit', 'Clovia', 'Cottinfab', 'Drape And Dazzle', 'Globus', 'Hive91', 'Miss Chase', 'Miss Chase A', 'MELON - By PlusS', 'Mojilaa', 'Moomaya', 'Oxolloxo', 'Readiprint', 'SOCH', 'Styli', 'Trendif', 'Vaamsi'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- MEN -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'men']) }}" class="lr-nav-link {{ $segment === 'men' ? 'active' : '' }}">MEN</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-shirts']) }}" class="mega-pill-heading">Top Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Casual Shirts', 'Co Ord Set', 'Formal Shirts', 'Polo T Shirts', 'Suits & Blazers', 'T-Shirts', 'Oversized T Shirts'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-jeans']) }}" class="mega-pill-heading">Bottom Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Cargos', 'Casual Trousers', 'Formal Trousers', 'Jeans', 'Joggers', 'Shorts & Three Fourth'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-kurtas']) }}" class="mega-pill-heading">Ethnic Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Ethnic Wear Sets', 'Ethnic Bottom Wear', 'Kurtas', 'Nehru Jackets', 'Waist Coat'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'q' => 'Sports']) }}" class="mega-pill-heading">Sports Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Shorts', 'T-Shirts', 'Track Pants', 'Track Suits'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'q' => 'Plus Size']) }}" class="mega-pill-heading">Plus Size</a>
                                <ul class="mega-links-list">
                                    @foreach(['Bottom Wear', 'Inner Wear', 'Top Wear'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-footwear']) }}" class="mega-pill-heading">Footwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Casual Shoes', 'Formal Shoes', 'Jutis And Mojaris', 'Sports Shoes', 'Slippers & Sandals'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-winter']) }}" class="mega-pill-heading">Winter Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Sweatshirts', 'Jackets', 'Sweaters', 'Shackets', 'Shawls & Mufflers', 'Thermals', 'Gloves', 'Accessories Combos', 'Coats'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-watches']) }}" class="mega-pill-heading">Accessories</a>
                                <ul class="mega-links-list">
                                    @foreach(['Caps And Hats', 'Cufflinks & Bracelets', 'Lapel Pins & Brooch', 'Handkerchiefs', 'Headphones & Speakers', 'Socks', 'Ties & Pocket Squares'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <span class="mega-pill-heading">Innerwear</span>
                                <ul class="mega-links-list">
                                    @foreach(['Boxers', 'Briefs', 'Vests'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <span class="mega-pill-heading">Electronics</span>
                                <ul class="mega-links-list">
                                    @foreach(['Smart Watches', 'Bluetooth Speaker', 'Earbuds', 'Bluetooth Neckband'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">Brands</span>
                                <ul class="mega-links-list">
                                    @foreach(['Linaria', 'Xee', 'Ketch', 'RIGO', 'SHOWOFF', 'Duke', 'FTX', 'Dollar', 'Veera Paridhaan', 'MERRIMENT', 'Classic Polo', 'CAMEY', 'Jompers', 'GETGOLF', 'UNIBERRY', 'BLISS BOYS', 'CHKOKKO', 'CINOCCI', 'KEPA', 'OGEN', 'UG Fashion'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- KIDS (Full 5-Column Mega Menu) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'kids']) }}" class="lr-nav-link {{ $segment === 'kids' ? 'active' : '' }}">KIDS</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-boys-sets']) }}" class="mega-pill-heading">Boys Topwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['T-Shirts', 'Polo T-Shirts', 'Casual Shirts', 'Sweatshirts & Hoodies', 'Jackets & Sweaters', 'Co-Ord Sets', 'Clothing Sets', 'Party Suits & Waistcoats', 'Innerwear & Vests'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-boys-sets']) }}" class="mega-pill-heading">Boys Bottomwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Jeans', 'Trousers & Pants', 'Track Pants & Joggers', 'Shorts & Dungarees', 'Cargos', 'Briefs & Trunks'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-girls-dresses']) }}" class="mega-pill-heading">Girls Topwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Dresses & Frocks', 'Party Gown Dresses', 'Tops & Tees', 'Tunics & Kurtis', 'Jumpsuits & Rompers', 'Co-Ord Sets', 'Clothing Sets', 'Jackets, Shrugs & Sweaters', 'Sweatshirts & Hoodies'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-girls-dresses']) }}" class="mega-pill-heading">Girls Bottomwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Jeans & Jeggings', 'Skirts & Shorts', 'Leggings & Tights', 'Trousers & Palazzos', 'Track Pants & Joggers'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-ethnic']) }}" class="mega-pill-heading">Kids Ethnic Wear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Boys Kurta Pyjama', 'Boys Nehru Jackets', 'Boys Sherwani & Dhoti Sets', 'Girls Lehenga Choli', 'Girls Kurta & Suit Sets', 'Girls Ethnic Gown', 'Festive Sibling Combos'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'kids', 'q' => 'Infant']) }}" class="mega-pill-heading">Infant & Baby (0-2 Yrs)</a>
                                <ul class="mega-links-list">
                                    @foreach(['Baby Rompers & Onesies', 'Infant Bodysuits', 'Baby Gift Sets', 'Winter Sleepsuits', 'Baby Booties & Caps'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-footwear']) }}" class="mega-pill-heading">Kids Footwear</a>
                                <ul class="mega-links-list">
                                    @foreach(['Boys Casual Shoes', 'Boys Sports Sneakers', 'Boys Sandals & Clogs', 'Girls Ballerinas & Bellies', 'Girls Party Heels & Sandals', 'School Shoes', 'Flip Flops & Crocs'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'kids', 'q' => 'Toys']) }}" class="mega-pill-heading">Toys & Accessories</a>
                                <ul class="mega-links-list">
                                    @foreach(['Soft Plush Toys', 'Educational & Board Games', 'Action Figures & Cars', 'Dolls & Dollhouses', 'School Bags & Backpacks', 'Kids Watches & Sunglasses', 'Hair Accessories & Caps'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">Brands</span>
                                <ul class="mega-links-list">
                                    @foreach(['Hopscotch', 'BLISS BOYS', 'Allen Solly Junior', 'Biba Kids', 'Mini Klub', 'Gini & Jony', 'Kuchipoo', 'Cucumber', 'Babyhug', 'Naughty Ninos', 'Peppermint', '612 League', 'LilPicks', 'Hellcat', 'Cutiekins', 'Y&F Kids', 'ToonyPort', 'Max Kids', 'Pantaloons Junior', 'V-Mart Kids'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- HOME (Full 5-Column Mega Menu) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'home']) }}" class="lr-nav-link {{ $segment === 'home' ? 'active' : '' }}">HOME</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-bedsheets']) }}" class="mega-pill-heading">Bed Linen & Bedroom</a>
                                <ul class="mega-links-list">
                                    @foreach(['King Size Bedsheets', 'Queen Size Bedsheets', 'Single Bedsheets', 'Fitted Elastic Bedsheets', '3D Printed Bedsheets', 'Jaipuri Cotton Bedsheets', 'AC Dohars & Comforters', 'Quilts & Heavy Blankets', 'Pillow Covers & Bolsters', 'Bed Runners & Protectors'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'home', 'q' => 'Blanket']) }}" class="mega-pill-heading">Winter Bedding</a>
                                <ul class="mega-links-list">
                                    @foreach(['Fleece Blankets', 'Mink Blankets', 'Velvet Comforter Sets', 'Thermal Mattress Toppers'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-cushions']) }}" class="mega-pill-heading">Curtains & Furnishings</a>
                                <ul class="mega-links-list">
                                    @foreach(['Door Curtains (7ft & 9ft)', 'Window Curtains (5ft)', 'Blackout Thermal Curtains', 'Sheer Organza Curtains', 'Cushion Covers (Set of 5)', 'Velvet & Embroidered Cushions', 'Sofa Covers & Throws', 'Diwan Sets (6 & 8 Pcs)', 'Chair Pads & Table Runners'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'home', 'q' => 'Carpet']) }}" class="mega-pill-heading">Flooring & Carpets</a>
                                <ul class="mega-links-list">
                                    @foreach(['Living Room Carpets', 'Bedside Runners', 'Anti-Skid Doormats', 'Cotton Dhurries & Rugs'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-decor']) }}" class="mega-pill-heading">Wall & Home Decor</a>
                                <ul class="mega-links-list">
                                    @foreach(['Metal Wall Art & Sculptures', 'Canvas Paintings & Frames', 'Designer Wall Clocks', 'Wooden Key Holders & Shelves', 'Decorative Mirrors', 'Photo Frames Collage', 'Vases & Dry Flowers', 'Artificial Potted Plants', 'Showpieces & Figurines', 'Spiritual Idols & Pooja Essentials', 'Aroma Candles & Diffusers'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-kitchen']) }}" class="mega-pill-heading">Kitchen & Dining</a>
                                <ul class="mega-links-list">
                                    @foreach(['Dinnerware & Crockery Sets', 'Coffee Mugs & Tea Cups', 'Insulated Water Bottles & Flasks', 'Kitchen Storage Containers', 'Spice Racks & Organizers', 'Non-Stick Cookware & Pans', 'Lunch Boxes & Tiffins', 'Tablecloths & Placemats', 'Aprons, Gloves & Kitchen Towels'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'home', 'q' => 'Bath']) }}" class="mega-pill-heading">Bath & Organizers</a>
                                <ul class="mega-links-list">
                                    @foreach(['100% Cotton Bath Towels', 'Hand & Face Towels Set', 'Bathroom Accessories Sets', 'Laundry Bags & Baskets', 'Wardrobe & Saree Organizers', 'Shoe Racks'] as $item)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $item]) }}">{{ $item }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">Brands</span>
                                <ul class="mega-links-list">
                                    @foreach(['Cortina', 'Spaces Home', 'Home Centre', 'Story@Home', 'Bombay Dyeing', 'Raymond Home', 'D\'Decor', 'Swayam', 'Jaipur Fabric', 'Trident', 'Bianca', 'Bella Casa', 'Portico New York', 'Dreamscape', 'Haus & Kinder', 'Klotthe', 'Status Carpet', 'Aapno Rajasthan', 'CraftVatika', 'Tied Ribbons', 'Milton Home'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- OFFERS -->
                    <div class="lr-nav-item no-mega">
                        <a href="{{ route('home', ['segment' => 'offers']) }}" class="lr-nav-link offers-color {{ $segment === 'offers' ? 'active' : '' }}">OFFERS</a>
                    </div>

                    <!-- VMART -->
                    <div class="lr-nav-item no-mega">
                        <a href="{{ route('home', ['segment' => 'all']) }}" class="lr-nav-link vmart-color {{ $segment === 'all' ? 'active' : '' }}">VMART</a>
                    </div>
                </nav>
            </div>

            <!-- Right 4 Utility Icons: SCRAPBOOK | SEARCH | CART | PROFILE -->
            <div class="lr-header-right" style="display:flex;align-items:center;gap:14px;">

                <button type="button" class="lr-util-item" onclick="openScrapbookModal()">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="#212121"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/></svg>
                    <span class="u-label">SCRAPBOOK</span>
                </button>

                <button type="button" class="lr-util-item" onclick="toggleSearchBar()">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="2.2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <span class="u-label">SEARCH</span>
                </button>

                <button type="button" class="lr-util-item" onclick="openCartSheet()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#212121"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    <span class="util-badge" id="cartBadge">0</span>
                    <span class="u-label">CART</span>
                </button>

                <!-- PROFILE Popover (1:1 Match with Screenshot 6) -->
                <div class="profile-popover-wrap" id="profileWrap">
                    <button type="button" class="lr-util-item" onclick="document.getElementById('profileWrap').classList.toggle('open')">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#212121"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span class="u-label">PROFILE</span>
                    </button>

                    <div class="profile-popover">
                        <div class="pp-welcome" id="userWelcomeTitle">WELCOME!</div>
                        <div class="pp-sub" id="userWelcomeSub">To view account details</div>
                        <button type="button" class="pp-login-btn" id="userLoginBtn" onclick="openLoginModal()">LOGIN</button>

                        <div class="pp-divider"></div>
                        <ul class="pp-links">
                            <li><button type="button" onclick="openProfileOrdersSheet()">ORDERS</button></li>
                            <li><button type="button" onclick="openProfileOrdersSheet()">RETURN REPLACEMENT</button></li>
                            <li><button type="button" onclick="openProfileOrdersSheet()">LR CREDITS</button></li>
                        </ul>

                        <div class="pp-divider"></div>
                        <ul class="pp-links">
                            <li><button type="button" onclick="showToast('📞 Customer Support: +91 98833 98842')">CUSTOMER SUPPORT</button></li>
                            <li><button type="button" onclick="openWishlistSheet()">FAQ & HELP (<span id="wishlistBadge">0</span>)</button></li>
                        </ul>

                        <div class="pp-divider"></div>
                        <div style="padding-top:4px;">
                            <button type="button" onclick="showToast('🌐 Language switched')" style="background:#757575;color:#FFFFFF;border:none;border-radius:14px;padding:4px 14px;font-size:12px;font-weight:700;cursor:pointer;">हिन्दी</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Background Dimmer for Mega Menu -->
    <div class="mega-page-dimmer" id="megaPageDimmer"></div>

    <!-- Search Overlay -->
    <div class="search-modal-bar" id="searchModalBar">
        <form action="{{ route('home') }}" method="GET" style="width:100%;max-width:760px;display:flex;gap:10px;align-items:center;">
            <input type="hidden" name="segment" value="{{ $segment }}">
            <input type="text" name="q" id="topSearchInput" value="{{ $search }}" placeholder="Search for Products, Brands and More..." class="form-input" style="margin:0;height:42px;font-size:14px;flex:1;">
            <button type="button" onclick="openVoiceSearchFlow()" title="Voice Search" style="background:#F7FEE7;border:1.5px solid #84CC16;border-radius:6px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;color:#65A30D;cursor:pointer;flex-shrink:0;transition:all 0.2s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </button>
            <button type="submit" class="btn-fill-pink" style="flex:0 0 110px;height:42px;padding:0;">SEARCH</button>
            <button type="button" onclick="toggleSearchBar()" style="border:none;background:#F3F4F6;width:42px;height:42px;border-radius:5px;cursor:pointer;font-size:16px;">✕</button>
        </form>
    </div>

    <!-- =====================================================
         2. SUB-TABS (WOMEN | MEN | GIRLS | BOYS) + MY FEED
            & 14 CIRCULAR BUBBLES + SCROLLBAR (1:1 Screenshot 1 & 7)
         ===================================================== -->
    <section class="lr-subnav-section">
        <div class="sub-gender-tabs">
            <a href="{{ route('home', ['segment' => 'women']) }}" class="sub-gender-tab {{ $segment === 'women' ? 'active' : '' }}">WOMEN</a>
            <a href="{{ route('home', ['segment' => 'men']) }}" class="sub-gender-tab {{ $segment === 'men' ? 'active' : '' }}">MEN</a>
            <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-girls-dresses']) }}" class="sub-gender-tab {{ ($activeCategory && $activeCategory->slug === 'kids-girls-dresses') ? 'active' : '' }}">GIRLS</a>
            <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-boys-sets']) }}" class="sub-gender-tab {{ ($activeCategory && $activeCategory->slug === 'kids-boys-sets') ? 'active' : '' }}">BOYS</a>
        </div>

        <div class="bubbles-row-wrap">
            <div class="my-feed-bubble-group">
                <a href="{{ route('home', ['segment' => $segment]) }}" class="my-feed-item">
                    <div class="my-circle">
                        <div class="my-circle-inner">MY</div>
                    </div>
                    <span class="bubble-label" style="margin-top:6px;">MY FEED</span>
                </a>
                <div class="my-vertical-divider"></div>
            </div>

            @foreach($categories as $cat)
                <a href="{{ route('home', ['segment' => $cat->segment, 'category' => $cat->slug]) }}"
                   class="cat-bubble-item {{ ($activeCategory && $activeCategory->id === $cat->id) ? 'active' : '' }}">
                    <div class="cat-circle">
                        <img src="{{ $cat->image }}" alt="{{ $cat->name }}" loading="lazy">
                    </div>
                    <span class="bubble-label">{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>

        <div class="bubbles-scrollbar-track"></div>
    </section>

    <!-- =====================================================
         3. 2-UP PROMOTIONAL BANNERS STRIP (1:1 Screenshot 1 & 7)
         ===================================================== -->
    @if(!$activeCategory && !$search && $banners->count() > 0)
    <section class="banners-strip-wrap">
        <div class="banners-two-up">
            @php $bFirst = $banners->first(); @endphp
            <div class="promo-banner-card" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $bFirst->link_category ?? 'women-bottoms']) }}'">
                <img src="{{ $bFirst->image }}" alt="{{ $bFirst->title }}" class="banner-bg-img">
                <div class="banner-left-overlay">
                    <div class="b-pink-title">Bottomwear</div>
                    <div class="b-white-title">For Every Mood</div>
                    <div class="b-sub">{{ $bFirst->subtitle ?: 'Jeans | Trousers | Skirts | Shorts & more' }}</div>
                    <div class="banner-pink-box">
                        <b>15% OFF</b>
                        <span>on prepaid orders</span>
                    </div>
                </div>
                <div class="banner-dots">
                    <span class="banner-dot"></span>
                    <span class="banner-dot"></span>
                    <span class="banner-dot"></span>
                    <span class="banner-dot"></span>
                    <span class="banner-dot active"></span>
                    <span class="banner-dot"></span>
                </div>
            </div>

            @php $bSecond = $banners->skip(1)->first() ?? $bFirst; @endphp
            <div class="promo-banner-card" style="background:#ECEFF1;" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $bSecond->link_category ?? 'women-tops']) }}'">
                <img src="{{ $bSecond->image }}" alt="{{ $bSecond->title }}" class="banner-bg-img" style="width:68%;">
                <div style="position:absolute;top:0;right:0;bottom:0;width:38%;background:rgba(245,245,245,0.96);padding:14px 12px;display:flex;flex-direction:column;justify-content:center;text-align:right;">
                    <div style="font-size:24px;font-weight:900;color:#BC7A6B;line-height:0.95;">MOVE</div>
                    <div style="font-size:24px;font-weight:900;color:#4E241E;line-height:1;">MORE</div>
                    <div style="font-size:11.5px;font-weight:700;color:#212121;margin-top:2px;">Sweat Better</div>
                    <div style="width:34px;height:3px;background:#212121;margin:7px 0 7px auto;"></div>
                    <div style="font-size:9px;color:#555;line-height:1.3;">Sportswear for Your<br>Everyday Hustle</div>
                    <div style="font-size:8.5px;color:#777;margin-top:7px;">Starting From</div>
                    <div style="font-size:20px;font-weight:900;color:#000;line-height:1;">₹249</div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- =====================================================
         4. MAIN 4-COLUMN FEED CONTAINER
         ===================================================== -->
    <main class="lr-feed-container">

        @if($activeCategory || $search || $brandFilter || $priceFilter)
            <div style="background:#FFFFFF;padding:11px 16px;border-radius:6px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;border:1px solid #E4E4E4;font-size:12.5px;">
                <div>
                    প্রদর্শিত হচ্ছে:
                    <b style="color:var(--lr-pink);">{{ $activeCategory ? $activeCategory->name : ($brandFilter ?: ($search ? "\"$search\"" : 'ফিল্টার করা কালেকশন')) }}</b>
                    ({{ $products->count() }} টি আইটেম)
                </div>
                <a href="{{ route('home', ['segment' => $segment]) }}" style="color:var(--lr-pink);font-weight:700;text-decoration:none;">← সব কালেকশন দেখুন</a>
            </div>
        @endif

        <div class="stories-four-grid">
            <!-- A. Render Curated Story Cards in Exact 4-Photo Collage Format -->
            @if(!$activeCategory && !$search && !$brandFilter)
                @foreach($looks as $look)
                    @php
                        $lookProds = $look->products;
                        $sideProds = $lookProds->slice(1, 3)->values();
                        while ($sideProds->count() < 3 && $lookProds->count() > 0) {
                            $sideProds->push($lookProds->first());
                        }
                        $plusCount = str_starts_with((string)$look->style_tag, '+') ? $look->style_tag : '+27';
                    @endphp
                    <article class="lr-story-card">
                        <div class="story-author-row">
                            <img src="{{ $look->curator_avatar }}" alt="{{ $look->curator_name }}" class="story-author-avatar">
                            <span class="story-author-text">By <b>{{ $look->curator_name }}</b></span>
                        </div>

                        <div class="story-collage-box" onclick="openStoryCollectionModal({{ $look->id }}, '{{ addslashes($look->title) }}', {{ json_encode($lookProds->pluck('id')) }})">
                            <div class="story-main-photo">
                                <img src="{{ $look->cover_image }}" alt="{{ $look->title }}" loading="lazy">
                            </div>
                            <div class="story-right-thumbs">
                                @foreach($sideProds as $idx => $sp)
                                    <div class="story-thumb-item" onclick="event.stopPropagation(); handleDesktopProductClick({{ $sp->id }})">
                                        <img src="{{ $sp->image }}" alt="{{ $sp->title }}" loading="lazy">
                                        @if($idx === 2)
                                            <div class="story-plus-overlay" onclick="event.stopPropagation(); openStoryCollectionModal({{ $look->id }}, '{{ addslashes($look->title) }}', {{ json_encode($lookProds->pluck('id')) }})">
                                                {{ $plusCount }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="story-card-footer">
                            <span class="story-footer-title">{{ $look->title }}</span>
                            <div class="story-footer-icons">
                                <button type="button" class="story-icon-btn" id="lookLikeBtn-{{ $look->id }}" onclick="toggleLikeItem('look', {{ $look->id }})" title="Like Story">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#D3145A" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>
                                <button type="button" class="story-icon-btn" onclick="shareOnWhatsApp('LimeRoad Exclusive Story by {{ addslashes($look->curator_name) }}')" title="Share Story">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="1.9"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endif

            <!-- B. Render Catalog Products in the EXACT SAME 4-Photo Collage Card Style from User's Screenshot! -->
            @foreach($products as $product)
                @php
                    $galleryImgs = is_array($product->gallery) && count($product->gallery) >= 4
                        ? $product->gallery
                        : [
                            $product->image,
                            'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80',
                            'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80',
                            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80',
                        ];
                    $plusBadge = str_starts_with((string)$product->badge, '+') ? $product->badge : '+24';
                @endphp
                <article class="lr-story-card">
                    <div class="story-author-row">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Ankita Manot" class="story-author-avatar">
                        <span class="story-author-text">By <b>Ankita Manot</b></span>
                    </div>

                    <div class="story-collage-box" onclick="openProductDetail({{ $product->id }})">
                        <div class="story-main-photo">
                            <img src="{{ $galleryImgs[0] }}" alt="{{ $product->title }}" loading="lazy">
                        </div>
                        <div class="story-right-thumbs">
                            <div class="story-thumb-item">
                                <img src="{{ $galleryImgs[1] ?? $product->image }}" alt="{{ $product->title }}" loading="lazy">
                            </div>
                            <div class="story-thumb-item">
                                <img src="{{ $galleryImgs[2] ?? $product->image }}" alt="{{ $product->title }}" loading="lazy">
                            </div>
                            <div class="story-thumb-item">
                                <img src="{{ $galleryImgs[3] ?? $product->image }}" alt="{{ $product->title }}" loading="lazy">
                                <div class="story-plus-overlay">{{ $plusBadge }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="story-card-footer">
                        <span class="story-footer-title">LIMEROAD EXCLUSIVE STOR</span>
                        <div class="story-footer-icons">
                            <button type="button" class="story-icon-btn" id="wishBtn-{{ $product->id }}" onclick="toggleWishlist({{ $product->id }})" title="Like">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#D3145A" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                            <button type="button" class="story-icon-btn" onclick="shareOnWhatsApp('Check out {{ addslashes($product->brand . ' ' . $product->title) }} at ₹{{ $product->price }} on LimeRoad!')" title="Share">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="1.9"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            </button>
                        </div>
                    </div>
                </article>

                @if($loop->iteration % 8 === 0 && $banners->count() > 0)
                    @php 
                        $infeedBanner1 = $banners->first(); 
                        $infeedBanner2 = $banners->skip(1)->first() ?? $infeedBanner1;
                    @endphp
                    <div class="infeed-promo-banner-strip" style="grid-column: 1 / -1; margin: 18px 0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.06);">
                        <div class="banners-two-up" style="margin: 0;">
                            <div class="promo-banner-card" style="background:#0F2926;" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $infeedBanner1->link_category ?? 'women-dresses']) }}'">
                                <img src="{{ $infeedBanner1->image }}" alt="{{ $infeedBanner1->title }}" class="banner-bg-img" style="width:72%;">
                                <div style="position:absolute;top:0;left:0;bottom:0;width:40%;background:linear-gradient(90deg, rgba(15,41,38,0.95) 0%, rgba(15,41,38,0.75) 85%, transparent 100%);padding:18px 16px;display:flex;flex-direction:column;justify-content:center;">
                                    <div style="font-size:16px;font-weight:900;color:#80CBC4;letter-spacing:0.8px;">The Dress Club</div>
                                    <div style="font-size:10px;color:#B2DFDB;margin:4px 0 8px;">Feminine. Fierce. Free.</div>
                                    <div style="display:inline-block;background:#C6FF00;color:#000;font-size:10.5px;font-weight:800;padding:3px 8px;border-radius:3px;align-self:flex-start;">Starting from ₹299</div>
                                </div>
                            </div>
                            <div class="promo-banner-card" style="background:#ECEFF1;" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $infeedBanner2->link_category ?? 'women-tops']) }}'">
                                <img src="{{ $infeedBanner2->image }}" alt="{{ $infeedBanner2->title }}" class="banner-bg-img" style="width:68%;">
                                <div style="position:absolute;top:0;right:0;bottom:0;width:36%;background:rgba(245,245,245,0.96);padding:14px 12px;display:flex;flex-direction:column;justify-content:center;text-align:right;">
                                    <div style="font-size:24px;font-weight:900;color:#BC7A6B;line-height:0.95;">MOVE</div>
                                    <div style="font-size:24px;font-weight:900;color:#4E241E;line-height:1;">MORE</div>
                                    <div style="font-size:11.5px;font-weight:700;color:#212121;margin-top:2px;">Sweat Better</div>
                                    <div style="width:34px;height:3px;background:#212121;margin:7px 0 7px auto;"></div>
                                    <div style="font-size:9px;color:#555;line-height:1.3;">Sportswear for Your<br>Everyday Hustle</div>
                                    <div style="font-size:8.5px;color:#777;margin-top:7px;">Starting From</div>
                                    <div style="font-size:20px;font-weight:900;color:#000;line-height:1;">₹249</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </main>

    <!-- Desktop Footer with Contact, WhatsApp & APK Download (Hidden on Mobile) -->
    <footer class="lr-desktop-footer" style="background:#111827;color:#F9FAFB;padding:48px 24px 32px;margin-top:60px;border-top:2px solid #D4AF37;">
        <div style="max-width:1240px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1.5fr;gap:36px;">
            <div>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                    <img src="{{ asset('images/logo.png') }}" alt="MDX Fashion" style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid #D4AF37;">
                    <div>
                        <div style="font-size:22px;font-weight:900;letter-spacing:0.5px;">MDX <span style="color:#D4AF37;">Fashion</span></div>
                        <div style="font-size:11px;color:#D4AF37;font-weight:700;">আপনার পছন্দের অনলাইন ফ্যাশন শপ</div>
                    </div>
                </div>
                <p style="font-size:13px;line-height:1.7;color:#D1D5DB;margin-bottom:0;">
                    MDX Fashion হল আপনার নিজস্ব ফ্যাশন শপ। শাড়ি, কুর্তি, পোশাক, ছেলেদের ও বাচ্চাদের সেরা কালেকশন এখন হাতের মুঠোয় সহজ ক্যাশ অন ডেলিভারিতে।
                </p>
            </div>

            <div>
                <h4 style="font-size:15px;color:#D4AF37;margin-bottom:14px;font-weight:800;">ক্যাটাগরি সমূহ</h4>
                <ul style="list-style:none;padding:0;font-size:13px;line-height:2.2;color:#9CA3AF;">
                    <li><a href="{{ route('home', ['segment' => 'women']) }}" style="color:inherit;text-decoration:none;">মহিলাদের পোশাক</a></li>
                    <li><a href="{{ route('home', ['segment' => 'men']) }}" style="color:inherit;text-decoration:none;">পুরুষদের পোশাক</a></li>
                    <li><a href="{{ route('home', ['segment' => 'kids']) }}" style="color:inherit;text-decoration:none;">বাচ্চাদের পোশাক</a></li>
                    <li><a href="{{ route('home', ['segment' => 'home']) }}" style="color:inherit;text-decoration:none;">হোম ও ঘর সাজানো</a></li>
                    <li><a href="{{ route('home', ['segment' => 'offers']) }}" style="color:inherit;text-decoration:none;">বিশেষ অফার ও ছাড়</a></li>
                </ul>
            </div>

            <div>
                <h4 style="font-size:15px;color:#D4AF37;margin-bottom:14px;font-weight:800;">আমাদের সেবাসমূহ</h4>
                <ul style="list-style:none;padding:0;font-size:13px;line-height:2.2;color:#9CA3AF;">
                    <li>✓ ক্যাশ অন ডেলিভারি (COD)</li>
                    <li>✓ সম্পূর্ণ ফ্রি হোম ডেলিভারি</li>
                    <li>✓ ৭ দিনে সহজ রিটার্ন ও পরিবর্তন</li>
                    <li>✓ ১০০% কোয়ালিটি নিশ্চয়তা</li>
                    <li>✓ দ্রুততম ডেলিভারি সার্ভিস</li>
                </ul>
            </div>

            <div>
                <h4 style="font-size:15px;color:#D4AF37;margin-bottom:14px;font-weight:800;">যোগাযোগ ও হেল্পলাইন</h4>
                <div style="font-size:13px;line-height:1.9;color:#D1D5DB;">
                    <div style="margin-bottom:8px;">
                        <span style="color:#D4AF37;font-weight:700;">📞 ফোন:</span> 
                        <a href="tel:9883398842" style="color:#fff;text-decoration:none;font-weight:700;">+৯১ ৯৮৮৩৩ ৯৮৮৪২</a>
                    </div>
                    <div style="margin-bottom:8px;">
                        <span style="color:#22C55E;font-weight:700;">💬 হোয়াটসঅ্যাপ:</span> 
                        <a href="https://wa.me/919883398842?text=নমস্কার,%20MDX%20Fashion%20থেকে%20কেনাকাটার%20জন্য%20যোগাযোগ%20করছি" target="_blank" style="color:#22C55E;text-decoration:none;font-weight:700;">৯৮৮৩৩ ৯৮৮৪২</a>
                    </div>
                    <div>
                        <span style="color:#93C5FD;font-weight:700;">✉️ ইমেল:</span> 
                        <a href="mailto:ska903138@gmail.com" style="color:#93C5FD;text-decoration:none;">ska903138@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>

        <div style="max-width:1240px;margin:32px auto 0;padding-top:20px;border-top:1px solid #1F2937;text-align:center;font-size:12px;color:#6B7280;">
            © ২০২৬ MDX Fashion. সর্বস্বত্ব সংরক্ষিত।
        </div>
    </footer>

    <!-- Floating Bottom-Right Scroll-To-Top Button -->
    <button type="button" class="scroll-top-fab" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Scroll to top">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="18 15 12 9 6 15"/></svg>
    </button>

    <!-- =====================================================================
         LIMEROAD MOBILE APP INTERFACE (MATCHING BOTH APK VIDEOS 1:1)
         ===================================================================== -->
    <div class="mobile-app-root" id="mobileAppRoot">

        <!-- Center Circular Lime-Green Loading Spinner (#84CC16) -->
        <div class="m-center-spinner-overlay" id="mCenterSpinner">
            <div class="m-lime-spinner"></div>
        </div>

        <!-- 1. DARK CHARCOAL LEFT HAMBURGER DRAWER (Video 1 00:54 - 01:02) -->
        <div class="m-dark-drawer-backdrop" id="mDarkDrawer" onclick="toggleMobileDarkDrawer(false)">
            <div class="m-dark-drawer" onclick="event.stopPropagation()">
                <div class="m-dd-header">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="m-dd-avatar">👤</div>
                        <div>
                            <div style="font-size:14px;font-weight:800;letter-spacing:0.4px;" id="mDrawerWelcome">WELCOME GUEST</div>
                            <button type="button" onclick="toggleMobileDarkDrawer(false);switchMobileTab('signin')" style="background:none;border:none;color:#A3E635;font-size:12px;font-weight:700;padding:0;cursor:pointer;display:flex;align-items:center;gap:3px;" id="mDrawerSignBtn">
                                SIGN IN / SIGN UP <span style="font-size:12px;">❯</span>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="toggleMobileDarkDrawer(false)" style="background:none;border:none;color:#9CA3AF;font-size:22px;cursor:pointer;line-height:1;padding:4px;">✕</button>
                </div>

                <!-- QR Code Promo Banner inside Dark Drawer (Video 00:55) -->
                <div class="m-dd-qr-box">
                    <div style="width:42px;height:42px;background:#fff;border-radius:4px;display:flex;align-items:center;justify-content:center;color:#111;font-weight:900;font-size:10px;border:1px solid #E5E7EB;">QR</div>
                    <div style="flex:1;">
                        <b style="font-size:12px;color:#111;display:block;">Got a QR Code?</b>
                        <span style="font-size:10.5px;color:#4B5563;">Scan now to see the product</span>
                    </div>
                    <button type="button" class="m-dd-scan-btn" onclick="showToast('📷 QR Scanner Active')">SCAN</button>
                </div>

                <div style="padding-bottom:24px;">
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);openProfileOrdersSheet()">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon" style="color:#84CC16;font-weight:800;">INR</span><span>Track Order</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileTab('offers')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🎁</span><span>Win Rs 50</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('women')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">👩</span><span>Women</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('men')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">👨</span><span>Men</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('boys')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🧒</span><span>Kids</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);showToast('🏠 Home Decor Collection')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🏠</span><span>Home</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileTab('offers')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">%</span><span>Offer Zone</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="showToast('🌐 Language: English')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">अ</span><span>Language (English)</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="shareOnWhatsApp('Download LimeRoad Fashion App!')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">⊶</span><span>Share App</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);openCartSheet()">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🏷️</span><span>Coupons</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="showToast('✓ 7 Days Easy Returns & Free Exchanges')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🔄</span><span>Return Policy</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="showToast('🔔 Push Notifications Enabled')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🔔</span><span>Notification Preferences</span></span><span>❯</span>
                    </button>
                    <div style="padding:16px;font-size:13px;color:#D1D5DB;">Version : 1551</div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN A: MOBILE HOME SCREEN (Video 1 & Video 2 00:00 - 01:28)
             ===================================================== -->
        <div id="mScreen-home" class="m-screen-view active">
            <!-- Top App Bar -->
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="toggleMobileDarkDrawer(true)" aria-label="Menu">
                        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <a href="javascript:void(0)" onclick="switchMobileTab('home');switchMobileGender('men')" class="m-logo-stack" style="text-decoration:none;">
                        <span class="m-logo-main">LimeRoad</span>
                        <span class="m-logo-sub">BY V-MART</span>
                    </a>
                </div>
                <div class="m-topbar-right">
                    <button type="button" class="m-icon-btn" onclick="openNotificationsModal()" title="Notifications">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        <span class="m-notif-dot"></span>
                    </button>
                    <button type="button" class="m-icon-btn" onclick="openWishlistSheet()" title="Wishlist">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span class="m-wish-badge" id="mWishBadge">0</span>
                    </button>
                    <button type="button" class="m-icon-btn" onclick="openCartSheet()" title="Bag">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span class="m-wish-badge" id="mTopCartBadge" style="background:#84CC16;">0</span>
                    </button>
                </div>
            </div>

            <!-- Rounded Pill Search Bar with Camera & Voice Mic (Video 2 00:31 & 00:58) -->
            <div class="m-search-wrap" style="display:flex;align-items:center;gap:8px;">
                <div class="m-search-pill" style="flex:1;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <input type="text" id="mSearchInput" placeholder="Search for Products, Brands and More"
                           onfocus="openMobileSearchScreen(this.value)"
                           onclick="openMobileSearchScreen(this.value)"
                           oninput="openMobileSearchScreen(this.value)"
                           autocomplete="off">
                    <div style="display:flex;align-items:center;gap:6px;">
                        <button type="button" onclick="triggerCameraSearch()" title="Camera Visual Search" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </button>
                        <div class="m-s-divider"></div>
                        <button type="button" id="mVoiceBtn" onclick="openVoiceSearchFlow()" title="Voice Search" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                        </button>
                        <input type="file" id="mCameraInput" accept="image/*" capture="environment" style="display:none;" onchange="handleCameraSearchImage(event)">
                    </div>
                </div>
            </div>

            <!-- Left Circular Avatar (MY / My Feed) + Gender Tabs Bar: Women | Men | Girls | Boys (Video 2 00:00, 00:56 - 01:23) -->
            <div class="m-gender-bar" style="align-items:center;">
                <button type="button" id="mGTab-my" onclick="switchMobileGender('my')" title="My Feed"
                        style="width:36px;height:36px;border-radius:50%;padding:2px;border:2px solid #84CC16;background:#FFFFFF;cursor:pointer;flex-shrink:0;position:relative;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px rgba(0,0,0,0.12);transition:all 0.2s;">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="MY" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                    <span style="position:absolute;bottom:-3px;right:-3px;background:#111827;color:#A3E635;font-size:7.5px;font-weight:900;padding:0.5px 3.5px;border-radius:6px;border:1px solid #fff;">MY</span>
                </button>
                <button type="button" class="m-gender-pill" id="mGTab-women" onclick="switchMobileGender('women')">Women</button>
                <button type="button" class="m-gender-pill active" id="mGTab-men" onclick="switchMobileGender('men')">Men</button>
                <button type="button" class="m-gender-pill" id="mGTab-girls" onclick="switchMobileGender('girls')">Girls</button>
                <button type="button" class="m-gender-pill" id="mGTab-boys" onclick="switchMobileGender('boys')">Boys</button>
            </div>

            <!-- Sub-Category Avatar Row (All, Winter, Sweatshirts, Shackets, Jeans / Shirts, T Shirts, Twin Sets) -->
            <div class="m-subcats-row" id="mSubcatsRow"></div>

            <!-- Dynamic Sub-Category & "MY FEED" View Container (Video 2 00:19 - 00:30 & 00:56 - 01:23) -->
            <div id="mDynamicViewContainer" style="display:none;"></div>

            <!-- Default Gender Home View Container -->
            <div id="mDefaultFeedContainer">
                <!-- Hero Editorial Banner + Lime Ticker (Video 00:01, 01:12, 01:27) -->
                <div id="mHeroContainer"></div>
                <div class="m-lime-ticker" id="mLimeTicker">FRESH LAYERS, JUST LANDED &nbsp;•&nbsp; NEW SEASON OFFERS &nbsp;•&nbsp; WARM LOOKS, COOLER PRICES</div>

                <!-- Growing Into New Looks Age Grid (Shown dynamically for Boys / Kids) -->
                <div id="mAgeGridContainer" style="display:none;padding:16px 12px;text-align:center;background:#FAFDF3;">
                    <h3 style="font-family:Georgia,serif;font-size:20px;color:#111;">Growing Into New Looks</h3>
                    <p style="font-size:12px;color:#6B7280;margin:4px 0 12px;">(Newborn • Infant • Toddler • Kids)</p>
                    <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:6px;">
                        <div style="background:#FEF3C7;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">0-3 Months</div>
                        <div style="background:#DBEAFE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">3-6 Months</div>
                        <div style="background:#D1FAE5;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-shirts', 'Shirts')">6-9 Months</div>
                        <div style="background:#FCE7F3;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-t-shirts', 'T Shirts')">9-12 Months</div>
                        <div style="background:#FFEDD5;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-twin-sets', 'Twin Sets')">12-18 Months</div>
                        <div style="background:#EDE9FE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">18-24 Months</div>
                        <div style="background:#F3E8FF;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">2-4 Years</div>
                        <div style="background:#FEE2E2;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-shirts', 'Shirts')">4-6 Years</div>
                        <div style="background:#ECFCCB;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-t-shirts', 'T Shirts')">6-8 Years</div>
                        <div style="background:#E0F2FE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-twin-sets', 'Twin Sets')">8-10 Years</div>
                        <div style="background:#CFFAFE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">10-12 Years</div>
                        <div style="background:#FEF9C3;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'Winterwear')">12+ Years</div>
                    </div>
                </div>

                <!-- 3-Column Category Offer Grid (Video 00:06 & 01:28) -->
                <div class="m-cat-grid-3" id="mCatGrid3"></div>

                <!-- LimeRoad EXCLUSIVE Neon Banner + Editorial Banners (Video 00:06 - 00:08, 01:29) -->
                <div class="m-exclusive-header">
                    <h3>LimeRoad</h3>
                    <div class="m-ex-sub">EXCLUSIVE</div>
                    <span class="m-ex-pill">SHOP THE COLLECTION</span>
                </div>
                <div id="mExclusiveSection"></div>

                <!-- Sticky 5-Square Sub-Category Strip on Scroll (Video 00:08 - 00:44) -->
                <div class="m-sticky-catstrip" id="mStickyCatStrip"></div>

                <!-- Mobile 2-Column Product Grid with Shimmer Skeleton Loaders (Video 00:08 - 00:44) -->
                <div class="m-prod-grid-2" id="mProdGrid2"></div>

                <!-- Kriti Community Look Card (Video 01:58 - 02:01) -->
                <div id="mKritiContainer">
                    <div class="m-kriti-look-card" onclick="openStoryCollectionModal(1, 'Cozy Mode | Sweatshirts', [1, 2, 3])">
                        <div class="m-kriti-header">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Kriti">
                            <div>
                                <b style="font-size:13.5px;color:#111;display:block;">Kriti</b>
                                <span style="font-size:11px;color:#6B7280;">16,414 followers</span>
                            </div>
                        </div>
                        <div class="m-kriti-collage">
                            <div style="height:100%;overflow:hidden;">
                                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <div style="display:grid;grid-template-rows:1fr 1fr;gap:6px;height:100%;">
                                <div style="overflow:hidden;">
                                    <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                                <div style="position:relative;overflow:hidden;">
                                    <img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    <span style="position:absolute;bottom:6px;right:6px;background:rgba(0,0,0,0.65);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;">🖼️ 37</span>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                            <b style="font-size:14px;color:#111;">Cozy Mode | Sweatshirts</b>
                            <div style="display:flex;gap:12px;">
                                <button type="button" onclick="event.stopPropagation();showToast('❤️ Added to Liked Stories!')" style="background:none;border:none;font-size:18px;">♡</button>
                                <button type="button" onclick="event.stopPropagation();shareOnWhatsApp('Check out Kriti Cozy Mode Look on LimeRoad!')" style="background:none;border:none;font-size:17px;">⊶</button>
                            </div>
                        </div>
                        <p style="font-size:11.5px;color:#6B7280;margin-top:3px;">Make a style statement with eye-catching typography prints, relaxed fits and a modern appeal.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN B: "STORE" TAB SCREEN (Video 01:33 - 01:39)
             ===================================================== -->
        <div id="mScreen-store" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">Stores</b>
                </div>
                <button type="button" class="m-icon-btn" onclick="switchMobileTab('signin')">👤</button>
            </div>
            <div style="padding:16px 14px;">
                <div style="text-align:center;margin-bottom:16px;">
                    <h2 style="font-size:20px;font-weight:800;color:#854D0E;">Explore our Stores</h2>
                    <p style="font-size:12px;color:#6B7280;margin-top:2px;">Specially curated options for you</p>
                </div>
                <div onclick="switchMobileGender('men')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800" alt="V-Mart" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#DC2626;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">V-MART</span>
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">V-Mart</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">Shop the Best</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('women')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800" alt="LimeRoad" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#84CC16;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">LR</span>
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">LimeRoad</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">Fresh Fashion Drops</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('women')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=800" alt="House of Sarees" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">House of Sarees</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">From timeless classic to modern drapes</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('women')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800" alt="Selesta" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">Selesta</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">The Dress Club • Feminine. Fierce. Free.</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('men')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800" alt="SnapUp" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#F59E0B;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">S</span>
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">SnapUp</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">Tune to SnapUp</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('women')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800" alt="Rock Bottom Co." style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">Rock Bottom Co.</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">No rules. Just epic bottomwear</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileGender('men')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800" alt="Athleisure" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:26px;font-weight:900;line-height:1.05;">Athleisure</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">VIBE. GRIND. REPEAT</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN C: "CATEGORIES" TAB SCREEN (Video 01:40 - 01:43)
             ===================================================== -->
        <div id="mScreen-categories" class="m-screen-view">
            <div class="m-search-wrap" style="padding-top:12px;">
                <div class="m-search-pill">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <input type="text" id="mCatSearchInput" placeholder="Search for Products, Brands and More"
                           onfocus="openMobileSearchScreen(this.value)"
                           onclick="openMobileSearchScreen(this.value)"
                           oninput="openMobileSearchScreen(this.value)"
                           onkeydown="if(event.key==='Enter')openSearchResultsListing(this.value)">
                    <button type="button" onclick="triggerCameraSearch()" title="Camera Visual Search" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;">📷</button>
                    <div class="m-s-divider"></div>
                    <button type="button" onclick="openVoiceSearchFlow()" title="Voice Search" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                    </button>
                </div>
            </div>
            <div style="display:flex;border-bottom:1px solid #E5E7EB;padding:0 12px;">
                <button type="button" onclick="switchMobileCatTab('all', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:800;color:#111;background:none;border:none;border-bottom:2.5px solid #111;cursor:pointer;">All</button>
                <button type="button" onclick="switchMobileCatTab('men', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">Men</button>
                <button type="button" onclick="switchMobileCatTab('women', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">Women</button>
                <button type="button" onclick="switchMobileCatTab('boys', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">Boys</button>
                <button type="button" onclick="switchMobileCatTab('girls', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">Girls</button>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;padding:14px 12px;" id="mCategoryGridItems">
                <!-- Trending Now Tile -->
                <div onclick="switchMobileTab('home')" style="background:linear-gradient(135deg,#1E293B 0%,#475569 100%);border-radius:10px;padding:10px 8px;color:#fff;display:flex;flex-direction:column;justify-content:center;height:105px;cursor:pointer;">
                    <b style="font-size:13px;line-height:1.15;">Trending<br>Now</b>
                    <span style="font-size:9.5px;opacity:0.85;margin-top:6px;">Season's Hottest Picks</span>
                </div>
                <div onclick="handleMobileSearch('Jeans')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Relaxed Jeans</span>
                </div>
                <div onclick="handleMobileSearch('Bomber Jacket')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Bomber Jacket</span>
                </div>
                <div onclick="handleMobileSearch('Casual Shirts')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Casual Shirts</span>
                </div>
                <div onclick="handleMobileSearch('Shoes')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Sport Shoes</span>
                </div>
                <div onclick="handleMobileSearch('Sneakers')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Sneakers</span>
                </div>
                <div onclick="handleMobileSearch('Boots')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Boots</span>
                </div>
                <div onclick="handleMobileSearch('Mufflers')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Mufflers</span>
                </div>
                <div onclick="handleMobileSearch('Shawls')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Shawls</span>
                </div>
                <div onclick="handleMobileSearch('Stoles')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Stoles</span>
                </div>
                <div onclick="handleMobileSearch('Bags')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Bags</span>
                </div>
                <div onclick="handleMobileSearch('Belts')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Belts</span>
                </div>
                <div onclick="handleMobileSearch('Wallets')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Wallets</span>
                </div>
                <div onclick="handleMobileSearch('Sunglasses')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Sunglasses</span>
                </div>
                <div onclick="handleMobileSearch('Ballerina')" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11.5px;color:#1F2937;margin-top:5px;display:block;">Ballerina</span>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN D: "OFFERS" TAB SCREEN (Video 01:44 - 01:48)
             ===================================================== -->
        <div id="mScreen-offers" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">Offers</b>
                </div>
                <div class="m-topbar-right">
                    <button type="button" class="m-icon-btn" onclick="switchMobileTab('categories')">🔍</button>
                    <button type="button" class="m-icon-btn" onclick="openWishlistSheet()">♡</button>
                    <button type="button" class="m-icon-btn" onclick="openCartSheet()">🛍️</button>
                </div>
            </div>
            <!-- 2x4 Circular Offer Badges -->
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;padding:12px;">
                <div onclick="switchMobileGender('men')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;border:2px solid #84CC16;"><img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9px;color:#111;display:block;margin-top:4px;line-height:1.2;">UP TO 85% OFF<br>GREEN FRIDAY</b>
                </div>
                <div onclick="switchMobileGender('women')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">LIMEROAD STORE</b>
                </div>
                <div onclick="switchMobileGender('men')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">DEAL ZONE</b>
                </div>
                <div onclick="switchMobileTab('store')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;background:#DC2626;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:12px;">V-MART</div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">V-MART</b>
                </div>
                <div onclick="switchMobileGender('women')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">WESTERN</b>
                </div>
                <div onclick="switchMobileGender('men')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">MEN</b>
                </div>
                <div onclick="switchMobileGender('girls')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">GIRLS</b>
                </div>
                <div onclick="switchMobileGender('boys')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">BOYS</b>
                </div>
            </div>
            <!-- THE WINTER EDIT Hero Banner (Video 01:45) -->
            <div style="position:relative;height:310px;overflow:hidden;">
                <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80" alt="THE WINTER EDIT" style="width:100%;height:100%;object-fit:cover;">
                <div style="position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgba(0,0,0,0.85) 100%);display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding-bottom:18px;color:#fff;">
                    <div style="font-size:28px;font-weight:900;letter-spacing:1px;">THE <span style="color:#A3E635;">WINTER</span> EDIT</div>
                    <div style="font-size:12px;font-weight:700;letter-spacing:1.5px;margin-top:2px;">YOUR NEXT &lt;STYLE&gt; CHAPTER</div>
                </div>
            </div>
            <div style="background:#F5F0E6;padding:14px 12px;text-align:center;">
                <h4 style="font-size:20px;font-weight:800;letter-spacing:2px;color:#1F2937;margin-bottom:12px;">LAYER IT UP</h4>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;" id="mOfferLayerProducts"></div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN E: FULL-SCREEN "SIGN IN / SIGN UP" (Video 01:02 - 01:11)
             ===================================================== -->
        <div id="mScreen-signin" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">Sign In / Sign Up</b>
                </div>
            </div>
            <div style="padding:18px 16px;">
                <!-- Confetti Discover FREE Surprises Banner (Video 01:03) -->
                <div style="background:linear-gradient(135deg,#FFFBEB 0%,#FEF3C7 100%);border:1px solid #FDE68A;border-radius:10px;padding:16px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-size:11px;color:#374151;">Welcome to <b style="font-family:Georgia,serif;font-style:italic;"><span style="color:#84CC16;">Lime</span>Road</b></div>
                        <div style="font-size:18px;font-weight:900;color:#111;margin:4px 0;">Discover <span style="background:#A855F7;color:#fff;padding:1px 7px;border-radius:4px;font-size:15px;">FREE</span><br>Surprises!</div>
                        <div style="font-size:10px;color:#B45309;font-weight:700;">See your offers by Logging in Today</div>
                    </div>
                    <div style="font-size:42px;">🎁</div>
                </div>

                <form onsubmit="handleMobileAppSignIn(event)">
                    <input type="tel" id="mSignInPhone" maxlength="10" placeholder="Enter your mobile number"
                           onclick="openGooglePhoneSheet()"
                           oninput="document.getElementById('mNextSignBtn').style.background = this.value.length >= 10 ? '#84CC16' : '#E5E7EB'; document.getElementById('mNextSignBtn').style.color = this.value.length >= 10 ? '#111' : '#6B7280';"
                           style="width:100%;padding:13px 14px;border:1px solid #D1D5DB;border-radius:6px;font-size:14px;outline:none;margin-bottom:14px;" required>

                    <button type="submit" id="mNextSignBtn" style="width:100%;padding:13px;border:none;border-radius:6px;background:#E5E7EB;color:#6B7280;font-size:14px;font-weight:700;cursor:pointer;">
                        NEXT
                    </button>
                </form>

                <p style="font-size:11.5px;color:#6B7280;text-align:center;margin:16px 0;line-height:1.5;">
                    By continuing, you agree to LimeRoad's<br>
                    <a href="javascript:void(0)" style="color:#2563EB;">Terms & Conditions</a> and <a href="javascript:void(0)" style="color:#2563EB;">Privacy Policy</a>
                </p>

                <div style="display:flex;align-items:center;gap:10px;margin:20px 0;">
                    <div style="flex:1;height:1px;background:#E5E7EB;"></div>
                    <span style="font-size:12px;color:#6B7280;">Or sign in with</span>
                    <div style="flex:1;height:1px;background:#E5E7EB;"></div>
                </div>

                <button type="button" onclick="quickTruecallerLogin()" style="width:100%;padding:13px;border:none;border-radius:6px;background:#1D6AE5;color:#FFFFFF;font-size:14.5px;font-weight:700;cursor:pointer;">
                    Truecaller one tap
                </button>
            </div>

            <!-- Google Phone Number Selector Bottom Sheet (Video 01:05 - 01:10) -->
            <div class="m-google-phone-sheet-backdrop" id="mGooglePhoneSheet" onclick="closeGooglePhoneSheet()">
                <div class="m-google-phone-sheet" onclick="event.stopPropagation()">
                    <div class="m-gps-header">
                        <svg viewBox="0 0 24 24" width="22" height="22">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                        </svg>
                        <button type="button" onclick="closeGooglePhoneSheet()" style="border:none;background:none;font-size:20px;color:#9CA3AF;cursor:pointer;">✕</button>
                    </div>
                    <div class="m-gps-title">Choose a phone number</div>
                    <p class="m-gps-desc">You can choose a phone number that's assigned to your phone, and Google will share it only with this app.</p>
                    <div class="m-gps-number-card" onclick="selectGooglePhone('+919382559266')">
                        <div style="width:36px;height:36px;border-radius:50%;background:#E5E7EB;display:flex;align-items:center;justify-content:center;font-size:18px;">📞</div>
                        <div>
                            <div class="m-gps-phone-num">+919382559266</div>
                            <div class="m-gps-phone-sub">Primary SIM</div>
                        </div>
                    </div>
                    <p style="font-size:11px;color:#9CA3AF;margin-top:14px;line-height:1.4;">
                        You can update your phone number sharing preference in your <a href="javascript:void(0)" style="color:#2563EB;">device settings</a>.
                    </p>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN F: FULL MOBILE PRODUCT DETAIL PAGE (Video 02:09 - 02:26)
             ===================================================== -->
        <div id="mScreen-pdp" class="m-screen-view">
            <div id="mPdpContainer"></div>
        </div>

        <!-- =====================================================
             SCREEN G: LIVE SEARCH & INSTANT PRODUCT DISCOVERY (Video 2 00:31 - 00:46)
             ===================================================== -->
        <div id="mScreen-search" class="m-screen-view">
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-bottom:1px solid #E5E7EB;background:#FFFFFF;position:sticky;top:0;z-index:250;">
                <button type="button" onclick="switchMobileTab('home')" style="background:none;border:none;font-size:24px;color:#1F2937;cursor:pointer;line-height:1;padding:2px 6px;">‹</button>
                <div style="flex:1;display:flex;align-items:center;background:#F3F4F6;border:1px solid #D1D5DB;border-radius:8px;padding:7px 10px;gap:8px;">
                    <input type="text" id="mLiveSearchInput" placeholder="Search for Products, Brands and More"
                           oninput="updateLiveSearchScreen(this.value)"
                           onkeydown="if(event.key==='Enter')openSearchResultsListing(this.value)"
                           style="flex:1;border:none;background:transparent;outline:none;font-size:13.5px;color:#111827;" autocomplete="off">
                    <button type="button" id="mClearLiveSearchBtn" onclick="clearLiveSearchInput()" style="border:none;background:none;color:#6B7280;font-size:16px;cursor:pointer;">✕</button>
                    <div class="m-s-divider"></div>
                    <button type="button" onclick="openVoiceSearchFlow()" style="border:none;background:none;color:#374151;cursor:pointer;display:flex;align-items:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                    </button>
                </div>
            </div>

            <!-- Gender Filter Pills inside Live Search -->
            <div style="display:flex;gap:6px;padding:10px 12px;border-bottom:1px solid #F3F4F6;overflow-x:auto;scrollbar-width:none;" id="mSearchGenderPills">
                <button type="button" class="m-search-gpill active" onclick="setSearchGenderFilter('all', this)" style="padding:5px 14px;border-radius:16px;border:1px solid #111827;background:#111827;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">All</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('men', this)" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#fff;color:#374151;font-size:12px;font-weight:600;cursor:pointer;">Men</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('women', this)" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#fff;color:#374151;font-size:12px;font-weight:600;cursor:pointer;">Women</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('boys', this)" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#fff;color:#374151;font-size:12px;font-weight:600;cursor:pointer;">Boys</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('girls', this)" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#fff;color:#374151;font-size:12px;font-weight:600;cursor:pointer;">Girls</button>
            </div>

            <!-- Live Suggestions List + Brands + Instant Matching Product Grid -->
            <div id="mLiveSearchBody" style="padding-bottom:75px;"></div>
        </div>

        <!-- =====================================================
             SCREEN H: SEARCH RESULTS LISTING PAGE ("T-SHIRTS FOR BOYS" — Video 2 00:46 - 00:50)
             ===================================================== -->
        <div id="mScreen-search-results" class="m-screen-view">
            <div id="mSearchResultsContainer"></div>
        </div>

        <!-- Floating Bottom-Right GREEN FRIDAY Mini PiP Promo Card (Video 00:00 - 02:08) -->
        <div class="m-pip-promo" id="mPipPromo" onclick="switchMobileTab('offers')">
            <button type="button" class="m-pip-close" onclick="event.stopPropagation();document.getElementById('mPipPromo').style.display='none'">✕</button>
            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="Green Friday" style="width:100%;height:100%;object-fit:cover;opacity:0.75;">
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;text-align:center;">
                <span style="background:#84CC16;color:#111;font-size:8px;font-weight:900;padding:1px 4px;border-radius:2px;">GREEN FRIDAY</span>
                <b style="font-size:8.5px;margin-top:2px;">BUY 1 GET 1</b>
            </div>
        </div>

        <!-- Sticky 5-Tab Mobile App Bottom Navigation Bar: Home | Store | Categories | Offers | Bag -->
        <nav class="m-bottom-tabs">
            <button type="button" class="m-btab active" id="mTabBtn-home" onclick="switchMobileTab('home')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </span>
                <span>Home</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-store" onclick="switchMobileTab('store')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/></svg>
                </span>
                <span>Store</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-categories" onclick="switchMobileTab('categories')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                </span>
                <span>Categories</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-offers" onclick="switchMobileTab('offers')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><line x1="9" y1="15" x2="15" y2="9"/><circle cx="9.5" cy="9.5" r="1"/><circle cx="14.5" cy="14.5" r="1"/></svg>
                </span>
                <span>Offers</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-bag" onclick="openCartSheet()">
                <span class="m-btab-icon-pill" style="position:relative;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="util-badge" id="mNavCartBadge" style="position:absolute;top:-4px;right:-4px;display:none;">0</span>
                </span>
                <span>Bag</span>
            </button>
        </nav>
    </div>

    

    <!-- =====================================================
         STORY COLLECTION DRAWER
         ===================================================== -->
    <div class="drawer-backdrop" id="storyCollectionModal" onclick="closeModal('storyCollectionModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <h4 id="storyModalTitle">MDX এক্সক্লুসিভ কালেকশন</h4>
                <button type="button" class="close-x" onclick="closeModal('storyCollectionModal')">✕</button>
            </div>
            <div id="storyModalBody" style="padding:14px;"></div>
        </div>
    </div>

    <!-- LOGIN / CUSTOMER REGISTRATION MODAL -->
    <div class="drawer-backdrop" id="loginModal" onclick="closeModal('loginModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()" style="max-width:440px;border-radius:14px;overflow:hidden;">
            <div class="sheet-header" style="background:#111827;color:#fff;padding:16px 20px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <img src="{{ asset('images/logo.png') }}" alt="MDX" style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:1.5px solid #D4AF37;">
                    <div>
                        <h4 style="margin:0;font-size:16px;color:#fff;">MDX Fashion - কাস্টমার লগইন</h4>
                        <div style="font-size:11px;color:#D4AF37;">একবার লগইন করলেই যেকোনো প্রোডাক্ট অর্ডার করতে পারবেন</div>
                    </div>
                </div>
                <button type="button" class="close-x" onclick="closeModal('loginModal')" style="color:#fff;">✕</button>
            </div>
            <form onsubmit="handleUserLogin(event)" style="padding:22px 20px;background:#fff;">
                <div style="background:#FEFCE8;border:1px solid #FEF08A;padding:10px 12px;border-radius:8px;margin-bottom:16px;">
                    <p id="loginModalSubtitle" style="font-size:12.5px;color:#854D0E;margin:0;line-height:1.4;">
                        🛒 প্রোডাক্ট অর্ডার বা পারচেস করতে আপনার <b>নাম</b> এবং <b>ফোন নম্বর</b> দিন। একবার সাবমিট করলেই লগইন হয়ে যাবে এবং লগআউট না করা পর্যন্ত আর লগইন করতে হবে না।
                    </p>
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px;font-weight:700;color:#374151;display:block;margin-bottom:5px;">আপনার পুরো নাম *</label>
                    <input type="text" id="loginUserName" class="form-input" placeholder="যেমন: রাহুল সরকার" required style="margin:0;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:12px;font-weight:700;color:#374151;display:block;margin-bottom:5px;">১০ সংখ্যার মোবাইল নম্বর *</label>
                    <input type="tel" id="loginUserPhone" class="form-input" placeholder="যেমন: 9883398842" maxlength="10" required style="margin:0;">
                </div>

                <div style="margin-bottom:16px;">
                    <label style="font-size:12px;font-weight:700;color:#374151;display:block;margin-bottom:5px;">ডেলিভারি ঠিকানা / গ্রাম / শহর (ঐচ্ছিক)</label>
                    <input type="text" id="loginUserAddress" class="form-input" placeholder="গ্রাম / থানা / জেলা" style="margin:0;">
                </div>

                <button type="submit" class="btn-fill-pink" style="width:100%;padding:13px;font-size:15px;font-weight:800;border-radius:8px;background:var(--lr-pink);display:flex;align-items:center;justify-content:center;gap:6px;">
                    <span>লগইন করুন ও অর্ডার করুন</span> ❯
                </button>
            </form>
        </div>
    </div>

    <!-- PRODUCT DETAIL SHEET (PDP) -->
    <div class="drawer-backdrop" id="pdpModal" onclick="closeModal('pdpModal')">
        <div class="drawer-sheet pdp-wide" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <button type="button" class="close-x" onclick="closeModal('pdpModal')">←</button>
                <h4 id="pdpHeaderBrand" style="flex:1;margin-left:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">পোশাকের বিবরণ</h4>
                <button type="button" class="close-x" onclick="openCartSheet()">🛒</button>
            </div>
            <div id="pdpContent"></div>
        </div>
    </div>

    <!-- CREATE SCRAPBOOK LOOK MODAL -->
    <div class="drawer-backdrop" id="scrapbookModal" onclick="closeModal('scrapbookModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <h4>✎ নতুন লুক বা স্টাইল কালেকশন</h4>
                <button type="button" class="close-x" onclick="closeModal('scrapbookModal')">✕</button>
            </div>
            <form onsubmit="submitScrapbookLook(event)" style="padding:16px;">
                <input type="text" id="sbTitle" class="form-input" value="MDX এক্সক্লুসিভ ফ্যাশন স্টোর" placeholder="স্টাইলের শিরোনাম" required>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <input type="text" id="sbCurator" class="form-input" placeholder="আপনার নাম" value="MDX ফ্যাশন ডিজাইনার" required>
                    <select id="sbSegment" class="form-input">
                        <option value="women">মহিলাদের কালেকশন</option>
                        <option value="men">পুরুষদের কালেকশন</option>
                        <option value="kids">বাচ্চাদের কালেকশন</option>
                        <option value="home">হোম কালেকশন</option>
                    </select>
                </div>
                <input type="text" id="sbDesc" class="form-input" placeholder="স্টাইল টিপ বা সংক্ষিপ্ত বিবরণ...">

                <label style="font-size:12px;font-weight:700;display:block;margin:8px 0;">কালেকশনের জন্য ২ থেকে ৪টি পোশাক নির্বাচন করুন:</label>
                <div style="max-height:260px;overflow-y:auto;border:1px solid #E5E7EB;border-radius:6px;padding:8px;display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:14px;">
                    @foreach($allProductsCatalog as $catProd)
                        <label style="display:flex;align-items:center;gap:6px;padding:6px;border:1px solid #F1F2F4;border-radius:5px;font-size:11px;cursor:pointer;">
                            <input type="checkbox" name="sb_products" value="{{ $catProd->id }}" style="accent-color:var(--lr-pink);">
                            <img src="{{ $catProd->image }}" alt="" style="width:34px;height:42px;object-fit:cover;border-radius:3px;">
                            <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <b>{{ $catProd->brand }}</b><br>₹{{ $catProd->price }}
                            </span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="btn-fill-pink" style="width:100%;">ফিডে প্রকাশ করুন</button>
            </form>
        </div>
    </div>

    <!-- WISHLIST DRAWER -->
    <div class="drawer-backdrop" id="wishlistModal" onclick="closeModal('wishlistModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <h4>♡ আমার পছন্দের তালিকা</h4>
                <button type="button" class="close-x" onclick="closeModal('wishlistModal')">✕</button>
            </div>
            <div id="wishlistContainer" style="padding:14px;"></div>
        </div>
    </div>

    <!-- SHOPPING CART & CHECKOUT DRAWER -->
    <div class="drawer-backdrop" id="cartModal" onclick="closeModal('cartModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <button type="button" class="close-x" onclick="closeModal('cartModal')">←</button>
                <h4 style="flex:1;margin-left:10px;">🛍️ আপনার শপিং ব্যাগ</h4>
                <span style="font-size:11.5px;color:#2E7D32;font-weight:700;">১০০% নিরাপদ ডেলিভারি</span>
            </div>
            <div id="cartContainer" style="flex:1;overflow-y:auto;background:#F1F2F4;"></div>
        </div>
    </div>

    <!-- ORDERS & CREDITS DRAWER -->
    <div class="drawer-backdrop" id="ordersModal" onclick="closeModal('ordersModal')">
        <div class="drawer-sheet" onclick="event.stopPropagation()">
            <div class="sheet-header">
                <h4>📦 আমার অর্ডারসমূহ</h4>
                <button type="button" class="close-x" onclick="closeModal('ordersModal')">✕</button>
            </div>
            <div style="padding:14px;">
                <div style="background:linear-gradient(90deg,#111827 0%,#374151 100%);color:#fff;padding:16px;border-radius:8px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;border:1px solid #D4AF37;">
                    <div>
                        <div style="font-size:15px;font-weight:700;" id="ordersUserHeader">MDX প্রিয় গ্রাহক</div>
                        <div style="font-size:12px;opacity:0.95;margin-top:2px;">পয়েন্ট ব্যালেন্স: <b id="lrCreditsDisplay">২৫০ পয়েন্ট</b></div>
                    </div>
                </div>

                <h5 style="font-size:13px;font-weight:800;margin-bottom:10px;">সাম্প্রতিক অর্ডারসমূহ ({{ $recentOrders->count() }})</h5>
                @foreach($recentOrders as $ord)
                    <div style="border:1px solid #E5E7EB;border-radius:6px;padding:12px;margin-bottom:10px;background:#fff;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                            <b style="font-size:13px;color:var(--lr-pink);">{{ $ord->order_number }}</b>
                            <span style="background:#E8F5E9;color:#2E7D32;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:12px;">
                                ● {{ $ord->order_status }}
                            </span>
                        </div>
                        <div style="font-size:11.5px;color:#666;margin-bottom:6px;">
                            {{ $ord->customer_name }} ({{ $ord->customer_phone }}) • {{ $ord->city }}, {{ $ord->state }} - {{ $ord->pincode }}
                        </div>
                        @foreach($ord->items as $oItem)
                            <div style="display:flex;align-items:center;gap:8px;padding:5px 0;border-top:1px dashed #F1F2F4;font-size:11.5px;">
                                <img src="{{ $oItem->product_image }}" alt="" style="width:34px;height:42px;object-fit:cover;border-radius:3px;">
                                <div style="flex:1;">
                                    <b>{{ $oItem->product_brand }}</b> - {{ $oItem->product_title }}
                                    <div style="color:#757575;">সাইজ: {{ $oItem->size }} | পরিমাণ: {{ $oItem->quantity }}</div>
                                </div>
                                <b>₹{{ $oItem->price * $oItem->quantity }}</b>
                            </div>
                        @endforeach
                        <div style="display:flex;justify-content:space-between;border-top:1px solid #E5E7EB;padding-top:6px;margin-top:6px;font-size:12.5px;font-weight:700;">
                            <span>{{ $ord->payment_method }} ({{ $ord->payment_status }})</span>
                            <span>সর্বমোট: ₹{{ number_format($ord->total_amount) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- =====================================================
         SMART VOICE SEARCH MODAL (VOICE OVER & LIVE RECOGNITION)
         ===================================================== -->
    <div class="drawer-backdrop" id="voiceSearchModal" onclick="closeVoiceSearchModal()">
        <div class="drawer-sheet" onclick="event.stopPropagation()" style="max-width:500px;border-radius:22px 22px 0 0;overflow:hidden;background:#FFFFFF;text-align:center;box-shadow:0 -10px 40px rgba(0,0,0,0.35);">
            <!-- Modal Header -->
            <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #F3F4F6;background:#F9FAFB;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="font-size:22px;">🎙️</span>
                    <div>
                        <b style="font-size:15px;color:#111827;display:block;text-align:left;">স্মার্ট ভয়েস সার্চ (Voice Search)</b>
                        <span style="font-size:11px;color:#6B7280;display:block;text-align:left;">কথা বলেই যেকোনো প্রোডাক্ট বা ক্যাটাগরি খুঁজুন</span>
                    </div>
                </div>
                <button type="button" onclick="closeVoiceSearchModal()" style="background:#E5E7EB;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:15px;color:#4B5563;display:flex;align-items:center;justify-content:center;">✕</button>
            </div>

            <div style="padding:24px 20px 22px;">
                <!-- Animated Soundwaves & Pulsing Mic Button -->
                <div class="voice-mic-outer active" id="voiceMicOuter">
                    <div class="voice-wave voice-wave-1"></div>
                    <div class="voice-wave voice-wave-2"></div>
                    <button type="button" id="voiceMicModalBtn" onclick="toggleVoiceListening()" class="voice-mic-btn listening" title="কথা বলুন">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" y1="19" x2="12" y2="23"/>
                            <line x1="8" y1="23" x2="16" y2="23"/>
                        </svg>
                    </button>
                </div>

                <!-- Status Headline -->
                <h3 id="voiceStatusText" style="font-size:16px;font-weight:700;color:#111827;margin:16px 0 4px;">
                    🎙️ শুনছি... বলুন যা খুঁজতে চান
                </h3>
                <p id="voiceSubStatus" style="font-size:12px;color:#6B7280;margin:0 0 14px;">
                    যেমন: "জিন্স", "শাড়ি", "কুর্তি", "ছেলেদের শার্ট", "বাচ্চাদের পোশাক", "টি-শার্ট"
                </p>

                <!-- Live Speech Recognized Text Preview Box -->
                <div id="voiceTranscriptBox" style="min-height:46px;background:#F9FAFB;border:1.5px dashed #D1D5DB;border-radius:12px;padding:10px 14px;font-size:14px;color:#1F2937;margin-bottom:14px;display:flex;align-items:center;justify-content:center;word-break:break-word;">
                    <span id="voiceTranscriptText" style="color:#9CA3AF;font-style:italic;">আপনি যা বলবেন তা এখানে স্বয়ংক্রিয়ভাবে ভেসে উঠবে...</span>
                </div>

                <!-- Language Switcher Bar -->
                <div style="display:inline-flex;align-items:center;background:#F3F4F6;border-radius:20px;padding:3px;margin-bottom:18px;">
                    <button type="button" id="voiceLangBn" onclick="switchVoiceLanguage('bn-IN')" style="border:none;border-radius:18px;padding:5px 14px;font-size:12px;font-weight:700;cursor:pointer;background:#059669;color:#fff;transition:all 0.2s;">বাংলা (Bengali)</button>
                    <button type="button" id="voiceLangEn" onclick="switchVoiceLanguage('en-IN')" style="border:none;border-radius:18px;padding:5px 14px;font-size:12px;font-weight:600;cursor:pointer;background:transparent;color:#4B5563;transition:all 0.2s;">English</button>
                </div>

                <!-- Quick One-Tap Suggestions / Related Category Badges -->
                <div style="text-align:left;border-top:1px solid #F3F4F6;padding-top:14px;">
                    <div style="font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;">
                        <span>✨ জনপ্রিয় ভয়েস সার্চ (ট্যাপ করলেও তৎক্ষণাৎ শো করবে):</span>
                    </div>
                    <div class="voice-chips-grid">
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('জিন্স', 'jeans')">👖 জিন্স (Jeans)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('শাড়ি', 'saree')">🥻 শাড়ি (Saree)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('কুর্তি', 'kurti')">👗 কুর্তি (Kurti)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('শার্ট', 'shirt')">👔 ছেলেদের শার্ট (Shirts)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('টি-শার্ট', 't-shirt')">👕 টি-শার্ট (T-Shirt)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('বাচ্চাদের পোশাক', 'kids')">🧒 বাচ্চাদের পোশাক (Kids)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('উইন্টার ওয়্যার', 'winter')">🧥 শীতের পোশাক (Winter)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('প্যান্ট ও ট্রাউজার', 'pants')">🩳 প্যান্ট ও ট্রাউজার</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('মহিলাদের টপ', 'top')">👚 মেয়েদের টপ (Tops)</button>
                        <button type="button" class="voice-chip" onclick="executeVoiceSearch('জুতো ও স্যান্ডেল', 'footwear')">👠 জুতো (Footwear)</button>
                    </div>
                </div>

                <!-- Manual input fallback if microphone is blocked / unavailable -->
                <div id="voiceFallbackWrap" style="display:none;margin-top:14px;background:#FEF2F2;border:1px solid #FCA5A5;border-radius:10px;padding:12px;text-align:left;">
                    <b style="font-size:12px;color:#991B1B;display:block;margin-bottom:3px;">⚠️ মাইক্রোফোন অনুমতি দিন:</b>
                    <p style="font-size:11.5px;color:#7F1D1D;margin:0 0 8px;line-height:1.4;">
                        ব্রাউজারের অ্যাড্রেস বারে মাইক্রোফোনের অনুমতি (Allow) দিন অথবা নিচে নাম লিখে বা উপরের অপশনে ট্যাপ করে সার্চ করুন।
                    </p>
                    <div style="display:flex;gap:6px;">
                        <input type="text" id="voiceFallbackInput" placeholder="এখানে নাম লিখুন..." style="flex:1;border:1px solid #D1D5DB;border-radius:6px;padding:6px 10px;font-size:13px;">
                        <button type="button" onclick="executeVoiceSearch(document.getElementById('voiceFallbackInput').value)" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:0 14px;font-size:12px;font-weight:700;cursor:pointer;">খুঁজুন</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
         VOICE SEARCH 2-STEP MODALS (Video 00:58 - 01:08)
         Step 1: "Allow Limeroad to record audio?"
         Step 2: "Voice search — Listening..." with Green Pulsing Mic
         ===================================================== -->
    <div id="voicePermissionModal" onclick="closeVoiceModals()" style="position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;display:none;align-items:center;justify-content:center;padding:20px;">
        <div onclick="event.stopPropagation()" style="background:#262629;color:#FFFFFF;width:100%;max-width:340px;border-radius:20px;padding:24px 20px;text-align:center;box-shadow:0 16px 40px rgba(0,0,0,0.45);">
            <div style="color:#60A5FA;margin-bottom:12px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </div>
            <div style="font-size:15.5px;font-weight:700;margin-bottom:18px;line-height:1.35;">
                Allow Limeroad to record audio?
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="button" onclick="grantVoicePermission(true)" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    While using the app
                </button>
                <button type="button" onclick="grantVoicePermission(false)" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    Only this time
                </button>
                <button type="button" onclick="closeVoiceModals()" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    Don't allow
                </button>
            </div>
        </div>
    </div>

    <div id="voiceListeningModal" onclick="closeVoiceModals()" style="position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:2010;display:none;align-items:center;justify-content:center;padding:18px;">
        <div onclick="event.stopPropagation()" style="background:#FFFFFF;color:#111827;width:100%;max-width:350px;border-radius:16px;padding:20px;text-align:center;box-shadow:0 16px 40px rgba(0,0,0,0.35);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <b style="font-size:15px;color:#111;">Voice search</b>
                <button type="button" onclick="closeVoiceModals()" style="border:none;background:none;font-size:20px;color:#4B5563;cursor:pointer;">✕</button>
            </div>

            <div style="width:72px;height:72px;border-radius:50%;border:2px solid #84CC16;background:#F7FEE7;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;animation:lrMicPulse 1.3s infinite;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </div>

            <div id="voiceTranscriptText" style="font-size:16px;font-weight:500;color:#111827;margin-bottom:16px;">
                Listening...
            </div>

            <!-- Instant Voice Phrase Triggers (Works even if device mic is muted!) -->
            <div style="border-top:1px solid #F3F4F6;padding-top:12px;">
                <span style="font-size:11px;color:#9CA3AF;display:block;margin-bottom:8px;">Speak now or tap a voice command:</span>
                <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;">
                    @foreach(['T-Shirts for Boys', 'Sarees', 'Kurtas', 'Jeans', 'Winter Jackets', 'Dresses'] as $vPhrase)
                        <button type="button" onclick="simulateVoiceSpoken('{{ $vPhrase }}')"
                                style="padding:5px 10px;border-radius:14px;border:1px solid #D9F99D;background:#F7FEE7;color:#365314;font-size:11.5px;font-weight:700;cursor:pointer;">
                            🎙️ "{{ $vPhrase }}"
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        const ALL_CATEGORIES = @json($allCategories);
        const CATALOG = @json($allProductsCatalog->keyBy('id'));
        const COUPONS = @json($coupons->keyBy('code'));
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        const FREE_SHIPPING_THRESHOLD = {{ (int) ($settings['free_shipping_threshold'] ?? 499) }};
        const BASE_DELIVERY_CHARGE = {{ (int) ($settings['delivery_charge'] ?? 49) }};

        let cart = JSON.parse(localStorage.getItem('lr_cart') || '[]');
        let wishlist = JSON.parse(localStorage.getItem('lr_wishlist') || '[]');
        let appliedCoupon = localStorage.getItem('lr_coupon') || '';
        let lrCredits = parseInt(localStorage.getItem('lr_credits') || '250', 10);
        let loggedInUser = JSON.parse(localStorage.getItem('lr_user') || 'null');

        function showToast(msg) {
            const t = document.getElementById('lrToast');
            t.innerHTML = msg;
            t.classList.add('show');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => t.classList.remove('show'), 2600);
        }

        function toggleSearchBar() {
            const bar = document.getElementById('searchModalBar');
            bar.classList.toggle('open');
            if (bar.classList.contains('open')) {
                setTimeout(() => document.getElementById('topSearchInput')?.focus(), 80);
            }
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        function openScrapbookModal() {
            document.getElementById('scrapbookModal').classList.add('open');
        }

        function openProfileOrdersSheet() {
            document.getElementById('ordersModal').classList.add('open');
        }

        function isUserLoggedIn() {
            return !!(loggedInUser && loggedInUser.name && loggedInUser.phone);
        }

        let pendingAuthAction = null;

        function requireLogin(callback, actionName = 'অর্ডার করতে') {
            if (isUserLoggedIn()) {
                if (typeof callback === 'function') callback();
                return true;
            }

            pendingAuthAction = callback;
            const subTitle = document.getElementById('loginModalSubtitle');
            if (subTitle) {
                subTitle.innerHTML = `🛒 <b>${actionName}</b> আপনার নাম ও ফোন নম্বর দিয়ে একবার লগইন করে নিন। একবার সাবমিট করলেই লগইন হয়ে যাবে এবং লগআউট না করা পর্যন্ত আর লগইন করতে হবে না।`;
            }
            openLoginModal();
            return false;
        }

        function openLoginModal() {
            document.getElementById('loginModal').classList.add('open');
            setTimeout(() => document.getElementById('loginUserName')?.focus(), 150);
        }

        function handleUserLogin(e) {
            e.preventDefault();
            const name = document.getElementById('loginUserName').value.trim();
            const phone = document.getElementById('loginUserPhone').value.trim();
            const address = document.getElementById('loginUserAddress')?.value.trim() || '';

            if (!name) {
                showToast('⚠️ অনুগ্রহ করে আপনার পুরো নাম লিখুন');
                return;
            }
            const cleanPhone = phone.replace(/\D/g, '');
            if (cleanPhone.length < 10) {
                showToast('⚠️ অনুগ্রহ করে ১০ সংখ্যার সঠিক মোবাইল নম্বর লিখুন');
                return;
            }

            loggedInUser = { name, phone: cleanPhone, address };
            localStorage.setItem('lr_user', JSON.stringify(loggedInUser));
            closeModal('loginModal');
            syncUserHeader();
            showToast(`✅ স্বাগতম, <b>${name}</b>! আপনি সফলভাবে লগইন হয়েছেন। এখন আপনি যেকোনো প্রোডাক্ট অর্ডার করতে পারবেন।`);

            // If an action was waiting for login (e.g. view product, add to cart, whatsapp order), resume it!
            if (typeof pendingAuthAction === 'function') {
                const action = pendingAuthAction;
                pendingAuthAction = null;
                setTimeout(() => action(), 200);
            }
        }

        function handleUserLogout() {
            localStorage.removeItem('lr_user');
            loggedInUser = null;
            syncUserHeader();
            showToast('👋 আপনি সফলভাবে লগআউট হয়েছেন। পরবর্তীতে অর্ডার করতে পুনরায় নাম ও ফোন নম্বর দিয়ে লগইন করতে পারবেন।');
        }

        function syncUserHeader() {
            const welcomeTitle = document.getElementById('userWelcomeTitle');
            const welcomeSub = document.getElementById('userWelcomeSub');
            const loginBtn = document.getElementById('userLoginBtn');
            const ordersHeader = document.getElementById('ordersUserHeader');
            const mWelcome = document.getElementById('mDrawerWelcome');
            const mSignBtn = document.getElementById('mDrawerSignBtn');
            const chkName = document.getElementById('chkName');
            const chkPhone = document.getElementById('chkPhone');
            const chkAddress = document.getElementById('chkAddress');

            if (isUserLoggedIn()) {
                if (welcomeTitle) welcomeTitle.textContent = `স্বাগতম, ${loggedInUser.name}!`;
                if (welcomeSub) welcomeSub.textContent = `মোবাইল: +৯১ ${loggedInUser.phone}`;
                if (loginBtn) {
                    loginBtn.textContent = 'লগআউট করুন';
                    loginBtn.style.background = '#DC2626';
                    loginBtn.onclick = handleUserLogout;
                }
                if (ordersHeader) ordersHeader.textContent = `${loggedInUser.name} (${loggedInUser.phone})`;
                if (mWelcome) mWelcome.textContent = `স্বাগতম, ${loggedInUser.name}`;
                if (mSignBtn) {
                    mSignBtn.innerHTML = `লগআউট করুন <span style="font-size:12px;">✕</span>`;
                    mSignBtn.style.color = '#F87171';
                    mSignBtn.onclick = handleUserLogout;
                }
                if (chkName && !chkName.value) chkName.value = loggedInUser.name;
                if (chkPhone && !chkPhone.value) chkPhone.value = loggedInUser.phone;
                if (chkAddress && !chkAddress.value && loggedInUser.address) chkAddress.value = loggedInUser.address;
            } else {
                if (welcomeTitle) welcomeTitle.textContent = 'স্বাগতম!';
                if (welcomeSub) welcomeSub.textContent = 'অ্যাকাউন্ট ও অর্ডার দেখতে';
                if (loginBtn) {
                    loginBtn.textContent = 'লগইন করুন';
                    loginBtn.style.background = 'var(--lr-pink)';
                    loginBtn.onclick = openLoginModal;
                }
                if (ordersHeader) ordersHeader.textContent = 'আমার অর্ডারসমূহ';
                if (mWelcome) mWelcome.textContent = 'স্বাগতম, প্রিয় গ্রাহক';
                if (mSignBtn) {
                    mSignBtn.innerHTML = `লগইন বা রেজিস্টার করুন <span style="font-size:12px;">❯</span>`;
                    mSignBtn.style.color = '#D4AF37';
                    mSignBtn.onclick = function() { toggleMobileDarkDrawer(false); openLoginModal(); };
                }
            }
        }

        // Product Click Handlers for Desktop & Mobile that require login
        function handleProductClick(productId) {
            if (!isUserLoggedIn()) {
                requireLogin(() => openMobilePdp(productId), 'প্রোডাক্টটি কিনতে ও দেখতে');
                return;
            }
            openMobilePdp(productId);
        }

        function handleDesktopProductClick(productId) {
            if (!isUserLoggedIn()) {
                requireLogin(() => openProductDetail(productId), 'প্রোডাক্টটি কিনতে ও দেখতে');
                return;
            }
            openProductDetail(productId);
        }

        // Direct WhatsApp Product Order with full details, real photo attachment & customer info!
        async function orderProductOnWhatsApp(productId) {
            const p = CATALOG[productId];
            if (!p) {
                showToast('⚠️ প্রোডাক্টের তথ্য পাওয়া যায়নি!');
                return;
            }

            // Require login so customer's name and phone are captured!
            if (!isUserLoggedIn()) {
                requireLogin(() => orderProductOnWhatsApp(productId), 'হোয়াটসঅ্যাপে ছবিসহ অর্ডার পাঠাতে');
                return;
            }

            const customerName = loggedInUser?.name || 'সম্মানিত ক্রেতা';
            const customerPhone = loggedInUser?.phone || '';
            const customerAddress = loggedInUser?.address ? `\n📍 *ঠিকানা:* ${loggedInUser.address}` : '';
            const size = activePdpSize || (Array.isArray(p.sizes) && p.sizes.length ? p.sizes[0] : 'Free Size');
            const color = activePdpColor || (Array.isArray(p.colors) && p.colors.length ? p.colors[0] : 'Standard');

            // Pure clean order message with NO ugly raw image link text
            const msg = 
`*🛍️ MDX FASHION নতুন অর্ডার রিকোয়েস্ট*
------------------------------------
👗 *প্রোডাক্টের নাম:* ${p.title}
🏷️ *ব্র্যান্ড:* ${p.brand || 'MDX Fashion'}
💰 *অর্ডার মূল্য:* ₹${p.price}
💵 *আসল MRP:* ₹${p.mrp} (ছাড়: ${p.discount_percent}%)
📏 *সাইজ:* ${size}
🎨 *কালার:* ${color}

------------------------------------
👤 *ক্রেতার নাম:* ${customerName}
📱 *মোবাইল নম্বর:* ${customerPhone}${customerAddress}

নমস্কার, আমি MDX Fashion থেকে এই প্রোডাক্টটি অর্ডার করতে চাই। দয়া করে অর্ডারটি কনফার্ম করুন।`;

            // 1. Mobile Web Share API: Attaches the ACTUAL PHOTO directly into WhatsApp Chat Box with the order details as caption!
            if (navigator.share && navigator.canShare) {
                try {
                    showToast('⏳ প্রোডাক্টের ছবি তৈরি হচ্ছে...');
                    const proxyUrl = `/api/image-proxy?url=${encodeURIComponent(p.image)}`;
                    const imgRes = await fetch(proxyUrl);
                    if (imgRes.ok) {
                        const blob = await imgRes.blob();
                        const file = new File([blob], `${(p.slug || 'product').substring(0, 30)}.jpg`, { type: blob.type || 'image/jpeg' });
                        if (navigator.canShare({ files: [file] })) {
                            await navigator.share({
                                files: [file],
                                title: `MDX Fashion - ${p.title}`,
                                text: msg
                            });
                            showToast(`✅ "${p.title}"-এর ছবি সরাসরি হোয়াটসঅ্যাপে পাঠানো হয়েছে!`);
                            return;
                        }
                    }
                } catch (err) {
                    console.log('Direct image share fallback:', err);
                }
            }

            // 2. Fallback for Desktop/Direct WhatsApp helpline link
            try {
                const proxyUrl = `/api/image-proxy?url=${encodeURIComponent(p.image)}`;
                fetch(proxyUrl).then(r => r.blob()).then(blob => {
                    if (navigator.clipboard && window.ClipboardItem) {
                        navigator.clipboard.write([new ClipboardItem({ [blob.type || 'image/png']: blob })]).catch(() => {});
                    }
                }).catch(() => {});
            } catch (e) {}

            const waUrl = `https://wa.me/919883398842?text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
            showToast(`✅ "${p.title}"-এর বিবরণ সহ হোয়াটসঅ্যাপে পাঠানো হচ্ছে...`);
        }

        function openStoryCollectionModal(lookId, title, productIds) {
            document.getElementById('storyModalTitle').textContent = title;
            const html = productIds.map(pid => {
                const p = CATALOG[pid];
                if (!p) return '';
                return `
                    <div class="cart-item" style="border:1px solid #E5E7EB;border-radius:6px;margin-bottom:10px;">
                        <img src="${p.image}" alt="${p.title}" onclick="closeModal('storyCollectionModal');handleDesktopProductClick(${p.id})" style="cursor:pointer;">
                        <div style="flex:1;">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                                <div>
                                    <div style="font-size:11px;font-weight:700;color:#757575;">${p.brand}</div>
                                    <div style="font-size:13px;font-weight:600;margin:2px 0 6px;">${p.title}</div>
                                </div>
                                <div style="font-size:14px;font-weight:800;text-align:right;">₹${p.price} <del style="color:#999;font-size:11px;font-weight:400;">₹${p.mrp}</del> <span style="color:#388E3C;font-size:11px;">(${p.discount_percent}% ছাড়)</span></div>
                            </div>
                            <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;">
                                <button type="button" onclick="quickAddToCart(${p.id})" style="background:var(--lr-pink);color:#fff;border:none;padding:6px 12px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">+ ব্যাগে যোগ করুন</button>
                                <button type="button" onclick="orderProductOnWhatsApp(${p.id})" style="background:#25D366;color:#fff;border:none;padding:6px 12px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">💬 হোয়াটসঅ্যাপে অর্ডার</button>
                                <button type="button" onclick="closeModal('storyCollectionModal');handleDesktopProductClick(${p.id})" style="background:#F3F4F6;border:none;padding:6px 10px;border-radius:4px;font-size:11px;cursor:pointer;">বিস্তারিত দেখুন</button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            document.getElementById('storyModalBody').innerHTML = `
                <div style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:12.5px;color:#555;">Curated by <b>Ankita Manot</b></span>
                    <button type="button" onclick="shopFullLook(${JSON.stringify(productIds)});closeModal('storyCollectionModal');" class="btn-fill-pink" style="padding:7px 14px;font-size:11.5px;flex:none;">+ ADD ALL TO CART</button>
                </div>
                ${html}
            `;
            document.getElementById('storyCollectionModal').classList.add('open');
        }

        function shareOnWhatsApp(text) {
            const url = `https://api.whatsapp.com/send?text=${encodeURIComponent(text + ' ' + window.location.href)}`;
            window.open(url, '_blank');
        }

        async function toggleLikeItem(type, id) {
            const btn = document.getElementById(type === 'look' ? `lookLikeBtn-${id}` : `wishBtn-${id}`);
            const isLiked = btn && btn.classList.contains('liked');
            if (btn) btn.classList.toggle('liked', !isLiked);

            try {
                const res = await fetch('/api/like', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify({ type, id, increment: !isLiked })
                });
                const data = await res.json();
                if (data.success) {
                    showToast(!isLiked ? '❤️ Saved to your liked stories!' : 'Removed like');
                }
            } catch (e) {}
        }

        function updateBadges() {
            const totalQty = cart.reduce((s, i) => s + i.quantity, 0);
            document.getElementById('cartBadge').textContent = totalQty;
            document.getElementById('wishlistBadge').textContent = wishlist.length;
            const credEl = document.getElementById('lrCreditsDisplay');
            if (credEl) credEl.textContent = `${lrCredits} Credits`;
        }

        function toggleWishlist(productId) {
            const idx = wishlist.indexOf(productId);
            if (idx > -1) {
                wishlist.splice(idx, 1);
                showToast('Removed from Wishlist');
            } else {
                wishlist.push(productId);
                showToast('❤️ Added to Wishlist!');
                toggleLikeItem('product', productId);
            }
            localStorage.setItem('lr_wishlist', JSON.stringify(wishlist));
            updateBadges();
        }

        function openWishlistSheet() {
            const container = document.getElementById('wishlistContainer');
            if (wishlist.length === 0) {
                container.innerHTML = `<div style="text-align:center;padding:32px 12px;color:#757575;">Your wishlist is empty. Tap ♡ on any item to save it!</div>`;
            } else {
                container.innerHTML = wishlist.map(id => {
                    const p = CATALOG[id];
                    if (!p) return '';
                    return `
                        <div class="cart-item" style="border-radius:6px;margin-bottom:8px;border:1px solid #E5E7EB;">
                            <img src="${p.image}" alt="${p.title}" onclick="closeModal('wishlistModal');handleDesktopProductClick(${p.id})" style="cursor:pointer;">
                            <div style="flex:1;">
                                <div style="font-size:11px;font-weight:700;color:#757575;">${p.brand}</div>
                                <div style="font-size:13px;font-weight:600;margin:2px 0 6px;">${p.title}</div>
                                <div style="font-size:14px;font-weight:800;">₹${p.price} <del style="color:#999;font-size:11px;font-weight:400;">₹${p.mrp}</del></div>
                                <div style="margin-top:8px;display:flex;gap:8px;">
                                    <button type="button" onclick="quickAddToCart(${p.id});closeModal('wishlistModal');" style="background:var(--lr-pink);color:#fff;border:none;padding:6px 12px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">MOVE TO CART</button>
                                    <button type="button" onclick="toggleWishlist(${p.id});openWishlistSheet();" style="background:#F3F4F6;border:none;padding:6px 10px;border-radius:4px;font-size:11px;cursor:pointer;">Remove</button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }
            document.getElementById('wishlistModal').classList.add('open');
        }

        let activePdpSize = '';
        let activePdpColor = '';

        function openProductDetail(productId) {
            const p = CATALOG[productId];
            if (!p) return;

            const sizes = Array.isArray(p.sizes) && p.sizes.length ? p.sizes : ['S', 'M', 'L', 'XL'];
            const colors = Array.isArray(p.colors) && p.colors.length ? p.colors : ['Default'];
            activePdpSize = sizes[0];
            activePdpColor = colors[0];

            document.getElementById('pdpHeaderBrand').textContent = `${p.brand} • ${p.title}`;

            const specsHtml = p.specs ? Object.entries(p.specs).map(([k, v]) => `
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px dashed #ECEEF1;font-size:12.5px;">
                    <span style="color:#757575;">${k}</span>
                    <b style="color:#212121;">${v}</b>
                </div>
            `).join('') : '';

            document.getElementById('pdpContent').innerHTML = `
                <div class="pdp-grid-layout">
                    <div>
                        <div class="pdp-gallery">
                            <img src="${p.image}" alt="${p.title}">
                        </div>
                    </div>

                    <div>
                        <div style="padding:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:12px;font-weight:700;color:var(--lr-pink);text-transform:uppercase;">${p.brand}</span>
                                <span style="background:#E8F5E9;color:#2E7D32;font-size:11.5px;font-weight:700;padding:3px 8px;border-radius:4px;">${p.rating} ★ (${p.reviews_count} Reviews)</span>
                            </div>
                            <h1 style="font-size:18px;font-weight:700;margin:6px 0 10px;">${p.title}</h1>
                            <div style="display:flex;align-items:baseline;gap:10px;">
                                <span style="font-size:24px;font-weight:900;">₹${p.price}</span>
                                <del style="font-size:14px;color:#9E9E9E;">MRP ₹${p.mrp}</del>
                                <span style="font-size:14px;font-weight:700;color:#388E3C;">${p.discount_percent}% OFF</span>
                            </div>
                            <div style="font-size:11.5px;color:#2E7D32;font-weight:600;margin-top:4px;">সমস্ত ট্যাক্স অন্তর্ভুক্ত • অনলাইন পেমেন্টে আকর্ষণীয় ছাড়</div>

                            <div style="margin-top:14px;">
                                <b style="font-size:12.5px;">সাইজ বেছে নিন</b>
                                <div class="size-pills" id="pdpSizePills">
                                    ${sizes.map((s, idx) => `<button type="button" class="size-pill ${idx === 0 ? 'active' : ''}" onclick="selectPdpSize(this, '${s}')">${s}</button>`).join('')}
                                </div>
                            </div>

                            <div style="margin-top:14px;">
                                <b style="font-size:12.5px;">কালার বেছে নিন</b>
                                <div class="size-pills" id="pdpColorPills">
                                    ${colors.map((c, idx) => `<button type="button" class="size-pill ${idx === 0 ? 'active' : ''}" onclick="selectPdpColor(this, '${c}')">${c}</button>`).join('')}
                                </div>
                            </div>

                            <div style="display:flex;gap:10px;margin-top:18px;">
                                <button type="button" class="btn-outline-pink" onclick="addPdpToCart(${p.id}, false)">ব্যাগে যোগ করুন</button>
                                <button type="button" class="btn-fill-pink" onclick="addPdpToCart(${p.id}, true)">এখনই কিনুন</button>
                            </div>
                            <button type="button" class="btn-wa-order-full" onclick="orderProductOnWhatsApp(${p.id})">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/></svg>
                                <span>💬 হোয়াটসঅ্যাপে ছবি ও ডিটেইলস সহ অর্ডার করুন</span>
                            </button>

                            <div style="margin-top:18px;border-top:1px solid #EEE;padding-top:14px;">
                                <b style="font-size:12.5px;display:block;margin-bottom:6px;">প্রোডাক্টের বিবরণ</b>
                                <p style="font-size:12.5px;color:#555;line-height:1.5;margin-bottom:10px;">${p.description || ''}</p>
                                ${specsHtml}
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('pdpModal').classList.add('open');
        }

        function selectPdpSize(el, size) {
            activePdpSize = size;
            document.querySelectorAll('#pdpSizePills .size-pill').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
        }

        function selectPdpColor(el, color) {
            activePdpColor = color;
            document.querySelectorAll('#pdpColorPills .size-pill').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
        }

        function quickAddToCart(productId) {
            if (!requireLogin(() => quickAddToCart(productId), 'ব্যাগে যোগ করতে')) return;
            const p = CATALOG[productId];
            if (!p) return;
            const size = Array.isArray(p.sizes) && p.sizes.length ? p.sizes[0] : 'M';
            const color = Array.isArray(p.colors) && p.colors.length ? p.colors[0] : 'Default';
            addItemToCartState(productId, size, color, 1);
            showToast(`🛒 ব্যাগে যোগ করা হয়েছে: <b>${p.brand}</b>`);
        }

        function addPdpToCart(productId, openCheckoutNow) {
            if (!requireLogin(() => addPdpToCart(productId, openCheckoutNow), openCheckoutNow ? 'এখনই কিনতে' : 'ব্যাগে যোগ করতে')) return;
            addItemToCartState(productId, activePdpSize || 'M', activePdpColor || 'Default', 1);
            closeModal('pdpModal');
            if (openCheckoutNow) {
                openCartSheet();
            } else {
                showToast('🛒 ব্যাগে সফলভাবে যোগ করা হয়েছে!');
            }
        }

        function shopFullLook(productIds) {
            if (!requireLogin(() => shopFullLook(productIds), 'কালেকশনের পণ্য ব্যাগে নিতে')) return;
            productIds.forEach(pid => {
                const p = CATALOG[pid];
                if (p) {
                    const size = Array.isArray(p.sizes) && p.sizes.length ? p.sizes[0] : 'M';
                    const color = Array.isArray(p.colors) && p.colors.length ? p.colors[0] : 'Default';
                    addItemToCartState(pid, size, color, 1);
                }
            });
            showToast(`✨ লুকের সকল পোশাক ব্যাগে যোগ হয়েছে!`);
            openCartSheet();
        }

        function addItemToCartState(id, size, color, qty) {
            const existing = cart.find(i => i.id === id && i.size === size);
            if (existing) {
                existing.quantity = Math.min(10, existing.quantity + qty);
            } else {
                cart.push({ id, size, color, quantity: qty });
            }
            localStorage.setItem('lr_cart', JSON.stringify(cart));
            updateBadges();
        }

        function updateCartQty(idx, delta) {
            cart[idx].quantity += delta;
            if (cart[idx].quantity <= 0) {
                cart.splice(idx, 1);
            }
            localStorage.setItem('lr_cart', JSON.stringify(cart));
            updateBadges();
            renderCartSheet();
        }

        function openCartSheet() {
            renderCartSheet();
            document.getElementById('cartModal').classList.add('open');
        }

        function renderCartSheet() {
            const container = document.getElementById('cartContainer');
            if (cart.length === 0) {
                container.innerHTML = `
                    <div style="background:#fff;padding:48px 20px;text-align:center;margin:14px;border-radius:8px;">
                        <div style="font-size:44px;margin-bottom:10px;">🛍️</div>
                        <h4 style="font-size:16px;margin-bottom:6px;">আপনার ব্যাগ খালি!</h4>
                        <p style="font-size:12.5px;color:#757575;margin-bottom:18px;">সেরা কালেকশন ও ট্রেন্ডি পোশাক থেকে পছন্দের পোশাক বেছে নিন।</p>
                        <button type="button" class="btn-fill-pink" onclick="closeModal('cartModal')">কেনাকাটা শুরু করুন</button>
                    </div>
                `;
                return;
            }

            let subtotalMrp = 0;
            let subtotalSelling = 0;

            const itemsHtml = cart.map((item, idx) => {
                const p = CATALOG[item.id];
                if (!p) return '';
                subtotalMrp += p.mrp * item.quantity;
                subtotalSelling += p.price * item.quantity;

                return `
                    <div class="cart-item">
                        <img src="${p.image}" alt="${p.title}">
                        <div style="flex:1;">
                            <div style="display:flex;justify-content:space-between;">
                                <span style="font-size:11px;font-weight:700;color:#757575;">${p.brand}</span>
                                <button type="button" onclick="updateCartQty(${idx}, -99)" style="border:none;background:none;color:#999;cursor:pointer;font-size:13px;">✕</button>
                            </div>
                            <div style="font-size:12.5px;font-weight:600;margin:2px 0 4px;">${p.title}</div>
                            <div style="font-size:11px;color:#666;">সাইজ: <b>${item.size}</b> • কালার: <b>${item.color}</b></div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;">
                                <div>
                                    <b style="font-size:14px;">₹${p.price * item.quantity}</b>
                                    <del style="font-size:11px;color:#999;margin-left:4px;">₹${p.mrp * item.quantity}</del>
                                </div>
                                <div class="qty-ctrl">
                                    <button type="button" onclick="updateCartQty(${idx}, -1)">−</button>
                                    <span>${item.quantity}</span>
                                    <button type="button" onclick="updateCartQty(${idx}, 1)">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            const productDiscount = Math.max(0, subtotalMrp - subtotalSelling);
            let couponDiscount = 0;
            if (appliedCoupon && COUPONS[appliedCoupon]) {
                const c = COUPONS[appliedCoupon];
                if (subtotalSelling >= c.min_order_amount) {
                    if (c.discount_type === 'percent') {
                        couponDiscount = Math.round((subtotalSelling * c.discount_value) / 100);
                        if (c.max_discount) couponDiscount = Math.min(couponDiscount, c.max_discount);
                    } else {
                        couponDiscount = c.discount_value;
                    }
                }
            }

            const delivery = subtotalSelling >= FREE_SHIPPING_THRESHOLD ? 0 : BASE_DELIVERY_CHARGE;
            const finalPayable = Math.max(99, subtotalSelling - couponDiscount + delivery);

            container.innerHTML = `
                <div>${itemsHtml}</div>

                <div style="background:#fff;padding:12px;margin-top:8px;">
                    <div style="font-size:12px;font-weight:700;margin-bottom:6px;">কুপন কোড প্রয়োগ করুন (LRNEW200 / PREPAID15)</div>
                    <div style="display:flex;gap:8px;">
                        <input type="text" id="cartCouponInput" value="${appliedCoupon}" placeholder="কুপন কোড লিখুন" class="form-input" style="margin:0;text-transform:uppercase;">
                        <button type="button" onclick="applyCartCoupon()" style="background:var(--lr-pink);color:#fff;border:none;padding:0 16px;border-radius:5px;font-weight:700;font-size:12px;cursor:pointer;">প্রয়োগ</button>
                    </div>
                </div>

                <div style="background:#fff;padding:14px;margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;color:#555;">
                        <span>মোট MRP মূল্য</span><span>₹${subtotalMrp}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;color:#2E7D32;">
                        <span>MRP ছাড়</span><span>- ₹${productDiscount}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;color:#D3145A;">
                        <span>কুপন ছাড়</span><span>- ₹${couponDiscount}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px;color:#2E7D32;">
                        <span>ডেলিভারি চার্জ</span><span>${delivery === 0 ? 'বিনামূল্যে (ফ্রি)' : '₹' + delivery}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:900;border-top:1px solid #E5E7EB;padding-top:10px;">
                        <span>সর্বমোট প্রদেয় টাকা</span><span>₹${finalPayable}</span>
                    </div>
                </div>

                <form onsubmit="submitOrderCheckout(event)" style="background:#fff;padding:14px;margin-top:8px;">
                    <div style="font-size:12.5px;font-weight:700;margin-bottom:10px;color:var(--lr-pink);">ডেলিভারি ঠিকানা ও পেমেন্ট পদ্ধতি</div>
                    <input type="text" id="chkName" class="form-input" placeholder="আপনার পুরো নাম *" value="${loggedInUser?.name || ''}" required>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        <input type="tel" id="chkPhone" class="form-input" placeholder="মোবাইল নম্বর *" value="${loggedInUser?.phone || ''}" required>
                        <input type="text" id="chkPincode" class="form-input" placeholder="পিন কোড *" required>
                    </div>
                    <input type="text" id="chkAddress" class="form-input" placeholder="বাড়ি নং, গ্রাম / এলাকা / রাস্তা *" required>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        <input type="text" id="chkCity" class="form-input" placeholder="শহর / থানা *" required>
                        <input type="text" id="chkState" class="form-input" placeholder="রাজ্য *" value="West Bengal" required>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:14px;">
                        <label style="border:1.5px solid var(--lr-pink);background:#FFF5F8;padding:8px;border-radius:5px;font-size:11.5px;font-weight:700;text-align:center;cursor:pointer;">
                            <input type="radio" name="pay_mode" value="COD" checked> ক্যাশ অন ডেলিভারি (COD)
                        </label>
                        <label style="border:1px solid #D1D5DB;padding:8px;border-radius:5px;font-size:11.5px;font-weight:700;text-align:center;cursor:pointer;">
                            <input type="radio" name="pay_mode" value="UPI"> ইউপিআই (১৫% ছাড়)
                        </label>
                        <label style="border:1px solid #D1D5DB;padding:8px;border-radius:5px;font-size:11.5px;font-weight:700;text-align:center;cursor:pointer;">
                            <input type="radio" name="pay_mode" value="CARD"> কার্ড পেমেন্ট
                        </label>
                    </div>

                    <button type="submit" id="placeOrderBtn" class="btn-fill-pink" style="width:100%;font-size:14px;padding:13px;">
                        অর্ডার নিশ্চিত করুন • ₹${finalPayable}
                    </button>
                </form>
            `;
        }

        function applyCartCoupon() {
            const code = document.getElementById('cartCouponInput').value.trim().toUpperCase();
            if (COUPONS[code]) {
                appliedCoupon = code;
                localStorage.setItem('lr_coupon', code);
                showToast(`🎉 কুপন ${code} সফলভাবে প্রয়োগ করা হয়েছে!`);
                renderCartSheet();
            } else {
                showToast('⚠️ অনুগ্রহ করে LRNEW200 অথবা PREPAID15 দিন');
            }
        }

        async function submitOrderCheckout(e) {
            e.preventDefault();
            if (!requireLogin(() => {
                const form = document.querySelector('#cartContainer form');
                if (form) form.requestSubmit();
            }, 'অর্ডার সম্পন্ন করতে')) return;

            const btn = document.getElementById('placeOrderBtn');
            btn.disabled = true;
            btn.textContent = 'অর্ডার গ্রহণ করা হচ্ছে...';

            const payload = {
                customer_name: document.getElementById('chkName').value,
                customer_phone: document.getElementById('chkPhone').value,
                pincode: document.getElementById('chkPincode').value,
                address: document.getElementById('chkAddress').value,
                city: document.getElementById('chkCity').value,
                state: document.getElementById('chkState').value,
                payment_method: document.querySelector('input[name="pay_mode"]:checked').value,
                coupon_code: appliedCoupon,
                items: cart
            };

            try {
                const res = await fetch('/api/orders', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.success) {
                    cart = [];
                    localStorage.setItem('lr_cart', '[]');
                    lrCredits += 100;
                    localStorage.setItem('lr_credits', lrCredits);
                    updateBadges();

                    document.getElementById('cartContainer').innerHTML = `
                        <div style="background:#fff;padding:36px 20px;text-align:center;margin:14px;border-radius:10px;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#E8F5E9;color:#2E7D32;font-size:30px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">✓</div>
                            <h3 style="font-size:18px;margin-bottom:6px;">অভিনন্দন! অর্ডার সফল হয়েছে!</h3>
                            <p style="font-size:13px;color:var(--lr-pink);font-weight:700;margin-bottom:8px;">অর্ডার নম্বর: ${data.order.order_number}</p>
                            <p style="font-size:12px;color:#666;margin-bottom:18px;">আপনার অর্ডারটি গ্রহণ করা হয়েছে এবং খুব শীঘ্রই ডেলিভারির জন্য পাঠানো হবে।</p>
                            <button type="button" class="btn-fill-pink" onclick="window.location.reload()">আরও কেনাকাটা করুন</button>
                        </div>
                    `;
                } else {
                    btn.disabled = false;
                    btn.textContent = 'আবার চেষ্টা করুন';
                }
            } catch (err) {
                btn.disabled = false;
                btn.textContent = 'আবার চেষ্টা করুন';
            }
        }

        async function submitScrapbookLook(e) {
            e.preventDefault();
            const checked = Array.from(document.querySelectorAll('input[name="sb_products"]:checked')).map(i => parseInt(i.value, 10));
            if (checked.length < 2 || checked.length > 4) {
                showToast('⚠️ Please select 2 to 4 products!');
                return;
            }

            const payload = {
                title: document.getElementById('sbTitle').value,
                curator_name: document.getElementById('sbCurator').value,
                segment: document.getElementById('sbSegment').value,
                description: document.getElementById('sbDesc').value,
                style_tag: '+27',
                product_ids: checked
            };

            try {
                const res = await fetch('/api/looks', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (data.success) {
                    showToast('🎉 Story published! Reloading...');
                    setTimeout(() => window.location.reload(), 800);
                }
            } catch (err) {}
        }

        syncUserHeader();
        updateBadges();

        // =====================================================================
        // EXACT VIDEO 1:1 MOBILE APP CONTROLLER (MATCHING BOTH VIDEOS 1:1)
        // =====================================================================

        const GENDER_DATA = {
            men: {
                ticker: "FRESH LAYERS, JUST LANDED &nbsp;•&nbsp; NEW SEASON OFFERS &nbsp;•&nbsp; WARM LOOKS, COOLER PRICES",
                heroTag: "● WINTERCOLLECTION '24",
                heroTitle: "Winter moves<br>in style.",
                heroSub: "Refresh your cold-weather rotation.",
                heroBtn: "EXPLORE MORE →",
                heroImg: "https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "All", img: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=200", slug: "all" },
                    { label: "Winter", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200", slug: "men-winter" },
                    { label: "Sweatshirts", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", slug: "men-sweatshirts" },
                    { label: "Shackets", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200", slug: "men-shackets" },
                    { label: "Jeans", img: "https://images.unsplash.com/photo-1542272604-787c3835535d?w=200", slug: "men-jeans" },
                ],
                offerTiles: [
                    { name: "Denim Jackets", offer: "UNDER ₹999", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300" },
                    { name: "Solid Sweatshirts", offer: "MIN. 20% OFF", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300" },
                    { name: "Casual Jackets", offer: "MIN. 30% OFF", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=300" },
                    { name: "Casual Blazers", offer: "UP TO 60% OFF", img: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=300" },
                    { name: "Jeans", offer: "UNDER ₹999", img: "https://images.unsplash.com/photo-1542272604-787c3835535d?w=300" },
                    { name: "Pullovers", offer: "MIN. 20% OFF", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300" },
                ],
                editorials: [
                    { title: "URBAN EDGE", img: "https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800" },
                    { title: "STREET CORE", img: "https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800" },
                    { title: "GRAPHIC GAME", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800" },
                ],
                stickyStrip: [
                    { label: "Sweatshirts", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200" },
                    { label: "Pullovers", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200" },
                    { label: "Bomber Jackets", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" },
                    { label: "Formal Trousers", img: "https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=200" },
                    { label: "Casual Jacket", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200" },
                ]
            },
            women: {
                ticker: "FRESH LAYERS, JUST LANDED &nbsp;•&nbsp; NEW SEASON OFFERS &nbsp;•&nbsp; WARM LOOKS, COOLER PRICES",
                heroTag: "● WINTERCOLLECTION '24",
                heroTitle: "Winter moves<br>in style.",
                heroSub: "Refresh your cold-weather rotation.",
                heroBtn: "EXPLORE MORE →",
                heroImg: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "All", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=200", slug: "all" },
                    { label: "Winter", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200", slug: "women-winter" },
                    { label: "Sweatshirts", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", slug: "women-sweatshirts" },
                    { label: "Sarees", img: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200", slug: "women-sarees" },
                    { label: "Ethnic Sets", img: "https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200", slug: "women-ethnic-sets" },
                ],
                offerTiles: [
                    { name: "Casual Jackets", offer: "MIN. 40% OFF", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300" },
                    { name: "Sweatshirts", offer: "MIN. 40% OFF", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300" },
                    { name: "Blazers", offer: "UP TO 70% OFF", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?w=300" },
                    { name: "Shackets", offer: "UNDER ₹899", img: "https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=300" },
                    { name: "Wide Leg Jeans", offer: "UP TO 70% OFF", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=300" },
                    { name: "Cardigans", offer: "MIN. 40% OFF", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=300" },
                ],
                editorials: [
                    { title: "AMBER HAZE", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800" },
                    { title: "MODERN MONOCHROME", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800" },
                ],
                stickyStrip: [
                    { label: "Jeans", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=200" },
                    { label: "Sweatshirts", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200" },
                    { label: "Jackets", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" },
                    { label: "Cardigans", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200" },
                    { label: "Pullovers", img: "https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=200" },
                ]
            },
            girls: {
                ticker: "LITTLE ESSENTIALS &nbsp;•&nbsp; BRIGHT LAYERS &nbsp;•&nbsp; FALL INTO AUTUMN",
                heroTag: "● BRIGHT LAYERS",
                heroTitle: "FALL INTO<br>AUTUMN",
                heroSub: "FOR LITTLE ESSENTIALS",
                heroBtn: "SHOP NOW →",
                heroImg: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "All", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", slug: "all" },
                    { label: "Winterwear", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "girls-winterwear" },
                    { label: "Twin Sets", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", slug: "girls-twin-sets" },
                    { label: "Ethnic Wear", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", slug: "girls-ethnic-wear" },
                    { label: "Frocks", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "girls-frocks" },
                ],
                offerTiles: [
                    { name: "Frocks", offer: "UP TO 75% OFF", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=300" },
                    { name: "Winter Jackets", offer: "MIN. 40% OFF", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300" },
                    { name: "Twin Sets", offer: "UNDER ₹699", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=300" },
                    { name: "Ethnic Sets", offer: "UP TO 65% OFF", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=300" },
                    { name: "Sweaters", offer: "UNDER ₹599", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300" },
                    { name: "Footwear", offer: "MIN. 30% OFF", img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300" },
                ],
                editorials: [],
                stickyStrip: [
                    { label: "Frocks", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200" },
                    { label: "Twin Sets", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200" },
                    { label: "Winterwear", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200" },
                    { label: "Sweaters", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200" },
                    { label: "Ethnic Sets", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200" },
                ]
            },
            boys: {
                ticker: "LITTLE ESSENTIALS &nbsp;•&nbsp; BRIGHT LAYERS &nbsp;•&nbsp; FALL INTO AUTUMN",
                heroTag: "● BRIGHT LAYERS",
                heroTitle: "FALL INTO<br>AUTUMN",
                heroSub: "FOR LITTLE ESSENTIALS",
                heroBtn: "SHOP NOW →",
                heroImg: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "All", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "all" },
                    { label: "Winterwear", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "boys-winterwear" },
                    { label: "Shirts", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", slug: "boys-shirts" },
                    { label: "T Shirts", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "boys-t-shirts" },
                    { label: "Twin Sets", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "boys-twin-sets" },
                ],
                offerTiles: [
                    { name: "Sweatshirts", offer: "UNDER ₹499", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300" },
                    { name: "Regular Jackets", offer: "UNDER ₹699", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300" },
                    { name: "Twinset & Dungarees", offer: "UP TO 75% OFF", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=300" },
                    { name: "Shackets", offer: "UP TO 80% OFF", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300" },
                    { name: "Jogger Set", offer: "UP TO 80% OFF", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300" },
                    { name: "Sweaters", offer: "UP TO 75% OFF", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300" },
                ],
                editorials: [],
                stickyStrip: [
                    { label: "Sweatshirts", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200" },
                    { label: "Jackets", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200" },
                    { label: "Joggers", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200" },
                    { label: "Shackets", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200" },
                    { label: "Twin Sets", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200" },
                ]
            }
        };

        let currentMobileGender = 'men';
        let currentSubcatFilter = 'all';
        let previousMobileScrollPos = 0;

        function toggleMobileDarkDrawer(open) {
            document.getElementById('mDarkDrawer')?.classList.toggle('open', open);
        }

        function switchMobileTab(tabName) {
            showMobileSpinner(260);
            document.querySelectorAll('.m-screen-view').forEach(s => s.classList.remove('active'));
            const target = document.getElementById('mScreen-' + tabName);
            if (target) target.classList.add('active');

            document.querySelectorAll('.m-bottom-tabs .m-btab').forEach(b => b.classList.remove('active'));
            const btn = document.getElementById('mTabBtn-' + tabName);
            if (btn) btn.classList.add('active');

            if (tabName === 'offers') {
                renderOffersLayerProducts();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function showMobileSpinner(duration = 350) {
            const sp = document.getElementById('mCenterSpinner');
            if (sp) {
                sp.classList.add('active');
                setTimeout(() => sp.classList.remove('active'), duration);
            }
        }

        // Gender & "MY FEED" Switcher matching Video 1 & Video 2 (00:00, 00:56 - 01:23)
        function switchMobileGender(gender) {
            currentMobileGender = gender;
            currentSubcatFilter = 'all';

            // Active pill & MY avatar state
            document.querySelectorAll('.m-gender-pill').forEach(b => b.classList.remove('active'));
            const myBtn = document.getElementById('mGTab-my');
            if (myBtn) {
                myBtn.style.borderColor = gender === 'my' ? '#111827' : '#84CC16';
                myBtn.style.boxShadow = gender === 'my' ? '0 0 0 2.5px #84CC16' : '0 1px 4px rgba(0,0,0,0.12)';
            }
            if (gender !== 'my') {
                document.getElementById('mGTab-' + gender)?.classList.add('active');
            }

            // Show center circular lime-green loading spinner (#84CC16)
            showMobileSpinner(340);

            const dynContainer = document.getElementById('mDynamicViewContainer');
            const defContainer = document.getElementById('mDefaultFeedContainer');
            const subcatsRow = document.getElementById('mSubcatsRow');

            // If user tapped the left circular avatar ("MY / My Feed" — Video 2 00:56 - 01:23)
            if (gender === 'my') {
                if (subcatsRow) subcatsRow.style.display = 'none';
                if (defContainer) defContainer.style.display = 'none';
                if (dynContainer) {
                    dynContainer.style.display = 'block';
                    renderDynamicSubcatOrMyFeedView('my-feed', 'MY FEED');
                }
                return;
            }

            if (subcatsRow) subcatsRow.style.display = 'flex';
            if (dynContainer) dynContainer.style.display = 'none';
            if (defContainer) defContainer.style.display = 'block';

            // Render subcategories, hero, ticker, offer grid, exclusives, sticky strip & products
            renderMobileSubcats(gender);
            renderMobileHero(gender);
            renderMobileOfferGrid(gender);
            renderMobileExclusives(gender);
            renderMobileStickyStrip(gender);
            renderMobileProducts(gender);

            // Show age grid only for boys/girls
            const ageGrid = document.getElementById('mAgeGridContainer');
            if (ageGrid) {
                ageGrid.style.display = (gender === 'boys' || gender === 'girls') ? 'block' : 'none';
            }
        }

        function renderMobileSubcats(gender) {
            const data = GENDER_DATA[gender] || GENDER_DATA.men;
            const container = document.getElementById('mSubcatsRow');
            if (!container) return;

            container.innerHTML = data.subcats.map((sc, idx) => `
                <div class="m-subcat-item ${idx === 0 ? 'active' : ''}" onclick="selectSubcatChip(this, '${sc.slug}', '${sc.label}')">
                    <div class="m-subcat-thumb">
                        <img src="${sc.img}" alt="${sc.label}" loading="lazy">
                    </div>
                    <span class="m-subcat-label">${sc.label}</span>
                </div>
            `).join('');
        }

        function selectSubcatChip(el, slug, label = '') {
            document.querySelectorAll('#mSubcatsRow .m-subcat-item').forEach(i => i.classList.remove('active'));
            el.classList.add('active');
            filterSubcategory(slug, label);
        }

        function filterSubcategory(slug, label = '') {
            currentSubcatFilter = slug;
            showMobileSpinner(340);

            const dynContainer = document.getElementById('mDynamicViewContainer');
            const defContainer = document.getElementById('mDefaultFeedContainer');

            if (slug === 'all') {
                if (dynContainer) dynContainer.style.display = 'none';
                if (defContainer) defContainer.style.display = 'block';
                renderMobileProducts(currentMobileGender, 'all');
            } else {
                // Dedicated Sub-Category View matching Video 2 (00:19 - 00:30: Shirts, T Shirts, Winter, etc.)
                if (defContainer) defContainer.style.display = 'none';
                if (dynContainer) {
                    dynContainer.style.display = 'block';
                    renderDynamicSubcatOrMyFeedView(slug, label || slug.replace(/-/g, ' ').toUpperCase());
                }
            }
        }

        // Renders exact "Pick Your Style" + "SIMPLY DESI" + "MADE FOR THE MOMENT" + "It's Going Viral!" view (Video 2 00:19-00:30 & 00:56-01:23)
        function renderDynamicSubcatOrMyFeedView(slug, titleLabel) {
            const dynContainer = document.getElementById('mDynamicViewContainer');
            if (!dynContainer) return;

            // Shimmer skeleton first during green spinner animation
            dynContainer.innerHTML = `
                <div style="padding:14px 12px;">
                    <div class="m-skeleton-box" style="height:180px;border-radius:10px;margin-bottom:12px;"></div>
                    <div class="m-prod-grid-2" style="padding:0;">
                        <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div></div>
                        <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div></div>
                    </div>
                </div>
            `;

            setTimeout(() => {
                const allProds = Object.values(CATALOG);
                let matchingProds = allProds.filter(p => {
                    if (slug === 'my-feed') return true;
                    const q = slug.replace(/^(boys|girls|men|women)-/, '').replace(/-/g, ' ').toLowerCase();
                    const text = `${p.title} ${p.brand} ${p.description} ${p.segment}`.toLowerCase();
                    return text.includes(q) || text.includes(q.replace(/s$/, ''));
                });
                if (matchingProds.length < 6) {
                    matchingProds = matchingProds.concat(allProds);
                }

                const styleTiles = slug === 'my-feed' ? [
                    { name: 'Formal Wear', img: 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=300', q: 'Formal' },
                    { name: 'Ethnic Wear', img: 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=300', q: 'Kurta' },
                    { name: 'Casual Wear', img: 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=300', q: 'Top' },
                    { name: 'Festive Edit', img: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=300', q: 'Saree' },
                    { name: 'Winter Layers', img: 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300', q: 'Jacket' },
                    { name: 'Party Wear', img: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=300', q: 'Dress' },
                ] : [
                    { name: 'Casual Shirts', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=300', q: 'Shirts' },
                    { name: 'Printed Tees', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300', q: 'T-Shirts' },
                    { name: 'Party Wear', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=300', q: 'Boys' },
                    { name: 'Cotton Checks', img: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300', q: 'Polo' },
                    { name: 'Denim & Solid', img: 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=300', q: 'Jeans' },
                    { name: 'Winter Hoodies', img: 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300', q: 'Sweatshirt' },
                ];

                const miniCards = allProds.slice(0, 3);

                dynContainer.innerHTML = `
                    <!-- 1. Pick Your Style 2x3 Grid (Video 2 00:20, 00:57) -->
                    <div style="padding:12px 12px 6px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <b style="font-size:15px;color:#111827;">Pick Your Style</b>
                            <span style="font-size:11px;font-weight:700;color:#84CC16;text-transform:uppercase;">${titleLabel}</span>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;">
                            ${styleTiles.map(st => `
                                <div onclick="openSearchResultsListing('${st.q}')" style="background:#FFFFFF;border:1px solid #F3F4F6;border-radius:8px;overflow:hidden;text-align:center;cursor:pointer;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                                    <div style="width:100%;height:104px;overflow:hidden;background:#F9FAFB;">
                                        <img src="${st.img}" alt="${st.name}" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <span style="font-size:11px;font-weight:600;color:#1F2937;padding:6px 4px;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${st.name}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <!-- 2. SIMPLY DESI Peach 4-Photo Collage Card + 3 Mini Product Cards (Video 2 00:57 - 01:08) -->
                    <div style="margin:10px 12px;background:#FFF7ED;border:1.5px solid #FED7AA;border-radius:12px;padding:12px;">
                        <div onclick="openStoryCollectionModal(1, 'SIMPLY DESI COLLECTION', [${allProds.slice(0,4).map(p=>p.id).join(',')}])" style="display:grid;grid-template-columns:1.7fr 1fr;gap:6px;height:215px;background:#FFFFFF;padding:8px;border-radius:8px;cursor:pointer;position:relative;">
                            <div style="position:relative;height:100%;overflow:hidden;border-radius:4px;">
                                <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=600&q=80" alt="Simply Desi" style="width:100%;height:100%;object-fit:cover;">
                                <div style="position:absolute;bottom:8px;left:8px;right:8px;background:rgba(255,255,255,0.94);padding:6px 8px;border-radius:4px;text-align:center;">
                                    <div style="font-family:Georgia,serif;font-size:12px;font-weight:900;color:#9A3412;letter-spacing:0.5px;">SIMPLY DESI</div>
                                    <span style="font-size:9px;font-weight:800;color:#fff;background:#EA580C;padding:1.5px 7px;border-radius:3px;display:inline-block;margin-top:2px;">SHOP NOW →</span>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-rows:repeat(3,minmax(0,1fr));gap:5px;height:100%;">
                                <div style="overflow:hidden;border-radius:4px;"><img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=300" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                                <div style="overflow:hidden;border-radius:4px;"><img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=300" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                                <div style="position:relative;overflow:hidden;border-radius:4px;">
                                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=300" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.45);color:#fff;font-weight:800;font-size:14px;display:flex;align-items:center;justify-content:center;">+26</div>
                                </div>
                            </div>
                        </div>

                        <!-- 3 Mini Product Cards below SIMPLY DESI -->
                        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:10px;">
                            ${miniCards.map(mp => `
                                <div onclick="openMobilePdp(${mp.id})" style="background:#FFFFFF;border-radius:8px;padding:6px;cursor:pointer;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                                    <div style="width:100%;height:96px;border-radius:5px;overflow:hidden;margin-bottom:5px;">
                                        <img src="${mp.image}" alt="${mp.title}" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <div style="font-size:10.5px;color:#374151;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${mp.title}</div>
                                    <div style="font-size:11px;margin-top:2px;">
                                        <b style="color:#111;">₹${mp.price}</b>
                                        <del style="color:#9CA3AF;font-size:9.5px;">₹${mp.mrp}</del>
                                        <span style="color:#16A34A;font-size:9.5px;font-weight:700;">${mp.discount_percent}% off</span>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <!-- 3. GREEN FRIDAY SALE Banner + MADE FOR THE MOMENT Filterable Section (Video 2 01:09 - 01:11) -->
                    <div onclick="switchMobileTab('offers')" style="margin:10px 12px;background:linear-gradient(90deg,#14532D 0%,#166534 100%);border-radius:10px;padding:12px 14px;color:#FFFFFF;display:flex;align-items:center;justify-content:space-between;cursor:pointer;">
                        <div>
                            <span style="background:#84CC16;color:#111;font-size:9.5px;font-weight:900;padding:2px 6px;border-radius:3px;">GREEN FRIDAY SALE</span>
                            <div style="font-size:16px;font-weight:900;margin-top:4px;">UP TO 85% OFF</div>
                        </div>
                        <span style="background:#FFFFFF;color:#14532D;font-size:11px;font-weight:800;padding:6px 12px;border-radius:16px;">SHOP NOW ❯</span>
                    </div>

                    <!-- MADE FOR THE MOMENT with Sarees | Tops | Dresses | Sets | Kurtas Tabs -->
                    <div style="background:#FDF8F5;padding:14px 12px;margin:10px 0;">
                        <div style="text-align:center;margin-bottom:10px;">
                            <span style="font-size:10px;font-weight:800;letter-spacing:1.5px;color:#9A3412;">★ PARTY & FESTIVE EDIT ★</span>
                            <h3 style="font-family:Georgia,serif;font-size:20px;font-weight:900;color:#1F2937;margin-top:2px;">MADE FOR THE MOMENT</h3>
                        </div>
                        <div style="display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;margin-bottom:12px;" id="mMomentTabs">
                            ${['Sarees', 'Tops', 'Dresses', 'Sets', 'Kurtas'].map((tName, idx) => `
                                <button type="button" onclick="filterMadeForMomentTab('${tName}', this)"
                                        style="padding:6px 14px;border-radius:16px;border:1px solid ${idx===0?'#111827':'#D1D5DB'};background:${idx===0?'#111827':'#FFFFFF'};color:${idx===0?'#FFFFFF':'#374151'};font-size:12px;font-weight:700;cursor:pointer;flex-shrink:0;">
                                    ${tName}
                                </button>
                            `).join('')}
                        </div>
                        <div class="m-prod-grid-2" style="padding:0;" id="mMomentProductsGrid">
                            ${matchingProds.slice(0, 4).map(p => renderSingleMobileProductCard(p)).join('')}
                        </div>
                    </div>

                    <!-- 4. It's Going Viral! — Ankita Manot Story Card (Video 2 00:21 - 00:22, 01:12 - 01:16) -->
                    <div style="padding:8px 12px 18px;">
                        <b style="font-size:16px;color:#111827;display:block;margin-bottom:8px;">It's Going Viral!</b>
                        <div class="m-kriti-look-card" style="margin:0;" onclick="openStoryCollectionModal(1, 'LIMEROAD EXCLUSIVE STOR', [${allProds.slice(0,4).map(p=>p.id).join(',')}])">
                            <div class="m-kriti-header">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Ankita Manot">
                                <div>
                                    <b style="font-size:13.5px;color:#111;display:block;">Ankita Manot</b>
                                    <span style="font-size:11px;color:#6B7280;">194 followers</span>
                                </div>
                            </div>
                            <div class="m-kriti-collage">
                                <div style="height:100%;overflow:hidden;">
                                    <img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                                <div style="display:grid;grid-template-rows:1fr 1fr;gap:6px;height:100%;">
                                    <div style="overflow:hidden;">
                                        <img src="https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <div style="position:relative;overflow:hidden;">
                                        <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        <span style="position:absolute;bottom:6px;right:6px;background:rgba(0,0,0,0.68);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;">🖼️ 29</span>
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                                <b style="font-size:13.5px;color:#111;">LIMEROAD EXCLUSIVE STOR</b>
                                <div style="display:flex;gap:12px;">
                                    <button type="button" onclick="event.stopPropagation();showToast('❤️ Added to Liked Stories!')" style="background:none;border:none;font-size:19px;color:#D3145A;cursor:pointer;">♡</button>
                                    <button type="button" onclick="event.stopPropagation();shareOnWhatsApp('Check out Ankita Manot Exclusive Story on LimeRoad!')" style="background:none;border:none;font-size:18px;cursor:pointer;">⊶</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }, 220);
        }

        function filterMadeForMomentTab(tabName, btnEl) {
            document.querySelectorAll('#mMomentTabs button').forEach(b => {
                b.style.background = '#FFFFFF';
                b.style.color = '#374151';
                b.style.borderColor = '#D1D5DB';
            });
            btnEl.style.background = '#111827';
            btnEl.style.color = '#FFFFFF';
            btnEl.style.borderColor = '#111827';

            showMobileSpinner(240);
            const grid = document.getElementById('mMomentProductsGrid');
            if (!grid) return;

            const q = tabName.toLowerCase().replace(/s$/, '');
            const allProds = Object.values(CATALOG);
            let matched = allProds.filter(p => (`${p.title} ${p.description}`).toLowerCase().includes(q));
            if (matched.length < 4) matched = matched.concat(allProds);

            grid.innerHTML = matched.slice(0, 4).map(p => renderSingleMobileProductCard(p)).join('');
        }

        function renderSingleMobileProductCard(p) {
            const bestPrice = Math.max(199, Math.round(p.price * 0.89));
            const isLiked = wishlist.includes(p.id);
            const isAmber = (p.rating || 4.2) < 4.0;
            return `
                <div class="m-prod-card" onclick="openMobilePdp(${p.id})">
                    <div class="m-prod-imgbox">
                        <img src="${p.image}" alt="${p.title}" loading="lazy">
                        <span class="m-rating-badge ${isAmber ? 'amber' : ''}">★ ${Number(p.rating || 4.2).toFixed(1)}</span>
                    </div>
                    <div class="m-prod-title-row">
                        <span class="m-prod-name">${p.title}</span>
                        <button type="button" class="m-heart-btn ${isLiked ? 'liked' : ''}" onclick="event.stopPropagation();toggleWishlist(${p.id});this.classList.toggle('liked');this.textContent = this.classList.contains('liked') ? '❤️' : '♡';" style="background:none;border:none;font-size:18px;cursor:pointer;padding:0;">
                            ${isLiked ? '❤️' : '♡'}
                        </button>
                    </div>
                    <div class="m-prod-price-row">
                        <b>₹${p.price}</b>
                        <del>₹${p.mrp}</del>
                        <span class="m-disc">${p.discount_percent}% off</span>
                    </div>
                    <div class="m-best-price-row">
                        <span class="m-bp-icon">%</span>
                        <span>Best Price ₹ ${bestPrice}</span>
                    </div>
                </div>
            `;
        }

        function renderMobileHero(gender) {
            const data = GENDER_DATA[gender] || GENDER_DATA.men;
            const heroEl = document.getElementById('mHeroContainer');
            const tickerEl = document.getElementById('mLimeTicker');
            if (!heroEl) return;

            heroEl.innerHTML = `
                <div class="m-hero-box">
                    <img src="${data.heroImg}" alt="${data.heroTitle}" loading="eager">
                    <div class="m-hero-gradient">
                        <span class="m-hero-tag">${data.heroTag}</span>
                        <div class="m-hero-title">${data.heroTitle}</div>
                        <div class="m-hero-sub">${data.heroSub}</div>
                        <button type="button" class="m-hero-btn" onclick="showToast('🛍️ Exploring ${data.heroTag}')">${data.heroBtn}</button>
                    </div>
                </div>
            `;

            if (tickerEl) {
                tickerEl.innerHTML = data.ticker;
            }
        }

        function renderMobileOfferGrid(gender) {
            const data = GENDER_DATA[gender] || GENDER_DATA.men;
            const grid = document.getElementById('mCatGrid3');
            if (!grid) return;

            grid.innerHTML = data.offerTiles.map(t => `
                <div class="m-cg-card" onclick="openSearchResultsListing('${t.name}')">
                    <div class="m-cg-img"><img src="${t.img}" alt="${t.name}" loading="lazy"></div>
                    <span class="m-cg-name">${t.name}</span>
                    <span class="m-cg-offer">${t.offer}</span>
                </div>
            `).join('');
        }

        function renderMobileExclusives(gender) {
            const data = GENDER_DATA[gender] || GENDER_DATA.men;
            const container = document.getElementById('mExclusiveSection');
            if (!container) return;

            container.innerHTML = data.editorials.map(ed => `
                <div class="m-editorial-card" onclick="openSearchResultsListing('${ed.title}')">
                    <img src="${ed.img}" alt="${ed.title}" loading="lazy">
                    <div class="m-editorial-overlay">
                        <h4>${ed.title}</h4>
                        <span class="m-editorial-btn">EXPLORE NOW ❯</span>
                    </div>
                </div>
            `).join('');
        }

        function renderMobileStickyStrip(gender) {
            const data = GENDER_DATA[gender] || GENDER_DATA.men;
            const strip = document.getElementById('mStickyCatStrip');
            if (!strip) return;

            strip.innerHTML = data.stickyStrip.map(s => `
                <div class="m-sq-cat" onclick="openSearchResultsListing('${s.label}')">
                    <div class="m-sq-cat-img"><img src="${s.img}" alt="${s.label}" loading="lazy"></div>
                    <span>${s.label}</span>
                </div>
            `).join('');
        }

        function renderMobileProducts(gender, filterSlug = 'all') {
            const grid = document.getElementById('mProdGrid2');
            if (!grid) return;

            // Render shimmer skeleton cards first (Video 00:14, 00:20, 00:27)
            grid.innerHTML = `
                <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div><div class="m-skeleton-line short"></div></div>
                <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div><div class="m-skeleton-line short"></div></div>
                <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div><div class="m-skeleton-line short"></div></div>
                <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div><div class="m-skeleton-line short"></div></div>
            `;

            setTimeout(() => {
                let allItems = Object.values(CATALOG);
                let targetSeg = (gender === 'boys' || gender === 'girls') ? 'kids' : gender;

                let filtered = allItems.filter(p => {
                    if (targetSeg === 'kids') {
                        return p.segment === 'kids';
                    }
                    return p.segment === targetSeg;
                });

                if (filtered.length < 6) {
                    filtered = filtered.concat(allItems);
                }

                grid.innerHTML = filtered.map(p => renderSingleMobileProductCard(p)).join('');
            }, 180);
        }

        function renderOffersLayerProducts() {
            const container = document.getElementById('mOfferLayerProducts');
            if (!container) return;
            const prods = Object.values(CATALOG).slice(0, 3);
            container.innerHTML = prods.map(p => `
                <div onclick="handleProductClick(${p.id})" style="border-radius:8px;overflow:hidden;height:130px;cursor:pointer;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.08);">
                    <img src="${p.image}" alt="${p.title}" style="width:100%;height:100%;object-fit:cover;">
                </div>
            `).join('');
        }

        function switchMobileCatTab(tab, el) {
            document.querySelectorAll('#mScreen-categories button').forEach(b => {
                b.style.fontWeight = '500';
                b.style.color = '#4B5563';
                b.style.borderBottomColor = 'transparent';
            });
            el.style.fontWeight = '800';
            el.style.color = '#111';
            el.style.borderBottomColor = '#111';
            showMobileSpinner(220);
        }

        // =========================================================================
        // SMART BENGALI & ENGLISH VOICE SEARCH WITH FUZZY MATCHING (LimeRoad 1:1)
        // =========================================================================

        const VOICE_SYNONYMS = {
            'জিন্স': ['jeans', 'denim', 'skinny', 'flared', 'palazzo', 'bottoms', 'pants', 'trousers'],
            'জিনস': ['jeans', 'denim', 'pants', 'bottoms', 'trousers'],
            'ডেনিম': ['denim', 'jeans'],
            'প্যান্ট': ['pants', 'pant', 'trouser', 'trousers', 'palazzo', 'bottoms', 'jeans'],
            'প্যান্টস': ['pants', 'pant', 'trousers', 'palazzo', 'bottoms', 'jeans'],
            'ট্রাউজার': ['trouser', 'trousers', 'formal trousers', 'pants', 'bottoms'],
            'পালাজো': ['palazzo', 'pants', 'bottoms', 'wide-leg'],
            'শাড়ি': ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'ethnic'],
            'শাড়ি': ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'ethnic'],
            'সাড়ি': ['saree', 'sarees', 'silk'],
            'সারি': ['saree', 'sarees'],
            'কুর্তি': ['kurti', 'kurtas', 'kurta', 'anarkali', 'tunic', 'ethnic', 'sets'],
            'কুর্তা': ['kurta', 'kurtas', 'kurti', 'ethnic'],
            'কামিজ': ['kurti', 'kurta', 'ethnic sets'],
            'শার্ট': ['shirt', 'shirts', 'casual shirt', 'shackets'],
            'সার্ট': ['shirt', 'shirts', 'casual shirt'],
            'টি শার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee'],
            'টিশার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee'],
            'টি-শার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee'],
            'পোশাক': ['dress', 'dresses', 'frocks', 'gown', 'ethnic', 'twin sets', 'outfit'],
            'জামা': ['dress', 'frock', 'shirt', 'kurti', 'outfit'],
            'কাপড়': ['dress', 'saree', 'kurti', 'shirt', 'jeans'],
            'ড্রেস': ['dress', 'dresses', 'frocks', 'gown', 'maxi', 'midi'],
            'ফ্রক': ['frock', 'frocks', 'dress', 'girls frocks'],
            'টপ': ['top', 'tops', 'blouse', 'peplum', 'tunic', 'crop top'],
            'টপস': ['top', 'tops', 'blouse', 'peplum', 'tunic'],
            'ব্লাউজ': ['blouse', 'top', 'peplum'],
            'জ্যাকেট': ['jacket', 'jackets', 'bomber jackets', 'casual jacket'],
            'সোয়েটার': ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'সোয়েটার': ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'হুডি': ['sweatshirt', 'sweatshirts', 'hoodie'],
            'উইন্টার': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'cardigans', 'pullovers'],
            'শীত': ['winter', 'winterwear', 'sweatshirts', 'jackets'],
            'শীতের পোশাক': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'cardigans', 'pullovers'],
            'ছেলেদের': ['men', 'mens', 'boys'],
            'পুরুষদের': ['men', 'mens', 'male'],
            'পুরুষ': ['men', 'mens'],
            'ছেলে': ['men', 'boys'],
            'মেনস': ['men', 'mens'],
            'মেয়েদের': ['women', 'womens', 'girls', 'ladies'],
            'মহিলাদের': ['women', 'womens', 'ladies'],
            'মহিলা': ['women', 'womens'],
            'লেডিস': ['women', 'womens', 'ladies'],
            'ওম্যান': ['women', 'womens'],
            'বাচ্চাদের': ['kids', 'boys', 'girls', 'baby', 'infant', 'toddler'],
            'বাচ্চা': ['kids', 'boys', 'girls'],
            'শিশু': ['kids', 'infant', 'baby'],
            'কিডস': ['kids', 'boys', 'girls'],
            'ছোটদের': ['kids', 'boys', 'girls'],
            'জুতো': ['footwear', 'shoes', 'sandals', 'sneakers'],
            'জুতা': ['footwear', 'shoes', 'sandals'],
            'স্যান্ডেল': ['sandals', 'footwear', 'shoes'],
            'স্নিকার্স': ['sneakers', 'shoes', 'footwear'],
            'বেডশিট': ['bedsheets', 'home', 'bedsheet'],
            'চাদর': ['bedsheets', 'home'],
            'কুশন': ['cushions', 'home', 'cushion'],
            'হোম': ['home', 'decor', 'kitchen', 'bedsheets', 'cushions'],
            'কালো': ['black', 'dark'],
            'সাদা': ['white', 'ivory'],
            'নীল': ['blue', 'navy', 'ice blue'],
            'লাল': ['red', 'maroon'],
            'হলুদ': ['yellow', 'mustard', 'sunshine'],
            'গোলাপি': ['pink', 'blush', 'rose'],
            'সবুজ': ['green', 'olive', 'emerald'],
            'ব্রাউন': ['brown', 'espresso', 'tan'],
            'লুকস': ['look', 'looks', 'scrapbook'],
            'স্ক্র্যাপবুক': ['look', 'looks', 'scrapbook']
        };

        // Levenshtein distance for fuzzy character matching
        function calculateLevenshtein(a, b) {
            if (!a || !b) return (a || b || '').length;
            const m = a.length, n = b.length;
            const dp = Array.from({ length: m + 1 }, () => new Array(n + 1).fill(0));
            for (let i = 0; i <= m; i++) dp[i][0] = i;
            for (let j = 0; j <= n; j++) dp[0][j] = j;
            for (let i = 1; i <= m; i++) {
                for (let j = 1; j <= n; j++) {
                    const cost = a[i - 1] === b[j - 1] ? 0 : 1;
                    dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + cost);
                }
            }
            return dp[m][n];
        }

        // Bigram similarity (Dice coefficient) for partial / misspelled word matching
        function calculateBigramSimilarity(str1, str2) {
            if (!str1 || !str2) return 0;
            const s1 = str1.toLowerCase().trim();
            const s2 = str2.toLowerCase().trim();
            if (s1 === s2) return 1;
            if (s1.length < 2 || s2.length < 2) return s1 === s2 ? 1 : 0;

            const getBigrams = str => {
                const bigrams = new Map();
                for (let i = 0; i < str.length - 1; i++) {
                    const bi = str.substr(i, 2);
                    bigrams.set(bi, (bigrams.get(bi) || 0) + 1);
                }
                return bigrams;
            };

            const b1 = getBigrams(s1);
            const b2 = getBigrams(s2);
            let intersection = 0;

            for (const [bi, count] of b1.entries()) {
                if (b2.has(bi)) {
                    intersection += Math.min(count, b2.get(bi));
                }
            }

            const totalBigrams = (s1.length - 1) + (s2.length - 1);
            return (2.0 * intersection) / totalBigrams;
        }

        // Smart Fuzzy Catalog Search Engine
        function smartSearchCatalog(rawQuery) {
            if (!rawQuery) return { matched: [], query: '' };
            const q = rawQuery.toLowerCase().trim();
            const allItems = Object.values(CATALOG);

            // 1. Gather all search terms including Bengali synonyms and tokens
            const searchTerms = new Set();
            searchTerms.add(q);

            const tokens = q.split(/[\s,\-\+]+/).filter(t => t.length > 0);
            tokens.forEach(t => searchTerms.add(t));

            // Check dictionary for synonyms
            for (const [bengaliKey, englishSyns] of Object.entries(VOICE_SYNONYMS)) {
                if (q.includes(bengaliKey) || bengaliKey.includes(q)) {
                    englishSyns.forEach(syn => searchTerms.add(syn.toLowerCase()));
                }
                tokens.forEach(tok => {
                    if (tok.includes(bengaliKey) || bengaliKey.includes(tok)) {
                        englishSyns.forEach(syn => searchTerms.add(syn.toLowerCase()));
                    }
                });
            }

            // Common English root normalizations & typos
            if (q.includes('jean') || q.includes('jeen') || q.includes('jen') || q.includes('jin')) {
                searchTerms.add('jeans');
                searchTerms.add('denim');
            }
            if (q.includes('sari') || q.includes('sary') || q.includes('shari')) {
                searchTerms.add('saree');
            }
            if (q.includes('kurt') || q.includes('krti') || q.includes('kurta')) {
                searchTerms.add('kurti');
                searchTerms.add('kurtas');
            }
            if (q.includes('shrt') || q.includes('sart')) {
                searchTerms.add('shirt');
            }
            if (q.includes('pant') || q.includes('pnt') || q.includes('trouser')) {
                searchTerms.add('pants');
                searchTerms.add('trousers');
                searchTerms.add('palazzo');
            }
            if (q.includes('wint') || q.includes('swet') || q.includes('hood')) {
                searchTerms.add('winter');
                searchTerms.add('sweatshirt');
            }

            const termList = Array.from(searchTerms);

            // 2. Score each product
            const scoredProducts = [];

            for (const p of allItems) {
                let score = 0;
                const title = (p.title || '').toLowerCase();
                const brand = (p.brand || '').toLowerCase();
                const desc = (p.description || '').toLowerCase();
                const catName = (p.category && p.category.name ? p.category.name : '').toLowerCase();
                const catSlug = (p.category && p.category.slug ? p.category.slug : '').toLowerCase();
                const segment = (p.segment || '').toLowerCase();
                const tags = (p.tags || '').toLowerCase();
                const colors = (p.colors || '').toLowerCase();

                // Direct full query match
                if (title.includes(q)) score += 140;
                if (catName.includes(q) || catSlug.includes(q)) score += 120;
                if (brand.includes(q)) score += 90;
                if (desc.includes(q)) score += 60;
                if (segment.includes(q)) score += 40;

                // Match against all expanded terms & partial characters
                for (const term of termList) {
                    if (!term || term.length < 2) continue;

                    // Exact word/substring match
                    if (title.includes(term)) score += 80;
                    if (catName.includes(term) || catSlug.includes(term)) score += 75;
                    if (brand.includes(term)) score += 55;
                    if (desc.includes(term)) score += 35;
                    if (tags.includes(term)) score += 40;
                    if (colors.includes(term)) score += 30;
                    if (segment.includes(term)) score += 25;

                    // Partial character / Substring / Levenshtein match (2-4 letters match as user requested)
                    if (term.length >= 3) {
                        const titleWords = title.split(/\s+/);
                        for (const tw of titleWords) {
                            if (tw.startsWith(term)) score += 50;
                            else if (tw.includes(term)) score += 35;

                            // Levenshtein fuzzy distance test
                            const dist = calculateLevenshtein(tw, term);
                            const maxWLen = Math.max(tw.length, term.length);
                            if (maxWLen >= 4 && dist <= 2) {
                                score += 45;
                            } else if (maxWLen === 3 && dist <= 1) {
                                score += 35;
                            }

                            // Bigram similarity test
                            const sim = calculateBigramSimilarity(tw, term);
                            if (sim >= 0.60) {
                                score += Math.round(sim * 35);
                            }
                        }

                        const catWords = (catName + ' ' + catSlug).split(/[\s\-_]+/);
                        for (const cw of catWords) {
                            if (cw.startsWith(term) || cw.includes(term)) score += 40;
                            const dist = calculateLevenshtein(cw, term);
                            if (Math.max(cw.length, term.length) >= 4 && dist <= 2) {
                                score += 40;
                            }
                            const sim = calculateBigramSimilarity(cw, term);
                            if (sim >= 0.60) score += Math.round(sim * 30);
                        }
                    }
                }

                if (score > 0) {
                    scoredProducts.push({ product: p, score });
                }
            }

            // 3. Sort by relevance score descending
            scoredProducts.sort((a, b) => b.score - a.score);
            let matched = scoredProducts.map(item => item.product);

            // 4. Relaxed fallback if 0 matches found
            if (matched.length === 0 && q.length >= 2) {
                const relaxed = allItems.filter(p => {
                    const text = (p.title + ' ' + p.brand + ' ' + (p.description || '')).toLowerCase();
                    return text.includes(q.substring(0, Math.min(3, q.length)));
                });
                if (relaxed.length > 0) {
                    matched = relaxed;
                }
            }

            return { matched, query: rawQuery };
        }

        // =========================================================================
        // 1. LIVE SEARCH SCREEN ON CLICK & 1-2 CHAR TYPING (Video 2 00:31 - 00:46)
        // 2. SEARCH RESULTS LISTING PAGE ("T-SHIRTS FOR BOYS" — Video 2 00:46 - 00:50)
        // =========================================================================
        let liveSearchGenderFilter = 'all';

        const LIVE_SUGGESTIONS_DB = [
            { label: 't-shirts for boys', count: 4185, q: 'T-Shirts for Boys' },
            { label: 't-shirts for girls', count: 91, q: 'Girls Frocks & Tees' },
            { label: 't-shirts for men', count: 1679, q: 'Men T-Shirts' },
            { label: 't-shirts for women', count: 2410, q: 'Women Tops & Tees' },
            { label: 'sweatshirts & hoodies', count: 1840, q: 'Sweatshirts' },
            { label: 'sarees festive collection', count: 3120, q: 'Sarees' },
            { label: 'kurtas & ethnic sets', count: 2950, q: 'Kurtas' },
            { label: 'jeans & wide leg denims', count: 1540, q: 'Jeans' },
            { label: 'winter jackets & blazers', count: 1190, q: 'Winter Jackets' },
            { label: 'boys shirts & twin sets', count: 940, q: 'Boys Shirts' },
        ];

        const LIVE_BRANDS_DB = [
            'v-mart',
            'crimsoune club',
            'highlander',
            'bersache',
            'oxolloxo',
            'miss chase',
            'soch',
            'vaamsi',
            'classic polo',
            'hopscotch'
        ];

        function openMobileSearchScreen(initialValue = '') {
            const searchScreen = document.getElementById('mScreen-search');
            const wasActive = searchScreen && searchScreen.classList.contains('active');

            document.querySelectorAll('.m-screen-view').forEach(s => s.classList.remove('active'));
            if (searchScreen) searchScreen.classList.add('active');

            const liveInput = document.getElementById('mLiveSearchInput');
            if (liveInput) {
                if (initialValue && liveInput.value !== initialValue) {
                    liveInput.value = initialValue;
                }
                if (!wasActive) {
                    setTimeout(() => liveInput.focus(), 50);
                }
            }
            updateLiveSearchScreen(liveInput ? liveInput.value : initialValue);
        }

        function clearLiveSearchInput() {
            const liveInput = document.getElementById('mLiveSearchInput');
            if (liveInput) {
                liveInput.value = '';
                liveInput.focus();
            }
            const homeInput = document.getElementById('mSearchInput');
            if (homeInput) homeInput.value = '';
            updateLiveSearchScreen('');
        }

        function setSearchGenderFilter(g, btn) {
            liveSearchGenderFilter = g;
            document.querySelectorAll('#mSearchGenderPills .m-search-gpill').forEach(b => {
                b.style.background = '#FFFFFF';
                b.style.color = '#374151';
                b.style.borderColor = '#D1D5DB';
            });
            btn.style.background = '#111827';
            btn.style.color = '#FFFFFF';
            btn.style.borderColor = '#111827';
            showMobileSpinner(220);
            updateLiveSearchScreen(document.getElementById('mLiveSearchInput')?.value || '');
        }

        function updateLiveSearchScreen(rawVal) {
            const q = (rawVal || '').trim().toLowerCase();
            const homeInput = document.getElementById('mSearchInput');
            if (homeInput && homeInput.value !== rawVal) homeInput.value = rawVal;

            const body = document.getElementById('mLiveSearchBody');
            if (!body) return;

            // 1. Filter Keyword Suggestions (Even on 0, 1 or 2 characters!)
            let matchingSuggestions = LIVE_SUGGESTIONS_DB.filter(s => !q || s.label.includes(q) || s.q.toLowerCase().includes(q));
            if (matchingSuggestions.length === 0 && q) {
                matchingSuggestions = [
                    { label: `${q} for boys`, count: 4185, q: rawVal },
                    { label: `${q} for girls`, count: 91, q: rawVal },
                    { label: `${q} for men`, count: 1679, q: rawVal },
                    { label: `${q} for women`, count: 2410, q: rawVal },
                ];
            }

            // 2. Filter Brands
            let matchingBrands = LIVE_BRANDS_DB.filter(b => !q || b.includes(q));
            if (matchingBrands.length === 0) matchingBrands = LIVE_BRANDS_DB.slice(0, 4);

            // 3. Filter Live Products immediately on click (0 chars) or 1-2+ characters using smartSearchCatalog
            const allProds = Object.values(CATALOG);
            let matchingProducts = q ? smartSearchCatalog(rawVal).matched : allProds;
            if (liveSearchGenderFilter !== 'all') {
                const seg = (liveSearchGenderFilter === 'boys' || liveSearchGenderFilter === 'girls') ? 'kids' : liveSearchGenderFilter;
                matchingProducts = matchingProducts.filter(p => p.segment === seg);
            }
            if (matchingProducts.length === 0) {
                matchingProducts = allProds;
            }

            // Highlight typed characters in suggestions
            const highlightText = (text) => {
                if (!q) return text;
                const idx = text.toLowerCase().indexOf(q);
                if (idx === -1) return text;
                return text.substring(0, idx) + `<b style="color:#111827;font-weight:800;">` + text.substring(idx, idx + q.length) + `</b>` + text.substring(idx + q.length);
            };

            body.innerHTML = `
                <!-- Live Keyword Suggestions with Product Counts + ↖ Arrow (Video 2 00:32 - 00:46) -->
                <div style="background:#FFFFFF;">
                    ${matchingSuggestions.slice(0, 5).map(item => `
                        <div onclick="openSearchResultsListing('${item.label.toUpperCase()}', ${item.count})"
                             style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-bottom:1px solid #F3F4F6;cursor:pointer;">
                            <span style="font-size:13.5px;color:#374151;">${highlightText(item.label)}</span>
                            <div style="display:flex;align-items:center;gap:14px;">
                                <span style="font-size:12.5px;color:#9CA3AF;">${item.count}</span>
                                <span style="font-size:15px;color:#6B7280;" onclick="event.stopPropagation();document.getElementById('mLiveSearchInput').value='${item.label}';updateLiveSearchScreen('${item.label}');">↖</span>
                            </div>
                        </div>
                    `).join('')}
                </div>

                <!-- Matching Brands Section (Video 2 00:39 - 00:45) -->
                <div style="padding:12px 14px 6px;background:#FFFFFF;">
                    <b style="font-size:15px;color:#111827;display:block;margin-bottom:6px;">Brands</b>
                    ${matchingBrands.slice(0, 4).map(br => `
                        <div onclick="openSearchResultsListing('${br.toUpperCase()}', 640)"
                             style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F9FAFB;cursor:pointer;">
                            <span style="font-size:13.5px;color:#4B5563;">${br}</span>
                            <span style="font-size:15px;color:#9CA3AF;">↖</span>
                        </div>
                    `).join('')}
                </div>

                <!-- Instant Live Matching Products Grid (Shows immediately on click & while typing 1-2 chars!) -->
                <div style="padding:12px 12px 4px;display:flex;justify-content:space-between;align-items:center;background:#F9FAFB;border-top:1px solid #E5E7EB;">
                    <b style="font-size:13.5px;color:#111827;">${q ? `Matching Products for "${rawVal}"` : 'Trending & Popular Products'} (${matchingProducts.length})</b>
                    <span onclick="openSearchResultsListing('${(rawVal || 'T-SHIRTS FOR BOYS').toUpperCase()}', 4185)" style="font-size:12px;font-weight:700;color:#84CC16;cursor:pointer;">View All ❯</span>
                </div>
                <div class="m-prod-grid-2" id="mLiveInstantGrid">
                    ${matchingProducts.slice(0, 8).map(p => renderSingleMobileProductCard(p)).join('')}
                </div>
            `;

            // Also asynchronously fetch from /api/search if 1+ chars typed
            if (q.length >= 1) {
                clearTimeout(window._liveAjaxTimer);
                window._liveAjaxTimer = setTimeout(async () => {
                    try {
                        const res = await fetch(`/api/search?q=${encodeURIComponent(q)}&segment=${liveSearchGenderFilter}`);
                        const data = await res.json();
                        if (data.success && Array.isArray(data.products) && data.products.length > 0) {
                            const gridEl = document.getElementById('mLiveInstantGrid');
                            if (gridEl) {
                                gridEl.innerHTML = data.products.slice(0, 8).map(p => renderSingleMobileProductCard(p)).join('');
                            }
                        }
                    } catch (err) {}
                }, 120);
            }
        }

        // Open Full Search Results Listing Screen ("T-SHIRTS FOR BOYS" — Video 2 00:46 - 00:50)
        function openSearchResultsListing(rawTerm, totalCount = 4185) {
            const title = (rawTerm || 'T-SHIRTS FOR BOYS').trim().toUpperCase();
            showMobileSpinner(340);

            document.querySelectorAll('.m-screen-view').forEach(s => s.classList.remove('active'));
            const resScreen = document.getElementById('mScreen-search-results');
            if (resScreen) resScreen.classList.add('active');

            const container = document.getElementById('mSearchResultsContainer');
            if (!container) return;

            const allProds = Object.values(CATALOG);
            let matched = smartSearchCatalog(rawTerm || 'boys').matched;
            if (matched.length < 6) {
                matched = matched.concat(allProds);
            }

            const subStyles = [
                { name: 'Printed', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200' },
                { name: 'Graphic', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200' },
                { name: 'Stripes', img: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200' },
                { name: 'Solid', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200' },
                { name: 'Colour Block', img: 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200' },
            ];

            container.innerHTML = `
                <!-- Sticky Header with Title + Item Count + Search/Wishlist/Bag (Video 2 00:46) -->
                <div class="m-topbar">
                    <div class="m-topbar-left" style="min-width:0;flex:1;">
                        <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')" style="font-size:24px;line-height:1;padding:2px 6px;">‹</button>
                        <div style="min-width:0;">
                            <b style="font-size:13.5px;color:#111827;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${title}</b>
                            <span style="font-size:11px;color:#6B7280;display:block;">${totalCount} items</span>
                        </div>
                    </div>
                    <div class="m-topbar-right">
                        <button type="button" class="m-icon-btn" onclick="openMobileSearchScreen('${rawTerm || ''}')">🔍</button>
                        <button type="button" class="m-icon-btn" onclick="openWishlistSheet()">♡</button>
                        <button type="button" class="m-icon-btn" onclick="openCartSheet()">🛍️</button>
                    </div>
                </div>

                <!-- Sub-Style Circular/Rounded Thumbnails Row: Printed | Graphic | Stripes | Solid | Colour Block (Video 2 00:46) -->
                <div style="display:flex;gap:14px;overflow-x:auto;padding:12px 12px 8px;border-bottom:1px solid #F3F4F6;scrollbar-width:none;">
                    ${subStyles.map(ss => `
                        <div onclick="showMobileSpinner(260)" style="display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;cursor:pointer;">
                            <div style="width:58px;height:58px;border-radius:12px;overflow:hidden;border:1px solid #E5E7EB;background:#F9FAFB;">
                                <img src="${ss.img}" alt="${ss.name}" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <span style="font-size:11px;color:#374151;font-weight:500;">${ss.name}</span>
                        </div>
                    `).join('')}
                </div>

                <!-- Filter Pills Row: New | Top Rated (Video 2 00:47) -->
                <div style="display:flex;gap:8px;padding:10px 12px;">
                    <button type="button" onclick="this.classList.toggle('active');showMobileSpinner(240);" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#FFFFFF;font-size:12px;color:#374151;cursor:pointer;">New</button>
                    <button type="button" onclick="this.classList.toggle('active');showMobileSpinner(240);" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#FFFFFF;font-size:12px;color:#374151;cursor:pointer;">Top Rated</button>
                </div>

                <!-- 2-Column Product Results Grid -->
                <div class="m-prod-grid-2" style="padding-bottom:125px;">
                    ${matched.map(p => renderSingleMobileProductCard(p)).join('')}
                </div>

                <!-- Sticky Bottom Sort | 1 Filter Bar (Video 2 00:46 - 00:48) -->
                <div style="position:fixed;bottom:60px;left:0;right:0;background:#FFFFFF;border-top:1px solid #E5E7EB;display:grid;grid-template-columns:1fr 1fr;z-index:430;height:46px;box-shadow:0 -2px 8px rgba(0,0,0,0.04);">
                    <button type="button" onclick="showMobileSpinner(260);showToast('⇅ Sorted by Popularity')" style="border:none;border-right:1px solid #E5E7EB;background:#FFFFFF;font-size:13px;font-weight:700;color:#1F2937;display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;">
                        <span>⇅</span> <span>Sort</span>
                    </button>
                    <button type="button" onclick="showMobileSpinner(260);showToast('⚡ Filter Applied')" style="border:none;background:#FFFFFF;font-size:13px;font-weight:700;color:#1F2937;display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;">
                        <span style="background:#84CC16;color:#111;font-size:10px;font-weight:900;width:17px;height:17px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">1</span>
                        <span>Filter</span>
                    </button>
                </div>
            `;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function handleMobileSearch(term, isVoice = false) {
            if (!term || !term.trim()) {
                openMobileSearchScreen('');
                return;
            }
            openSearchResultsListing(term, 4185);
        }

        function clearMobileSearch() {
            const mInput = document.getElementById('mSearchInput');
            if (mInput) mInput.value = '';
            renderMobileProducts(currentMobileGender);
        }

        // =========================================================================
        // 3. 2-STEP VOICE SEARCH FLOW (Video 2 00:58 - 01:09)
        // Step 1: Dark Permission Dialog ("Allow Limeroad to record audio?")
        // Step 2: White "Voice search — Listening..." Modal with Pulsing Green Mic
        // =========================================================================
        let voiceRecognitionInstance = null;

        function openVoiceSearchFlow() {
            const permModal = document.getElementById('voicePermissionModal');
            if (permModal) {
                permModal.style.display = 'flex';
            }
        }

        function grantVoicePermission(remember = true) {
            if (remember) {
                localStorage.setItem('lr_voice_perm', 'granted');
            }
            const permModal = document.getElementById('voicePermissionModal');
            if (permModal) permModal.style.display = 'none';

            const listenModal = document.getElementById('voiceListeningModal');
            if (listenModal) listenModal.style.display = 'flex';

            const statusEls = document.querySelectorAll('#voiceTranscriptText');
            statusEls.forEach(el => el.textContent = 'Listening...');

            startLiveSpeechRecognition();
        }

        function closeVoiceModals() {
            const permModal = document.getElementById('voicePermissionModal');
            const listenModal = document.getElementById('voiceListeningModal');
            if (permModal) permModal.style.display = 'none';
            if (listenModal) listenModal.style.display = 'none';
            if (voiceRecognitionInstance) {
                try { voiceRecognitionInstance.stop(); } catch (e) {}
            }
        }

        function startLiveSpeechRecognition() {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRecognition) {
                return;
            }
            try {
                voiceRecognitionInstance = new SpeechRecognition();
                voiceRecognitionInstance.lang = 'en-IN';
                voiceRecognitionInstance.interimResults = true;
                voiceRecognitionInstance.maxAlternatives = 1;

                voiceRecognitionInstance.onresult = (event) => {
                    let transcript = '';
                    for (let i = event.resultIndex; i < event.results.length; ++i) {
                        transcript += event.results[i][0].transcript;
                    }
                    const statusEls = document.querySelectorAll('#voiceTranscriptText');
                    if (transcript) {
                        statusEls.forEach(el => el.textContent = `"${transcript}"`);
                    }
                    if (event.results[0].isFinal && transcript.trim().length > 0) {
                        setTimeout(() => simulateVoiceSpoken(transcript.trim()), 450);
                    }
                };

                voiceRecognitionInstance.start();
            } catch (err) {}
        }

        function simulateVoiceSpoken(phrase) {
            const statusEls = document.querySelectorAll('#voiceTranscriptText');
            statusEls.forEach(el => el.textContent = `"${phrase}"`);
            setTimeout(() => {
                closeVoiceModals();
                const homeInput = document.getElementById('mSearchInput');
                if (homeInput) homeInput.value = phrase;
                const topInput = document.getElementById('topSearchInput');
                if (topInput) topInput.value = phrase;
                openSearchResultsListing(phrase, 4185);
            }, 360);
        }

        function startVoiceSearch(context = 'mobile') {
            openVoiceSearchFlow();
        }

        // Camera / Visual Search Scanner
        function triggerCameraSearch() {
            const input = document.getElementById('mCameraInput');
            if (input) input.click();
        }

        function handleCameraSearchImage(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            showMobileSpinner(400);
            showToast('📷 Scanning photo for matching styles...');
            setTimeout(() => {
                openSearchResultsListing('T-SHIRTS FOR BOYS', 4185);
            }, 450);
        }

        // Mobile Notifications Modal
        function openNotificationsModal() {
            let modal = document.getElementById('mNotificationsModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'mNotificationsModal';
                modal.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:99999;display:flex;align-items:flex-end;justify-content:center;';
                modal.innerHTML = `
                    <div style="background:#FFF;width:100%;max-width:500px;border-radius:18px 18px 0 0;padding:20px;max-height:80vh;overflow-y:auto;box-shadow:0 -6px 24px rgba(0,0,0,0.25);">
                        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #E5E7EB;padding-bottom:12px;margin-bottom:14px;">
                            <b style="font-size:16px;color:#111;display:flex;align-items:center;gap:6px;">🔔 বিজ্ঞপ্তি ও বিশেষ অফার</b>
                            <button type="button" onclick="document.getElementById('mNotificationsModal').style.display='none'" style="background:none;border:none;font-size:22px;color:#6B7280;cursor:pointer;">✕</button>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                            <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;padding:12px;display:flex;gap:10px;">
                                <span style="font-size:24px;">🎁</span>
                                <div>
                                    <b style="font-size:13.5px;color:#166534;display:block;">স্পেশাল ওয়েলকাম অফার: ১৫% ছাড়</b>
                                    <p style="font-size:12px;color:#374151;margin:3px 0 0;">MDX Fashion-এ প্রথম অর্ডারে পান ১৫% ছাড় ও ফ্রি হোম ডেলিভারি!</p>
                                </div>
                            </div>
                            <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:12px;padding:12px;display:flex;gap:10px;">
                                <span style="font-size:24px;">🚚</span>
                                <div>
                                    <b style="font-size:13.5px;color:#92400E;display:block;">সহজ ক্যাশ অন ডেলিভারি (COD)</b>
                                    <p style="font-size:12px;color:#374151;margin:3px 0 0;">প্রোডাক্ট হাতে পেয়ে টাকা দিন। কোনো অনলাইন পেমেন্টের বাধ্যবাধকতা নেই।</p>
                                </div>
                            </div>
                            <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:12px;padding:12px;display:flex;gap:10px;">
                                <span style="font-size:24px;">⚡</span>
                                <div>
                                    <b style="font-size:13.5px;color:#1E40AF;display:block;">শীতকালীন হট সেল এখন লাইভ</b>
                                    <p style="font-size:12px;color:#374151;margin:3px 0 0;">জ্যাকেট, সোয়েটার ও হুডি-তে ফ্ল্যাট ৫০% পর্যন্ত ডিসকাউন্ট।</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
            } else {
                modal.style.display = 'flex';
            }
        }

        // Google Phone Number Selector Bottom Sheet (Video 01:05 - 01:10)
        function openGooglePhoneSheet() {
            document.getElementById('mGooglePhoneSheet')?.classList.add('open');
        }

        function closeGooglePhoneSheet() {
            document.getElementById('mGooglePhoneSheet')?.classList.remove('open');
        }

        function selectGooglePhone(phone) {
            closeGooglePhoneSheet();
            const cleanPhone = phone.replace(/\D/g, '');
            document.getElementById('mSignInPhone').value = cleanPhone.slice(-10);
            document.getElementById('mNextSignBtn').style.background = '#84CC16';
            document.getElementById('mNextSignBtn').style.color = '#111827';

            loggedInUser = { name: 'সিমরান ভিআইপি', phone: cleanPhone };
            localStorage.setItem('lr_user', JSON.stringify(loggedInUser));
            syncUserHeader();

            document.getElementById('mDrawerWelcome').textContent = 'স্বাগতম, সিমরান ভিআইপি';
            document.getElementById('mDrawerSignBtn').textContent = `${phone} ✓`;

            showToast(`✅ গুগল সিমে লগইন সম্পন্ন: ${phone}`);
            setTimeout(() => switchMobileTab('home'), 300);
        }

        function handleMobileAppSignIn(e) {
            e.preventDefault();
            const phone = document.getElementById('mSignInPhone').value.trim();
            if (phone.length < 10) {
                showToast('⚠️ অনুগ্রহ করে সঠিক ১০ সংখ্যার মোবাইল নম্বর দিন');
                return;
            }

            loggedInUser = { name: 'সম্মানিত ক্রেতা', phone };
            localStorage.setItem('lr_user', JSON.stringify(loggedInUser));
            syncUserHeader();

            document.getElementById('mDrawerWelcome').textContent = `স্বাগতম, +৯১ ${phone}`;
            document.getElementById('mDrawerSignBtn').textContent = 'যাচাইকৃত অ্যাকাউন্ট ✓';
            showToast(`✅ MDX Fashion-এ স্বাগতম! লগইন সফল: +91 ${phone}`);
            switchMobileTab('home');
        }

        function quickTruecallerLogin() {
            selectGooglePhone('+919883398842');
            showToast('✅ ট্রু-কলার ওয়ান ট্যাপ দিয়ে লগইন সম্পন্ন!');
        }

        // Exact Mobile Product Detail Screen (Video 02:09 - 02:26)
        function openMobilePdp(productId) {
            previousMobileScrollPos = window.scrollY || window.pageYOffset;
            const p = CATALOG[productId];
            if (!p) return;

            const sizes = Array.isArray(p.sizes) && p.sizes.length ? p.sizes : ['26', '28', '30', '32', '34', '36', '38'];
            activePdpSize = sizes[0];
            activePdpColor = (Array.isArray(p.colors) && p.colors[0]) ? p.colors[0] : 'Black';
            const goldPrice = Math.max(199, Math.round(p.price * 0.89));
            const allProds = Object.values(CATALOG);

            const pairHtml = allProds.slice(0, 4).map(item => `
                <div onclick="handleProductClick(${item.id})" style="width:68px;height:84px;border-radius:6px;overflow:hidden;border:1px solid #E5E7EB;flex-shrink:0;cursor:pointer;">
                    <img src="${item.image}" alt="" style="width:100%;height:100%;object-fit:cover;">
                </div>
            `).join('');

            const similarHtml = allProds.slice(0, 4).map(item => `
                <div class="m-prod-card" onclick="handleProductClick(${item.id})">
                    <div class="m-prod-imgbox" style="height:210px;">
                        <img src="${item.image}" alt="">
                        <span class="m-rating-badge">★ ${Number(item.rating || 4.2).toFixed(1)}</span>
                    </div>
                    <div class="m-prod-price-row" style="margin-top:6px;">
                        <b>₹${item.price}</b> <del>₹${item.mrp}</del> <span class="m-disc">${item.discount_percent}% ছাড়</span>
                    </div>
                    <button type="button" class="m-wa-order-btn" onclick="event.stopPropagation(); orderProductOnWhatsApp(${item.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/></svg>
                        <span>হোয়াটসঅ্যাপে অর্ডার</span>
                    </button>
                </div>
            `).join('');

            // Skeleton display for 200ms before PDP resolves (Video 02:09)
            document.getElementById('mPdpContainer').innerHTML = `
                <div style="padding:16px;">
                    <div class="m-skeleton-box" style="height:420px;border-radius:12px;"></div>
                    <div class="m-skeleton-line" style="height:20px;margin-top:14px;"></div>
                    <div class="m-skeleton-line short" style="height:16px;"></div>
                </div>
            `;
            switchMobileTab('pdp');

            setTimeout(() => {
                document.getElementById('mPdpContainer').innerHTML = `
                    <!-- Sticky Topbar -->
                    <div class="m-topbar">
                        <div class="m-topbar-left" style="min-width:0;flex:1;">
                            <button type="button" class="m-MenuBtn" onclick="returnFromPdp()" style="font-size:24px;line-height:1;padding:2px 8px;">‹</button>
                            <b style="font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${p.title}</b>
                        </div>
                        <div class="m-topbar-right">
                            <button type="button" class="m-icon-btn" onclick="switchMobileTab('categories')">🔍</button>
                            <button type="button" class="m-icon-btn" onclick="openWishlistSheet()">♡</button>
                            <button type="button" class="m-icon-btn" onclick="openCartSheet()">🛍️</button>
                        </div>
                    </div>

                    <!-- Hero Product Photo with Carousel Dots & [অনুরূপ কালেকশন] Button (Video 02:09 - 02:11) -->
                    <div style="position:relative;width:100%;height:430px;background:#F3F4F6;">
                        <img src="${p.image}" alt="${p.title}" style="width:100%;height:100%;object-fit:cover;">
                        <div style="position:absolute;bottom:14px;left:50%;transform:translateX(-50%);display:flex;gap:6px;">
                            <span style="width:7px;height:7px;border-radius:50%;background:#84CC16;"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,0.65);"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,0.65);"></span>
                        </div>
                        <button type="button" onclick="document.getElementById('mSimilarSec')?.scrollIntoView({behavior:'smooth'})"
                                style="position:absolute;bottom:12px;right:12px;background:rgba(255,255,255,0.95);border:1px solid #D1D5DB;border-radius:18px;padding:5px 12px;font-size:11.5px;font-weight:700;display:flex;align-items:center;gap:5px;box-shadow:0 2px 6px rgba(0,0,0,0.12);cursor:pointer;">
                            ❐ অনুরূপ কালেকশন
                        </button>
                    </div>

                    <!-- Floating Helpline Button (Video 02:11 - 02:25) -->
                    <div class="m-call-help-btn" onclick="window.location.href='tel:9883398842'">
                        <span style="background:#fff;border:1px solid #E5E7EB;padding:5px 10px;border-radius:14px;font-size:11px;font-weight:700;color:#1D4ED8;box-shadow:0 2px 8px rgba(0,0,0,0.1);">সহায়তা নিন</span>
                        <span style="width:42px;height:42px;border-radius:50%;background:#2563EB;color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 4px 12px rgba(37,99,235,0.4);">📞</span>
                    </div>

                    <!-- Brand & Title + Heart & Share (Video 02:11) -->
                    <div style="padding:12px 14px;border-bottom:1px solid #F3F4F6;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
                            <div style="font-size:14px;color:#374151;line-height:1.35;">
                                <b style="color:#111;">${p.brand}</b> &nbsp;•&nbsp; ${p.title}
                            </div>
                            <div style="display:flex;gap:14px;flex-shrink:0;">
                                <button type="button" onclick="toggleWishlist(${p.id})" style="background:none;border:none;font-size:20px;cursor:pointer;">♡</button>
                                <button type="button" onclick="shareOnWhatsApp('MDX Fashion থেকে পছন্দের পোশাক: ${p.title}')" style="background:none;border:none;font-size:19px;cursor:pointer;">⊶</button>
                            </div>
                        </div>

                        <!-- Pair With Row (Video 02:11 - 02:12) -->
                        <div style="margin-top:12px;">
                            <b style="font-size:13px;color:#111;display:block;margin-bottom:8px;">একসাথে দারুণ মানাবে</b>
                            <div style="display:flex;gap:8px;overflow-x:auto;">${pairHtml}</div>
                        </div>

                        <!-- Price & Gold Price Pill (Video 02:12) -->
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:12px;border-top:1px solid #F3F4F6;">
                            <div>
                                <div style="font-size:18px;font-weight:900;color:#111;">₹ ${p.price} <span style="font-size:13px;color:#9CA3AF;font-weight:400;">ⓘ</span></div>
                                <div style="font-size:11px;color:#6B7280;">সব কর ও ট্যাক্স অন্তর্ভুক্ত</div>
                            </div>
                            <div style="background:#FEF9C3;color:#A16207;padding:6px 12px;border-radius:6px;font-size:12.5px;font-weight:800;">
                                গোল্ড স্পেশাল দাম ₹${goldPrice}
                            </div>
                        </div>

                        <!-- Direct WhatsApp Order button right below price in Mobile PDP -->
                        <div style="margin-top:12px;">
                            <button type="button" class="btn-wa-order-full" onclick="orderProductOnWhatsApp(${p.id})">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/></svg>
                                <span>💬 হোয়াটসঅ্যাপে ছবি ও ডিটেইলস সহ অর্ডার করুন</span>
                            </button>
                        </div>
                    </div>

                    <!-- Applicable Offers Horizontal Cards (Video 02:12 - 02:13) -->
                    <div style="padding:14px;border-bottom:6px solid #F3F4F6;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <b style="font-size:14px;color:#111;">প্রযোজ্য অফারসমূহ</b>
                            <span style="font-size:12px;color:#6B7280;text-decoration:underline;cursor:pointer;" onclick="showToast('অনলাইন পেমেন্টে অতিরিক্ত ১৫% ছাড়')">বিস্তারিত দেখুন</span>
                        </div>
                        <div style="display:flex;gap:10px;overflow-x:auto;scrollbar-width:none;">
                            <div style="min-width:210px;border:1px solid #E5E7EB;border-radius:8px;padding:10px 12px;background:linear-gradient(90deg,#EFF6FF 24%,#FFFFFF 24%);display:flex;align-items:center;gap:12px;">
                                <b style="font-family:Georgia,serif;font-size:20px;color:#93C5FD;">MDX</b>
                                <div style="flex:1;">
                                    <b style="font-size:13px;display:block;">₹ ২০০ ছাড়</b>
                                    <span style="font-size:11px;font-weight:700;color:#374151;">PREPAID15</span>
                                    <p style="font-size:10px;color:#6B7280;margin:2px 0 6px;">₹৯৯৯ এর উপরে কেনাকাটায় অতিরিক্ত ১৫% ছাড়।</p>
                                    <button type="button" onclick="appliedCoupon='PREPAID15';showToast('🎉 কুপন PREPAID15 কপি হয়েছে')" style="width:100%;padding:4px;border:1px solid #D1D5DB;background:#fff;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">কপি করুন</button>
                                </div>
                            </div>
                            <div style="min-width:210px;border:1px solid #E5E7EB;border-radius:8px;padding:10px 12px;background:linear-gradient(90deg,#EFF6FF 24%,#FFFFFF 24%);display:flex;align-items:center;gap:12px;">
                                <b style="font-family:Georgia,serif;font-size:20px;color:#93C5FD;">MDX</b>
                                <div style="flex:1;">
                                    <b style="font-size:13px;display:block;">₹ ১৩৫ ছাড়</b>
                                    <span style="font-size:11px;font-weight:700;color:#374151;">LRNEW200</span>
                                    <p style="font-size:10px;color:#6B7280;margin:2px 0 6px;">₹৫৯৯ এর উপরে কেনাকাটায় বিশেষ ছাড়।</p>
                                    <button type="button" onclick="appliedCoupon='LRNEW200';showToast('🎉 কুপন LRNEW200 কপি হয়েছে')" style="width:100%;padding:4px;border:1px solid #D1D5DB;background:#fff;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">কপি করুন</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Select Size (Video 02:13) -->
                    <div style="padding:14px;border-bottom:6px solid #F3F4F6;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <b style="font-size:14px;color:#111;">সাইজ বেছে নিন</b>
                            <span style="font-size:12px;color:#6B7280;text-decoration:underline;cursor:pointer;" onclick="showToast('স্ট্যান্ডার্ড ইন্ডিয়ান সাইজ মাপজোখ অনুযায়ী')">সাইজ গাইড</span>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;" id="mPdpSizeList">
                            ${sizes.map((s, i) => `
                                <button type="button" onclick="activePdpSize='${s}';document.querySelectorAll('#mPdpSizeList button').forEach(b=>b.style.borderColor='#D1D5DB');this.style.borderColor='#84CC16';"
                                        style="min-width:52px;height:36px;border-radius:8px;border:1.5px solid ${i===0?'#84CC16':'#D1D5DB'};background:#fff;font-size:13px;font-weight:600;color:#374151;cursor:pointer;">
                                    ${s}
                                </button>
                            `).join('')}
                        </div>
                    </div>

                    <!-- Check Delivery Date & 3 Trust Badges (Video 02:13 - 02:14) -->
                    <div style="padding:14px;border-bottom:6px solid #F3F4F6;">
                        <b style="font-size:14px;color:#111;display:block;margin-bottom:10px;">ডেলিভারির তারিখ দেখুন</b>
                        <div style="display:flex;border:1px solid #E5E7EB;border-radius:6px;overflow:hidden;margin-bottom:14px;">
                            <input type="text" id="mPinInput" placeholder="যেমন: ৭০০০০১" maxlength="6" style="flex:1;padding:10px 12px;border:none;outline:none;font-size:13px;">
                            <button type="button" onclick="showToast('✅ আপনার এলাকায় ২-৪ দিনের মধ্যে ডেলিভারি সুবিধা আছে!')" style="padding:0 16px;border:none;background:#F9FAFB;color:#374151;font-weight:700;font-size:13px;cursor:pointer;">যাচাই করুন</button>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center;">
                            <div style="padding:8px 4px;border-right:1px solid #F3F4F6;">
                                <div style="font-size:20px;">🚚</div>
                                <span style="font-size:11px;color:#4B5563;display:block;margin-top:4px;">বিনামূল্যে<br>ডেলিভারি সুবিধা</span>
                            </div>
                            <div style="padding:8px 4px;border-right:1px solid #F3F4F6;">
                                <div style="font-size:20px;">🪙</div>
                                <span style="font-size:11px;color:#4B5563;display:block;margin-top:4px;">ক্যাশ অন<br>ডেলিভারি সুবিধা</span>
                            </div>
                            <div style="padding:8px 4px;">
                                <div style="font-size:20px;">🔄</div>
                                <span style="font-size:11px;color:#4B5563;display:block;margin-top:4px;">৭ দিনের সহজ<br>রিটার্ন ও এক্সচেঞ্জ</span>
                            </div>
                        </div>
                    </div>

                    <!-- Product Highlights Accordion (Video 02:14 - 02:15) -->
                    <div style="padding:14px;border-bottom:6px solid #F3F4F6;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                            <b style="font-size:14px;color:#111;">📦 প্রোডাক্টের বৈশিষ্ট্য</b>
                            <span>⌃</span>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;">
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">কাপড়ের উপাদান</span><b>${p.specs?.material || 'Denim Cotton Stretch'}</b></div>
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">দৈর্ঘ্য</span><b>${p.specs?.length || 'Ankle length'}</b></div>
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">ওয়েস্ট রাইজ</span><b>${p.specs?.['waist rise'] || 'High Rise'}</b></div>
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">ফিটনেস</span><b>${p.specs?.fit || 'Skinny fit'}</b></div>
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">কালার</span><b>${activePdpColor}</b></div>
                            <div><span style="color:#9CA3AF;font-size:11.5px;display:block;">ব্র্যান্ড নাম</span><b>${p.brand}</b></div>
                        </div>
                    </div>

                    <!-- Trending Similar Styles (Video 02:15 - 02:17) -->
                    <div style="padding:14px;" id="mSimilarSec">
                        <b style="font-size:14px;color:#111;display:block;margin-bottom:10px;">অনুরূপ ট্রেন্ডি কালেকশন</b>
                        <div class="m-prod-grid-2" style="padding:0;">${similarHtml}</div>
                    </div>

                    <!-- Sticky Bottom Bar: Add to Cart + Buy Now (Video 02:11 - 02:25) -->
                    <div class="m-pdp-sticky-bar" style="position:fixed;bottom:60px;left:0;right:0;background:#FFFFFF;padding:10px 14px;border-top:1px solid #E5E7EB;display:grid;grid-template-columns:1fr 1fr;gap:10px;z-index:440;">
                        <button type="button" onclick="quickAddToCart(${p.id})"
                                style="padding:12px;border-radius:6px;border:1px solid #9CA3AF;background:#FFFFFF;color:#111827;font-size:14px;font-weight:700;cursor:pointer;">
                            ব্যাগে যোগ করুন
                        </button>
                        <button type="button" onclick="openMobileSizeSheet(${p.id})"
                                style="padding:12px;border-radius:6px;border:none;background:#84CC16;color:#FFFFFF;font-size:14px;font-weight:700;cursor:pointer;">
                            এখনই কিনুন
                        </button>
                    </div>

                    <!-- Slide-Up Select Size Bottom Sheet on Buy Now (Video 02:23 - 02:24) -->
                    <div id="mSizeBottomSheet" onclick="this.style.display='none'" style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:900;display:none;align-items:flex-end;">
                        <div onclick="event.stopPropagation()" style="width:100%;background:#fff;border-radius:18px 18px 0 0;padding:20px 16px;animation:mSlideUpSheet 0.25s ease;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                                <b style="font-size:15px;color:#111;">সাইজ বেছে নিন</b>
                                <span style="font-size:12px;color:#6B7280;text-decoration:underline;">সাইজ গাইড</span>
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
                                ${sizes.map((s, i) => `
                                    <button type="button" onclick="activePdpSize='${s}';this.parentElement.querySelectorAll('button').forEach(b=>b.style.borderColor='#D1D5DB');this.style.borderColor='#84CC16';"
                                            style="min-width:52px;height:36px;border-radius:8px;border:1.5px solid ${i===0?'#84CC16':'#D1D5DB'};background:#fff;font-size:13px;font-weight:600;cursor:pointer;">
                                        ${s}
                                    </button>
                                `).join('')}
                            </div>
                            <div style="margin-bottom:16px;">
                                <span style="font-size:11.5px;color:#6B7280;display:block;">মূল্য</span>
                                <b style="font-size:16px;color:#111;">₹${p.price}</b> <del style="font-size:13px;color:#9CA3AF;">₹${p.mrp}</del> <span style="font-size:13px;color:#65A30D;font-weight:700;">(${p.discount_percent}% ছাড়)</span>
                            </div>
                            <button type="button" onclick="document.getElementById('mSizeBottomSheet').style.display='none';addPdpToCart(${p.id}, true);"
                                    style="width:100%;padding:13px;border:none;border-radius:6px;background:#84CC16;color:#FFFFFF;font-size:15px;font-weight:700;cursor:pointer;margin-bottom:8px;">
                                এখনই কিনুন
                            </button>
                            <button type="button" onclick="document.getElementById('mSizeBottomSheet').style.display='none';orderProductOnWhatsApp(${p.id});" class="btn-wa-order-full">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/></svg>
                                <span>হোয়াটসঅ্যাপে ছবিসহ সরাসরি অর্ডার পাঠান</span>
                            </button>
                        </div>
                    </div>
                `;
            }, 180);
        }

        function returnFromPdp() {
            switchMobileTab('home');
            window.scrollTo({ top: previousMobileScrollPos, behavior: 'auto' });
        }

        function openMobileSizeSheet(productId) {
            if (!requireLogin(() => openMobileSizeSheet(productId), 'এখনই প্রোডাক্ট কিনতে')) return;
            const sheet = document.getElementById('mSizeBottomSheet');
            if (sheet) sheet.style.display = 'flex';
        }

        // Hardware Back Button integration for Android APK WebView
        window.handleAndroidBack = function() {
            const sizeSheet = document.getElementById('mSizeBottomSheet');
            if (sizeSheet && sizeSheet.style.display === 'flex') {
                sizeSheet.style.display = 'none';
                return "true";
            }
            const googleSheet = document.getElementById('mGooglePhoneSheet');
            if (googleSheet && googleSheet.classList.contains('open')) {
                closeGooglePhoneSheet();
                return "true";
            }
            const drawer = document.getElementById('mDarkDrawer');
            if (drawer && drawer.classList.contains('open')) {
                toggleMobileDarkDrawer(false);
                return "true";
            }
            const pdpScreen = document.getElementById('mScreen-pdp');
            if (pdpScreen && pdpScreen.classList.contains('active')) {
                returnFromPdp();
                return "true";
            }
            const activeScreen = document.querySelector('.m-screen-view.active');
            if (activeScreen && activeScreen.id !== 'mScreen-home') {
                switchMobileTab('home');
                return "true";
            }
            return "false";
        };

        // Initialize Home view matching Men (Default from Video 00:00)
        switchMobileGender('men');

        // Infinite Scroll with Shimmer Skeleton Loaders (Video 00:14, 00:20, 00:27)
        let isFetchingMore = false;
        let infiniteScrollOffset = 8;
        window.addEventListener('scroll', () => {
            const homeView = document.getElementById('mScreen-home');
            if (!homeView || !homeView.classList.contains('active')) return;

            const scrollY = window.scrollY || window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight;
            const winHeight = window.innerHeight;

            if (scrollY + winHeight >= docHeight - 200 && !isFetchingMore) {
                isFetchingMore = true;
                const grid = document.getElementById('mProdGrid2');
                if (grid) {
                    const skel = document.createElement('div');
                    skel.id = 'tempSkel';
                    skel.className = 'm-prod-grid-2';
                    skel.style.padding = '0';
                    skel.style.gridColumn = 'span 2';
                    skel.innerHTML = `
                        <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div></div>
                        <div class="m-skeleton-card"><div class="m-skeleton-box"></div><div class="m-skeleton-line"></div></div>
                    `;
                    grid.appendChild(skel);

                    setTimeout(() => {
                        skel.remove();
                        const allProds = Object.values(CATALOG);
                        let nextBatch = allProds.slice(infiniteScrollOffset, infiniteScrollOffset + 6);
                        if (nextBatch.length < 6) {
                            nextBatch = nextBatch.concat(allProds.slice(0, 6 - nextBatch.length));
                        }
                        infiniteScrollOffset = (infiniteScrollOffset + 6) % allProds.length;

                        const moreCards = nextBatch.map(p => {
                            const bestPrice = Math.max(199, Math.round(p.price * 0.89));
                            return `
                                <div class="m-prod-card" onclick="handleProductClick(${p.id})">
                                    <div class="m-prod-imgbox">
                                        <img src="${p.image}" alt="${p.title}" loading="lazy">
                                        <span class="m-rating-badge">★ ${Number(p.rating || 4.2).toFixed(1)}</span>
                                    </div>
                                    <div class="m-prod-title-row">
                                        <span class="m-prod-name">${p.title}</span>
                                        <button type="button" onclick="event.stopPropagation();toggleWishlist(${p.id})" style="background:none;border:none;font-size:18px;">♡</button>
                                    </div>
                                    <div class="m-prod-price-row">
                                        <b>₹${p.price}</b> <del>₹${p.mrp}</del> <span class="m-disc">${p.discount_percent}% ছাড়</span>
                                    </div>
                                    <div class="m-best-price-row">
                                        <span class="m-bp-icon">%</span>
                                        <span>সেরা দাম ₹ ${bestPrice}</span>
                                    </div>
                                    <button type="button" class="m-wa-order-btn" onclick="event.stopPropagation(); orderProductOnWhatsApp(${p.id})" title="হোয়াটসঅ্যাপে অর্ডার করুন">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/></svg>
                                        <span>হোয়াটসঅ্যাপে অর্ডার</span>
                                    </button>
                                </div>
                            `;
                        }).join('');
                        grid.insertAdjacentHTML('beforeend', moreCards);
                        isFetchingMore = false;
                    }, 500);
                }
            }
        });

        // Update Nav Cart Badge count
        function syncMobileBadges() {
            const totalQty = cart.reduce((s, i) => s + i.quantity, 0);
            const badge = document.getElementById('mNavCartBadge');
            if (badge) {
                badge.textContent = totalQty;
                badge.style.display = totalQty > 0 ? 'inline-block' : 'none';
            }
            const wishEl = document.getElementById('mWishBadge');
            if (wishEl) {
                wishEl.textContent = wishlist.length;
            }
        }
        setInterval(syncMobileBadges, 800);

        (function initMegaMenuHover() {
            const megaItems = document.querySelectorAll('.lr-nav-item.has-mega');
            const noMegaItems = document.querySelectorAll('.lr-nav-item.no-mega, .lr-brand-logo, .lr-header-right');
            const dimmer = document.getElementById('megaPageDimmer');
            let closeTimer = null;

            function closeAllMegaMenus() {
                clearTimeout(closeTimer);
                megaItems.forEach(item => item.classList.remove('mega-open'));
                dimmer?.classList.remove('active');
            }

            megaItems.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    clearTimeout(closeTimer);
                    megaItems.forEach(other => {
                        if (other !== item) other.classList.remove('mega-open');
                    });
                    item.classList.add('mega-open');
                    dimmer?.classList.add('active');
                });

                item.addEventListener('mouseleave', () => {
                    closeTimer = setTimeout(() => {
                        item.classList.remove('mega-open');
                        if (!document.querySelector('.lr-nav-item.mega-open')) {
                            dimmer?.classList.remove('active');
                        }
                    }, 60);
                });
            });

            // Moving mouse onto the blank dimmed display or other header items closes Mega Menu immediately
            dimmer?.addEventListener('mouseenter', closeAllMegaMenus);
            dimmer?.addEventListener('mousemove', closeAllMegaMenus);
            dimmer?.addEventListener('click', closeAllMegaMenus);
            noMegaItems.forEach(el => el.addEventListener('mouseenter', closeAllMegaMenus));
        })();
    </script>

    <!-- Floating WhatsApp Helpline Button -->
    <a href="https://wa.me/919883398842?text=নমস্কার,%20MDX%20Fashion%20থেকে%20কেনাকাটার%20জন্য%20যোগাযোগ%20করছি।" target="_blank" rel="noopener noreferrer" class="floating-whatsapp-btn" title="হোয়াটসঅ্যাপ হেল্পলাইন (+91 98833 98842)">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="#FFFFFF">
            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.18 8.18 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.77-1.84-.2-.48-.41-.42-.56-.43l-.48-.01c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.12-.22-.19-.47-.32z"/>
        </svg>
    </a>
</body>
</html>
