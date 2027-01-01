<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" />
  <?php $seo = [
    'title'       => '新着情報 | A CAN SOLUTIONS',
    'description' => 'A CAN SOLUTIONSのお知らせ、ブログ記事、ミャンマー現地情報・レポート、公開資料の一覧をご覧いただけます。',
    'path'        => '/news',
  ]; include 'seo-head.php'; ?>
  <link rel="icon" type="image/webp" href="assets/img/logo.webp" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Anonymous+Pro:wght@400;700&family=Noto+Sans+JP:wght@400;500;700;900&family=Roboto+Mono:wght@400;500;700&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="assets/css/main.css" />
  <style>
    /* ── Page scope & tokens ── */
    .news-page {
      --news-ink: #0a1434;
      --news-blue: #1546a0;
      --news-red: #da292d;
      --news-pale: #f1f6fd;
      --news-rule: #cfddee;
      --news-soft: #4d5f79;
      padding-top: 60px;
      color: var(--news-ink);
      font-family: "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
      background: #ffffff;
    }

    .news-page *,
    .news-page *::before,
    .news-page *::after {
      box-sizing: border-box;
    }

    :where(.news-page) a,
    :where(.news-page) button {
      color: inherit;
      text-decoration: none;
      cursor: pointer;
      transition: 0.18s ease;
    }

    :where(.news-page) button {
      background: none;
      border: 0;
      padding: 0;
      font: inherit;
    }

    .news-page svg {
      fill: none;
      stroke: currentColor;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
      display: block;
      width: 24px;
      height: 24px;
      flex: none;
    }

    .news-container {
      width: 86%;
      max-width: 1100px;
      margin: 0 auto;
    }

    .news-kicker {
      display: flex;
      align-items: center;
      gap: 11px;
      color: var(--news-blue);
      font-family: "Anonymous Pro", "Roboto Mono", monospace;
      font-weight: 700;
      font-size: 16px;
      line-height: 1.2;
      letter-spacing: 0.16em;
    }

    .news-kicker::before {
      content: "";
      background: linear-gradient(90deg, var(--news-blue) 78%, transparent 78% 84%, #e73737 84%);
      height: 3px;
      width: 41px;
      flex-shrink: 0;
    }

    /* ── Banner ── */
    .news-banner {
      background: #f2f6fc;
      position: relative;
      overflow: hidden;
      isolation: isolate;
    }

    .news-banner::before {
      content: "";
      position: absolute;
      inset: 0 0 0 auto;
      right: 3%;
      width: min(56%, 980px);
      background-image:
        linear-gradient(90deg, #f2f6fc 0%, rgba(242, 246, 252, 0.94) 17%, rgba(242, 246, 252, 0) 48%),
        url("assets/img/blog-hero-bg.webp");
      background-repeat: no-repeat;
      background-position: center, 96% 42%;
      background-size: 100% 100%, 148% auto;
      -webkit-mask-image: linear-gradient(90deg, #000 94%, transparent 100%);
      mask-image: linear-gradient(90deg, #000 94%, transparent 100%);
      pointer-events: none;
      z-index: -1;
    }

    .news-banner .news-container {
      height: clamp(235px, 20.2vw, 328px);
      display: flex;
      justify-content: center;
      flex-direction: column;
      padding: 0;
    }

    .news-banner h1 {
      font-size: clamp(40px, 3.7vw, 56px);
      font-weight: 900;
      line-height: 1.3;
      margin: 13px 0 0;
      letter-spacing: 0.055em;
      color: var(--news-ink);
    }

    .news-banner p {
      margin: 17px 0 0;
      color: #33496c;
      font-size: 16px;
      letter-spacing: 0.03em;
    }

    /* ── Breadcrumb ── */
    .news-crumb {
      font-size: 13px;
      color: #526277;
      padding-top: 18px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .news-crumb svg {
      width: 14px;
      height: 14px;
      color: #8191ad;
    }

    .news-crumb a {
      color: var(--news-blue);
    }

    .news-crumb a:hover {
      text-decoration: underline;
    }

    /* ── Filter & Year Bar ── */
    .news-archive {
      min-height: 75vh;
    }

    .news-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 40px 0 28px;
      gap: 16px;
      scroll-margin-top: 92px;
    }

    .news-filters {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin: 0;
    }

    .news-filters button {
      min-width: 109px;
      padding: 9px 23px;
      height: 46px;
      border: 1px solid #c4d2e8;
      border-radius: 24px;
      color: #243959;
      font-size: 15px;
      font-weight: 700;
      background: #ffffff;
    }

    .news-filters button:hover:not([aria-pressed="true"]) {
      background: #edf5ff;
      color: var(--news-blue);
    }

    .news-filters button[aria-pressed="true"] {
      color: #ffffff;
      background: var(--news-blue);
      border-color: var(--news-blue);
    }

    .news-year {
      display: flex;
      position: relative;
      align-items: center;
      color: #294065;
    }

    .news-year svg {
      position: absolute;
      pointer-events: none;
      width: 18px;
      height: 18px;
      left: 17px;
      color: var(--news-blue);
    }

    .news-year svg:last-child {
      left: auto;
      right: 13px;
      transform: rotate(90deg);
      width: 16px;
    }

    .news-year select {
      appearance: none;
      padding: 0 38px 0 46px;
      color: inherit;
      line-height: 1.5;
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      border: 1px solid #c4d2e8;
      border-radius: 8px;
      background: #ffffff;
      height: 46px;
      cursor: pointer;
      min-width: 166px;
    }

    .news-year select:hover {
      border-color: var(--news-blue);
    }

    /* ── Results header ── */
    .news-results {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
      color: #586c89;
      font-size: 14px;
    }

    .news-results strong {
      font-family: "Roboto Mono", Arial, sans-serif;
      font-weight: 700;
      font-size: 18px;
      color: var(--news-blue);
      padding: 0 4px;
    }

    .news-results .news-count {
      font-size: 13px;
    }

    /* ── List rows ── */
    .news-list {
      margin: 0;
      padding: 0;
      list-style: none;
      border-top: 2px solid #254e97;
      scroll-margin-top: 84px;
    }

    .news-list li {
      border-bottom: 1px solid var(--news-rule);
    }

    .news-item {
      display: grid;
      grid-template-columns: auto 1fr 38px;
      align-items: center;
      gap: clamp(28px, 3.1vw, 50px);
      padding: 20px 10px;
      min-height: 84px;
    }

    .news-meta {
      display: flex;
      align-items: center;
      gap: clamp(20px, 2.4vw, 38px);
    }

    .news-item time {
      font-family: "Roboto Mono", "Anonymous Pro", monospace;
      font-weight: 600;
      font-size: 15px;
      line-height: 1.4;
      letter-spacing: 0.04em;
      color: #455875;
      font-variant-numeric: tabular-nums;
      white-space: nowrap;
    }

    .news-tag {
      display: inline-flex;
      min-width: 116px;
      justify-content: center;
      align-items: center;
      border-radius: 5px;
      color: #114da8;
      background: #dce9ff;
      font-size: 13px;
      letter-spacing: 0.03em;
      font-weight: 700;
      line-height: 28px;
      white-space: nowrap;
    }

    .news-tag.c1 {
      color: #006a6b;
      background: #d7f1ee;
    }

    .news-tag.c2 {
      color: #63499e;
      background: #e9e4fc;
    }

    .news-tag.c3 {
      color: #8c4e15;
      background: #faebd8;
    }

    .news-subject {
      color: #132447;
      font-size: 17px;
      line-height: 1.7;
      letter-spacing: 0.02em;
      font-weight: 700;
      min-width: 0;
    }

    .news-fresh {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-family: "Roboto Mono", Arial, sans-serif;
      font-weight: 700;
      font-size: 11px;
      letter-spacing: 0.07em;
      color: #cb262c;
      margin-left: 14px;
      vertical-align: middle;
    }

    .news-fresh::before {
      content: "";
      height: 6px;
      width: 6px;
      border-radius: 50%;
      background: #e33437;
    }

    .news-pdf {
      margin-left: 12px;
      vertical-align: middle;
      display: inline-flex;
      font-family: "Roboto Mono", Arial, sans-serif;
      font-weight: 700;
      font-size: 11px;
      line-height: 1.2;
      align-items: center;
      gap: 4px;
      color: #bc3339;
      letter-spacing: 0.03em;
      white-space: nowrap;
    }

    .news-pdf svg {
      width: 16px;
      height: 18px;
      stroke-width: 1.6;
    }

    .news-go {
      display: grid;
      place-items: center;
      width: 38px;
      height: 38px;
      border: 1px solid #a7bfdf;
      border-radius: 50%;
      color: var(--news-blue);
    }

    .news-go svg {
      width: 18px;
      height: 18px;
    }

    .news-item:hover {
      background: #f6f9ff;
    }

    .news-item:hover .news-subject {
      color: var(--news-blue);
    }

    .news-item:hover .news-go {
      color: #ffffff;
      background: var(--news-blue);
      border-color: var(--news-blue);
      transform: translateX(3px);
    }

    .news-item[target="_blank"]:hover .news-go {
      transform: translate(2px, -2px);
    }

    /* ── Empty state & buttons ── */
    .news-empty {
      text-align: center;
      padding: 60px 0;
      border-bottom: 1px solid var(--news-rule);
      color: var(--news-soft);
    }

    .news-more {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      background: var(--news-blue);
      border-radius: 30px;
      color: #ffffff;
      font-weight: 700;
      font-size: 14px;
      padding: 12px 23px;
      white-space: nowrap;
    }

    .news-more:hover {
      background: #0b2f72;
    }

    .news-more svg {
      width: 18px;
      height: 18px;
    }

    .news-empty .news-more {
      margin: 18px auto 0;
    }

    /* ── Pagination ── */
    .news-pages {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin: 42px 0 60px;
    }

    .news-pages button {
      display: grid;
      place-items: center;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      color: var(--news-blue);
      border: 1px solid #cbd9ee;
      font-family: "Roboto Mono", Arial, sans-serif;
      font-weight: 600;
      font-size: 16px;
      background: #ffffff;
    }

    .news-pages button[aria-current="page"],
    .news-pages button:enabled:hover {
      background: var(--news-blue);
      color: #ffffff;
      border-color: var(--news-blue);
    }

    .news-pages button:disabled {
      color: #afbdd0;
      border-color: #e4e9f1;
      cursor: auto;
    }

    .news-pages svg {
      width: 17px;
      height: 17px;
    }

    .news-pages button:first-child {
      margin-right: 8px;
    }

    .news-pages button:first-child svg {
      transform: rotate(180deg);
    }

    .news-pages button:last-child {
      margin-left: 8px;
    }

    /* ── Notice Detail View ── */
    .news-post {
      min-height: 65vh;
    }

    .news-post article {
      max-width: 850px;
      margin: 56px auto 40px;
    }

    .news-post h1 {
      margin: 15px 0 30px;
      font-size: clamp(24px, 2.5vw, 36px);
      font-weight: 900;
      border-bottom: 1px solid var(--news-rule);
      padding-bottom: 26px;
      line-height: 1.5;
      color: var(--news-ink);
    }

    .news-post p {
      line-height: 2.1;
      margin: 18px 0;
      color: #1e293b;
    }

    .news-post section {
      padding: 22px 28px;
      margin: 25px 0;
      background: var(--news-pale);
      border-left: 4px solid var(--news-blue);
    }

    .news-post section h2 {
      font-size: 15px;
      font-weight: 700;
      color: var(--news-blue);
      margin: 0 0 6px;
    }

    .news-post section p {
      margin: 0;
      font-size: 18px;
      font-weight: 700;
      color: var(--news-ink);
    }

    .news-post .news-more {
      margin: 30px 0 0;
    }

    .news-back {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      font-weight: 700;
      color: var(--news-blue);
      margin: 36px auto 70px;
      width: fit-content;
    }

    .news-back:hover {
      color: #0056bc;
    }

    .news-back svg {
      width: 18px;
      height: 18px;
      transform: rotate(180deg);
    }

    /* ── Contact strip ── */
    .news-contact {
      padding: 42px 0;
      background: #eef5ff;
    }

    .news-contact .news-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .news-contact h2 {
      font-size: 25px;
      font-weight: 900;
      letter-spacing: 0.03em;
      margin: 0;
      color: var(--news-ink);
    }

    .news-contact p {
      font-size: 14px;
      color: #455875;
      margin: 7px 0 0;
    }

    .news-contact__actions {
      display: flex;
      gap: 16px;
      flex-shrink: 0;
    }

    .news-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 22px;
      padding: 14px 26px;
      border-radius: 30px;
      background: #004aad;
      color: #ffffff;
      font-weight: 700;
      font-size: 15px;
      white-space: nowrap;
    }

    .news-pill:hover {
      background: #0b2f72;
    }

    .news-pill svg {
      width: 20px;
      height: 20px;
    }

    .news-pill--doc {
      border: 1px solid var(--news-blue);
      background: #ffffff;
      color: var(--news-blue);
    }

    .news-pill--doc:hover {
      background: #e0eeff;
    }

    /* ── Mobile break utility ── */
    .news-break {
      display: none;
    }

    /* ── Responsive ── */
    @media (max-width: 1050px) {
      .news-container {
        width: 90%;
      }

      .news-banner::before {
        width: 61%;
      }

      .news-banner p {
        font-size: 14px;
        max-width: 44%;
      }

      .news-bar {
        margin-top: 30px;
      }

      .news-filters button {
        padding: 8px 17px;
        min-width: 87px;
        font-size: 14px;
      }

      .news-subject {
        font-size: 16px;
      }

      .news-pill {
        font-size: 14px;
        gap: 12px;
        padding: 12px 18px;
      }
    }

    @media (max-width: 880px) {
      .news-bar {
        flex-wrap: wrap;
        margin-bottom: 18px;
      }

      .news-contact .news-container {
        flex-direction: column;
        text-align: center;
      }

      .news-item {
        gap: 20px;
      }

      .news-meta {
        gap: 14px;
      }

      .news-tag {
        min-width: 98px;
        font-size: 12px;
      }

      .news-item time {
        font-size: 14px;
      }
    }

    @media (max-width: 760px) {
      .news-banner .news-container {
        height: clamp(148px, 35vw, 226px);
      }

      .news-banner::before {
        right: 0;
        width: 78%;
        background-position: center, 92% 45%;
        background-size: 100% 100%, 140% auto;
      }

      .news-kicker {
        font-size: 11px;
        gap: 8px;
      }

      .news-kicker::before {
        width: 30px;
        height: 2px;
      }

      .news-banner h1 {
        font-size: clamp(26px, 7.1vw, 38px);
        margin-top: 7px;
        letter-spacing: 0.035em;
      }

      .news-banner p {
        display: none;
      }

      .news-crumb {
        padding-top: 12px;
        gap: 6px;
        font-size: 12px;
      }

      .news-crumb svg {
        width: 12px;
        height: 12px;
      }

      .news-archive__body {
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        column-gap: 10px;
      }

      .news-bar {
        display: contents;
      }

      .news-crumb,
      .news-filters,
      .news-list,
      .news-pages,
      .news-empty {
        grid-column: 1 / -1;
      }

      .news-filters {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin: 20px 0 18px;
      }

      .news-filters button {
        flex: 0 0 calc((100% - 16px) / 3);
        min-width: 0;
        padding: 5px 8px;
        font-size: 13px;
        white-space: nowrap;
        height: 40px;
      }

      .news-year {
        grid-column: 2;
        grid-row: 3;
        margin-bottom: 12px;
      }

      .news-year select {
        min-width: 0;
        font-size: 12px;
        height: 38px;
        padding: 0 26px 0 32px;
      }

      .news-year svg {
        left: 10px;
        width: 15px;
        height: 15px;
      }

      .news-year svg:last-child {
        right: 8px;
        width: 13px;
      }

      .news-results {
        grid-column: 1;
        grid-row: 3;
        justify-content: flex-start;
        gap: 8px;
        font-size: 12px;
        margin-bottom: 12px;
        white-space: nowrap;
      }

      .news-results strong {
        font-size: 16px;
      }

      .news-results .news-count {
        font-size: 11px;
      }

      .news-list {
        scroll-margin-top: 70px;
      }

      .news-item {
        grid-template-columns: 1fr 34px;
        gap: 7px 12px;
        padding: 17px 0;
        min-height: 0;
      }

      .news-meta {
        grid-column: 1;
        gap: 12px;
      }

      .news-subject {
        grid-column: 1;
        font-size: 15px;
        line-height: 1.65;
        text-wrap: balance;
      }

      .news-go {
        grid-column: 2;
        grid-row: 1 / 3;
        width: 34px;
        height: 34px;
      }

      .news-item time {
        font-size: 13px;
      }

      .news-tag {
        font-size: 11px;
        min-width: 94px;
        line-height: 23px;
      }

      .news-fresh {
        margin-left: 8px;
        font-size: 10px;
      }

      .news-pdf {
        font-size: 10px;
        margin-left: 8px;
        gap: 3px;
      }

      .news-pdf svg {
        width: 14px;
        height: 15px;
      }

      .news-pages {
        gap: 8px;
        margin: 30px 0 40px;
      }

      .news-pages button {
        width: 40px;
        height: 40px;
        font-size: 15px;
      }

      .news-post article {
        margin: 32px 0;
      }

      .news-post h1 {
        font-size: clamp(20px, 6vw, 26px);
      }

      .news-post p {
        font-size: 15px;
      }

      .news-post section {
        padding: 15px;
      }

      .news-post section p {
        font-size: clamp(13px, 3.65vw, 16px);
      }

      .news-break {
        display: block;
      }

      .news-contact {
        padding: 32px 0;
      }

      .news-contact h2 {
        font-size: 21px;
      }

      .news-contact p {
        font-size: 13px;
        text-wrap: balance;
      }

      .news-contact__actions {
        gap: 10px;
        flex-wrap: wrap;
        width: 100%;
        justify-content: center;
      }

      .news-pill {
        padding: 12px 14px;
        font-size: 13px;
        gap: 8px;
      }
    }

    @media (max-width: 380px) {
      .news-results .news-count {
        font-size: 10px;
      }

      .news-results {
        gap: 3px;
      }

      .news-results strong {
        font-size: 14px;
      }

      .news-subject {
        font-size: 14px;
      }

      .news-pill {
        width: 100%;
      }
    }

    [hidden] {
      display: none !important;
    }
  </style>
</head>
<body>
  <!-- SVG Sprite -->
  <svg style="display:none" aria-hidden="true">
    <defs>
      <symbol id="news-ic-calendar" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="16" rx="3" />
        <path d="M8 3v4m8-4v4M3 10h18M8 14h1m3 0h1m3 0h1M8 17h1m3 0h1" />
      </symbol>
      <symbol id="news-ic-down" viewBox="0 0 24 24">
        <path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5" />
      </symbol>
      <symbol id="news-ic-file" viewBox="0 0 24 24">
        <path d="M5 2h9l5 5v15H5zM14 2v6h5M8 13h8m-8 4h5" />
      </symbol>
      <symbol id="news-ic-arrow" viewBox="0 0 24 24">
        <path d="M4 12h16m-7-7 7 7-7 7" />
      </symbol>
      <symbol id="news-ic-arr" viewBox="0 0 24 24">
        <path d="m9 5 7 7-7 7" />
      </symbol>
      <symbol id="news-ic-ext" viewBox="0 0 24 24">
        <path d="M6 18 18 6M7 6h11v11" />
      </symbol>
    </defs>
  </svg>

  <!-- ── Site Header ── -->
  <?php include 'menu.php'; ?>

  <div class="news-page">
    <!-- ── Archive List View ── -->
    <main class="news-archive" id="archiveView">
      <div class="news-banner">
        <div class="news-container">
          <div class="news-kicker">NEWS</div>
          <h1>新着情報</h1>
          <p>お知らせやブログ、ミャンマーの現地情報をお届けします。</p>
        </div>
      </div>

      <div class="news-container news-archive__body">
        <nav class="news-crumb" aria-label="パンくずリスト">
          <a href="/">ホーム</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          <span>新着情報</span>
        </nav>

        <div class="news-bar">
          <div class="news-filters" id="newsFilters" role="group" aria-label="カテゴリーで絞り込む"></div>
          <label class="news-year">
            <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-calendar" /></svg>
            <select id="newsYear" aria-label="掲載年を選択">
              <option value="">すべての年</option>
            </select>
            <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          </label>
        </div>

        <div class="news-results" id="newsResults" aria-live="polite"></div>
        <ul class="news-list" id="allnews" tabindex="-1"></ul>

        <div class="news-empty" id="newsEmpty" hidden>
          <p>該当する記事はありません。</p>
          <button type="button" class="news-more" id="newsReset">絞り込みを解除</button>
        </div>

        <div class="news-pages" id="newsPages" role="group" aria-label="ページ送り"></div>
      </div>

      <section class="news-contact">
        <div class="news-container">
          <div>
            <h2>業務のご相談・資料請求</h2>
            <p>どの業務を任せられるか、まずはお気軽にご相談ください。</p>
          </div>
          <div class="news-contact__actions">
            <a class="news-pill news-pill--doc" href="download">
              <span>資料ダウンロード</span>
              <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-down" /></svg>
            </a>
            <a class="news-pill" href="contactus">
              <span>お問い合わせ</span>
              <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arrow" /></svg>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- ── Notice Detail: 2025.11.04 法人設立 ── -->
    <main id="postFoundation" class="news-post" hidden>
      <div class="news-container">
        <nav class="news-crumb" aria-label="パンくずリスト">
          <a href="/">ホーム</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          <a href="news">新着情報</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          <span>お知らせ</span>
        </nav>

        <article>
          <div class="news-meta">
            <time datetime="2025-11-04">2025.11.04</time>
            <span class="news-tag">お知らせ</span>
          </div>
          <h1>広島市に日本法人を設立しました</h1>
          <p>2025年11月4日、広島市に日本法人を設立しました。</p>
          <p>広島とヤンゴンのチームが連携し、データ入力や集計、画像編集、システム開発など、お客様の業務を支援してまいります。</p>
          <a class="news-more" href="profile">
            <span>会社情報を見る</span>
            <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arrow" /></svg>
          </a>
        </article>

        <a class="news-back" href="news">
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arrow" /></svg>
          <span>新着情報一覧へ戻る</span>
        </a>
      </div>
    </main>

    <!-- ── Notice Detail: 2026.12.23 年末年始 ── -->
    <main id="postHoliday" class="news-post" hidden>
      <div class="news-container">
        <nav class="news-crumb" aria-label="パンくずリスト">
          <a href="/">ホーム</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          <a href="news">新着情報</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr" /></svg>
          <span>お知らせ</span>
        </nav>

        <article>
          <div class="news-meta">
            <time datetime="2026-12-23">2026.12.23</time>
            <span class="news-tag">お知らせ</span>
          </div>
          <h1>年末年始の営業と<br class="news-break">休業期間中の対応について</h1>
          <p>平素よりA CAN SOLUTIONSをご利用いただき、誠にありがとうございます。<br>日本本社の年末年始の休業期間をお知らせいたします。</p>
          <section>
            <h2>日本本社の休業期間</h2>
            <p>2026年12月30日（水）～ 2027年1月3日（日）</p>
          </section>
          <p>年明けは1月4日（月）から通常どおり営業いたします。</p>
          <p>休業期間中も、お客様の稼働状況に合わせて対応いたします。年末年始の作業や納品をご希望の場合は、担当者までお気軽にお申し付けください。</p>
          <a class="news-more" href="contactus">
            <span>年末年始の対応を相談する</span>
            <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arrow" /></svg>
          </a>
        </article>

        <a class="news-back" href="news">
          <svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arrow" /></svg>
          <span>新着情報一覧へ戻る</span>
        </a>
      </div>
    </main>
  </div>

  <?php include 'footer.php'; ?>
  <script src="assets/js/main.js" defer></script>

  <script>
    (function () {
      var categories = ['お知らせ', 'ブログ', 'ミャンマー情報', '資料公開'];

      // [date, categoryIndex, title, url]
      var records = [
        ['2027.01.01', 1, '2027年 新年のご挨拶〜人とAIの力を合わせ、さらなる挑戦の一年へ〜', 'apparent_through_2027'],
        ['2026.12.28', 2, 'ミャンマー状況261228', 'assets/pdf/20261228ミャンマーレポート.pdf'],
        ['2026.12.27', 1, '支えられ、学び、成長した一年に感謝して', 'apparent_through_gratitude'],
        ['2026.12.23', 0, '年末年始の営業と休業期間中の対応について', '#holiday'],
        ['2026.12.20', 1, '離れていても、任せられる組織になってきた', 'apparent_through_php'],
        ['2026.12.14', 2, 'ミャンマー状況261214', 'assets/pdf/20261214ミャンマーレポート.pdf'],
        ['2026.12.13', 1, '現場に足を運ぶことで、見えてきたもの', 'apparent_through'],
        ['2026.12.03', 2, 'ミャンマーレポート 2026年11月号', 'assets/pdf/2026年11月 ミャンマーレポート（月次総括）｜A CAN SOLUTIONS.pdf'],
        ['2026.11.30', 2, 'ミャンマー現地情報（11月30日版）', 'assets/pdf/20261130ミャンマーレポート.pdf'],
        ['2026.11.25', 3, 'AIの回答を「直す仕事」に価値がある', 'assets/pdf/AIの回答を「直す仕事」に価値がある.pdf'],
        ['2026.11.22', 1, 'ミャンマーの物価を調べる、本当の理由', 'ai_ewblog_punctuality'],
        ['2026.11.16', 2, 'ミャンマー現地情報（11月16日版）', 'assets/pdf/20261116ミャンマーレポート.pdf'],
        ['2026.11.15', 1, '時間を守ることより、大切にしたかったこと', 'ai_expands_punctuality'],
        ['2026.11.08', 1, 'AIが広げる、社員の可能性と会社の未来', 'ai_expands_employee'],
        ['2026.11.08', 1, '任せることと、手放すことは違う', 'delegating_and_letting'],
        ['2026.11.02', 2, 'ミャンマー現地レポート（概況・人材動向）', 'assets/pdf/2026年11月2日ミャンマーレポート（概況、人材関連）.pdf'],
        ['2026.11.01', 1, '信頼は順調な時ではなく困難な時に生まれる', 'trust-in-difficulty'],
        ['2026.11.01', 1, 'トラブルを乗り越えたその先にあるもの', 'beyond-trouble'],
        ['2026.10.28', 2, 'ミャンマー現地情報（10月28日版）', 'assets/pdf/ミャンマー状況（ACS発信） 261028.pdf'],
        ['2026.10.25', 1, 'AI×BPOで自動化率はどこまで上げられる？', 'automation-rate'],
        ['2026.10.25', 1, 'トラブルのときに見える、組織の本当の力', 'organization-power'],
        ['2026.10.18', 1, '距離ができたから、チームが近くなった', 'organizationnews'],
        ['2026.10.11', 1, '「できることをやる」に変えたら、組織が回り始めた', 'organization'],
        ['2026.10.03', 1, '支えるということ', 'sunday-support'],
        ['2026.09.27', 1, '3か月ぶりのミャンマーで、あらためて感じたこと', 'learning-loop'],
        ['2026.09.22', 1, 'AIの間違いを、会社の学びに変える', 'ai-learning-loop'],
        ['2026.09.10', 1, 'マニュアルを作ったのにBPOがうまくいかないのはなぜ？', 'blog-quality-pbo'],
        ['2025.11.04', 0, '広島市に日本法人を設立しました', '#foundation']
      ];

      records.sort(function (a, b) {
        return b[0].localeCompare(a[0]);
      });

      var filtersEl = document.getElementById('newsFilters');
      var yearsEl   = document.getElementById('newsYear');
      var resultsEl = document.getElementById('newsResults');
      var listEl    = document.getElementById('allnews');
      var emptyEl   = document.getElementById('newsEmpty');
      var pagesEl   = document.getElementById('newsPages');
      var resetEl   = document.getElementById('newsReset');

      var archiveView    = document.getElementById('archiveView');
      var postHoliday    = document.getElementById('postHoliday');
      var postFoundation = document.getElementById('postFoundation');

      // Populate year selector
      var yearSet = [];
      records.forEach(function (r) {
        var y = r[0].slice(0, 4);
        if (yearSet.indexOf(y) === -1) yearSet.push(y);
      });
      yearSet.forEach(function (y) {
        yearsEl.add(new Option(y + '年', y));
      });

      var dateJST = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Tokyo' }).format(new Date());

      // NEW shows only on the latest published post, until a newer one is posted (same rule as index.php)
      var latest = records.find(function (r) {
        return r[0].replace(/\./g, '-') <= dateJST;
      });
      var latestDate = latest ? latest[0] : '';

      function escHtml(str) {
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function renderRow(rec) {
        var date  = rec[0];
        var c     = rec[1];
        var title = rec[2];
        var url   = rec[3];
        var local = url.charAt(0) === '#';
        var iso   = date.replace(/\./g, '-');
        var mark  = date === latestDate ? '<span class="news-fresh">NEW</span>' : '';
        var isPdf = /\.pdf$/i.test(url);
        var pdf   = isPdf ? '<span class="news-pdf"><svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-file"/></svg>PDF</span>' : '';
        var tagCls = c > 0 ? ' news-tag c' + c : ' news-tag';
        var arrowIcon = local ? '#news-ic-arrow' : '#news-ic-ext';
        var extAttrs = local ? '' : ' target="_blank" rel="noopener" title="新しいタブで開く"';

        return (
          '<li>' +
            '<a class="news-item" href="' + escHtml(url) + '"' + extAttrs + '>' +
              '<div class="news-meta">' +
                '<time datetime="' + iso + '">' + escHtml(date) + '</time>' +
                '<span class="' + tagCls.trim() + '">' + escHtml(categories[c]) + '</span>' +
              '</div>' +
              '<div class="news-subject">' +
                escHtml(title) + pdf + mark +
              '</div>' +
              '<span class="news-go" aria-hidden="true">' +
                '<svg viewBox="0 0 24 24"><use href="' + arrowIcon + '"/></svg>' +
              '</span>' +
            '</a>' +
          '</li>'
        );
      }

      var filter  = -1;
      var page    = 1;
      var perPage = 10;

      function draw() {
        var selectedYear = yearsEl.value;
        var rows = records.filter(function (r) {
          return (filter === -1 || filter === r[1]) && r[0].indexOf(selectedYear) === 0;
        });

        var total  = rows.length;
        var nPages = Math.ceil(total / perPage);
        if (page > nPages && nPages > 0) page = 1;
        var first  = (page - 1) * perPage;

        resultsEl.innerHTML =
          '<span>全<strong>' + total + '</strong>件</span>' +
          '<span class="news-count">' + (total ? (first + 1) + '〜' + Math.min(first + perPage, total) + '件を表示' : '') + '</span>';

        listEl.innerHTML = rows.slice(first, first + perPage).map(renderRow).join('');
        emptyEl.hidden = total !== 0;

        var filterButtons = filtersEl.querySelectorAll('button');
        filterButtons.forEach(function (b, i) {
          b.setAttribute('aria-pressed', String(i === filter + 1));
        });

        pagesEl.innerHTML = '';
        pagesEl.hidden = nPages < 2;
        if (nPages < 2) return;

        function addPageBtn(number, html, label, current) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.innerHTML = html;
          btn.setAttribute('aria-label', label);
          if (current) btn.setAttribute('aria-current', 'page');
          btn.disabled = number < 1 || number > nPages;
          btn.addEventListener('click', function () {
            if (number === page) return;
            page = number;
            draw();
            listEl.scrollIntoView({ block: 'start', behavior: 'smooth' });
            listEl.focus({ preventScroll: true });
          });
          pagesEl.appendChild(btn);
        }

        addPageBtn(page - 1, '<svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr"/></svg>', '前のページ', false);
        for (var i = 1; i <= nPages; i++) {
          addPageBtn(i, String(i), i + 'ページ目', i === page);
        }
        addPageBtn(page + 1, '<svg aria-hidden="true" viewBox="0 0 24 24"><use href="#news-ic-arr"/></svg>', '次のページ', false);
      }

      // Build filter buttons
      ['すべて'].concat(categories).forEach(function (label, idx) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = label;
        btn.addEventListener('click', function () {
          filter = idx - 1;
          page = 1;
          draw();
        });
        filtersEl.appendChild(btn);
      });

      yearsEl.addEventListener('change', function () {
        page = 1;
        draw();
      });

      resetEl.addEventListener('click', function () {
        page = 1;
        filter = -1;
        yearsEl.value = '';
        draw();
        var firstBtn = filtersEl.querySelector('button');
        if (firstBtn) firstBtn.focus();
      });

      // Hash routing between archive list & notice detail articles
      function route() {
        var h = window.location.hash;
        var isHoliday    = h === '#holiday';
        var isFoundation = h === '#foundation';
        var isArchive    = !isHoliday && !isFoundation;

        archiveView.hidden    = !isArchive;
        postHoliday.hidden    = !isHoliday;
        postFoundation.hidden = !isFoundation;

        window.scrollTo(0, 0);
        document.title = (isHoliday
          ? '年末年始の営業と休業期間中の対応について'
          : isFoundation
            ? '広島市に日本法人を設立しました'
            : '新着情報') + ' | A CAN SOLUTIONS';
      }

      // Clicking "新着情報一覧へ戻る" clears hash cleanly without reload
      document.querySelectorAll('.news-back, .news-post .news-crumb a[href="news"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
          if (window.location.hash) {
            e.preventDefault();
            history.pushState(null, '', window.location.pathname);
            route();
          }
        });
      });

      window.addEventListener('hashchange', route);
      draw();
      route();
    })();
  </script>
</body>
</html>
