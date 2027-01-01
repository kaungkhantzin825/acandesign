<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" />
  <?php $seo = [
    'title'       => 'BLOG | A CAN SOLUTIONS',
    'description' => 'A CAN SOLUTIONSのBLOG記事一覧。BPO/KPO活用ガイド、AI×BPO/KPO、ミャンマーアウトソーシングに関する記事をご紹介します。',
    'path'        => '/blog-page',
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

    @media (min-width: 768px) {
    .blog-card__content {
        order: 0;
        position: relative;
        display: grid;
        grid-template-columns: 100px 1fr;
        grid-template-rows: auto auto 1fr;
        column-gap: 1.5rem;
       row-gap: 0rem !important; 
        align-items: start;
        min-width: 0;
        flex: 1;
    }
}

    img { max-width: 100%; height: auto; display: block; }
    a { color: inherit; }

    /* ══════════════════════════════
       HERO
    ══════════════════════════════ */
    /* Text over background image (Canva: HPデザインリニューアル p.6).
       Sizes use container units so the copy scales with the image. */
    .dl-hero {
      width: 86%;
      margin: 0 auto;
      background: #ffffff url("assets/img/blog-hero-bg.webp") no-repeat center top / 100% auto;
      aspect-ratio: 1300 / 455;
      container-type: inline-size;
    }

    .dl-hero__content {
      padding: 2.9cqw 0 0 23.1%;
    }

    .dl-hero__label {
      margin: 0;
      font-size: 2.45cqw;
      font-weight: 700;
      line-height: 1.3;
      letter-spacing: 0.01em;
      color: #12499e;
    }

    .dl-hero__title {
      margin: 0;
      font-size: 2.15cqw;
      font-weight: 700;
      line-height: 1.4;
      color: #000000;
    }

    .dl-hero__desc {
      margin: 6.6cqw 0 0;
      font-size: max(12px, 1.1cqw);
      font-weight: 700;
      line-height: 1.6;
      color: #000000;
    }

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
       DOWNLOAD LIST PANEL
    ══════════════════════════════ */
    .dl-panel {
      background: #fff;
      border: 1.5px solid black;
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .dl-panel__head {
      padding: 9px 1.4rem 0;
      font-size: 1.1rem;
      font-weight: 700;
      color: #1a1a2e;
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
      overflow-anchor: none;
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
      height: 40px !important;
      background: #c4944b;
      border-radius: 4px;
      top: 0;
      cursor: grab;
      transition: background 0.2s;
    }

    .dl-scrollbar__thumb:active { cursor: grabbing; }
    .dl-scrollbar__thumb:hover { background: #a07030; }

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
      font-size: 13px;
      font-weight: 700;
      color: #1a1a2e;
      margin: 0 0 0.4rem;
      line-height: 1.4;
    }

    .dl-card__desc {
      font-family: "Anonymous Pro", monospace;
      font-size: 10px;
      color: #555e72;
      margin: 0 0 0.4rem;
      line-height: 1.65;
    }

    .dl-card__meta {
      font-size: 0.75rem;
      color: #9ca3af;
      font-family: "Roboto Mono", monospace;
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

    /* ══════════════════════════════
       COMPACT BLOG CARD (panel list only — home page cards untouched)
    ══════════════════════════════ */
    /* Canva: every post is its own outlined, rounded card stacked inside the
       scroll box (not a flat divided list). */
    .dl-panel .blog-list {
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
      margin-top: 0;
      padding: 0.6rem 1.7rem 0.6rem 0.6rem;  /* right gutter clears the scrollbar */
    }

    .dl-panel .blog-card {
      border-radius: 8px;
      border: 1px solid #3a3a3a;
      padding: 0.35rem 0.6rem 0.35rem 0.35rem;
      background: #fff;
      transition: box-shadow 0.2s, border-color 0.2s;
    }

    .dl-panel .blog-card:last-child { border-bottom: 1px solid #3a3a3a; }

    .dl-panel .blog-card:hover {
      transform: none;
      box-shadow: 0 2px 10px rgba(18, 73, 158, 0.12);
      border-color: #12499e;
    }

    .dl-panel .blog-card__link { gap: 0.9rem; }

    .dl-panel .blog-card__image {
      width: 180px;
      min-width: 180px;
      height: 82px;
      border-radius: 4px;
    }

    .dl-panel .blog-card__header { padding-top: 0; }

    .dl-panel .blog-card__date { font-size: 0.72rem; }

    .dl-panel .blog-card__title {
      font-size: 13px;
      line-height: 1.5;
      text-align: center;
      font-weight: 700;
      margin-left: -34px;
    }

    .dl-panel .blog-card__category {
      font-size: 7px;
      padding: 0.15rem 0.5rem;
    }

    .dl-panel .blog-card__tags {
      gap: 0.2rem;
      margin-top: 0.2rem;
    }

    .dl-panel .blog-card__tag {
      display: inline-flex;
      align-items: center;
      font-size: 5.6px;
      font-weight: 700;
      color: #12499e;
      background: #fff;
      border-radius: 999px;
      padding: 0.06rem 0.35rem;
    }

    /* ══════════════════════════════
       CATEGORY FILTER (BLOG)
    ══════════════════════════════ */
    .blog-filter-tabs {
      width: 100%;
      max-width: none;
      margin: 0.5rem 0 0.75rem;
      display: flex;
      flex-wrap: wrap;
      gap: 0.4rem;
    }

    .blog-filter-tab {
      font-family: "Noto Sans JP", sans-serif;
      font-size: 0.78rem;
      font-weight: 700;
      color: #374151;
      background: #fff;
      border: 1px solid #d1d5db;
      border-radius: 0;
      padding: 0.4rem 0.85rem;
      cursor: pointer;
      transition: background 0.15s, color 0.15s, border-color 0.15s;
      white-space: nowrap;
    }

    .blog-filter-tab:hover { background: #f0f4ff; border-color: #12499e; color: #12499e; }

    .blog-filter-tab.is-active {
      background: #12499e;
      color: #fff;
      border-color: #12499e;
    }

    .blog-category-box {
      background: #f5f6f8;
      padding: 1.25rem 1.5rem;
      border-radius: 8px;
      width: 100%;
      margin-top: 0;      /* the search box above now carries the top offset */
    }

    .blog-category-box__head {
      color: #12499e;
      font-size: 15px;
      font-family: "Noto Sans JP", sans-serif;
      font-weight: 700;
      margin-bottom: 0.6rem;
    }

    .blog-category-list {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .blog-category-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      background: none;
      border: none;
      padding: 0.75rem 0.1rem;
      font-family: "Noto Sans JP", sans-serif;
      font-size: 0.88rem;
      font-weight: 500;
      color: #1a1a2e;
      text-align: left;
      cursor: pointer;
      transition: color 0.15s;
    }


    .blog-category-item span {
      font-size: 1rem;
      color: #1a1a2e;
    }

    .blog-category-item:hover,
    .blog-category-item.is-active {
      color: #1a1a2e;
      font-weight: 700;
    }

    .blog-card[hidden] { display: none !important; }
    .blog-card.is-search-hidden { display: none !important; }

    /* ══════════════════════════════
       SEARCH BOX — lives in the sidebar, above the カテゴリ box. Filters
       posts by title and tag text, combined with the category filter
       (intersection). Hiding a card only sets a class; the HTML keeps every
       post so search engines still see the full list.
    ══════════════════════════════ */
    .blog-search {
      position: relative;
      margin-top: 95px;   /* align with the top of the list panel on desktop */
      margin-bottom: 0.9rem;
    }
    .blog-search__input {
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
    .blog-search__input::placeholder { color: #9ca3af; }
    .blog-search__input:focus {
      outline: none;
      border-color: #12499e;
      box-shadow: 0 0 0 3px rgba(18, 73, 158, 0.12);
    }
    .blog-search__clear {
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
    .blog-search__clear:hover { background: #d1d5db; color: #374151; }
    .blog-search__clear[hidden] { display: none; }

    .blog-search-empty {
      padding: 3rem 1.4rem;
      text-align: center;
      color: #6b7280;
      font-size: 0.88rem;
      line-height: 1.6;
    }
    .blog-search-empty[hidden] { display: none; }
    .blog-search-empty strong {
      display: block;
      font-size: 0.95rem;
      font-weight: 700;
      color: #1a1a2e;
      margin-bottom: 0.3rem;
    }

    /* ══════════════════════════════
       PAGINATION — switched on by the script at the end of the page
       (.dl-body.is-paged). All posts stay in the scroll box so the gold
       scrollbar scrolls through every post; ‹ › jumps between pages and
       manual scrolling keeps the page indicator in sync.
    ══════════════════════════════ */

    /* Count bar between the tabs and the box */
    .blog-pager-info {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      height: 30px;
      margin: -0.25rem 0 0.5rem;
      font-size: 0.78rem;
      color: #6b7280;
    }
    .blog-pager-info[hidden] { display: none; }
    .blog-pager-info strong {
      color: #12499e;
      font-family: "Roboto Mono", monospace;
      font-weight: 700;
      margin: 0 0.15em;
    }
    .blog-pager-info__nav {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      font-family: "Roboto Mono", monospace;
      font-size: 0.75rem;
      color: #374151;
      white-space: nowrap;
    }

    /* ‹ › page arrows — square, same look as the category tabs */
    .blog-pager__btn {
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
    .blog-pager__btn:hover:not(:disabled) {
      background: #f0f4ff;
      border-color: #12499e;
      color: #12499e;
    }
    .blog-pager__btn:disabled { opacity: 0.35; cursor: default; }
    .blog-pager__arrow { font-size: 1.1rem; line-height: 1; }

    /* Sidebar CTA image card */
    .dl-sidebar-cta {
      border-radius: 8px;
      overflow: hidden;
      position: relative;
      min-height: 185px;
      margin-top: 118px;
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
       MAIN COLUMN (breadcrumb + filter + panel)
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

    .dl-contact__icon { width: 71px;  flex-shrink: 0; object-fit: contain; }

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
    }

    /* Small laptops: shrink the fixed side margin so both columns fit. */
    @media (max-width: 1300px) {
      .dl-main-col { margin-left: 0; }
      .dl-sidebar { flex-basis: 320px; }
    }

    /* Tablets: the copy collides with the hero artwork and the sidebar no
       longer fits beside the list, so switch to the stacked layout. */
    @media (max-width: 1023px) {
      /* Banner is too short for the copy: let it grow, show the laptop side
         and fade the left to white so the text stays legible. */
      .dl-hero {
        aspect-ratio: auto;
        background-image:
          linear-gradient(90deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 55%, rgba(255, 255, 255, 0.3) 100%),
          url("assets/img/blog-hero-bg.webp");
        background-size: cover, cover;
        background-position: center, 80% 20%;
      }
      .dl-hero__content { padding: 1.75rem 1.25rem 2rem; }
      .dl-hero__label { font-size: 1.6rem; }
      .dl-hero__title { font-size: 1.4rem; }
      .dl-hero__desc { margin-top: 1rem; font-size: 0.85rem; max-width: 34em; }
      .dl-hero__desc br { display: none; }

      /* Main column */
      .dl-main-col {
        width: 100%;
        margin-left: 0;
        flex: none;  /* the 697px basis became a fixed height once .dl-body stacks */
      }

      /* Breadcrumb */
      .dl-breadcrumb { width: 100%; margin: 0; }

      /* Body — stack panel + sidebar vertically */
      .dl-body {
        flex-direction: column;
        width: 92%;
        gap: 1rem;
        align-items: stretch;
      }

      /* Sidebar */
      .dl-sidebar { width: 100%; flex-basis: auto; }
      .blog-search { margin-top: 0; }  /* stacked layout: no top offset */
      .blog-category-box { width: 100%; box-sizing: border-box; margin-top: 0; }
      .dl-sidebar-cta { width: 100%; margin-top: 0; }
      .blog-filter-tabs { width: 100%; margin: 0.75rem 0 1rem; }
    }

    /* Desktop: the count bar pushes the list panel down 34px, so move the
       sidebar's search box down by the same amount to keep tops level. */
    @media (min-width: 1024px) {
      .dl-body.is-paged .blog-search { margin-top: calc(95px + 34px); }
    }

    @media (max-width: 768px) {
      .dl-hero { width: 100%; }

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
      .dl-panel .blog-list { padding: 0.5rem 1.4rem 0.5rem 0.4rem; }
      .dl-panel .blog-card__image { order: -1; width: 100%; min-width: 0; height: 120px; }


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
      .dl-panel .blog-card__title {
        margin-left: 0;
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
  <section class="dl-hero">
    <div class="dl-hero__content">
      <p class="dl-hero__label">BLOG</p>
      <h1 class="dl-hero__title">ブログ</h1>
      <p class="dl-hero__desc">
        AI・BPO・KPO、ミャンマーのビジネス環境や<br />人材活用に関する最新情報、そして弊社の取り組み<br />を発信しています。
      </p>
    </div>
  </section>

  <!-- ── Main Body ── -->
  <div class="dl-body">

    <!-- Left column: Breadcrumb + Filter + Blog list -->
    <div class="dl-main-col">

      <!-- ── Breadcrumb ── -->
      <nav class="dl-breadcrumb" aria-label="Breadcrumb">
        <a href="/">HOME</a> &rsaquo; BLOG
      </nav>

      <!-- ── Category Filter Tabs ── -->
      <div class="blog-filter-tabs">
        <button type="button" class="blog-filter-tab is-active" data-filter="all">すべて</button>
        <button type="button" class="blog-filter-tab" data-filter="bpo-kpo">BPO/KPO活用ガイド</button>
        <button type="button" class="blog-filter-tab" data-filter="ai-bpo">AI × BPO/KPO</button>
        <button type="button" class="blog-filter-tab" data-filter="myanmar">ミャンマーアウトソーシング</button>
        <button type="button" class="blog-filter-tab" data-filter="sunday-column">日曜コラム</button>
      </div>

      <!-- ── Post count + page arrows (filled by the pagination script) ── -->
      <div class="blog-pager-info" id="blog-pager-info" aria-live="polite" hidden></div>

      <!-- Left: Blog list -->
      <div class="dl-panel">
      <div class="dl-scroll-wrapper">
      <div class="dl-panel__scroll" id="dl-scroll">
        <ul class="blog-list" role="list">
          <!-- Search empty state (hidden until a search returns no matches) -->
          <li class="blog-search-empty" id="blog-search-empty" hidden>
            <strong>該当する記事が見つかりません</strong>
            別のキーワードでお試しください。
          </li>
          <li class="blog-card" data-cat="bpo-kpo">
            <a href="management" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-1.webp" alt="Outsourcing" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-06-15">2026/6/15</time>
                </div>
                <h3 class="blog-card__title">人材不足時代の経営戦略 - なぜ今、<br />BPO/KPO活用企業が競争力を高めているのか</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <br>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#アウトソーシング</span>
                  <span class="blog-card__tag">#人材不足</span>
                  <span class="blog-card__tag">#生産性向上</span>
                  <span class="blog-card__tag">#経営戦略</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="bpo-kpo">
            <a href="business" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blg-image.webp" alt="BPO業務選定" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-06-15">2026/6/15</time>
                </div>
                <h3 class="blog-card__title">どの業務をBPO化すべきか？失敗しない業務<br />選定のポイント</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#アウトソーシング</span>
                  <span class="blog-card__tag">#業務効率化</span>
                  <span class="blog-card__tag">#人材不足</span>
                  <span class="blog-card__tag">#バックオフィス改革</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="bpo-kpo">
            <a href="companies" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/3blog.webp" alt="BPO導入失敗" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-06-21">2026/6/21</time>
                </div>
                <h3 class="blog-card__title">BPO導入で失敗する企業の共通点<br />成功企業との違いから学ぶアウトソーシング活用術</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#アウトソーシング</span>
                  <span class="blog-card__tag">#業務効率化</span>
                  <span class="blog-card__tag">#人材不足</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#コスト削減</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="bpo-kpo">
            <a href="bpo" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-6.webp" alt="海外BPO比較" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-06-25">2026/6/25</time>
                </div>
                <h3 class="blog-card__title">海外BPO（ミャンマー・ベトナム・フィリピン）<br />を比較してみた</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#海外人材活用</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#アウトソーシング</span>
                  <span class="blog-card__tag">#人材不足</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#ベトナムBPO</span>
                  <span class="blog-card__tag">#フィリピンBPO</span>
                  <span class="blog-card__tag">#AI活用</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="necessary" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-5.webp" alt="AI時代のBPO/KPO" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-06-25">2026/6/25</time>
                </div>
                <h3 class="blog-card__title">AI時代のBPO/KPO<br />人は不要になるのか、それとも「より必要」になるのか？</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#プロンプトエンジニアリング</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#業務効率化</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="blog" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-8.webp" alt="AIアノテーション" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-06">2026/7/6</time>
                </div>
                <h3 class="blog-card__title">AIアノテーションとは？<br />AIの精度を左右する「見えない仕事」を解説</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#AI</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#訓練データ</span>
                  <span class="blog-card__tag">#データラベリング</span>
                  <span class="blog-card__tag">#機械学習</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AI品質</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="post" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-10.webp" alt="AI学習データ作成" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-06">2026/7/6</time>
                </div>
                <h3 class="blog-card__title">AI学習データ作成とは？<br />高品質なデータがAIの未来を変える理由</h3>
                <div class="blog-card__category">AI×BPO /KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#訓練データ</span>
                  <span class="blog-card__tag">#データクリーニング</span>
                  <span class="blog-card__tag">#機械学習</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#データ品質</span>
                  <span class="blog-card__tag">#プロンプトエンジニアリング</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="genai-tips" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/ai-11.webp" alt="生成AI導入のポイント" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-11">2026/7/11</time>
                </div>
                <h3 class="blog-card__title">生成AIを導入したのに成果が出ない理由<br />〜AIを「使える仕組み」にする3つのポイント〜</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#ChatGPT</span>
                  <span class="blog-card__tag">#AIツール</span>
                  <span class="blog-card__tag">#AI導入</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#プロンプト活用</span>
                  <span class="blog-card__tag">#AI活用推進</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="ai-agent" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/ai-22.webp" alt="AIエージェントとは" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-11">2026/7/11</time>
                </div>
                <h3 class="blog-card__title">AIエージェントとは？<br />生成AIとの違いをわかりやすく解説</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#ChatGPT</span>
                  <span class="blog-card__tag">#AI活用</span>
                  <span class="blog-card__tag">#業務自動化</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AI</span>
                  <span class="blog-card__tag">#AIエージェント</span>
                  <span class="blog-card__tag">#プロンプト活用</span>
                  <span class="blog-card__tag">#AI企業事例</span>
                  <span class="blog-card__tag">#タスク自動化</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="ocr-dx" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-new3.webp" alt="AI×OCRで紙業務自動化" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-15">2026/7/15</time>
                </div>
                <h3 class="blog-card__title">AI×OCRで紙業務はどこまで自動化できるのか？<br />〜請求書・レシート・契約書のDX最前線〜</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#OCR</span>
                  <span class="blog-card__tag">#AI OCR</span>
                  <span class="blog-card__tag">#DX</span>
                  <span class="blog-card__tag">#業務自動化</span>
                  <span class="blog-card__tag">#請求書処理</span>
                  <span class="blog-card__tag">#レシートOCR</span>
                  <span class="blog-card__tag">#契約書管理</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#データ入力</span>
                  <span class="blog-card__tag">#OCRチェック</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#品質保証</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="llm-eval" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/new-blog-4.webp" alt="AI品質評価LLM Evaluation" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-20">2026/7/20</time>
                </div>
                <h3 class="blog-card__title">なぜAIだけでは品質を保証できないのか？<br />AI品質評価（LLM Evaluation）の重要性とは</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI品質評価</span>
                  <span class="blog-card__tag">#LLM Evaluation</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#ChatGPT</span>
                  <span class="blog-card__tag">#AI運用</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#プロンプト開発</span>
                  <span class="blog-card__tag">#品質保証</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#DX推進</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="ai-human-jobs" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/newblog-66.webp" alt="AI時代でも人が担う仕事" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-20">2026/7/20</time>
                </div>
                <h3 class="blog-card__title">AI時代でも人が担う仕事とは？<br />なくなる仕事・進化する仕事を考える</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI時代</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#AIエージェント</span>
                  <span class="blog-card__tag">#Human in the Loop</span>
                  <span class="blog-card__tag">#AI品質評価</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#業務改善</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="ai-bpo">
            <a href="ai-bpo-roles" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/s.webp" alt="AI×BPO役割分担" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-25">2026/7/25</time>
                </div>
                <h3 class="blog-card__title">AI×BPOが企業の競争力を変える<br />人とAIの最適な役割分担とは？</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#AIエージェント</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI品質評価</span>
                  <span class="blog-card__tag">#OCR</span>
                  <span class="blog-card__tag">#業務効率化</span>
                  <span class="blog-card__tag">#DX推進</span>
                  <span class="blog-card__tag">#Human in the loop</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="myanmar">
            <a href="myanmar-outsourcing" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/s3.webp" alt="ミャンマーアウトソーシング" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-25">2026/7/25</time>
                </div>
                <h3 class="blog-card__title">なぜ今、ミャンマーなのか？<br />AI時代に注目される新しいアウトソーシング拠点</h3>
                <div class="blog-card__category">ミャンマーアウトソーシング</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#ミャンマー</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AIアウトソーシング</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#海外人材</span>
                  <span class="blog-card__tag">#オフショア開発</span>
                  <span class="blog-card__tag">#日本品質</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#DX推進</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="myanmar">
            <a href="myanmar-talent" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/s2.webp" alt="ミャンマー人材の可能性" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-07-25">2026/7/25</time>
                </div>
                <h3 class="blog-card__title">ミャンマー人材の可能性<br />10年間で確信した「学び続ける力」とは</h3>
                <div class="blog-card__category">ミャンマーアウトソーシング</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#ミャンマー人材</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#AI人材</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#日本品質</span>
                  <span class="blog-card__tag">#オフショア開発</span>
                  <span class="blog-card__tag">#学び続ける力</span>
                  <span class="blog-card__tag">#DX推進</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="myanmar">
            <a href="japan-quality" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_800_12.webp" alt="日本品質を海外で実現するには？" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-02">2026/8/2</time>
                </div>
                <h3 class="blog-card__title">日本品質を海外で実現するには？<br />品質管理の仕組みづくりとチーム育成の考え方</h3>
                <div class="blog-card__category">ミャンマーアウトソーシング</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#日本品質</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#ミャンマー</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#ダブルチェック</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#AI品質保証</span>
                  <span class="blog-card__tag">#AIアノテーション</span>
                  <span class="blog-card__tag">#DX推進</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="myanmar">
            <a href="outsourcing" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/newblog-8.webp" alt="海外アウトソーシング選定ポイント" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-09">2026/8/9</time>
                </div>
                <h3 class="blog-card__title">海外アウトソーシングは「安さ」で選ぶべきではない<br />本当に見るべき5つのポイント</h3>
                <div class="blog-card__category">ミャンマーアウトソーシング</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#海外アウトソーシング</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#BPO調達</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#コスト削減</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#BCP</span>
                  <span class="blog-card__tag">#AIxBPO</span>
                </div>
              </div>
            </a>
          </li>

          <li class="blog-card" data-cat="myanmar">
            <a href="quality" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-new-2.webp" alt="日本とミャンマー、二つのチームで品質をつくる" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-15">2026/8/15</time>
                </div>
                <h3 class="blog-card__title">日本とミャンマー、二つのチームで品質をつくる<br />海外BPOにおける「日本の役割」とは</h3>
                <div class="blog-card__category">ミャンマーアウトソーシング</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#導入</span>
                  <span class="blog-card__tag">#日本品質</span>
                  <span class="blog-card__tag">#業務設計</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#海外アウトソーシング</span>
                  <span class="blog-card__tag">#オフショア</span>
                </div>
              </div>
            </a>
          </li>

           <li class="blog-card" data-cat="myanmar">
            <a href="bpocompany" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/blog-page5.webp" alt="BPOは「丸投げ」では成功しない　業務移管を成功させる最初の30日間とは？" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-26">2026/8/26</time>
                </div>
                <h3 class="blog-card__title">BPOは「丸投げ」では成功しない<br />業務移管を成功させる最初の30日間とは？</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#BPO導入</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#業務移管</span>
                  <span class="blog-card__tag">#BPO立ち上げ</span>
                  <span class="blog-card__tag">#トライアル</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#業務標準化</span>
                  <span class="blog-card__tag">#マニュアル作成</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#AI×BPO</span>
                  <span class="blog-card__tag">#アウトソーシング</span>
                </div>
              </div>
            </a>
          </li>




            <li class="blog-card" data-cat="myanmar">
            <a href="bpo-post" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_blog5.webp" alt="BPO導入後、どこまで任せるべきか？「作業代行」から「自走するチーム」へ育てる方法" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-30">2026/8/30</time>
                </div>
                <h3 class="blog-card__title">BPO導入後、どこまで任せるべきか？<br />「作業代行」から「自走するチーム」へ育てる方法</h3>
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#BPO運用</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#自走型チーム</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#AI×BPO</span>
                  <span class="blog-card__tag">#生産性</span>
                </div>
              </div>
            </a>
          </li>





          
         







           <li class="blog-card" data-cat="myanmar">
            <a href="ai-page" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_166600.webp" alt="BPO導入後、どこまで任せるべきか？「作業代行」から「自走するチーム」へ育てる方法" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-08-30">2026/8/30</time>
                </div>
                <h3 class="blog-card__title">国を越えて働く全ての人へ<br>環境も言葉も違う場所で、毎日を積み重ねているあなたを、心から応援しています</h3>
                
                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#国を越えて働</span>
                  
                </div>
              </div>
            </a>
          </li>



          <li class="blog-card" data-cat="myanmar">
            <a href="blog-quality-team" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_8B0.webp" alt="BPOの品質は「人」で決まるのか？属人化しないチームをつくる5つの仕組み" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-06">2026/9/6</time>
                </div>
                <h3 class="blog-card__title">BPOの品質は「人」で決まるのか？<br>属人化しないチームをつくる5つの仕組み</h3>

                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#属人化</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#業務標準化</span>
                  <span class="blog-card__tag">#マニュアル</span>
                  <span class="blog-card__tag">#ナレッジ共有</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#ダブルチェック</span>
                  <span class="blog-card__tag">#AI×BPO</span>
                  <span class="blog-card__tag">#業務改善</span>
                </div>
              </div>
            </a>
          </li>

  <li class="blog-card" data-cat="myanmar">
            <a href="blog-quality-pbo" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_888880.webp" alt="マニュアルを作ったのにBPOがうまくいかないのはなぜ？「作業手順」より重要な業務設計とは" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-10">2026/9/10</time>
                </div>
                <h3 class="blog-card__title">マニュアルを作ったのにBPOがうまくいかないのはなぜ？</h3>

                <div class="blog-card__category">BPO/KPO活用ガイド</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#業務設計</span>
                  <span class="blog-card__tag">#業務標準化</span>
                  <span class="blog-card__tag">#マニュアル</span>
                  <span class="blog-card__tag">#判断基準</span>
                  <span class="blog-card__tag">#例外処理</span>
                  <span class="blog-card__tag">#エスカレーション</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#AI×BPO</span>
                  <span class="blog-card__tag">#AIエージェント</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#業務改善</span>
                </div>
              </div>
            </a>
          </li>

          <!-- New: 日曜コラム -->
          <li class="blog-card" data-cat="sunday-column">
            <a href="sunday-deadline" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/bb66.webp" alt="「納期に間に合わせたい」と、自分たちで動くチーム ミャンマーのメンバーを見て、改めて思ったこと" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-20">2026/9/20</time>
                </div>
                <h3 class="blog-card__title">「納期に間に合わせたい」と、自分たちで動くチーム<br>ミャンマーのメンバーを見て、改めて思ったこと</h3>

                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags"><br>
                  <span class="blog-card__tag">#海外BPO</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#ミャンマー人材</span>
                  <span class="blog-card__tag">#海外アウトソーシング</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#チームマネジメント</span>
                  <span class="blog-card__tag">#納期管理</span>
                </div>
              </div>
            </a>
          </li>

          <!-- New: 日曜コラム -->
          <li class="blog-card" data-cat="sunday-column">
            <a href="sunday-salary" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/bb77.webp" alt="「この給料をもらっていて大丈夫ですか？」 あるメンバーの一言から、改めて考えたこと" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-20">2026/9/20</time>
                </div>
                <h3 class="blog-card__title">「この給料をもらっていて大丈夫ですか？」<br>あるメンバーの一言から、改めて考えたこと</h3>

                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#組織づくり</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#ミャンマー人材</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#マネジメント</span>
                  <span class="blog-card__tag">#企業文化</span>
                  <span class="blog-card__tag">#成長</span>
                  <span class="blog-card__tag">#コミュニケーション</span>
                </div>
              </div>
            </a>
          </li>

          <!-- New: AI × BPO/KPO -->
          <li class="blog-card" data-cat="ai-bpo">
            <a href="ai-learning-loop" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/bb8.webp" alt="AIの間違いを、会社の学びに変える 「なぜ直したのか」を残すと業務はどう変わるのか？" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-22">2026/9/22</time>
                </div>
                <h3 class="blog-card__title">AIの間違いを、会社の学びに変える<br>「なぜ直したのか」を残すと業務はどう変わるのか？</h3>

                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI品質管理</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#AI運用</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#ナレッジ管理</span>
                  <span class="blog-card__tag">#業務改善</span>
                  <span class="blog-card__tag">#Human in the Loop</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#AI学習データ</span>
                  <span class="blog-card__tag">#プロンプト改善</span>
                </div>
              </div>
            </a>
          </li>




          <li class="blog-card" data-cat="ai-bpo">
            <a href="learning-loop" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/bbb6.webp" alt="3か月ぶりのミャンマーで、あらためて感じたこと「任せる」ということは、信じることなのかもしれない" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-09-27">2026/9/27</time>
                </div>
                <h3 class="blog-card__title">3か月ぶりのミャンマーで、あらためて感じたこと<br>「任せる」ということは、信じることなのかもしれない</h3>

                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#組織づくり</span>
                  <span class="blog-card__tag">#チームマネジメント</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#海外拠点</span>
                  <span class="blog-card__tag">#企業文化</span>
                  <span class="blog-card__tag">#自走型チーム</span>
                  <span class="blog-card__tag">#経営</span>
                </div>
              </div>
            </a>
          </li>





           <li class="blog-card" data-cat="sunday-column">
            <a href="sunday-support" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/newblog90.webp" alt="支えるということ 厳しいミャンマーで、あらためて考えた「一緒に働く」という意味" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header"><br><br>
                  <time class="blog-card__date" datetime="2026-10-03">2026/10/3</time>
                </div>
                <h3 class="blog-card__title">支えるということ</h3>

                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#ミャンマー</span>
                  <span class="blog-card__tag">#物価上昇</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#企業経営</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#ミャンマー人材</span>
                  <span class="blog-card__tag">#給与</span>
                  <span class="blog-card__tag">#キャリア形成</span>
                  <span class="blog-card__tag">#海外拠点</span>
                  <span class="blog-card__tag">#組織作り</span>
                </div>
              </div>
            </a>
          </li>





            <li class="blog-card" data-cat="sunday-column">
            <a href="organization" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/newblog81.webp" alt="「できることをやる」に変えたら、組織が回り始めた 日本式を押し付けることをやめて分かった、ミャンマーチームとの向き合い方" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-10-11">2026/10/11</time>
                </div>
                <h3 class="blog-card__title">「できることをやる」に変えたら、組織が回り始めた<br>
                <p style="margin-top: -1px;font-size: 8px;">日本式を押し付けることをやめて分かった、ミャンマーチームとの向き合い方
                </p>

                </h3>

                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">＃ミャンマー</span>
                  <span class="blog-card__tag">＃人材育成</span>
                  <span class="blog-card__tag">＃人材育成</span>
                  <span class="blog-card__tag">＃日本品質</span>
                  <span class="blog-card__tag">＃BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                   <span class="blog-card__tag">＃現地リーダー</span>
                   <span class="blog-card__tag">＃離職率</span>
                   <span class="blog-card__tag">＃企業文化</span>
                   <span class="blog-card__tag">＃組織作り</span>
                   <span class="blog-card__tag">＃海外マネジメント</span>
                   <span class="blog-card__tag">＃マネジメント</span>
                  
                </div>
              </div>
            </a>
          </li>







          <li class="blog-card" data-cat="sunday-column">
            <a href="organizationnews" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_new_blog.png" alt="距離ができたから、チームが近くなった" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-10-18">2026/10/18</time>
                </div>
                <h3 class="blog-card__title">距離ができたから、チームが近くなった
                  <br>
              <p style="font-size: 8px;">日本中心の営業に切り替えて半年、ミャンマーチームの成長に感じたこと
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#ミャンマー</span>
                  <span class="blog-card__tag">#組織作り</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#自走型チーム</span>
                  <span class="blog-card__tag">#二拠点営業</span>
                  <span class="blog-card__tag">#品質管理</span>
                  <span class="blog-card__tag">#海外マネジメント</span>
                </div>
              </div>
            </a>
          </li>





          <li class="blog-card" data-cat="sunday-column">
            <a href="organization-power" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_1600blog.png" alt="トラブルのときに見える、組織の本当の力" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-10-25">2026/10/25</time>
                </div>
                <h3 class="blog-card__title">トラブルのときに見える、組織の本当の力</h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#組織の力</span>
                  <span class="blog-card__tag">#チームワーク</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#組織づくり</span>
                  <span class="blog-card__tag">#経営者の視点</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#オフショア開発</span>
                  <span class="blog-card__tag">#リスク管理</span>
                  <span class="blog-card__tag">#信頼関係</span>
                  <span class="blog-card__tag">#A CAN SOLUTIONS</span>
                </div>
              </div>
            </a>
          </li>




          <li class="blog-card" data-cat="ai-bpo">
            <a href="automation-rate" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_1600ai.png" alt="AI×BPOで自動化率はどこまで上げられる？" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-10-25">2026/10/25</time>
                </div>
                <h3 class="blog-card__title">AI×BPOで自動化率はどこまで上げられる？<br />完全自動化より「例外処理設計」が重要な理由</h3>
                <div class="blog-card__category">AI × BPO/KPO</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#AI×BPO</span>
                  <span class="blog-card__tag">#業務自動化</span>
                  <span class="blog-card__tag">#生成AI</span>
                  <span class="blog-card__tag">#AI-OCR</span>
                  <span class="blog-card__tag">#例外処理</span>
                  <span class="blog-card__tag">#KPO</span>
                  <span class="blog-card__tag">#BPO</span>
                  <span class="blog-card__tag">#Human in the Loop</span>
                  <span class="blog-card__tag">#AI品質評価</span>
                  <span class="blog-card__tag">#業務設計</span>
                  <span class="blog-card__tag">#DX</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                </div>
              </div>
            </a>
          </li>




          <li class="blog-card" data-cat="sunday-column">
            <a href="beyond-trouble" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_888800.png" alt="トラブルを乗り越えたその先にあるもの" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-11-01">2026/11/1</time>
                </div>
                <h3 class="blog-card__title">トラブルを乗り越えたその先にあるもの
                  <br>
              <p style="font-size: 8px;">頑張ってくれる仲間にいつまでも甘えてはいけない
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags">
                  <span class="blog-card__tag">#組織づくり</span>
                  <span class="blog-card__tag">#経営者の視点</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#AI活用</span>
                  <span class="blog-card__tag">#Webサイト保守</span>
                </div>
              </div>
            </a>
          </li>




         <li class="blog-card" data-cat="sunday-column">
            <a href="trust-in-difficulty" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_999900.png" alt="信頼は順調な時ではなく困難な時に生まれる" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026-11-01">2026/11/1</time>
                </div>
                <h3 class="blog-card__title">信頼は順調な時ではなく困難な時に生まれる
                  <br>
              <p style="font-size: 8px;">お客様の信頼が業務拡大につながった
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">#経営者の視点</span>
                  <span class="blog-card__tag">#信頼関係</span>
                  <span class="blog-card__tag">#組織づくり</span>
                  <span class="blog-card__tag">#ミャンマーBPO</span>
                  <span class="blog-card__tag">#オフショア開発</span>
                  <span class="blog-card__tag">#Webサイト保守</span>
                  <span class="blog-card__tag">#チームワーク</span>
                  <span class="blog-card__tag">#人材育成</span>
                  <span class="blog-card__tag">#A CAN SOLUTIONS</span>
                </div>
              </div>
            </a>
        </li>





           <li class="blog-card" data-cat="sunday-column">
            <a href="delegating_and_letting" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_800_03.png" alt="任せることと、手放すことは違う" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/11/8">2026/11/8</time>
                </div>
                <h3 class="blog-card__title">任せることと、手放すことは違う
                  <br>
              <p style="font-size: 8px;">ミャンマーの仲間とAIが教えてくれた、経営者の新しい役割
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃経営者の視点</span>
                  <span class="blog-card__tag">＃組織づくり</span>
                  <span class="blog-card__tag">＃ミャンマー人材</span>
                  <span class="blog-card__tag">＃AI活用</span>
                   <span class="blog-card__tag">＃KPO・BPO</span>
                   
                </div>
              </div>
            </a>
        </li>







      






         <li class="blog-card" data-cat="sunday-column">
            <a href="ai_expands_employee" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_800_044.png" alt="任せることと、手放すことは違う" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/11/8">2026/11/8</time>
                </div>
                <h3 class="blog-card__title">AIが広げる、社員の可能性と会社の未来
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃AIエージェント</span>
                  <span class="blog-card__tag">＃人材育成</span>
                  <span class="blog-card__tag">＃組織づくり</span>
                  <span class="blog-card__tag">＃AI活用</span>
                  <span class="blog-card__tag">＃ミャンマーBPO</span>
                  <span class="blog-card__tag">＃BPOからKPOへ</span>
                  <span class="blog-card__tag">＃オフショア開発</span>
                  <span class="blog-card__tag">＃経営者の視点</span>
                  <span class="blog-card__tag">＃社員の成長</span>
                   <span class="blog-card__tag">＃ACANSOLUTIONS</span>
                   
                </div>
              </div>
            </a>
        </li>
        






           <li class="blog-card" data-cat="sunday-column">
            <a href="ai_expands_punctuality" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_823432400.png" alt="任せることと、手放すことは違う" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/11/8">2026/11/15</time>
                </div>
                <h3 class="blog-card__title">時間を守ることより、大切にしたかったこと
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃組織づくり</span>
                  <span class="blog-card__tag">＃働き方改革 </span>
                 <span class="blog-card__tag"> ＃フレックスタイム制</span>
                 <span class="blog-card__tag">＃ミャンマーBPO </span>
                 <span class="blog-card__tag">＃自主性 </span>
                 <span class="blog-card__tag">＃人材育成 </span>
                 <span class="blog-card__tag"> ＃オフショア開発</span>
                 <span class="blog-card__tag">＃経営者の視点 </span>
                 <span class="blog-card__tag">＃チームマネジメント </span>

                 <span class="blog-card__tag"> ＃ACANSOLUTIONS</span>
                   
                </div>
              </div>
            </a>
        </li>
        







           <li class="blog-card" data-cat="sunday-column">
            <a href="ai_ewblog_punctuality" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_800newblog2.png" alt="任せることと、手放すことは違う" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/11/22">2026/11/22</time>
                </div>
                <h3 class="blog-card__title">ミャンマーの物価を調べる、本当の理由
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃ミャンマー</span>
                 <span class="blog-card__tag">＃ミャンマー経済</span>
                 <span class="blog-card__tag">＃ミャンマーBPO</span>
                 <span class="blog-card__tag">＃物価調査</span>
                 <span class="blog-card__tag">＃海外事業</span>
                 <span class="blog-card__tag">＃人材育成</span>
                 <span class="blog-card__tag"></span>
                  <span class="blog-card__tag">＃給</span>
                   <span class="blog-card__tag">＃組織づくり</span>
                    <span class="blog-card__tag">＃経営者の視点</span>
                     <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                </div>
              </div>
            </a>
        </li>







         <li class="blog-card" data-cat="sunday-column">
            <a href="ai_ensure_punctuality" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_80014.png" alt="彼らの笑顔を、失わないために" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/11/29">2026/11/29</time>
                </div>
                <h3 class="blog-card__title">彼らの笑顔を、失わないために
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃ミャンマー</span>
                 <span class="blog-card__tag">＃ミャンマー経済</span>
                <span class="blog-card__tag">＃ミャンマーBPO</span>
                <span class="blog-card__tag">＃海外事業</span>
                <span class="blog-card__tag">＃雇用を守る</span>
                <span class="blog-card__tag">＃人材育成</span>
                <span class="blog-card__tag">＃組織づくり</span>
                <span class="blog-card__tag">＃経営者の視点</span>
                <span class="blog-card__tag">＃オフショア開発</span>
                  <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                     
                </div>
              </div>
            </a>
        </li>










          <li class="blog-card" data-cat="sunday-column">
            <a href="ai_ensure_pages" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_80150.png" alt="ミャンマーとの距離を、ゼロにする" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/12/6">2026/12/6</time>
                </div>
                <h3 class="blog-card__title">ミャンマーとの距離を、ゼロにする
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃ミャンマーBPO</span>
                 <span class="blog-card__tag">＃オフショア開発</span>

                 <span class="blog-card__tag">＃24時間365日対応</span>
                  <span class="blog-card__tag">＃チームマネジメント</span>
                   <span class="blog-card__tag">＃組織づくり</span>
                    <span class="blog-card__tag">＃報連相</span>
                     <span class="blog-card__tag">＃納期管理</span>

                      <span class="blog-card__tag">＃人材育成</span>

                         <span class="blog-card__tag">＃経営者の視点</span>
                           <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                         


               
                     
                </div>
              </div>
            </a>
        </li>











          <li class="blog-card" data-cat="sunday-column">
            <a href="apparent_through" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/widthSSSS_1600.png" alt="ミャンマーとの距離を、ゼロにする" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/12/13">2026/12/13</time>
                </div>
                <h3 class="blog-card__title">現場に足を運ぶことで、見えてきたもの
                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃現場主義</span>
                  <span class="blog-card__tag">＃広島</span>
               <span class="blog-card__tag">＃介護DX</span>
               <span class="blog-card__tag">＃ITサポート</span>
               <span class="blog-card__tag">＃ミャンマーBPO</span>
               <span class="blog-card__tag">＃オフショア開発</span>
               <span class="blog-card__tag">＃業務改善</span>
               <span class="blog-card__tag">＃組織づくり</span>
                <span class="blog-card__tag">＃経営者の視点</span>
                 <span class="blog-card__tag">＃A CAN SOLUTIONS</span>

                         


               
                     
                </div>
              </div>
            </a>
        </li>


        



          <li class="blog-card" data-cat="sunday-column">
            <a href="apparent_through_php" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_80017.png" alt="ミャンマーとの距離を、ゼロにする" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/12/20">2026/12/20</time>
                </div>
                <h3 class="blog-card__title">離れていても、任せられる組織になってきた

                
                </p></h3>
                <div class="blog-card__category">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃ミャンマーBPO</span>
                  <span class="blog-card__tag">＃オフショア開発</span>
                  <span class="blog-card__tag">＃PHP</span>
                  <span class="blog-card__tag">＃Webセキュリティ</span>
                  <span class="blog-card__tag">＃リモートワーク</span>
                  <span class="blog-card__tag">＃組織づくり</span>
                  <span class="blog-card__tag">＃人材育成</span>
                  <span class="blog-card__tag">＃チームマネジメント</span>
                  <span class="blog-card__tag">＃経営者の視点</span>
                  <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                

                         


               
                     
                </div>
              </div>
            </a>
        </li>




           <li class="blog-card" data-cat="sunday-column">
            <a href="apparent_through_gratitude" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_89990.png" alt="ミャンマーとの距離を、ゼロにする" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2026/12/27">2026/12/27</time>
                </div>
                <h3 class="blog-card__title">支えられ、学び、成長した一年に感謝して


                
                </p></h3>
                <div class="blog-card__category" style="
    margin-top: 15px;
">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃2026年を振り返る</span>
                  <span class="blog-card__tag">＃一年の感謝</span>
                   <span class="blog-card__tag">＃経営者の視点</span>
                    <span class="blog-card__tag">＃ミャンマーBPO</span>
                     <span class="blog-card__tag">＃組織づくり</span>
                      <span class="blog-card__tag">＃人材育成</span>
                       <span class="blog-card__tag">＃広島</span>
                        <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                        
                        
                

                         


               
                     
                </div>
              </div>
            </a>
        </li>





         <li class="blog-card" data-cat="sunday-column">
            <a href="apparent_through_2027" class="blog-card__link">
              <div class="blog-card__image">
                <img src="assets/img/width_2027.png" alt="2027年 新年のご挨拶" width="300" height="170" loading="lazy" decoding="async" />
              </div>
              <div class="blog-card__content">
                <div class="blog-card__header">
                  <time class="blog-card__date" datetime="2027/1/1">2027/1/1</time>
                </div>
                <h3 class="blog-card__title">2027年 新年のご挨拶<br>
〜人とAIの力を合わせ、さらなる挑戦の一年へ〜</h3>
                <div class="blog-card__category" style="
    margin-top: -1px;
">日曜コラム</div>
                <div class="blog-card__tags" style="gap: 0px;">
                  <span class="blog-card__tag">＃新年のご挨拶</span>
                   <span class="blog-card__tag">＃2027年</span>
                    <span class="blog-card__tag">＃A CAN SOLUTIONS</span>
                     <span class="blog-card__tag">＃広島</span>
                      <span class="blog-card__tag">＃ミャンマー</span>
                       <span class="blog-card__tag">＃ヤンゴン</span>
                        <span class="blog-card__tag">＃AI活用</span>
                         <span class="blog-card__tag">＃人材育成</span>
                          <span class="blog-card__tag">＃KPO</span>
                            <span class="blog-card__tag">＃BPO</span>
                            <span class="blog-card__tag">＃業務改善</span>
                             <span class="blog-card__tag">＃海外ビジネス</span>
                              <span class="blog-card__tag">＃新たな挑戦</span>
                 
                        
                        
                

                         


               
                     
                </div>
              </div>
            </a>
        </li>





        </ul>
        <script>
          // Newest post first. The cards above stay in the order they were written
          // (oldest first, new ones added at the bottom); this only changes the order
          // they are shown in, sorted by the date printed on each card. Same date:
          // the card added later comes first. Without JavaScript the original order shows.
          (function () {
            var list = document.querySelector(".blog-list");
            if (!list) return;
            var cards = Array.prototype.slice.call(list.children).filter(function (el) {
              return el.classList.contains("blog-card");
            });
            function dateKey(card) {
              var t = card.querySelector("time");
              if (!t) return 0;
              var m = /(\d{4})\D+(\d{1,2})\D+(\d{1,2})/.exec(t.textContent) || /(\d{4})\D+(\d{1,2})\D+(\d{1,2})/.exec(t.getAttribute("datetime") || "");
              return m ? (+m[1]) * 10000 + (+m[2]) * 100 + (+m[3]) : 0;
            }
            cards.map(function (card, i) { return { card: card, key: dateKey(card), i: i }; })
              .sort(function (a, b) { return (b.key - a.key) || (b.i - a.i); })
              .forEach(function (item) { list.appendChild(item.card); });
          })();
        </script>
      </div>
      <div class="dl-scrollbar" id="dl-scrollbar">
        <div class="dl-scrollbar__thumb" id="dl-thumb"></div>
      </div>
      </div>
    </div>
    </div>

    <!-- Right: Sidebar -->
    <aside class="dl-sidebar">

      <!-- ── Search box ── -->
      <div class="blog-search">
        <label for="blog-search-input" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">記事を検索</label>
        <input type="search" id="blog-search-input" class="blog-search__input" placeholder="記事を検索（タイトル・タグから）" autocomplete="off" />
        <button type="button" class="blog-search__clear" id="blog-search-clear" aria-label="検索をクリア" hidden>×</button>
      </div>

      <!-- Category -->
      <div class="blog-category-box">
        <div class="blog-category-box__head">カテゴリ</div>
        <ul class="blog-category-list">
          <li><button type="button" class="blog-category-item is-active" data-filter="all">すべての記事<span>&rsaquo;</span></button></li>
          <li><button type="button" class="blog-category-item" data-filter="bpo-kpo">BPO/KPO活用ガイド<span>&rsaquo;</span></button></li>
          <li><button type="button" class="blog-category-item" data-filter="ai-bpo">AI × BPO/KPO<span>&rsaquo;</span></button></li>
          <li><button type="button" class="blog-category-item" data-filter="myanmar">ミャンマーアウトソーシング<span>&rsaquo;</span></button></li>
          <li><button type="button" class="blog-category-item" data-filter="sunday-column">日曜コラム<span>&rsaquo;</span></button></li>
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
    (function () {
      "use strict";
      var tabs = document.querySelectorAll(".blog-filter-tab");
      var catItems = document.querySelectorAll(".blog-category-item");
      var cards = document.querySelectorAll(".blog-card");

      function applyFilter(filter) {
        cards.forEach(function (card) {
          card.hidden = filter !== "all" && card.getAttribute("data-cat") !== filter;
        });
        tabs.forEach(function (btn) {
          btn.classList.toggle("is-active", btn.getAttribute("data-filter") === filter);
        });
        catItems.forEach(function (btn) {
          btn.classList.toggle("is-active", btn.getAttribute("data-filter") === filter);
        });
        // Reset scroll to top and refresh the custom scrollbar thumb
        var scrollEl = document.getElementById("dl-scroll");
        if (scrollEl) {
          scrollEl.scrollTop = 0;
          scrollEl.dispatchEvent(new Event("scroll"));
        }
      }

      tabs.forEach(function (btn) {
        btn.addEventListener("click", function () {
          applyFilter(btn.getAttribute("data-filter"));
        });
      });
      catItems.forEach(function (btn) {
        btn.addEventListener("click", function () {
          applyFilter(btn.getAttribute("data-filter"));
        });
      });
    })();

    // ── Custom drag scrollbar ──
    (function () {
      "use strict";
      var scrollEl = document.getElementById("dl-scroll");
      var thumbEl = document.getElementById("dl-thumb");
      var barEl = document.getElementById("dl-scrollbar");
      if (!scrollEl || !thumbEl || !barEl) return;

      function updateThumb() {
        var scrollHeight = scrollEl.scrollHeight;
        var clientHeight = scrollEl.clientHeight;
        var scrollTop = scrollEl.scrollTop;
        var maxScroll = scrollHeight - clientHeight;
        var barHeight = barEl.clientHeight;
        var thumbHeight = Math.max(40, (clientHeight / scrollHeight) * barHeight);
        thumbEl.style.height = thumbHeight + "px";
        var maxThumbTop = barHeight - thumbHeight;
        var thumbTop = maxScroll > 0 ? (scrollTop / maxScroll) * maxThumbTop : 0;
        thumbEl.style.top = thumbTop + "px";
      }

      scrollEl.addEventListener("scroll", updateThumb);
      window.addEventListener("resize", updateThumb);

      // Drag the thumb
      var isDragging = false;
      var startY = 0;
      var startThumbTop = 0;

      thumbEl.addEventListener("mousedown", function (e) {
        isDragging = true;
        startY = e.clientY;
        startThumbTop = thumbEl.offsetTop;
        document.body.style.userSelect = "none";
        e.preventDefault();
      });

      document.addEventListener("mousemove", function (e) {
        if (!isDragging) return;
        var barHeight = barEl.clientHeight;
        var thumbHeight = thumbEl.offsetHeight;
        var maxThumbTop = barHeight - thumbHeight;
        var dy = e.clientY - startY;
        var newTop = Math.min(Math.max(0, startThumbTop + dy), maxThumbTop);
        thumbEl.style.top = newTop + "px";
        var maxScroll = scrollEl.scrollHeight - scrollEl.clientHeight;
        scrollEl.scrollTop = maxScroll > 0 ? (newTop / maxThumbTop) * maxScroll : 0;
      });

      document.addEventListener("mouseup", function () {
        isDragging = false;
        document.body.style.userSelect = "";
      });

      // Click on the track to jump
      barEl.addEventListener("mousedown", function (e) {
        if (e.target === thumbEl) return;
        var barHeight = barEl.clientHeight;
        var thumbHeight = thumbEl.offsetHeight;
        var maxThumbTop = barHeight - thumbHeight;
        var newTop = Math.min(
          Math.max(0, e.clientY - barEl.getBoundingClientRect().top - thumbHeight / 2),
          maxThumbTop
        );
        thumbEl.style.top = newTop + "px";
        var maxScroll = scrollEl.scrollHeight - scrollEl.clientHeight;
        scrollEl.scrollTop = maxScroll > 0 ? (newTop / maxThumbTop) * maxScroll : 0;
      });

      // Initial position
      updateThumb();
    })();
  </script>
  <script>
    // ── Pagination + Full-List Scroll ──
    // All posts in the selected category stay inside the scroll box so the gold
    // scrollbar scrolls through every post (newest first, after the sort above).
    // The pager bar shows 10 posts per page; clicking ‹ › jumps the scroll box
    // to that page, and scrolling manually updates the pager bar to match.
    (function () {
      "use strict";
      var PER_PAGE = 10;
      var STORE = "acan_blog_pager";
      var body = document.querySelector(".dl-body");
      var list = document.querySelector(".blog-list");
      var box = document.getElementById("dl-scroll");
      var info = document.getElementById("blog-pager-info");
      if (!body || !list || !box || !info) return;
      var page = 1;
      var ignoreScrollUntil = 0;

      function cardsInList() {
        return Array.prototype.filter.call(list.children, function (el) {
          return el.classList.contains("blog-card");
        });
      }
      // Cards visible after both the category filter (`hidden` attribute)
      // and the search (`is-search-hidden` class) have been applied. Pager
      // counts, numbers, and scroll-sync below all work off this.
      function getShown() {
        return cardsInList().filter(function (c) {
          return !c.hidden && !c.classList.contains("is-search-hidden");
        });
      }
      function activeFilter() {
        var tab = document.querySelector(".blog-filter-tab.is-active");
        return tab ? tab.getAttribute("data-filter") : "all";
      }
      function make(tag, cls, text) {
        var el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text != null) el.textContent = text;
        return el;
      }
      // role: "prev" / "next"; target 0 = disabled (first / last page)
      function arrow(role, target, label, symbol) {
        var b = make("button", "blog-pager__btn");
        b.type = "button";
        b.setAttribute("data-role", role);
        b.setAttribute("aria-label", label);
        if (target > 0) b.setAttribute("data-page", target); else b.disabled = true;
        b.appendChild(make("span", "blog-pager__arrow", symbol));
        return b;
      }
      function itemScrollTop(item) {
        var boxRect = box.getBoundingClientRect();
        var itemRect = item.getBoundingClientRect();
        return box.scrollTop + (itemRect.top - boxRect.top);
      }

      function renderBar(shown) {
        var total = Math.max(1, Math.ceil(shown.length / PER_PAGE));
        page = Math.min(Math.max(1, page), total);
        var first = (page - 1) * PER_PAGE;
        var last = Math.min(first + PER_PAGE, shown.length);

        // Top bar: 全40件中 1〜10件を表示   ‹ 1 / 4 ›
        info.textContent = "";
        var count = make("span", "blog-pager-info__count");
        count.appendChild(document.createTextNode("全"));
        count.appendChild(make("strong", "", String(shown.length)));
        count.appendChild(document.createTextNode("件中"));
        count.appendChild(make("strong", "", shown.length ? (first + 1) + "〜" + last : "0"));
        count.appendChild(document.createTextNode("件を表示"));
        info.appendChild(count);

        var mini = make("span", "blog-pager-info__nav");
        mini.appendChild(arrow("prev", page > 1 ? page - 1 : 0, "前のページ", "‹"));
        mini.appendChild(make("span", "", page + " / " + total));
        mini.appendChild(arrow("next", page < total ? page + 1 : 0, "次のページ", "›"));
        info.appendChild(mini);
        info.hidden = false;

        try { sessionStorage.setItem(STORE, JSON.stringify({ filter: activeFilter(), page: page })); } catch (e) {}
      }

      function jumpToPage(targetPage) {
        var shown = getShown();
        var total = Math.max(1, Math.ceil(shown.length / PER_PAGE));
        page = Math.min(Math.max(1, targetPage), total);
        var first = (page - 1) * PER_PAGE;
        var maxScroll = Math.max(0, box.scrollHeight - box.clientHeight);
        var targetTop = (first === 0 || !shown[first])
          ? 0
          : Math.min(maxScroll, Math.max(0, itemScrollTop(shown[first]) - 6));

        ignoreScrollUntil = Date.now() + 120;
        box.scrollTop = targetTop;
        box.dispatchEvent(new Event("scroll"));
        renderBar(shown);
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
        var shown = getShown();
        var total = Math.max(1, Math.ceil(shown.length / PER_PAGE));
        var maxScroll = Math.max(0, box.scrollHeight - box.clientHeight);
        var detected = 1;
        if (maxScroll > 0) {
          if (box.scrollTop >= maxScroll - 6) {
            detected = total;
          } else {
            var topIdx = 0;
            for (var i = 0; i < shown.length; i++) {
              if (itemScrollTop(shown[i]) >= box.scrollTop - 20) {
                topIdx = i;
                break;
              }
            }
            detected = Math.min(total, Math.floor(topIdx / PER_PAGE) + 1);
          }
        }
        if (detected !== page) {
          page = detected;
          renderBar(shown);
        }
      });

      // A category tab / sidebar item was clicked: the filter script has already
      // run (it listens on the button itself), so start that category at page 1.
      document.addEventListener("click", function (e) {
        if (e.target.closest(".blog-filter-tab, .blog-category-item")) {
          jumpToPage(1);
        }
      });

      // Coming back (Back button / reload): restore the category and page
      var saved = null, how = "";
      try { saved = JSON.parse(sessionStorage.getItem(STORE) || "null"); } catch (e) {}
      try { how = performance.getEntriesByType("navigation")[0].type; } catch (e) {}
      body.classList.add("is-paged");
      if (saved && (how === "back_forward" || how === "reload")) {
        var tab = saved.filter && saved.filter !== "all" &&
          Array.prototype.filter.call(document.querySelectorAll(".blog-filter-tab"), function (t) {
            return t.getAttribute("data-filter") === saved.filter;
          })[0];
        if (tab) tab.click();
        page = parseInt(saved.page, 10) || 1;
      }
      if (page > 1) {
        jumpToPage(page);
      } else {
        renderBar(getShown());
      }

      // ── Search ──
      // Hides cards whose title or tag text does not contain the query
      // (case-insensitive, trimmed). Combined with the category filter as an
      // intersection: both must match for a card to show. Clearing the search
      // keeps the current category.
      var searchEl = document.getElementById("blog-search-input");
      var clearEl = document.getElementById("blog-search-clear");
      var emptyEl = document.getElementById("blog-search-empty");
      if (searchEl && clearEl && emptyEl) {
        function textOf(card) {
          var t = card.querySelector(".blog-card__title");
          var tags = card.querySelector(".blog-card__tags");
          var cat = card.querySelector(".blog-card__category");
          return ((t ? t.textContent : "") + " " +
                  (tags ? tags.textContent : "") + " " +
                  (cat ? cat.textContent : "")).toLowerCase();
        }
        function runSearch() {
          var q = (searchEl.value || "").trim().toLowerCase();
          clearEl.hidden = !q;
          var all = cardsInList();
          if (!q) {
            all.forEach(function (c) { c.classList.remove("is-search-hidden"); });
          } else {
            all.forEach(function (c) {
              if (textOf(c).indexOf(q) >= 0) c.classList.remove("is-search-hidden");
              else c.classList.add("is-search-hidden");
            });
          }
          var shown = getShown();
          emptyEl.hidden = shown.length > 0;
          if (shown.length === 0) {
            info.hidden = true;
            box.scrollTop = 0;
          } else {
            info.hidden = false;
            page = 1;
            ignoreScrollUntil = Date.now() + 120;
            box.scrollTop = 0;
            renderBar(shown);
          }
        }
        searchEl.addEventListener("input", runSearch);
        clearEl.addEventListener("click", function () {
          searchEl.value = "";
          runSearch();
          searchEl.focus();
        });

        // Also run after category tab / sidebar item is clicked, so that the
        // empty state and pager re-reflect the new intersection
        document.addEventListener("click", function (e) {
          if (e.target.closest(".blog-filter-tab, .blog-category-item")) {
            // applyFilter() has already run; just re-evaluate visibility
            var shown = getShown();
            emptyEl.hidden = shown.length > 0;
            info.hidden = shown.length === 0;
          }
        });
      }
    })();
  </script>
</body>
</html>
