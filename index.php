<?php
require_once('/var/www/html/ci_guard.php');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QLibrary • Pirate Ship Reading Sanctuary</title>
<style>
:root {
    --sea-abyss: #03060c;
    --sea-deep: #060d18;
    --sea-horizon: #0c1b2e;
    --brass: #e5b96e;
    --brass-dim: rgba(229, 185, 110, 0.32);
    --brass-glow: rgba(229, 185, 110, 0.14);
    --ivory: #f4ebd8;
    --ivory-soft: #cbbda3;
    --ivory-muted: #7f8ca3;
    --card-border: rgba(229, 185, 110, 0.18);
    --font-serif: "Palatino Linotype", "Book Antiqua", Georgia, "Liberation Serif", serif;
    --font-sans: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    --font-mono: "JetBrains Mono", "Fira Code", ui-monospace, monospace;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    min-height: 100%;
    background: var(--sea-abyss);
    color: var(--ivory);
    font-family: var(--font-sans);
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
}

/* ============================================================
   PIRATE SHIP IN THE NIGHT — AMBIENT CANVAS
   ============================================================ */
.night-sky {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background:
        radial-gradient(ellipse 90% 55% at 50% 0%, rgba(20, 44, 78, 0.42) 0%, transparent 72%),
        radial-gradient(circle at 82% 16%, rgba(229, 185, 110, 0.11) 0%, transparent 24%),
        linear-gradient(180deg, #03060c 0%, #060e1a 58%, #040912 100%);
    transition: opacity 0.6s ease;
}

.night-stars {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    opacity: 0.55;
    background-image:
        radial-gradient(1.5px 1.5px at 8% 12%, #f8ebd2 90%, transparent),
        radial-gradient(1px 1px at 18% 28%, #9cc4ff 90%, transparent),
        radial-gradient(1.6px 1.6px at 31% 9%, #ffffff 90%, transparent),
        radial-gradient(1px 1px at 46% 21%, #f8ebd2 90%, transparent),
        radial-gradient(1.5px 1.5px at 62% 14%, #dbeafe 90%, transparent),
        radial-gradient(1px 1px at 74% 32%, #f8ebd2 90%, transparent),
        radial-gradient(2px 2px at 88% 11%, #fde68a 90%, transparent),
        radial-gradient(1px 1px at 93% 26%, #ffffff 90%, transparent),
        radial-gradient(1.2px 1.2px at 24% 44%, #cbd5e1 90%, transparent),
        radial-gradient(1px 1px at 54% 38%, #f8ebd2 90%, transparent),
        radial-gradient(1.4px 1.4px at 79% 47%, #bfdbfe 90%, transparent);
    transition: opacity 0.6s ease;
}

.horizon-moon {
    position: fixed;
    top: 44px;
    right: 8%;
    width: 72px;
    height: 72px;
    border-radius: 50%;
    z-index: 0;
    pointer-events: none;
    background: radial-gradient(circle at 35% 35%, #fff7e2 0%, #ead5a8 52%, rgba(229, 185, 110, 0.08) 78%, transparent 100%);
    box-shadow: 0 0 64px rgba(244, 235, 216, 0.16), 0 0 120px rgba(56, 189, 248, 0.08);
    opacity: 0.45;
    transition: opacity 0.6s ease;
}

.horizon-ship {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    height: 185px;
    z-index: 0;
    pointer-events: none;
    opacity: 0.36;
    transition: opacity 0.6s ease;
}

body.is-reading .night-stars {
    opacity: 0.22;
}
body.is-reading .horizon-moon {
    opacity: 0.14;
}
body.is-reading .horizon-ship {
    opacity: 0.08;
}

/* ============================================================
   SHELF SANCTUARY (FLEET VIEW)
   ============================================================ */
#shelfView {
    position: relative;
    z-index: 2;
    max-width: 1320px;
    margin: 0 auto;
    padding: 28px 28px 96px;
}

body.is-reading #shelfView {
    display: none;
}

.sanctuary-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    padding-bottom: 24px;
    border-bottom: 1px solid rgba(229, 185, 110, 0.14);
}

.brand-lockup {
    display: flex;
    align-items: center;
    gap: 16px;
}

.brand-crest {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(145deg, rgba(229, 185, 110, 0.16), rgba(12, 27, 46, 0.85));
    border: 1px solid rgba(229, 185, 110, 0.34);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
    flex-shrink: 0;
}

.brand-title {
    font-family: var(--font-serif);
    font-size: 1.85rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: var(--ivory);
    line-height: 1.1;
}

.brand-sub {
    margin-top: 4px;
    font-size: 0.85rem;
    color: var(--ivory-muted);
    letter-spacing: 0.03em;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.ghost-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border-radius: 999px;
    border: 1px solid rgba(229, 185, 110, 0.24);
    background: rgba(10, 19, 34, 0.72);
    color: var(--ivory-soft);
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    backdrop-filter: blur(8px);
}

.ghost-btn:hover {
    border-color: var(--brass);
    color: var(--ivory);
    background: rgba(20, 34, 56, 0.88);
    transform: translateY(-1px);
}

.ghost-btn.active {
    border-color: var(--brass);
    color: #0b111d;
    background: var(--brass);
}

/* Resume Reading Banner */
.resume-banner {
    margin-top: 24px;
    padding: 18px 24px;
    border-radius: 18px;
    background: linear-gradient(125deg, rgba(16, 30, 52, 0.88), rgba(10, 18, 32, 0.92));
    border: 1px solid rgba(229, 185, 110, 0.28);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
}

.resume-banner.hidden {
    display: none;
}

.resume-kicker {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: var(--brass);
    font-weight: 700;
}

.resume-title {
    margin-top: 4px;
    font-family: var(--font-serif);
    font-size: 1.22rem;
    color: var(--ivory);
}

.resume-meta {
    margin-top: 3px;
    font-size: 0.82rem;
    color: var(--ivory-muted);
}

.brass-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 999px;
    border: 1px solid #f0cb88;
    background: linear-gradient(135deg, #e5b96e, #c99646);
    color: #141008;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(229, 185, 110, 0.24);
    transition: all 0.2s ease;
}

.brass-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 24px rgba(229, 185, 110, 0.34);
}

/* Filter Dock */
.filter-dock {
    margin-top: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.format-tabs {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.format-tab {
    padding: 8px 14px;
    border-radius: 999px;
    border: 1px solid rgba(148, 163, 184, 0.18);
    background: rgba(9, 17, 30, 0.72);
    color: var(--ivory-muted);
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.18s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.format-tab span.cnt {
    font-size: 0.72rem;
    padding: 1px 6px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.06);
}

.format-tab:hover {
    color: var(--ivory);
    border-color: rgba(229, 185, 110, 0.35);
}

.format-tab.active {
    background: rgba(229, 185, 110, 0.16);
    border-color: var(--brass);
    color: var(--brass);
}

.search-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nautical-input, .nautical-select {
    background: rgba(7, 14, 26, 0.85);
    border: 1px solid rgba(148, 163, 184, 0.22);
    color: var(--ivory);
    border-radius: 12px;
    padding: 9px 14px;
    font-size: 0.86rem;
    outline: none;
    transition: border-color 0.2s ease;
}

.nautical-input {
    min-width: 240px;
}

.nautical-select {
    max-width: 230px;
}

.nautical-input:focus, .nautical-select:focus {
    border-color: var(--brass);
}

.shelf-status {
    margin-top: 18px;
    font-size: 0.82rem;
    color: var(--ivory-muted);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Hardcover Bookshelf Grid */
.books-grid {
    margin-top: 18px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(238px, 1fr));
    gap: 22px;
}

.book-tile {
    position: relative;
    border-radius: 14px 18px 18px 14px;
    background: rgba(9, 16, 29, 0.88);
    border: 1px solid rgba(255, 255, 255, 0.08);
    overflow: hidden;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    min-height: 290px;
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.24s ease, box-shadow 0.24s ease;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.42);
}

.book-tile::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 14px;
    background: linear-gradient(90deg, var(--spine-dark, #312e81) 0%, var(--spine-main, #4338ca) 70%, rgba(0, 0, 0, 0.35) 100%);
    border-right: 1px solid rgba(255, 255, 255, 0.14);
}

.book-tile:hover {
    transform: translateY(-5px);
    border-color: rgba(229, 185, 110, 0.45);
    box-shadow: 0 18px 36px rgba(0, 0, 0, 0.58), 0 0 24px rgba(229, 185, 110, 0.12);
}

.book-tile-cover {
    margin-left: 14px;
    padding: 18px 18px 14px;
    background: linear-gradient(155deg, var(--cloth-top, rgba(49, 46, 129, 0.48)) 0%, rgba(9, 16, 29, 0.92) 95%);
    border-bottom: 1px solid rgba(229, 185, 110, 0.14);
    min-height: 158px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.book-tile-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.format-pill {
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 6px;
    background: rgba(4, 8, 16, 0.68);
    border: 1px solid rgba(229, 185, 110, 0.28);
    color: var(--accent-color, #e5b96e);
}

.course-chip {
    font-size: 0.68rem;
    color: var(--ivory-soft);
    opacity: 0.85;
    max-width: 120px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.book-tile-title {
    margin-top: 14px;
    font-family: var(--font-serif);
    font-size: 1.12rem;
    font-weight: 700;
    line-height: 1.32;
    color: var(--ivory);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-tile-body {
    margin-left: 14px;
    padding: 14px 18px 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
}

.book-tile-snippet {
    font-size: 0.8rem;
    line-height: 1.5;
    color: var(--ivory-muted);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-tile-thumb {
    width: 100%;
    height: 92px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid rgba(255, 255, 255, 0.08);
    background: #04070d;
}

.book-tile-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.74rem;
    color: var(--ivory-muted);
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
}

.tile-progress-bar {
    height: 3px;
    background: rgba(255, 255, 255, 0.07);
    margin-left: 14px;
}

.tile-progress-fill {
    height: 100%;
    background: var(--brass);
}

/* ============================================================
   MINIMALIST BOOK READING SANCTUARY (#readerView)
   ============================================================ */
#readerView {
    display: none;
    position: relative;
    z-index: 5;
    min-height: 100vh;
    flex-direction: column;
}

body.is-reading #readerView {
    display: flex;
}

.reader-topbar {
    position: sticky;
    top: 0;
    z-index: 30;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 12px 26px;
    background: rgba(4, 7, 13, 0.78);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(229, 185, 110, 0.12);
    transition: opacity 0.35s ease;
}

.reader-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.reader-book-label {
    font-family: var(--font-serif);
    font-size: 0.98rem;
    color: var(--ivory);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 36vw;
}

.reader-course-badge {
    font-size: 0.72rem;
    padding: 3px 9px;
    border-radius: 999px;
    background: rgba(229, 185, 110, 0.12);
    border: 1px solid rgba(229, 185, 110, 0.25);
    color: var(--brass);
    white-space: nowrap;
}

.reader-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.tiny-pill-btn {
    padding: 6px 12px;
    border-radius: 999px;
    border: 1px solid rgba(229, 185, 110, 0.22);
    background: rgba(11, 20, 34, 0.78);
    color: var(--ivory-soft);
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.18s ease;
}

.tiny-pill-btn:hover {
    border-color: var(--brass);
    color: var(--ivory);
}

.tiny-pill-btn.active {
    background: rgba(229, 185, 110, 0.18);
    border-color: var(--brass);
    color: var(--brass);
}

/* Generous Breathing-Room Stage */
.reading-stage {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: clamp(20px, 3.8vh, 46px) clamp(16px, 4vw, 56px) 104px;
    width: 100%;
}

/* Loading state inside stage */
.stage-loader {
    text-align: center;
    padding: 72px 24px;
    font-family: var(--font-serif);
    color: var(--ivory-soft);
}

.lantern-spinner {
    width: 44px;
    height: 44px;
    margin: 0 auto 18px;
    border-radius: 50%;
    border: 2px solid rgba(229, 185, 110, 0.18);
    border-top-color: var(--brass);
    animation: spin 0.9s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ============================================================
   BOOK LEAVES: COVER / TOC / 2-CARD SPREAD / LAST PAGE
   ============================================================ */
.book-shell {
    width: 100%;
    max-width: 1200px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* 1. ILLUSTRATED COVER PAGE (SINGLE HARDCOVER VOLUME) */
.cover-leaf {
    position: relative;
    width: 100%;
    max-width: 560px;
    min-height: 640px;
    border-radius: 14px 26px 26px 14px;
    padding: 46px 46px 42px 62px;
    background:
        radial-gradient(circle at 82% 18%, rgba(255, 255, 255, 0.12) 0%, transparent 45%),
        linear-gradient(155deg, var(--book-cloth-1, #1e293b) 0%, var(--book-cloth-2, #0b1322) 100%);
    border: 1px solid rgba(229, 185, 110, 0.42);
    box-shadow:
        -12px 18px 50px rgba(0, 0, 0, 0.72),
        0 0 80px rgba(0, 0, 0, 0.48),
        inset 0 1px 0 rgba(255, 255, 255, 0.14);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    animation: leafIn 0.34s ease;
}

/* Book Spine Binding */
.cover-leaf::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 24px;
    background: linear-gradient(90deg, rgba(0, 0, 0, 0.55), rgba(255, 255, 255, 0.08) 45%, rgba(0, 0, 0, 0.42) 100%);
    border-right: 1px solid rgba(229, 185, 110, 0.25);
}

/* Gilded Inner Frame */
.cover-frame {
    position: absolute;
    inset: 18px 18px 18px 36px;
    border: 1px solid rgba(229, 185, 110, 0.34);
    border-radius: 6px 14px 14px 6px;
    pointer-events: none;
}

.cover-top-row {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.cover-course {
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--book-accent, #e5b96e);
}

.cover-emblem {
    display: flex;
    justify-content: center;
    margin: 26px 0 18px;
    opacity: 0.88;
}

.cover-title-block {
    position: relative;
    z-index: 2;
    text-align: center;
}

.cover-book-title {
    font-family: var(--font-serif);
    font-size: clamp(1.7rem, 3vw, 2.35rem);
    font-weight: 700;
    line-height: 1.24;
    color: #fbf6eb;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
}

.cover-rule {
    width: 72px;
    height: 2px;
    background: var(--book-accent, #e5b96e);
    margin: 18px auto;
    opacity: 0.72;
}

.cover-stats {
    font-size: 0.9rem;
    color: rgba(244, 235, 216, 0.78);
    font-family: var(--font-serif);
    font-style: italic;
}

.cover-actions {
    position: relative;
    z-index: 2;
    margin-top: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

/* 2. OPEN BOOK 2-SMART-CARD SPREAD (TOC, CONTENT SPREADS, LAST PAGE) */
.book-spread {
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    border-radius: 18px;
    overflow: hidden;
    box-shadow:
        0 26px 70px rgba(0, 0, 0, 0.72),
        0 0 0 1px rgba(229, 185, 110, 0.22);
    animation: leafIn 0.28s ease;
    min-height: 640px;
}

@keyframes leafIn {
    from { opacity: 0; transform: translateY(8px) scale(0.994); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.smart-card {
    position: relative;
    padding: clamp(28px, 3.6vw, 48px) clamp(26px, 3.6vw, 50px) 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 640px;
}

/* Light Paper Finish (Warm Tinted Book Pages in Moonlight) */
body:not(.paper-night) .smart-card.verso {
    background: linear-gradient(90deg, var(--page-bg, #f7f1e3) 0%, var(--page-bg, #f7f1e3) 92%, var(--page-gutter, #e4dac2) 100%);
    color: #211c16;
    border-right: 1px solid rgba(72, 54, 34, 0.16);
}

body:not(.paper-night) .smart-card.recto {
    background: linear-gradient(270deg, var(--page-bg-alt, #fbf7ec) 0%, var(--page-bg-alt, #fbf7ec) 92%, var(--page-gutter, #e4dac2) 100%);
    color: #211c16;
}

/* Dark Night Cabin Paper Finish */
body.paper-night .smart-card.verso {
    background: linear-gradient(90deg, #0b1424 0%, #0d1729 92%, #070e1a 100%);
    color: #e6dfd0;
    border-right: 1px solid rgba(229, 185, 110, 0.15);
}

body.paper-night .smart-card.recto {
    background: linear-gradient(270deg, #0c1627 0%, #0e192b 92%, #070e1a 100%);
    color: #e6dfd0;
}

.card-running-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 22px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(128, 108, 78, 0.18);
    font-size: 0.72rem;
    letter-spacing: 0.11em;
    text-transform: uppercase;
    font-weight: 700;
}

body:not(.paper-night) .card-running-head {
    color: var(--ink-accent, #7c2d12);
}

body.paper-night .card-running-head {
    color: var(--book-accent, #e5b96e);
    border-bottom-color: rgba(229, 185, 110, 0.14);
}

.card-content {
    flex: 1;
    font-family: var(--font-serif);
    font-size: 1.07rem;
    line-height: 1.78;
}

.card-folio {
    margin-top: 24px;
    padding-top: 12px;
    border-top: 1px solid rgba(128, 108, 78, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-family: var(--font-serif);
    font-size: 0.8rem;
    opacity: 0.65;
}

/* Editorial Typography Inside Book Cards */
.card-content h1,
.card-content h2,
.card-content h3 {
    font-family: var(--font-serif);
    font-weight: 700;
    line-height: 1.28;
    margin-bottom: 14px;
}

.card-content h1, .card-content h2 {
    font-size: 1.42rem;
    color: var(--ink-accent, #7c2d12);
}

body.paper-night .card-content h1,
body.paper-night .card-content h2 {
    color: var(--book-accent, #e5b96e);
}

.card-content h3 {
    font-size: 1.14rem;
    margin-top: 8px;
}

.chapter-badge {
    display: inline-block;
    font-family: var(--font-sans);
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 999px;
    margin-bottom: 12px;
    background: var(--badge-soft, rgba(180, 83, 9, 0.12));
    color: var(--ink-accent, #9a3412);
}

body.paper-night .chapter-badge {
    background: rgba(229, 185, 110, 0.14);
    color: var(--book-accent, #e5b96e);
}

.card-content p {
    margin-bottom: 15px;
    text-align: left;
    border-radius: 8px;
    padding: 2px 4px;
    transition: background-color 0.25s ease, box-shadow 0.25s ease;
    cursor: pointer;
}

.card-content p:hover {
    background: rgba(229, 185, 110, 0.08);
}

.card-content p.dropcap::first-letter {
    float: left;
    font-size: 3.1rem;
    line-height: 0.84;
    padding: 4px 10px 0 0;
    font-weight: 700;
    color: var(--ink-accent, #7c2d12);
}

body.paper-night .card-content p.dropcap::first-letter {
    color: var(--book-accent, #e5b96e);
}

.card-content ul, .card-content ol {
    margin: 0 0 16px 22px;
}

.card-content li {
    margin-bottom: 8px;
    padding: 2px 4px;
    border-radius: 6px;
    cursor: pointer;
}

.card-content blockquote {
    margin: 14px 0 18px;
    padding: 12px 18px;
    border-left: 3px solid var(--ink-accent, #b45309);
    background: rgba(180, 83, 9, 0.07);
    border-radius: 0 10px 10px 0;
    font-style: italic;
    cursor: pointer;
}

body.paper-night .card-content blockquote {
    border-left-color: var(--book-accent, #e5b96e);
    background: rgba(229, 185, 110, 0.07);
}

.card-content pre {
    margin: 14px 0 18px;
    padding: 14px 16px;
    border-radius: 10px;
    background: #111827;
    color: #e2e8f0;
    font-family: var(--font-mono);
    font-size: 0.82rem;
    line-height: 1.55;
    overflow-x: auto;
    border: 1px solid rgba(229, 185, 110, 0.2);
}

.card-content code {
    font-family: var(--font-mono);
    font-size: 0.86em;
    padding: 1px 5px;
    border-radius: 4px;
    background: rgba(15, 23, 42, 0.09);
}

body.paper-night .card-content code {
    background: rgba(255, 255, 255, 0.09);
}

.card-content pre code {
    padding: 0;
    background: transparent;
}

.card-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 14px 0 18px;
    font-family: var(--font-sans);
    font-size: 0.84rem;
}

.card-content th, .card-content td {
    padding: 7px 10px;
    border: 1px solid rgba(128, 108, 78, 0.24);
    text-align: left;
}

.card-content th {
    background: rgba(180, 83, 9, 0.09);
    font-weight: 700;
}

.card-content hr {
    border: none;
    border-top: 1px solid rgba(128, 108, 78, 0.25);
    margin: 18px auto;
    width: 45%;
}

/* Live Lantern TTS Highlight */
.tts-speaking {
    background: rgba(229, 185, 110, 0.24) !important;
    box-shadow: inset 3px 0 0 #d97706;
    outline: 1px solid rgba(217, 119, 6, 0.35);
}

body.paper-night .tts-speaking {
    background: rgba(229, 185, 110, 0.16) !important;
    box-shadow: inset 3px 0 0 var(--brass);
    outline: 1px solid rgba(229, 185, 110, 0.35);
}

/* Table of Contents Items */
.toc-list {
    list-style: none;
    margin: 14px 0 0 !important;
    padding: 0;
}

.toc-row {
    display: flex;
    align-items: baseline;
    gap: 10px;
    padding: 9px 10px !important;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.16s ease;
    margin-bottom: 4px !important;
}

.toc-row:hover {
    background: rgba(229, 185, 110, 0.16);
}

.toc-num {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--ink-accent, #9a3412);
    min-width: 28px;
}

body.paper-night .toc-num {
    color: var(--book-accent, #e5b96e);
}

.toc-dots {
    flex: 1;
    border-bottom: 1px dotted rgba(128, 108, 78, 0.42);
    margin: 0 4px;
}

.toc-page {
    font-size: 0.8rem;
    opacity: 0.72;
}

/* Last Page (Colophon & Gems) */
.gem-box {
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 10px;
    background: rgba(180, 83, 9, 0.08);
    border-left: 3px solid var(--ink-accent, #9a3412);
    font-size: 0.94rem;
    line-height: 1.55;
}

body.paper-night .gem-box {
    background: rgba(229, 185, 110, 0.08);
    border-left-color: var(--book-accent, #e5b96e);
}

.colophon-seal {
    text-align: center;
    margin: auto 0;
    padding: 20px 10px;
}

.endpage-actions {
    margin-top: 24px;
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* Navigation Controls Around Book */
.book-nav-bar {
    margin-top: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.nav-arrow-btn {
    padding: 10px 20px;
    border-radius: 999px;
    border: 1px solid rgba(229, 185, 110, 0.28);
    background: rgba(10, 19, 34, 0.84);
    color: var(--ivory);
    font-size: 0.86rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.18s ease;
}

.nav-arrow-btn:hover:not(:disabled) {
    border-color: var(--brass);
    background: rgba(229, 185, 110, 0.16);
    transform: translateY(-1px);
}

.nav-arrow-btn:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}

.folio-pill {
    font-family: var(--font-serif);
    font-size: 0.88rem;
    color: var(--ivory-soft);
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(8, 14, 26, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

/* ============================================================
   PDF & IMAGE VIEWERS
   ============================================================ */
.pdf-stage-wrap {
    width: 100%;
    max-width: 1120px;
    height: calc(100vh - 150px);
    min-height: 540px;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(229, 185, 110, 0.28);
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.72);
    background: #0b111c;
}

.pdf-frame {
    width: 100%;
    height: 100%;
    border: none;
    background: #1a2232;
}

.image-stage-wrap {
    width: 100%;
    max-width: 1060px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 18px;
}

.image-plate-card {
    padding: 16px;
    border-radius: 18px;
    background: rgba(8, 14, 26, 0.9);
    border: 1px solid rgba(229, 185, 110, 0.25);
    box-shadow: 0 26px 70px rgba(0, 0, 0, 0.72);
}

.image-plate-card img {
    display: block;
    max-width: 100%;
    max-height: calc(100vh - 240px);
    border-radius: 10px;
    object-fit: contain;
}

/* ============================================================
   FLOATING AUDIOBOOK TTS DOCK
   ============================================================ */
.tts-dock {
    position: fixed;
    bottom: 18px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 40;
    display: none;
    align-items: center;
    gap: 10px;
    padding: 9px 16px;
    border-radius: 999px;
    background: rgba(7, 13, 24, 0.94);
    border: 1px solid rgba(229, 185, 110, 0.34);
    box-shadow: 0 14px 40px rgba(0, 0, 0, 0.65);
    backdrop-filter: blur(14px);
    max-width: 95vw;
    flex-wrap: wrap;
}

.tts-dock.visible {
    display: flex;
}

.tts-btn {
    border: 1px solid rgba(229, 185, 110, 0.26);
    background: rgba(19, 32, 52, 0.85);
    color: var(--ivory);
    border-radius: 999px;
    padding: 6px 12px;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.16s ease;
}

.tts-btn.primary {
    background: var(--brass);
    color: #130e05;
    border-color: #f3d293;
}

.tts-btn:hover {
    border-color: var(--brass);
}

.tts-select {
    background: rgba(12, 22, 38, 0.9);
    border: 1px solid rgba(229, 185, 110, 0.24);
    color: var(--ivory-soft);
    border-radius: 999px;
    padding: 5px 10px;
    font-size: 0.76rem;
    max-width: 170px;
}

.tts-status {
    font-size: 0.75rem;
    color: var(--ivory-muted);
    max-width: 170px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 940px) {
    .book-spread {
        grid-template-columns: 1fr;
    }
    .smart-card {
        min-height: auto;
    }
    body:not(.paper-night) .smart-card.verso,
    body.paper-night .smart-card.verso {
        border-right: none;
        border-bottom: 1px solid rgba(128, 108, 78, 0.2);
    }
    .reader-book-label {
        max-width: 52vw;
    }
}
</style>
</head>
<body>

<!-- NOCTURNAL PIRATE SHIP BACKDROP -->
<div class="night-sky"></div>
<div class="night-stars"></div>
<div class="horizon-moon"></div>
<svg class="horizon-ship" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
    <!-- Calm dark ocean swells -->
    <path d="M0,175 Q180,158 360,174 T720,172 T1080,176 T1440,170 L1440,220 L0,220 Z" fill="#040a14"/>
    <path d="M0,190 Q240,178 480,192 T960,188 T1440,194 L1440,220 L0,220 Z" fill="#02050a"/>
    <!-- Distant Pirate Galleon Silhouette on the starboard horizon -->
    <g transform="translate(1065, 36)" fill="#07111f">
        <!-- Hull & bowsprit -->
        <path d="M22,130 L165,130 L185,112 L148,118 L48,118 L0,104 L22,130 Z"/>
        <polygon points="168,120 220,98 218,103 166,126"/>
        <!-- Masts -->
        <rect x="66" y="18" width="4" height="106"/>
        <rect x="108" y="6" width="4.5" height="118"/>
        <rect x="146" y="28" width="3.5" height="96"/>
        <!-- Full billowed sails -->
        <path d="M44,44 Q68,36 90,46 Q82,76 46,74 Z"/>
        <path d="M40,82 Q68,74 94,84 Q86,108 42,106 Z"/>
        <path d="M84,26 Q112,16 138,28 Q128,62 86,60 Z"/>
        <path d="M82,68 Q112,58 140,70 Q130,104 84,102 Z"/>
        <path d="M132,46 Q150,40 166,48 Q160,76 134,74 Z"/>
        <!-- Pennants -->
        <polygon points="110,6 130,11 110,16"/>
        <!-- Tiny warm cabin lantern glow -->
        <circle cx="38" cy="119" r="3" fill="#e5b96e" opacity="0.85"/>
    </g>
</svg>

<!-- ============================================================
     1. SHELF SANCTUARY VIEW
     ============================================================ -->
<main id="shelfView">
    <header class="sanctuary-header">
        <div class="brand-lockup">
            <div class="brand-crest">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#e5b96e" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="5" r="2"/>
                    <path d="M12 7v14"/>
                    <path d="M5 13c0 5 3.5 8 7 8s7-3 7-8"/>
                    <path d="M3 13h4m10 0h4"/>
                </svg>
            </div>
            <div>
                <h1 class="brand-title">QLibrary</h1>
                <p class="brand-sub">Pirate Ship in the Night • Immersive Books, Folios &amp; Audiobooks</p>
            </div>
        </div>
        <div class="header-actions">
            <button id="shelfAmbientBtn" class="ghost-btn" type="button" onclick="toggleAmbience()">🌊 Night Sea: Off</button>
            <a href="/reader/" class="ghost-btn">📚 iLearn Bridge</a>
            <a href="/" class="ghost-btn">⚓ Gateway</a>
        </div>
    </header>

    <section id="resumeBanner" class="resume-banner hidden">
        <div>
            <div class="resume-kicker">Continue Your Midnight Voyage</div>
            <div id="resumeTitle" class="resume-title">—</div>
            <div id="resumeMeta" class="resume-meta">—</div>
        </div>
        <button id="resumeBtn" class="brass-btn" type="button">Resume Reading →</button>
    </section>

    <section class="filter-dock">
        <div id="formatTabs" class="format-tabs">
            <button class="format-tab active" data-type="all">All Volumes <span class="cnt" id="cnt-all">0</span></button>
            <button class="format-tab" data-type="md">Markdown Books <span class="cnt" id="cnt-md">0</span></button>
            <button class="format-tab" data-type="pdf">PDF Folios <span class="cnt" id="cnt-pdf">0</span></button>
            <button class="format-tab" data-type="epub">EPUB Tomes <span class="cnt" id="cnt-epub">0</span></button>
            <button class="format-tab" data-type="image">Visual Plates <span class="cnt" id="cnt-image">0</span></button>
        </div>
        <div class="search-controls">
            <select id="courseFilter" class="nautical-select" aria-label="Filter by course">
                <option value="all">All Courses</option>
            </select>
            <input id="searchFilter" class="nautical-input" type="search" placeholder="Search title, course, or excerpt..." aria-label="Search volumes">
        </div>
    </section>

    <div class="shelf-status">
        <span id="shelfCountLabel">Loading the ship’s library...</span>
        <span>Books: MD • EPUB • PDF • Images</span>
    </div>

    <section id="booksGrid" class="books-grid"></section>
</main>

<!-- ============================================================
     2. MINIMALIST READER SANCTUARY VIEW
     ============================================================ -->
<section id="readerView" aria-live="polite">
    <header class="reader-topbar">
        <div class="reader-left">
            <button class="tiny-pill-btn" type="button" onclick="closeReader()">← Shelf</button>
            <span id="readerTitle" class="reader-book-label">Volume</span>
            <span id="readerCourse" class="reader-course-badge">Course</span>
        </div>
        <div class="reader-controls">
            <button id="pdfModeToggleBtn" class="tiny-pill-btn" style="display:none" type="button" onclick="togglePdfStoryMode()">📖 Smart Book &amp; TTS</button>
            <button id="tocJumpBtn" class="tiny-pill-btn" style="display:none" type="button" onclick="jumpToLeaf(1)">📑 Contents</button>
            <button id="paperModeBtn" class="tiny-pill-btn" type="button" onclick="togglePaperTheme()">🕯 Parchment</button>
            <button id="readerAmbientBtn" class="tiny-pill-btn" type="button" onclick="toggleAmbience()">🌊 Sea</button>
            <button id="ttsToggleBtn" class="tiny-pill-btn" style="display:none" type="button" onclick="toggleTtsDock()">🔊 Listen</button>
        </div>
    </header>

    <div id="readingStage" class="reading-stage"></div>
</section>

<!-- ============================================================
     3. FLOATING AUDIOBOOK TTS BAR
     ============================================================ -->
<aside id="ttsDock" class="tts-dock" aria-label="Audiobook Narrator">
    <button id="ttsPlayBtn" class="tts-btn primary" type="button" onclick="ttsPlayPause()">▶ Play</button>
    <button class="tts-btn" type="button" onclick="ttsPrev()">⏮</button>
    <button class="tts-btn" type="button" onclick="ttsNext()">⏭</button>
    <button class="tts-btn" type="button" onclick="ttsStop()">⏹</button>
    <select id="ttsRate" class="tts-select" aria-label="Reading speed" onchange="ttsChangeRate()">
        <option value="0.85">0.85x Calm</option>
        <option value="1" selected>1.0x Normal</option>
        <option value="1.15">1.15x Brisk</option>
        <option value="1.3">1.3x Fast</option>
        <option value="1.5">1.5x Swift</option>
    </select>
    <select id="ttsVoice" class="tts-select" aria-label="Narrator voice"></select>
    <label style="display:inline-flex;align-items:center;gap:4px;font-size:0.75rem;color:var(--ivory-soft);cursor:pointer;">
        <input id="ttsAutoTurn" type="checkbox" checked> Auto-Turn
    </label>
    <span id="ttsStatus" class="tts-status">Click any paragraph or Play</span>
</aside>

<script>
// ============================================================
// DETERMINISTIC BOOK CLOTH & TINTED PARCHMENT PALETTES
// ============================================================
const BOOK_PALETTES = [
    {
        name: 'Crimson Corsair',
        spineDark: '#581217', spineMain: '#881b22', cloth1: '#6e161d', cloth2: '#1b090d',
        accent: '#fca5a5', inkAccent: '#881b22', badgeSoft: 'rgba(136, 27, 34, 0.12)',
        pageBg: '#f8f2e6', pageBgAlt: '#fcf8ef', pageGutter: '#e3d6c1'
    },
    {
        name: 'Deep Indigo Chart',
        spineDark: '#1b1946', spineMain: '#2e2a72', cloth1: '#262463', cloth2: '#0b0e1e',
        accent: '#93c5fd', inkAccent: '#1e3a8a', badgeSoft: 'rgba(30, 58, 138, 0.11)',
        pageBg: '#f1f5fa', pageBgAlt: '#f7fafe', pageGutter: '#d7e0ec'
    },
    {
        name: 'Emerald Kraken',
        spineDark: '#063b2d', spineMain: '#0b6049', cloth1: '#094e3b', cloth2: '#051914',
        accent: '#6ee7b7', inkAccent: '#065f46', badgeSoft: 'rgba(6, 95, 70, 0.11)',
        pageBg: '#eff6f1', pageBgAlt: '#f6faf7', pageGutter: '#d4e2d9'
    },
    {
        name: 'Brass Compass',
        spineDark: '#5c2b0d', spineMain: '#964715', cloth1: '#753711', cloth2: '#1a0f08',
        accent: '#fcd34d', inkAccent: '#92400e', badgeSoft: 'rgba(146, 64, 14, 0.11)',
        pageBg: '#fbf5e7', pageBgAlt: '#fefaf0', pageGutter: '#e8dbc0'
    },
    {
        name: 'Amethyst Leviathan',
        spineDark: '#3b156e', spineMain: '#5b21b6', cloth1: '#491c8e', cloth2: '#130922',
        accent: '#d8b4fe', inkAccent: '#5b21b6', badgeSoft: 'rgba(91, 33, 182, 0.11)',
        pageBg: '#f5f1fa', pageBgAlt: '#faf8fe', pageGutter: '#ded4ec'
    },
    {
        name: 'Teal Meridian',
        spineDark: '#11413e', spineMain: '#0f766e', cloth1: '#12544f', cloth2: '#061918',
        accent: '#5eead4', inkAccent: '#115e59', badgeSoft: 'rgba(17, 94, 89, 0.11)',
        pageBg: '#eff7f6', pageBgAlt: '#f6fbfa', pageGutter: '#d4e4e2'
    }
];

function paletteForVolume(key) {
    let h = 2166136261;
    const str = String(key || 'qlibrary');
    for (let i = 0; i < str.length; i++) {
        h ^= str.charCodeAt(i);
        h = Math.imul(h, 16777619);
    }
    return BOOK_PALETTES[Math.abs(h) % BOOK_PALETTES.length];
}

// ============================================================
// APPLICATION STATE
// ============================================================
const state = {
    volumes: [],
    filtered: [],
    courses: [],
    counts: {},
    resumeBook: null,
    filterType: 'all',
    filterCourse: 'all',
    searchQuery: '',
    currentVol: null,
    bookData: null,
    leaves: [],
    leafIndex: 0,
    pdfMode: 'embed', // 'embed' | 'story'
    paperTheme: localStorage.getItem('qlib_paper') || 'parchment',
    tts: {
        visible: false,
        playing: false,
        sessionId: 0,
        utterances: [],
        idx: 0,
        rate: parseFloat(localStorage.getItem('qlib_rate') || '1') || 1,
        voices: [],
        voiceName: localStorage.getItem('qlib_voice') || ''
    },
    ambient: {
        on: false,
        ctx: null,
        gain: null
    }
};

// ============================================================
// SAFE ESCAPING & INLINE MARKDOWN FORMATTER
// ============================================================
function esc(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function renderInlineMd(text) {
    let html = esc(text);
    // Task list checkboxes
    html = html.replace(/^\[(x|X)\]\s+/g, '<span style="color:var(--ink-accent,#b45309);font-weight:700;">☑</span> ');
    html = html.replace(/^\[ \]\s+/g, '<span style="opacity:0.65;">☐</span> ');
    // Inline code first
    html = html.replace(/`([^`]+)`/g, '<code>$1</code>');
    // Links [label](url)
    html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
    // Bold **text** or __text__
    html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    html = html.replace(/__([^_]+)__/g, '<strong>$1</strong>');
    // Italic *text* or _text_
    html = html.replace(/(^|[^\*])\*([^*\n]+)\*/g, '$1<em>$2</em>');
    html = html.replace(/(^|[^\w])_([^_\n]+)_/g, '$1<em>$2</em>');
    return html;
}

function plainTextOfMd(text) {
    return String(text || '')
        .replace(/```[\s\S]*?```/g, ' Code block. ')
        .replace(/`([^`]+)`/g, '$1')
        .replace(/!\[([^\]]*)\]\([^)]+\)/g, '$1')
        .replace(/\[([^\]]+)\]\([^)]+\)/g, '$1')
        .replace(/[*_~#>|]/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

// ============================================================
// SMART MARKDOWN TO 4-PART BOOK PARSER
// ============================================================
function tokenizeMarkdown(rawMd, bookTitle) {
    let text = String(rawMd || '').replace(/\r\n?/g, '\n').trim();
    // Strip YAML frontmatter
    if (text.startsWith('---\n')) {
        const endFm = text.indexOf('\n---\n', 4);
        if (endFm !== -1 && endFm < 1200) {
            text = text.slice(endFm + 5).trim();
        }
    }
    // Convert serialized Zwanane task checklist:[{...}] blocks into Markdown checkboxes
    text = text.replace(/^checklist:\s*(\[[\s\S]*?\])\s*$/gm, (_, jsonArr) => {
        try {
            const arr = JSON.parse(jsonArr);
            if (Array.isArray(arr)) {
                return arr.map(it => `- [${it && it.is_done ? 'x' : ' '}] ${String(it?.title || '').trim()}`).join('\n');
            }
        } catch (_) {}
        return _;
    });

    const lines = text.split('\n');
    const blocks = [];
    let i = 0;

    // Skip single leading H1 if it duplicates title
    while (i < lines.length && lines[i].trim() === '') i++;
    if (i < lines.length && /^#\s+/.test(lines[i])) {
        const hText = lines[i].replace(/^#\s+/, '').trim();
        if (hText.toLowerCase() === String(bookTitle || '').toLowerCase() || blocks.length === 0 && hText.length < 90) {
            // Keep as opening epigraph heading only if distinct
            if (hText.toLowerCase() === String(bookTitle || '').toLowerCase()) {
                i++;
            }
        }
    }

    while (i < lines.length) {
        const line = lines[i];
        const trimmed = line.trim();

        if (!trimmed) {
            i++;
            continue;
        }

        // Fenced code block
        if (/^```/.test(trimmed)) {
            const lang = trimmed.slice(3).trim();
            i++;
            const codeLines = [];
            while (i < lines.length && !/^```/.test(lines[i].trim())) {
                codeLines.push(lines[i]);
                i++;
            }
            if (i < lines.length) i++;
            blocks.push({ type: 'code', lang, text: codeLines.join('\n') });
            continue;
        }

        // Thematic break
        if (/^(\*{3,}|-{3,}|_{3,})$/.test(trimmed)) {
            blocks.push({ type: 'hr' });
            i++;
            continue;
        }

        // Heading (# to ####)
        const hMatch = trimmed.match(/^(#{1,4})\s+(.+)$/);
        if (hMatch) {
            blocks.push({
                type: 'heading',
                level: Math.min(3, hMatch[1].length),
                text: hMatch[2].replace(/\s+#+$/, '').trim()
            });
            i++;
            continue;
        }

        // Markdown table
        if (trimmed.includes('|') && i + 1 < lines.length && /^\s*\|?\s*[-:| ]+\s*\|?\s*$/.test(lines[i + 1])) {
            const rows = [];
            while (i < lines.length && lines[i].includes('|') && lines[i].trim() !== '') {
                const rawRow = lines[i].trim().replace(/^\||\|$/g, '');
                rows.push(rawRow.split('|').map(c => c.trim()));
                i++;
            }
            if (rows.length >= 2) {
                blocks.push({ type: 'table', header: rows[0], rows: rows.slice(2) });
            }
            continue;
        }

        // Blockquote
        if (/^>\s?/.test(trimmed)) {
            const qLines = [];
            while (i < lines.length && /^>\s?/.test(lines[i].trim())) {
                qLines.push(lines[i].trim().replace(/^>\s?/, ''));
                i++;
            }
            blocks.push({ type: 'quote', text: qLines.join(' ') });
            continue;
        }

        // Bullet or numbered list
        if (/^([-*+]\s+|\d+[.)]\s+)/.test(trimmed)) {
            const ordered = /^\d+[.)]\s+/.test(trimmed);
            const items = [];
            while (i < lines.length && /^(\s*)([-*+]\s+|\d+[.)]\s+)/.test(lines[i])) {
                items.push(lines[i].trim().replace(/^([-*+]\s+|\d+[.)]\s+)/, '').trim());
                i++;
            }
            blocks.push({ type: 'list', ordered, items });
            continue;
        }

        // Paragraph (also splits overly huge single-line paragraphs for comfortable book pacing)
        const pLines = [trimmed];
        i++;
        while (i < lines.length) {
            const nxt = lines[i].trim();
            if (!nxt || /^(#{1,4}\s+|```|>|[-*+]\s+|\d+[.)]\s+|(\*{3,}|-{3,}|_{3,})$)/.test(nxt)) break;
            if (nxt.includes('|') && i + 1 < lines.length && /---/.test(lines[i + 1])) break;
            pLines.push(nxt);
            i++;
        }
        const fullPara = pLines.join(' ');
        if (fullPara.length > 620) {
            const sentences = fullPara.match(/[^.!?]+[.!?]+(\s|$)|[^.!?]+$/g) || [fullPara];
            let chunk = '';
            for (const s of sentences) {
                if ((chunk + ' ' + s).length > 360 && chunk.trim()) {
                    blocks.push({ type: 'paragraph', text: chunk.trim() });
                    chunk = s;
                } else {
                    chunk += (chunk ? ' ' : '') + s;
                }
            }
            if (chunk.trim()) blocks.push({ type: 'paragraph', text: chunk.trim() });
        } else {
            blocks.push({ type: 'paragraph', text: fullPara });
        }
    }

    if (blocks.length === 0) {
        blocks.push({ type: 'paragraph', text: 'This volume contains no readable prose yet.' });
    }
    return blocks;
}

function estimateBlockWeight(block) {
    switch (block.type) {
        case 'heading': return block.level <= 2 ? 75 : 52;
        case 'paragraph': return 40 + Math.ceil(block.text.length * 0.45);
        case 'quote': return 55 + Math.ceil(block.text.length * 0.48);
        case 'list': return 36 + block.items.reduce((s, it) => s + 28 + Math.ceil(it.length * 0.35), 0);
        case 'code': return 65 + Math.min(240, block.text.split('\n').length * 24);
        case 'table': return 70 + Math.min(240, block.rows.length * 30);
        case 'hr': return 26;
        default: return 45;
    }
}

function buildSmartBookLeaves(bookPayload) {
    const blocks = tokenizeMarkdown(bookPayload.content, bookPayload.title);
    const MAX_CARD_WEIGHT = 430;

    // 1. Group blocks into natural Chapters (start fresh chapter on major headings, or synthesize parts if unheaded)
    const hasMajorHeadings = blocks.some(b => b.type === 'heading' && b.level <= 2);
    const chapters = [];
    let curChapter = { title: bookPayload.title || 'Opening Passage', blocks: [] };

    if (hasMajorHeadings) {
        for (const b of blocks) {
            if (b.type === 'heading' && b.level <= 2) {
                if (curChapter.blocks.length > 0) {
                    chapters.push(curChapter);
                }
                curChapter = { title: plainTextOfMd(b.text) || 'Untitled Chapter', blocks: [b] };
            } else {
                curChapter.blocks.push(b);
            }
        }
        if (curChapter.blocks.length > 0) chapters.push(curChapter);
    } else {
        // Auto-segment plain notes/PDF text into calm readable Sections
        let weightAcc = 0;
        let secNum = 1;
        curChapter = { title: 'Part I • Opening', blocks: [] };
        for (const b of blocks) {
            const w = estimateBlockWeight(b);
            if (weightAcc > 780 && curChapter.blocks.length >= 2) {
                chapters.push(curChapter);
                secNum++;
                curChapter = { title: `Part ${toRoman(secNum)} • Continuation`, blocks: [] };
                weightAcc = 0;
            }
            curChapter.blocks.push(b);
            weightAcc += w;
        }
        if (curChapter.blocks.length > 0) chapters.push(curChapter);
    }

    // 2. Paginate Chapters into balanced Smart Cards while tracking TOC start cards
    const cards = [];
    const tocEntries = [];

    chapters.forEach((chap, cIdx) => {
        const chapStartCardIdx = cards.length;
        let cardBlocks = [];
        let cardWeight = 0;
        let isFirstInChap = true;

        const flushCard = () => {
            if (cardBlocks.length === 0) return;
            cards.push({
                chapterNum: cIdx + 1,
                chapterTitle: chap.title,
                isChapterStart: isFirstInChap,
                blocks: cardBlocks
            });
            isFirstInChap = false;
            cardBlocks = [];
            cardWeight = 0;
        };

        for (const b of chap.blocks) {
            const w = estimateBlockWeight(b);
            if (cardBlocks.length > 0 && cardWeight + w > MAX_CARD_WEIGHT) {
                flushCard();
            }
            cardBlocks.push(b);
            cardWeight += w;
        }
        flushCard();

        tocEntries.push({
            num: toRoman(cIdx + 1),
            title: chap.title,
            cardIndex: chapStartCardIdx,
            pageNumber: chapStartCardIdx + 1
        });
    });

    // 3. Extract Study Gems / Takeaways for the Last Page
    const gems = [];
    const boldRegex = /\*\*([^*]{10,120})\*\*/g;
    let m;
    while ((m = boldRegex.exec(bookPayload.content || '')) !== null && gems.length < 4) {
        const candidate = plainTextOfMd(m[1]);
        if (candidate && !gems.includes(candidate)) gems.push(candidate);
    }
    for (const ch of chapters) {
        if (gems.length >= 6) break;
        const firstPara = ch.blocks.find(b => b.type === 'paragraph' && b.text.length > 35);
        if (firstPara) {
            const snippet = plainTextOfMd(firstPara.text).slice(0, 140).trim();
            if (snippet && !gems.some(g => g.startsWith(snippet.slice(0, 30)))) {
                gems.push(ch.title + ': ' + snippet + (firstPara.text.length > 140 ? '...' : ''));
            }
        }
    }
    if (gems.length === 0) {
        gems.push(`${chapters.length} structured reading section(s) totaling ${bookPayload.word_count || 0} words.`);
    }

    // 4. Assemble Final Leaves: [Cover, TOC, Spread_1..Spread_k, LastPage]
    const leaves = [];

    // Leaf 0: Front Cover
    leaves.push({
        kind: 'cover',
        label: 'Cover Page',
        title: bookPayload.title,
        author: bookPayload.author || '',
        course: bookPayload.course,
        extension: bookPayload.extension,
        wordCount: bookPayload.word_count || 0,
        readMinutes: bookPayload.read_minutes || 1,
        chapterCount: chapters.length,
        pageCount: cards.length
    });

    // Leaf 1: Table of Contents (spread indices adjusted after inserting Cover + TOC = 2 leaves)
    tocEntries.forEach(entry => {
        entry.leafIndex = 2 + Math.floor(entry.cardIndex / 2);
    });
    leaves.push({
        kind: 'toc',
        label: 'Table of Contents',
        entries: tocEntries,
        wordCount: bookPayload.word_count || 0,
        readMinutes: bookPayload.read_minutes || 1
    });

    // Leaves 2..N-1: Pairs of Smart Cards (Verso + Recto)
    for (let c = 0; c < cards.length; c += 2) {
        leaves.push({
            kind: 'spread',
            label: `Pages ${c + 1}${cards[c + 1] ? '–' + (c + 2) : ''}`,
            left: cards[c],
            right: cards[c + 1] || null,
            leftPageNum: c + 1,
            rightPageNum: cards[c + 1] ? c + 2 : null
        });
    }

    // Final Leaf: The Last Page (Colophon + Key Gems)
    leaves.push({
        kind: 'colophon',
        label: 'The Last Page',
        gems,
        wordCount: bookPayload.word_count || 0,
        readMinutes: bookPayload.read_minutes || 1,
        chapterCount: chapters.length,
        pageCount: cards.length
    });

    return leaves;
}

function toRoman(num) {
    const map = [[100,'C'],[90,'XC'],[50,'L'],[40,'XL'],[10,'X'],[9,'IX'],[5,'V'],[4,'IV'],[1,'I']];
    let n = Math.max(1, Math.min(399, num));
    let out = '';
    for (const [val, sym] of map) {
        while (n >= val) { out += sym; n -= val; }
    }
    return out;
}

// ============================================================
// CATALOG LOADING & SHELF RENDERING
// ============================================================
async function loadCatalog() {
    const res = await fetch('/qlibrary/api.php?action=catalog');
    const data = await res.json();
    if (!data.ok) {
        document.getElementById('shelfCountLabel').textContent = 'Failed to load library catalog.';
        return;
    }

    state.volumes = data.volumes || [];
    state.courses = data.courses || [];
    state.counts = data.counts || {};
    state.resumeBook = data.resume_book || null;

    ['all', 'md', 'pdf', 'epub', 'image'].forEach(k => {
        const el = document.getElementById('cnt-' + k);
        if (el) el.textContent = state.counts[k] ?? 0;
    });

    const courseSel = document.getElementById('courseFilter');
    courseSel.innerHTML = '<option value="all">All Courses (' + state.volumes.length + ')</option>';
    state.courses.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.key;
        opt.textContent = `${c.name} (${c.count})`;
        courseSel.appendChild(opt);
    });

    renderResumeBanner();
    applyFilters();
}

function renderResumeBanner() {
    const banner = document.getElementById('resumeBanner');
    const rb = state.resumeBook;
    if (!rb) {
        banner.classList.add('hidden');
        return;
    }
    const vol = state.volumes.find(v => v.id === rb.book_id);
    if (!vol) {
        banner.classList.add('hidden');
        return;
    }
    document.getElementById('resumeTitle').textContent = vol.title;
    document.getElementById('resumeMeta').textContent =
        `${vol.course} • ${vol.extension.toUpperCase()} • ${Math.round(rb.percent || 0)}% read`;
    document.getElementById('resumeBtn').onclick = () => openVolume(vol.id, rb.spread_index || 0);
    banner.classList.remove('hidden');
}

function applyFilters() {
    const q = state.searchQuery.trim().toLowerCase();
    state.filtered = state.volumes.filter(v => {
        if (state.filterType !== 'all' && v.book_type !== state.filterType) return false;
        if (state.filterCourse !== 'all' && v.course_key !== state.filterCourse) return false;
        if (q) {
            const hay = `${v.title} ${v.course} ${v.snippet || ''} ${v.extension}`.toLowerCase();
            if (!hay.includes(q)) return false;
        }
        return true;
    });
    renderBooksGrid();
}

function formatBytes(bytes) {
    const b = Number(bytes || 0);
    if (b < 1024) return b + ' B';
    if (b < 1048576) return Math.round(b / 1024) + ' KB';
    return (b / 1048576).toFixed(1) + ' MB';
}

function renderBooksGrid() {
    const grid = document.getElementById('booksGrid');
    const label = document.getElementById('shelfCountLabel');
    label.textContent = `Showing ${state.filtered.length} of ${state.volumes.length} volumes aboard the QLibrary fleet`;

    if (state.filtered.length === 0) {
        grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:64px 20px;color:var(--ivory-muted);font-family:var(--font-serif);">No matching books or plates on this shelf.</div>`;
        return;
    }

    const limit = state.filtered.slice(0, 180);
    grid.innerHTML = limit.map(v => {
        const pal = paletteForVolume(v.course_key + '|' + v.title);
        const pct = v.progress ? Math.round(v.progress.percent || 0) : 0;
        const typeLabel = v.book_type === 'md' ? 'BOOK • MD'
            : v.book_type === 'epub' ? 'EPUB TOME'
            : v.book_type === 'pdf' ? 'PDF FOLIO'
            : 'VISUAL PLATE';

        const previewHtml = v.book_type === 'image'
            ? `<img class="book-tile-thumb" loading="lazy" src="/qlibrary/api.php?action=serve&id=${encodeURIComponent(v.id)}" alt="${esc(v.title)}">`
            : `<p class="book-tile-snippet">${esc(v.snippet || 'Open this volume in the reading sanctuary.')}</p>`;

        const progressHtml = pct > 0
            ? `<div class="tile-progress-bar"><div class="tile-progress-fill" style="width:${pct}%"></div></div>`
            : '';

        return `
        <article class="book-tile" style="--spine-dark:${pal.spineDark};--spine-main:${pal.spineMain};--cloth-top:${pal.cloth1}88;--accent-color:${pal.accent};" onclick="openVolume('${esc(v.id)}')">
            <div class="book-tile-cover">
                <div class="book-tile-top">
                    <span class="format-pill">${typeLabel}</span>
                    <span class="course-chip" title="${esc(v.course)}">${esc(v.course)}</span>
                </div>
                <h2 class="book-tile-title">${esc(v.title)}</h2>
            </div>
            <div class="book-tile-body">
                ${previewHtml}
                <div class="book-tile-footer">
                    <span>${esc(v.source_label || v.source)}</span>
                    <span>${pct > 0 ? pct + '% read' : formatBytes(v.size)}</span>
                </div>
            </div>
            ${progressHtml}
        </article>`;
    }).join('');
}

// ============================================================
// OPENING VOLUMES & READER ROUTING
// ============================================================
async function openVolume(id, requestedSpread = null) {
    const vol = state.volumes.find(v => v.id === id);
    if (!vol) return;

    ttsStop();
    state.currentVol = vol;
    state.bookData = null;
    state.leaves = [];
    state.leafIndex = 0;
    state.pdfMode = 'embed';

    applyVolumeTheme(vol);
    document.body.classList.add('is-reading');
    document.getElementById('readerTitle').textContent = vol.title;
    document.getElementById('readerCourse').textContent = vol.course;
    syncPaperThemeUi();

    const pdfToggle = document.getElementById('pdfModeToggleBtn');
    const tocBtn = document.getElementById('tocJumpBtn');
    const ttsBtn = document.getElementById('ttsToggleBtn');

    if (vol.book_type === 'image') {
        pdfToggle.style.display = 'none';
        tocBtn.style.display = 'none';
        ttsBtn.style.display = 'none';
        hideTtsDock();
        renderImageStage(vol);
        saveProgress(vol, 0, 1, true);
        return;
    }

    if (vol.book_type === 'pdf') {
        pdfToggle.style.display = 'inline-flex';
        pdfToggle.textContent = '📖 Smart Book & TTS';
        tocBtn.style.display = 'none';
        ttsBtn.style.display = 'inline-flex';
        renderPdfEmbedStage(vol);
        saveProgress(vol, 0, 1, false);
        return;
    }

    // MD or EPUB book
    pdfToggle.style.display = 'none';
    tocBtn.style.display = 'inline-flex';
    ttsBtn.style.display = 'inline-flex';

    showStageLoader(`Unfolding "${vol.title}"...`);
    try {
        const res = await fetch('/qlibrary/api.php?action=read_book&id=' + encodeURIComponent(vol.id));
        const data = await res.json();
        if (!data.ok) {
            showStageError(data.error || 'Could not load this volume.');
            return;
        }
        state.bookData = data;
        state.leaves = buildSmartBookLeaves(data);
        const startLeaf = requestedSpread !== null
            ? requestedSpread
            : (vol.progress && vol.progress.spread_index ? Number(vol.progress.spread_index) : 0);
        state.leafIndex = Math.max(0, Math.min(state.leaves.length - 1, startLeaf));
        renderCurrentBookLeaf();
    } catch (err) {
        showStageError('Failed to open book: ' + err.message);
    }
}

function applyVolumeTheme(vol) {
    const pal = paletteForVolume(vol.course_key + '|' + vol.title);
    const root = document.documentElement.style;
    root.setProperty('--book-cloth-1', pal.cloth1);
    root.setProperty('--book-cloth-2', pal.cloth2);
    root.setProperty('--book-accent', pal.accent);
    root.setProperty('--ink-accent', pal.inkAccent);
    root.setProperty('--badge-soft', pal.badgeSoft);
    root.setProperty('--page-bg', pal.pageBg);
    root.setProperty('--page-bg-alt', pal.pageBgAlt);
    root.setProperty('--page-gutter', pal.pageGutter);
}

function closeReader() {
    ttsStop();
    hideTtsDock();
    document.body.classList.remove('is-reading');
    state.currentVol = null;
    loadCatalog(); // refresh progress bars & resume banner quietly
}

function showStageLoader(msg) {
    document.getElementById('readingStage').innerHTML = `
        <div class="stage-loader">
            <div class="lantern-spinner"></div>
            <p>${esc(msg)}</p>
        </div>`;
}

function showStageError(msg) {
    document.getElementById('readingStage').innerHTML = `
        <div class="stage-loader">
            <p style="color:#fca5a5;">${esc(msg)}</p>
            <div style="margin-top:16px;"><button class="brass-btn" type="button" onclick="closeReader()">Return to Shelf</button></div>
        </div>`;
}

// ============================================================
// RENDERING BOOK LEAVES (COVER, TOC, 2-CARD SPREAD, LAST PAGE)
// ============================================================
function renderCurrentBookLeaf() {
    const stage = document.getElementById('readingStage');
    const leaf = state.leaves[state.leafIndex];
    if (!leaf) return;

    let innerHtml = '';
    if (leaf.kind === 'cover') {
        innerHtml = renderCoverLeaf(leaf);
    } else if (leaf.kind === 'toc') {
        innerHtml = renderTocSpread(leaf);
    } else if (leaf.kind === 'spread') {
        innerHtml = renderContentSpread(leaf);
    } else if (leaf.kind === 'colophon') {
        innerHtml = renderColophonSpread(leaf);
    }

    const isLast = state.leafIndex >= state.leaves.length - 1;
    const isFirst = state.leafIndex <= 0;
    const pct = Math.round(((state.leafIndex + 1) / state.leaves.length) * 100);

    stage.innerHTML = `
        <div class="book-shell">
            ${innerHtml}
            <nav class="book-nav-bar" aria-label="Book navigation">
                <button class="nav-arrow-btn" type="button" ${isFirst ? 'disabled' : ''} onclick="turnLeaf(-1)">← Previous</button>
                <span class="folio-pill">${esc(leaf.label)} • ${state.leafIndex + 1} / ${state.leaves.length} (${pct}%)</span>
                <button class="nav-arrow-btn" type="button" ${isLast ? 'disabled' : ''} onclick="turnLeaf(1)">Next →</button>
            </nav>
        </div>`;

    bindParagraphTtsClicks();
    if (state.currentVol) {
        saveProgress(state.currentVol, state.leafIndex, state.leaves.length, isLast);
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderCoverLeaf(leaf) {
    const startTarget = state.leaves.length > 2 ? 1 : 0;
    return `
    <article class="cover-leaf">
        <div class="cover-frame"></div>
        <div class="cover-top-row">
            <span class="cover-course">${esc(leaf.course)}</span>
            <span class="format-pill">${esc((leaf.extension || 'MD').toUpperCase())} EDITION</span>
        </div>

        <div class="cover-title-block">
            <div class="cover-emblem">
                <svg width="78" height="78" viewBox="0 0 64 64" fill="none" stroke="var(--book-accent, #e5b96e)" stroke-width="1.5">
                    <circle cx="32" cy="32" r="24" stroke-opacity="0.45"/>
                    <circle cx="32" cy="32" r="16" stroke-dasharray="3 3" stroke-opacity="0.6"/>
                    <polygon points="32,8 37,27 56,32 37,37 32,56 27,37 8,32 27,27" fill="var(--book-accent, #e5b96e)" fill-opacity="0.16"/>
                    <circle cx="32" cy="32" r="3" fill="var(--book-accent, #e5b96e)"/>
                </svg>
            </div>
            <h1 class="cover-book-title">${esc(leaf.title)}</h1>
            <div class="cover-rule"></div>
            <p class="cover-stats">
                ${leaf.author ? esc(leaf.author) + ' • ' : ''}
                ${leaf.chapterCount} Chapter${leaf.chapterCount === 1 ? '' : 's'} •
                ${leaf.pageCount} Page${leaf.pageCount === 1 ? '' : 's'} •
                ~${leaf.readMinutes} min voyage
            </p>
        </div>

        <div class="cover-actions">
            <button class="brass-btn" type="button" onclick="jumpToLeaf(${startTarget})">Open Book →</button>
            <button class="ghost-btn" type="button" onclick="startCoverAudiobook()">🔊 Listen From Start</button>
        </div>
    </article>`;
}

function renderTocSpread(leaf) {
    const entries = leaf.entries || [];
    const splitAt = Math.ceil(entries.length / 2);
    const leftEntries = entries.slice(0, Math.max(1, splitAt));
    const rightEntries = entries.slice(Math.max(1, splitAt));

    const renderEntryList = (items) => `<ul class="toc-list">` + items.map(e => `
        <li class="toc-row" onclick="jumpToLeaf(${e.leafIndex})">
            <span class="toc-num">${esc(e.num)}</span>
            <span>${esc(e.title)}</span>
            <span class="toc-dots"></span>
            <span class="toc-page">p. ${e.pageNumber}</span>
        </li>`).join('') + `</ul>`;

    const rightHtml = rightEntries.length > 0
        ? `<h2>Chapters (Continued)</h2>${renderEntryList(rightEntries)}`
        : `<div class="colophon-seal">
                <span class="chapter-badge">Reading Chart</span>
                <h2>Before You Set Sail</h2>
                <p style="margin-top:12px;opacity:0.85;">This volume spans <strong>${leaf.wordCount.toLocaleString()} words</strong> (~${leaf.readMinutes} minutes).</p>
                <p style="margin-top:10px;opacity:0.8;">Click any chapter on the facing page to leap straight to it, or click any paragraph inside the book to summon the audiobook narrator.</p>
                <div style="margin-top:24px;">
                    <button class="brass-btn" type="button" onclick="turnLeaf(1)">Begin Chapter I →</button>
                </div>
           </div>`;

    return `
    <div class="book-spread">
        <section class="smart-card verso">
            <div>
                <div class="card-running-head">
                    <span>Table of Contents</span>
                    <span>${esc(state.currentVol?.course || '')}</span>
                </div>
                <div class="card-content">
                    <span class="chapter-badge">Contents</span>
                    <h2>Voyage Index</h2>
                    ${renderEntryList(leftEntries)}
                </div>
            </div>
            <div class="card-folio"><span>Index Folio</span><span>i</span></div>
        </section>

        <section class="smart-card recto">
            <div>
                <div class="card-running-head">
                    <span>${esc(state.currentVol?.title || '')}</span>
                    <span>Overview</span>
                </div>
                <div class="card-content">${rightHtml}</div>
            </div>
            <div class="card-folio"><span>Index Folio</span><span>ii</span></div>
        </section>
    </div>`;
}

function renderCardBlocksHtml(card, ttsOffsetStart) {
    let idx = ttsOffsetStart;
    let dropCapUsed = false;

    const blocksHtml = card.blocks.map(b => {
        if (b.type === 'heading') {
            const tag = b.level <= 2 ? 'h2' : 'h3';
            const myIdx = idx++;
            return `<${tag} class="tts-block" data-tts-idx="${myIdx}">${renderInlineMd(b.text)}</${tag}>`;
        }
        if (b.type === 'paragraph') {
            const myIdx = idx++;
            const useDrop = card.isChapterStart && !dropCapUsed && plainTextOfMd(b.text).length > 36;
            if (useDrop) dropCapUsed = true;
            return `<p class="tts-block ${useDrop ? 'dropcap' : ''}" data-tts-idx="${myIdx}">${renderInlineMd(b.text)}</p>`;
        }
        if (b.type === 'quote') {
            const myIdx = idx++;
            return `<blockquote class="tts-block" data-tts-idx="${myIdx}">${renderInlineMd(b.text)}</blockquote>`;
        }
        if (b.type === 'list') {
            const tag = b.ordered ? 'ol' : 'ul';
            const lis = b.items.map(it => {
                const myIdx = idx++;
                return `<li class="tts-block" data-tts-idx="${myIdx}">${renderInlineMd(it)}</li>`;
            }).join('');
            return `<${tag}>${lis}</${tag}>`;
        }
        if (b.type === 'code') {
            return `<pre><code>${esc(b.text)}</code></pre>`;
        }
        if (b.type === 'table') {
            const ths = b.header.map(h => `<th>${renderInlineMd(h)}</th>`).join('');
            const trs = b.rows.map(r => `<tr>${r.map(c => `<td>${renderInlineMd(c)}</td>`).join('')}</tr>`).join('');
            return `<table><thead><tr>${ths}</tr></thead><tbody>${trs}</tbody></table>`;
        }
        if (b.type === 'hr') {
            return '<hr>';
        }
        return '';
    }).join('');

    return { html: blocksHtml, nextIdx: idx };
}

function renderContentSpread(leaf) {
    const leftRendered = renderCardBlocksHtml(leaf.left, 0);
    let rightHtml = '';
    if (leaf.right) {
        const rightRendered = renderCardBlocksHtml(leaf.right, leftRendered.nextIdx);
        rightHtml = `
            <div>
                <div class="card-running-head">
                    <span>${esc(leaf.right.chapterTitle)}</span>
                    <span>Ch. ${leaf.right.chapterNum}</span>
                </div>
                <div class="card-content">
                    ${leaf.right.isChapterStart ? `<span class="chapter-badge">Chapter ${toRoman(leaf.right.chapterNum)}</span>` : ''}
                    ${rightRendered.html}
                </div>
            </div>
            <div class="card-folio"><span>${esc(state.currentVol?.title || '')}</span><span>${leaf.rightPageNum}</span></div>`;
    } else {
        rightHtml = `
            <div>
                <div class="card-running-head">
                    <span>Harbor Pause</span>
                    <span>Rest</span>
                </div>
                <div class="card-content colophon-seal">
                    <p style="font-style:italic;opacity:0.78;">Calm waters ahead — turn the page for The Last Page &amp; key takeaways.</p>
                    <div style="margin-top:20px;"><button class="brass-btn" type="button" onclick="turnLeaf(1)">Turn to Last Page →</button></div>
                </div>
            </div>
            <div class="card-folio"><span>Endpiece</span><span>—</span></div>`;
    }

    return `
    <div class="book-spread">
        <section class="smart-card verso">
            <div>
                <div class="card-running-head">
                    <span>${esc(state.currentVol?.title || '')}</span>
                    <span>Ch. ${leaf.left.chapterNum}</span>
                </div>
                <div class="card-content">
                    ${leaf.left.isChapterStart ? `<span class="chapter-badge">Chapter ${toRoman(leaf.left.chapterNum)}</span>` : ''}
                    ${leftRendered.html}
                </div>
            </div>
            <div class="card-folio"><span>${leaf.leftPageNum}</span><span>${esc(leaf.left.chapterTitle)}</span></div>
        </section>

        <section class="smart-card recto">
            ${rightHtml}
        </section>
    </div>`;
}

function renderColophonSpread(leaf) {
    const nextVol = findNextReadableVolume();
    const gemsHtml = (leaf.gems || []).map(g => `<div class="gem-box">${esc(g)}</div>`).join('');

    return `
    <div class="book-spread">
        <section class="smart-card verso">
            <div>
                <div class="card-running-head">
                    <span>Captain’s Log</span>
                    <span>Key Takeaways</span>
                </div>
                <div class="card-content">
                    <span class="chapter-badge">Last Page Gems</span>
                    <h2>Anchored Notes</h2>
                    <div style="margin-top:14px;">${gemsHtml}</div>
                </div>
            </div>
            <div class="card-folio"><span>Takeaways</span><span>End</span></div>
        </section>

        <section class="smart-card recto">
            <div>
                <div class="card-running-head">
                    <span>Finis</span>
                    <span>${esc(state.currentVol?.course || '')}</span>
                </div>
                <div class="card-content colophon-seal">
                    <svg width="62" height="62" viewBox="0 0 64 64" fill="none" stroke="var(--ink-accent, #92400e)" stroke-width="1.6" style="margin-bottom:14px;">
                        <circle cx="32" cy="32" r="24"/>
                        <path d="M22 33l7 7 14-16"/>
                    </svg>
                    <h2>End of Volume</h2>
                    <p style="margin-top:10px;opacity:0.84;">
                        You have traversed all <strong>${leaf.chapterCount} chapter${leaf.chapterCount === 1 ? '' : 's'}</strong>
                        (${leaf.wordCount.toLocaleString()} words • ~${leaf.readMinutes} min).
                    </p>
                    <div class="endpage-actions">
                        <button class="ghost-btn" style="color:inherit;border-color:currentColor;" type="button" onclick="jumpToLeaf(0)">↺ Back to Cover</button>
                        <button class="ghost-btn" style="color:inherit;border-color:currentColor;" type="button" onclick="jumpToLeaf(1)">📑 Contents</button>
                        ${nextVol ? `<button class="brass-btn" type="button" onclick="openVolume('${esc(nextVol.id)}')">Next Book →</button>` : `<button class="brass-btn" type="button" onclick="closeReader()">Return to Fleet</button>`}
                    </div>
                </div>
            </div>
            <div class="card-folio"><span>Colophon</span><span>Finis</span></div>
        </section>
    </div>`;
}

function findNextReadableVolume() {
    if (!state.currentVol || state.filtered.length < 2) return null;
    const i = state.filtered.findIndex(v => v.id === state.currentVol.id);
    if (i === -1) return null;
    return state.filtered[(i + 1) % state.filtered.length];
}

function turnLeaf(delta) {
    const next = Math.max(0, Math.min(state.leaves.length - 1, state.leafIndex + delta));
    if (next === state.leafIndex) return;
    const wasPlaying = state.tts.playing;
    ttsStop(false);
    state.leafIndex = next;
    renderCurrentBookLeaf();
    if (wasPlaying) {
        setTimeout(() => ttsBeginFromSpread(0), 220);
    }
}

function jumpToLeaf(targetIdx) {
    const clamped = Math.max(0, Math.min(state.leaves.length - 1, Number(targetIdx) || 0));
    ttsStop();
    state.leafIndex = clamped;
    renderCurrentBookLeaf();
}

function startCoverAudiobook() {
    const target = state.leaves.length > 2 ? 2 : 0;
    state.leafIndex = target;
    renderCurrentBookLeaf();
    showTtsDock();
    setTimeout(() => ttsBeginFromSpread(0), 250);
}

// ============================================================
// PDF NORMAL SERVE + STORY/TTS TOGGLE
// ============================================================
function renderPdfEmbedStage(vol) {
    const stage = document.getElementById('readingStage');
    const pdfUrl = `/qlibrary/api.php?action=serve&id=${encodeURIComponent(vol.id)}#view=FitH&toolbar=1&navpanes=0`;
    stage.innerHTML = `
        <div class="pdf-stage-wrap">
            <iframe class="pdf-frame" src="${pdfUrl}" title="${esc(vol.title)}"></iframe>
        </div>`;
}

async function togglePdfStoryMode() {
    if (!state.currentVol || state.currentVol.book_type !== 'pdf') return;
    const btn = document.getElementById('pdfModeToggleBtn');
    const tocBtn = document.getElementById('tocJumpBtn');

    if (state.pdfMode === 'story') {
        ttsStop();
        state.pdfMode = 'embed';
        btn.textContent = '📖 Smart Book & TTS';
        tocBtn.style.display = 'none';
        renderPdfEmbedStage(state.currentVol);
        return;
    }

    state.pdfMode = 'story';
    btn.textContent = '📄 Original PDF';
    tocBtn.style.display = 'inline-flex';
    showStageLoader('Extracting chapters & prose for audiobook reading...');
    try {
        const res = await fetch('/qlibrary/api.php?action=pdf_text&id=' + encodeURIComponent(state.currentVol.id));
        const data = await res.json();
        if (!data.ok) {
            showStageError(data.error || 'Could not extract readable text from this PDF.');
            return;
        }
        state.bookData = data;
        state.leaves = buildSmartBookLeaves(data);
        state.leafIndex = Math.min(state.leaves.length - 1, 2);
        renderCurrentBookLeaf();
    } catch (err) {
        showStageError('Failed to extract PDF text: ' + err.message);
    }
}

// ============================================================
// IMAGE PLATE VIEWER
// ============================================================
function renderImageStage(vol) {
    const images = state.filtered.filter(v => v.book_type === 'image');
    const pos = images.findIndex(v => v.id === vol.id);
    const prevImg = pos > 0 ? images[pos - 1] : null;
    const nextImg = pos >= 0 && pos + 1 < images.length ? images[pos + 1] : null;
    const src = `/qlibrary/api.php?action=serve&id=${encodeURIComponent(vol.id)}`;

    document.getElementById('readingStage').innerHTML = `
        <div class="image-stage-wrap">
            <div class="image-plate-card">
                <img src="${src}" alt="${esc(vol.title)}">
            </div>
            <div class="book-nav-bar">
                <button class="nav-arrow-btn" type="button" ${prevImg ? '' : 'disabled'} onclick="${prevImg ? `openVolume('${esc(prevImg.id)}')` : ''}">← Prev Plate</button>
                <span class="folio-pill">${esc(vol.title)} • ${pos >= 0 ? (pos + 1) + ' / ' + images.length : 'Visual Plate'}</span>
                <button class="nav-arrow-btn" type="button" ${nextImg ? '' : 'disabled'} onclick="${nextImg ? `openVolume('${esc(nextImg.id)}')` : ''}">Next Plate →</button>
            </div>
        </div>`;
}

// ============================================================
// PROGRESS PERSISTENCE
// ============================================================
async function saveProgress(vol, spreadIndex, totalSpreads, completed) {
    const pct = totalSpreads > 1
        ? Math.min(100, Math.round(((spreadIndex + 1) / totalSpreads) * 100))
        : (completed ? 100 : 100);
    try {
        await fetch('/qlibrary/api.php?action=progress', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                book_id: vol.id,
                title: vol.title,
                course: vol.course,
                book_type: vol.book_type,
                spread_index: spreadIndex,
                total_spreads: totalSpreads,
                percent: pct,
                completed: Boolean(completed)
            })
        });
    } catch (_) {
        // silent offline resilience
    }
}

// ============================================================
// PAPER THEME & NIGHT OCEAN AMBIENCE
// ============================================================
function syncPaperThemeUi() {
    const isNight = state.paperTheme === 'night';
    document.body.classList.toggle('paper-night', isNight);
    document.getElementById('paperModeBtn').textContent = isNight ? '🌑 Night Ink' : '🕯 Parchment';
}

function togglePaperTheme() {
    state.paperTheme = state.paperTheme === 'night' ? 'parchment' : 'night';
    localStorage.setItem('qlib_paper', state.paperTheme);
    syncPaperThemeUi();
}

function toggleAmbience() {
    if (state.ambient.on) {
        if (state.ambient.gain && state.ambient.ctx) {
            state.ambient.gain.gain.linearRampToValueAtTime(0.0001, state.ambient.ctx.currentTime + 0.4);
        }
        state.ambient.on = false;
    } else {
        startOceanSynth();
        state.ambient.on = true;
    }
    const labelShelf = state.ambient.on ? '🌊 Night Sea: On' : '🌊 Night Sea: Off';
    const labelReader = state.ambient.on ? '🌊 Sea: On' : '🌊 Sea';
    document.getElementById('shelfAmbientBtn').textContent = labelShelf;
    document.getElementById('readerAmbientBtn').textContent = labelReader;
    document.getElementById('readerAmbientBtn').classList.toggle('active', state.ambient.on);
}

function startOceanSynth() {
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return;
    if (!state.ambient.ctx) {
        const ctx = new AudioCtx();
        const bufferSize = ctx.sampleRate * 4;
        const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
        const data = buffer.getChannelData(0);
        let lastOut = 0;
        for (let i = 0; i < bufferSize; i++) {
            const white = Math.random() * 2 - 1;
            lastOut = (lastOut + 0.02 * white) / 1.02;
            data[i] = lastOut * 2.6;
        }
        const noise = ctx.createBufferSource();
        noise.buffer = buffer;
        noise.loop = true;

        const filter = ctx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.value = 340;

        // Gentle ocean wave swell modulation
        const lfo = ctx.createOscillator();
        lfo.frequency.value = 0.11;
        const lfoGain = ctx.createGain();
        lfoGain.gain.value = 180;
        lfo.connect(lfoGain);
        lfoGain.connect(filter.frequency);

        const masterGain = ctx.createGain();
        masterGain.gain.value = 0.0001;

        noise.connect(filter);
        filter.connect(masterGain);
        masterGain.connect(ctx.destination);

        noise.start();
        lfo.start();
        state.ambient.ctx = ctx;
        state.ambient.gain = masterGain;
    }
    if (state.ambient.ctx.state === 'suspended') {
        state.ambient.ctx.resume();
    }
    state.ambient.gain.gain.linearRampToValueAtTime(0.14, state.ambient.ctx.currentTime + 0.8);
}

// ============================================================
// AUDIOBOOK TTS ENGINE (OFFLINE WEB SPEECH + LANTERN GLOW)
// ============================================================
function initTtsVoices() {
    if (!('speechSynthesis' in window) || !window.speechSynthesis) return;
    const populate = () => {
        const all = window.speechSynthesis.getVoices() || [];
        // Prioritize English voices cleanly
        const sorted = [...all].sort((a, b) => {
            const ae = /^en/i.test(a.lang) ? 0 : 1;
            const be = /^en/i.test(b.lang) ? 0 : 1;
            return ae - be;
        });
        state.tts.voices = sorted;
        const sel = document.getElementById('ttsVoice');
        sel.innerHTML = sorted.map(v => `<option value="${esc(v.name)}">${esc(v.name)} (${esc(v.lang)})</option>`).join('');
        if (state.tts.voiceName && sorted.some(v => v.name === state.tts.voiceName)) {
            sel.value = state.tts.voiceName;
        }
    };
    populate();
    window.speechSynthesis.onvoiceschanged = populate;
    document.getElementById('ttsRate').value = String(state.tts.rate);
}

function showTtsDock() {
    state.tts.visible = true;
    document.getElementById('ttsDock').classList.add('visible');
    document.getElementById('ttsToggleBtn').classList.add('active');
}

function hideTtsDock() {
    state.tts.visible = false;
    document.getElementById('ttsDock').classList.remove('visible');
    document.getElementById('ttsToggleBtn').classList.remove('active');
}

function toggleTtsDock() {
    if (state.currentVol?.book_type === 'pdf' && state.pdfMode === 'embed') {
        showTtsDock();
        togglePdfStoryMode();
        return;
    }
    if (state.tts.visible) {
        ttsStop();
        hideTtsDock();
    } else {
        showTtsDock();
    }
}

function bindParagraphTtsClicks() {
    document.querySelectorAll('.tts-block[data-tts-idx]').forEach(el => {
        el.title = 'Click to listen from here';
        el.addEventListener('click', () => {
            const idx = Number(el.getAttribute('data-tts-idx') || 0);
            showTtsDock();
            ttsBeginFromSpread(idx);
        });
    });
}

function collectSpreadBlocks() {
    const els = Array.from(document.querySelectorAll('.tts-block[data-tts-idx]'));
    return els.map(el => ({
        el,
        idx: Number(el.getAttribute('data-tts-idx') || 0),
        text: el.textContent.replace(/\s+/g, ' ').trim()
    })).filter(item => item.text.length > 0);
}

function ttsBeginFromSpread(startIdx = 0) {
    if (!('speechSynthesis' in window) || !window.speechSynthesis) {
        document.getElementById('ttsStatus').textContent = 'Speech synthesis unavailable in browser';
        return;
    }
    if (state.currentVol?.book_type === 'pdf' && state.pdfMode === 'embed') {
        togglePdfStoryMode();
        return;
    }
    if (state.leaves[state.leafIndex]?.kind !== 'spread') {
        if (state.leaves.length > 2) {
            state.leafIndex = 2;
            renderCurrentBookLeaf();
        }
    }

    const items = collectSpreadBlocks();
    if (items.length === 0) {
        document.getElementById('ttsStatus').textContent = 'Nothing to read on this page';
        return;
    }

    ttsStop(false);
    state.tts.utterances = items;
    const pos = Math.max(0, items.findIndex(x => x.idx >= startIdx));
    state.tts.idx = pos === -1 ? 0 : pos;
    state.tts.playing = true;
    speakCurrentTtsItem();
}

function speakCurrentTtsItem() {
    const mySession = ++state.tts.sessionId;
    document.querySelectorAll('.tts-speaking').forEach(el => el.classList.remove('tts-speaking'));

    const item = state.tts.utterances[state.tts.idx];
    if (!item) {
        // Reached end of current spread
        const autoTurn = document.getElementById('ttsAutoTurn').checked;
        if (autoTurn && state.leafIndex + 1 < state.leaves.length && state.leaves[state.leafIndex + 1].kind === 'spread') {
            state.leafIndex += 1;
            renderCurrentBookLeaf();
            setTimeout(() => ttsBeginFromSpread(0), 260);
        } else {
            ttsStop();
            document.getElementById('ttsStatus').textContent = 'Spread finished';
        }
        return;
    }

    item.el.classList.add('tts-speaking');
    item.el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    document.getElementById('ttsPlayBtn').textContent = '⏸ Pause';
    document.getElementById('ttsStatus').textContent = `Reading ${state.tts.idx + 1} / ${state.tts.utterances.length}`;

    const utter = new SpeechSynthesisUtterance(item.text);
    utter.rate = state.tts.rate;
    const chosenVoiceName = document.getElementById('ttsVoice').value;
    if (chosenVoiceName) {
        localStorage.setItem('qlib_voice', chosenVoiceName);
        const match = state.tts.voices.find(v => v.name === chosenVoiceName);
        if (match) utter.voice = match;
    }

    utter.onend = () => {
        if (state.tts.sessionId !== mySession || !state.tts.playing) return;
        state.tts.idx += 1;
        speakCurrentTtsItem();
    };
    utter.onerror = () => {
        if (state.tts.sessionId !== mySession || !state.tts.playing) return;
        state.tts.idx += 1;
        speakCurrentTtsItem();
    };

    window.speechSynthesis.speak(utter);
}

function ttsPlayPause() {
    if (state.tts.playing) {
        ttsStop(true);
    } else {
        ttsBeginFromSpread(state.tts.utterances[state.tts.idx]?.idx || 0);
    }
}

function ttsPrev() {
    if (!state.tts.utterances.length) return;
    state.tts.idx = Math.max(0, state.tts.idx - 1);
    if (state.tts.playing) {
        window.speechSynthesis.cancel();
        speakCurrentTtsItem();
    }
}

function ttsNext() {
    if (!state.tts.utterances.length) return;
    state.tts.idx = Math.min(state.tts.utterances.length - 1, state.tts.idx + 1);
    if (state.tts.playing) {
        window.speechSynthesis.cancel();
        speakCurrentTtsItem();
    }
}

function ttsChangeRate() {
    state.tts.rate = parseFloat(document.getElementById('ttsRate').value) || 1;
    localStorage.setItem('qlib_rate', String(state.tts.rate));
    if (state.tts.playing) {
        window.speechSynthesis.cancel();
        speakCurrentTtsItem();
    }
}

function ttsStop(clearIdx = true) {
    state.tts.sessionId += 1;
    state.tts.playing = false;
    if ('speechSynthesis' in window && window.speechSynthesis) {
        window.speechSynthesis.cancel();
    }
    document.querySelectorAll('.tts-speaking').forEach(el => el.classList.remove('tts-speaking'));
    const btn = document.getElementById('ttsPlayBtn');
    if (btn) btn.textContent = '▶ Play';
    if (clearIdx) {
        state.tts.idx = 0;
        const st = document.getElementById('ttsStatus');
        if (st) st.textContent = 'Paused';
    }
}

// ============================================================
// EVENT WIRING & KEYBOARD NAVIGATION
// ============================================================
document.getElementById('formatTabs').addEventListener('click', (e) => {
    const btn = e.target.closest('.format-tab');
    if (!btn) return;
    document.querySelectorAll('.format-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    state.filterType = btn.dataset.type || 'all';
    applyFilters();
});

document.getElementById('courseFilter').addEventListener('change', (e) => {
    state.filterCourse = e.target.value;
    applyFilters();
});

document.getElementById('searchFilter').addEventListener('input', (e) => {
    state.searchQuery = e.target.value;
    applyFilters();
});

document.addEventListener('keydown', (e) => {
    if (!document.body.classList.contains('is-reading')) return;
    if (['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement?.tagName)) return;

    if (e.key === 'Escape') {
        closeReader();
    } else if (e.key === 'ArrowRight' && state.leaves.length > 0) {
        e.preventDefault();
        turnLeaf(1);
    } else if (e.key === 'ArrowLeft' && state.leaves.length > 0) {
        e.preventDefault();
        turnLeaf(-1);
    } else if (e.key === ' ' && state.leaves.length > 0) {
        e.preventDefault();
        showTtsDock();
        ttsPlayPause();
    } else if ((e.key === 't' || e.key === 'T') && state.leaves.length > 1) {
        jumpToLeaf(1);
    }
});

initTtsVoices();
loadCatalog();
</script>
</body>
</html>
