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
         1. MDX FASHION STICKY HEADER (1:1 Layout + Full Bengali + Uploaded Logo)
         ===================================================== -->
    <header class="lr-top-header">
        <div class="lr-header-container">
            <div class="lr-header-left">
                <a href="{{ route('home') }}" class="lr-brand-logo" style="display:flex;align-items:center;gap:10px;text-decoration:none;" title="এমডিএক্স ফ্যাশন">
                    <img src="{{ asset('images/logo.png') }}?v=2" alt="MDX Fashion" style="height:52px;width:52px;object-fit:cover;border-radius:50%;border:2px solid #D4AF37;box-shadow:0 2px 8px rgba(0,0,0,0.14);">
                    <div style="display:flex;flex-direction:column;line-height:1.1;">
                        <span style="font-family:Georgia,serif;font-style:italic;font-weight:900;font-size:21px;color:#111111;letter-spacing:-0.3px;">এমডিএক্স ফ্যাশন</span>
                        <span style="font-size:9.5px;font-weight:700;color:#6B7280;letter-spacing:0.3px;">একটি ভি-মার্ট রিটেইল শপ</span>
                    </div>
                </a>

                <nav class="lr-primary-nav" id="primaryMegaNav">
                    <!-- মহিলা (WOMEN) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'women']) }}" class="lr-nav-link {{ $segment === 'women' ? 'active' : '' }}">মহিলা</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-ethnic-sets']) }}" class="mega-pill-heading">এথনিক ও দেশি পোশাক</a>
                                <ul class="mega-links-list">
                                    @foreach([
                                        'কুর্তি ও কুর্তা' => 'কুর্তি',
                                        'ডিজাইনার শাড়ি' => 'শাড়ি',
                                        'এথনিক সেট' => 'এথনিক সেট',
                                        'এথনিক কো-অর্ড সেট' => 'কো-অর্ড সেট',
                                        'লেহেঙ্গা ও ব্লাউজ' => 'শাড়ি',
                                        'এথনিক গাউন ও ড্রেস' => 'ড্রেস',
                                        'স্কার্ট ও পালাজো' => 'বটমওয়্যার',
                                        'লেগিংস, সালোয়ার ও চুড়িদার' => 'বটমওয়্যার',
                                        'শাল ও দোপাট্টা' => 'শীতকালীন',
                                        'টেপার্ড প্যান্ট' => 'বটমওয়্যার',
                                        'উলেন কুর্তি' => 'শীতকালীন',
                                        'আনস্টিচড ও সেমি-স্টিচড স্যুট' => 'স্যুট',
                                    ] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-winter']) }}" class="mega-pill-heading" style="margin-top:16px;">শীতকালীন অ্যাক্সেসরিজ কম্বো</a>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-dresses']) }}" class="mega-pill-heading">ওয়েস্টার্ন ওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach([
                                        'ড্রেস ও গাউন' => 'ড্রেস',
                                        'জিন্স ও ডেনিম' => 'জিন্স',
                                        'জেগিংস' => 'বটমওয়্যার',
                                        'টপস ও ব্লাউজ' => 'টপস',
                                        'টিউনিক টপ' => 'টপস',
                                        'টি-শার্ট' => 'টপস',
                                        'ট্রাউজার ও প্যান্ট' => 'বটমওয়্যার',
                                        'কো-অর্ড সেট' => 'কো-অর্ড সেট',
                                        'ক্যাজুয়াল শার্ট' => 'টপস',
                                        'জাম্পস্যুট' => 'কো-অর্ড সেট',
                                        'শর্টস ও স্কার্ট' => 'বটমওয়্যার',
                                        'কাফতান ড্রেস' => 'ড্রেস',
                                        'শ্রাগ ও কার্ডিগান' => 'শীতকালীন',
                                        'কার্গো ও জগার্স' => 'বটমওয়্যার',
                                        'শ্যাকেট ও জ্যাকেট' => 'জ্যাকেট',
                                        'সোয়েটার ও সোয়েটশার্ট' => 'সোয়েটশার্ট',
                                        'ব্লেজার ও কোট' => 'জ্যাকেট',
                                        'মাফলার, গ্লাভস ও ক্যাপ' => 'শীতকালীন',
                                    ] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-bottoms']) }}" class="mega-pill-heading">স্পোর্টস ও অ্যাক্টিভওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['সুইম ওয়্যার' => 'ড্রেস', 'টাইটস ও যোগা প্যান্ট' => 'বটমওয়্যার', 'ট্র্যাক প্যান্ট' => 'বটমওয়্যার', 'স্পোর্টস ব্রা' => 'নাইটওয়্যার'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-lingerie']) }}" class="mega-pill-heading">নাইটওয়্যার ও স্লিপওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['ব্রা কালেকশন' => 'নাইটওয়্যার', 'প্যান্টি' => 'নাইটওয়্যার', 'লিঞ্জারি সেট' => 'নাইটওয়্যার', 'স্লিপওয়্যার ও পায়জামা সেট' => 'নাইটওয়্যার', 'শেপ ওয়্যার' => 'নাইটওয়্যার', 'ক্যামিসোল ও থার্মাল' => 'শীতকালীন'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-dresses']) }}" class="mega-pill-heading">ওয়েস্টার্ন প্লাস সাইজ</a>
                                <ul class="mega-links-list">
                                    @foreach(['প্লাস সাইজ ড্রেস' => 'ড্রেস', 'প্লাস সাইজ টপস' => 'টপস', 'প্লাস সাইজ কো-অর্ড' => 'কো-অর্ড সেট', 'প্লাস সাইজ টি-শার্ট' => 'টপস'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-accessories']) }}" class="mega-pill-heading">জুয়েলারি ও গহনা</a>
                                <ul class="mega-links-list">
                                    @foreach(['ইমিটেশন জুয়েলারি' => 'অ্যাক্সেসরিজ', 'কানের দুল (Earrings)' => 'অ্যাক্সেসরিজ', 'নেকলেস ও পেন্ডেন্ট' => 'অ্যাক্সেসরিজ', 'আংটি, চুড়ি ও ব্রেসলেট' => 'অ্যাক্সেসরিজ'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-footwear']) }}" class="mega-pill-heading">জুতো ও স্যান্ডেল</a>
                                <ul class="mega-links-list">
                                    @foreach(['ফ্ল্যাট স্যান্ডেল' => 'জুতো', 'হিল জুতো' => 'জুতো', 'ক্যাজুয়াল শু' => 'জুতো', 'ফ্লিপ ফ্লপ' => 'জুতো', 'স্পোর্টস স্নিকার্স' => 'জুতো', 'উইন্টার বুটস' => 'জুতো'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'women', 'category' => 'women-accessories']) }}" class="mega-pill-heading">ইলেকট্রনিক্স ও ঘড়ি</a>
                                <ul class="mega-links-list">
                                    @foreach(['স্মার্ট ওয়াচ' => 'অ্যাক্সেসরিজ', 'ব্লুটুথ স্পিকার' => 'অ্যাক্সেসরিজ', 'ইয়ারবাডস' => 'অ্যাক্সেসরিজ', 'ব্লুটুথ নেকব্যান্ড' => 'অ্যাক্সেসরিজ'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">জনপ্রিয় ব্র্যান্ড</span>
                                <ul class="mega-links-list">
                                    @foreach(['Oxolloxo', 'Miss Chase', 'SOCH', 'Vaamsi', 'Aurelia', 'Clovia', 'Cottinfab', 'Drape And Dazzle', 'Globus', 'Hive91', 'Mojilaa', 'Moomaya', 'Styli', 'Anubhutte', 'V-Mart'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'women', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- পুরুষ (MEN) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'men']) }}" class="lr-nav-link {{ $segment === 'men' ? 'active' : '' }}">পুরুষ</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-shirts']) }}" class="mega-pill-heading">টপ ওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['ক্যাজুয়াল শার্ট' => 'শার্ট', 'কো-অর্ড সেট' => 'শার্ট', 'ফরমাল শার্ট' => 'শার্ট', 'পোলো টি-শার্ট' => 'টি-শার্ট', 'স্যুট ও ব্লেজার' => 'জ্যাকেট', 'রাউন্ড নেক টি-শার্ট' => 'টি-শার্ট', 'ওভারসাইজড টি-শার্ট' => 'টি-শার্ট'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-jeans']) }}" class="mega-pill-heading">বটম ওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['কার্গো প্যান্ট' => 'ট্রাউজার', 'ক্যাজুয়াল ট্রাউজার' => 'ট্রাউজার', 'ফরমাল ট্রাউজার' => 'ট্রাউজার', 'ডেনিম জিন্স' => 'জিন্স', 'জগার্স ও ট্র্যাক প্যান্ট' => 'ট্রাউজার', 'শর্টস ও থ্রি-কোয়ার্টার' => 'ট্রাউজার'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-kurtas']) }}" class="mega-pill-heading">এথনিক ও পাঞ্জাবি</a>
                                <ul class="mega-links-list">
                                    @foreach(['পাঞ্জাবি ও পাজামা সেট' => 'পাঞ্জাবি', 'এথনিক ধুতি ও প্যান্ট' => 'পাঞ্জাবি', 'ডিজাইনার কুর্তা' => 'কুর্তা', 'নেহরু জ্যাকেট' => 'পাঞ্জাবি', 'ওয়েস্ট কোট' => 'পাঞ্জাবি'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-tshirts']) }}" class="mega-pill-heading">স্পোর্টস ওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['স্পোর্টস শর্টস' => 'ট্রাউজার', 'অ্যাক্টিভ টি-শার্ট' => 'টি-শার্ট', 'ট্র্যাক প্যান্ট' => 'ট্রাউজার', 'ট্র্যাক স্যুট' => 'সোয়েটশার্ট'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-footwear']) }}" class="mega-pill-heading">পুরুষদের জুতো</a>
                                <ul class="mega-links-list">
                                    @foreach(['ক্যাজুয়াল শু' => 'জুতো', 'ফরমাল লেদার শু' => 'জুতো', 'নাগরা ও মোজারি' => 'জুতো', 'স্পোর্টস স্নিকার্স' => 'জুতো', 'স্লিপার ও স্যান্ডেল' => 'জুতো'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-winter']) }}" class="mega-pill-heading">শীতকালীন পোশাক</a>
                                <ul class="mega-links-list">
                                    @foreach(['সোয়েটশার্ট ও হুডি' => 'সোয়েটশার্ট', 'বোম্বার জ্যাকেট' => 'জ্যাকেট', 'পুলওভার সোয়েটার' => 'পুলওভার', 'শ্যাকেট' => 'শ্যাকেট', 'শাল ও মাফলার' => 'শীতকালীন', 'থার্মাল ও গ্লাভস' => 'শীতকালীন'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'men', 'category' => 'men-watches']) }}" class="mega-pill-heading">ঘড়ি ও অ্যাক্সেসরিজ</a>
                                <ul class="mega-links-list">
                                    @foreach(['ক্যাপ ও হ্যাট' => 'অ্যাক্সেসরিজ', 'ব্রেসলেট ও কাফলিংক' => 'অ্যাক্সেসরিজ', 'রুমাল ও টাই' => 'অ্যাক্সেসরিজ', 'হেডফোন ও স্পিকার' => 'অ্যাক্সেসরিজ', 'মোজা সেট' => 'অ্যাক্সেসরিজ', 'স্মার্ট ওয়াচ' => 'অ্যাক্সেসরিজ'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">জনপ্রিয় ব্র্যান্ড</span>
                                <ul class="mega-links-list">
                                    @foreach(['Highlander', 'Classic Polo', 'Ketch', 'Puma', 'Roadster', 'Monte Carlo', 'WROGN', 'Fort Collins', 'Peter England', 'Raymond', 'V-Mart'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'men', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- বাচ্চা (KIDS) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'kids']) }}" class="lr-nav-link {{ $segment === 'kids' ? 'active' : '' }}">বাচ্চা</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'boys-t-shirts']) }}" class="mega-pill-heading">ছেলেদের টপওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['গ্রাফিক টি-শার্ট' => 'ছেলেদের টি-শার্ট', 'পোলো টি-শার্ট' => 'ছেলেদের টি-শার্ট', 'ক্যাজুয়াল শার্ট' => 'ছেলেদের শার্ট', 'সোয়েটশার্ট ও হুডি' => 'ছেলেদের শীতের পোশাক', 'জ্যাকেট ও সোয়েটার' => 'ছেলেদের শীতের পোশাক', 'টুইন সেট ও কো-অর্ড' => 'ছেলেদের টুইন সেট'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-boys-sets']) }}" class="mega-pill-heading">ছেলেদের বটমওয়্যার</a>
                                <ul class="mega-links-list">
                                    @foreach(['ডেনিম জিন্স' => 'ছেলেদের পোশাক', 'ট্রাউজার ও প্যান্ট' => 'ছেলেদের পোশাক', 'ট্র্যাক প্যান্ট ও জগার্স' => 'ছেলেদের পোশাক', 'শর্টস ও ডাংগারি' => 'ছেলেদের টুইন সেট'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'girls-frocks']) }}" class="mega-pill-heading">মেয়েদের পোশাক</a>
                                <ul class="mega-links-list">
                                    @foreach(['ড্রেস ও ফ্রক' => 'ফ্রক', 'পার্টি গাউন ড্রেস' => 'ফ্রক', 'টপস ও টি-শার্ট' => 'মেয়েদের ড্রেস', 'কুর্তি ও টিউনিক' => 'মেয়েদের এথনিক', 'টুইন সেট ও কো-অর্ড' => 'মেয়েদের টুইন সেট', 'জ্যাকেট ও সোয়েটার' => 'মেয়েদের শীতের পোশাক'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-ethnic']) }}" class="mega-pill-heading">বাচ্চাদের এথনিক</a>
                                <ul class="mega-links-list">
                                    @foreach(['ছেলেদের পাঞ্জাবি পাজামা' => 'বাচ্চাদের এথনিক', 'ছেলেদের শেরওয়ানি সেট' => 'বাচ্চাদের এথনিক', 'মেয়েদের লেহেঙ্গা চোলি' => 'মেয়েদের এথনিক', 'মেয়েদের কুর্তি স্যুট সেট' => 'মেয়েদের এথনিক'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-footwear']) }}" class="mega-pill-heading">বাচ্চাদের জুতো</a>
                                <ul class="mega-links-list">
                                    @foreach(['ছেলেদের ক্যাজুয়াল শু' => 'বাচ্চাদের জুতো', 'স্পোর্টস স্নিকার্স' => 'বাচ্চাদের জুতো', 'মেয়েদের ব্যালেরিনা ও বেলি' => 'বাচ্চাদের জুতো', 'স্কুল শু ও স্যান্ডেল' => 'বাচ্চাদের জুতো'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">জনপ্রিয় ব্র্যান্ড</span>
                                <ul class="mega-links-list">
                                    @foreach(['Hopscotch', 'Crimsoune Club', 'V-Mart', 'BLISS BOYS', 'Biba Kids'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'kids', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- হোম ডেকর (HOME) -->
                    <div class="lr-nav-item has-mega">
                        <a href="{{ route('home', ['segment' => 'home']) }}" class="lr-nav-link {{ $segment === 'home' ? 'active' : '' }}">হোম ডেকর</a>
                        <div class="mega-dropdown-box">
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-bedsheets']) }}" class="mega-pill-heading">বেডশিট ও বেডরুম</a>
                                <ul class="mega-links-list">
                                    @foreach(['কিং সাইজ বেডশিট' => 'বেডশিট', 'কুইন সাইজ বেডশিট' => 'বেডশিট', 'জয়পুরী কটন বেডশিট' => 'বেডশিট', 'এসি দোহার ও কমফোর্টার' => 'বেডশিট', 'বালিশের কভার সেট' => 'বেডশিট'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-cushions']) }}" class="mega-pill-heading">পর্দা ও কুশন কভার</a>
                                <ul class="mega-links-list">
                                    @foreach(['দরজা ও জানালার পর্দা' => 'কুশন কভার', 'কুশন কভার (৫ পিস সেট)' => 'কুশন কভার', 'ভেলভেট এমব্রয়ডারি কুশন' => 'কুশন কভার', 'সোফা কভার ও দিওয়ান সেট' => 'কুশন কভার'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-decor']) }}" class="mega-pill-heading">ওয়াল ও হোম ডেকর</a>
                                <ul class="mega-links-list">
                                    @foreach(['মেটাল ওয়াল আর্ট' => 'হোম ডেকর', 'ডিজাইনার দেয়াল ঘড়ি' => 'হোম ডেকর', 'ফুলদানি ও কৃত্রিম গাছ' => 'হোম ডেকর', 'শোপিস ও ফটো ফ্রেম' => 'হোম ডেকর'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <a href="{{ route('home', ['segment' => 'home', 'category' => 'home-kitchen']) }}" class="mega-pill-heading">রান্নাঘর ও ডাইনিং</a>
                                <ul class="mega-links-list">
                                    @foreach(['ডিনার সেট ও ক্রোকারিজ' => 'রান্নাঘর সামগ্রী', 'কফি মগ ও টি কাপ' => 'রান্নাঘর সামগ্রী', 'কিচেন স্টোরেজ কন্টেইনার' => 'রান্নাঘর সামগ্রী', 'নন-স্টিক কুকওয়্যার' => 'রান্নাঘর সামগ্রী'] as $bnLabel => $qVal)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'q' => $qVal]) }}">{{ $bnLabel }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <span class="mega-pill-heading">জনপ্রিয় ব্র্যান্ড</span>
                                <ul class="mega-links-list">
                                    @foreach(['Cortina', 'V-Mart', 'SOCH', 'Vaamsi'] as $brandItem)
                                        <li><a href="{{ route('home', ['segment' => 'home', 'brand' => $brandItem]) }}">{{ $brandItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- সেরা অফার (OFFERS) -->
                    <div class="lr-nav-item no-mega">
                        <a href="{{ route('home', ['segment' => 'offers']) }}" class="lr-nav-link offers-color {{ $segment === 'offers' ? 'active' : '' }}">সেরা অফার</a>
                    </div>

                    <!-- ভি-মার্ট (VMART) -->
                    <div class="lr-nav-item no-mega">
                        <a href="{{ route('home', ['segment' => 'all']) }}" class="lr-nav-link vmart-color {{ $segment === 'all' ? 'active' : '' }}">ভি-মার্ট</a>
                    </div>
                </nav>
            </div>

            <!-- Right 4 Utility Icons: স্ক্র্যাপবুক | অনুসন্ধান | ব্যাগ | প্রোফাইল -->
            <div class="lr-header-right" style="display:flex;align-items:center;gap:14px;">

                <button type="button" class="lr-util-item" onclick="openScrapbookModal()">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="#212121"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/></svg>
                    <span class="u-label">স্ক্র্যাপবুক</span>
                </button>

                <button type="button" class="lr-util-item" onclick="toggleSearchBar()">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="2.2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <span class="u-label">অনুসন্ধান</span>
                </button>

                <button type="button" class="lr-util-item" onclick="openCartSheet()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#212121"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    <span class="util-badge" id="cartBadge">0</span>
                    <span class="u-label">ব্যাগ</span>
                </button>

                <!-- PROFILE Popover (1:1 Match with Screenshot 6 in Bengali) -->
                <div class="profile-popover-wrap" id="profileWrap">
                    <button type="button" class="lr-util-item" onclick="document.getElementById('profileWrap').classList.toggle('open')">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#212121"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span class="u-label">প্রোফাইল</span>
                    </button>

                    <div class="profile-popover">
                        <div class="pp-welcome" id="userWelcomeTitle">স্বাগতম!</div>
                        <div class="pp-sub" id="userWelcomeSub">অ্যাকাউন্টের তথ্য ও অর্ডার দেখতে</div>
                        <button type="button" class="pp-login-btn" id="userLoginBtn" onclick="openLoginModal()">লগইন করুন</button>

                        <div class="pp-divider"></div>
                        <ul class="pp-links">
                            <li><button type="button" onclick="openProfileOrdersSheet()">আমার অর্ডারসমূহ</button></li>
                            <li><button type="button" onclick="openProfileOrdersSheet()">রিটার্ন ও পরিবর্তন</button></li>
                            <li><button type="button" onclick="openProfileOrdersSheet()">এমডিএক্স ক্রেডিট</button></li>
                        </ul>

                        <div class="pp-divider"></div>
                        <ul class="pp-links">
                            <li><button type="button" onclick="showToast('📞 হেল্পলাইন: +৯১ ৯৮৮৩৩ ৯৮৮৪২')">গ্রাহক সহায়তা</button></li>
                            <li><button type="button" onclick="openWishlistSheet()">পছন্দের তালিকা ও সাহায্য (<span id="wishlistBadge">0</span>)</button></li>
                        </ul>

                        <div class="pp-divider"></div>
                        <div style="padding-top:4px;">
                            <button type="button" onclick="showToast('🌐 ভাষা: বাংলা সক্রিয় আছে')" style="background:#757575;color:#FFFFFF;border:none;border-radius:14px;padding:4px 14px;font-size:12px;font-weight:700;cursor:pointer;">বাংলা</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Background Dimmer for Mega Menu -->
    <div class="mega-page-dimmer" id="megaPageDimmer"></div>

    <!-- Desktop Live Search Overlay with Instant Suggestions & Live Product Cards -->
    <div class="search-modal-bar" id="searchModalBar" style="flex-direction:column;align-items:center;">
        <form action="{{ route('home') }}" method="GET" style="width:100%;max-width:860px;display:flex;gap:10px;align-items:center;">
            <input type="text" name="q" id="topSearchInput" value="{{ $search }}"
                   placeholder="ক্যাটাগরি বা প্রোডাক্ট খুঁজুন (যেমন: শুজ, ওম্যান, বয়েজ, কিডস, শাড়ি, কুর্তি, জিন্স, টি-শার্ট)..."
                   onfocus="handleDesktopLiveSearch(this.value)"
                   oninput="handleDesktopLiveSearch(this.value)"
                   autocomplete="off"
                   class="form-input" style="margin:0;height:42px;font-size:14px;flex:1;">
            <button type="button" onclick="openVoiceSearchFlow()" title="ভয়েস সার্চ" style="background:#F7FEE7;border:1.5px solid #84CC16;border-radius:6px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;color:#65A30D;cursor:pointer;flex-shrink:0;transition:all 0.2s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </button>
            <button type="submit" class="btn-fill-pink" style="flex:0 0 110px;height:42px;padding:0;">অনুসন্ধান</button>
            <button type="button" onclick="toggleSearchBar()" style="border:none;background:#F3F4F6;width:42px;height:42px;border-radius:5px;cursor:pointer;font-size:16px;">✕</button>
        </form>
        <!-- Instant Live Search Results Panel for Desktop -->
        <div id="desktopLiveSearchDropdown" style="width:100%;max-width:860px;max-height:480px;overflow-y:auto;background:#FFFFFF;border:1px solid #E5E7EB;border-radius:10px;margin-top:10px;box-shadow:0 12px 32px rgba(0,0,0,0.14);display:none;padding:14px;"></div>
    </div>

    <!-- =====================================================
         2. SUB-TABS (মহিলা | পুরুষ | মেয়ে | ছেলে) + MY FEED
            & 14 CIRCULAR BUBBLES + SCROLLBAR (1:1 Screenshot 1 & 7)
         ===================================================== -->
    <section class="lr-subnav-section">
        <div class="sub-gender-tabs">
            <a href="{{ route('home', ['segment' => 'women']) }}" class="sub-gender-tab {{ $segment === 'women' ? 'active' : '' }}">মহিলা</a>
            <a href="{{ route('home', ['segment' => 'men']) }}" class="sub-gender-tab {{ $segment === 'men' ? 'active' : '' }}">পুরুষ</a>
            <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-girls-dresses']) }}" class="sub-gender-tab {{ ($activeCategory && $activeCategory->slug === 'kids-girls-dresses') ? 'active' : '' }}">মেয়ে</a>
            <a href="{{ route('home', ['segment' => 'kids', 'category' => 'kids-boys-sets']) }}" class="sub-gender-tab {{ ($activeCategory && $activeCategory->slug === 'kids-boys-sets') ? 'active' : '' }}">ছেলে</a>
        </div>

        <div class="bubbles-row-wrap">
            <div class="my-feed-bubble-group">
                <a href="{{ route('home', ['segment' => $segment]) }}" class="my-feed-item">
                    <div class="my-circle">
                        <div class="my-circle-inner">MY</div>
                    </div>
                    <span class="bubble-label" style="margin-top:6px;">আমার ফিড</span>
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
         3. 2-UP PROMOTIONAL BANNERS STRIP (1:1 Screenshot 1 & 7 in Bengali)
         ===================================================== -->
    @if($banners->count() > 0)
    <section class="banners-strip-wrap">
        <div class="banners-two-up">
            @php $bFirst = $banners->first(); @endphp
            <div class="promo-banner-card" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $bFirst->link_category ?? 'women-bottoms']) }}'">
                <img src="{{ $bFirst->image }}" alt="{{ $bFirst->title }}" class="banner-bg-img">
                <div class="banner-left-overlay">
                    <div class="b-pink-title">বটমওয়্যার</div>
                    <div class="b-white-title">প্রতিটি মুডের সেরা সাজ</div>
                    <div class="b-sub">জিন্স | ট্রাউজার | স্কার্ট | শর্টস ও আরও অনেক</div>
                    <div class="banner-pink-box">
                        <b>১৫% ছাড়</b>
                        <span>প্রিপেইড অর্ডারে</span>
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
                    <div style="font-size:22px;font-weight:900;color:#BC7A6B;line-height:0.95;">মুভ</div>
                    <div style="font-size:22px;font-weight:900;color:#4E241E;line-height:1;">মোর</div>
                    <div style="font-size:11.5px;font-weight:700;color:#212121;margin-top:2px;">সোয়েট বেটার</div>
                    <div style="width:34px;height:3px;background:#212121;margin:7px 0 7px auto;"></div>
                    <div style="font-size:9px;color:#555;line-height:1.3;">প্রতিদিনের ফিটনেস ও<br>স্পোর্টস কালেকশন</div>
                    <div style="font-size:8.5px;color:#777;margin-top:7px;">শুরু মাত্র</div>
                    <div style="font-size:20px;font-weight:900;color:#000;line-height:1;">₹২৪৯</div>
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
            <div id="desktopFilterBanner" style="background:#FFFFFF;padding:11px 16px;border-radius:6px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;border:1px solid #E4E4E4;font-size:12.5px;">
                <div>
                    প্রদর্শিত হচ্ছে:
                    <b style="color:var(--lr-pink);">{{ $activeCategory ? $activeCategory->name : ($brandFilter ?: ($search ? "\"$search\"" : 'ফিল্টার করা কালেকশন')) }}</b>
                    ({{ $products->count() }} টি প্রোডাক্ট)
                </div>
                <a href="{{ route('home', ['segment' => $segment]) }}" style="color:var(--lr-pink);font-weight:700;text-decoration:none;">← সব কালেকশন দেখুন</a>
            </div>
        @endif

        <div class="stories-four-grid" id="desktopStoriesGrid">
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
                            <span class="story-author-text">সৌজন্যে <b>অঙ্কিতা মানোত</b></span>
                        </div>

                        <div class="story-collage-box" onclick="openStoryCollectionModal({{ $look->id }}, 'এমডিএক্স এক্সক্লুসিভ স্টোর', {{ json_encode($lookProds->pluck('id')) }})">
                            <div class="story-main-photo">
                                <img src="{{ $look->cover_image }}" alt="{{ $look->title }}" loading="lazy">
                            </div>
                            <div class="story-right-thumbs">
                                @foreach($sideProds as $idx => $sp)
                                    <div class="story-thumb-item" onclick="event.stopPropagation(); openProductDetail({{ $sp->id }})">
                                        <img src="{{ $sp->image }}" alt="{{ $sp->title }}" loading="lazy">
                                        @if($idx === 2)
                                            <div class="story-plus-overlay" onclick="event.stopPropagation(); openStoryCollectionModal({{ $look->id }}, 'এমডিএক্স এক্সক্লুসিভ স্টোর', {{ json_encode($lookProds->pluck('id')) }})">
                                                {{ $plusCount }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="story-card-footer">
                            <span class="story-footer-title">এমডিএক্স এক্সক্লুসিভ স্টোর</span>
                            <div class="story-footer-icons">
                                <button type="button" class="story-icon-btn" id="lookLikeBtn-{{ $look->id }}" onclick="toggleLikeItem('look', {{ $look->id }})" title="পছন্দ করুন">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#D3145A" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>
                                <button type="button" class="story-icon-btn" onclick="shareOnWhatsApp('এমডিএক্স ফ্যাশন এক্সক্লুসিভ স্টোরি')" title="শেয়ার করুন">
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
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="অঙ্কিতা মানোত" class="story-author-avatar">
                        <span class="story-author-text">সৌজন্যে <b>অঙ্কিতা মানোত</b></span>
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

                    <div style="padding:6px 12px 0;display:flex;justify-content:space-between;align-items:center;font-size:12px;">
                        <span style="color:#111827;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:65%;">{{ $product->title }}</span>
                        <span style="color:#16A34A;font-weight:800;">₹{{ $product->price }} <del style="color:#9CA3AF;font-weight:400;font-size:10.5px;">₹{{ $product->mrp }}</del></span>
                    </div>

                    <div class="story-card-footer">
                        <span class="story-footer-title">এমডিএক্স এক্সক্লুসিভ স্টোর</span>
                        <div class="story-footer-icons">
                            <button type="button" class="story-icon-btn" id="wishBtn-{{ $product->id }}" onclick="toggleWishlist({{ $product->id }})" title="পছন্দের তালিকায় রাখুন">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#D3145A" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                            <button type="button" class="story-icon-btn" onclick="shareOnWhatsApp('এমডিএক্স ফ্যাশন: {{ addslashes($product->title) }} মাত্র ₹{{ $product->price }}')" title="শেয়ার করুন">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#212121" stroke-width="1.9"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            </button>
                        </div>
                    </div>
                </article>

                @if($loop->iteration % 4 === 0 && $banners->count() > 0)
                    @php 
                        $infeedBanner1 = $banners->first(); 
                        $infeedBanner2 = $banners->skip(1)->first() ?? $infeedBanner1;
                    @endphp
                    <div class="infeed-promo-banner-strip" style="grid-column: 1 / -1; margin: 14px 0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.06);">
                        <div class="banners-two-up" style="margin: 0;">
                            <div class="promo-banner-card" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $infeedBanner1->link_category ?? 'women-bottoms']) }}'">
                                <img src="{{ $infeedBanner1->image }}" alt="{{ $infeedBanner1->title }}" class="banner-bg-img">
                                <div class="banner-left-overlay">
                                    <div class="b-pink-title">বটমওয়্যার</div>
                                    <div class="b-white-title">প্রতিটি মুডের সেরা সাজ</div>
                                    <div class="b-sub">জিন্স | ট্রাউজার | স্কার্ট | শর্টস ও আরও অনেক</div>
                                    <div class="banner-pink-box">
                                        <b>১৫% ছাড়</b>
                                        <span>প্রিপেইড অর্ডারে</span>
                                    </div>
                                </div>
                            </div>
                            <div class="promo-banner-card" style="background:#ECEFF1;" onclick="window.location.href='{{ route('home', ['segment' => 'women', 'category' => $infeedBanner2->link_category ?? 'women-tops']) }}'">
                                <img src="{{ $infeedBanner2->image }}" alt="{{ $infeedBanner2->title }}" class="banner-bg-img" style="width:68%;">
                                <div style="position:absolute;top:0;right:0;bottom:0;width:36%;background:rgba(245,245,245,0.96);padding:14px 12px;display:flex;flex-direction:column;justify-content:center;text-align:right;">
                                    <div style="font-size:22px;font-weight:900;color:#BC7A6B;line-height:0.95;">মুভ</div>
                                    <div style="font-size:22px;font-weight:900;color:#4E241E;line-height:1;">মোর</div>
                                    <div style="font-size:11.5px;font-weight:700;color:#212121;margin-top:2px;">সোয়েট বেটার</div>
                                    <div style="width:34px;height:3px;background:#212121;margin:7px 0 7px auto;"></div>
                                    <div style="font-size:9px;color:#555;line-height:1.3;">প্রতিদিনের ফিটনেস ও<br>স্পোর্টস কালেকশন</div>
                                    <div style="font-size:8.5px;color:#777;margin-top:7px;">শুরু মাত্র</div>
                                    <div style="font-size:20px;font-weight:900;color:#000;line-height:1;">₹২৪৯</div>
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
         MDX FASHION MOBILE APP INTERFACE (MATCHING VIDEO 00:00 - 01:28 1:1 IN BENGALI)
         ===================================================================== -->
    <div class="mobile-app-root" id="mobileAppRoot">

        <!-- Center Circular Lime-Green Loading Spinner (#84CC16) on Clean White Overlay (Video 00:06, 00:22, 00:56, 01:08) -->
        <div class="m-center-spinner-overlay" id="mCenterSpinner" style="position:fixed;top:145px;left:0;right:0;bottom:60px;transform:none;background:rgba(255,255,255,0.94);z-index:650;">
            <div class="m-lime-spinner"></div>
        </div>

        <!-- 1. DARK CHARCOAL LEFT HAMBURGER DRAWER (Video 1 00:54 - 01:02 in Bengali + Uploaded Logo) -->
        <div class="m-dark-drawer-backdrop" id="mDarkDrawer" onclick="toggleMobileDarkDrawer(false)">
            <div class="m-dark-drawer" onclick="event.stopPropagation()">
                <div class="m-dd-header">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <img src="{{ asset('images/logo.png') }}?v=2" alt="MDX Fashion" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:1.5px solid #D4AF37;">
                        <div>
                            <div style="font-size:14px;font-weight:800;letter-spacing:0.4px;" id="mDrawerWelcome">স্বাগতম, প্রিয় গ্রাহক</div>
                            <button type="button" onclick="toggleMobileDarkDrawer(false);switchMobileTab('signin')" style="background:none;border:none;color:#A3E635;font-size:12px;font-weight:700;padding:0;cursor:pointer;display:flex;align-items:center;gap:3px;" id="mDrawerSignBtn">
                                লগইন / রেজিস্টার করুন <span style="font-size:12px;">❯</span>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="toggleMobileDarkDrawer(false)" style="background:none;border:none;color:#9CA3AF;font-size:22px;cursor:pointer;line-height:1;padding:4px;">✕</button>
                </div>

                <!-- QR Code Promo Banner inside Dark Drawer -->
                <div class="m-dd-qr-box">
                    <div style="width:42px;height:42px;background:#fff;border-radius:4px;display:flex;align-items:center;justify-content:center;color:#111;font-weight:900;font-size:10px;border:1px solid #E5E7EB;">QR</div>
                    <div style="flex:1;">
                        <b style="font-size:12px;color:#111;display:block;">কিউআর (QR) কোড আছে?</b>
                        <span style="font-size:10.5px;color:#4B5563;">প্রোডাক্ট দেখতে এখনই স্ক্যান করুন</span>
                    </div>
                    <button type="button" class="m-dd-scan-btn" onclick="triggerCameraSearch()">স্ক্যান</button>
                </div>

                <div style="padding-bottom:24px;">
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);openProfileOrdersSheet()">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon" style="color:#84CC16;font-weight:800;">₹</span><span>অর্ডার ট্র্যাক ও ইতিহাস</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileTab('offers')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🎁</span><span>₹৫০ বোনাস জিতুন</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('women')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">👩</span><span>মহিলাদের পোশাক</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('men')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">👨</span><span>পুরুষদের পোশাক</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('boys')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🧒</span><span>ছেলেদের পোশাক</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileGender('girls')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">👧</span><span>মেয়েদের পোশাক</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);openSearchResultsListing('বেডশিট ও হোম ডেকর', 1240)">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🏠</span><span>হোম ও ঘর সাজানো</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);switchMobileTab('offers')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">%</span><span>অফার জোন</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="showToast('🌐 ভাষা: বাংলা (Bengali)')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">বাং</span><span>ভাষা (বাংলা)</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="shareOnWhatsApp('এমডিএক্স ফ্যাশন অ্যাপে কেনাকাটা করুন!')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">⊶</span><span>অ্যাপ শেয়ার করুন</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="toggleMobileDarkDrawer(false);openCartSheet()">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🏷️</span><span>কুপন ও ছাড়</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="showToast('✓ ৭ দিনে সহজ রিটার্ন ও ফ্রি এক্সচেঞ্জ')">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🔄</span><span>রিটার্ন পলিসি</span></span><span>❯</span>
                    </button>
                    <button type="button" class="m-dd-item" onclick="openNotificationsModal()">
                        <span class="m-dd-item-left"><span class="m-dd-circle-icon">🔔</span><span>বিজ্ঞপ্তি ও অফার সেটিংস</span></span><span>❯</span>
                    </button>
                    <div style="padding:16px;font-size:13px;color:#D1D5DB;">ভার্সন : ১৫৫১ • এমডিএক্স ফ্যাশন</div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN A: MOBILE HOME SCREEN (Video 00:00 - 01:28 1:1 in Bengali)
             ===================================================== -->
        <div id="mScreen-home" class="m-screen-view active">
            <!-- Top App Bar (Video 00:00 with Uploaded MDX Fashion Logo + Bell + Heart + Bag) -->
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="toggleMobileDarkDrawer(true)" aria-label="Menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <a href="javascript:void(0)" onclick="switchMobileTab('home');switchMobileGender('men')" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
                        <img src="{{ asset('images/logo.png') }}?v=2" alt="MDX Fashion" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1.5px solid #D4AF37;">
                        <div class="m-logo-stack">
                            <span class="m-logo-main" style="font-size:18px;">এমডিএক্স ফ্যাশন</span>
                            <span class="m-logo-sub">একটি ভি-মার্ট রিটেইল শপ</span>
                        </div>
                    </a>
                </div>
                <div class="m-topbar-right">
                    <button type="button" class="m-icon-btn" onclick="openNotificationsModal()" title="বিজ্ঞপ্তি">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    </button>
                    <button type="button" class="m-icon-btn" onclick="openWishlistSheet()" title="পছন্দের তালিকা">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span class="m-wish-badge" id="mWishBadge" style="display:none;">0</span>
                    </button>
                    <button type="button" class="m-icon-btn" onclick="openCartSheet()" title="ব্যাগ" style="display:none;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span class="m-wish-badge" id="mTopCartBadge" style="background:#84CC16;display:none;">0</span>
                    </button>
                </div>
            </div>

            <!-- Rounded Pill Search Bar with Mic | Camera | QR Scanner (Exact Video 00:00 & 00:58) -->
            <div class="m-search-wrap" style="display:flex;align-items:center;gap:8px;">
                <div class="m-search-pill" style="flex:1;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <input type="text" id="mSearchInput" placeholder="পোশাক, শাড়ি, কুর্তি, জিন্স বা ব্র্যান্ড খুঁজুন..."
                           onfocus="openMobileSearchScreen(this.value)"
                           onclick="openMobileSearchScreen(this.value)"
                           oninput="openMobileSearchScreen(this.value)"
                           autocomplete="off">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <button type="button" id="mVoiceBtn" onclick="openVoiceSearchFlow()" title="ভয়েস সার্চ" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                        </button>
                        <div class="m-s-divider"></div>
                        <button type="button" onclick="triggerCameraSearch()" title="ক্যামেরা সার্চ" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </button>
                        <button type="button" onclick="triggerCameraSearch()" title="কিউআর স্ক্যানার" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                        </button>
                        <input type="file" id="mCameraInput" accept="image/*" capture="environment" style="display:none;" onchange="handleCameraSearchImage(event)">
                    </div>
                </div>
            </div>

            <!-- Left Circular Portrait Avatar (MY / আমার ফিড) + Gender Pills: মহিলা | পুরুষ | মেয়ে | ছেলে (Video 00:00, 00:56) -->
            <div class="m-gender-bar" style="align-items:center;">
                <button type="button" id="mGTab-my" onclick="switchMobileGender('my')" title="আমার ফিড (My Feed)"
                        style="width:36px;height:36px;border-radius:50%;padding:1.5px;border:1.5px solid #D1D5DB;background:#FFFFFF;cursor:pointer;flex-shrink:0;position:relative;display:flex;align-items:center;justify-content:center;transition:all 0.2s;">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="আমার ফিড" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                </button>
                <button type="button" class="m-gender-pill" id="mGTab-women" onclick="switchMobileGender('women')">মহিলা</button>
                <button type="button" class="m-gender-pill active" id="mGTab-men" onclick="switchMobileGender('men')">পুরুষ</button>
                <button type="button" class="m-gender-pill" id="mGTab-girls" onclick="switchMobileGender('girls')">মেয়ে</button>
                <button type="button" class="m-gender-pill" id="mGTab-boys" onclick="switchMobileGender('boys')">ছেলে</button>
            </div>

            <!-- Sub-Category Avatar Row (সবগুলো, শীতকালীন, সোয়েটশার্ট, শ্যাকেট, জিন্স / MY আমার ফিড) -->
            <div class="m-subcats-row" id="mSubcatsRow"></div>

            <!-- Dynamic Sub-Category & "আমার ফিড (My Feed)" View Container (Video 00:19 - 00:30 & 00:56 - 01:23) -->
            <div id="mDynamicViewContainer" style="display:none;"></div>

            <!-- Default Gender Home View Container -->
            <div id="mDefaultFeedContainer">
                <!-- Hero Editorial Banner + Lime Ticker (Video 00:01, 00:08, 00:18) -->
                <div id="mHeroContainer"></div>
                <div class="m-lime-ticker" id="mLimeTicker">নতুন কালেকশন এসেছে &nbsp;•&nbsp; নতুন সিজনের সেরা অফার &nbsp;•&nbsp; আকর্ষণীয় লুক ও সেরা দাম</div>

                <!-- Growing Into New Looks Age Grid (Shown dynamically for Boys / Girls) -->
                <div id="mAgeGridContainer" style="display:none;padding:16px 12px;text-align:center;background:#FAFDF3;">
                    <h3 style="font-family:Georgia,serif;font-size:20px;color:#111;">বয়স অনুযায়ী বাচ্চাদের পোশাক</h3>
                    <p style="font-size:12px;color:#6B7280;margin:4px 0 12px;">(নবজাতক • শিশু • টডলার • কিডস)</p>
                    <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:6px;">
                        <div style="background:#FEF3C7;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">০-৩ মাস</div>
                        <div style="background:#DBEAFE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">৩-৬ মাস</div>
                        <div style="background:#D1FAE5;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-shirts', 'শার্ট')">৬-৯ মাস</div>
                        <div style="background:#FCE7F3;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-t-shirts', 'টি-শার্ট')">৯-১২ মাস</div>
                        <div style="background:#FFEDD5;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-twin-sets', 'টুইন সেট')">১২-১৮ মাস</div>
                        <div style="background:#EDE9FE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">১৮-২৪ মাস</div>
                        <div style="background:#F3E8FF;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">২-৪ বছর</div>
                        <div style="background:#FEE2E2;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-shirts', 'শার্ট')">৪-৬ বছর</div>
                        <div style="background:#ECFCCB;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-t-shirts', 'টি-শার্ট')">৬-৮ বছর</div>
                        <div style="background:#E0F2FE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-twin-sets', 'টুইন সেট')">৮-১০ বছর</div>
                        <div style="background:#CFFAFE;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">১০-১২ বছর</div>
                        <div style="background:#FEF9C3;padding:10px 3px;border-radius:6px;font-size:9px;font-weight:800;color:#111;cursor:pointer;" onclick="filterSubcategory('boys-winterwear', 'শীতকালীন')">১২+ বছর</div>
                    </div>
                </div>

                <!-- 3-Column Category Offer Grid -->
                <div class="m-cat-grid-3" id="mCatGrid3"></div>

                <!-- MDX EXCLUSIVE Neon Banner + Editorial Banners -->
                <div class="m-exclusive-header">
                    <h3>এমডিএক্স ফ্যাশন</h3>
                    <div class="m-ex-sub">এক্সক্লুসিভ</div>
                    <span class="m-ex-pill">কালেকশন দেখুন</span>
                </div>
                <div id="mExclusiveSection"></div>

                <!-- Sticky 5-Square Sub-Category Strip on Scroll -->
                <div class="m-sticky-catstrip" id="mStickyCatStrip"></div>

                <!-- Mobile 2-Column Product Grid with Shimmer Skeleton Loaders -->
                <div class="m-prod-grid-2" id="mProdGrid2"></div>

                <!-- Kriti Community Look Card -->
                <div id="mKritiContainer">
                    <div class="m-kriti-look-card" onclick="openStoryCollectionModal(1, 'কোজি মোড | সোয়েটশার্ট কালেকশন', [1, 2, 3])">
                        <div class="m-kriti-header">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="কৃতি">
                            <div>
                                <b style="font-size:13.5px;color:#111;display:block;">কৃতি ফ্যাশন</b>
                                <span style="font-size:11px;color:#6B7280;">১৬,৪১৪ ফলোয়ার</span>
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
                                    <span style="position:absolute;bottom:6px;right:6px;background:rgba(0,0,0,0.65);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;">🖼️ ৩৭</span>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                            <b style="font-size:14px;color:#111;">কোজি মোড | সোয়েটশার্ট কালেকশন</b>
                            <div style="display:flex;gap:12px;">
                                <button type="button" onclick="event.stopPropagation();showToast('❤️ পছন্দের স্টোরিতে যুক্ত হয়েছে!')" style="background:none;border:none;font-size:18px;">♡</button>
                                <button type="button" onclick="event.stopPropagation();shareOnWhatsApp('এমডিএক্স ফ্যাশন সোয়েটশার্ট কালেকশন দেখুন!')" style="background:none;border:none;font-size:17px;">⊶</button>
                            </div>
                        </div>
                        <p style="font-size:11.5px;color:#6B7280;margin-top:3px;">আকর্ষণীয় প্রিন্ট এবং আরামদায়ক ফিটিংয়ের আধুনিক ফ্যাশন স্টেটমেন্ট।</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN B: "স্টোর (STORE)" TAB SCREEN (Video 00:12 - 00:17)
             ===================================================== -->
        <div id="mScreen-store" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">স্টোর সমূহ</b>
                </div>
                <button type="button" class="m-icon-btn" onclick="switchMobileTab('signin')">👤</button>
            </div>
            <div style="padding:16px 14px;">
                <div style="text-align:center;margin-bottom:16px;">
                    <h2 style="font-size:20px;font-weight:800;color:#854D0E;">আমাদের স্টোর ঘুরে দেখুন</h2>
                    <p style="font-size:12px;color:#6B7280;margin-top:2px;">আপনার জন্য বিশেষভাবে বাছাই করা কালেকশন</p>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('men')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800" alt="ভি-মার্ট" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#DC2626;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">V-MART</span>
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">ভি-মার্ট স্টোর</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">সেরা দামে সেরা ফ্যাশন</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('women')" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800" alt="এমডিএক্স ফ্যাশন" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#84CC16;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">MDX</span>
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">এমডিএক্স এক্সক্লুসিভ</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">প্রতিদিন নতুন ফ্যাশন কালেকশন</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="openSearchResultsListing('শাড়ি কালেকশন', 3120)" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=800" alt="হাউস অফ শাড়ি" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">হাউস অফ শাড়ি</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">ঐতিহ্যবাহী বেনারসি থেকে আধুনিক শাড়ি</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="openSearchResultsListing('ড্রেস ও গাউন', 2410)" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800" alt="সেলেস্তা ড্রেস ক্লাব" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">সেলেস্তা ড্রেস ক্লাব</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">আকর্ষণীয় ওয়েস্টার্ন ও পার্টি ড্রেস</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="openSearchResultsListing('টি-শার্ট ও শার্ট', 1679)" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800" alt="স্ন্যাপআপ" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <span style="background:#F59E0B;color:#fff;font-weight:900;font-size:13px;padding:4px 8px;border-radius:6px;align-self:flex-start;margin-bottom:6px;">S</span>
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">স্ন্যাপআপ ইয়ুথ স্টোর</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">নতুন প্রজন্মের স্মার্ট ফ্যাশন</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="openSearchResultsListing('জিন্স ও বটমওয়্যার', 1540)" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800" alt="রক বটম কোং" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">রক বটম কালেকশন</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">সেরা জিন্স, পালাজো ও ট্রাউজার</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
                <div onclick="openSearchResultsListing('সোয়েটশার্ট ও জগার্স', 1840)" style="position:relative;height:168px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);cursor:pointer;">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800" alt="অ্যাথলিজার" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.78) 0%,rgba(0,0,0,0.2) 70%);padding:18px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;">
                        <div style="font-size:24px;font-weight:900;line-height:1.1;">অ্যাথলিজার ও স্পোর্টস</div>
                        <div style="font-size:12px;opacity:0.9;margin-top:3px;">প্রতিদিনের অ্যাক্টিভ ও জিম ওয়্যার</div>
                        <span style="position:absolute;right:14px;bottom:14px;width:30px;height:30px;border-radius:50%;border:1.5px solid #fff;display:flex;align-items:center;justify-content:center;font-size:13px;">❯</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN C: "ক্যাটাগরি (CATEGORIES)" TAB SCREEN (Video 00:38, 00:51 - 00:53, 01:24 - 01:26)
             ===================================================== -->
        <div id="mScreen-categories" class="m-screen-view">
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px 6px;">
                <button type="button" onclick="switchMobileTab('home')" style="background:none;border:none;font-size:24px;color:#1F2937;cursor:pointer;line-height:1;padding:2px 6px;">‹</button>
                <div class="m-search-pill" style="flex:1;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <input type="text" id="mCatSearchInput" placeholder="সকল স্টোরে প্রোডাক্ট খুঁজুন..."
                           onfocus="openMobileSearchScreen(this.value)"
                           onclick="openMobileSearchScreen(this.value)"
                           oninput="openMobileSearchScreen(this.value)"
                           onkeydown="if(event.key==='Enter')openSearchResultsListing(this.value)">
                    <button type="button" onclick="openVoiceSearchFlow()" title="ভয়েস সার্চ" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;color:#4B5563;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                    </button>
                    <div class="m-s-divider"></div>
                    <button type="button" onclick="triggerCameraSearch()" title="ক্যামেরা স্ক্যান" style="background:none;border:none;cursor:pointer;padding:2px;display:flex;align-items:center;">📷</button>
                </div>
                <button type="button" onclick="triggerCameraSearch()" style="background:none;border:none;cursor:pointer;padding:4px;color:#374151;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </button>
            </div>
            <div style="display:flex;border-bottom:1px solid #E5E7EB;padding:0 12px;">
                <button type="button" onclick="switchMobileCatTab('all', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:800;color:#111;background:none;border:none;border-bottom:2.5px solid #111;cursor:pointer;">সবগুলো</button>
                <button type="button" onclick="switchMobileCatTab('men', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">পুরুষ</button>
                <button type="button" onclick="switchMobileCatTab('women', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">মহিলা</button>
                <button type="button" onclick="switchMobileCatTab('boys', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">ছেলে</button>
                <button type="button" onclick="switchMobileCatTab('girls', this)" style="flex:1;text-align:center;padding:11px 4px;font-size:13.5px;font-weight:500;color:#4B5563;background:none;border:none;border-bottom:2.5px solid transparent;cursor:pointer;">মেয়ে</button>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;padding:14px 12px;" id="mCategoryGridItems">
                <!-- Trending Now Tile -->
                <div onclick="switchMobileTab('home')" style="background:linear-gradient(135deg,#1E293B 0%,#475569 100%);border-radius:10px;padding:10px 8px;color:#fff;display:flex;flex-direction:column;justify-content:center;height:105px;cursor:pointer;">
                    <b style="font-size:12.5px;line-height:1.2;">ট্রেন্ডিং<br>কালেকশন</b>
                    <span style="font-size:9.5px;opacity:0.85;margin-top:6px;">এই সিজনের হট পিকস</span>
                </div>
                <div onclick="openSearchResultsListing('জিন্স প্যান্ট', 1540)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1542272604-787c3835535d?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">রিল্যাক্সড জিন্স</span>
                </div>
                <div onclick="openSearchResultsListing('বোম্বার জ্যাকেট', 1190)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">বোম্বার জ্যাকেট</span>
                </div>
                <div onclick="openSearchResultsListing('ক্যাজুয়াল শার্ট', 1679)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">ক্যাজুয়াল শার্ট</span>
                </div>
                <div onclick="openSearchResultsListing('স্পোর্টস জুতো', 890)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">স্পোর্টস শু</span>
                </div>
                <div onclick="openSearchResultsListing('স্নিকার্স জুতো', 740)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">স্নিকার্স</span>
                </div>
                <div onclick="openSearchResultsListing('বুটস ও ফরমাল জুতো', 620)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">বুটস জুতো</span>
                </div>
                <div onclick="openSearchResultsListing('মাফলার ও শীতকালীন', 530)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">মাফলার</span>
                </div>
                <div onclick="openSearchResultsListing('শাল ও কুর্তি', 980)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">শাল ও চাদর</span>
                </div>
                <div onclick="openSearchResultsListing('শাড়ি ও স্টোল', 3120)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">শাড়ি ও স্টোল</span>
                </div>
                <div onclick="openSearchResultsListing('ব্যাগ ও পার্স', 680)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">হ্যান্ডব্যাগ</span>
                </div>
                <div onclick="openSearchResultsListing('ঘড়ি ও বেল্ট', 540)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">ঘড়ি ও বেল্ট</span>
                </div>
                <div onclick="openSearchResultsListing('ওয়ালেট ও ব্যাগ', 460)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">ওয়ালেট</span>
                </div>
                <div onclick="openSearchResultsListing('সানগ্লাস ও অ্যাক্সেসরিজ', 590)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">সানগ্লাস</span>
                </div>
                <div onclick="openSearchResultsListing('লেডিস জুতো ও স্যান্ডেল', 820)" style="text-align:center;cursor:pointer;">
                    <div style="width:100%;height:78px;border-radius:8px;overflow:hidden;background:#F9FAFB;"><img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <span style="font-size:11px;color:#1F2937;margin-top:5px;display:block;">ব্যালেরিনা জুতো</span>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN D: "অফার (OFFERS)" TAB SCREEN
             ===================================================== -->
        <div id="mScreen-offers" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">সেরা অফার সমূহ</b>
                </div>
                <div class="m-topbar-right">
                    <button type="button" class="m-icon-btn" onclick="openMobileSearchScreen('')">🔍</button>
                    <button type="button" class="m-icon-btn" onclick="openWishlistSheet()">♡</button>
                    <button type="button" class="m-icon-btn" onclick="openCartSheet()">🛍️</button>
                </div>
            </div>
            <!-- 2x4 Circular Offer Badges -->
            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;padding:12px;">
                <div onclick="switchMobileTab('home');switchMobileGender('men')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;border:2px solid #84CC16;"><img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9px;color:#111;display:block;margin-top:4px;line-height:1.2;">৮৫% পর্যন্ত ছাড়<br>গ্রীন ফ্রাইডে</b>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('women')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">এমডিএক্স স্টোর</b>
                </div>
                <div onclick="openSearchResultsListing('সেরা ডিল কালেকশন', 2150)" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">ডিল জোন</b>
                </div>
                <div onclick="switchMobileTab('store')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;background:#DC2626;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:12px;">V-MART</div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">ভি-মার্ট</b>
                </div>
                <div onclick="openSearchResultsListing('ওয়েস্টার্ন ড্রেস ও টপস', 1890)" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">ওয়েস্টার্ন</b>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('men')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">পুরুষ</b>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('girls')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">মেয়ে</b>
                </div>
                <div onclick="switchMobileTab('home');switchMobileGender('boys')" style="text-align:center;cursor:pointer;">
                    <div style="width:68px;height:68px;border-radius:50%;overflow:hidden;margin:0 auto;"><img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200" alt="" style="width:100%;height:100%;object-fit:cover;"></div>
                    <b style="font-size:9.5px;color:#111;display:block;margin-top:4px;">ছেলে</b>
                </div>
            </div>
            <!-- THE WINTER EDIT Hero Banner -->
            <div style="position:relative;height:310px;overflow:hidden;">
                <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80" alt="শীতকালীন স্পেশাল এডিট" style="width:100%;height:100%;object-fit:cover;">
                <div style="position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgba(0,0,0,0.85) 100%);display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding-bottom:18px;color:#fff;">
                    <div style="font-size:26px;font-weight:900;letter-spacing:0.5px;">শীতকালীন <span style="color:#A3E635;">স্পেশাল</span> কালেকশন</div>
                    <div style="font-size:12px;font-weight:700;letter-spacing:1px;margin-top:2px;">আপনার নতুন ফ্যাশন অধ্যায়</div>
                </div>
            </div>
            <div style="background:#F5F0E6;padding:14px 12px;text-align:center;">
                <h4 style="font-size:18px;font-weight:800;letter-spacing:1px;color:#1F2937;margin-bottom:12px;">শীতের সেরা লেয়ারিং</h4>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;" id="mOfferLayerProducts"></div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN E: FULL-SCREEN "লগইন / রেজিস্টার (SIGN IN / SIGN UP)"
             ===================================================== -->
        <div id="mScreen-signin" class="m-screen-view">
            <div class="m-topbar">
                <div class="m-topbar-left">
                    <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')">‹</button>
                    <b style="font-size:16px;">লগইন / রেজিস্টার</b>
                </div>
            </div>
            <div style="padding:18px 16px;">
                <div style="background:linear-gradient(135deg,#FFFBEB 0%,#FEF3C7 100%);border:1px solid #FDE68A;border-radius:10px;padding:16px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-size:11px;color:#374151;">স্বাগতম <b style="font-family:Georgia,serif;"><span style="color:#84CC16;">এমডিএক্স</span> ফ্যাশন</b>-এ</div>
                        <div style="font-size:17px;font-weight:900;color:#111;margin:4px 0;">জিতে নিন <span style="background:#A855F7;color:#fff;padding:1px 7px;border-radius:4px;font-size:14px;">ফ্রি</span><br>সারপ্রাইজ অফার!</div>
                        <div style="font-size:10.5px;color:#B45309;font-weight:700;">আজই লগইন করে আপনার বিশেষ ছাড় দেখুন</div>
                    </div>
                    <div style="font-size:42px;">🎁</div>
                </div>

                <form onsubmit="handleMobileAppSignIn(event)">
                    <input type="tel" id="mSignInPhone" maxlength="10" placeholder="আপনার ১০ সংখ্যার মোবাইল নম্বর দিন"
                           onclick="openGooglePhoneSheet()"
                           oninput="document.getElementById('mNextSignBtn').style.background = this.value.length >= 10 ? '#84CC16' : '#E5E7EB'; document.getElementById('mNextSignBtn').style.color = this.value.length >= 10 ? '#111' : '#6B7280';"
                           style="width:100%;padding:13px 14px;border:1px solid #D1D5DB;border-radius:6px;font-size:14px;outline:none;margin-bottom:14px;" required>

                    <button type="submit" id="mNextSignBtn" style="width:100%;padding:13px;border:none;border-radius:6px;background:#E5E7EB;color:#6B7280;font-size:14px;font-weight:700;cursor:pointer;">
                        পরবর্তী ধাপ (NEXT)
                    </button>
                </form>

                <p style="font-size:11.5px;color:#6B7280;text-align:center;margin:16px 0;line-height:1.5;">
                    এগিয়ে যাওয়ার মাধ্যমে আপনি এমডিএক্স ফ্যাশনের<br>
                    <a href="javascript:void(0)" style="color:#2563EB;">শর্তাবলী</a> এবং <a href="javascript:void(0)" style="color:#2563EB;">গোপনীয়তা নীতি</a> মেনে নিচ্ছেন
                </p>

                <div style="display:flex;align-items:center;gap:10px;margin:20px 0;">
                    <div style="flex:1;height:1px;background:#E5E7EB;"></div>
                    <span style="font-size:12px;color:#6B7280;">অথবা লগইন করুন</span>
                    <div style="flex:1;height:1px;background:#E5E7EB;"></div>
                </div>

                <button type="button" onclick="quickTruecallerLogin()" style="width:100%;padding:13px;border:none;border-radius:6px;background:#1D6AE5;color:#FFFFFF;font-size:14.5px;font-weight:700;cursor:pointer;">
                    ট্রু-কলার ওয়ান ট্যাপ লগইন
                </button>
            </div>

            <!-- Google Phone Number Selector Bottom Sheet -->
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
                    <div class="m-gps-title">একটি ফোন নম্বর বেছে নিন</div>
                    <p class="m-gps-desc">আপনার ফোনের সিম নম্বরটি বেছে নিন, গুগল শুধুমাত্র এই অ্যাপের সাথে নম্বরটি শেয়ার করবে।</p>
                    <div class="m-gps-number-card" onclick="selectGooglePhone('+919382559266')">
                        <div style="width:36px;height:36px;border-radius:50%;background:#E5E7EB;display:flex;align-items:center;justify-content:center;font-size:18px;">📞</div>
                        <div>
                            <div class="m-gps-phone-num">+919382559266</div>
                            <div class="m-gps-phone-sub">প্রাইমারি সিম (Primary SIM)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
             SCREEN F: FULL MOBILE PRODUCT DETAIL PAGE
             ===================================================== -->
        <div id="mScreen-pdp" class="m-screen-view">
            <div id="mPdpContainer"></div>
        </div>

        <!-- =====================================================
             SCREEN G: LIVE SEARCH & INSTANT PRODUCT DISCOVERY (Video 00:31 - 00:45 & 00:49 - 00:50)
             ===================================================== -->
        <div id="mScreen-search" class="m-screen-view">
            <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-bottom:1px solid #E5E7EB;background:#FFFFFF;position:sticky;top:0;z-index:250;">
                <button type="button" onclick="switchMobileTab('home')" style="background:none;border:none;font-size:24px;color:#1F2937;cursor:pointer;line-height:1;padding:2px 6px;">‹</button>
                <div style="flex:1;display:flex;align-items:center;background:#F3F4F6;border:1px solid #E5E7EB;border-radius:20px;padding:7px 12px;gap:8px;">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.35" y2="16.35"/></svg>
                    <input type="text" id="mLiveSearchInput" placeholder="পোশাক, শাড়ি, কুর্তি, জিন্স বা ব্র্যান্ড খুঁজুন..."
                           oninput="updateLiveSearchScreen(this.value)"
                           onkeydown="if(event.key==='Enter')openSearchResultsListing(this.value)"
                           style="flex:1;border:none;background:transparent;outline:none;font-size:13.5px;color:#111827;" autocomplete="off">
                    <button type="button" id="mClearLiveSearchBtn" onclick="clearLiveSearchInput()" style="border:none;background:none;color:#6B7280;font-size:15px;cursor:pointer;">✕</button>
                    <div class="m-s-divider"></div>
                    <button type="button" onclick="triggerCameraSearch()" style="border:none;background:none;color:#374151;cursor:pointer;display:flex;align-items:center;">📷</button>
                    <button type="button" onclick="openVoiceSearchFlow()" style="border:none;background:none;color:#374151;cursor:pointer;display:flex;align-items:center;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                    </button>
                </div>
                <button type="button" onclick="triggerCameraSearch()" style="background:none;border:none;cursor:pointer;padding:4px;color:#374151;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </button>
            </div>

            <!-- Gender Filter Tabs with Bottom Underline inside Live Search (Exact Video 00:33 - 00:42: সবগুলো | পুরুষ | মহিলা | ছেলে | মেয়ে) -->
            <div style="display:flex;border-bottom:1px solid #E5E7EB;padding:0 12px;background:#FFFFFF;" id="mSearchGenderPills">
                <button type="button" class="m-search-gpill active" onclick="setSearchGenderFilter('all', this)" style="flex:1;text-align:center;padding:11px 4px;border:none;border-bottom:2.5px solid #111827;background:transparent;color:#111827;font-size:13px;font-weight:800;cursor:pointer;">সবগুলো</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('men', this)" style="flex:1;text-align:center;padding:11px 4px;border:none;border-bottom:2.5px solid transparent;background:transparent;color:#4B5563;font-size:13px;font-weight:500;cursor:pointer;">পুরুষ</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('women', this)" style="flex:1;text-align:center;padding:11px 4px;border:none;border-bottom:2.5px solid transparent;background:transparent;color:#4B5563;font-size:13px;font-weight:500;cursor:pointer;">মহিলা</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('boys', this)" style="flex:1;text-align:center;padding:11px 4px;border:none;border-bottom:2.5px solid transparent;background:transparent;color:#4B5563;font-size:13px;font-weight:500;cursor:pointer;">ছেলে</button>
                <button type="button" class="m-search-gpill" onclick="setSearchGenderFilter('girls', this)" style="flex:1;text-align:center;padding:11px 4px;border:none;border-bottom:2.5px solid transparent;background:transparent;color:#4B5563;font-size:13px;font-weight:500;cursor:pointer;">মেয়ে</button>
            </div>

            <!-- Live Suggestions List + Brands + Instant Matching Product Grid -->
            <div id="mLiveSearchBody" style="padding-bottom:75px;"></div>
        </div>

        <!-- =====================================================
             SCREEN H: SEARCH RESULTS LISTING PAGE (Video 00:46 - 00:48)
             ===================================================== -->
        <div id="mScreen-search-results" class="m-screen-view">
            <div id="mSearchResultsContainer"></div>
        </div>

        <!-- Floating Bottom-Right GREEN FRIDAY Mini PiP Promo Card (Video 00:00 - 01:23) -->
        <div class="m-pip-promo" id="mPipPromo" onclick="switchMobileTab('offers')">
            <button type="button" class="m-pip-close" onclick="event.stopPropagation();document.getElementById('mPipPromo').style.display='none'">✕</button>
            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=200" alt="গ্রীন ফ্রাইডে" style="width:100%;height:100%;object-fit:cover;opacity:0.75;">
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;text-align:center;">
                <span style="background:#84CC16;color:#111;font-size:8px;font-weight:900;padding:1px 4px;border-radius:2px;">গ্রীন ফ্রাইডে</span>
                <b style="font-size:8.5px;margin-top:2px;">১টি কিনলে ১টি ফ্রি</b>
            </div>
        </div>

        <!-- Sticky 5-Tab Mobile App Bottom Navigation Bar: হোম | স্টোর | ক্যাটাগরি | অফার | ব্যাগ -->
        <nav class="m-bottom-tabs">
            <button type="button" class="m-btab active" id="mTabBtn-home" onclick="switchMobileTab('home')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </span>
                <span>হোম</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-store" onclick="switchMobileTab('store')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/></svg>
                </span>
                <span>স্টোর</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-categories" onclick="switchMobileTab('categories')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                </span>
                <span>ক্যাটাগরি</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-offers" onclick="switchMobileTab('offers')">
                <span class="m-btab-icon-pill">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><line x1="9" y1="15" x2="15" y2="9"/><circle cx="9.5" cy="9.5" r="1"/><circle cx="14.5" cy="14.5" r="1"/></svg>
                </span>
                <span>অফার</span>
            </button>
            <button type="button" class="m-btab" id="mTabBtn-bag" onclick="openCartSheet()">
                <span class="m-btab-icon-pill" style="position:relative;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="util-badge" id="mNavCartBadge" style="position:absolute;top:-4px;right:-4px;display:none;">0</span>
                </span>
                <span>ব্যাগ</span>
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
         VOICE SEARCH 2-STEP MODALS (Video 00:58 - 01:08 in Bengali)
         Step 1: "অডিও রেকর্ড করার অনুমতি দেবেন?"
         Step 2: "ভয়েস সার্চ — শুনছি..." with Green Pulsing Mic
         ===================================================== -->
    <div id="voicePermissionModal" onclick="closeVoiceModals()" style="position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;display:none;align-items:center;justify-content:center;padding:20px;">
        <div onclick="event.stopPropagation()" style="background:#262629;color:#FFFFFF;width:100%;max-width:340px;border-radius:20px;padding:24px 20px;text-align:center;box-shadow:0 16px 40px rgba(0,0,0,0.45);">
            <div style="color:#60A5FA;margin-bottom:12px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </div>
            <div style="font-size:15.5px;font-weight:700;margin-bottom:18px;line-height:1.35;">
                এমডিএক্স ফ্যাশনকে অডিও রেকর্ড করার অনুমতি দেবেন?
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="button" onclick="grantVoicePermission(true)" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    অ্যাপ ব্যবহারের সময়
                </button>
                <button type="button" onclick="grantVoicePermission(false)" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    শুধুমাত্র এই বারের জন্য
                </button>
                <button type="button" onclick="closeVoiceModals()" style="width:100%;padding:12px;border:none;border-radius:12px;background:#1B3B7B;color:#93C5FD;font-size:14px;font-weight:700;cursor:pointer;">
                    অনুমতি দেবেন না
                </button>
            </div>
        </div>
    </div>

    <div id="voiceListeningModal" onclick="closeVoiceModals()" style="position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:2010;display:none;align-items:center;justify-content:center;padding:18px;">
        <div onclick="event.stopPropagation()" style="background:#FFFFFF;color:#111827;width:100%;max-width:350px;border-radius:16px;padding:20px;text-align:center;box-shadow:0 16px 40px rgba(0,0,0,0.35);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <b style="font-size:15px;color:#111;">ভয়েস সার্চ</b>
                <button type="button" onclick="closeVoiceModals()" style="border:none;background:none;font-size:20px;color:#4B5563;cursor:pointer;">✕</button>
            </div>

            <div style="width:72px;height:72px;border-radius:50%;border:2px solid #84CC16;background:#F7FEE7;margin:0 auto 20px;display:flex;align-items:center;justify-content:center;animation:lrMicPulse 1.3s infinite;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#84CC16" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </div>

            <div id="voiceTranscriptText" style="font-size:16px;font-weight:600;color:#111827;margin-bottom:16px;">
                শুনছি... বলুন যা খুঁজতে চান
            </div>

            <!-- Instant Voice Phrase Triggers (Works even if device mic is muted!) -->
            <div style="border-top:1px solid #F3F4F6;padding-top:12px;">
                <span style="font-size:11px;color:#6B7280;display:block;margin-bottom:8px;">মুখে বলুন অথবা নিচের যেকোনো ক্যাটাগরি/ভয়েস কমান্ডে ট্যাপ করুন:</span>
                <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;">
                    @foreach(['শুজ', 'ওম্যান', 'বয়েজ', 'কিডস', 'পুরুষ', 'ছেলেদের টি-শার্ট', 'শাড়ি কালেকশন', 'কুর্তি ও সালোয়ার', 'জিন্স প্যান্ট', 'শীতের জ্যাকেট'] as $vPhrase)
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
                const inp = document.getElementById('topSearchInput');
                handleDesktopLiveSearch(inp ? inp.value : '');
                setTimeout(() => inp?.focus(), 80);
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
                    <span style="font-size:12.5px;color:#555;">সৌজন্যে: <b>অঙ্কিতা মানোত</b></span>
                    <button type="button" onclick="shopFullLook(${JSON.stringify(productIds)});closeModal('storyCollectionModal');" class="btn-fill-pink" style="padding:7px 14px;font-size:11.5px;flex:none;">+ সবগুলো ব্যাগে যোগ করুন</button>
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
                    showToast(!isLiked ? '❤️ আপনার পছন্দের তালিকায় সেভ করা হয়েছে!' : 'পছন্দের তালিকা থেকে সরানো হয়েছে');
                }
            } catch (e) {}
        }

        function updateBadges() {
            const totalQty = cart.reduce((s, i) => s + i.quantity, 0);
            document.getElementById('cartBadge').textContent = totalQty;
            document.getElementById('wishlistBadge').textContent = wishlist.length;
            const credEl = document.getElementById('lrCreditsDisplay');
            if (credEl) credEl.textContent = `${lrCredits} ক্রেডিট`;
        }

        function toggleWishlist(productId) {
            const idx = wishlist.indexOf(productId);
            if (idx > -1) {
                wishlist.splice(idx, 1);
                showToast('উইশলিস্ট থেকে সরানো হয়েছে');
            } else {
                wishlist.push(productId);
                showToast('❤️ উইশলিস্টে যোগ করা হয়েছে!');
                toggleLikeItem('product', productId);
            }
            localStorage.setItem('lr_wishlist', JSON.stringify(wishlist));
            updateBadges();
        }

        function openWishlistSheet() {
            const container = document.getElementById('wishlistContainer');
            if (wishlist.length === 0) {
                container.innerHTML = `<div style="text-align:center;padding:32px 12px;color:#757575;">আপনার উইশলিস্ট খালি। যেকোনো পোশাকের ♡ আইকনে ট্যাপ করে সেভ করুন!</div>`;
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
                                    <button type="button" onclick="quickAddToCart(${p.id});closeModal('wishlistModal');" style="background:var(--lr-pink);color:#fff;border:none;padding:6px 12px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">ব্যাগে নিন</button>
                                    <button type="button" onclick="toggleWishlist(${p.id});openWishlistSheet();" style="background:#F3F4F6;border:none;padding:6px 10px;border-radius:4px;font-size:11px;cursor:pointer;">মুছে ফেলুন</button>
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
            const colors = Array.isArray(p.colors) && p.colors.length ? p.colors : ['ডিফল্ট'];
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
                                <span style="background:#E8F5E9;color:#2E7D32;font-size:11.5px;font-weight:700;padding:3px 8px;border-radius:4px;">${p.rating} ★ (${p.reviews_count} রিভিউ)</span>
                            </div>
                            <h1 style="font-size:18px;font-weight:700;margin:6px 0 10px;">${p.title}</h1>
                            <div style="display:flex;align-items:baseline;gap:10px;">
                                <span style="font-size:24px;font-weight:900;">₹${p.price}</span>
                                <del style="font-size:14px;color:#9E9E9E;">MRP ₹${p.mrp}</del>
                                <span style="font-size:14px;font-weight:700;color:#388E3C;">${p.discount_percent}% ছাড়</span>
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
                showToast('⚠️ অনুগ্রহ করে ২ থেকে ৪টি প্রোডাক্ট বেছে নিন!');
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
                    showToast('🎉 আপনার স্টোরি প্রকাশিত হয়েছে! রিলোড হচ্ছে...');
                    setTimeout(() => window.location.reload(), 800);
                }
            } catch (err) {}
        }

        syncUserHeader();
        updateBadges();

        // =====================================================================
        // EXACT VIDEO 1:1 MOBILE APP CONTROLLER (100% BENGALI + VIDEO PARITY)
        // =====================================================================

        const GENDER_DATA = {
            men: {
                ticker: "নতুন শীতের কালেকশন চলে এসেছে &nbsp;•&nbsp; নতুন সিজন স্পেশাল অফার &nbsp;•&nbsp; সেরা ফ্যাশন, সবচেয়ে কম দামে",
                heroTag: "● শীতকালীন কালেকশন '২৬",
                heroTitle: "শীতের লেয়ারিং<br>ফ্যাশন।",
                heroSub: "আপনার শীতের ওয়ার্ডরোব সাজান নতুন স্টাইলে।",
                heroBtn: "এখনই কিনুন →",
                heroImg: "https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "সবগুলো", img: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=200", slug: "all" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200", slug: "men-winter" },
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", slug: "men-sweatshirts" },
                    { label: "শ্যাকেট", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200", slug: "men-shackets" },
                    { label: "জিন্স", img: "https://images.unsplash.com/photo-1542272604-787c3835535d?w=200", slug: "men-jeans" },
                ],
                offerTiles: [
                    { name: "ডেনিম জ্যাকেট", offer: "₹৯৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300", q: "Denim Jackets" },
                    { name: "সলিড সোয়েটশার্ট", offer: "ন্যূনতম ২০% ছাড়", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300", q: "Sweatshirts" },
                    { name: "ক্যাজুয়াল জ্যাকেট", offer: "ন্যূনতম ৩০% ছাড়", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=300", q: "Casual Jackets" },
                    { name: "ক্যাজুয়াল ব্লেজার", offer: "সর্বোচ্চ ৬০% ছাড়", img: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=300", q: "Blazers" },
                    { name: "জিন্স প্যান্ট", offer: "₹৯৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1542272604-787c3835535d?w=300", q: "Jeans" },
                    { name: "পুলওভার সোয়েটার", offer: "ন্যূনতম ২০% ছাড়", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300", q: "Pullovers" },
                ],
                editorials: [
                    { title: "আরবান এজ স্টাইল", img: "https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800", q: "Men Winter" },
                    { title: "স্ট্রিট কোর ফ্যাশন", img: "https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800", q: "Sweatshirts" },
                    { title: "গ্রাফিক গেম কালেকশন", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800", q: "T-Shirts" },
                ],
                stickyStrip: [
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", q: "Sweatshirts" },
                    { label: "পুলওভার", img: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200", q: "Pullovers" },
                    { label: "বোম্বার জ্যাকেট", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200", q: "Jackets" },
                    { label: "ফরমাল ট্রাউজার", img: "https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=200", q: "Trousers" },
                    { label: "ক্যাজুয়াল জ্যাকেট", img: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200", q: "Jackets" },
                ]
            },
            women: {
                ticker: "নতুন শীতের কালেকশন চলে এসেছে &nbsp;•&nbsp; নতুন সিজন স্পেশাল অফার &nbsp;•&nbsp; সেরা ফ্যাশন, সবচেয়ে কম দামে",
                heroTag: "● শীতকালীন কালেকশন '২৬",
                heroTitle: "শীতের ফ্যাশনে<br>নতুন ছোঁয়া।",
                heroSub: "প্রতিদিনের স্টাইলে যোগ করুন উষ্ণতা ও আভিজাত্য।",
                heroBtn: "এখনই কিনুন →",
                heroImg: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "সবগুলো", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=200", slug: "all" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200", slug: "women-winter" },
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", slug: "women-sweatshirts" },
                    { label: "শাড়ি", img: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200", slug: "women-sarees" },
                    { label: "এথনিক সেট", img: "https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200", slug: "women-ethnic-sets" },
                ],
                offerTiles: [
                    { name: "ক্যাজুয়াল জ্যাকেট", offer: "ন্যূনতম ৪০% ছাড়", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300", q: "Jackets" },
                    { name: "সোয়েটশার্ট", offer: "ন্যূনতম ৪০% ছাড়", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300", q: "Sweatshirts" },
                    { name: "ব্লেজার ও কোট", offer: "সর্বোচ্চ ৭০% ছাড়", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?w=300", q: "Jackets" },
                    { name: "শ্যাকেট ও টপস", offer: "₹৮৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=300", q: "Tops" },
                    { name: "ওয়াইড লেগ জিন্স", offer: "সর্বোচ্চ ৭০% ছাড়", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=300", q: "Bottoms" },
                    { name: "কার্ডিগান সোয়েটার", offer: "ন্যূনতম ৪০% ছাড়", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=300", q: "Winter" },
                ],
                editorials: [
                    { title: "অ্যাম্বার হেজ কালেকশন", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800", q: "Dresses" },
                    { title: "মডার্ন মনোক্রোম", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800", q: "Tops" },
                ],
                stickyStrip: [
                    { label: "জিন্স", img: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=200", q: "Bottoms" },
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", q: "Sweatshirts" },
                    { label: "জ্যাকেট", img: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=200", q: "Jackets" },
                    { label: "কার্ডিগান", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200", q: "Winter" },
                    { label: "শাড়ি", img: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200", q: "Sarees" },
                ]
            },
            girls: {
                ticker: "ছোটদের সেরা কালেকশন &nbsp;•&nbsp; উজ্জ্বল রঙের পোশাক &nbsp;•&nbsp; উৎসব ও শীতের স্পেশাল সাজ",
                heroTag: "● কিডস স্পেশাল কালেকশন",
                heroTitle: "ছোটদের রঙিন<br>ফ্যাশন দুনিয়া",
                heroSub: "আকর্ষণীয় ফ্রক, টুইন সেট ও শীতের পোশাক",
                heroBtn: "এখনই কিনুন →",
                heroImg: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "সবগুলো", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", slug: "all" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "girls-winterwear" },
                    { label: "টুইন সেট", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", slug: "girls-twin-sets" },
                    { label: "এথনিক পোশাক", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", slug: "girls-ethnic-wear" },
                    { label: "ফ্রক ও ড্রেস", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "girls-frocks" },
                ],
                offerTiles: [
                    { name: "ফ্রক ও ড্রেস", offer: "সর্বোচ্চ ৭৫% ছাড়", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=300", q: "Girls Frocks" },
                    { name: "শীতের জ্যাকেট", offer: "ন্যূনতম ৪০% ছাড়", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300", q: "Girls Winterwear" },
                    { name: "টুইন সেট", offer: "₹৬৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=300", q: "Girls Twin Sets" },
                    { name: "এথনিক সেট", offer: "সর্বোচ্চ ৬৫% ছাড়", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=300", q: "Girls Ethnic Wear" },
                    { name: "সোয়েটার", offer: "₹৫৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300", q: "Girls Winterwear" },
                    { name: "জুতো ও স্যান্ডেল", offer: "ন্যূনতম ৩০% ছাড়", img: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300", q: "Footwear" },
                ],
                editorials: [],
                stickyStrip: [
                    { label: "ফ্রক ও ড্রেস", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", q: "Girls Frocks" },
                    { label: "টুইন সেট", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", q: "Girls Twin Sets" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", q: "Girls Winterwear" },
                    { label: "সোয়েটার", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", q: "Girls Winterwear" },
                    { label: "এথনিক সেট", img: "https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=200", q: "Girls Ethnic Wear" },
                ]
            },
            boys: {
                ticker: "ছোটদের সেরা কালেকশন &nbsp;•&nbsp; উজ্জ্বল রঙের পোশাক &nbsp;•&nbsp; উৎসব ও শীতের স্পেশাল সাজ",
                heroTag: "● কিডস স্পেশাল কালেকশন",
                heroTitle: "ছোটদের স্টাইলিশ<br>অটাম ও শীতের সাজ",
                heroSub: "টি-শার্ট, শার্ট, হুডি ও টুইন সেট কালেকশন",
                heroBtn: "এখনই কিনুন →",
                heroImg: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=800&q=80",
                subcats: [
                    { label: "সবগুলো", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "all" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "boys-winterwear" },
                    { label: "শার্ট", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", slug: "boys-shirts" },
                    { label: "টি-শার্ট", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", slug: "boys-t-shirts" },
                    { label: "টুইন সেট", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", slug: "boys-twin-sets" },
                ],
                offerTiles: [
                    { name: "সোয়েটশার্ট", offer: "₹৪৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300", q: "Boys Winterwear" },
                    { name: "রেগুলার জ্যাকেট", offer: "₹৬৯৯ এর মধ্যে", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300", q: "Boys Winterwear" },
                    { name: "টুইন সেট ও ডুঙ্গারি", offer: "সর্বোচ্চ ৭৫% ছাড়", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=300", q: "Boys Twin Sets" },
                    { name: "শ্যাকেট ও শার্ট", offer: "সর্বোচ্চ ৮০% ছাড়", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300", q: "Boys Shirts" },
                    { name: "জগার সেট", offer: "সর্বোচ্চ ৮০% ছাড়", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=300", q: "Boys Twin Sets" },
                    { name: "সোয়েটার ও টি-শার্ট", offer: "সর্বোচ্চ ৭৫% ছাড়", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=300", q: "Boys T-Shirts" },
                ],
                editorials: [],
                stickyStrip: [
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", q: "Boys Winterwear" },
                    { label: "জ্যাকেট", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", q: "Boys Winterwear" },
                    { label: "টি-শার্ট", img: "https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200", q: "Boys T-Shirts" },
                    { label: "শার্ট", img: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200", q: "Boys Shirts" },
                    { label: "টুইন সেট", img: "https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200", q: "Boys Twin Sets" },
                ]
            },
            my: {
                subcats: [
                    { label: "আমার ফিড", isMyBadge: true, slug: "my-feed" },
                    { label: "শীতকালীন", img: "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=200", slug: "women-winter" },
                    { label: "সোয়েটশার্ট", img: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=200", slug: "women-sweatshirts" },
                    { label: "শাড়ি", img: "https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200", slug: "women-sarees" },
                    { label: "এথনিক সেট", img: "https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200", slug: "women-ethnic-sets" },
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
            currentSubcatFilter = gender === 'my' ? 'my-feed' : 'all';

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

            // Show center circular lime-green loading spinner (#84CC16) on clean white background (Video 00:06, 00:11, 00:56)
            showMobileSpinner(320);

            const dynContainer = document.getElementById('mDynamicViewContainer');
            const defContainer = document.getElementById('mDefaultFeedContainer');
            const subcatsRow = document.getElementById('mSubcatsRow');

            // Keep sub-categories row visible for all tabs including 'my' (Video 00:56 - 01:16 shows pink MY icon active in subcats row!)
            if (subcatsRow) subcatsRow.style.display = 'flex';
            renderMobileSubcats(gender);

            // If user tapped the left circular avatar ("MY / আমার ফিড" — Video 00:56 - 01:23)
            if (gender === 'my') {
                if (defContainer) defContainer.style.display = 'none';
                if (dynContainer) {
                    dynContainer.style.display = 'block';
                    renderDynamicSubcatOrMyFeedView('my-feed', 'আমার ফিড');
                }
                return;
            }

            if (dynContainer) dynContainer.style.display = 'none';
            if (defContainer) defContainer.style.display = 'block';

            // Render hero, ticker, offer grid, exclusives, sticky strip & products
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
                    <div class="m-subcat-thumb" style="${sc.isMyBadge ? 'background:#FCE7F3;border:1.5px solid #FBCFE8;border-radius:50%;display:flex;align-items:center;justify-content:center;' : ''}">
                        ${sc.isMyBadge
                            ? `<span style="font-size:16px;font-weight:900;color:#1F2937;letter-spacing:0.5px;">MY</span>`
                            : `<img src="${sc.img}" alt="${sc.label}" loading="lazy">`
                        }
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
            showMobileSpinner(320);

            const dynContainer = document.getElementById('mDynamicViewContainer');
            const defContainer = document.getElementById('mDefaultFeedContainer');

            if (slug === 'all') {
                if (dynContainer) dynContainer.style.display = 'none';
                if (defContainer) defContainer.style.display = 'block';
                renderMobileProducts(currentMobileGender, 'all');
            } else {
                // Dedicated Sub-Category / My Feed View matching Video 2 (00:19 - 00:30 & 00:56 - 01:23)
                if (defContainer) defContainer.style.display = 'none';
                if (dynContainer) {
                    dynContainer.style.display = 'block';
                    renderDynamicSubcatOrMyFeedView(slug, label || 'স্পেশাল কালেকশন');
                }
            }
        }

        // Renders exact 1:1 Video sections:
        // 1. আপনার স্টাইল বেছে নিন (Pick Your Style 2x3 dark-bottom-gradient photo grid — Video 00:25, 01:10)
        // 2. দেশি ট্র্যাডিশনাল কালেকশন (SIMPLY DESI warm peach card + top banner + 3 kurta photos + 3 mini product cards — Video 01:11-01:17)
        // 3. গ্রীন ফ্রাইডে সেল — সর্বোচ্চ ৮৫% ছাড় split banner (Video 01:12, 01:17)
        // 4. ভাইরাল ফ্যাশন ট্রেন্ড! (It's Going Viral! / Trend of the moment cream card with arrows ← → — Video 00:26, 01:22)
        // 5. ট্রেন্ডিং কালেকশন (TRENDING warm peach 2x2 framed photo cards — Video 00:29)
        // 6. বিশেষ মুহূর্তের সেরা সাজ (MADE FOR THE MOMENT / Look the Part 5 photo tabs with green underline + 2-col product grid — Video 00:27-00:28, 01:18-01:21)
        function renderDynamicSubcatOrMyFeedView(slug, titleLabel) {
            const dynContainer = document.getElementById('mDynamicViewContainer');
            if (!dynContainer) return;

            // Clean white backdrop while center green spinner spins (Video 00:19, 00:24, 00:56)
            dynContainer.innerHTML = `<div style="min-height:480px;background:#FFFFFF;"></div>`;

            setTimeout(() => {
                const allProds = Object.values(CATALOG);
                const isBoysOrMen = slug.startsWith('boys-') || slug.startsWith('men-');
                let matchingProds = slug === 'my-feed'
                    ? allProds.filter(p => p.segment === 'women' || p.segment === 'men')
                    : smartSearchCatalog(slug.replace(/-/g, ' ')).matched;

                if (matchingProds.length < 8) {
                    matchingProds = matchingProds.concat(allProds);
                }

                // 1. Pick Your Style 2x3 dark-bottom-gradient cards (Video 00:25 for Boys T-Shirts/Shirts, 01:10 for My Feed)
                const styleTiles = isBoysOrMen ? [
                    { name: 'ফুল স্লিভস', price: '₹৩৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=400', q: 'Boys T-Shirts' },
                    { name: 'টাইপোগ্রাফিক', price: '₹৪৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=400', q: 'Boys T-Shirts' },
                    { name: 'গ্রাফিক প্রিন্ট', price: '₹৪৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=400', q: 'Boys T-Shirts' },
                    { name: 'সলিড কালার', price: '₹৩৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400', q: 'Boys Shirts' },
                    { name: 'ক্যারেক্টার প্রিন্ট', price: '₹৪৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400', q: 'Boys T-Shirts' },
                    { name: 'কালার ব্লক', price: '₹৫৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400', q: 'Boys Winterwear' },
                ] : [
                    { name: 'ফ্লেয়ার্ড ড্রেস', price: '₹৮৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400', q: 'Dresses' },
                    { name: 'এমব্রয়ডারি শাড়ি', price: '₹১৪৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400', q: 'Sarees' },
                    { name: 'স্টাইলিশ টপস', price: '₹৮৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=400', q: 'Tops' },
                    { name: 'ডিজাইনার কুর্তি', price: '₹৭৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400', q: 'Kurtas' },
                    { name: 'লং স্লিভস টপ', price: '₹৬৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1551163943-3f6a855d1153?w=400', q: 'Tops' },
                    { name: 'কুর্তি প্যান্ট সেট', price: '₹৯৯৯ এর মধ্যে', img: 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=400', q: 'Ethnic Sets' },
                ];

                // 5 Photo Thumbnail Tabs for MADE FOR THE MOMENT / Look the Part (Video 00:27 & 01:18)
                const momentPhotoTabs = isBoysOrMen ? [
                    { name: 'প্রিন্টেড', q: 'Boys T-Shirts', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200' },
                    { name: 'গ্রাফিক', q: 'Boys T-Shirts', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200' },
                    { name: 'স্ট্রাইপস', q: 'Boys Shirts', img: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200' },
                    { name: 'সলিড', q: 'Boys Shirts', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200' },
                    { name: 'কালার ব্লক', q: 'Boys Winterwear', img: 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200' },
                ] : [
                    { name: 'শাড়ি', q: 'Sarees', img: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200' },
                    { name: 'টপস', q: 'Tops', img: 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=200' },
                    { name: 'ড্রেস', q: 'Dresses', img: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=200' },
                    { name: 'সেট', q: 'Ethnic Sets', img: 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=200' },
                    { name: 'কুর্তি', q: 'Kurtas', img: 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=200' },
                ];

                // 2x2 Trending Framed Cards (Video 00:29)
                const trending2x2 = isBoysOrMen ? [
                    { name: 'টাইপো টি-শার্ট', q: 'Boys T-Shirts', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=400' },
                    { name: 'মিনিমাল প্রিন্ট', q: 'Boys Shirts', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=400' },
                    { name: 'কালার ব্লক টি-শার্ট', q: 'Boys T-Shirts', img: 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=400' },
                    { name: 'গ্রাফিক টি-শার্ট', q: 'Boys T-Shirts', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400' },
                ] : [
                    { name: 'উৎসবের শাড়ি', q: 'Sarees', img: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400' },
                    { name: 'ডিজাইনার কুর্তি', q: 'Kurtas', img: 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400' },
                    { name: 'পার্টি গাউন ও ড্রেস', q: 'Dresses', img: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400' },
                    { name: 'এথনিক কুর্তি সেট', q: 'Ethnic Sets', img: 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=400' },
                ];

                const miniCards = matchingProds.slice(0, 3);

                dynContainer.innerHTML = `
                    <!-- 1. আপনার স্টাইল বেছে নিন (Pick Your Style 2x3 Dark-Bottom-Gradient Photo Grid — Video 00:25, 01:10) -->
                    <div style="padding:12px 12px 8px;background:#FFFFFF;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <b style="font-size:15.5px;color:#111827;">আপনার স্টাইল বেছে নিন</b>
                            <span style="font-size:11px;font-weight:700;color:#65A30D;">${titleLabel}</span>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;">
                            ${styleTiles.map(st => `
                                <div onclick="openSearchResultsListing('${st.name}', 4185)"
                                     style="position:relative;height:132px;border-radius:10px;overflow:hidden;cursor:pointer;background:#F3F4F6;box-shadow:0 2px 6px rgba(0,0,0,0.08);">
                                    <img src="${st.img}" alt="${st.name}" style="width:100%;height:100%;object-fit:cover;">
                                    <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 38%,rgba(0,0,0,0.82) 100%);display:flex;flex-direction:column;justify-content:flex-end;align-items:center;padding:8px 4px;text-align:center;">
                                        <span style="color:#FFFFFF;font-size:11.5px;font-weight:800;line-height:1.2;text-shadow:0 1px 2px rgba(0,0,0,0.6);">${st.name}</span>
                                        <span style="color:#FDE047;font-size:10px;font-weight:700;margin-top:2px;">${st.price}</span>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <!-- 2. দেশি ট্র্যাডিশনাল কালেকশন (SIMPLY DESI Warm Peach Terracotta Card — Video 01:11 - 01:17) -->
                    <div style="padding:10px 12px 6px;background:#FFFFFF;">
                        <div style="text-align:center;margin-bottom:8px;">
                            <span style="font-family:Georgia,serif;font-size:17px;font-weight:900;color:#374151;letter-spacing:1px;">দেশি ট্র্যাডিশনাল কালেকশন</span>
                        </div>
                        <div style="background:linear-gradient(180deg,#E69A73 0%,#F5C3A8 100%);border-radius:14px;padding:10px;box-shadow:0 4px 12px rgba(230,154,115,0.25);">
                            <!-- White Inner Collage Frame: Wide Top Sofa Banner + 3 Vertical Kurta Photos -->
                            <div onclick="openStoryCollectionModal(1, 'দেশি ট্র্যাডিশনাল কালেকশন', [${matchingProds.slice(0,4).map(p=>p.id).join(',')}])"
                                 style="background:#FFFFFF;border-radius:10px;padding:6px;cursor:pointer;">
                                <!-- Top Wide Landscape Sofa Banner -->
                                <div style="position:relative;width:100%;height:96px;border-radius:6px;overflow:hidden;margin-bottom:6px;">
                                    <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80" alt="দেশি ট্র্যাডিশনাল কালেকশন" style="width:100%;height:100%;object-fit:cover;">
                                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.58) 0%,rgba(0,0,0,0.12) 100%);display:flex;flex-direction:column;justify-content:center;padding:0 12px;">
                                        <span style="color:#FDE68A;font-size:10px;font-weight:800;">★ উৎসবের সেরা এথনিক সাজ ★</span>
                                        <b style="color:#FFFFFF;font-size:15px;font-weight:900;margin-top:2px;">সিম্পলি দেশি কালেকশন</b>
                                    </div>
                                </div>
                                <!-- 3 Vertical Photos Below (1 Large Left + 2 Stacked Right) -->
                                <div style="display:grid;grid-template-columns:1.35fr 1fr;gap:6px;height:165px;">
                                    <div style="overflow:hidden;border-radius:6px;">
                                        <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=500&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <div style="display:grid;grid-template-rows:1fr 1fr;gap:6px;height:100%;">
                                        <div style="overflow:hidden;border-radius:6px;">
                                            <img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        </div>
                                        <div style="position:relative;overflow:hidden;border-radius:6px;">
                                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80" alt="" style="width:100%;height:100%;object-fit:cover;">
                                            <div style="position:absolute;inset:0;background:rgba(0,0,0,0.45);color:#fff;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;">+২৬</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3 Horizontal Mini Product Cards Inside Bottom of Peach Container (Video 01:11 - 01:17) -->
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px;margin-top:8px;">
                                ${miniCards.map((mp, mIdx) => `
                                    <div onclick="handleProductClick(${mp.id})"
                                         style="background:${mIdx === 1 ? '#FFFFFF' : 'rgba(255,255,255,0.72)'};border-radius:8px;padding:5px;cursor:pointer;display:flex;align-items:center;gap:5px;box-shadow:${mIdx === 1 ? '0 2px 6px rgba(0,0,0,0.12)' : 'none'};">
                                        <img src="${mp.image}" alt="${mp.title}" style="width:34px;height:42px;border-radius:4px;object-fit:cover;flex-shrink:0;">
                                        <div style="min-width:0;line-height:1.15;">
                                            <b style="font-size:10.5px;color:#111827;display:block;">₹${mp.price}</b>
                                            <del style="font-size:9px;color:#6B7280;">₹${mp.mrp}</del>
                                            <span style="font-size:9px;color:#15803D;font-weight:800;display:block;">${mp.discount_percent}% ছাড়</span>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>

                    <!-- 3. গ্রীন ফ্রাইডে সেল — সর্বোচ্চ ৮৫% ছাড় Split Banner (Video 01:12, 01:17) -->
                    <div onclick="switchMobileTab('offers')" style="margin:10px 12px;border-radius:10px;overflow:hidden;display:grid;grid-template-columns:1.1fr 1.4fr;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                        <div style="background:#111827;color:#FFFFFF;padding:12px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
                            <span style="font-size:10px;font-weight:800;color:#84CC16;letter-spacing:0.5px;">স্পেশাল অফার</span>
                            <b style="font-size:15px;font-weight:900;line-height:1.15;margin-top:2px;">গ্রীন<br>ফ্রাইডে সেল</b>
                        </div>
                        <div style="background:#84CC16;color:#111827;padding:12px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
                            <span style="font-size:10.5px;font-weight:800;">সর্বোচ্চ</span>
                            <b style="font-size:19px;font-weight:900;line-height:1.1;">৮৫% ছাড়</b>
                            <span style="background:#111827;color:#FFFFFF;font-size:9.5px;font-weight:800;padding:2px 10px;border-radius:10px;margin-top:4px;">এখনই কিনুন ❯</span>
                        </div>
                    </div>

                    <!-- 4. ভাইরাল ফ্যাশন ট্রেন্ড! (It's Going Viral! / Trend of the moment Cream Section — Video 00:26, 01:18, 01:22) -->
                    <div style="background:#FDF8ED;padding:14px 12px;margin:10px 0;">
                        <div style="text-align:center;margin-bottom:10px;">
                            <b style="font-size:17px;color:#1F2937;display:block;">ভাইরাল ফ্যাশন ট্রেন্ড!</b>
                            <span style="font-size:11.5px;color:#6B7280;">এই মুহূর্তের সবচেয়ে জনপ্রিয় স্টাইল</span>
                        </div>
                        <div style="position:relative;background:#FFFFFF;border-radius:12px;padding:12px;box-shadow:0 2px 10px rgba(0,0,0,0.05);"
                             onclick="openStoryCollectionModal(1, 'এমডিএক্স এক্সক্লুসিভ স্টোর', [${matchingProds.slice(0,4).map(p=>p.id).join(',')}])">
                            <!-- Left & Right Circular Carousel Arrows (Video 00:26, 01:18) -->
                            <button type="button" onclick="event.stopPropagation();showMobileSpinner(220);"
                                    style="position:absolute;left:4px;top:50%;transform:translateY(-50%);width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.95);border:1px solid #E5E7EB;box-shadow:0 2px 6px rgba(0,0,0,0.12);z-index:5;cursor:pointer;font-weight:800;">←</button>
                            <button type="button" onclick="event.stopPropagation();showMobileSpinner(220);"
                                    style="position:absolute;right:4px;top:50%;transform:translateY(-50%);width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.95);border:1px solid #E5E7EB;box-shadow:0 2px 6px rgba(0,0,0,0.12);z-index:5;cursor:pointer;font-weight:800;">→</button>

                            <div class="m-kriti-header">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="অঙ্কিতা মানোত">
                                <div>
                                    <b style="font-size:13.5px;color:#111;display:block;">${isBoysOrMen ? 'ট্রেন্ড এক্সপার্টস' : 'অঙ্কিতা মানোত'}</b>
                                    <span style="font-size:11px;color:#6B7280;">১৯,৫২৮ ফলোয়ার</span>
                                </div>
                            </div>
                            <div class="m-kriti-collage">
                                <div style="height:100%;overflow:hidden;">
                                    <img src="${matchingProds[0]?.image || 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=600'}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                                <div style="display:grid;grid-template-rows:1fr 1fr;gap:6px;height:100%;">
                                    <div style="overflow:hidden;">
                                        <img src="${matchingProds[1]?.image || 'https://images.unsplash.com/photo-1551163943-3f6a855d1153?w=400'}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <div style="position:relative;overflow:hidden;">
                                        <img src="${matchingProds[2]?.image || 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400'}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        <span style="position:absolute;bottom:6px;right:6px;background:rgba(0,0,0,0.72);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;">🖼️ ${isBoysOrMen ? '১২' : '৩৮'}</span>
                                    </div>
                                </div>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;">
                                <div>
                                    <b style="font-size:13px;color:#111;display:block;">${isBoysOrMen ? 'গ্রাফিক টি-শার্ট ও লং স্লিভস' : 'ক্রাফটেড ডিটেইল | ড্রেস কালেকশন'}</b>
                                    <span style="font-size:11px;color:#6B7280;">এমডিএক্স এক্সক্লুসিভ স্টোর</span>
                                </div>
                                <div style="display:flex;gap:12px;">
                                    <button type="button" onclick="event.stopPropagation();showToast('❤️ পছন্দের স্টোরিতে সেভ করা হয়েছে!')" style="background:none;border:none;font-size:19px;color:#D3145A;cursor:pointer;">♡</button>
                                    <button type="button" onclick="event.stopPropagation();shareOnWhatsApp('MDX Fashion-এর এক্সক্লুসিভ স্টোরি দেখুন!')" style="background:none;border:none;font-size:18px;cursor:pointer;">⊶</button>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:center;gap:5px;margin-top:8px;">
                            <span style="width:7px;height:7px;border-radius:50%;background:#84CC16;"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:#D1D5DB;"></span>
                            <span style="width:7px;height:7px;border-radius:50%;background:#D1D5DB;"></span>
                        </div>
                    </div>

                    <!-- 5. ট্রেন্ডিং কালেকশন (TRENDING Warm Peach 2x2 Framed Grid — Video 00:29) -->
                    <div style="background:#FDE6D2;padding:14px 12px;margin:10px 0;">
                        <div style="text-align:center;margin-bottom:10px;">
                            <b style="font-size:17px;color:#1F2937;letter-spacing:0.5px;">ট্রেন্ডিং কালেকশন</b>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            ${trending2x2.map(tr => `
                                <div onclick="openSearchResultsListing('${tr.name}', 2958)"
                                     style="background:#FFFFFF;border-radius:10px;padding:6px;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                                    <div style="position:relative;width:100%;height:148px;border-radius:7px;overflow:hidden;">
                                        <img src="${tr.img}" alt="${tr.name}" style="width:100%;height:100%;object-fit:cover;">
                                        <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(17,24,39,0.84);color:#FFFFFF;font-size:11.5px;font-weight:700;padding:6px 4px;text-align:center;">
                                            ${tr.name}
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <!-- 6. বিশেষ মুহূর্তের সেরা সাজ (MADE FOR THE MOMENT / Look the Part - Always! with 5 Photo Tabs + Lime-Green Underline + 2-Column Product Grid — Video 00:27-00:28, 01:18-01:21) -->
                    <div style="background:#FFFFFF;padding:14px 12px 20px;">
                        <div style="text-align:center;margin-bottom:12px;">
                            <span style="font-size:10.5px;font-weight:800;letter-spacing:1px;color:#9A3412;">★ পার্টি ও ফেস্টিভ স্পেশাল ★</span>
                            <h3 style="font-size:18px;font-weight:900;color:#1F2937;margin-top:2px;">বিশেষ মুহূর্তের সেরা সাজ</h3>
                        </div>

                        <!-- 5 Photo Thumbnail Tabs with Active Lime-Green Bottom Underline (#84CC16) -->
                        <div style="display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;margin-bottom:14px;border-bottom:1px solid #F3F4F6;padding-bottom:4px;" id="mMomentTabs">
                            ${momentPhotoTabs.map((tItem, idx) => `
                                <div onclick="filterMadeForMomentTab('${tItem.q}', this)"
                                     class="m-moment-tab-item"
                                     style="display:flex;flex-direction:column;align-items:center;cursor:pointer;padding-bottom:6px;border-bottom:3px solid ${idx === 0 ? '#84CC16' : 'transparent'};">
                                    <div style="width:52px;height:56px;border-radius:8px;overflow:hidden;border:1px solid #E5E7EB;background:#F9FAFB;margin-bottom:4px;">
                                        <img src="${tItem.img}" alt="${tItem.name}" style="width:100%;height:100%;object-fit:cover;">
                                    </div>
                                    <span style="font-size:11px;font-weight:${idx === 0 ? '800' : '600'};color:#1F2937;text-align:center;white-space:nowrap;">${tItem.name}</span>
                                </div>
                            `).join('')}
                        </div>

                        <!-- 2-Column Product Grid Directly Below Photo Tabs -->
                        <div class="m-prod-grid-2" style="padding:0;" id="mMomentProductsGrid">
                            ${matchingProds.slice(0, 8).map(p => renderSingleMobileProductCard(p)).join('')}
                        </div>
                    </div>
                `;
            }, 200);
        }

        function filterMadeForMomentTab(queryTerm, tabEl) {
            document.querySelectorAll('#mMomentTabs .m-moment-tab-item').forEach(el => {
                el.style.borderBottomColor = 'transparent';
                const sp = el.querySelector('span');
                if (sp) sp.style.fontWeight = '600';
            });
            tabEl.style.borderBottomColor = '#84CC16';
            const activeSp = tabEl.querySelector('span');
            if (activeSp) activeSp.style.fontWeight = '800';

            showMobileSpinner(240);
            const grid = document.getElementById('mMomentProductsGrid');
            if (!grid) return;

            const allProds = Object.values(CATALOG);
            let matched = smartSearchCatalog(queryTerm).matched;
            if (matched.length < 8) matched = matched.concat(allProds);

            grid.innerHTML = matched.slice(0, 8).map(p => renderSingleMobileProductCard(p)).join('');
        }

        function renderSingleMobileProductCard(p) {
            const bestPrice = Math.max(199, Math.round(p.price * 0.89));
            const isLiked = wishlist.includes(p.id);
            const isAmber = (p.rating || 4.2) < 4.0;
            return `
                <div class="m-prod-card" onclick="handleProductClick(${p.id})">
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
                        <span class="m-disc">${p.discount_percent}% ছাড়</span>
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
                        <button type="button" class="m-hero-btn" onclick="openSearchResultsListing('${data.subcats?.[1]?.label || 'শীতকালীন'}', 4185)">${data.heroBtn}</button>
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
                        <span class="m-editorial-btn">সংগ্রহ দেখুন ❯</span>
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

                if (filtered.length < 8) {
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
        // SMART BENGALI, BANGLISH & ENGLISH CATEGORY + 1-2 CHAR PREFIX SEARCH ENGINE
        // =========================================================================

        const VOICE_SYNONYMS = {
            'শুজ': ['footwear', 'shoes', 'জুতো', 'জুতা', 'স্যান্ডেল', 'স্নিকার্স'],
            'সুজ': ['footwear', 'shoes', 'জুতো', 'জুতা', 'স্যান্ডেল', 'স্নিকার্স'],
            'শ্যুজ': ['footwear', 'shoes', 'জুতো'],
            'জুতো': ['footwear', 'shoes', 'sandals', 'sneakers', 'জুতো', 'শুজ'],
            'জুতা': ['footwear', 'shoes', 'sandals', 'জুতো', 'শুজ'],
            'ফুটওয়্যার': ['footwear', 'shoes', 'জুতো'],
            'ফুটওয়্যার': ['footwear', 'shoes', 'জুতো'],
            'স্যান্ডেল': ['sandals', 'footwear', 'shoes', 'জুতো'],
            'স্নিকার্স': ['sneakers', 'shoes', 'footwear', 'জুতো'],
            'ওম্যান': ['women', 'womens', 'ladies', 'মহিলা'],
            'ওমেন': ['women', 'womens', 'মহিলা'],
            'উইমেন': ['women', 'womens', 'মহিলা'],
            'মহিলা': ['women', 'womens', 'মহিলা'],
            'মহিলাদের': ['women', 'womens', 'ladies', 'মহিলা'],
            'লেডিস': ['women', 'womens', 'ladies', 'মহিলা'],
            'বয়েজ': ['boys', 'kids-boys-sets', 'boys-t-shirts', 'boys-shirts', 'boys-winterwear', 'boys-twin-sets', 'ছেলেদের'],
            'বয়েজ': ['boys', 'kids-boys-sets', 'boys-t-shirts', 'boys-shirts', 'boys-winterwear', 'boys-twin-sets', 'ছেলেদের'],
            'বয়': ['boys', 'ছেলেদের'],
            'ছেলে': ['boys', 'ছেলেদের'],
            'ছেলেদের': ['boys', 'ছেলেদের'],
            'গার্লস': ['girls', 'kids-girls-dresses', 'girls-frocks', 'girls-winterwear', 'girls-twin-sets', 'girls-ethnic-wear', 'মেয়েদের'],
            'গার্ল': ['girls', 'frocks', 'মেয়েদের'],
            'মেয়ে': ['girls', 'frocks', 'মেয়েদের'],
            'মেয়েদের': ['women', 'girls', 'মহিলা', 'মেয়েদের'],
            'কিডস': ['kids', 'boys', 'girls', 'বাচ্চাদের', 'শিশু'],
            'কিড': ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'বাচ্চাদের': ['kids', 'boys', 'girls', 'baby', 'infant', 'toddler'],
            'বাচ্চা': ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'শিশু': ['kids', 'infant', 'baby', 'বাচ্চাদের'],
            'ছোটদের': ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'মেন': ['men', 'mens', 'পুরুষ'],
            'মেনস': ['men', 'mens', 'পুরুষ'],
            'ম্যান': ['men', 'mens', 'পুরুষ'],
            'পুরুষ': ['men', 'mens', 'পুরুষ'],
            'পুরুষদের': ['men', 'mens', 'male', 'পুরুষ'],
            'জিন্স': ['jeans', 'denim', 'skinny', 'flared', 'palazzo', 'bottoms', 'pants', 'trousers'],
            'জিনস': ['jeans', 'denim', 'pants', 'bottoms', 'trousers'],
            'ডেনিম': ['denim', 'jeans'],
            'প্যান্ট': ['pants', 'pant', 'trouser', 'trousers', 'palazzo', 'bottoms', 'jeans'],
            'প্যান্টস': ['pants', 'pant', 'trousers', 'palazzo', 'bottoms', 'jeans'],
            'ট্রাউজার': ['trouser', 'trousers', 'formal trousers', 'pants', 'bottoms'],
            'পালাজো': ['palazzo', 'pants', 'bottoms', 'wide-leg'],
            'শাড়ি': ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'শাড়ি'],
            'শাড়ি': ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'শাড়ি'],
            'সাড়ি': ['saree', 'sarees', 'silk', 'শাড়ি'],
            'সারি': ['saree', 'sarees', 'শাড়ি'],
            'কুর্তি': ['kurti', 'kurtas', 'kurta', 'anarkali', 'tunic', 'ethnic', 'কুর্তি'],
            'কুর্তা': ['kurta', 'kurtas', 'kurti', 'ethnic', 'কুর্তা'],
            'কামিজ': ['kurti', 'kurta', 'ethnic sets'],
            'পাঞ্জাবি': ['kurta', 'kurtas', 'পাঞ্জাবি'],
            'শার্ট': ['shirt', 'shirts', 'casual shirt', 'shackets', 'শার্ট'],
            'সার্ট': ['shirt', 'shirts', 'casual shirt', 'শার্ট'],
            'টি শার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee', 'টি-শার্ট'],
            'টিশার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee', 'টি-শার্ট'],
            'টি-শার্ট': ['t-shirt', 't-shirts', 'tshirts', 'polo', 'tee', 'টি-শার্ট'],
            'পোশাক': ['dress', 'dresses', 'frocks', 'gown', 'ethnic', 'twin sets', 'outfit'],
            'জামা': ['dress', 'frock', 'shirt', 'kurti', 'outfit'],
            'কাপড়': ['dress', 'saree', 'kurti', 'shirt', 'jeans'],
            'ড্রেস': ['dress', 'dresses', 'frocks', 'gown', 'maxi', 'midi', 'ড্রেস'],
            'ফ্রক': ['frock', 'frocks', 'dress', 'girls frocks', 'ফ্রক'],
            'টপ': ['top', 'tops', 'blouse', 'peplum', 'tunic', 'crop top', 'টপস'],
            'টপস': ['top', 'tops', 'blouse', 'peplum', 'tunic', 'টপস'],
            'ব্লাউজ': ['blouse', 'top', 'peplum'],
            'জ্যাকেট': ['jacket', 'jackets', 'bomber jackets', 'casual jacket', 'জ্যাকেট'],
            'সোয়েটার': ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'সোয়েটার': ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'সোয়েটশার্ট': ['sweatshirt', 'sweatshirts', 'সোয়েটশার্ট'],
            'হুডি': ['sweatshirt', 'sweatshirts', 'hoodie'],
            'উইন্টার': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'cardigans', 'pullovers', 'শীতকালীন'],
            'শীত': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'শীতকালীন'],
            'শীতকালীন': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'cardigans', 'pullovers', 'শীতকালীন'],
            'শীতের পোশাক': ['winter', 'winterwear', 'sweatshirts', 'jackets', 'cardigans', 'pullovers', 'শীতকালীন'],
            'বেডশিট': ['bedsheets', 'home', 'bedsheet', 'বেডশিট'],
            'চাদর': ['bedsheets', 'home', 'বেডশিট'],
            'কুশন': ['cushions', 'home', 'cushion', 'কুশন'],
            'হোম': ['home', 'decor', 'kitchen', 'bedsheets', 'cushions', 'হোম ডেকর'],
            'ঘড়ি': ['watch', 'watches', 'ঘড়ি'],
            'অ্যাক্সেসরিজ': ['accessories', 'watches', 'অ্যাক্সেসরিজ'],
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

        /**
         * Detect exact Category or Segment intent when user speaks or types a category name
         * e.g., "শুজ / জুতো / shoes", "ওম্যান / মহিলা / women", "বয়েজ / ছেলে / boys", "কিডস / বাচ্চাদের / kids", "মেন / পুরুষ / men", etc.
         */
        function resolveClientCategoryIntent(rawQuery) {
            const q = String(rawQuery || '').toLowerCase().trim();
            if (!q) return { segment: null, categorySlugs: [], title: '' };

            let segment = null;
            let categorySlugs = [];
            let title = '';

            const categoryRules = [
                {
                    keywords: ['শুজ', 'সুজ', 'শ্যুজ', 'জুতো', 'জুতা', 'ফুটওয়্যার', 'ফুটওয়্যার', 'স্যান্ডেল', 'স্নিকার্স', 'হিল', 'বুট', 'shoe', 'shoes', 'footwear', 'sandal', 'sandals', 'sneaker', 'sneakers', 'heels', 'boots'],
                    slugs: ['women-footwear', 'men-footwear', 'kids-footwear'],
                    title: 'জুতো ও ফুটওয়্যার কালেকশন (Shoes & Footwear)'
                },
                {
                    keywords: ['বয়েজ', 'বয়েজ', 'বয়', 'বয়', 'ছেলে', 'ছেলেদের', 'boy', 'boys'],
                    slugs: ['kids-boys-sets', 'boys-winterwear', 'boys-shirts', 'boys-t-shirts', 'boys-twin-sets', 'kids-ethnic', 'kids-footwear'],
                    segment: 'kids',
                    title: 'ছেলেদের সম্পূর্ণ কালেকশন (Boys Collection)'
                },
                {
                    keywords: ['গার্লস', 'গার্ল', 'মেয়ে', 'ফ্রক', 'girl', 'girls', 'frock', 'frocks'],
                    slugs: ['kids-girls-dresses', 'girls-winterwear', 'girls-twin-sets', 'girls-ethnic-wear', 'girls-frocks', 'kids-ethnic', 'kids-footwear'],
                    segment: 'kids',
                    title: 'মেয়েদের সম্পূর্ণ কালেকশন (Girls Collection)'
                },
                {
                    keywords: ['শাড়ি', 'শাড়ি', 'সাড়ি', 'সারি', 'বেনারসি', 'কাঞ্জিভরম', 'saree', 'sarees', 'sari'],
                    slugs: ['women-sarees'],
                    segment: 'women',
                    title: 'শাড়ি কালেকশন (Sarees)'
                },
                {
                    keywords: ['কুর্তি', 'কুর্তা', 'কামিজ', 'পাঞ্জাবি', 'আনারকলি', 'kurti', 'kurtis', 'kurta', 'kurtas'],
                    slugs: ['women-kurtas', 'women-ethnic-sets', 'men-kurtas'],
                    title: 'কুর্তি ও কুর্তা কালেকশন (Kurtis & Kurtas)'
                },
                {
                    keywords: ['টি-শার্ট', 'টিশার্ট', 'টি শার্ট', 'পোলো', 't-shirt', 't-shirts', 'tshirt', 'tshirts', 'tee', 'tees', 'polo'],
                    slugs: ['men-tshirts', 'boys-t-shirts'],
                    title: 'টি-শার্ট কালেকশন (T-Shirts)'
                },
                {
                    keywords: ['শার্ট', 'সার্ট', 'শ্যাকেট', 'shirt', 'shirts', 'shacket', 'shackets'],
                    exclude: ['টি-শার্ট', 'টিশার্ট', 'টি শার্ট', 't-shirt', 't-shirts', 'tshirt', 'tshirts', 'সোয়েটশার্ট', 'sweatshirt'],
                    slugs: ['men-shirts', 'men-shackets', 'boys-shirts'],
                    title: 'শার্ট ও শ্যাকেট কালেকশন (Shirts)'
                },
                {
                    keywords: ['জিন্স', 'জিনস', 'ডেনিম', 'jeans', 'jean', 'denim'],
                    slugs: ['women-bottoms', 'men-jeans'],
                    title: 'জিন্স ও ডেনিম কালেকশন (Jeans)'
                },
                {
                    keywords: ['ট্রাউজার', 'প্যান্ট', 'প্যান্টস', 'পালাজো', 'বটম', 'বটমওয়্যার', 'trouser', 'trousers', 'pant', 'pants', 'palazzo', 'bottom', 'bottoms'],
                    slugs: ['women-bottoms', 'men-trousers', 'men-formal-trousers'],
                    title: 'প্যান্ট ও ট্রাউজার কালেকশন (Trousers & Bottoms)'
                },
                {
                    keywords: ['ড্রেস', 'গাউন', 'ম্যাক্সি', 'dress', 'dresses', 'gown', 'maxi'],
                    slugs: ['women-dresses', 'kids-girls-dresses', 'girls-frocks'],
                    title: 'ড্রেস ও গাউন কালেকশন (Dresses)'
                },
                {
                    keywords: ['টপ', 'টপস', 'ব্লাউজ', 'টিউনিক', 'top', 'tops', 'blouse', 'tunic'],
                    slugs: ['women-tops'],
                    segment: 'women',
                    title: 'টপস ও ব্লাউজ কালেকশন (Tops)'
                },
                {
                    keywords: ['সোয়েটশার্ট', 'সোয়েটশার্ট', 'হুডি', 'sweatshirt', 'sweatshirts', 'hoodie', 'hoodies'],
                    slugs: ['women-sweatshirts', 'men-sweatshirts', 'boys-winterwear', 'girls-winterwear'],
                    title: 'সোয়েটশার্ট ও হুডি কালেকশন (Sweatshirts & Hoodies)'
                },
                {
                    keywords: ['জ্যাকেট', 'ব্লেজার', 'কোট', 'বোম্বার', 'jacket', 'jackets', 'blazer', 'blazers', 'bomber'],
                    slugs: ['women-jackets', 'men-bomber-jackets', 'men-casual-jacket', 'men-winter', 'women-winter'],
                    title: 'জ্যাকেট ও ব্লেজার কালেকশন (Jackets)'
                },
                {
                    keywords: ['শীতকালীন', 'শীতের', 'শীত', 'উইন্টার', 'সোয়েটার', 'সোয়েটার', 'পুলওভার', 'কার্ডিগান', 'winter', 'winterwear', 'sweater', 'sweaters', 'pullover', 'pullovers', 'cardigan'],
                    slugs: ['women-winter', 'women-sweatshirts', 'women-jackets', 'men-winter', 'men-sweatshirts', 'men-pullovers', 'men-bomber-jackets', 'men-casual-jacket', 'girls-winterwear', 'boys-winterwear'],
                    title: 'শীতকালীন পোশাক কালেকশন (Winter Collection)'
                },
                {
                    keywords: ['কো-অর্ড', 'কো অর্ড', 'co-ord', 'coord'],
                    slugs: ['women-coord-sets'],
                    segment: 'women',
                    title: 'কো-অর্ড সেট কালেকশন (Co-Ord Sets)'
                },
                {
                    keywords: ['টুইন সেট', 'টুইন', 'ডুঙ্গারি', 'twin set', 'twin sets', 'twinset'],
                    slugs: ['girls-twin-sets', 'boys-twin-sets', 'kids-boys-sets'],
                    segment: 'kids',
                    title: 'টুইন সেট কালেকশন (Twin Sets)'
                },
                {
                    keywords: ['স্যুট', 'সালোয়ার', 'এথনিক সেট', 'এথনিক', 'suit', 'suits', 'salwar', 'ethnic'],
                    slugs: ['women-suits', 'women-ethnic-sets', 'kids-ethnic', 'girls-ethnic-wear'],
                    title: 'এথনিক ও স্যুট কালেকশন (Ethnic & Suits)'
                },
                {
                    keywords: ['নাইটওয়্যার', 'লঁজারি', 'স্লিপওয়্যার', 'lingerie', 'nightwear', 'sleepwear'],
                    slugs: ['women-lingerie'],
                    segment: 'women',
                    title: 'নাইটওয়্যার ও লঁজারি কালেকশন (Nightwear)'
                },
                {
                    keywords: ['অ্যাক্সেসরিজ', 'ঘড়ি', 'ব্যাগ', 'জুয়েলারি', 'গহনা', 'accessories', 'accessory', 'watch', 'watches', 'jewellery', 'bag', 'handbag'],
                    slugs: ['women-accessories', 'men-watches'],
                    title: 'ঘড়ি ও অ্যাক্সেসরিজ কালেকশন (Watches & Accessories)'
                },
                {
                    keywords: ['বেডশিট', 'চাদর', 'bedsheet', 'bedsheets'],
                    slugs: ['home-bedsheets'],
                    segment: 'home',
                    title: 'বেডশিট কালেকশন (Bedsheets)'
                },
                {
                    keywords: ['কুশন', 'পর্দা', 'cushion', 'cushions', 'curtain'],
                    slugs: ['home-cushions'],
                    segment: 'home',
                    title: 'পর্দা ও কুশন কভার (Cushions & Curtains)'
                },
                {
                    keywords: ['রান্নাঘর', 'কিচেন', 'ডিনার', 'kitchen'],
                    slugs: ['home-kitchen'],
                    segment: 'home',
                    title: 'রান্নাঘর সামগ্রী (Kitchen & Dining)'
                },
                {
                    keywords: ['হোম ডেকর', 'ডেকর', 'শোপিস', 'decor', 'wall art'],
                    slugs: ['home-decor'],
                    segment: 'home',
                    title: 'হোম ডেকর কালেকশন (Home Decor)'
                }
            ];

            for (const rule of categoryRules) {
                if (rule.exclude && rule.exclude.some(ex => q.includes(ex))) {
                    continue;
                }
                for (const kw of rule.keywords) {
                    if (q === kw || q.includes(kw)) {
                        rule.slugs.forEach(s => {
                            if (!categorySlugs.includes(s)) categorySlugs.push(s);
                        });
                        if (rule.segment && !segment) segment = rule.segment;
                        if (!title) title = rule.title;
                    }
                }
            }

            const segmentRules = [
                { seg: 'women', title: 'মহিলাদের সম্পূর্ণ কালেকশন (Women Collection)', words: ['ওম্যান', 'ওমেন', 'উইমেন', 'মহিলা', 'মহিলাদের', 'মেয়েদের', 'লেডিস', 'women', 'woman', 'womens', 'ladies', 'female'] },
                { seg: 'men', title: 'পুরুষদের সম্পূর্ণ কালেকশন (Men Collection)', words: ['মেন', 'মেনস', 'ম্যান', 'পুরুষ', 'পুরুষদের', 'জেন্টস', 'men', 'man', 'mens', 'gents', 'male'] },
                { seg: 'kids', title: 'বাচ্চাদের সম্পূর্ণ কালেকশন (Kids Collection)', words: ['কিডস', 'কিড', 'বাচ্চা', 'বাচ্চাদের', 'শিশু', 'শিশুদের', 'ছোটদের', 'kids', 'kid', 'children', 'baby', 'infant'] },
                { seg: 'home', title: 'হোম ও ডেকর কালেকশন (Home & Decor)', words: ['হোম', 'ঘর সাজানো', 'home'] }
            ];

            for (const sr of segmentRules) {
                for (const w of sr.words) {
                    const tokens = q.split(/[\s,\-\+]+/);
                    if (q === w || tokens.includes(w)) {
                        segment = sr.seg;
                        if (!title) title = sr.title;
                        break;
                    }
                }
                if (segment) break;
            }

            // If user specified both a segment AND a category (e.g. "মহিলাদের জুতো" / "women shoes"), filter categorySlugs by segment
            if (segment && categorySlugs.length > 0 && Array.isArray(ALL_CATEGORIES)) {
                const segCatSlugs = ALL_CATEGORIES
                    .filter(c => c.segment === segment && categorySlugs.includes(c.slug))
                    .map(c => c.slug);
                if (segCatSlugs.length > 0) {
                    categorySlugs = segCatSlugs;
                }
            }

            return { segment, categorySlugs, title };
        }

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

        /**
         * Find matching categories for 1-2+ character prefix or category intent
         */
        function findMatchingCategories(rawQuery) {
            const allCats = Array.isArray(ALL_CATEGORIES) ? ALL_CATEGORIES : [];
            const q = String(rawQuery || '').toLowerCase().trim();
            if (!q) return allCats.slice(0, 8);

            const intent = resolveClientCategoryIntent(q);
            if (intent.categorySlugs.length > 0) {
                return allCats.filter(c => intent.categorySlugs.includes(c.slug));
            }
            if (intent.segment) {
                return allCats.filter(c => c.segment === intent.segment);
            }

            // Expand 1-2 character prefixes via VOICE_SYNONYMS
            const prefixSyns = new Set([q]);
            for (const [bnKey, engList] of Object.entries(VOICE_SYNONYMS)) {
                if (bnKey.startsWith(q) || bnKey.includes(q) || q.includes(bnKey)) {
                    prefixSyns.add(bnKey);
                    engList.forEach(s => prefixSyns.add(s.toLowerCase()));
                }
            }

            const terms = Array.from(prefixSyns);
            const matchedCats = allCats.filter(c => {
                const cName = String(c.name || '').toLowerCase();
                const cSlug = String(c.slug || '').toLowerCase();
                const cWords = `${cName} ${cSlug.replace(/-/g, ' ')}`.split(/\s+/);
                return terms.some(t =>
                    cName.startsWith(t) ||
                    cName.includes(t) ||
                    cSlug.includes(t) ||
                    cWords.some(w => w.startsWith(t))
                );
            });

            return matchedCats.length > 0 ? matchedCats : allCats.slice(0, 6);
        }

        /**
         * Smart Category + 1-2 Character Prefix Catalog Search Engine
         * 1. If user speaks/types a Category or Segment name (e.g., "শুজ", "ওম্যান", "বয়েজ", "কিডস", "শাড়ি", "টি-শার্ট"),
         *    returns ALL products belonging to that exact category/segment without mixing unrelated items!
         * 2. If user types 1-2+ characters of a product/category name, matches all products whose title, category, or brand
         *    starts with or contains those characters!
         */
        function smartSearchCatalog(rawQuery) {
            const allItems = Object.values(CATALOG);
            if (!rawQuery || !String(rawQuery).trim()) {
                return { matched: allItems, matchedCategories: findMatchingCategories(''), intentTitle: '', query: '' };
            }
            const q = String(rawQuery).toLowerCase().trim();
            const intent = resolveClientCategoryIntent(q);

            // CASE A: Exact Category Slugs Intent Matched (e.g., "শুজ", "বয়েজ", "গার্লস", "শাড়ি", "কুর্তি", "টি-শার্ট", "জিন্স")
            if (intent.categorySlugs.length > 0) {
                const catProducts = allItems.filter(p => {
                    const cSlug = String(p.category && p.category.slug ? p.category.slug : '').toLowerCase();
                    return intent.categorySlugs.includes(cSlug);
                });
                if (catProducts.length > 0) {
                    return {
                        matched: catProducts,
                        matchedCategories: findMatchingCategories(q),
                        intentTitle: intent.title,
                        query: rawQuery
                    };
                }
            }

            // CASE B: Pure Segment Intent Matched (e.g., "ওম্যান", "কিডস", "মেন", "পুরুষ", "মহিলা", "বাচ্চাদের", "হোম")
            if (intent.segment && intent.categorySlugs.length === 0) {
                const segProducts = allItems.filter(p => String(p.segment || '').toLowerCase() === intent.segment);
                if (segProducts.length > 0) {
                    return {
                        matched: segProducts,
                        matchedCategories: findMatchingCategories(q),
                        intentTitle: intent.title,
                        query: rawQuery
                    };
                }
            }

            // CASE C: 1-2+ Character Prefix & Keyword Search on Product Titles, Categories & Brands
            const searchTerms = new Set([q]);
            const tokens = q.split(/[\s,\-\+]+/).filter(t => t.length > 0);
            tokens.forEach(t => searchTerms.add(t));

            // Expand 1-2+ character prefixes against VOICE_SYNONYMS keys!
            for (const [bengaliKey, englishSyns] of Object.entries(VOICE_SYNONYMS)) {
                if (
                    bengaliKey === q ||
                    bengaliKey.startsWith(q) ||
                    q.includes(bengaliKey) ||
                    tokens.some(tok => tok.length >= 1 && (bengaliKey === tok || bengaliKey.startsWith(tok)))
                ) {
                    searchTerms.add(bengaliKey);
                    englishSyns.forEach(syn => searchTerms.add(syn.toLowerCase()));
                }
            }

            const termList = Array.from(searchTerms);
            const scoredProducts = [];

            for (const p of allItems) {
                let score = 0;
                const title = String(p.title || '').toLowerCase();
                const brand = String(p.brand || '').toLowerCase();
                const desc = String(p.description || '').toLowerCase();
                const catName = String(p.category && p.category.name ? p.category.name : '').toLowerCase();
                const catSlug = String(p.category && p.category.slug ? p.category.slug : '').toLowerCase();
                const segment = String(p.segment || '').toLowerCase();
                const tags = (Array.isArray(p.tags) ? p.tags.join(' ') : String(p.tags || '')).toLowerCase();
                const colors = (Array.isArray(p.colors) ? p.colors.join(' ') : String(p.colors || '')).toLowerCase();
                const specs = (p.specs && typeof p.specs === 'object' ? Object.values(p.specs).join(' ') : String(p.specs || '')).toLowerCase();

                const titleWords = title.split(/[\s\(\)\-\/]+/).filter(Boolean);
                const catWords = `${catName} ${catSlug}`.split(/[\s\-_]+/).filter(Boolean);
                const brandWords = brand.split(/[\s\-]+/).filter(Boolean);

                // Highest priority: Direct 1-2+ character prefix match on Product Title words, Category words, or Brand!
                if (title.startsWith(q) || titleWords.some(w => w.startsWith(q))) score += 320;
                if (catName.startsWith(q) || catWords.some(w => w.startsWith(q))) score += 300;
                if (brand.startsWith(q) || brandWords.some(w => w.startsWith(q))) score += 240;

                // Direct substring match
                if (title.includes(q)) score += 160;
                if (catName.includes(q) || catSlug.includes(q)) score += 150;
                if (brand.includes(q)) score += 110;
                if (desc.includes(q)) score += 60;
                if (specs.includes(q)) score += 50;

                // Match against expanded synonym terms
                for (const term of termList) {
                    if (!term || term === q) continue;
                    if (catWords.some(w => w === term || w.startsWith(term))) score += 130;
                    if (titleWords.some(w => w === term || w.startsWith(term))) score += 110;
                    if (catName.includes(term) || catSlug.includes(term)) score += 90;
                    if (title.includes(term)) score += 80;
                    if (brand.includes(term)) score += 60;
                    if (desc.includes(term) || specs.includes(term) || tags.includes(term) || colors.includes(term)) score += 35;
                    if (segment === term) score += 45;
                }

                // Fuzzy typo tolerance ONLY when query is 4+ characters and no direct match yet
                if (score === 0 && q.length >= 4) {
                    for (const tw of titleWords.concat(catWords)) {
                        if (tw.length >= 4) {
                            const dist = calculateLevenshtein(tw, q);
                            if (dist <= 1) score += 50;
                        }
                    }
                }

                if (score > 0) {
                    scoredProducts.push({ product: p, score });
                }
            }

            scoredProducts.sort((a, b) => b.score - a.score);
            let matched = scoredProducts.map(item => item.product);

            if (matched.length === 0) {
                matched = allItems;
            }

            return {
                matched,
                matchedCategories: findMatchingCategories(q),
                intentTitle: intent.title,
                query: rawQuery
            };
        }

        // =========================================================================
        // DESKTOP LIVE SEARCH DROPDOWN + LIVE MAIN GRID FILTERING ON 1-2+ CHARS
        // =========================================================================
        function renderDesktop4PhotoCardHtml(p) {
            const g = Array.isArray(p.gallery) && p.gallery.length >= 4
                ? p.gallery
                : [p.image, p.image, p.image, p.image];
            const badge = (p.badge && String(p.badge).startsWith('+')) ? p.badge : '+27';
            return `
                <article class="lr-story-card">
                    <div class="story-author-row">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="${p.brand}" class="story-author-avatar">
                        <span class="story-author-text">সৌজন্যে <b>অঙ্কিতা মানোত</b></span>
                    </div>
                    <div class="story-collage-box" onclick="handleDesktopProductClick(${p.id})">
                        <div class="story-main-photo">
                            <img src="${g[0]}" alt="${p.title}" loading="lazy">
                        </div>
                        <div class="story-right-thumbs">
                            <div class="story-thumb-item"><img src="${g[1]}" alt="${p.title}" loading="lazy"></div>
                            <div class="story-thumb-item"><img src="${g[2]}" alt="${p.title}" loading="lazy"></div>
                            <div class="story-thumb-item">
                                <img src="${g[3]}" alt="${p.title}" loading="lazy">
                                <div class="story-plus-overlay">${badge}</div>
                            </div>
                        </div>
                    </div>
                    <div style="padding:7px 4px 2px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F3F4F6;">
                        <div style="min-width:0;flex:1;padding-right:6px;">
                            <div style="font-size:11.5px;font-weight:700;color:#212121;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${p.title}</div>
                            <div style="font-size:12px;font-weight:800;color:#111827;margin-top:1px;">
                                ₹${p.price}
                                <del style="font-size:10.5px;color:#9CA3AF;font-weight:400;margin-left:3px;">₹${p.mrp}</del>
                                <span style="font-size:10.5px;color:#16A34A;font-weight:700;margin-left:3px;">(${p.discount_percent}% ছাড়)</span>
                            </div>
                        </div>
                        <button type="button" class="d-wa-mini-btn" onclick="event.stopPropagation(); orderProductOnWhatsApp(${p.id})">
                            <span>হোয়াটসঅ্যাপে অর্ডার</span>
                        </button>
                    </div>
                    <div class="story-card-footer">
                        <span class="story-footer-title">এমডিএক্স এক্সক্লুসিভ স্টোর</span>
                        <div class="story-footer-icons">
                            <button type="button" class="story-icon-btn" onclick="toggleWishlist(${p.id})">♡</button>
                            <button type="button" class="story-icon-btn" onclick="shareOnWhatsApp('${p.title}')">⊶</button>
                        </div>
                    </div>
                </article>
            `;
        }

        function handleDesktopLiveSearch(rawVal) {
            const dropdown = document.getElementById('desktopLiveSearchDropdown');
            if (!dropdown) return;

            const q = String(rawVal || '').trim();
            const searchRes = smartSearchCatalog(q);
            const matched = searchRes.matched;
            const matchedCats = searchRes.matchedCategories || [];
            const headerLabel = searchRes.intentTitle || (q ? `"${q}" এর সাথে সম্পর্কিত প্রোডাক্ট` : 'ট্রেন্ডিং ও জনপ্রিয় প্রোডাক্ট কালেকশন');

            // Also live-update the main Desktop product grid (#desktopStoriesGrid) when typing 1+ characters!
            if (q.length >= 1) {
                const mainGrid = document.getElementById('desktopStoriesGrid');
                if (mainGrid && matched.length > 0) {
                    mainGrid.innerHTML = matched.map(p => renderDesktop4PhotoCardHtml(p)).join('');
                }
            }

            const suggestions = LIVE_SUGGESTIONS_DB.filter(s =>
                !q || s.label.toLowerCase().includes(q.toLowerCase()) || s.q.toLowerCase().includes(q.toLowerCase())
            ).slice(0, 6);

            dropdown.style.display = 'block';
            dropdown.innerHTML = `
                <!-- Top Matching Categories Bar (Shows matching categories on 1-2+ chars or category voice/text!) -->
                <div style="padding-bottom:10px;margin-bottom:12px;border-bottom:1px solid #E5E7EB;">
                    <span style="font-size:11.5px;font-weight:700;color:#6B7280;display:block;margin-bottom:6px;">📂 ম্যাচিং ক্যাটাগরি (${matchedCats.length}টি):</span>
                    <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;">
                        ${matchedCats.map(cat => `
                            <a href="/?segment=${encodeURIComponent(cat.segment)}&category=${encodeURIComponent(cat.slug)}"
                               style="display:flex;align-items:center;gap:6px;padding:5px 10px;border-radius:18px;border:1px solid #D9F99D;background:#F7FEE7;color:#111827;font-size:12px;font-weight:700;text-decoration:none;flex-shrink:0;">
                                <img src="${cat.image}" alt="${cat.name}" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">
                                <span>${cat.name}</span>
                            </a>
                        `).join('')}
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:270px 1fr;gap:18px;align-items:start;">
                    <!-- Left Column: Live Keyword Suggestions -->
                    <div style="border-right:1px solid #E5E7EB;padding-right:14px;">
                        <b style="font-size:12.5px;color:#6B7280;display:block;margin-bottom:8px;">🔍 সার্চ সাজেশন ও ক্যাটাগরি</b>
                        ${(suggestions.length ? suggestions : LIVE_SUGGESTIONS_DB.slice(0, 6)).map(item => `
                            <a href="/?q=${encodeURIComponent(item.q)}"
                               style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-radius:6px;font-size:12.5px;color:#111827;text-decoration:none;border-bottom:1px solid #F3F4F6;">
                                <span>🔍 ${item.label.split(' (')[0]}</span>
                                <span style="font-size:11.5px;color:#65A30D;font-weight:700;">${item.count} ↖</span>
                            </a>
                        `).join('')}
                        <div style="margin-top:10px;">
                            <b style="font-size:12px;color:#6B7280;display:block;margin-bottom:6px;">জনপ্রিয় ক্যাটাগরি কুইক সার্চ</b>
                            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                ${['শুজ', 'ওম্যান', 'বয়েজ', 'কিডস', 'পুরুষ', 'শাড়ি', 'কুর্তি', 'টি-শার্ট', 'জিন্স'].map(kw => `
                                    <button type="button" onclick="document.getElementById('topSearchInput').value='${kw}';handleDesktopLiveSearch('${kw}');"
                                            style="font-size:11px;padding:4px 9px;background:#F3F4F6;border:1px solid #E5E7EB;border-radius:12px;color:#111827;font-weight:700;cursor:pointer;">
                                        ${kw}
                                    </button>
                                `).join('')}
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Instant 4-Column Matching Product Cards -->
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <b style="font-size:13.5px;color:#111827;">${headerLabel} (${matched.length}টি প্রোডাক্ট পাওয়া গেছে)</b>
                            <a href="/?q=${encodeURIComponent(q || 'শাড়ি')}" style="font-size:12px;font-weight:700;color:var(--lr-pink);">সবগুলো দেখুন ❯</a>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
                            ${matched.slice(0, 12).map(p => `
                                <div style="border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;background:#FFFFFF;cursor:pointer;transition:transform 0.15s;"
                                     onclick="handleDesktopProductClick(${p.id})">
                                    <div style="height:145px;overflow:hidden;position:relative;background:#F9FAFB;">
                                        <img src="${p.image}" alt="${p.title}" style="width:100%;height:100%;object-fit:cover;">
                                        <span style="position:absolute;bottom:6px;left:6px;background:rgba(132,204,22,0.95);color:#fff;font-size:10px;font-weight:800;padding:2px 6px;border-radius:4px;">★ ${p.rating || '4.5'}</span>
                                    </div>
                                    <div style="padding:8px;">
                                        <div style="font-size:10.5px;font-weight:700;color:#6B7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${p.category?.name || p.brand}</div>
                                        <div style="font-size:12px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:2px 0 4px;">${p.title}</div>
                                        <div style="font-size:12.5px;font-weight:800;color:#111827;">
                                            ₹${p.price} <del style="font-size:10.5px;color:#9CA3AF;font-weight:400;">₹${p.mrp}</del>
                                            <span style="font-size:10.5px;color:#16A34A;">(${p.discount_percent}% ছাড়)</span>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
        }

        // =========================================================================
        // 1. LIVE SEARCH SCREEN ON CLICK & 1-2 CHAR TYPING (Video 2 00:31 - 00:46)
        // 2. SEARCH RESULTS LISTING PAGE ("ছেলেদের টি-শার্ট" — Video 2 00:46 - 00:50)
        // =========================================================================
        let liveSearchGenderFilter = 'all';

        const LIVE_SUGGESTIONS_DB = [
            { label: 'শুজ ও জুতো কালেকশন (shoes & footwear)', count: '১২৪০', numCount: 1240, q: 'শুজ' },
            { label: 'ওম্যান ও মহিলাদের কালেকশন (women fashion)', count: '৫৪২০', numCount: 5420, q: 'ওম্যান' },
            { label: 'বয়েজ ও ছেলেদের কালেকশন (boys fashion)', count: '৪১৮৫', numCount: 4185, q: 'বয়েজ' },
            { label: 'কিডস ও বাচ্চাদের কালেকশন (kids collection)', count: '৩৮৯০', numCount: 3890, q: 'কিডস' },
            { label: 'ছেলেদের টি-শার্ট (t-shirts for boys)', count: '৪১৮৫', numCount: 4185, q: 'ছেলেদের টি-শার্ট' },
            { label: 'ছেলেদের শার্ট ও কলার টি-শার্ট (shirts for boys)', count: '৪২৮', numCount: 428, q: 'ছেলেদের শার্ট' },
            { label: 'পুরুষদের টি-শার্ট ও শার্ট (men collection)', count: '২৯৫৮', numCount: 2958, q: 'পুরুষ' },
            { label: 'মহিলাদের টপস ও ড্রেস (women tops & dresses)', count: '১৪৫৭', numCount: 1457, q: 'টপস' },
            { label: 'মেয়েদের ফ্রক ও ড্রেস (girls frocks)', count: '৯৪০', numCount: 940, q: 'গার্লস' },
            { label: 'বেনারসি ও সিল্ক শাড়ি কালেকশন (sarees)', count: '৩১২০', numCount: 3120, q: 'শাড়ি' },
            { label: 'ডিজাইনার কুর্তি ও এথনিক সেট (kurtas & sets)', count: '২৯৫০', numCount: 2950, q: 'কুর্তি' },
            { label: 'শীতকালীন হুডি ও সোয়েটশার্ট (sweatshirts)', count: '১৮৪০', numCount: 1840, q: 'সোয়েটশার্ট' },
            { label: 'জিন্স ও ডেনিম প্যান্ট (jeans & denims)', count: '১৫৪০', numCount: 1540, q: 'জিন্স' },
            { label: 'শীতের জ্যাকেট ও ব্লেজার (winter jackets)', count: '১১৯০', numCount: 1190, q: 'জ্যাকেট' },
        ];

        const LIVE_BRANDS_DB = [
            'এমডিএক্স এক্সক্লুসিভ (MDX Exclusive)',
            'ভি-মার্ট ফ্যাশন (V-Mart)',
            'ক্রিমসন ক্লাব (Crimsoune Club)',
            'হাইল্যান্ডার (Highlander)',
            'মিস চেজ (Miss Chase)',
            'সোচ এথনিক (Soch)',
            'ভামসি (Vaamsi)',
            'ক্লাসিক পোলো (Classic Polo)',
            'হপস্কচ কিডস (Hopscotch)'
        ];

        function openMobileSearchScreen(initialValue = '') {
            const searchScreen = document.getElementById('mScreen-search');
            const wasActive = searchScreen && searchScreen.classList.contains('active');

            document.querySelectorAll('.m-screen-view').forEach(s => s.classList.remove('active'));
            if (searchScreen) searchScreen.classList.add('active');

            const liveInput = document.getElementById('mLiveSearchInput');
            if (liveInput) {
                if (initialValue !== undefined && liveInput.value !== initialValue) {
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
                b.style.fontWeight = '600';
                b.style.color = '#6B7280';
                b.style.borderBottomColor = 'transparent';
            });
            btn.style.fontWeight = '800';
            btn.style.color = '#111827';
            btn.style.borderBottomColor = '#84CC16';
            showMobileSpinner(220);
            updateLiveSearchScreen(document.getElementById('mLiveSearchInput')?.value || '');
        }

        function updateLiveSearchScreen(rawVal) {
            const q = String(rawVal || '').trim().toLowerCase();
            const homeInput = document.getElementById('mSearchInput');
            if (homeInput && homeInput.value !== rawVal) homeInput.value = rawVal;

            const body = document.getElementById('mLiveSearchBody');
            if (!body) return;

            const searchRes = smartSearchCatalog(rawVal);
            let matchingProducts = searchRes.matched;
            const matchedCategories = searchRes.matchedCategories || [];

            if (liveSearchGenderFilter !== 'all') {
                const seg = (liveSearchGenderFilter === 'boys' || liveSearchGenderFilter === 'girls') ? 'kids' : liveSearchGenderFilter;
                const segFiltered = matchingProducts.filter(p => p.segment === seg);
                if (segFiltered.length > 0) matchingProducts = segFiltered;
            }

            // 1. Filter Keyword Suggestions (Matches 1-2 character prefixes & synonyms!)
            let matchingSuggestions = LIVE_SUGGESTIONS_DB.filter(s =>
                !q ||
                s.label.toLowerCase().includes(q) ||
                s.q.toLowerCase().startsWith(q) ||
                s.q.toLowerCase().includes(q)
            );
            // Also inject matched category names right at the top of suggestions!
            const categorySuggestions = matchedCategories.slice(0, 4).map(c => ({
                label: `${c.name} কালেকশন (${c.slug.replace(/-/g, ' ')})`,
                count: 'সব দেখুন',
                numCount: matchingProducts.length,
                q: c.name
            }));
            matchingSuggestions = categorySuggestions.concat(matchingSuggestions);

            // 2. Filter Brands
            let matchingBrands = LIVE_BRANDS_DB.filter(b => !q || b.toLowerCase().includes(q));
            if (matchingBrands.length === 0) matchingBrands = LIVE_BRANDS_DB.slice(0, 4);

            // Highlight typed characters in suggestions
            const highlightText = (text) => {
                if (!q) return text;
                const idx = text.toLowerCase().indexOf(q);
                if (idx === -1) return text;
                return text.substring(0, idx) + `<b style="color:#111827;font-weight:800;">` + text.substring(idx, idx + q.length) + `</b>` + text.substring(idx + q.length);
            };

            const sectionHeading = searchRes.intentTitle
                ? `${searchRes.intentTitle} (${matchingProducts.length}টি প্রোডাক্ট)`
                : (q ? `"${rawVal}" এর রিলেটেড প্রোডাক্টসমূহ (${matchingProducts.length}টি)` : `ট্রেন্ডিং ও জনপ্রিয় প্রোডাক্ট (${matchingProducts.length}টি)`);

            body.innerHTML = `
                <!-- Matching Categories Horizontal Chips Strip (Instant Category Routing on 1-2+ Chars or Voice!) -->
                <div style="padding:10px 12px;background:#F7FEE7;border-bottom:1px solid #D9F99D;">
                    <span style="font-size:11px;font-weight:800;color:#365314;display:block;margin-bottom:6px;">📂 ম্যাচিং ক্যাটাগরি ট্যাপ করুন:</span>
                    <div style="display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;">
                        ${matchedCategories.map(cat => `
                            <div onclick="openSearchResultsListing('${cat.name}', 4185)"
                                 style="display:flex;align-items:center;gap:6px;padding:5px 10px;border-radius:16px;background:#FFFFFF;border:1px solid #84CC16;cursor:pointer;flex-shrink:0;box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                <img src="${cat.image}" alt="${cat.name}" style="width:22px;height:22px;border-radius:50%;object-fit:cover;">
                                <span style="font-size:12px;font-weight:700;color:#111827;">${cat.name}</span>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <!-- Instant Live Matching Products Grid RIGHT BELOW Search Bar (Shows all category/prefix products immediately!) -->
                <div style="padding:10px 12px 4px;display:flex;justify-content:space-between;align-items:center;background:#F9FAFB;border-bottom:1px solid #E5E7EB;">
                    <b style="font-size:13px;color:#111827;">${sectionHeading}</b>
                    <span onclick="openSearchResultsListing('${(rawVal || 'শুজ')}', ${matchingProducts.length})" style="font-size:12px;font-weight:700;color:#65A30D;cursor:pointer;">সব দেখুন ❯</span>
                </div>
                <div class="m-prod-grid-2" id="mLiveInstantGrid">
                    ${matchingProducts.slice(0, 24).map(p => renderSingleMobileProductCard(p)).join('')}
                </div>

                <!-- Live Keyword Suggestions with 🔍 on Left + Product Counts + ↖ Arrow on Right (Video 2 00:32 - 00:46) -->
                <div style="background:#FFFFFF;border-top:6px solid #F3F4F6;">
                    <div style="padding:10px 14px 4px;"><b style="font-size:14px;color:#111827;">সম্পর্কিত সার্চ সাজেশন</b></div>
                    ${matchingSuggestions.slice(0, 6).map(item => `
                        <div onclick="openSearchResultsListing('${item.q}', ${item.numCount || 4185})"
                             style="display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border-bottom:1px solid #F3F4F6;cursor:pointer;">
                            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                                <span style="font-size:14px;color:#9CA3AF;">🔍</span>
                                <span style="font-size:13.5px;color:#374151;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${highlightText(item.label)}</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:14px;flex-shrink:0;">
                                <span style="font-size:12px;color:#65A30D;font-weight:700;">${item.count}</span>
                                <span style="font-size:15px;color:#6B7280;" onclick="event.stopPropagation();document.getElementById('mLiveSearchInput').value='${item.q}';updateLiveSearchScreen('${item.q}');">↖</span>
                            </div>
                        </div>
                    `).join('')}
                </div>

                <!-- জনপ্রিয় ব্র্যান্ড (Brands) Section with 🔍 on Left & ↖ on Right (Video 2 00:39 - 00:45) -->
                <div style="padding:12px 14px 18px;background:#FFFFFF;">
                    <b style="font-size:15px;color:#111827;display:block;margin-bottom:6px;">জনপ্রিয় ব্র্যান্ড</b>
                    ${matchingBrands.slice(0, 4).map(br => `
                        <div onclick="openSearchResultsListing('${br.split(' (')[0]}', 640)"
                             style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #F9FAFB;cursor:pointer;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <span style="font-size:14px;color:#9CA3AF;">🔍</span>
                                <span style="font-size:13.5px;color:#4B5563;">${br}</span>
                            </div>
                            <span style="font-size:15px;color:#9CA3AF;">↖</span>
                        </div>
                    `).join('')}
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
                                gridEl.innerHTML = data.products.map(p => renderSingleMobileProductCard(p)).join('');
                            }
                        }
                    } catch (err) {}
                }, 120);
            }
        }

        // Open Full Search Results Listing Screen (Shows 100% of Matched Category/Search Products without mixing unrelated items!)
        function openSearchResultsListing(rawTerm, totalCount = 4185) {
            const searchRes = smartSearchCatalog(rawTerm || 'টি-শার্ট');
            const matched = searchRes.matched;
            const matchedCats = searchRes.matchedCategories || [];
            const title = searchRes.intentTitle || (rawTerm || 'ছেলেদের টি-শার্ট').trim();

            showMobileSpinner(320);

            document.querySelectorAll('.m-screen-view').forEach(s => s.classList.remove('active'));
            const resScreen = document.getElementById('mScreen-search-results');
            if (resScreen) resScreen.classList.add('active');

            const container = document.getElementById('mSearchResultsContainer');
            if (!container) return;

            const subStyles = matchedCats.length >= 2
                ? matchedCats.slice(0, 6).map(c => ({ name: c.name, img: c.image, q: c.name }))
                : [
                    { name: 'প্রিন্টেড', img: 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=200', q: rawTerm || 'টি-শার্ট' },
                    { name: 'গ্রাফিক', img: 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?w=200', q: rawTerm || 'টি-শার্ট' },
                    { name: 'স্ট্রাইপস', img: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200', q: rawTerm || 'শার্ট' },
                    { name: 'সলিড', img: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=200', q: rawTerm || 'শার্ট' },
                    { name: 'কালার ব্লক', img: 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?w=200', q: rawTerm || 'শীতকালীন' },
                ];

            container.innerHTML = `
                <!-- Sticky Header with Title + Item Count + Search/Wishlist/Bag (Video 2 00:46) -->
                <div class="m-topbar">
                    <div class="m-topbar-left" style="min-width:0;flex:1;">
                        <button type="button" class="m-MenuBtn" onclick="switchMobileTab('home')" style="font-size:24px;line-height:1;padding:2px 6px;">‹</button>
                        <div style="min-width:0;">
                            <b style="font-size:13.5px;color:#111827;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${title}</b>
                            <span style="font-size:11px;color:#65A30D;font-weight:700;display:block;">${matched.length} টি প্রোডাক্ট পাওয়া গেছে</span>
                        </div>
                    </div>
                    <div class="m-topbar-right">
                        <button type="button" class="m-icon-btn" onclick="openMobileSearchScreen('${rawTerm || ''}')">🔍</button>
                        <button type="button" class="m-icon-btn" onclick="openWishlistSheet()">♡</button>
                        <button type="button" class="m-icon-btn" onclick="openCartSheet()">🛍️</button>
                    </div>
                </div>

                <!-- Sub-Category / Sub-Style Rounded Thumbnails Row (Video 2 00:46) -->
                <div style="display:flex;gap:14px;overflow-x:auto;padding:12px 12px 8px;border-bottom:1px solid #F3F4F6;scrollbar-width:none;">
                    ${subStyles.map((ss, idx) => `
                        <div onclick="openSearchResultsListing('${ss.q || ss.name}')" style="display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0;cursor:pointer;padding-bottom:4px;border-bottom:2.5px solid ${idx===0?'#84CC16':'transparent'};">
                            <div style="width:58px;height:58px;border-radius:12px;overflow:hidden;border:1px solid #E5E7EB;background:#F9FAFB;">
                                <img src="${ss.img}" alt="${ss.name}" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <span style="font-size:11px;color:#374151;font-weight:${idx===0?'800':'500'};">${ss.name}</span>
                        </div>
                    `).join('')}
                </div>

                <!-- Filter Pills Row: নতুন কালেকশন | সেরা রেটিং (Video 2 00:47) -->
                <div style="display:flex;gap:8px;padding:10px 12px;">
                    <button type="button" onclick="this.classList.toggle('active');showMobileSpinner(240);" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#FFFFFF;font-size:12px;font-weight:600;color:#374151;cursor:pointer;">নতুন কালেকশন</button>
                    <button type="button" onclick="this.classList.toggle('active');showMobileSpinner(240);" style="padding:5px 14px;border-radius:16px;border:1px solid #D1D5DB;background:#FFFFFF;font-size:12px;font-weight:600;color:#374151;cursor:pointer;">সেরা রেটিং</button>
                </div>

                <!-- 2-Column Product Results Grid (Shows ALL products of that Category/Search!) -->
                <div class="m-prod-grid-2" style="padding-bottom:125px;">
                    ${matched.map(p => renderSingleMobileProductCard(p)).join('')}
                </div>

                <!-- Sticky Bottom সাজান | 1 ফিল্টার Bar (Video 2 00:46 - 00:48) -->
                <div style="position:fixed;bottom:60px;left:0;right:0;background:#FFFFFF;border-top:1px solid #E5E7EB;display:grid;grid-template-columns:1fr 1fr;z-index:430;height:46px;box-shadow:0 -2px 8px rgba(0,0,0,0.04);">
                    <button type="button" onclick="showMobileSpinner(260);showToast('⇅ জনপ্রিয়তা অনুযায়ী সাজানো হয়েছে')" style="border:none;border-right:1px solid #E5E7EB;background:#FFFFFF;font-size:13px;font-weight:700;color:#1F2937;display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;">
                        <span>⇅</span> <span>সাজান</span>
                    </button>
                    <button type="button" onclick="showMobileSpinner(260);showToast('⚡ ফিল্টার প্রয়োগ করা হয়েছে')" style="border:none;background:#FFFFFF;font-size:13px;font-weight:700;color:#1F2937;display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;">
                        <span style="background:#84CC16;color:#111;font-size:10px;font-weight:900;width:17px;height:17px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">১</span>
                        <span>ফিল্টার</span>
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
        // Step 1: Dark Permission Dialog ("এমডিএক্স ফ্যাশনকে অডিও রেকর্ড করার অনুমতি দেবেন?")
        // Step 2: White "ভয়েস সার্চ — শুনছি..." Modal with Pulsing Green Mic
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
            statusEls.forEach(el => el.textContent = 'শুনছি...');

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
                voiceRecognitionInstance.lang = 'bn-IN';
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
                const liveInput = document.getElementById('mLiveSearchInput');
                if (liveInput) liveInput.value = phrase;
                const topInput = document.getElementById('topSearchInput');
                if (topInput) {
                    topInput.value = phrase;
                    const bar = document.getElementById('searchModalBar');
                    if (bar) bar.classList.add('open');
                    handleDesktopLiveSearch(phrase);
                }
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
            showToast('📷 আপনার ছবি স্ক্যান করে ম্যাচিং পোশাক খোঁজা হচ্ছে...');
            setTimeout(() => {
                openSearchResultsListing('ছেলেদের টি-শার্ট', 4185);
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
