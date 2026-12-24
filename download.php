<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" />
  <?php $seo = [
    'title'       => '営業資料ダウンロード | A CAN SOLUTIONS',
    'description' => 'A CAN SOLUTIONSの営業資料をダウンロードいただけます。会社情報・サービス資料を無料でご提供しています。',
    'path'        => '/download',
  ]; include 'seo-head.php'; ?>
  <link rel="icon" type="image/webp" href="assets/img/logo.webp" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anonymous+Pro:wght@400;700&family=Noto+Sans+JP:wght@400;500;700;900&family=Roboto+Mono:wght@400;500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/main.css" />
  <style>
    /* ── Nav overrides ── */
    .site-header__nav { gap: 2.75rem;
    margin-left: 8.5rem; }
    .site-header__nav a { text-decoration: none; color: var(--color-ink); font-size: 15px; font-weight: bold; font-family: "Anonymous Pro", monospace; white-space: nowrap; transition: color var(--transition); }
    .site-header__cta { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.45rem 1.1rem; background: #12499e; color: #fff; text-decoration: none; border-radius: 999px; font-size: 16px; font-weight: 700; font-family: "Anonymous Pro", monospace; white-space: nowrap; flex-shrink: 0; transition: background var(--transition), opacity var(--transition); }
    .site-header__cta--dl { background: #dc2626; }
    .site-header__cta--dl:hover { background: #b91c1c; }
    .site-header__cta--dl .site-header__cta-icon { color: #dc2626; }

    *, *::before, *::after { box-sizing: border-box; }

    body {
      font-family: "Noto Sans JP", sans-serif;
      background: #ffffff;
      color: #1a1a2e;
      margin: 0;
      padding: 60px 0 0;
      line-height: 1.7;
      overflow-x: hidden;
    }

    img { max-width: 100%; height: auto; display: block; }
    a { color: inherit; }

    /* Hero banner styles are managed in header/download-header.php */

    /* ══════════════════════════════
       BREADCRUMB
    ══════════════════════════════ */
    .dl-breadcrumb {
      background: #fff;
      /* border-bottom: 1px solid #e2e8f0; */
      padding: 0.55rem 0;
      width: 100%;
      margin: 0;
      font-size: 0.78rem;
      /* color: #9ca3af; */
    }

    .dl-breadcrumb a {
      color: #12499e;
      text-decoration: none;
    }

    .dl-breadcrumb a:hover { text-decoration: underline; }

    /* ══════════════════════════════
       BODY GRID
    ══════════════════════════════ */
    .dl-body {
      width: 86%;
      margin: 2px auto 0rem;
      display: flex;
      gap: 1.5rem;
      align-items: start;
      justify-content: center;
    }

    /* ══════════════════════════════
       MAIN COLUMN (breadcrumb + pager + panel)
    ══════════════════════════════ */
    .dl-main-col {
      display: flex;
      flex-direction: column;
      flex: 0 1 697px;
      min-width: 0;
      margin-left: 77px;
    }

    /* ══════════════════════════════
       DOWNLOAD LIST PANEL
    ══════════════════════════════ */
    .dl-panel {
      background: #fff;
      border: 1.5px solid black;
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    .dl-panel__head {
      padding: 9px 1.4rem 0;
      font-size: 1.1rem;
      font-weight: 700;
      color: #13499e;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      border-bottom: none;
      line-height: 1;
    }

    .dl-panel__head-icon {
      width: 36px;
      height: 36px;
      /* background: #f0f4ff; */
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
    }

    .dl-panel__sub {
      padding: 0 1.4rem 0.8rem calc(1.4rem + 36px + 0.6rem);
      font-size: 0.83rem;
      color: #6b7280;
      /* border-bottom: 1px solid #e8edf5; */
    }

    .dl-scroll-wrapper {
      position: relative;
      display: flex;
      flex: 1;
      min-height: 0;
    }

    .dl-panel__scroll {
      overflow-y: scroll;
      flex: 1;
      min-height: 0;
      scrollbar-width: none;
    }

    .dl-panel__scroll::-webkit-scrollbar { display: none; }

    /* Custom drag scrollbar — same style as the home page's Myanmar list */
    .dl-scrollbar {
      position: absolute;
      right: 6px;
      top: 10px;
      bottom: 10px;
      width: 8px;
      background: #f0e8d8;
      border-radius: 4px;
    }

    .dl-scrollbar__thumb {
      position: absolute;
      width: 8px;
      height: 40px;
      background: #c4944b;
      border-radius: 4px;
      top: 0;
      cursor: grab;
      transition: background 0.2s;
    }

    .dl-scrollbar__thumb:active { cursor: grabbing; }
    .dl-scrollbar__thumb:hover { background: #a07030; }

    /* ══════════════════════════════
       PAGINATION — switched on by the script at the end of the page
       (.dl-body.is-paged). All cards stay in the scroll box so the gold
       scrollbar scrolls through every document; ‹ › jumps between pages and
       manual scrolling keeps the page indicator in sync.
    ══════════════════════════════ */

    /* Count bar between the breadcrumb and the box (same look as /blog-page) */
    .dl-pager-info {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      height: 30px;
      margin: 0 0 0.5rem;
      font-size: 0.78rem;
      color: #6b7280;
    }
    .dl-pager-info[hidden] { display: none; }
    .dl-pager-info strong {
      color: #12499e;
      font-family: "Roboto Mono", monospace;
      font-weight: 700;
      margin: 0 0.15em;
    }
    .dl-pager-info__nav {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-family: "Roboto Mono", monospace;
      font-size: 0.75rem;
      color: #374151;
      white-space: nowrap;
    }

    /* ‹ › page arrows — square, same look as the blog's category tabs */
    .dl-pager__btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      margin: 0;
      padding: 0;
      font-family: "Roboto Mono", monospace;
      font-size: 0.85rem;
      font-weight: 700;
      line-height: 1;
      color: #374151;
      background: #fff;
      border: 1px solid #d1d5db;
      border-radius: 0;
      cursor: pointer;
      transition: background 0.15s, color 0.15s, border-color 0.15s;
    }
    .dl-pager__btn:hover:not(:disabled) {
      background: #f0f4ff;
      border-color: #12499e;
      color: #12499e;
    }
    .dl-pager__btn:disabled { opacity: 0.35; cursor: default; }
    .dl-pager__arrow { font-size: 1.1rem; line-height: 1; }

    /* ══════════════════════════════
       SEARCH BOX — filters cards by title and description text. Hiding a card
       only sets a class; the HTML keeps all 37 cards so search engines still
       see the full list.
    ══════════════════════════════ */
    .dl-search {
      position: relative;
      margin-bottom: 0.9rem;
    }
    .dl-search__input {
      width: 100%;
      padding: 0.55rem 2.5rem 0.55rem 2.3rem;
      font-family: "Noto Sans JP", sans-serif;
      font-size: 0.88rem;
      color: #1a1a2e;
      background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E") no-repeat left 0.7rem center / 16px 16px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      box-sizing: border-box;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    .dl-search__input::placeholder { color: #9ca3af; }
    .dl-search__input:focus {
      outline: none;
      border-color: #12499e;
      box-shadow: 0 0 0 3px rgba(18, 73, 158, 0.12);
    }
    .dl-search__clear {
      position: absolute;
      right: 0.4rem;
      top: 50%;
      transform: translateY(-50%);
      width: 24px;
      height: 24px;
      padding: 0;
      background: #e5e7eb;
      color: #6b7280;
      border: none;
      border-radius: 50%;
      font-size: 0.95rem;
      font-weight: 700;
      line-height: 1;
      cursor: pointer;
      transition: background 0.15s, color 0.15s;
    }
    .dl-search__clear:hover { background: #d1d5db; color: #374151; }
    .dl-search__clear[hidden] { display: none; }

    .dl-card.is-search-hidden { display: none !important; }

    .dl-search-empty {
      padding: 3rem 1.4rem;
      text-align: center;
      color: #6b7280;
      font-size: 0.88rem;
      line-height: 1.6;
    }
    .dl-search-empty[hidden] { display: none; }
    .dl-search-empty strong {
      display: block;
      font-size: 0.95rem;
      font-weight: 700;
      color: #1a1a2e;
      margin-bottom: 0.3rem;
    }

    /* Download Card */
    .dl-card {
      display: flex;
      align-items: center;
      gap: 1.2rem;
      padding: 1.2rem 1.4rem;
      border-bottom: none;
      transition: background 0.15s;
    }

    .dl-card:last-child { border-bottom: none; }
    .dl-card:hover { background: #fff; }

    .dl-card__thumb {
      width: 140px;
      height: 100px;
      object-fit: cover;
      border-radius: 32px;
      flex-shrink: 0;
      border: 1px solid #d1d9e6;
    }

    .dl-card__info { flex: 1; min-width: 0; }

    .dl-card__title {
      font-family: "Anonymous Pro", monospace;
      font-size: 14px;
      font-weight: 700;
      color: #1a1a2e;
      margin: 0 0 0.4rem;
      line-height: 1.4;
    }

    .dl-card__desc {
    font-family: "Anonymous Pro", monospace;
    font-size: 11px;
    color: #555e72;
    margin: 0 0 -0.6rem;
    line-height: 1.65;
    font-weight: bold;
}

    .dl-card__meta {
    font-weight: bold;
    font-size: 14px;
    color: #555e72;
    font-family: "Anonymous Pro", monospace;
}

    .dl-card__btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: #1a5fd4;
      color: #fff;
      padding: 0.7rem 1.6rem;
      border-radius: 999px;
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      white-space: nowrap;
      flex-shrink: 0;
      transition: background 0.2s;
    }

    .dl-card__btn:hover { background: #1450b8; }

    .dl-card__btn img {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
    }

    /* ══════════════════════════════
       SIDEBAR
    ══════════════════════════════ */
    .dl-sidebar {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      flex: 0 0 364px;
      min-width: 0;
    }

    /* Merits */
    .dl-merits {
      background: #f0f4ff;
      padding: 1.5rem;
      border-radius: 8px;
      width: 364px;
    }

    .dl-merits__head {
      color: #12499e;
      padding: 0 0 0.9rem 0;
      font-size: 15px;
      font-family: "Noto Sans JP", sans-serif;
      font-weight: 700;
      border-bottom: none;
    }

    .dl-merits__list {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .dl-merits__item {
      display: flex;
      align-items: flex-start;
      gap: 0.85rem;
      padding: 0.65rem 0;
    }

    .dl-merits__icon {
      width: 42px;
      height: 42px;
      flex-shrink: 0;
      object-fit: contain;
    }

    .dl-merits__body strong {
      display: block;
      font-size: 12px;
      font-family: "Noto Sans JP", sans-serif;
      font-weight: 700;
      color: #1a1a2e;
      margin-bottom: 0;
      line-height: 1.2;
    }

    .dl-merits__body span {
      font-size: 0.75rem;
    color: #6b7280;
    line-height: 18px;
    display: block;
    }

    /* Sidebar CTA image card */
    .dl-sidebar-cta {
      border-radius: 8px;
      overflow: hidden;
      position: relative;
      min-height: 185px;
    }

    .dl-sidebar-cta__bg {
      width: 100%;
      height: 100%;
      min-height: 185px;
      object-fit: cover;
      display: block;
      /* filter: brightness(0.42); */
      position: absolute;
      inset: 0;
    }

    .dl-sidebar-cta__content {
      position: relative;
      z-index: 2;
      padding: 1.2rem 1rem 1rem 37%;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      min-height: 185px;
      gap: 0.6rem;
    }

    .dl-sidebar-cta__text {
      color: #fff;
      font-size: 0.82rem;
      font-weight: 700;
      line-height: 1.6;
      text-align: right;
    }

    .dl-sidebar-cta__btn {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: white;
      border: none;
          color: black;
      padding: 0.55rem 1.2rem;
      border-radius: 6px;
      font-size: 0.82rem;
      font-weight: 700;
      text-decoration: none;
      align-self: stretch;
      justify-content: center;
      transition: background 0.2s;
    }

    .dl-sidebar-cta__btn:hover { background: rgba(255,255,255,0.35); }

    .dl-panel__notice {
      /* border-top: 1px solid #bfdbfe; */
      background: none;
      padding: 0.75rem 1.4rem;
      font-size: 12px;
      font-family: "Noto Sans JP", sans-serif;
      font-weight: 700;
      color: #1e40af;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      text-decoration: none;
    }

    .dl-panel__notice:hover {
      text-decoration: underline;
    }

    .dl-panel__notice-icon {
      width: 26px;
      height: 26px;
      background: #1a4fd4;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 900;
      font-size: 0.95rem;
      font-style: normal;
      flex-shrink: 0;
      line-height: 1;
    }

    /* ══════════════════════════════
       CONTACT SECTION
    ══════════════════════════════ */
    .dl-contact {
      width: 86%;
      max-width: 1168px;
      margin: 1rem auto 2rem;
      padding: 0 0 2rem;
      background: #F7F7F7;
      border-radius: 12px;
    }

    .dl-contact__title {
      text-align: left;
      font-size: 17px;
      font-weight: 700;
      font-family: "Noto Sans JP", sans-serif;
      color: #13499e;
      padding: 1rem 0 0 77px;
    }

    .dl-contact__cards {
      display: grid;
      grid-template-columns: 333px 333px;
      gap: 1.2rem;
      padding: 0.5rem 0 0 77px;
      justify-content: start;
    }
.site-footer {
    background: white;
    padding-block: 1.75rem;
}
    .dl-contact__card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 1.3rem 1.2rem;
      display: flex;
      align-items: flex-start;
      gap: 0.9rem;
    }

    .dl-contact__icon { 
      margin-top: 10px;
      width: 71px;
        flex-shrink: 0; 
        object-fit: contain; 
      }

    .dl-contact__label {
      font-size: 15px;
      font-weight: 700;
      color: #13499e;
      margin: 0 0 0.15rem;
      font-family: "Noto Sans JP", sans-serif;
    }

    .dl-contact__hours {
      font-size: 13px;
      color: #9ca3af;
      margin: 0 0 0.2rem;
      font-family: "Anonymous Pro", monospace;
    }

    .dl-contact__value {
      font-size: 25px;
      font-weight: 400;
      color: #000000;
      margin: 0;
      line-height: 1.2;
      font-family: "Noto Sans JP", sans-serif;
    }

    .dl-contact__link {
      font-size: 23px;
      font-weight: 400;
      color: #000000;
      text-decoration: none;
      overflow-wrap: anywhere;
      font-family: "Noto Sans JP", sans-serif;
    }

    .dl-contact__link:hover { 
      text-decoration: underline;
      color: #12499e;
    }

    /* ══════════════════════════════
       FOOTER
    ══════════════════════════════ */
    .dl-footer {
      background: #1a1a2e;
      margin-top: 2.5rem;
      padding: 1.8rem 2rem 1.2rem;
    }

    .dl-footer__links {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0.5rem 1.8rem;
      margin-bottom: 1rem;
    }

    .dl-footer__links a {
      color: #9ca3af;
      text-decoration: none;
      font-size: 0.8rem;
      transition: color 0.2s;
    }

    .dl-footer__links a:hover { color: #fff; }

    .dl-footer__bottom {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .dl-footer__social {
      display: flex;
      gap: 0.7rem;
      align-items: center;
    }

    .dl-footer__social img {
      height: 22px;
      width: auto;
      border-radius: 3px;
      display: inline-block;
    }

    .dl-footer__copy {
      font-size: 0.74rem;
      color: #6b7280;
      display: flex;
      align-items: center;
      gap: 0.35rem;
    }

    .dl-footer__copy img { width: 16px; height: 16px; display: inline; }

    /* ══════════════════════════════
       RESPONSIVE
    ══════════════════════════════ */
    @media (min-width: 769px) {
      .dl-panel { height: 600px; }
      .dl-contact { padding-left: 0; }
    }

    @media (max-width: 768px) {

      /* Breadcrumb */
      .dl-breadcrumb { width: 100%; margin: 0; }

      /* Body — stack panel + sidebar vertically */
      .dl-body {
        flex-direction: column;
        width: 92%;
        gap: 1rem;
        align-items: stretch;
      }

      /* Panel */
      .dl-panel {
        width: 100% !important;
        margin-left: 0 !important;
        height: auto !important;
      }

      /* Card list — cap height so it scrolls instead of showing every card,
         same pattern as custom scrollbar (no native scroll shown) */
      .dl-scroll-wrapper { display: block; }
      .dl-panel__scroll {
        max-height: 420px;
        overflow-y: auto;
      }
      .dl-scrollbar { display: block; }

      /* Sidebar */
      .dl-sidebar { width: 100%; }
      .dl-merits { width: 100%; box-sizing: border-box; }
      .dl-sidebar-cta { width: 100%; }

      /* Contact */
      .dl-contact {
        width: 92%;
        padding: 1rem 1rem 2rem;
        box-sizing: border-box;
      }
      .dl-contact__title {
        padding: 0 0 0.5rem 0;
      }
      .dl-contact__cards { 
        grid-template-columns: 1fr;
        padding: 0;
      }

      /* Download card — stack vertically on mobile */
      .dl-card {
        flex-direction: column;
        align-items: stretch;
        gap: 0.8rem;
      }
      .dl-card__thumb {
        width: 100%;
        height: 160px;
        border-radius: 12px;
      }
      .dl-card__btn {
        align-self: center;
      }

      /* Footer nav — prevent character-level wrapping */
      .site-footer__row { flex-direction: column; align-items: center; gap: 1rem; }
      .site-footer__nav { flex-wrap: wrap; justify-content: center; gap: 0.3rem 0.8rem; }
      .site-footer__link { white-space: nowrap; }
      .site-footer__divider { display: none; }
    }

    /* ── Tablet / small-laptop layout ──
       The list column (697px + 77px offset) and sidebar (364px) are fixed
       widths, which overflow below ~1300px. Let them flex, then stack. */
    @media (min-width: 769px) and (max-width: 1300px) {
      .dl-main-col { margin-left: 0; }
      .dl-sidebar { flex: 0 0 330px; min-width: 0; }
      .dl-merits { width: 100%; }
    }
    /* Desktop: align the sidebar's first card top with the list box top
       (below the breadcrumb and, when paged, the count bar). The search box
       is now the first sidebar item, so the offset lives on it. */
    @media (min-width: 1101px) {
      .dl-search { margin-top: 39px; }
      .dl-body.is-paged .dl-search { margin-top: calc(39px + 38px); }
    }
    @media (max-width: 1100px) {
      .dl-main-col { width: 100%; margin-left: 0; flex: none; }
      .dl-breadcrumb { width: 100%; margin: 0; }
      .dl-body { flex-direction: column; width: 92%; gap: 1rem; align-items: stretch; }
      .dl-panel { width: 100%; flex: none; }
      .dl-sidebar { width: 100%; flex: none; }
      .dl-merits, .dl-sidebar-cta { width: 100%; box-sizing: border-box; }
      .dl-contact { width: 92%; }
    }

    /* Contact cards are two fixed 333px columns + 77px offset: too wide for
       tablets, so share the row instead. */
    @media (min-width: 769px) and (max-width: 1100px) {
      .dl-contact__title { padding-left: 1.5rem; }
      .dl-contact__cards { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 0.5rem 1.5rem 0; }
      .dl-contact__value, .dl-contact__link { font-size: 20px; }
    }
  </style>
</head>
<body>

  <!-- ── Site Header ── -->
  <?php include 'menu.php'; ?>

  <!-- ── Hero ── -->

    <?php include 'header/download-header.php'; ?>
 

  <!-- ── Main Body ── -->
  <div class="dl-body">

    <!-- Left column: Breadcrumb + Pager + Download list -->
    <div class="dl-main-col">

      <!-- ── Breadcrumb ── -->
      <nav class="dl-breadcrumb" aria-label="Breadcrumb">
        <a href="/">HOME</a> &rsaquo; 営業資料
      </nav>

      <!-- ── Document count + page arrows (filled by the pagination script) ── -->
      <div class="dl-pager-info" id="dl-pager-info" aria-live="polite" hidden></div>

      <!-- Left: Download list -->
      <div class="dl-panel">
        <div class="dl-panel__head">
          <span class="dl-panel__head-icon"><img src="assets/img/cacb3930-f2a0-4c51-a120-b09b169a4851.webp" alt="" style="width: 42px;height: 38px;" loading="lazy" decoding="async" width="800" height="800" /></span>
          ダウンロード資料一覧
        </div>
        <div class="dl-panel__sub">資料の概要をご確認の上、ダウンロードしてください。</div>
        <div class="dl-scroll-wrapper">
      <div class="dl-panel__scroll" id="dl-scroll">

        <!-- Search empty state (hidden until a search returns no matches) -->
        <p class="dl-search-empty" id="dl-search-empty" hidden>
          <strong>該当する資料が見つかりません</strong>
          別のキーワードでお試しください。
        </p>

        <!-- Card 1 -->
        <div class="dl-card">
          <img src="assets/img/width_800 (1).webp" alt="失敗しない海外BPO導入" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">失敗しない海外BPO導入</p>
            <p class="dl-card__desc">正しいステップで進めれば、海外旅行BPOは<br />企業の強い味方になります</p>
            <p class="dl-card__meta">PDF/6.3MB</p>
          </div>
          <a href="assets/pdf/失敗しない海外BPO導入.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <!-- Card 2 -->
        <div class="dl-card">
          <img src="assets/img/2-p.webp" alt="AIを入れるだけでは、会社は変わらない" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIを入れるだけでは、会社は変わらない</p>
            <p class="dl-card__desc">大切なのは仕事の「やり方そのもの」を<br />変えること</p>
            <p class="dl-card__meta">PDF/6.3MB</p>
          </div>
          <a href="assets/pdf/2-p.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <!-- Card 3 -->
        <div class="dl-card">
          <img src="assets/img/3-p.webp" alt="AIに任せる仕事、人が担う仕事" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIに任せる仕事、人が担う仕事</p>
            <p class="dl-card__desc">AIと人の強みを活かして、より価値の<br />ある仕事へ</p>
            <p class="dl-card__meta">PDF/4.9MB</p>
          </div>
          <a href="assets/pdf/3-p.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <!-- Card 4 -->
        <div class="dl-card">
          <img src="assets/img/4-p.webp" alt="100%自動化を目指さない AI×BPOという考え方" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">100%自動化を目指さない AI×BPO遠いう考え方</p>
            <p class="dl-card__desc"> AIと人が一緒に成長し、より価値のあ<br>る仕事へ</p>
            <p class="dl-card__meta">PDF/4.9MB</p>
          </div>
          <a href="assets/pdf/4-p.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <!-- Card 5 -->
        <div class="dl-card">
          <img src="assets/img/5-p.webp" alt="AIエージェントで、仕事はどう変わるのか?" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="530" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIエージェントで、仕事はどう変わるのか?</p>
            <p class="dl-card__desc">AIが「考え、動き、仕事を進める」時代へ</p>
            <p class="dl-card__meta">PDF/5.1MB</p>
          </div>
          <a href="assets/pdf/5-p.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <!-- Card 6 -->
        <div class="dl-card">
          <img src="assets/img/6-p.webp" alt="AI時代に企業が本当に育てるべき人材とは?" class="dl-card__thumb" loading="lazy" decoding="async" width="799" height="525" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代に企業が本当に育てるべき人材とは?</p>
            <p class="dl-card__desc">AIが進化するほど、人の価値は「考える力」<br>にシフトする。</p>
            <p class="dl-card__meta">PDF/5MB</p>
          </div>
          <a href="assets/pdf/6-p.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

          <div class="dl-card">
          <img src="assets/img/card6.webp" alt="その仕事、AIに説明できますか？" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">その仕事、AIに説明できますか？</p>
            <p class="dl-card__desc">AI導入の第一歩は、自分たちの仕事を理解<br>し直すことから</p>
            <p class="dl-card__meta">PDF/4.6MB</p>
          </div>
          <a href="assets/pdf/その仕事、AIに説明できますか？.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>


        <div class="dl-card">
          <img src="assets/img/card7.webp" alt="マニュアルに書けない仕事こそ、企業のノウハウ" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">マニュアルに書けない仕事こそ、<br>企業のノウハウ</p>
            <p class="dl-card__desc">経験の中で培われた「暗黙知」を見える化し、<br />AI時代の会社の資産に変えていく</p>
            <p class="dl-card__meta">PDF/4.4MB</p>
          </div>
          <a href="assets/pdf/マニュアルに書けない仕事こそ、 企業のノウハウ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>


         <div class="dl-card">
          <img src="assets/img/width_80000.webp" alt="例外処理を集めると、AI導入の答えが見えてくる" class="dl-card__thumb" loading="lazy" decoding="async" width="799" height="533" />
          <div class="dl-card__info">
            <p class="dl-card__title">例外処理を集めると、AI導入の<br>答えが見えてくる</p>
            <p class="dl-card__desc">例外は、AIを育てるヒントの宝庫。
<br />人の判断をデータに変え、AIを改善し続ける仕組みづくり<br>を支援します。</p>
            <p class="dl-card__meta">PDF/4.8MB</p>
          </div>
          <a href="assets/pdf/例外処理を集めると、AI導入の答えが見えてくる.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>




         <div class="dl-card">
          <img src="assets/img/width_800000.webp" alt="AI時代、BPOの役割は作業代行だけではなくなる" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代、BPOの役割は作業代行<br>だけではなくなる</p>
            <p class="dl-card__desc">BPO／KPOは、AIを育て、業務を賢くする現場へ</p>
            <p class="dl-card__meta">PDF/4.7MB</p>
          </div>
          <a href="assets/pdf/AI時代、BPOの役割は作業代行だけではなくなる.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>
       



         <div class="dl-card">
          <img src="assets/img/width_77700.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIで本当に変えるべきなのは、<br>ツールではなく仕事の仕組み</p>
            <p class="dl-card__desc">仕事を分解し、人の判断をKnowledgeにし、AI・BPO・KPOが<br>成長し続ける循環を作る</p>
            <p class="dl-card__meta">PDF/4.8MB</p>
          </div>
          <a href="assets/pdf/AI導入で本当に変えるべきなのは、ツールではなく仕事の仕組み.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>
        


        <div class="dl-card">
          <img src="assets/img/width_66600.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIを使える会社と、AIで強くな<br>る会社は違う</p>
            <p class="dl-card__desc">AIを使いこなすだけでは終わらない。知識を蓄積し、会社<br>そのものが学習する仕組みを作る。</p>
            <p class="dl-card__meta">PDF/4.8MB</p>
          </div>
          <a href="assets/pdf/AIを使える会社と、AIで強くなる会社は違う.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>


         <div class="dl-card">
          <img src="assets/img/width_82200.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代に会社のノウハウをどう残すか</p>
            <p class="dl-card__desc">人の経験を、会社に知識へ。<br>知識が資産になる会社を作る</p>
            <p class="dl-card__meta">PDF/5.0MB</p>
          </div>
          <a href="assets/pdf/AI時代に会社のノウハウをどう残すか.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>



        
         <div class="dl-card">
          <img src="assets/img/111.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIの回答を「直す仕事」に価値がある</p>
            <p class="dl-card__desc">人がAIの回答を評価し、修正理由を残すこと<br>で、会社の知識が集積され、AIも会社も賢く<br>なる。</p>
            <p class="dl-card__meta">PDF/4.7MB</p>
          </div>
          <a href="assets/pdf/AIの回答を「直す仕事」に価値がある.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>



        <div class="dl-card">
          <img src="assets/img/222.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIを使える人より、AIを評価できる人が<br>必要になる</p>
            <p class="dl-card__desc">AIの答えを正しく判断し、理由を説明し、仕事と<br>AIを改善できる人材が、これからの主役になる。</p>
            <p class="dl-card__meta">PDF/4.5MB</p>
          </div>
          <a href="assets/pdf/AIを使える人より、AIを評価できる人が必要になる.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>


         <div class="dl-card">
          <img src="assets/img/333.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIが賢くなる会社は、人も成長する会社</p>
            <p class="dl-card__desc">AIと人が一緒に成長する仕組みを作る</p>
            <p class="dl-card__meta">PDF/4.7MB</p>
          </div>
          <a href="assets/pdf/AIが賢くなる会社は、人も成長する会社.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        <div class="dl-card">
          <img src="assets/img/444.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代、BPOは人を出す仕事から会社を<br>強くする仕組みへ</p>
            <p class="dl-card__desc">AIを活用し、人の判断・分析・改善で業務のスピード<br>を高め、お客様の成長に貢献します。</p>
            <p class="dl-card__meta">PDF/4.4MB</p>
          </div>
          <a href="assets/pdf/AI時代、BPOは人を出す仕事から会社を強くする仕組みへ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

        
        <div class="dl-card">
          <img src="assets/img/555.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIに任せる仕事、人に任せる仕事をどう<br>決めるか</p>
            <p class="dl-card__desc">AIと人の強みを活かした役割分担で、効率と品質<br>を両立し、会社の成長につなげます。
</p>
            <p class="dl-card__meta">PDF/3.7MB</p>
          </div>
          <a href="assets/pdf/AIに任せる仕事、人に任せる仕事をどう決めるか.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>


          <div class="dl-card">
          <img src="assets/img/666.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">例外処理こそ、これからのBPOの<br>価値になる</p>
            <p class="dl-card__desc">AIが処理できなかった「例外」の中に改<br>善のヒントが隠れています。</p>
            <p class="dl-card__meta">PDF/3.9MB</p>
          </div>
          <a href="assets/pdf/例外処理こそ、これからのBPOの価値になる.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>

     
          <div class="dl-card">
          <img src="assets/img/777.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">BPOからKPOへ<br>
作業するチームから考えるチームへ。</p>
            <p class="dl-card__desc">KPOは知識を価値に変え、業務を<br>
進化させます。</p>
            <p class="dl-card__meta">PDF/4.6MB</p>
          </div>
          <a href="assets/pdf/BPOからKPOへ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
        </div>
           

        

 <div class="dl-card">
          <img src="assets/img/bbb99.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">安いBPOではなく、会社を強くする<br>BPOを選ぶ</p>
            <p class="dl-card__desc">AI,BPO,KPOを組み合わせて仕事を改善し、ナ<br>レッジを蓄積し会社の競争力を高めます。</p>
            <p class="dl-card__meta">PDF/3.7MB</p>
          </div>
          <a href="assets/pdf/安いBPOではなく会社を強くするBPOを選ぶ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>






<div class="dl-card">
          <img src="assets/img/bbb999.webp" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI導入で最初に決めるべきは正解の<br>基準</p>
            <p class="dl-card__desc">AIで業務を生かすには、何をもって正しいとす<br>るかを明確にすることがすべてのスタートです。</p>
            <p class="dl-card__meta">PDF/4.1MB</p>
          </div>
          <a href="assets/pdf/AI導入で最初に決めるべきは正解の基準.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/width_800m2.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代の現場リーダーは「人を管理す<br>る
人」から「仕事を設計する人」へ</p>
            <p class="dl-card__desc">人とAIの強みを組み合わせ、仕事の流れそのも<br>のを設計することが必要です。</p>
            <p class="dl-card__meta">PDF/650KB</p>
          </div>
          <a href="assets/pdf/AI時代の現場リーダーは仕事を管理する人から仕事を設計する人へ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/width_800m1.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIの間違いを会社の学びに変える</p>
            <p class="dl-card__desc">「なぜ直したのか」を残すことが、次の改善に<br>つながる</p>
            <p class="dl-card__meta">PDF/656KB</p>
          </div>
          <a href="assets/pdf/AIの間違いを会社の学びに変える.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


<div class="dl-card">
          <img src="assets/img/width_800m3.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI導入のROIは、何時間減ったか<br>では測れない</p>
            <p class="dl-card__desc">時間削減だけでなく、品質向上・Knowledge<br>蓄積・人材成長・改善速度で見る</p>
            <p class="dl-card__meta">PDF/792KB</p>
          </div>
          <a href="assets/pdf/AI導入のROIは、「何時間減ったか」だけでは測れない.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/width_800m4.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI活用をできる人に任せてはいけ<br>ない</p>
            <p class="dl-card__desc">個人のスキルから、会社の仕組みへ。AIを誰が<br>使っても、同じ品質で結果を出せる組織を。</p>
            <p class="dl-card__meta">PDF/1.1MB</p>
          </div>
          <a href="assets/pdf/AI活用をできる人に任せてはいけない.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


<div class="dl-card">
          <img src="assets/img/width_800m5.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIに任せるなら「責任の境界」を<br>決める</p>
            <p class="dl-card__desc">AIの力を最大限活かすために、どこまでがAIが<br>行い、どこから人がせきにんを持つのか。</p>
            <p class="dl-card__meta">PDF/683KB</p>
          </div>
          <a href="assets/pdf/AIに任せるなら責任の境界を決める.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/newblog-11.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIのミスを「個人の対応」で終わ<br>らせない</p>
            <p class="dl-card__desc">AIの間違いは、会社の学びに変えられます。そ<br>れがAIを会社の力にする方法です。</p>
            <p class="dl-card__meta">PDF/885KB</p>
          </div>
          <a href="assets/pdf/AIのミスを個人の対応で終わらせない.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


<div class="dl-card">
          <img src="assets/img/newblog-22.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代のマニュアルは「手順書」<br>から「判断基準書」へ</p>
            <p class="dl-card__desc">作業の手順だけでなく、何を基準に判断するの<br>かを共有する。それが新しいマニュアルです。</p>
            <p class="dl-card__meta">PDF/885KB</p>
          </div>
          <a href="assets/pdf/AI時代のマニュアルは手順書から判断基準書へ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


<div class="dl-card">
          <img src="assets/img/newblog-33.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIを使える会社から、AIを統治で<br>きる会社へ</p>
            <p class="dl-card__desc">AIを安心して活用できる仕組みを作る。それが<br>これからの企業の競争力です。</p>
            <p class="dl-card__meta">PDF/890KB</p>
          </div>
          <a href="assets/pdf/AIを使える会社からAIを統治できる会社へ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>




<div class="dl-card">
          <img src="assets/img/width_800mm1.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI導入ではなく、AI業務設計へ</p>
            <p class="dl-card__desc">AI・人・BPO・KPOの役割を再設計し、成果<br>が続く運用体制へ。</p>
            <p class="dl-card__meta">PDF/827KB</p>
          </div>
          <a href="assets/pdf/AI導入ではなく、AI業務設計へ.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/width_800mm2.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIに仕事を任せる前にその仕事を分解できていますか</p>
            <p class="dl-card__desc">仕事を小さく分けることで、AI・人・BPO・<br>KPOの最適な役割が見えてきます。</p>
            <p class="dl-card__meta">PDF/832KB</p>
          </div>
          <a href="assets/pdf/AIに仕事を任せる前にその仕事を分解できていますか.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


<div class="dl-card">
          <img src="assets/img/width_800mm6.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI・人・BPO・KPO仕事はど<br>こに置くべきか</p>
            <p class="dl-card__desc">仕事を分解し、最適な場所へ配置する。こ<br>れがAI時代の業務設計。</p>
            <p class="dl-card__meta">PDF/853KB</p>
          </div>
          <a href="assets/pdf/TOP：AI・人・BPO・KPO仕事はどこに置くべきか.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>





<div class="dl-card">
          <img src="assets/img/width_800mm11.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI導入の完成形は自動化ではな<br>く、学習する業務</p>
            <p class="dl-card__desc">使えば使うほど仕事が良くなり、人が成長<br>し、会社が賢くなる。</p>
            <p class="dl-card__meta">PDF/885KB</p>
          </div>
          <a href="assets/pdf/AI導入の完成形は自動化ではなく学習する業務.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card">
          <img src="assets/img/width_800222.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIを現場へ定着させる仕組み</p>
            <p class="dl-card__desc">導入で終わらせず、使い続け、改善し続ける</p><br>
            <p class="dl-card__meta">PDF/744KB</p>
          </div>
          <a href="assets/pdf/AIを現場に定着させる仕組み.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>





<div class="dl-card">
          <img src="assets/img/width_800mm4.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AIが定着した会社は次に人の役割を変<br>える</p>
            <p class="dl-card__desc" style="
    margin: 0 0 -1.6rem;
">作業する人から、判断し、改善する人へ。</p><br>
            <p class="dl-card__meta">PDF/738KB</p>
          </div>
          <a href="assets/pdf/AIが定着した会社は次に人の役割を変える.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>



<div class="dl-card" >
          <img src="assets/img/width_800mm10.png" alt="AIで本当に変えるべきなのは、ツールではなく仕事の仕組み" class="dl-card__thumb" loading="lazy" decoding="async" width="800" height="450" />
          <div class="dl-card__info">
            <p class="dl-card__title">AI時代に価値が上がるのは良し<br>悪しを判断できる人</p>
            <p class="dl-card__desc" style="margin: 0 0 -2.6rem;">答えを出すだけでなく、AIの結果を評価し、理由<br>を説明できる人へ</p><br>
            <p class="dl-card__meta">PDF/796KB</p>
          </div>
          <a href="assets/pdf/AI時代に価値が上がるのは良し悪しを判断できる人.pdf" target="_blank" rel="noopener" class="dl-card__btn">
            ダウンロード
            <img src="assets/img/9c87db64-c705-4723-bef3-d3877fa28138.webp" alt="" style="width: 16px; height: 16px;" loading="lazy" decoding="async" width="800" height="800" />
          </a>
</div>


      </div>
      <script>
        // Newest document first. The cards above stay in the order they were written
        // (oldest first, new ones added at the bottom); this only shows them in
        // reverse, so the last card added appears at the top. Without JavaScript
        // the original order shows.
        (function () {
          var box = document.getElementById("dl-scroll");
          if (!box) return;
          Array.prototype.slice.call(box.children).filter(function (el) {
            return el.classList.contains("dl-card");
          }).reverse().forEach(function (card) { box.appendChild(card); });
        })();
      </script>
      <div class="dl-scrollbar" id="dl-scrollbar">
        <div class="dl-scrollbar__thumb" id="dl-thumb"></div>
      </div>
      </div>
      <a href="/#contact" class="dl-panel__notice">
        <span class="dl-panel__notice-icon">!</span>
        その他の資料やご不明点がございましたら、お気軽にお問い合わせください
      </a>
    </div>
    </div>

    <!-- Right: Sidebar -->
    <aside class="dl-sidebar">

      <!-- ── Search box ── -->
      <div class="dl-search">
        <label for="dl-search-input" class="blog-post__title--sr" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">資料を検索</label>
        <input type="search" id="dl-search-input" class="dl-search__input" placeholder="資料を検索（例：AI、BPO、人材、組織）" autocomplete="off" />
        <button type="button" class="dl-search__clear" id="dl-search-clear" aria-label="検索をクリア" hidden>×</button>
      </div>

      <!-- Merits -->
      <div class="dl-merits">
        <div class="dl-merits__head">資料ダウンロードのメリット</div>
        <ul class="dl-merits__list">
          <li class="dl-merits__item">
            <img src="assets/img/cacb3930-f2a0-4c51-a120-b09b169a4851.webp" alt="" class="dl-merits__icon" loading="lazy" decoding="async" width="800" height="800" />
            <div class="dl-merits__body">
              <strong>サービス内容を詳しく理解できる</strong>
              <span>各サービスの特徴や強みを詳しく<br />ご確認いただけます。</span>
            </div>
          </li>
          <li class="dl-merits__item">
            <img src="assets/img/d24756c1-608c-4f9b-a6c0-7931d2f4f8c9.webp" alt="" class="dl-merits__icon" loading="lazy" decoding="async" width="749" height="800" />
            <div class="dl-merits__body">
              <strong>導入事例から成果をイメージ</strong>
              <span>実際の事例を通じて、導入後の効果を<br />具体的に把握できます。</span>
            </div>
          </li>
          <li class="dl-merits__item">
            <img src="assets/img/b59b74f3-a9ff-4188-80e6-3913ccbf1cb2.webp" alt="" class="dl-merits__icon" loading="lazy" decoding="async" width="657" height="800" />
            <div class="dl-merits__body">
              <strong>検討をスムーズに進められる</strong>
              <span>比較検討や社内稟議の資料として<br />ご活用いただけます。</span>
            </div>
          </li>
          <li class="dl-merits__item">
            <img src="assets/img/6369fc6a-3bf6-4295-9cc8-4f66cc301a18.webp" alt="" class="dl-merits__icon" loading="lazy" decoding="async" width="800" height="800" />
            <div class="dl-merits__body">
              <strong>いつでも自由にダウンロード</strong>
              <span>お好きな時間に、すぐに資料を<br />ダウンロードいただけます。</span>
            </div>
          </li>
        </ul>
      </div>
 
      <!-- Myanmar CTA card -->
      <div class="dl-sidebar-cta">
        <img src="assets/img/uri_ifs___M_udNq4QUo4H9V2Dwz57bjkSbSM7n5L5NYbOnl6LDudbw.webp" alt="ミャンマー" class="dl-sidebar-cta__bg" loading="lazy" decoding="async" width="800" height="530" />
        <div class="dl-sidebar-cta__content">
          <p class="dl-sidebar-cta__text" style="text-align: left;">
            ミャンマー・日本のリソースを<br>最適に組み合わせ、<br>業務改革を支援します。
          </p>
          <a href="/#services" class="dl-sidebar-cta__btn">サービス一覧を見る <span>›</span></a>
        </div>
      </div>

    </aside>
  </div>

  <!-- ── Contact section ── -->
  <section class="dl-contact">
    <h2 class="dl-contact__title">お急ぎの方はこちらからもご連絡いただけます</h2>
    <div class="dl-contact__cards">

      <div class="dl-contact__card">
        <img src="assets/img/t.webp" alt="電話" class="dl-contact__icon" loading="lazy" decoding="async" width="196" height="200" />
        <div>
          <p class="dl-contact__label">電話で相談する</p>
          <p class="dl-contact__hours">平日 10:00〜17:00</p>
          <p class="dl-contact__value"><a href="tel:+81822096669" class="contact-tel">(082)209-6669</a></p>
        </div>
      </div>

      <div class="dl-contact__card">
        <img src="assets/img/t (1).webp" alt="メール" class="dl-contact__icon" loading="lazy" decoding="async" width="200" height="143" />
        <div>
          <p class="dl-contact__label">メールで相談する</p>
       
          <a href="mailto:info@acan-sol.com" class="dl-contact__link">info@acan-sol.com</a>
        </div>
      </div>

    </div>
  </section>

  <!-- ── Footer ── -->
  <?php include 'footer.php'; ?>

  <script src="assets/js/main.js" defer></script>
  <script>
    // ── Pagination + Full-List Scroll ──
    // All documents stay inside the scroll box so the gold scrollbar scrolls
    // through every card (newest first, after the reverse script above). The
    // pager bar shows 10 documents per page; clicking ‹ › jumps the scroll box
    // to that page, and scrolling manually updates the pager bar to match.
    (function () {
      "use strict";
      var PER_PAGE = 10;
      var STORE = "acan_dl_pager";
      var body = document.querySelector(".dl-body");
      var box = document.getElementById("dl-scroll");
      var info = document.getElementById("dl-pager-info");
      if (!body || !box || !info) return;
      var page = 1;
      var ignoreScrollUntil = 0;

      // Every .dl-card still inside the box, except any hidden by the search.
      // The pager counts, numbers, and scroll-sync below all work off this.
      function getCards() {
        return Array.prototype.filter.call(box.children, function (el) {
          return el.classList.contains("dl-card") && !el.classList.contains("is-search-hidden");
        });
      }
      function getAllCards() {
        return Array.prototype.filter.call(box.children, function (el) {
          return el.classList.contains("dl-card");
        });
      }
      function make(tag, cls, text) {
        var el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text != null) el.textContent = text;
        return el;
      }
      // role: "prev" / "next"; target 0 = disabled (first / last page)
      function arrow(role, target, label, symbol) {
        var b = make("button", "dl-pager__btn");
        b.type = "button";
        b.setAttribute("data-role", role);
        b.setAttribute("aria-label", label);
        if (target > 0) b.setAttribute("data-page", target); else b.disabled = true;
        b.appendChild(make("span", "dl-pager__arrow", symbol));
        return b;
      }
      function itemScrollTop(item) {
        var boxRect = box.getBoundingClientRect();
        var itemRect = item.getBoundingClientRect();
        return box.scrollTop + (itemRect.top - boxRect.top);
      }

      function renderBar(cards) {
        var total = Math.max(1, Math.ceil(cards.length / PER_PAGE));
        page = Math.min(Math.max(1, page), total);
        var first = (page - 1) * PER_PAGE;
        var last = Math.min(first + PER_PAGE, cards.length);

        // 全37件中 1〜10件を表示   ‹ 1 / 4 ›
        info.textContent = "";
        var count = make("span", "dl-pager-info__count");
        count.appendChild(document.createTextNode("全"));
        count.appendChild(make("strong", "", String(cards.length)));
        count.appendChild(document.createTextNode("件中"));
        count.appendChild(make("strong", "", cards.length ? (first + 1) + "〜" + last : "0"));
        count.appendChild(document.createTextNode("件を表示"));
        info.appendChild(count);

        var mini = make("span", "dl-pager-info__nav");
        mini.appendChild(arrow("prev", page > 1 ? page - 1 : 0, "前のページ", "‹"));
        mini.appendChild(make("span", "", page + " / " + total));
        mini.appendChild(arrow("next", page < total ? page + 1 : 0, "次のページ", "›"));
        info.appendChild(mini);
        info.hidden = false;

        try { sessionStorage.setItem(STORE, String(page)); } catch (e) {}
      }

      function jumpToPage(targetPage) {
        var cards = getCards();
        var total = Math.max(1, Math.ceil(cards.length / PER_PAGE));
        page = Math.min(Math.max(1, targetPage), total);
        var first = (page - 1) * PER_PAGE;
        var maxScroll = Math.max(0, box.scrollHeight - box.clientHeight);
        var targetTop = (first === 0 || !cards[first])
          ? 0
          : Math.min(maxScroll, Math.max(0, itemScrollTop(cards[first])));

        ignoreScrollUntil = Date.now() + 120;
        box.scrollTop = targetTop;
        box.dispatchEvent(new Event("scroll"));
        renderBar(cards);
      }

      info.addEventListener("click", function (e) {
        var b = e.target.closest("[data-page]");
        if (!b) return;
        var role = b.getAttribute("data-role");
        jumpToPage(parseInt(b.getAttribute("data-page"), 10));
        // The arrows were rebuilt: keep keyboard focus on the same one (or the
        // other one when this end is reached)
        var again = info.querySelector('[data-role="' + role + '"]:not(:disabled)') ||
                    info.querySelector("[data-page]");
        if (again) { try { again.focus({ preventScroll: true }); } catch (e2) { again.focus(); } }
      });

      box.addEventListener("scroll", function () {
        if (Date.now() < ignoreScrollUntil) return;
        var cards = getCards();
        var total = Math.max(1, Math.ceil(cards.length / PER_PAGE));
        var maxScroll = Math.max(0, box.scrollHeight - box.clientHeight);
        var detected = 1;
        if (maxScroll > 0) {
          if (box.scrollTop >= maxScroll - 6) {
            detected = total;
          } else {
            var topIdx = 0;
            for (var i = 0; i < cards.length; i++) {
              if (itemScrollTop(cards[i]) >= box.scrollTop - 24) {
                topIdx = i;
                break;
              }
            }
            detected = Math.min(total, Math.floor(topIdx / PER_PAGE) + 1);
          }
        }
        if (detected !== page) {
          page = detected;
          renderBar(cards);
        }
      });

      // Coming back (Back button / reload): restore the page
      var how = "";
      try { how = performance.getEntriesByType("navigation")[0].type; } catch (e) {}
      body.classList.add("is-paged");
      if (how === "back_forward" || how === "reload") {
        try { page = parseInt(sessionStorage.getItem(STORE), 10) || 1; } catch (e) {}
      }
      if (page > 1) {
        jumpToPage(page);
      } else {
        renderBar(getCards());
      }

      // ── Search ──
      // Hides cards whose title or description does not contain the query
      // (case-insensitive, trimmed). The pager re-counts from the visible
      // cards. Clearing the search shows every card again.
      var searchEl = document.getElementById("dl-search-input");
      var clearEl = document.getElementById("dl-search-clear");
      var emptyEl = document.getElementById("dl-search-empty");
      if (searchEl && clearEl && emptyEl) {
        function textOf(card) {
          var t = card.querySelector(".dl-card__title");
          var d = card.querySelector(".dl-card__desc");
          return ((t ? t.textContent : "") + " " + (d ? d.textContent : "")).toLowerCase();
        }
        function runSearch() {
          var q = (searchEl.value || "").trim().toLowerCase();
          clearEl.hidden = !q;
          var all = getAllCards();
          if (!q) {
            all.forEach(function (c) { c.classList.remove("is-search-hidden"); });
          } else {
            all.forEach(function (c) {
              if (textOf(c).indexOf(q) >= 0) c.classList.remove("is-search-hidden");
              else c.classList.add("is-search-hidden");
            });
          }
          var visible = getCards();
          emptyEl.hidden = visible.length > 0;
          // No results: hide the page bar; otherwise re-count from page 1
          if (visible.length === 0) {
            info.hidden = true;
            box.scrollTop = 0;
          } else {
            info.hidden = false;
            page = 1;
            ignoreScrollUntil = Date.now() + 120;
            box.scrollTop = 0;
            renderBar(visible);
          }
        }
        searchEl.addEventListener("input", runSearch);
        clearEl.addEventListener("click", function () {
          searchEl.value = "";
          runSearch();
          searchEl.focus();
        });
      }
    })();
  </script>
</body>
</html>