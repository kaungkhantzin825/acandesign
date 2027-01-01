<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#ffffff" />
  <?php $seo = [
    'title'       => 'ミャンマーBPO・KPO・AIデータサービス | A CAN SOLUTIONS',
    'description' => 'A CAN SOLUTIONSは、日本とミャンマー・ヤンゴンを拠点に、BPO・KPO・AIアノテーション・AI学習データ作成・システム開発を日本品質で提供するアウトソーシング企業です。日本語対応・24時間365日体制で業務を支援します。',
    'path'        => '/',
  ]; include 'seo-head.php'; ?>
  <link rel="icon" type="image/webp" href="assets/img/logo.webp" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Anonymous+Pro:wght@400;700&family=Noto+Sans+JP:wght@400;500;700;900&family=Roboto+Mono:wght@400;500;700&display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="assets/css/main.css" />
  <script>
    (function () {
      var reveal = function () {
        document.documentElement.classList.add('ms-fonts-ready');
      };
      if (window.FontFace && document.fonts && document.fonts.load) {
        document.fonts.load('400 24px "Material Symbols Outlined"').then(function () {
          // load() can resolve slightly before the glyphs are actually
          // paintable; confirm with check() before revealing.
          if (document.fonts.check('24px "Material Symbols Outlined"')) {
            reveal();
          } else {
            setTimeout(reveal, 250);
          }
        }, function () {
          // load() can reject almost instantly for reasons unrelated to the
          // download actually finishing — don't treat that as "ready",
          // just fall through to the safety-net timeout below.
        });
      } else {
        reveal();
      }
      // Absolute safety net so icons never stay hidden forever even if the
      // above never fires (slow network, blocked request, etc.).
      setTimeout(reveal, 4000);
    })();
  </script>
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-P0PTLK09E6"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-P0PTLK09E6');
</script>
<style>
 .site-footer__inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    margin-top: -1px;
}


.site-header__nav a {
    text-decoration: none;
    color: var(--color-ink);
    font-size: 15px;
    font-weight: bold;
    font-family: "Anonymous Pro", monospace;
    white-space: nowrap;
    transition: color var(--transition);
}
.site-header__cta {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.45rem 1.1rem;
    background: #004aad;
    color: #fff;
    text-decoration: none;
    border-radius: 999px;
    font-size: 16px;
    font-weight: 700;
    font-family: "Anonymous Pro", monospace;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background var(--transition), opacity var(--transition);
}
.site-header__cta--dl {
    background: #dc2626;
}
.site-header__cta--dl:hover {
    background: #b91c1c;
}

/* Mobile footer fix - match other pages layout */
@media (max-width: 767px) {
  .site-footer__nav {
    writing-mode: horizontal-tb !important;
    text-orientation: mixed !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    gap: 0.75rem !important;
  }
  
  .site-footer__link {
    writing-mode: horizontal-tb !important;
    text-orientation: mixed !important;
    white-space: nowrap !important;
  }
  
  .site-footer__divider {
    display: none !important;
  }
  
  .site-footer__row {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 1rem !important;
  }
}

/* ── Service Section Styles (imported from service.php) ── */
.service-php-section {
  position: relative;
  background: #ffffff;
  padding: 0;
  display: block;
}

/* Text over background image (Canva: HPデザインリニューアル p.3) */
.dl-hero {
  width: 86%;
  margin: 0 auto;
  background-color: #f4f7fc;
  background-image: url("assets/img/service-hero-bg.webp");
  background-repeat: no-repeat;
  background-size: cover;
  background-position: right center;
  aspect-ratio: 1324 / 414;
  min-height: 340px;
  display: flex;
  align-items: center;
}

.dl-hero__content {
  padding: 0 0 0 3.6%;
  max-width: 560px;
}

.dl-hero__eyebrow {
  margin: 0 0 0.35rem;
  font-size: clamp(1.25rem, 2.15vw, 1.85rem);
  font-weight: 700;
  letter-spacing: 0.05em;
  line-height: 1.4;
  color: #004aad;
}

.dl-hero__title {
  margin: 0 0 0.6rem;
  font-size: clamp(2.2rem, 3.75vw, 3.2rem);
  font-weight: 700;
  line-height: 1.4;
  color: #000000;
}

.dl-hero__lead {
  margin: 0 0 0.9rem;
  font-size: clamp(1.05rem, 1.6vw, 1.37rem);
  font-weight: 500;
  line-height: 1.4;
  color: #004aad;
}

.dl-hero__desc {
  margin: 0;
  font-size: clamp(0.8rem, 1.07vw, 0.92rem);
  font-weight: 500;
  line-height: 1.8;
  color: #000000;
}

.svc-wrap {
  width: 86%;
  max-width: 1240px;
  margin: 0 auto;
}

.svc-wrap img {
  max-width: 100%;
  height: auto;
}

.svc-wrap a {
  color: inherit;
}

.svc-section { margin-top: 3.5rem; }

.svc-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 3.5rem 1.75rem;  /* row gap = the old spacing between the two card sections */
}

.svc-card {
  background: #fff;
  padding: 1rem 0.75rem 1.25rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  transition: transform 0.2s;
}

.svc-card:hover {
  transform: translateY(-3px);
}

.svc-card__icon {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.25rem;
  flex-shrink: 0;
}

.svc-card__icon svg {
  width: 46px;
  height: 46px;
  fill: none;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.svc-card__title {
  font-size: 1.5rem;
  font-weight: 900;
  text-align: center;
  margin: 0 0 0.15rem;
  line-height: 1.25;
}

.svc-card__subtitle {
  font-family: "Anonymous Pro", monospace;
  font-size: 0.88rem;
  font-weight: 700;
  text-align: center;
  letter-spacing: 0.02em;
  margin: 0 0 0.9rem;
  min-height: 1.2em;
}

.svc-card__desc {
  font-size: 0.83rem;
  font-weight: 600;
  color: #374151;
  text-align: center;
  line-height: 1.75;
  margin: 0 0 1.5rem;
  min-height: 3.5em;
}

.svc-card__features {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0.4rem;
  margin-bottom: 1.75rem;
  width: 100%;
}

.svc-card__feature {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.svc-card__feature-icon {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
  flex-shrink: 0;
}

.svc-card__feature-icon svg {
  width: 24px;
  height: 24px;
  fill: none;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.svc-card__feature-icon .feature-img-icon {
  width: 32px;
  height: 32px;
  object-fit: contain;
}

.svc-card__icon .iconimage {
  width: 60px;
  height: 60px;
  object-fit: contain;
}

.svc-feature-item__icon .feature-row-img-icon {
  width: 48px;
  height: 48px;
  object-fit: contain;
}

.svc-card__feature span.svc-card__feature-label {
  font-size: 0.66rem;
  font-weight: 700;
  color: #334155;
  line-height: 1.3;
  margin-top: 0.45rem;
  max-width: 78px;
  display: block;
}

.svc-card__btn {
  margin-top: auto;
  width: 100%;
  min-height: 52px;
  display: inline-flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.5rem 0.5rem 0.5rem 1.4rem;
  border-radius: 999px;
  color: #ffffff !important;
  font-size: 0.95rem;
  font-weight: 700;
  text-decoration: none;
  transition: opacity 0.2s, transform 0.2s;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.svc-card__btn:hover,
.svc-card__btn:focus {
  color: #ffffff !important;
  opacity: 0.92;
  transform: translateY(-1px);
}

.svc-wrap a.svc-card__btn,
.svc-wrap a.svc-card__btn:hover,
.svc-wrap a.svc-cta__btn,
.svc-wrap a.svc-cta__btn:hover {
  color: #ffffff !important;
}

.svc-card__btn > span:first-child {
  flex: 1;
  text-align: center;
  line-height: 1.3;
  padding-right: 0.4rem;
}

.svc-card__btn-icon {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.svc-card__btn-icon svg {
  width: 16px;
  height: 16px;
  stroke-width: 3.2;
  fill: none;
  stroke-linecap: round;
  stroke-linejoin: round;
}

/* Color themes */
.svc-card--blue .svc-card__icon { background: #eaf1ff; }
.svc-card--blue .svc-card__icon svg { stroke: #0037c1; }
.svc-card--blue .svc-card__title, .svc-card--blue .svc-card__subtitle { color: #0037c1; }
.svc-card--blue .svc-card__feature-icon svg { stroke: #0037c1; }
.svc-card--blue .svc-card__btn { background: #004aad; }
.svc-card--blue .svc-card__btn-icon svg { stroke: #004aad; }

.svc-card--navy .svc-card__icon { background: #e8ecfb; }
.svc-card--navy .svc-card__icon svg { stroke: #0035a8; }
.svc-card--navy .svc-card__title, .svc-card--navy .svc-card__subtitle { color: #0035a8; }
.svc-card--navy .svc-card__feature-icon svg { stroke: #0035a8; }
.svc-card--navy .svc-card__btn { background: #004aad; }
.svc-card--navy .svc-card__btn-icon svg { stroke: #004aad; }

.svc-card--green .svc-card__icon { background: #e8f9ee; }
.svc-card--green .svc-card__icon svg { stroke: #006b1a; }
.svc-card--green .svc-card__title, .svc-card--green .svc-card__subtitle { color: #006b1a; }
.svc-card--green .svc-card__feature-icon svg { stroke: #006b1a; }
.svc-card--green .svc-card__btn { background: #006b1a; }
.svc-card--green .svc-card__btn-icon svg { stroke: #006b1a; }

.svc-card--purple .svc-card__icon { background: #f2ecfe; }
.svc-card--purple .svc-card__icon svg { stroke: #3d20a2; }
.svc-card--purple .svc-card__title { color: #3d20a2; }
.svc-card--purple .svc-card__feature-icon svg { stroke: #3d20a2; }
.svc-card--purple .svc-card__btn { background: #3d20a2; }
.svc-card--purple .svc-card__btn-icon svg { stroke: #3d20a2; }

.svc-card--orange .svc-card__icon { background: #fef1e8; }
.svc-card--orange .svc-card__icon svg { stroke: #d86300; }
.svc-card--orange .svc-card__title { color: #d86300; }
.svc-card--orange .svc-card__feature-icon svg { stroke: #d86300; }
.svc-card--orange .svc-card__btn { background: #d86300; }
.svc-card--orange .svc-card__btn-icon svg { stroke: #d86300; }

.svc-card--teal .svc-card__icon { background: #e6f6fa; }
.svc-card--teal .svc-card__icon svg { stroke: #005c86; }
.svc-card--teal .svc-card__title { color: #005c86; }
.svc-card--teal .svc-card__feature-icon svg { stroke: #005c86; }
.svc-card--teal .svc-card__btn { background: #005c86; }
.svc-card--teal .svc-card__btn-icon svg { stroke: #005c86; }

.svc-cta {
  margin-top: 3.5rem;
  background: #edf4ff;
  border-radius: 24px;
  padding: 2rem 3rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.5rem;
}

.svc-cta__text {
  flex: 1;
}

.svc-cta__text h3 {
  font-size: 1.45rem;
  font-weight: 900;
  margin: 0 0 0.75rem;
  color: #12499e;
  letter-spacing: -0.01em;
}

.svc-cta__text p {
  font-size: 0.88rem;
  font-weight: 700;
  color: #374151;
  margin: 0;
  line-height: 1.85;
}

.svc-cta__icon {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.svc-cta__actions {
  display: flex;
  flex-direction: column;
  gap: 0.85rem;
  flex-shrink: 0;
  width: 220px;
}

.svc-cta__btn {
  width: 100%;
  height: 48px;
  display: inline-flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 0.45rem 0 1.4rem;
  border-radius: 999px;
  font-size: 0.95rem;
  font-weight: 700;
  text-decoration: none;
  color: #fff;
  white-space: nowrap;
  transition: opacity 0.2s, transform 0.2s;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.svc-cta__btn:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

.svc-cta__btn > span:first-child {
  flex: 1;
  text-align: center;
  line-height: 1;
}

.svc-cta__btn--primary { background: #0047ba; }
.svc-cta__btn--secondary { background: #dc2626; }

.svc-cta__btn-icon {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.svc-cta__btn-icon svg {
  width: 14px;
  height: 14px;
}
.svc-cta__btn--primary .svc-cta__btn-icon svg { stroke: #0047ba; stroke-width: 3; fill: none; stroke-linecap: round; stroke-linejoin: round; }
.svc-cta__btn--secondary .svc-cta__btn-icon svg { stroke: #dc2626; stroke-width: 3; fill: none; stroke-linecap: round; stroke-linejoin: round; }

.svc-features-row {
  margin: 3rem 0 3.5rem;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0;
}

.svc-feature-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.5rem 1.5rem;
}

.svc-feature-item + .svc-feature-item {
  border-left: 1.5px solid #d1d5db;
}

.svc-feature-item__icon {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.svc-feature-item__icon svg {
  width: 44px;
  height: 44px;
  stroke: #111827;
  fill: none;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.svc-feature-item strong {
  display: block;
  font-size: 0.95rem;
  font-weight: 700;
  color: #12499e;
  margin-bottom: 0.25rem;
}

.svc-feature-item span {
  font-size: 0.78rem;
  color: #4b5563;
  line-height: 1.6;
}

.iconimage {
  width: 49px;
}

/* Mid widths: the copy starts to overlap the AI illustration. */
@media (max-width: 1200px) {
  .dl-hero {
    background-image:
      linear-gradient(90deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0.7) 45%, rgba(255, 255, 255, 0) 65%),
      url("assets/img/service-hero-bg.webp");
    background-position: center, right center;
  }
}

@media (max-width: 900px) {
  .svc-grid { grid-template-columns: repeat(2, 1fr); row-gap: 2.5rem; }
  .svc-card__features { grid-template-columns: repeat(2, 1fr); }
  .svc-cta { flex-direction: column; text-align: center; padding: 2rem 1.5rem; }
  .svc-cta__actions { width: 100%; max-width: 280px; }
  .svc-features-row { grid-template-columns: 1fr; gap: 1.25rem; max-width: 560px; margin-inline: auto; }
  .svc-feature-item + .svc-feature-item { border-left: none; }
}

@media (max-width: 768px) {
  .svc-wrap { width: 92%; }
  /* Banner is too short to hold the copy: let it grow and fade the left
     side to white so the text stays legible over the illustration. */
  .dl-hero {
    width: 92%;
    aspect-ratio: auto;
    min-height: 0;
    background-image:
      linear-gradient(90deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 55%, rgba(255, 255, 255, 0.35) 100%),
      url("assets/img/service-hero-bg.webp");
    background-position: center, 72% center;
    padding: 2rem 0;
  }
  .dl-hero__content { padding: 0 1.25rem; max-width: 100%; }
  .dl-hero__desc br { display: none; }
  /* .ai-hero / .ai-inner / .dev-hero / .dev__inner are widened in the
     max-width:768px block at the end of this stylesheet — their base rules
     are declared further down, so an override up here never wins. */
  .svc-grid { grid-template-columns: 1fr; }
  .svc-features-row { grid-template-columns: 1fr; gap: 1.5rem; }
  .svc-feature-item { padding: 0; }
  .svc-feature-item + .svc-feature-item { border-left: none; }
  .svc-cta { flex-direction: column; text-align: center; }
  .svc-cta__actions { width: 100%; }
  .svc-cta__btn { justify-content: space-between; }
}

/* ══════════════════════════════
   ACAN-DEV.PHP SECTION (imported from acan-dev.php)
   Technology / Webサイト・システム開発
══════════════════════════════ */
.dev {
  --dev-blue: #1d20b2;
  --dev-blue2: #1f4fa0;
  --dev-blue3: #0a26d5;
  --dev-blue-soft: #eaf1fb;
  --dev-ink: #004aad;
  --dev-muted: #5b6472;
  --dev-light-blue: #c1d5f9;
  color: var(--dev-ink);
  font-family: "Noto Sans JP", sans-serif;
}

.dev__inner {
  /* width: 86%; */
  width: 95%;
  max-width: var(--container-max);
  margin: 0 auto;
  padding: 0;
}

/* ── breadcrumb ── */
.dev-bc {
  font-size: 0.75rem;
  color: var(--dev-ink);
  padding: 0.9rem 0 0.2rem;
  font-family: "Noto Sans JP", sans-serif;
}

.dev-bc a { color: var(--dev-blue); }
.dev-bc a:hover { text-decoration: underline; }

/* ── HERO (full-bleed background image) ── */
.dev-hero {
    background-image:
    /* linear-gradient(
        180deg,
        rgba(255, 255, 255, 0.1) 0%,
        rgba(255, 255, 255, 0.30) 30%,
        rgba(255, 255, 255, 0.35) 40%
    ), */
    url("assets/img/dev-hero.webp");
    background-repeat: no-repeat, no-repeat;
    background-size: cover, cover;
    background-position: center, right center;
    width: 86%;
    margin: 0 auto;
}

.dev-hero .dev__inner {
    padding-top: 0.4rem;
    padding-bottom: 2rem;
    display: flex;
    flex-direction: column;
}

.dev-hero__content {
  max-width: 620px;
  padding: 1.2rem 0 1.6rem;
}

.dev-hero__eyebrow {
  font-family: "Noto Sans JP", sans-serif;
  font-size: 20px;
  font-weight: 700;
  letter-spacing: 0.04em;
  color: var(--dev-blue);
  margin: 0 0 0.4rem;
}

.dev-hero__title {
  margin: 0 0 1rem;
  font-size: 45px;
  font-weight: 900;
  line-height: 1.15;
  letter-spacing: 0.01em;
  color: var(--dev-ink);
}

.dev-hero__lead {
  margin: 0 0 0.8rem;
  font-size: clamp(1.05rem, 2.4vw, 1.35rem);
  font-weight: 700;
  line-height: 1.55;
  color: var(--dev-blue);
}

.dev-hero__desc {
  margin: 0;
  font-size: 0.92rem;
  line-height: 1.9;
  color: #001524;
  font-weight: bolder;
  max-width: 34em;
}

/* 3 feature columns inside one white panel, overlapping bottom of hero image */
.dev-hcards {
  margin-top: auto;
  align-self: flex-start;
  width: 100%;
  max-width: 610px;
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 18px 42px rgba(20, 33, 58, 0.13);
  padding: 1.5rem 1rem;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.5rem;
  border: 1px solid #000;
}

.dev-hcard {
  text-align: center;
  padding: 0 0.9rem;
  position: relative;
}

.dev-hcard + .dev-hcard::before {
  content: "";
  position: absolute;
  left: 0;
  top: 6%;
  bottom: 6%;
  width: 1px;
  background: #5a5b5e;
}

.dev-hcard__ic {
  width: 46px;
  height: 46px;
  margin: 0 auto 0.55rem;
  color: var(--dev-blue);
  display: grid;
  place-items: center;
}

.dev-hcard__ic svg { width: 42px; height: 42px; }

.dev-hcard__title {
  margin: 0 0 0.4rem;
  font-size: 0.82rem;
  font-weight: 700;
  line-height: 1.35;
  color: var(--dev-blue);
}

.dev-hcard__desc {
  margin: 0;
  font-size: 0.68rem;
  line-height: 1.7;
  color: var(--dev-muted);
  font-weight: bolder;
}

@media (min-width: 641px) and (max-width: 1023px) {
  /* Tablets: the copy runs over the busy photo — fade the left side. */
  .dev-hero {
    background-image:
      linear-gradient(90deg, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.82) 55%, rgba(255, 255, 255, 0.2) 100%),
      url("assets/img/dev-hero.webp");
    background-position: center, center right;
  }
}

@media (max-width: 640px) {
  .dev-hero {
    background-image:
      linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.8) 40%, rgba(255, 255, 255, 0.62) 100%),
      url("assets/img/dev-hero.webp");
    background-position: center, center right;
  }
  .dev-hero .dev__inner { min-height: 0; }
  .dev-hero__content { max-width: 100%; }
  .dev-hcards { grid-template-columns: 1fr; gap: 1.2rem; max-width: 100%; }
  .dev-hcard + .dev-hcard::before { left: 12%; right: 12%; top: -0.6rem; bottom: auto; width: auto; height: 1px; }
}

@media (max-width: 592px) {
  .dev-sec.dev-sec-team { margin-top: 0; }
  .dev-sec.dev-sec-service { padding-top: 0; margin-top: 20px; }
  .dev-tp__ic img { margin: 0 auto 0.6rem; }
  .dev-tp { text-align: center !important; }
}

@media (max-width: 400px) {
  .dev-sec.dev-sec--tint.dev-sec-team { margin-top: 0; }
}

/* ── SECTION shell ── */
.dev-sec { padding: 3.2rem 0; }
.dev-sec--tint {
   background: #f5f8fd; }

.dev-sec__head { text-align: center; margin-bottom: 2rem; }

.dev-sec__title {
  display: inline-block;
  margin: 0;
  font-size: clamp(1.4rem, 3.5vw, 2rem);
  font-weight: 900;
  color: var(--dev-ink);
}

.dev-sec__title::after {
  content: "";
  display: block;
  width: 100%;
  height: 4px;
  border-radius: 2px;
  background: var(--dev-muted);
  margin: 0.7rem auto 0;
}

.dev-work__note::after {
  content: "";
  display: block;
  width: 50%;
  height: 4px;
  border-radius: 2px;
  background: var(--dev-muted);
  margin: 0.7rem auto 0;
}

.dev-sec__title.skip-underline::after { display: none; }

/* ── WHY (3-step flow with arrows) ── */
.dev-why {
  display: flex;
  flex-wrap: nowrap;
  align-items: stretch;
  justify-content: center;
  gap: 0.4rem;
}

.dev-why__item {
  position: relative;
  flex: 1 1 0;
  min-width: 0;
  max-width: 340px;
  text-align: left;
  padding: 1.3rem 1.4rem;
  border: 2px solid var(--dev-blue-soft);
  border-radius: 14px;
  background: #fff;
  overflow: hidden;
}

.dev-why__num {
  position: absolute;
  top: 1.3rem;
  left: 1.4rem;
  z-index: 2;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  border: 4px solid var(--dev-blue);
  color: var(--dev-blue);
  display: grid;
  place-items: center;
  font-family: 'Roboto Mono', monospace;
  font-size: 1.7rem;
  font-weight: 700;
  line-height: 1;
}

.dev-why__main { display: flex; align-items: center; gap: 0.9rem; margin-top: 18px; }
.dev-why__text { flex: 1 1 auto; min-width: 0; }

.dev-why__title {
  margin: 0 0 0.7rem;
  padding-left: calc(38px + 1rem);
  min-height: 38px;
  display: flex;
  align-items: center;
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--dev-ink);
  text-wrap: nowrap;
}

.dev-why__desc { margin: 0; font-size: 0.85rem; line-height: 1.85; color: var(--dev-ink); }

.dev-why__ic { flex: 0 0 auto; width: 62px; height: 62px; object-fit: contain; opacity: 0.85; }
.dev-why__ic.myanmar-flag { width: 100px; height: 100px; object-fit: contain; }
.dev-why__arrow { flex: 0 0 auto; width: 44px; height: auto; align-self: center; object-fit: contain; }

@media (max-width: 1000px) {
  .dev-why { flex-direction: column; align-items: center; gap: 0.6rem; }
  .dev-why__item { flex: 0 0 auto; max-width: 440px; width: 100%; }
  .dev-why__arrow { width: 34px; transform: rotate(90deg); }
}

/* ── SERVICE CONTENT (4 cards) ── */
.dev-serv { display: grid; grid-template-columns: 1fr; gap: 1.2rem; }

@media (min-width: 600px) {
  .dev-serv { grid-template-columns: repeat(2, 1fr); }
}

@media (min-width: 1000px) {
  .dev-serv { grid-template-columns: repeat(4, 1fr); }
}

.dev-scard {
  background: #fff;
  border: 1px solid #e6edf7;
  border-radius: 14px;
  padding: 1.8rem 1.3rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  box-shadow: 0 8px 20px rgba(20, 33, 58, 0.05);
}

.dev-scard__ic {
  width: 76px;
  height: 76px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  margin-bottom: 1.1rem;
}

.dev-scard__ic img { width: 75px; height: 75px; object-fit: contain; }

.dev-scard__title { margin: 0 0 0.7rem; font-size: 1rem; font-weight: 700; color: var(--dev-blue3); }

.dev-scard__desc {
  margin: 0 0 1.1rem;
  font-size: 0.82rem;
  line-height: 1.8;
  color: var(--dev-muted);
  text-align: left;
  flex: 1;
  font-weight: bolder;
}

.dev-scard__tag {
  font-size: 0.72rem;
  font-weight: 700;
  color: var(--dev-blue3);
  background: var(--dev-blue-soft);
  border-radius: 8px;
  padding: 0.35rem 0.8rem;
}

/* ── TEAM ── */
.dev-team__grid { display: grid; grid-template-columns: 1fr; gap: 2rem; align-items: center; }

@media (min-width: 900px) {
  .dev-team__grid { grid-template-columns: 1fr 1fr; }
}

.dev-team__en { font-family: "Anonymous Pro", monospace; font-size: 0.9rem; font-weight: 700; color: var(--dev-ink); margin: 0 0 0.2rem; }
.dev-team__jp { margin: 0 0 1rem; font-size: clamp(1.4rem, 3.5vw, 1.9rem); font-weight: 900; color: var(--dev-ink); }
.dev-team__desc { margin: 0 0 1.6rem; font-size: 0.9rem; line-height: 1.9; color: var(--dev-muted); font-weight: bolder; }

.dev-team__media {
  width: 100%;
  aspect-ratio: 16 / 10;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(20, 33, 58, 0.16);
}

.dev-team__points { display: grid; grid-template-columns: 1fr; gap: 0.9rem; }

@media (min-width: 520px) {
  .dev-team__points { grid-template-columns: repeat(3, 1fr); }
}

.dev-tp { text-align: center; width: 100%; }

.dev-tp__ic img {
  width: 80px;
  height: 80px;
  color: var(--dev-blue);
  display: grid;
  place-items: center;
  margin: 0 auto 0.6rem;
}

.dev-tp__t { margin: 0 0 0.3rem; font-size: 0.9rem; font-weight: 700; color: var(--dev-blue); }
.dev-tp__d { margin: 0; font-size: 0.75rem; line-height: 1.7; color: var(--dev-muted); font-weight: bolder; }

/* ── PORTFOLIO ── */
.dev-work { display: grid; grid-template-columns: 1fr; gap: 2.4rem 1.6rem; max-width: 560px; margin: 0 auto; }

@media (min-width: 760px) {
  .dev-work { grid-template-columns: repeat(3, 1fr); max-width: none; }
}

.dev-wcard { background: none; border: none; border-radius: 0; box-shadow: none; }
.dev-wcard__media { width: 100%; margin-bottom: 0.9rem; padding: 0 25px; }
.dev-wcard__media img { display: block; width: 100%; height: auto; }
.dev-wcard__body { padding: 0; font-weight: 700; }
.dev-wcard__row { margin: 0.2rem 0; font-size: 0.8rem; line-height: 1.8; color: #1f2937; }
.dev-work__note { text-align: center; font-size: 0.7rem; color: var(--dev-muted); margin: 0; font-weight: bolder }

/* ── CTA banner + contact (copied from profile.php pattern) ── */
.prof-bottom-row { width: 86%; max-width: 1168px; margin: 3rem auto 2rem; display: flex; gap: 1.5rem; align-items: stretch; }
.prof-cta-banner { flex: 0 0 320px; overflow: hidden; position: relative; min-height: 200px; }
.prof-cta-banner__bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.prof-cta-banner__content { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: space-between; align-items: flex-end; padding: 1.5rem; gap: 1rem; }
.prof-cta-banner__text { margin-left: 98px; align-self: center; color: #fff; font-size: 12px; font-weight: 700; line-height: 1.7; }
.prof-cta-banner__btns { display: flex; flex-direction: column; align-items: center; gap: 0.8rem; }
.prof-cta-banner__btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.5rem 0.4rem 1rem; border-radius: 999px; font-size: 0.8rem; font-weight: 700; text-decoration: none; white-space: nowrap; transition: opacity .2s; justify-content: space-between; }
.prof-cta-banner__btn::after { content: '→'; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; background: #fff; font-size: 16px; font-weight: bold; flex-shrink: 0; }
.prof-cta-banner__btn:hover { opacity: 0.85; }
.prof-cta-banner__btn--dl { background: #dc2626; color: #fff; }
.prof-cta-banner__btn--dl::after { color: #dc2626; }
.prof-cta-banner__btn--contact { background: #12499e; color: #fff; }
.prof-cta-banner__btn--contact::after { color: #12499e; }
.prof-contact { flex: 1; min-width: 0; margin: 0; background: #f7f7f7; border-radius: 12px; padding: 1rem 1.5rem; }
.prof-contact__title { font-size: 17px; font-weight: 700; color: #13499e; margin-bottom: 1rem; }
.prof-contact__cards { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
.prof-contact__card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.3rem 1.2rem; display: flex; align-items: flex-start; gap: 0.9rem; }
.prof-contact__icon { width: 71px; flex-shrink: 0; object-fit: contain; }
.prof-contact__label { font-size: 15px; font-weight: 700; color: #13499e; margin: 0 0 0.15rem; }
.prof-contact__hours { font-size: 13px; color: #9ca3af; margin: 0 0 0.2rem; font-family: "Anonymous Pro", monospace; }
.prof-contact__value { font-size: 25px; font-weight: 400; color: #000; margin: 0; line-height: 1.2; }
.prof-contact__link { font-size: 23px; font-weight: 400; color: #000; text-decoration: none; overflow-wrap: anywhere; }
.prof-contact__link:hover { text-decoration: underline; color: #12499e; }

@media (max-width: 768px) {
  .prof-bottom-row { width: 92%; flex-direction: column; margin: 2rem auto; }
  .prof-cta-banner { flex: none; width: 100%; min-height: 180px; }
  .prof-cta-banner__text { margin-left: 0; text-align: center; }
  .prof-cta-banner__btns { width: 100%; }
  .prof-cta-banner__btn { justify-content: center; }
  .prof-contact { padding: 1.2rem; }
  .prof-contact__cards { grid-template-columns: 1fr; }
}
/* ── Data Services Section (imported from data-services.php) ── */
.ai-page {
  padding-top: 0;
}

.ai-inner {
  width: 86%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0;
}

.ai-bc {
  font-size: 0.8rem;
  color: #000;
  padding: 0 0 0.8rem;
  margin: 0;
  font-weight: 500;
}

.ai-bc a {
  color: #000;
  text-decoration: none;
}

.ai-bc a:hover {
  text-decoration: underline;
}

.ai-bc span {
  font-weight: 700;
  color: #0038a8;
}

.ai-hero {
  width: 86%;
  margin: 0 auto;
  background-color: #ffffff;
  background-image:
    linear-gradient(90deg, #ffffff 0%, #ffffff 42%, rgba(255, 255, 255, 0.92) 50%, rgba(255, 255, 255, 0) 90%),
    url("assets/img/ai-header-banner.webp") !important;
  background-repeat: no-repeat, no-repeat;
  background-position: center, right center;
  background-size: cover, cover;
  min-height: 460px;
  padding: 3rem 0;
  display: flex;
  align-items: center;
}

.ai-hero .ai-inner {
  width: 100%;
  max-width: none;
  margin: 0;
  padding: 0;
}

.ai-hero__content {
  max-width: 520px;
}

.ai-hero__title {
  font-size: clamp(2.2rem, 4vw, 3.2rem);
  font-weight: 900;
  color: #0038a8;
  margin: 0.6rem 0 0.2rem;
  line-height: 1.25;
  letter-spacing: -0.01em;
}

.ai-hero__subtitle {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1d4ed8;
  margin: 0 0 1.5rem;
  font-family: 'Roboto Mono', monospace;
}

.ai-hero__lead {
  font-size: 1.15rem;
  font-weight: 700;
  color: #1e293b;
  line-height: 1.6;
  margin: 0 0 1.2rem;
}

.ai-hero__desc {
  font-size: 0.88rem;
  color: #4b5563;
  line-height: 1.85;
  margin: 0;
  font-weight: 500;
}

/* Soft white halo so the copy stays legible wherever it overlaps the banner
   graphic. Invisible against the white parts of the hero, so it is safe to
   apply at every breakpoint rather than only on mobile. */
.ai-hero .ai-bc,
.ai-hero__title,
.ai-hero__subtitle,
.ai-hero__lead,
.ai-hero__desc {
  text-shadow: 0 0 2px rgba(255, 255, 255, 0.95), 0 0 5px rgba(255, 255, 255, 0.9);
}

.ai-sec {
  padding: 3.5rem 0;
}

.ai-sec__head {
  text-align: center;
  margin-bottom: 2rem;
}

.ai-sec__title {
  font-size: clamp(1.4rem, 3vw, 1.85rem);
  font-weight: 900;
  color: #0038a8;
  margin: 0 0 1rem;
  display: inline-block;
  /* Without this the 340px ::after underline forces the shrink-to-fit
     heading wider than its container, scrolling the page sideways below
     ~370px. */
  max-width: 100%;
  position: relative;
}

.ai-sec__title::after {
  content: "";
  display: block;
  width: 450px; max-width: calc(100vw - 2.5rem);
  height: 3px;
  background: #6b7280;
  margin: 0.8rem auto 0;
  border-radius: 2px;
}

.ai-sec__intro {
  font-size: 0.92rem;
  color: #333333;
  max-width: 800px;
  margin: 0 auto;
  line-height: 1.8;
  font-weight: 500;
  text-align: center;
}

.ai-features-box {
  background: #f2f6fd;
  border-radius: 24px;
  padding: 3rem 1.8rem;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;
  margin-top: 2.2rem;
}

.ai-fcard {
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0 0.25rem;
}

.ai-fcard__ic {
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: #ffffff;
  border: 2px solid #93c5fd;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.2rem;
  color: #1d4ed8;
}

.ai-fcard__ic svg {
  width: 44px;
  height: 44px;
  stroke: #1d4ed8;
  fill: none;
  stroke-width: 1.6;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.ai-fcard__title {
  font-size: 0.98rem;
  font-weight: 800;
  color: #0038a8;
  margin: 0 0 0.6rem;
  line-height: 1.4;
}

.ai-fcard__desc {
  font-size: 0.78rem;
  color: #1d4ed8;
  line-height: 1.65;
  margin: 0;
  font-weight: 600;
}

.ai-services-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.8rem;
  margin-top: 2.2rem;
}

.ai-scard {
  background: #f2f6fd;
  border-radius: 24px;
  padding: 1.4rem;
  display: flex;
  flex-direction: column;
  border: 1px solid #e2e8f0;
  transition: transform 0.25s, box-shadow 0.25s;
}

.ai-scard:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px rgba(0, 56, 168, 0.08);
}

.ai-scard__media {
  position: relative;
  width: 100%;
  margin-bottom: 1.8rem;
}

.ai-scard__img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 16px;
  display: block;
}

.ai-scard__badge-ic {
  position: absolute;
  bottom: -22px;
  left: 14px;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: #ffffff;
  border: 2px solid #93c5fd;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #1d4ed8;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
  z-index: 5;
}

.ai-scard__badge-ic svg {
  width: 28px;
  height: 28px;
  stroke: #1d4ed8;
  fill: none;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}

.ai-scard__body {
  padding: 0.4rem 0.2rem 0.6rem;
  flex: 1;
  display: flex;
  flex-direction: column;
  text-align: center;
}

.ai-scard__title {
  font-size: 1.15rem;
  font-weight: 800;
  color: #0038a8;
  margin: 0 0 0.8rem;
  text-align: center;
}

.ai-scard__desc {
  font-size: 0.8rem;
  color: #333333;
  line-height: 1.7;
  margin: 0 0 1.2rem;
  font-weight: 500;
  text-align: center;
}

.ai-scard__list {
  list-style: none;
  padding: 0;
  margin: auto auto 0;
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  text-align: left;
}

.ai-scard__list li {
  font-size: 0.78rem;
  color: #333333;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.ai-scard__list li::before {
  content: "・";
  color: #0038a8;
  font-weight: bold;
}

.ai-workflow-box {
  background: #f2f6fd;
  border-radius: 24px;
  padding: 3rem 1.8rem;
  margin-top: 2.2rem;
}

.ai-steps-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 1.2rem;
  position: relative;
}

.ai-step {
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.ai-step__icon-wrap {
  position: relative;
  width: 86px;
  height: 86px;
  margin: 0 auto 1.2rem;
}

.ai-step__num {
  position: absolute;
  top: 0px;
  left: -42px;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 4px solid #004aad;
  color: #0038a8;
  font-size: 0.95rem;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #ffffff;
  font-family: 'Roboto Mono', monospace;
  z-index: 3;
  box-shadow: 0 2px 6px rgba(0, 56, 168, 0.1);
}

.ai-step__ic {
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: #ffffff;
  border: 2px solid #c7d6ff;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #b3ceed;
  box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);
}

.ai-step__ic svg {
  width: 42px;
  height: 42px;
  stroke: #1d4ed8;
  fill: none;
  stroke-width: 1.6;
  stroke-linecap: round;
  stroke-linejoin: round;
}
.ai-step__ic img {
  width: 60px;
  height: 60px;
}

.ai-step__title {
  font-size: 0.92rem;
  font-weight: 800;
  color: #004aad;
  margin: 0 0 0.5rem;
  line-height: 1.4;
  white-space: nowrap;
}

.ai-step__desc {
  font-size: 0.75rem;
  color: #333333;
  line-height: 1.65;
  margin: 0;
  font-weight: 500;
}

@media (max-width: 992px) {
  .ai-hero {
    width: 100vw;
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
    background-image:
      linear-gradient(to bottom, rgba(255, 255, 255, 0) calc(min(60vw, 360px) - 80px), #ffffff min(60vw, 360px)),
      url("assets/img/ai-header-banner.webp") !important;
    background-repeat: no-repeat;
    /* Artwork as a band across the top (right side = the AI brain), copy below it */
    background-position: center top, right top;
    background-size: 100% 100%, auto min(60vw, 360px);
    min-height: 0;
    padding: calc(min(60vw, 360px) - 1.5rem) 0 2rem;
  }

  .ai-hero__content {
    max-width: 100%;
    padding: 0 1.25rem;
  }

  .ai-bc,
  .ai-hero__title,
  .ai-hero__subtitle,
  .ai-hero__lead,
  .ai-hero__desc {
    text-shadow: 0 1px 3px #ffffff, 0 0 6px #ffffff, 0 0 14px rgba(255, 255, 255, 0.9);
  }

  .ai-bc {
    padding-bottom: 0.2rem;
  }

  .ai-hero__title {
    font-size: clamp(1.5rem, 6.5vw, 2rem);
    margin: 0.15rem 0 0.15rem;
  }

  .ai-hero__subtitle {
    font-size: 0.95rem;
    margin: 0 0 0.75rem;
  }

  .ai-hero__lead {
    font-size: 0.95rem;
    margin: 0 0 0.6rem;
  }

  .ai-hero__desc {
    font-size: 0.8rem;
  }

  .ai-features-box {
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem 1.2rem;
  }

  .ai-services-grid {
    grid-template-columns: 1fr;
    max-width: 480px;
    margin: 2rem auto 0;
  }

  .ai-steps-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem 1rem;
  }
}

@media (max-width: 600px) {
  .ai-features-box {
    grid-template-columns: 1fr;
  }

  .ai-steps-grid {
    grid-template-columns: 1fr;
  }

  .ai-sec {
    padding: 2.5rem 0;
  }
}

/* ══════════════════════════════════════════════════════════
   BPOHOME.PHP SECTION (merged from bpohome.php)
   BPOサービス
   ══════════════════════════════════════════════════════════ */
:root {
    --bpo-nav-blue: #0a66c2;
    --bpo-blue: #0066ff;
    --bpo-blue-dark1: #004aad;
    --bpo-blue-dark: #072a6b;
    --bpo-blue-light: #e8f0fe;
    --bpo-blue-border: #dce8f8;
    --bpo-text: #1a1a2e;
    --bpo-muted: #4b5563;
    --bpo-hero-border: #737373;
}

.bpo-page {
    padding-top: 0;
    color: var(--bpo-text);
    font-family: "Noto Sans JP", sans-serif;
    background: #ffffff;
    overflow-x: hidden;
}

.bpo-page *,
.bpo-page *::before,
.bpo-page *::after {
    box-sizing: border-box;
}

.bpo__inner {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 1.25rem;
}

/* ── Breadcrumb ── */
.bpo-bc {
    font-size: 0.8rem;
    font-weight: 700;
    color: #64748b;
    padding: 1.1rem 0 0.4rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.45rem;
}

.bpo-bc a {
    color: #1e293b;
    text-decoration: none;
    transition: color 0.2s;
}

.bpo-bc a:hover {
    color: var(--bpo-blue);
    text-decoration: underline;
}

.bpo-bc__sep {
    color: #94a3b8;
}

.bpo-bc__current {
    color: var(--bpo-nav-blue);
}

/* ── HERO SECTION ── */
.bpo-hero {
  margin: 0 auto;
    width: 86%;
    position: relative;
    background-color: #ffffff;
    background-image:
        linear-gradient(90deg, #ffffff 0%, rgba(255, 255, 255, 0.9) 22%, rgba(255, 255, 255, 0.55) 36%, rgba(255, 255, 255, 0.15) 48%, rgba(255, 255, 255, 0) 58%),
        url("assets/img/design-team/hero-desk1-cup-hd.webp");
    background-repeat: no-repeat, no-repeat;
    background-size: cover, cover;
    background-position: right center, right center;
    min-height: 560px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding-bottom: 2.2rem;
}

.bpo-hero .bpo__inner {
    width: 100%;
    position: relative;
    z-index: 2;
}

.bpo-hero__content {
    max-width: 580px;
    padding-top: 0.6rem;
}

.bpo-hero__eyebrow {
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--bpo-blue);
    letter-spacing: 0.04em;
    margin: 0 0 0.2rem;
}

.bpo-hero__title {
    margin: 0;
    font-size: clamp(2.4rem, 4.4vw, 3.2rem);
    font-weight: 900;
    line-height: 1.15;
    color: #000000;
    letter-spacing: -0.01em;
}

.bpo-hero__subtitle {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--bpo-blue);
    margin: 0.25rem 0 1.25rem;
    font-family: "Noto Sans JP", sans-serif;
}

.bpo-hero__lead {
    margin: 0 0 0.9rem;
    font-size: clamp(1.12rem, 2.1vw, 1.35rem);
    font-weight: 800;
    line-height: 1.5;
    color: var(--bpo-blue);
}

.bpo-hero__desc {
    margin: 0 0 1.8rem;
    font-size: 0.92rem;
    font-weight: 600;
    line-height: 1.85;
    color: #334155;
    max-width: 36em;
}

/* ── Hero 4-card Bar ── */
.bpo-hero-cards {
    width: 100%;
    max-width: 540px;
    background: #ffffff;
    border: 1.5px solid var(--bpo-hero-border);
    border-radius: 18px;
    box-shadow: 0 12px 28px rgba(15, 34, 58, 0.08);
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    padding: 0.9rem 0.5rem;
}

.bpo-hero-card {
    text-align: center;
    padding: 0.2rem 0.4rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.bpo-hero-card + .bpo-hero-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 10%;
    bottom: 10%;
    width: 1px;
    background: #e2e8f0;
}

.bpo-hero-card__ic {
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.45rem;
}

.bpo-hero-card__ic img {
    max-height: 50px;
    max-width: 50px;
    width: auto;
    object-fit: contain;
}

.bpo-hero-card__title {
    font-size: 0.84rem;
    font-weight: 800;
    color: var(--bpo-blue);
    margin: 0 0 0.15rem;
    line-height: 1.25;
    white-space: nowrap;
}

.bpo-hero-card__sub {
    font-size: 0.68rem;
    font-weight: 800;
    color: var(--bpo-muted);
    margin: 0;
    line-height: 1.35;
    white-space: nowrap;
}

.bpo-hero-card--highlight .bpo-hero-card__sub {
    color: var(--bpo-blue);
    font-weight: 800;
}

/* ── SECTION COMMON ── */
.bpo-sec {
    padding: 4.2rem 0 3.6rem;
    position: relative;
}

.bpo-sec__head {
    text-align: center;
    margin-bottom: 2.6rem;
}

.bpo-sec__title {
    display: inline-block;
    margin: 0;
    font-size: clamp(1.3rem, 2.3vw, 1.7rem);
    font-weight: 700;
    color: var(--bpo-blue-dark1);
    position: relative;
    padding-bottom: 0.55rem;
    letter-spacing: 0.01em;
}

.bpo-sec__title::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: calc(100% + 2.6rem);
    max-width: 100vw;
    height: 3px;
    background: #b4bac4;
    border-radius: 2px;
}

.bpo-sec__title--light {
    font-size: clamp(1.45rem, 2.7vw, 1.95rem);
    font-weight: 500;
    color: #1c3f86;
    letter-spacing: 0.06em;
}

.bpo-sec__title--light::after {
    width: calc(100% + 5rem);
}

/* ── SECTION 1: なぜ A CAN SOLUTIONSのBPOなのか ── */
.bpo-sec--why {
    padding: 2.2rem 0 2.6rem;
}

.bpo-sec--why .bpo-sec__head {
    margin-bottom: 1.4rem;
}

.bpo-why-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.3rem;
    max-width: 1060px;
    margin: 0 auto;
}

.bpo-why-card {
    position: relative;
    background: #ffffff;
    border: 1px solid #e3ebf7;
    border-radius: 8px;
    padding: 1.1rem 1.1rem 1.35rem;
    box-shadow: 0 2px 10px rgba(30, 64, 140, 0.06);
    display: flex;
    flex-direction: column;
    min-height: 200px;
    overflow: hidden;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.bpo-why-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(30, 64, 140, 0.1);
}

.bpo-why-card__badge {
    position: absolute;
    top: 0.95rem;
    left: 0.95rem;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #1446c8;
    color: #ffffff;
    font-size: 1rem;
    font-weight: 700;
    display: grid;
    place-items: center;
}

.bpo-why-card__icon {
    display: block;
    width: 62px;
    height: 54px;
    margin: 0.35rem auto 0.9rem;
    color: #1f4fd6;
}

.bpo-why-card__deco {
    position: absolute;
    right: 0.8rem;
    top: 40%;
    width: 60px;
    height: 60px;
    color: #b8cbf3;
    transform: translateY(-38%);
    pointer-events: none;
}

.bpo-why-card__title {
    position: relative;
    margin: 0 0 0.6rem;
    padding-right: 2.4rem;
    font-size: 0.95rem;
    font-weight: 700;
    color: #0d3a94;
    line-height: 1.4;
}

.bpo-why-card__desc {
    position: relative;
    margin: 0;
    padding-right: 2.4rem;
    font-size: 0.8rem;
    font-weight: 500;
    color: #2b2f36;
    line-height: 1.7;
}

/* ── SECTION 2: 主な業務 ── */
.bpo-sec--tasks {
    padding: 2.4rem 0 3rem;
    background: linear-gradient(180deg, #f7f9fd 0%, #f2f6fc 100%);
}

.bpo-sec--tasks .bpo-sec__head {
    margin-bottom: 1.4rem;
}

.bpo-tasks-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem 1rem;
}

.bpo-task-card {
    background: #ffffff;
    border-radius: 6px;
    padding: 1.5rem 1.2rem 1.5rem 1.3rem;
    box-shadow: 0 2px 12px rgba(30, 64, 140, 0.05);
    display: grid;
    grid-template-columns: 84px 1fr;
    align-items: center;
    gap: 0.9rem;
    min-height: 150px;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.bpo-task-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(30, 64, 140, 0.1);
}

.bpo-task-card__ic {
    width: 84px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bpo-task-card__ic img {
    width: 72px;
    max-width: 100%;
    max-height: 66px;
    height: auto;
    object-fit: contain;
}

.bpo-task-card__content {
    min-width: 0;
    text-align: center;
}

.bpo-task-card__title {
    margin: 0 0 0.7rem;
    font-size: 1rem;
    font-weight: 700;
    color: #1c4fb5;
    line-height: 1.35;
}

.bpo-task-card__badge {
    display: block;
    width: 100%;
    max-width: 200px;
    margin: 0 auto 0.75rem;
    background: #e3edfc;
    color: #1c4fb5;
    font-weight: 700;
    font-size: 0.95rem;
    padding: 0.35rem 0.6rem;
    border-radius: 4px;
    letter-spacing: 0.01em;
}

.bpo-task-card__desc {
    margin: 0;
    font-size: 0.8rem;
    font-weight: 700;
    color: #2b2f36;
    line-height: 1.55;
}

@media (max-width: 580px) {
    .bpo-task-card {
        grid-template-columns: 64px 1fr;
        padding: 1.2rem 1rem;
        min-height: 0;
    }

    .bpo-task-card__ic {
        width: 64px;
        height: 60px;
    }

    .bpo-task-card__ic img {
        width: 56px;
    }

    .bpo-why-card {
        min-height: 0;
    }
}

/* ── SECTION 3: 運用フロー ── */
.bpo-flow-wrap {
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 0.65rem;
}

.bpo-flow-card {
    flex: 1 1 0;
    position: relative;
    background: #ffffff;
    border: 1.5px solid var(--bpo-blue-border);
    border-radius: 14px;
    padding: 1.5rem 1.05rem 1.35rem;
    box-shadow: 0 6px 20px rgba(20, 33, 58, 0.05);
    display: flex;
    flex-direction: column;
    text-align: center;
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.bpo-flow-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(0, 74, 173, 0.1);
}

.bpo-flow-card__badge {
    position: absolute;
    top: 1.05rem;
    left: 1.05rem;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--bpo-blue);
    color: #ffffff;
    font-family: "Noto Sans JP", sans-serif;
    font-size: 0.95rem;
    font-weight: 800;
    display: grid;
    place-items: center;
    box-shadow: 0 2px 6px rgba(0, 74, 173, 0.2);
}

.bpo-flow-card__ic {
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0.4rem auto 0.9rem;
}

.bpo-flow-card__ic img {
    max-height: 52px;
    max-width: 65px;
    width: auto;
    object-fit: contain;
}

.bpo-hero-card__ic svg {
    width: 38px;
    height: 38px;
    color: #1664e0;
}

.bpo-task-card__ic svg {
    width: 68px;
    height: 64px;
    color: #1a63c2;
}

.bpo-flow-card__ic svg {
    width: 58px;
    height: 52px;
    color: #1664e0;
}

@media (max-width: 580px) {
    .bpo-task-card__ic svg {
        width: 54px;
        height: 52px;
    }
}

.bpo-flow-card__title {
    margin: 0 0 0.55rem;
    font-size: 1.02rem;
    font-weight: 800;
    color: var(--bpo-blue);
    line-height: 1.35;
}

.bpo-flow-card__desc {
    margin: 0;
    font-size: 0.79rem;
    font-weight: 600;
    color: #334155;
    line-height: 1.7;
}

.bpo-flow-arrow {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bpo-blue);
    padding: 0 0.15rem;
}

.bpo-flow-arrow svg {
    width: 22px;
    height: 22px;
    stroke: var(--bpo-blue);
    stroke-width: 3.5;
}

/* ── SECTION 4: BPOチーム ── */
.bpo-sec-team {
    background: #ffffff;
    padding-bottom: 4.8rem;
}

.bpo-team-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.95fr;
    gap: 2.8rem;
    align-items: center;
}

.bpo-team__jp {
    margin: 0 0 0.15rem;
    font-size: clamp(2rem, 3.8vw, 2.75rem);
    font-weight: 900;
    color: var(--bpo-blue);
    line-height: 1.15;
    letter-spacing: -0.01em;
}

.bpo-team__en {
    margin: 0 0 1.4rem;
    font-family: "Noto Sans JP", sans-serif;
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--bpo-blue);
    letter-spacing: 0.02em;
}

.bpo-team__desc-wrap {
    margin-bottom: 2.1rem;
}

.bpo-team__desc {
    margin: 0 0 0.35rem;
    font-size: 0.86rem;
    font-weight: 500;
    line-height: 1.75;
    color: var(--bpo-blue);
}

.bpo-team__features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.2rem 1rem;
}

.bpo-team-feat {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.bpo-team-feat__ic {
    height: 52px;
    display: flex;
    align-items: center;
    margin-bottom: 0.55rem;
}

.bpo-team-feat__ic img {
    max-height: 48px;
    max-width: 58px;
    width: auto;
    object-fit: contain;
}

.bpo-team-feat__t {
    margin: 0 0 0.3rem;
    font-size: 0.95rem;
    font-weight: 800;
    color: #0b1a30;
    line-height: 1.3;
}

.bpo-team-feat__d {
    margin: 0;
    font-size: 0.74rem;
    font-weight: 600;
    line-height: 1.6;
    color: #334155;
    text-align: center;
}

.bpo-team-media {
    width: 100%;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 16px 36px rgba(20, 33, 58, 0.12);
}

.bpo-team-media img {
    width: 100%;
    height: 100%;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    display: block;
}

/* ── BPO responsive ── */
@media (max-width: 1024px) {
    .bpo-why-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .bpo-tasks-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .bpo-flow-wrap {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.4rem;
    }

    .bpo-flow-arrow {
        display: none;
    }
}

@media (max-width: 768px) {
    .bpo-hero {
        background-image:
            linear-gradient(180deg, rgba(255, 255, 255, 0.35) 0%, rgba(255, 255, 255, 0.7) 45%, rgba(255, 255, 255, 0.85) 100%),
            url("assets/img/design-team/hero-desk1-cup-hd.webp");
        background-position: center top;
        min-height: auto;
        padding-bottom: 2.5rem;
    }

    .bpo-hero__content {
        max-width: 100%;
    }

    .bpo-hero-cards {
        grid-template-columns: 1fr 1fr;
        gap: 0.8rem;
        max-width: 100%;
    }

    .bpo-hero-card + .bpo-hero-card::before {
        display: none;
    }

    .bpo-sec {
        padding: 3.2rem 0 2.6rem;
    }

    .bpo-tasks-grid {
        grid-template-columns: 1fr;
    }

    .bpo-team-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .bpo-team__features {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 580px) {
    .bpo-why-grid {
        grid-template-columns: 1fr;
    }

    .bpo-flow-wrap {
        grid-template-columns: 1fr;
    }

    .bpo-hero-cards {
        grid-template-columns: 1fr;
    }

    .bpo-team__features {
        grid-template-columns: 1fr;
        gap: 1.4rem;
    }
}

/* Mobile gutters for the sections whose base rules are declared above.
   These must stay at the end of the stylesheet: the base .ai-hero /
   .ai-inner / .dev-hero / .dev__inner rules have the same specificity, so
   whichever is declared last wins. */
/* Phones (≤640px): same treatment as the BPO / Technology heroes on phones —
   the artwork covers the whole hero and a white vertical wash keeps the copy
   readable on top of it (replaces the old image strip + copy-underneath). */
@media (max-width: 640px) {
  .ai-hero {
    width: 92%;
    margin-left: auto;
    margin-right: auto;
    background-image:
      linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.8) 40%, rgba(255, 255, 255, 0.62) 100%),
      url("assets/img/ai-header-banner.webp") !important;
    background-position: center, 62% center;
    background-size: cover, cover;
    min-height: 0;
    padding: 2rem 0;
  }
  .ai-hero .ai-inner { width: 100%; }
  .ai-hero__content { max-width: 100%; padding: 0 1.1rem; }
}

/* Tablets (641–992px): keep the desktop composition — copy on the left over
   the faded artwork, brain on the right — instead of the stacked phone band,
   which left a tall image strip with the copy squeezed underneath it. */
@media (min-width: 641px) and (max-width: 992px) {
  .ai-hero {
    width: 92%;
    margin-left: auto;
    margin-right: auto;
    background-image:
      linear-gradient(90deg, #ffffff 0%, #ffffff 38%, rgba(255, 255, 255, 0.85) 52%, rgba(255, 255, 255, 0) 80%),
      url("assets/img/ai-header-banner.webp") !important;
    background-position: center, 70% center;
    background-size: cover, cover;
    min-height: 420px;
    padding: 2.5rem 0;
  }
  .ai-hero .ai-inner { width: 100%; }
  .ai-hero__content { max-width: 56%; padding: 0 0 0 1.5rem; }
}

@media (max-width: 768px) {
  /* .ai-hero itself stays full-bleed below 992px; only its inner wrapper
     takes the gutter, so the copy lines up with the sections below. */
  .ai-hero .ai-inner { width: 92%; }
  .ai-inner { width: 92%; }
  .dev-hero { width: 92%; }
  .dev__inner { width: 92%; }
}

/* ══════════════════════════════════════════════════════════
   KPO-PAGE.PHP SECTION (merged from kpo-page.php)
   KPOサービス — matched to Canva design page 15
   ══════════════════════════════════════════════════════════ */
:root {
    --kpo-navy: #000048;
    --kpo-ink: #002548;
    --kpo-vivid: #0025e8;
    --kpo-blue: #004aad;
    --kpo-link: #0a66c2;
    --kpo-tasks-title: #2249d0;
    --kpo-team: #0066ff;
    --kpo-badge: #002be8;
    --kpo-gray: #545454;
    --kpo-rule: #95a5bd;
    --kpo-card-border: #e2efff;
    --kpo-band: #f9fbff;
}

.kpo-page,
.kpo-page *,
.kpo-page *::before,
.kpo-page *::after {
    box-sizing: border-box;
}

.kpo-page {
    padding-top: 0;
    color: var(--kpo-ink);
    font-family: "Noto Sans JP", sans-serif;
    background: #ffffff;
    overflow-x: hidden;
}

.kpo-page p,
.kpo-page h1,
.kpo-page h2,
.kpo-page h3 {
    margin: 0;
}

.kpo__inner {
    max-width: 1387px;
    margin: 0 auto;
    padding: 0 37px;
}

/* ── HERO ──
   Every hero dimension is expressed in --u (1 artboard px). On desktop,
   --u shrinks with the viewport height so the whole hero, including the
   feature bar, fits on the first screen below the 60px header. */
.kpo-hero {
    --u: 1px;
}

@media (min-width: 1041px) {
    .kpo-hero {
        --u: clamp(0.62px, calc((100vh - 60px) / 701), 1px);
    }

    @supports (height: 100svh) {
        .kpo-hero {
            --u: clamp(0.62px, calc((100svh - 60px) / 701), 1px);
        }
    }
}

.kpo-hero {
    position: relative;
    min-height: calc(701 * var(--u));
    background: #ffffff url("assets/img/kpo/kpo-hero-bg.webp") no-repeat center top / cover;
    width: 86%;
    margin: 0 auto;
}

.kpo-hero__inner {
    position: relative;
    max-width: 1387px;
    min-height: calc(701 * var(--u));
    margin: 0 auto;
    padding: calc(20 * var(--u)) 0 calc(15 * var(--u));
    display: flex;
    flex-direction: column;
}

.kpo-bc {
    margin-left: calc(60 * var(--u)) !important;
    font-size: calc(14 * var(--u));
    font-weight: 500;
    line-height: calc(19 * var(--u));
    color: var(--kpo-ink);
    display: flex;
    align-items: center;
    gap: 0.3em;
}

.kpo-bc a {
    color: var(--kpo-ink);
    text-decoration: none;
}

.kpo-bc a:hover {
    color: var(--kpo-link);
    text-decoration: underline;
}

.kpo-bc__current {
    color: var(--kpo-link);
}

.kpo-hero__content {
    position: relative;
    z-index: 2;
    margin-left: calc(59 * var(--u));
    margin-top: calc(36 * var(--u));
    max-width: calc(560 * var(--u));
}

.kpo-hero__eyebrow {
    font-size: calc(26 * var(--u));
    font-weight: 700;
    line-height: calc(36 * var(--u));
    color: var(--kpo-vivid);
}

.kpo-hero__title {
    margin-top: -6px !important;
    font-size: calc(63.5 * var(--u));
    font-weight: 700;
    line-height: calc(88 * var(--u));
    color: var(--kpo-navy);
    letter-spacing: 0;
}

.kpo-hero__subtitle {
    margin-top: -5px !important;
    font-size: calc(22.4 * var(--u));
    font-weight: 400;
    line-height: calc(31 * var(--u));
    color: var(--kpo-ink);
}

.kpo-hero__panel {
    margin: calc(28 * var(--u)) 0 0 -14px;
    width: calc(518 * var(--u));
    padding: calc(9 * var(--u)) calc(14 * var(--u)) calc(26 * var(--u)) calc(15 * var(--u));
    background: rgba(255, 255, 255, 0.6);
    border-radius: calc(12 * var(--u));
    -webkit-backdrop-filter: blur(calc(4 * var(--u)));
    backdrop-filter: blur(calc(4 * var(--u)));
}

.kpo-hero__lead {
    font-size: calc(27 * var(--u));
    font-weight: 700;
    line-height: calc(37.5 * var(--u));
    color: var(--kpo-vivid);
    white-space: nowrap;
}

.kpo-hero__desc {
    margin: calc(17 * var(--u)) 0 0 calc(10 * var(--u)) !important;
    max-width: calc(462 * var(--u));
    font-size: calc(15.4 * var(--u));
    font-weight: 500;
    line-height: calc(25.4 * var(--u));
    color: var(--kpo-ink);
}

/* Floating glass chips over the photo */
.kpo-chips {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 1;
}

.kpo-chip {
    position: absolute;
    display: flex;
    flex-direction: column;
    align-items: center;
    background: rgba(240, 248, 255, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: calc(12 * var(--u));
    box-shadow: 0 calc(5 * var(--u)) calc(10 * var(--u)) -2px rgba(90, 160, 250, 0.45);
    -webkit-backdrop-filter: blur(calc(6 * var(--u)));
    backdrop-filter: blur(calc(6 * var(--u)));
    color: var(--kpo-ink);
    font-weight: 500;
    white-space: nowrap;
}

.kpo-chip img {
    display: block;
    object-fit: contain;
}

.kpo-chip--1 { left: 46.72%; top: calc(117 * var(--u)); width: calc(111 * var(--u)); height: calc(107 * var(--u)); padding-top: calc(25 * var(--u)); font-size: calc(14.2 * var(--u)); line-height: calc(19 * var(--u)); }
.kpo-chip--1 img { width: calc(46 * var(--u)); height: calc(46 * var(--u)); margin: 0 0 calc(5 * var(--u)) calc(10 * var(--u)); }
.kpo-chip--2 { left: 55.08%; top: calc(205 * var(--u)); width: calc(127 * var(--u)); height: calc(107 * var(--u)); padding-top: calc(25 * var(--u)); font-size: calc(11.5 * var(--u)); line-height: calc(16 * var(--u)); }
.kpo-chip--2 img { width: calc(63 * var(--u)); height: calc(50 * var(--u)); margin-bottom: calc(5 * var(--u)); }
.kpo-chip--3 { left: 59.84%; top: calc(327 * var(--u)); width: calc(128 * var(--u)); height: calc(107 * var(--u)); padding-top: calc(21 * var(--u)); font-size: calc(12.7 * var(--u)); line-height: calc(17 * var(--u)); }
.kpo-chip--3 img { width: calc(57 * var(--u)); height: calc(57 * var(--u)); margin-bottom: calc(5 * var(--u)); }
.kpo-chip--4 { left: 51.48%; top: calc(379 * var(--u)); width: calc(111 * var(--u)); height: calc(121 * var(--u)); padding-top: calc(30 * var(--u)); font-size: calc(12.1 * var(--u)); line-height: calc(17 * var(--u)); }
.kpo-chip--4 img { width: calc(57 * var(--u)); height: calc(42 * var(--u)); margin-bottom: calc(7 * var(--u)); }

.kpo-chip-link {
    position: absolute;
    width: calc(5 * var(--u));
    border-radius: calc(3 * var(--u));
    background: rgba(255, 255, 255, 0.75);
    box-shadow: 0 0 calc(4 * var(--u)) rgba(90, 160, 250, 0.4);
}

.kpo-chip-link--1 { left: 50.54%; top: calc(224 * var(--u)); height: calc(39 * var(--u)); }
.kpo-chip-link--2 { left: 60.13%; top: calc(312 * var(--u)); height: calc(26 * var(--u)); }

/* Hero 4-item bar */
.kpo-hero-bar {
    position: relative;
    z-index: 2;
    margin: auto calc(42 * var(--u)) 0 calc(67 * var(--u));
    height: calc(136 * var(--u));
    background: #ffffff;
    border-radius: calc(16 * var(--u));
    box-shadow: 0 calc(6 * var(--u)) calc(22 * var(--u)) rgba(0, 50, 140, 0.12);
    display: grid;
    grid-template-columns: 331fr 296fr 347fr 304fr;
    align-items: center;
}

.kpo-hero-item {
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
}

.kpo-hero-item + .kpo-hero-item::before {
    content: "";
    position: absolute;
    left: 0;
    top: calc(15 * var(--u));
    bottom: calc(14 * var(--u));
    width: 1.5px;
    background: linear-gradient(180deg, rgba(160, 178, 205, 0) 0%, #a9b8cf 20%, #a9b8cf 80%, rgba(160, 178, 205, 0) 100%);
}

.kpo-hero-item:nth-child(1) { padding-left: calc(43 * var(--u)); gap: calc(24 * var(--u)); }
.kpo-hero-item:nth-child(2) { padding-left: calc(31 * var(--u)); gap: calc(21 * var(--u)); }
.kpo-hero-item:nth-child(3) { padding-left: calc(44 * var(--u)); gap: calc(29 * var(--u)); }
.kpo-hero-item:nth-child(4) { padding-left: calc(26 * var(--u)); gap: calc(18 * var(--u)); }

.kpo-hero-item:nth-child(1) img { width: calc(62 * var(--u)); height: calc(71 * var(--u)); }
.kpo-hero-item:nth-child(2) img { width: calc(77 * var(--u)); height: calc(73 * var(--u)); }
.kpo-hero-item:nth-child(3) img { width: calc(64 * var(--u)); height: calc(64 * var(--u)); }
.kpo-hero-item:nth-child(4) img { width: calc(73 * var(--u)); height: calc(61 * var(--u)); }

.kpo-hero-item img {
    flex: 0 0 auto;
    display: block;
    object-fit: contain;
}

.kpo-hero-item__title {
    font-size: calc(18.8 * var(--u));
    font-weight: 700;
    line-height: calc(26 * var(--u));
    color: var(--kpo-vivid);
    white-space: nowrap;
}

.kpo-hero-item__sub {
    margin-top: calc(11 * var(--u)) !important;
    font-size: calc(13.3 * var(--u));
    font-weight: 500;
    line-height: calc(18 * var(--u));
    color: var(--kpo-ink);
    white-space: nowrap;
}

.kpo-hero-item:nth-child(2) .kpo-hero-item__sub {
    margin-top: calc(7 * var(--u)) !important;
    font-size: calc(14.2 * var(--u));
    line-height: calc(21 * var(--u));
}

/* ── SECTION COMMON ── */
.kpo-sec {
    position: relative;
}

.kpo-sec__head {
    text-align: center;
}

.kpo-sec__title {
    display: inline-block;
    color: var(--kpo-blue);
}

.kpo-sec__rule {
    display: block;
    height: 4px;
    margin: 0 auto;
    max-width: 90%;
    background: var(--kpo-rule);
}

/* ── SECTION 1: なぜ A CAN SOLUTIONSのKPOなのか ── */
.kpo-sec-why {
    z-index: 1;
    padding-top: 15px;
}

.kpo-sec-why .kpo-sec__title {
    font-size: 29.5px;
    font-weight: 700;
    line-height: 40.6px;
}

.kpo-sec-why .kpo-sec__rule {
    width: 639px;
    margin-top: 4px;
}

.kpo-why-wrap {
    margin: 41px 58px 0 58px;
    display: flex;
    align-items: center;
}

.kpo-why-card {
    position: relative;
    height: 239px;
    padding: 99px 0 0 27px;
    background: #ffffff;
    border: 2px solid var(--kpo-card-border);
    border-radius: 14px;
    box-shadow: 0 0 12px rgba(175, 205, 255, 0.35);
    overflow: hidden;
}

.kpo-why-card:nth-of-type(1) { flex: 404 1 0; }
.kpo-why-card:nth-of-type(2) { flex: 377 1 0; }
.kpo-why-card:nth-of-type(3) { flex: 394 1 0; }

.kpo-badge {
    position: absolute;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: var(--kpo-badge);
    color: #ffffff;
    font-family: "Noto Sans JP", sans-serif;
    box-shadow: 0 3px 7px rgba(0, 43, 232, 0.28);
}

.kpo-why-card .kpo-badge {
    top: 15px;
    left: 14px;
    width: 51px;
    height: 51px;
    font-size: 23px;
    font-weight: 900;
}

.kpo-why-card__icon {
    position: absolute;
    display: block;
    object-fit: contain;
}

.kpo-why-card__wm {
    position: absolute;
    display: block;
    object-fit: contain;
    z-index: 0;
}

.kpo-why-card__title,
.kpo-why-card__desc {
    position: relative;
    z-index: 1;
    color: var(--kpo-blue);
    font-weight: 500;
    white-space: nowrap;
}

.kpo-why-card__title {
    font-size: 20.4px;
    line-height: 29.4px;
}

.kpo-why-card__desc {
    margin-top: 10px !important;
    font-size: 15.5px;
    line-height: 28.2px;
}

.kpo-arrow {
    flex: 0 0 auto;
    display: block;
    color: #001ae7;
}

.kpo-why-wrap .kpo-arrow {
    width: 28px;
    height: 39px;
    margin: 0 10px;
}

/* ── SECTION 2: 主な業務 ── */
.kpo-sec-tasks {
    margin-top: -48px;
    padding: 104px 0 46px;
    background: var(--kpo-band);
}

.kpo-sec-tasks .kpo-sec__title {
    font-size: 31.2px;
    font-weight: 400;
    line-height: 43.3px;
    color: var(--kpo-tasks-title);
}

.kpo-sec-tasks .kpo-sec__rule,
.kpo-sec-flow .kpo-sec__rule {
    width: 248px;
    margin-top: 10px;
}

.kpo-tasks-grid {
    margin: 41px 58px 0 58px;
    margin-top: 27px;
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 256px));
    justify-content: center;
    gap: 12px;
}

.kpo-task-card {
    position: relative;
    height: 272px;
    padding-top: 23px;
    background: #ffffff;
    border: 2px solid #eef4ff;
    border-radius: 14px;
    box-shadow: 0 0 10px rgba(190, 210, 255, 0.35);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    color: var(--kpo-vivid);
}

.kpo-task-card__ic {
    height: 81px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.kpo-task-card__ic img {
    display: block;
    object-fit: contain;
}

.kpo-task-card__title {
    margin-top: 4px !important;
    font-size: 18px;
    font-weight: 700;
    line-height: 21.3px;
    white-space: nowrap;
}

.kpo-task-card__desc {
    margin-top: 18px !important;
    font-size: 16.1px;
    font-weight: 400;
    line-height: 30.3px;
}

.kpo-task-card__badge {
    position: absolute;
    left: 23px;
    right: 23px;
    top: 213px;
    height: 35px;
    display: grid;
    place-items: center;
    background: #e3edff;
    border-radius: 6px;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 15px;
    white-space: nowrap;
}

/* ── SECTION 3: 運用フロー ── */
.kpo-sec-flow {
    padding: 17px 0 36px;
}

.kpo-sec-flow .kpo-sec__title {
    font-size: 31.5px;
    font-weight: 400;
    line-height: 43.6px;
}

.kpo-flow-wrap {
   margin: 41px 58px 0 58px;
    display: flex;
    align-items: center;
}

.kpo-flow-card {
    position: relative;
    flex: 285 1 0;
    height: 226px;
    padding-top: 31px;
    background: #ffffff;
    border: 1.5px solid #d7e8fb;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 74, 173, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.kpo-flow-card .kpo-badge {
    top: 9px;
    left: 17px;
    width: 53px;
    height: 53px;
    font-size: 21.4px;
    font-weight: 700;
}

.kpo-flow-card__ic {
    height: 76px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.kpo-flow-card__ic img {
    display: block;
    object-fit: contain;
}

.kpo-flow-card__title {
    margin-top: 5px !important;
    font-size: 20.6px;
    font-weight: 700;
    line-height: 28.8px;
    color: var(--kpo-blue);
    white-space: nowrap;
}

.kpo-flow-card:nth-of-type(2) .kpo-flow-card__title {
    font-size: 19.3px;
}

.kpo-flow-card__desc {
    margin-top: 15px !important;
    font-size: 16.6px;
    font-weight: 500;
    line-height: 24.5px;
    color: var(--kpo-gray);
}

.kpo-flow-wrap .kpo-arrow {
    width: 33px;
    height: 44px;
    margin: 0 6px 0 7px;
}

/* ── SECTION 4: KPOチーム ── */
.kpo-sec-team {
    padding: 38px 0 42px;
    background: #f5f9ff;
}

.kpo-team-grid {
    max-width: 1387px;
    margin: 0 auto;
    padding: 0 10px 0 105px;
    display: grid;
    grid-template-columns: minmax(0, 585fr) minmax(0, 687fr);
    align-items: start;
}

.kpo-team__jp {
    font-size: 45px;
    font-weight: 700;
    line-height: 53.5px;
    color: var(--kpo-team);
}

.kpo-team__en {
    margin-top: 13px !important;
    font-size: 19.3px;
    font-weight: 500;
    line-height: 22.6px;
    color: var(--kpo-team);
}

.kpo-team__desc-wrap {
    margin-top: 14px;
    max-width: 560px;
}

.kpo-team__desc {
    font-size: 12.8px;
    font-weight: 500;
    line-height: 29.4px;
    color: var(--kpo-team);
}

.kpo-team__features {
    margin: 12px 0 0 -28px;
    display: grid;
    grid-template-columns: repeat(3, 190px);
    gap: 0;
}

.kpo-team-feat {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    color: #000000;
}

.kpo-team-feat__ic {
    height: 78px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.kpo-team-feat__ic img {
    display: block;
    object-fit: contain;
}

.kpo-team-feat__t {
    margin-top: 5px !important;
    font-size: 14.7px;
    font-weight: 500;
    line-height: 17px;
    white-space: nowrap;
}

.kpo-team-feat__d {
    margin-top: 13px !important;
    font-size: 12.8px;
    font-weight: 400;
    line-height: 19.9px;
}

.kpo-team-media {
    margin-top: 10px;
    border-radius: 16px;
    overflow: hidden;
}

.kpo-team-media img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 687 / 386;
    object-fit: cover;
}

/* ── KPO responsive ── */
@media (max-width: 1240px) {
    .kpo-chips {
        display: none;
    }

    .kpo-hero-bar {
        margin: auto 24px 0;
    }

    .kpo-hero-item:nth-child(n) {
        padding-left: 18px;
        gap: 14px;
    }

    .kpo-hero-item img {
        transform: scale(0.85);
    }

    .kpo-why-card__wm {
        opacity: 0.6;
    }

    .kpo-why-card {
        padding-right: 16px;
    }

    .kpo-why-card__title,
    .kpo-why-card__desc {
        white-space: normal;
    }

    .kpo-why-card__desc {
        font-size: 15.5px;
        line-height: 25px;
    }

    .kpo-why-card__desc br {
        display: none;
    }

    .kpo-flow-card {
        height: auto;
        min-height: 226px;
        padding: 31px 12px 20px;
    }

    .kpo-flow-card__title,
    .kpo-flow-card:nth-of-type(2) .kpo-flow-card__title {
        font-size: 17px;
        white-space: normal;
    }

    .kpo-flow-card__desc {
        font-size: 15px;
    }

    .kpo-flow-wrap .kpo-arrow {
        width: 24px;
        margin: 0 4px;
    }

    .kpo-tasks-grid {
        grid-template-columns: repeat(3, minmax(0, 256px));
        row-gap: 16px;
    }

    .kpo-team-grid {
        padding: 0 24px;
        gap: 32px;
    }
}

@media (max-width: 1040px) {
    .kpo-hero {
        background-image:
            linear-gradient(90deg, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.75) 55%, rgba(255, 255, 255, 0.2) 100%),
            url("assets/img/kpo/kpo-hero-bg.webp");
    }

    .kpo-hero,
    .kpo-hero__inner {
        min-height: 0;
    }

    .kpo-hero__inner {
        padding-bottom: 32px;
    }

    .kpo-hero-bar {
        margin: 40px 24px 0;
        height: auto;
        grid-template-columns: 1fr 1fr;
        padding: 8px 0;
    }

    .kpo-hero-item {
        padding: 16px 0 16px 24px;
    }

    .kpo-hero-item:nth-child(3)::before {
        display: none;
    }

    .kpo-why-wrap,
    .kpo-flow-wrap {
        margin: 36px 24px 0;
        flex-direction: column;
        align-items: stretch;
        gap: 18px;
    }

    .kpo-why-card,
    .kpo-flow-card {
        flex: 0 0 auto !important;
    }

    .kpo-why-wrap .kpo-arrow,
    .kpo-flow-wrap .kpo-arrow {
        align-self: center;
        transform: rotate(90deg);
        margin: 0;
    }

    .kpo-team-grid {
        grid-template-columns: 1fr;
    }

    .kpo-team-media {
        max-width: 687px;
    }
}

@media (max-width: 768px) {
    .kpo-bc,
    .kpo-hero__content {
        margin-left: 20px !important;
        margin-right: 20px;
    }

    .kpo-hero__title {
        font-size: 44px;
        line-height: 60px;
    }

    .kpo-hero__subtitle {
        font-size: 18px;
    }

    .kpo-hero__panel {
        width: auto;
        margin-left: 0;
    }

    .kpo-hero__lead {
        font-size: 20px;
        line-height: 30px;
        white-space: normal;
    }

    .kpo-hero__desc {
        margin-left: 0 !important;
        font-size: 14px;
    }

    .kpo-hero-bar {
        margin: 32px 16px 0;
        grid-template-columns: 1fr;
    }

    .kpo-hero-item + .kpo-hero-item::before {
        display: block !important;
        top: 0;
        bottom: auto;
        left: 16px;
        right: 16px;
        width: auto;
        height: 1px;
        background: #dbe3ef;
    }

    .kpo-sec-why .kpo-sec__title {
        font-size: 22px;
        line-height: 32px;
    }

    .kpo-why-wrap,
    .kpo-flow-wrap {
        margin: 32px 16px 0;
    }

    .kpo-why-card {
        height: auto;
        padding: 92px 18px 24px 20px;
    }

    .kpo-why-card__title,
    .kpo-why-card__desc {
        white-space: normal;
    }

    .kpo-why-card__desc br {
        display: none;
    }

    .kpo-why-card__desc {
        font-size: 15px;
        line-height: 25px;
    }

    .kpo-tasks-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 0 16px;
    }

    .kpo-task-card__title {
        font-size: 16px;
        white-space: normal;
    }

    .kpo-task-card__desc {
        font-size: 14px;
        line-height: 24px;
    }

    .kpo-task-card__badge {
        left: 12px;
        right: 12px;
        font-size: 12px;
        white-space: normal;
        text-align: center;
    }

    .kpo-team-grid {
        padding: 0 16px;
    }

    .kpo-team__jp {
        font-size: 36px;
    }

    .kpo-team__desc {
        font-size: 14px;
        line-height: 26px;
    }

    .kpo-team__features {
        margin-left: 0;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .kpo-team-feat__t {
        white-space: normal;
    }

    .kpo-team-feat__d br {
        display: none;
    }
}

@media (max-width: 480px) {
    .kpo-hero__lead {
        font-size: 16.5px;
        line-height: 27px;
    }

    .kpo-tasks-grid {
        grid-template-columns: 1fr;
    }

    .kpo-task-card {
        height: auto;
        padding-bottom: 72px;
    }

    .kpo-task-card:last-child {
        padding-bottom: 24px;
    }

    .kpo-task-card__badge {
        top: auto;
        bottom: 22px;
    }

    .kpo-team__features {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

    /* CONSULTING-SERVICES.PHP SECTION (merged from consulting-services.php) */
    .cs-page *,
    .cs-page *::before,
    .cs-page *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       CONSULTING SERVICES — matched to Canva design page 16
       (1387px-wide artboard; values below are artboard px)
       ========================================================= */
    :root {
        --cs-ink: #001c42;
        --cs-bc: #002548;
        --cs-gold: #a87b4d;
        --cs-gold-bar: #c49b63;
        --cs-card-ink: #003c64;
        --cs-sec-ink: #001c59;
        --cs-cta-ink: #003376;
        --cs-band: #f4f8fc;
        --cs-cta-band: #f8f9fc;
    }

    .cs-page {
        padding-top: 0;
        margin: 0;
        color: var(--cs-ink);
        font-family: "Noto Sans JP", sans-serif;
        background: #ffffff;
        overflow-x: hidden;
    }

    .cs-page p,
    .cs-page h1,
    .cs-page h2,
    .cs-page h3 {
        margin: 0;
    }

    /* ── HERO ──
       Hero dimensions are expressed in --u (1 artboard px). On desktop --u
       shrinks with the viewport height so the hero fits the first screen. */
    .cs-hero {
        position: relative;
        width: 100%;
        margin: 0 auto;
        overflow: hidden;
        container-type: inline-size;
        background: #dfeaf5 url("assets/img/cs-hero-photo.webp") no-repeat center top / cover;
    }

    /* The stage holds the artboard at 1387 * --u. --u is the smaller of the
       space available across the hero and the height left below the header,
       so the hero never crops sideways and still fits the first screen. */
    .cs-stage {
        --u: 1px;
        position: relative;
        width: calc(1387 * var(--u));
        height: calc(586 * var(--u));
        margin: 0 auto;
    }

    @media (min-width: 1041px) {
        .cs-hero {
            width: 86%;
        }

        .cs-stage {
            --u: clamp(0.5px, min(calc(84vw / 1387), calc((100vh - 60px) / 586)), 1.25px);
        }

        @supports (container-type: inline-size) {
            .cs-stage {
                --u: clamp(0.5px, min(calc(100cqw / 1387), calc((100svh - 60px) / 586)), 1.25px);
            }
        }
    }

    .cs-layer {
        position: absolute;
        display: block;
        pointer-events: none;
    }

    /* The white wash, the navy wedge and the two hairlines are drawn in CSS/SVG
       rather than as bitmaps, so they stay crisp at any hero size. */
    .cs-layer--white {
        left: 0;
        top: 0;
        width: calc(770 * var(--u));
        height: 100%;
        background: linear-gradient(90deg, #ffffff 0%, #ffffff 68%, rgba(255, 255, 255, 0.85) 80%, rgba(255, 255, 255, 0.15) 97%, rgba(255, 255, 255, 0) 100%);
    }

    .cs-layer--map { left: calc(510 * var(--u)); top: 0; width: calc(530 * var(--u)); height: calc(268 * var(--u)); }

    .cs-layer--band {
        left: calc(601 * var(--u));
        top: calc(397 * var(--u));
        width: calc(785 * var(--u));
        height: calc(188 * var(--u));
        background: linear-gradient(90deg, rgba(0, 60, 124, 0) 0%, rgba(0, 64, 129, 0.62) 42%, rgba(1, 74, 139, 0.95) 78%, #014c8d 100%);
        clip-path: polygon(0 100%, 100% 7%, 100% 100%);
    }

    .cs-layer--arc { left: calc(1144 * var(--u)); top: calc(158 * var(--u)); width: calc(199 * var(--u)); height: calc(69 * var(--u)); }
    .cs-layer--swoosh { left: calc(1234 * var(--u)); top: calc(544 * var(--u)); width: calc(138 * var(--u)); height: calc(28 * var(--u)); }
    .cs-layer--figure { left: calc(430 * var(--u)); top: calc(287 * var(--u)); width: calc(500 * var(--u)); height: calc(472 * var(--u)); }

    .cs-layer--arc path,
    .cs-layer--swoosh path {
        fill: none;
        vector-effect: non-scaling-stroke;
    }

    .cs-hero__content {
        position: absolute;
        left: calc(58 * var(--u));
        top: calc(17 * var(--u));
        z-index: 3;
    }

    .cs-bc {
        margin-left: calc(2 * var(--u)) !important;
        font-size: calc(14.2 * var(--u));
        font-weight: 500;
        line-height: calc(19.3 * var(--u));
        color: var(--cs-bc);
    }

    .cs-bc a {
        color: var(--cs-bc);
        text-decoration: none;
    }

    .cs-bc a:hover {
        text-decoration: underline;
    }

    .cs-hero__eyebrow {
        margin-top: calc(28 * var(--u)) !important;
        margin-left: calc(17 * var(--u)) !important;
        font-size: calc(17.3 * var(--u));
        font-weight: 700;
        line-height: calc(23.4 * var(--u));
    }

    .cs-hero__title {
        margin-top: calc(5 * var(--u)) !important;
        font-size: calc(61.9 * var(--u));
        font-weight: 400;
        line-height: calc(80.1 * var(--u));
        letter-spacing: 0;
    }

    .cs-hero__en {
        margin-top: calc(15 * var(--u)) !important;
        font-size: calc(29.2 * var(--u));
        font-weight: 400;
        line-height: calc(40.6 * var(--u));
        color: var(--cs-gold);
    }

    .cs-hero__lead {
        margin-top: calc(47 * var(--u)) !important;
        font-size: calc(18.4 * var(--u));
        font-weight: 400;
        line-height: calc(28.4 * var(--u));
    }

    /* Arched tagline, stacked names and band copy */
    .cs-hero__arch {
        position: absolute;
        z-index: 3;
        top: calc(62 * var(--u));
        left: calc(1141 * var(--u));
        width: calc(220 * var(--u));
        font-size: calc(23.9 * var(--u));
        font-weight: 400;
        line-height: calc(32.8 * var(--u));
        text-align: right;
    }

    .cs-hero__arch span {
        display: block;
        transform-origin: right center;
        text-align: center;
    }

    .cs-hero__arch span:nth-child(1) { transform: translateX(calc(-38 * var(--u))) rotate(-10deg); }
    .cs-hero__arch span:nth-child(2) { transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }
    .cs-hero__arch span:nth-child(3) { transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }

    .cs-hero__words {
        position: absolute;
        z-index: 3;
        left: calc(1203 * var(--u));
        top: calc(198 * var(--u));
        font-size: calc(18.4 * var(--u));
        font-weight: 400;
        line-height: calc(25.5 * var(--u));
        margin-top: 10px;
    }

    .cs-hero__words span {
        display: block;
    }

    .cs-hero__words span:nth-child(1) { margin-left: calc(30 * var(--u)); transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }
    .cs-hero__words span:nth-child(2) { margin-left: calc(30 * var(--u)); transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }
    .cs-hero__words span:nth-child(3) { margin-left: calc(30 * var(--u)); transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }
    .cs-hero__words span:nth-child(4) { margin-left: calc(30 * var(--u)); transform: translateX(calc(-31 * var(--u))) rotate(-10deg); }

    .cs-hero__bandtext {
        position: absolute;
        z-index: 3;
        left: calc(1086 * var(--u));
        top: calc(496 * var(--u));
        font-size: calc(18.4 * var(--u));
        font-weight: 400;
        line-height: calc(28.4 * var(--u));
        color: #ffffff;
    }

    /* ── FEATURE CARDS ── */
    .cs-cards {
        background: var(--cs-band);
        padding: 17px 0 18px;
    }

    .cs-cards__inner {
        max-width: 1387px;
        margin: 0 auto;
        padding: 0 48px 0 48px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .cs-fcard {
        position: relative;
        height: 221px;
        padding: 50px 6px 0 154px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(20, 50, 100, 0.08);
        color: var(--cs-card-ink);
        text-decoration: none;
        display: block;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .cs-fcard:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(20, 50, 100, 0.14);
    }

    .cs-fcard__circle {
        position: absolute;
        left: 12px;
        top: 28px;
        width: 126px;
        height: 120px;
        border-radius: 50%;
        background: #eef3f9;
        display: grid;
        place-items: center;
    }

    .cs-fcard__circle img {
        display: block;
        object-fit: contain;
    }

    .cs-fcard__title {
        display: block;
        font-size: 23.1px;
        font-weight: 500;
        line-height: 31.4px;
        white-space: nowrap;
    }

    .cs-fcard__desc {
        display: block;
        margin-top: 19px !important;
        font-size: 16px;
        font-weight: 400;
        line-height: 25.3px;
    }

    .cs-fcard:nth-child(2) .cs-fcard__title,
    .cs-fcard:nth-child(3) .cs-fcard__title {
        font-size: 22.1px;
        line-height: 30.5px;
    }

    .cs-fcard:nth-child(2) .cs-fcard__desc {
        font-size: 13.6px;
        line-height: 21.3px;
    }

    .cs-fcard:nth-child(3) .cs-fcard__desc {
        font-size: 15.6px;
        line-height: 24.3px;
    }

    .cs-fcard__arrow {
        position: absolute;
        right: 20px;
        bottom: 19px;
        width: 40px;
        height: 28px;
        object-fit: contain;
    }

    /* ── REASONS / ACHIEVEMENTS ── */
    .cs-sec {
        padding: 53px 0 6px;
    }

    .cs-sec__inner {
        max-width: 1387px;
        margin: 0 auto;
        padding: 0 52px 0 51px;
        display: grid;
        grid-template-columns: 667fr 617fr;
        color: var(--cs-sec-ink);
    }

    .cs-col__head {
        position: relative;
        padding-left: 53px;
        min-height: 91px;
    }

    .cs-col__bar {
        position: absolute;
        left: 0;
        top: 0;
        width: 6px;
        height: 91px;
        border-radius: 3px;
        background: var(--cs-gold-bar);
    }

    .cs-col__jp {
        font-size: 33.7px;
        font-weight: 700;
        line-height: 46.4px;
    }

    .cs-col__en {
        margin-top: 4px !important;
        font-size: 19.8px;
        font-weight: 500;
        line-height: 27.6px;
    }

    .cs-col--right .cs-col__head {
        padding-left: 50px;
    }

    .cs-col--right .cs-col__jp {
        font-size: 34.2px;
        line-height: 47.1px;
    }

    .cs-col--right .cs-col__en {
        margin-top: 3px !important;
        font-size: 20.2px;
        line-height: 27.5px;
    }

    /* Left column items */
    .cs-reason-lead {
        margin-top: 7px;
        display: flex;
        align-items: center;
        gap: 19px;
    }

    .cs-reason-lead img {
        flex: 0 0 auto;
        width: 65px;
        height: 51px;
        object-fit: contain;
    }

    .cs-reason-lead p {
        font-size: 24.4px;
        font-weight: 500;
        line-height: 33.1px;
    }

    .cs-rule {
        height: 1px;
        margin: 25px 12px 0 0;
        background: linear-gradient(90deg, rgba(190, 205, 220, 0) 0%, #c8d5e2 12%, #c8d5e2 88%, rgba(190, 205, 220, 0) 100%);
    }

    .cs-checks {
        margin-top: 8px;
        display: flex;
        flex-direction: column;
    }

    .cs-check {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cs-check img {
        flex: 0 0 auto;
        width: 52px;
        height: 50px;
        object-fit: contain;
    }

    .cs-check p {
        font-size: 18.8px;
        font-weight: 500;
        line-height: 25.4px;
    }

    /* Right column items */
    .cs-achieves {
        margin-top: -6px;
    }

    .cs-achieve {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .cs-achieve__ic {
        flex: 0 0 auto;
        width: 66px;
        height: 68px;
        border-radius: 10px;
        background: #eef1f5;
        display: grid;
        place-items: center;
    }

    .cs-achieve__ic img {
        display: block;
        width: 40px;
        height: 38px;
        object-fit: contain;
    }

    .cs-achieve p {
        font-size: 18.1px;
        font-weight: 500;
        line-height: 25.4px;
    }

    .cs-achieve--2 p {
        font-size: 17.1px;
        line-height: 23.2px;
    }

    .cs-achieves .cs-rule {
        margin: 3px 0 3px 83px;
    }

    /* ── CTA ── */
    .cs-cta {
        margin-top: 6px;
        padding: 4px 0 8px;
        background: var(--cs-cta-band);
    }

    .cs-cta__inner {
        max-width: 1387px;
        margin: 0 auto;
        padding: 0 52px 0 31px;
        min-height: 242px;
        display: grid;
        grid-template-columns: 432px minmax(0, 1fr) 347px;
        align-items: center;
        gap: 0;
    }

    .cs-cta__photo {
        width: 432px;
        height: 234px;
        border-radius: 12px;
        object-fit: cover;
    }

    .cs-cta__title {
        font-size: 29px;
        font-weight: 500;
        line-height: 39.6px;
        color: var(--cs-cta-ink);
    }

    .cs-cta__sub {
        margin-top: 22px !important;
        font-size: 17.1px;
        font-weight: 500;
        line-height: 26.4px;
        color: var(--cs-cta-ink);
    }

    .cs-btns {
        margin-top: -3px;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .cs-btn {
        position: relative;
        height: 56px;
        border-radius: 28px;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 0 24px 0 30px;
        font-size: 16.3px;
        font-weight: 500;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cs-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 40, 110, 0.18);
    }

    .cs-btn img {
        display: block;
        object-fit: contain;
    }

    .cs-btn__ic {
        width: 36px;
        height: 34px;
    }

    .cs-btn__arrow {
        width: 36px;
        height: 20px;
        margin-left: auto;
    }

    .cs-btn--primary {
        background: #0a3a78;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(10, 58, 120, 0.25);
    }

    .cs-btn--ghost {
        background: #ffffff;
        color: var(--cs-cta-ink);
        border: 1.5px solid #e3b878;
        box-shadow: 0 4px 12px rgba(180, 140, 80, 0.16);
    }

    /* =========================================================
       CONSULTING-SERVICES RESPONSIVE
       ========================================================= */
    @media (max-width: 1240px) {
        .cs-cards__inner {
            padding: 0 24px;
        }

        .cs-fcard {
            padding: 44px 24px 0 150px;
        }

        .cs-fcard__title,
        .cs-fcard:nth-child(2) .cs-fcard__title,
        .cs-fcard:nth-child(3) .cs-fcard__title {
            font-size: 20px;
            line-height: 28px;
            white-space: normal;
        }

        .cs-fcard__desc,
        .cs-fcard:nth-child(2) .cs-fcard__desc,
        .cs-fcard:nth-child(3) .cs-fcard__desc {
            font-size: 14.5px;
            line-height: 23px;
        }

        .cs-fcard__desc br {
            display: none;
        }

        .cs-sec__inner {
            padding: 0 24px;
            gap: 0 28px;
        }

        .cs-col__jp,
        .cs-col--right .cs-col__jp {
            font-size: 27px;
            line-height: 38px;
        }

        .cs-reason-lead p {
            font-size: 20px;
            line-height: 29px;
        }

        .cs-check p,
        .cs-achieve p,
        .cs-achieve--2 p {
            font-size: 15.5px;
            line-height: 23px;
        }

        .cs-cta__inner {
            padding: 0 24px;
            grid-template-columns: 330px minmax(0, 1fr) 300px;
        }

        .cs-cta__photo {
            width: 330px;
            height: 180px;
        }

        .cs-cta__title {
            font-size: 24px;
            line-height: 34px;
        }

        .cs-btn {
            padding: 0 18px 0 22px;
            font-size: 15px;
        }
    }

    @media (max-width: 1040px) {
        /* Tablet and below: the artboard becomes a normal stacked block.
           Margins need !important here because `.cs-page p` outranks
           these class selectors. */
        .cs-hero {
            width: 100%;
            height: auto;
            min-height: 0;
            background-position: 72% center;
        }

        .cs-stage {
            position: relative;
            width: auto;
            height: auto;
            padding: 30px 0 34px;
            background: linear-gradient(96deg, rgba(255, 255, 255, 0.97) 0%, rgba(255, 255, 255, 0.93) 42%, rgba(255, 255, 255, 0.6) 66%, rgba(255, 255, 255, 0.18) 100%);
        }

        .cs-layer {
            display: none;
        }

        /* Keep the illustration — it anchors the right side of the photo */
        .cs-layer--figure {
            display: block;
            position: absolute;
            left: auto;
            top: auto;
            right: 8px;
            bottom: 0;
            width: min(31%, 310px);
            height: auto;
            z-index: 1;
        }

        .cs-hero__content {
            position: static;
            max-width: min(66%, 640px);
            padding: 0 28px;
        }

        .cs-bc {
            margin: 0 !important;
            font-size: 13.5px;
            line-height: 19px;
        }

        .cs-hero__eyebrow {
            margin: 20px 0 0 !important;
            font-size: 15.5px;
            line-height: 22px;
        }

        .cs-hero__title {
            margin: 8px 0 0 !important;
            font-size: clamp(27px, 4.3vw, 44px);
            line-height: 1.45;
        }

        .cs-hero__en {
            margin: 14px 0 0 !important;
            font-size: clamp(17px, 2.3vw, 25px);
            line-height: 1.4;
        }

        .cs-hero__lead {
            margin: 22px 0 0 !important;
            font-size: 14.5px;
            line-height: 25px;
        }

        .cs-hero__arch {
            position: static;
            width: auto;
            margin: 24px 28px 0 !important;
            font-size: 17px;
            font-weight: 500;
            line-height: 26px;
            text-align: left;
        }

        .cs-hero__arch span,
        .cs-hero__arch span:nth-child(1),
        .cs-hero__arch span:nth-child(2),
        .cs-hero__arch span:nth-child(3) {
            display: inline;
            transform: none;
            font-size: inherit;
        }

        .cs-hero__words {
            display: none;
        }

        .cs-hero__bandtext {
            position: static;
            display: inline-block;
            width: auto;
            margin: 18px 28px 0 !important;
            padding: 13px 22px;
            border-radius: 12px;
            background: #0a3a78;
            box-shadow: 0 6px 16px rgba(10, 58, 120, 0.22);
            font-size: 14.5px;
            line-height: 24px;
            text-align: left;
        }

        .cs-cards__inner {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .cs-fcard {
            height: auto;
            padding: 28px 20px 28px 150px;
            min-height: 178px;
        }

        /* CTA: photo on the left, copy above the buttons on the right */
        .cs-cta__inner {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            grid-template-rows: auto auto;
            align-items: center;
            justify-items: start;
            gap: 22px 32px;
            padding: 30px 24px;
        }

        .cs-cta__photo {
            grid-column: 1;
            grid-row: 1 / span 2;
            width: 100%;
            max-width: 432px;
            height: auto;
            aspect-ratio: 432 / 234;
        }

        .cs-cta__text {
            grid-column: 2;
            grid-row: 1;
        }

        .cs-btns {
            grid-column: 2;
            grid-row: 2;
            width: 100%;
            max-width: 347px;
        }
    }

    @media (max-width: 880px) {
        .cs-sec__inner {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    @media (max-width: 760px) {
        .cs-cards__inner {
            grid-template-columns: 1fr;
        }

        /* Stacked CTA is centred in the column */
        .cs-cta__inner {
            grid-template-columns: 1fr;
            justify-items: center;
            gap: 24px;
            padding: 30px 20px;
        }

        .cs-cta__photo,
        .cs-cta__text,
        .cs-btns {
            grid-column: 1;
            grid-row: auto;
            margin-left: auto;
            margin-right: auto;
        }

        .cs-cta__text {
            text-align: center;
        }
    }

    @media (max-width: 780px) {
        .cs-hero {
            background-position: 64% center;
        }

        .cs-stage {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 62%, rgba(255, 255, 255, 0.72) 100%);
        }

        .cs-layer--figure {
            display: none;
        }

        .cs-hero__content {
            max-width: 100%;
            padding: 0 20px;
        }

        .cs-hero__arch {
            margin: 20px 20px 0 !important;
        }

        .cs-hero__bandtext {
            margin: 16px 20px 0 !important;
        }
    }

    @media (max-width: 600px) {
        .cs-stage {
            padding: 24px 0 28px;
        }

        .cs-hero__title {
            line-height: 1.4;
        }

        .cs-hero__lead {
            margin-top: 18px !important;
        }

        .cs-hero__lead br {
            display: none;
        }

        .cs-fcard {
            padding: 120px 20px 24px 20px;
            text-align: center;
        }

        .cs-fcard__circle {
            left: 50%;
            transform: translateX(-50%);
            top: 22px;
            width: 92px;
            height: 88px;
        }

        .cs-fcard__circle img {
            transform: scale(0.72);
        }

        .cs-fcard__arrow {
            right: 16px;
            bottom: 12px;
        }

        .cs-reason-lead img,
        .cs-check img {
            width: 40px;
            height: 40px;
        }

        .cs-achieve__ic {
            width: 52px;
            height: 54px;
        }

        .cs-achieve__ic img {
            width: 30px;
            height: 28px;
        }

        .cs-achieves .cs-rule {
            margin-left: 0;
        }
    }

    /* ══════════════════════════════════════════
       MATERIAL SYMBOLS (self-hosted icon font)
       ══════════════════════════════════════════ */
    @font-face {
        font-family: "Material Symbols Outlined";
        font-style: normal;
        font-weight: 300 700;
        font-display: swap;
        src: url("assets/fonts/material-symbols-outlined.woff2") format("woff2");
    }

    .material-symbols-outlined {
        font-family: "Material Symbols Outlined";
        font-weight: normal;
        font-style: normal;
        display: inline-block;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 40;
        -webkit-user-select: none;
        user-select: none;
        /* Hide the raw ligature keyword (e.g. "chevron_right") until the
           self-hosted font has actually loaded, instead of flashing it as
           plain text — see the ms-fonts-ready loader script below. */
        opacity: 0;
    }

    html.ms-fonts-ready .material-symbols-outlined {
        opacity: 1;
        transition: opacity 0.2s ease;
    }

    /* ══════════════════════════════════════════
       HOME HERO
       ══════════════════════════════════════════ */
    .home-hero {
        width: 100%;
        min-height: calc(100vh - 60px);
        padding: 1rem 0;
        background: #ffffff;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .home-hero__inner {
        width: 86%;
        max-width: 1480px;
        margin: 0 auto;
        display: flex;
        align-items: flex-start;
        gap: 3.5rem;
    }

    .home-hero__left {
        flex: 1 1 0;
        min-width: 0;
    }   

    .home-hero__title {
        font-size: clamp(1.9rem, 4.4vw, 54px);
        font-weight: 900;
        line-height: 1.18;
        color: #0a0f2e;
        margin: 0 0 0.7rem;
        letter-spacing: -0.01em;
    }

    .home-hero__accent--ai {
        color: #1546A0;
    }

    .home-hero__accent--human {
        color: #e8483c;
    }

    .home-hero__desc {
        font-size: 0.98rem;
        line-height: 1.6;
        color: #5b6472;
        margin: 0 0 1rem;
        max-width: 640px;
    }

    /* ── Service pills row ── */
    .home-hero__services {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.1rem;
        flex-wrap: wrap;
    }

    .home-hero__service {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        text-align: center;
        flex: 0 0 auto;
        transition: transform 0.3s ease;
    }

    .home-hero__service:hover {
        transform: translateY(-8px);
    }

    .home-hero__service:hover .home-hero__service-icon {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .home-hero__arrow {
        flex-shrink: 0;
        color: #d1d5db;
        margin: 0 0.5rem 1.1rem;
    }

    .home-hero__arrow svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2.5;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .home-hero__arrow .material-symbols-outlined {
        font-size: 20px;
        color: currentColor;
    }

    .home-hero__service-icon {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: #f8f9fb;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        transition: box-shadow 0.3s ease;
    }

    .home-hero__service-icon svg {
        width: 28px;
        height: 28px;
        stroke-width: 2;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .home-hero__service-icon .material-symbols-outlined {
        font-size: 28px;
    }

    .home-hero__service-icon svg,
    .home-hero__service-icon .material-symbols-outlined { color: #1546a0; stroke: #1546a0; }

    .home-hero__service-label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1f2937;
        white-space: nowrap;
    }

    /* ── Feature badges row ── */
    .home-hero__features {
        display: flex;
        background: #ffffff;
        border: 1px solid #e5e9f0;
        border-radius: 16px;
        overflow: hidden;
    }

   .home-hero__feature {
    flex: 1 1 0;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.45rem;
    padding: 0.5rem 1.2rem;
    border-right: 1px solid #e5e9f0;
}

    .home-hero__feature:last-child {
        border-right: none;
    }

    .home-hero__feature-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #eef2f8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .home-hero__feature-icon svg {
        width: 26px;
        height: 26px;
        stroke: #0a5cff;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .home-hero__feature-icon .material-symbols-outlined {
        font-size: 26px;
        color: #0a5cff;
    }

    .home-hero__feature-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        line-height: 1.4;
    }

    .home-hero__feature-desc {
        font-size: 0.78rem;
        color: #9ca3af;
        margin: 0;
        line-height: 1.5;
    }

    /* ── Right: placeholder visual panel ── */
    .home-hero__right {
        /* flex: 0 0 42%; */
            flex: 0 2 39%;
        max-width: 42%;
        position: relative;
    }

    .home-hero__panel {
        position: relative;
        width: 100%;
        /* aspect-ratio: 4 / 3.4; */
        max-height: calc(206vh - 230px);

        border-radius: 28px;
        background: linear-gradient(150deg, #123a80, #1e5bbf 60%, #2a7fd4);
            box-shadow: 0 0 90px -11px rgba(16, 42, 82, 0.4);
        overflow: hidden;
    }

    .home-hero__video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        border-radius: 28px;
    }

    .home-hero__panel-mute {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(40, 44, 56, 0.55);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.3s ease;
        z-index: 10;
    }

    .home-hero__panel-mute:hover {
        background: rgba(40, 44, 56, 0.75);
    }

    .home-hero__panel-mute svg {
        width: 18px;
        height: 18px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    @media (max-width: 1140px) {
        .home-hero__inner { gap: 2rem; }
        .home-hero__service-icon { width: 68px; height: 68px; }
        .home-hero__service-icon svg { width: 26px; height: 26px; }
        .home-hero__service-icon .material-symbols-outlined { font-size: 26px; }
    }

    @media (max-width: 960px) {
        .home-hero__inner { flex-direction: column; }
        .home-hero__right { max-width: 100%; width: 100%; }
        .home-hero__panel { aspect-ratio: 3 / 4; max-width: 420px; margin: 0 auto; }
    }

    @media (max-width: 680px) {
        .home-hero { padding: 2.25rem 0 2rem; }
        .home-hero__services {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem 1rem;
        }
        .home-hero__arrow { display: none; }
        .home-hero__service-icon { width: 60px; height: 60px; margin: 0 auto; }
        .home-hero__service-icon svg { width: 24px; height: 24px; }
        .home-hero__service-icon .material-symbols-outlined { font-size: 24px; }
        .home-hero__service-label { font-size: 0.8rem; }
        .home-hero__features { flex-direction: column; }
        .home-hero__feature {
            border-right: none;
            border-bottom: 1px solid #e5e9f0;
        }
        .home-hero__feature:last-child {
            border-bottom: none;
        }
    }

    /* ══════════════════════════════════════════
       NEWS / 新着情報
       ══════════════════════════════════════════ */
    .home-news {
        width: 100%;
        padding: 4.5rem 0;
        background: #f3f7fd;
    }

    .home-news__inner {
        width: 86%;
        max-width: 1320px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 3.5rem;
        align-items: center;
    }

    .home-news__head {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .home-news__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        margin: 0 0 0.5rem;
        font-family: "Anonymous Pro", "Roboto Mono", monospace;
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        color: #12499e;
        line-height: 1;
    }

    .home-news__eyebrow-mark {
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    .home-news__eyebrow-bar {
        display: block;
        width: 24px;
        height: 2.5px;
        background: #12499e;
        border-radius: 2px;
    }

    .home-news__eyebrow-dot {
        display: block;
        width: 5px;
        height: 2.5px;
        background: #e8483c;
        border-radius: 2px;
    }

    .home-news__title {
        font-size: clamp(1.75rem, 2.7vw, 2.35rem);
        font-weight: 900;
        color: #0a0f2e;
        margin: 0 0 1.65rem;
        line-height: 1.25;
        letter-spacing: 0.02em;
    }

    .home-news__all {
        display: inline-flex;
        align-items: center;
        gap: 0.95rem;
        padding: 0.82rem 1.7rem;
        border-radius: 999px;
        background: #12499e;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.22s ease, transform 0.22s ease, box-shadow 0.22s ease;
    }

    .home-news__all:hover {
        background: #0d3a80;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(18, 73, 158, 0.2);
    }

    .home-news__all svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
        transition: transform 0.22s ease;
    }

    .home-news__all:hover svg {
        transform: translateX(3px);
    }

    .home-news__list {
        margin: 0;
        padding: 0;
        list-style: none;
        border-top: 1px solid #d9e4f5;
    }

    .home-news__row {
        border-bottom: 1px solid #d9e4f5;
    }

    .home-news__item {
        display: grid;
        grid-template-columns: 96px 124px minmax(0, 1fr) 40px;
        align-items: center;
        gap: 1.25rem;
        padding: 1.45rem 0.5rem;
        text-decoration: none;
        color: inherit;
        transition: background 0.2s ease;
    }

    .home-news__item:hover {
        background: rgba(255, 255, 255, 0.65);
    }

    .home-news__item:focus-visible {
        outline: 2px solid #12499e;
        outline-offset: -2px;
    }

    .home-news__date {
        font-family: "Roboto Mono", "Anonymous Pro", monospace;
        font-size: 0.84rem;
        font-weight: 600;
        color: #5b6472;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }

    .home-news__badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 112px;
        padding: 0.34rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .home-news__badge--notice {
        background: #dce8ff;
        color: #1d4ed8;
    }

    .home-news__badge--blog {
        background: #d3f3e1;
        color: #0f7644;
    }

    .home-news__badge--myanmar {
        background: #ebe4ff;
        color: #6d28d9;
    }

    .home-news__subject {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
        min-width: 0;
    }

    .home-news__item-title {
        font-size: 0.96rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.55;
    }

    .home-news__new {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-family: "Roboto Mono", "Anonymous Pro", monospace;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #dc2626;
        white-space: nowrap;
    }

    .home-news__new::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #dc2626;
        flex-shrink: 0;
    }

    .home-news__arrow {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid #c9d8ef;
        background: rgba(255, 255, 255, 0.55);
        color: #12499e;
        display: flex;
        align-items: center;
        justify-content: center;
        justify-self: end;
        transition: background 0.22s ease, border-color 0.22s ease, color 0.22s ease, transform 0.22s ease;
    }

    .home-news__arrow svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .home-news__item:hover .home-news__arrow {
        background: #12499e;
        border-color: #12499e;
        color: #ffffff;
        transform: translateX(2px);
    }

    .home-news__item--external:hover .home-news__arrow {
        transform: translate(2px, -2px);
    }

    @media (max-width: 960px) {
        .home-news__inner {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .home-news__head {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem 1.5rem;
        }

        .home-news__head-text {
            flex: 1 1 auto;
        }

        .home-news__title {
            margin-bottom: 0;
        }
    }

    @media (max-width: 680px) {
        .home-news {
            padding: 3rem 0 3.5rem;
        }

        .home-news__inner {
            width: 90%;
            gap: 1.5rem;
        }

        .home-news__head {
            flex-direction: row;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 0.75rem 1rem;
        }

        .home-news__title {
            font-size: clamp(24px, 6.5vw, 32px);
            margin-bottom: 0;
        }

        .home-news__all {
            padding: 0.65rem 1.25rem;
            gap: 0.65rem;
            font-size: 0.82rem;
        }

        .home-news__item {
            grid-template-columns: auto auto 1fr 36px;
            grid-template-rows: auto auto;
            gap: 0.55rem 0.65rem;
            padding: 1.2rem 0;
        }

        .home-news__date {
            grid-column: 1;
            grid-row: 1;
            font-size: 0.8rem;
        }

        .home-news__badge {
            grid-column: 2;
            grid-row: 1;
            box-sizing: border-box;
            width: 100px;
            max-width: 100px;
            justify-self: start;
            padding: 0.28rem 0.5rem;
            font-size: 0.72rem;
        }

        .home-news__subject {
            display: contents;
        }

        .home-news__new {
            grid-column: 3;
            grid-row: 1;
            justify-self: start;
            align-self: center;
        }

        .home-news__item-title {
            grid-column: 1 / 4;
            grid-row: 2;
            font-size: 0.92rem;
            color: #0a0f2e;
        }

        .home-news__arrow {
            grid-column: 4;
            grid-row: 1 / 3;
            align-self: center;
            width: 36px;
            height: 36px;
        }
    }

    /* ══════════════════════════════════════════
       AI ASSISTANT STEPS (こんなご相談にお答えします)
       ══════════════════════════════════════════ */
    .home-ai-steps {
        width: 100%;
        padding: 4rem 0 4.5rem;
        background: #ffffff;
    }

    .home-ai-steps__inner {
        width: 86%;
        max-width: 1320px;
        margin: 0 auto;
    }

    .home-ai-steps__title {
        font-size: clamp(1.8rem, 3.2vw, 2.625rem);
        font-weight: 900;
        text-align: center;
        color: #0a0f2e;
        margin: 0 0 0.9rem;
        letter-spacing: -0.01em;
    }

    .home-ai-steps__title em {
        font-style: normal;
        color: #dc2626;
    }

    .home-ai-steps__desc {
        font-size: 0.95rem;
        text-align: center;
        color: #6b7280;
        margin: 0 0 2.5rem;
    }

    .home-ai-steps__grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1.1rem;
    }

    .home-ai-step {
    background: #ffffff;
    border: 1px solid #e5e9f0;
    border-radius: 14px;
    padding: 1.6rem 0.3rem;
    text-align: center;
}

    .home-ai-step__num {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(145deg, #1546a0, #0f3576);
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.1rem;
    }

    .home-ai-step__title {
        font-size: 1rem;
        font-weight: 800;
        color: #0a0f2e;
        margin: 0 0 0.5rem;
        line-height: 1.4;
    }

    .home-ai-step__desc {
        font-size: 0.82rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.6;
    }

    @media (max-width: 1080px) {
        .home-ai-steps__grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 680px) {
        .home-ai-steps { padding: 3rem 0 3.5rem; }
        .home-ai-steps__title { font-size: clamp(24px, 6.5vw, 32px); }
        .home-ai-steps__grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 420px) {
        .home-ai-steps__grid {
            grid-template-columns: 1fr;
        }
    }

    /* ══════════════════════════════════════════
       こんなご相談にお答えします (chat prompt cards)
       ══════════════════════════════════════════ */
    .home-asks {
        width: 100%;
        padding: 4rem 0 4.5rem;
        background: linear-gradient(180deg, rgba(242,246,252,0.55), rgba(242,246,252,0.95));
    }

    .home-asks__inner {
        width: 86%;
        max-width: 1320px;
        margin: 0 auto;
    }

    .home-asks__title {
        font-size: clamp(1.8rem, 3.2vw, 2.625rem);
        font-weight: 900;
        text-align: center;
        color: #0a0f2e;
        margin: 0 0 0.9rem;
        letter-spacing: -0.01em;
    }

    .home-asks__title em {
        font-style: normal;
        color: #e02b2b;
    }

    .home-asks__desc {
        font-size: 0.95rem;
        text-align: center;
        color: #5a6b80;
        margin: 0 0 2.5rem;
    }

    .home-asks__grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1.1rem;
    }

    .home-ask {
        background: #ffffff;
        border: 1px solid #d8e0ec;
        border-radius: 20px;
        padding: 1.5rem 1rem 1.25rem;
        text-align: center;
        font-family: inherit;
        cursor: pointer;
        width: 100%;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s ease;
    }

    .home-ask:hover {
        transform: translateY(-6px);
        border-color: #1546a0;
        box-shadow: 0 18px 36px rgba(21, 70, 160, 0.12);
    }

    .home-ask:focus-visible {
        outline: 2px solid #1546a0;
        outline-offset: 2px;
    }

    .home-ask__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 0.9rem;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(21, 70, 160, 0.08);
    }

    .home-ask__icon svg {
        width: 32px;
        height: 32px;
        stroke: #1546a0;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .home-ask__icon .material-symbols-outlined {
        font-size: 40px;
        color: #1546a0;
    }

    .home-ask__title {
        font-size: 0.9rem;
        font-weight: 800;
        color: #0f3576;
        margin: 0 0 0.5rem;
        letter-spacing: -0.01em;
        line-height: 1.4;
    }

    .home-ask__body {
        font-size: 0.78rem;
        color: #5a6b80;
        line-height: 1.7;
        margin: 0;
    }

    @media (max-width: 1080px) {
        .home-asks__grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 680px) {
        .home-asks { padding: 3rem 0 3.5rem; }
        .home-asks__title { font-size: clamp(24px, 6.5vw, 32px); }
        .home-asks__grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 420px) {
        .home-asks__grid {
            grid-template-columns: 1fr;
        }
    }

    /* ══════════════════════════════════════════
       AIアシスタントの主な機能
       ══════════════════════════════════════════ */
    .home-features {
        width: 100%;
        padding: 4rem 0 4.5rem;
        background: #ffffff;
    }

    .home-features__inner {
        width: 86%;
        max-width: 960px;
        margin: 0 auto;
    }

    .home-features__title {
        font-size: clamp(1.8rem, 3.2vw, 2.625rem);
        font-weight: 900;
        text-align: center;
        color: #0a0f2e;
        margin: 0 0 2.5rem;
        letter-spacing: -0.01em;
    }

    .home-features__title em {
        font-style: normal;
        color: #e02b2b;
    }

    @media (max-width: 680px) {
        .home-features__title { font-size: clamp(24px, 6.5vw, 32px); }
    }

    .home-features__grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .home-feature {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.75rem;
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: #0a0f2e;
        padding: 1.4rem 1rem;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #d8e0ec;
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .home-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(21, 70, 160, 0.1);
    }

    .home-feature__check {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(22, 163, 74, 0.1);
        flex-shrink: 0;
    }

    .home-feature__check svg {
        display: block;
        width: 28px;
        height: 28px;
        margin: 0 auto;
        stroke: #16a34a;
        fill: none;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    @media (min-width: 640px) {
        .home-features__grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
    }

    @media (min-width: 960px) {
        .home-features__grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
    }
  </style>
  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-K54Z6ZKQ');</script>
<!-- End Google Tag Manager -->
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K54Z6ZKQ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <!-- ── Site Header ── -->
  <?php include 'menu.php'; ?>

  <main id="main">
    <!-- ========================================================== -->
    <!-- HERO                                                          -->
    <!-- スマホ版: "GROW YOUR COMPANY" を中央に大きく配置             -->
    <!-- PC 版: ロゴ + "A CAN SOLUTIONS" を中央に静かに配置           -->
    <!-- 両方の HTML をマークアップし CSS で表示切替する。           -->
    <!-- ========================================================== -->
   

    <!-- ========================================================== -->
    <!-- HERO MARKETING (desktop only)                                -->
    <!-- Canva デスクトップ版で言及される「Benefit from our tried     -->
    <!-- and tested solutions.」で始まる GROW YOUR COMPANY 大見出し  -->
    <!-- のページ。モバイルでは hero__mobile 側に表示済みのためここ -->
    <!-- では非表示。                                                  -->
    <!-- ========================================================== -->


    <section class="hero" id="top" aria-labelledby="hero-title-m">
      <!-- mobile-only hero -->
      <div class="hero__mobile" aria-hidden="false" bis_skin_checked="1">
        <p class="hero__pre">
          <span class="hero__pre-inner">Benefit from our tried and tested solutions.</span>
        </p>
        <h1 class="hero__title" id="hero-title-m">
          <span class="hero__title-line">
            <span class="hero__title-word" data-text="Grow">GROW</span>
            <span class="hero__title-word" data-text="Your">YOUR</span>
          </span>
          <span class="hero__title-line">
            <span class="hero__title-word" data-text="Company">COMPANY</span>
          </span>
        </h1>
        <p class="hero__sub">
          <span class="hero__sub-inner">Your Trusted Partner in<br>Digital Transformation</span>
        </p>
        <p class="hero__company">
          <span class="hero__company-inner">
            <img src="assets/img/logo.webp" alt="" class="hero__logo" width="40" height="40" loading="eager" decoding="async" >
            <span>A CAN SOLUTIONS Co.,Ltd.</span>
          </span>
        </p>
      </div>

      <!-- desktop-only hero: small logo intro -->
      <div class="hero__desktop" aria-hidden="true" bis_skin_checked="1">
        <img src="assets/img/logo.webp" alt="" class="hero__desktop-logo reveal reveal--leaf reveal--ready is-visible" width="200" height="200" loading="eager" fetchpriority="high" decoding="async" >
        <p class="hero__desktop-name reveal reveal--delay-1 reveal--ready is-visible"><span class="reveal__inner">A CAN SOLUTIONS</span></p>
       
      </div>
    </section>

    
   <section class="home-hero" id="top">
      <div class="home-hero__inner">
        <div class="home-hero__left">
        <h1 class="home-hero__title reveal reveal--pop"><span class="home-hero__accent--ai">AI</span>と<span class="home-hero__accent--human">人</span>の力で、<br>ビジネスの未来をつくる。</h1>
        <p class="home-hero__desc reveal reveal--pop reveal--delay-1">AIアノテーション・KPO/BPO・ミャンマー人材・システム開発で<br>お客様の課題解決をワンストップで支援します。</p>

        <div class="home-hero__services">
          <div class="home-hero__service home-hero__service--annotation reveal">
            <div class="home-hero__service-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xea4a;</span>
            </div>
            <span class="home-hero__service-label">AIアノテーション</span>
          </div>
          <span class="home-hero__arrow"><span class="material-symbols-outlined" aria-hidden="true">&#xe5cc;</span></span>
          <div class="home-hero__service home-hero__service--bpo reveal reveal--delay-1">
            <div class="home-hero__service-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe311;</span>
            </div>
            <span class="home-hero__service-label">KPO/BPO</span>
          </div>
          <span class="home-hero__arrow"><span class="material-symbols-outlined" aria-hidden="true">&#xe5cc;</span></span>
          <div class="home-hero__service home-hero__service--myanmar reveal reveal--delay-2">
            <div class="home-hero__service-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xf233;</span>
            </div>
            <span class="home-hero__service-label">ミャンマー人材</span>
          </div>
          <span class="home-hero__arrow"><span class="material-symbols-outlined" aria-hidden="true">&#xe5cc;</span></span>
          <div class="home-hero__service home-hero__service--dev reveal reveal--delay-3">
            <div class="home-hero__service-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe86f;</span>
            </div>
            <span class="home-hero__service-label">システム開発</span>
          </div>
        </div>

        <div class="home-hero__features">
          <div class="home-hero__feature reveal">
            <span class="home-hero__feature-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xefd6;</span>
            </span>
            <div>
              <p class="home-hero__feature-title">365日24時間対応</p>
              <p class="home-hero__feature-desc">いつでも安心のサポート体制</p>
            </div>
          </div>
          <div class="home-hero__feature reveal reveal--delay-1">
            <span class="home-hero__feature-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xef76;</span>
            </span>
            <div>
              <p class="home-hero__feature-title">日本品質</p>
              <p class="home-hero__feature-desc">世界基準の品質サービス</p>
            </div>
          </div>
          <div class="home-hero__feature reveal reveal--delay-2">
            <span class="home-hero__feature-icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xebcb;</span>
            </span>
            <div>
              <p class="home-hero__feature-title">ハイブリッド体制</p>
              <p class="home-hero__feature-desc">ミャンマー・日本の両軸でご提供</p>
            </div>
          </div>
        </div>
        </div><!-- /home-hero__left -->

        <div class="home-hero__right reveal reveal--delay-1">
          <div class="home-hero__panel" aria-hidden="true">
            <video 
              class="home-hero__video" 
              autoplay 
              muted 
              loop
              playsinline
            >
              <source src="assets/video/acansol02.mp4" type="video/mp4">
              お使いのブラウザは動画タグをサポートしていません。
            </video>
            <button class="home-hero__panel-mute" id="heroVideoMute" aria-label="ミュート切り替え">
              <svg class="mute-icon" viewBox="0 0 24 24">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <line x1="23" y1="9" x2="17" y2="15"></line>
                <line x1="17" y1="9" x2="23" y2="15"></line>
              </svg>
              <svg class="unmute-icon" viewBox="0 0 24 24" style="display: none;">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <polyline points="19 7 19 12 24 12"></polyline>
                <polyline points="19 17 19 12"></polyline>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>

    <section class="home-news" id="news" aria-labelledby="home-news-title">
      <div class="home-news__inner">
        <div class="home-news__head">
          <div class="home-news__head-text">
            <p class="home-news__eyebrow">
              <span class="home-news__eyebrow-mark" aria-hidden="true">
                <span class="home-news__eyebrow-bar"></span>
                <span class="home-news__eyebrow-dot"></span>
              </span>
              <span>NEWS</span>
            </p>
            <h2 class="home-news__title reveal reveal--pop" id="home-news-title">新着情報</h2>
          </div>
          <a href="news" class="home-news__all">
            <span>一覧を見る</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <?php
        // NEW shows only on the latest published post (Japan time), until a newer one is posted.
        // Same rule as news.php. Rows below must stay newest first.
        $newsToday = new DateTimeImmutable('today', new DateTimeZone('Asia/Tokyo'));
        $newsLatest = null;
        $isNewsNew = function ($date) use ($newsToday, &$newsLatest) {
          $posted = new DateTimeImmutable($date, new DateTimeZone('Asia/Tokyo'));
          if ($posted > $newsToday) return false;
          $newsLatest = $newsLatest ?? $date;
          return $date === $newsLatest;
        };
        ?>
        <ul class="home-news__list reveal" role="list">
          <li class="home-news__row">
            <a href="apparent_through_2027" class="home-news__item home-news__item--external">
              <time class="home-news__date" datetime="2027-01-01">2027.01.01</time>
              <span class="home-news__badge home-news__badge--blog">ブログ</span>
              <span class="home-news__subject">
                <span class="home-news__item-title">2027年 新年のご挨拶〜人とAIの力を合わせ、さらなる挑戦の一年へ〜</span>
                <?php if ($isNewsNew('2027-01-01')): ?><span class="home-news__new">NEW</span><?php endif; ?>
              </span>
              <span class="home-news__arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <line x1="7" y1="17" x2="17" y2="7"></line>
                  <polyline points="7 7 17 7 17 17"></polyline>
                </svg>
              </span>
            </a>
          </li>

          <li class="home-news__row">
            <a href="assets/pdf/20261228ミャンマーレポート.pdf" target="_blank" rel="noopener" class="home-news__item home-news__item--external">
              <time class="home-news__date" datetime="2026-12-28">2026.12.28</time>
              <span class="home-news__badge home-news__badge--myanmar">ミャンマー情報</span>
              <span class="home-news__subject">
                <span class="home-news__item-title">ミャンマー状況261228</span>
                <?php if ($isNewsNew('2026-12-28')): ?><span class="home-news__new">NEW</span><?php endif; ?>
              </span>
              <span class="home-news__arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <line x1="7" y1="17" x2="17" y2="7"></line>
                  <polyline points="7 7 17 7 17 17"></polyline>
                </svg>
              </span>
            </a>
          </li>

          <li class="home-news__row">
            <a href="apparent_through_gratitude" class="home-news__item home-news__item--external">
              <time class="home-news__date" datetime="2026-12-27">2026.12.27</time>
              <span class="home-news__badge home-news__badge--blog">ブログ</span>
              <span class="home-news__subject">
                <span class="home-news__item-title">支えられ、学び、成長した一年に感謝して</span>
                <?php if ($isNewsNew('2026-12-27')): ?><span class="home-news__new">NEW</span><?php endif; ?>
              </span>
              <span class="home-news__arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <line x1="7" y1="17" x2="17" y2="7"></line>
                  <polyline points="7 7 17 7 17 17"></polyline>
                </svg>
              </span>
            </a>
          </li>
        </ul>
      </div>
    </section>

    <section class="home-ai-steps">
      <div class="home-ai-steps__inner">
        <h2 class="home-ai-steps__title reveal reveal--pop">AIアシスタント<em>でできること</em></h2>
        <p class="home-ai-steps__desc reveal reveal--pop reveal--delay-1">サイトに常駐するAIが、ヒアリングから商談予約まで一気通貫でご案内します。</p>

        <div class="home-ai-steps__grid">
          <div class="home-ai-step reveal">
            <span class="home-ai-step__num">1</span>
            <h3 class="home-ai-step__title">相談・ヒアリング</h3>
            <p class="home-ai-step__desc">課題やご要望をAIがヒアリング</p>
          </div>
          <div class="home-ai-step reveal reveal--delay-1">
            <span class="home-ai-step__num">2</span>
            <h3 class="home-ai-step__title">最適なサービス提案</h3>
            <p class="home-ai-step__desc">最適なサービスをご提案</p>
          </div>
          <div class="home-ai-step reveal reveal--delay-2">
            <span class="home-ai-step__num">3</span>
            <h3 class="home-ai-step__title">概算費用のご提示</h3>
            <p class="home-ai-step__desc">条件に基づき概算費用を算出</p>
          </div>
          <div class="home-ai-step reveal reveal--delay-3">
            <span class="home-ai-step__num">4</span>
            <h3 class="home-ai-step__title">導入事例の紹介</h3>
            <p class="home-ai-step__desc">類似事例や実績をご紹介</p>
          </div>
          <div class="home-ai-step reveal reveal--delay-3">
            <span class="home-ai-step__num">5</span>
            <h3 class="home-ai-step__title">問い合わせ・商談予約</h3>
            <p class="home-ai-step__desc">担当者への連携までスムーズに</p>
          </div>
        </div>
      </div>
    </section>
 


    <section class="home-asks">
      <div class="home-asks__inner">
        <h2 class="home-asks__title reveal reveal--pop">こんなご相談<em>にお答えします</em></h2>
        <p class="home-asks__desc reveal reveal--pop reveal--delay-1">下のカードをクリックすると、AIアシスタントがその場で回答します。</p>

        <div class="home-asks__grid">
          <button type="button" class="home-ask reveal" data-chat="AIアノテーションって何ですか？">
            <span class="home-ask__icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe0c9;</span>
            </span>
            <p class="home-ask__title">AIアノテーションって何ですか？</p>
            <p class="home-ask__body">サービス内容や事例をわかりやすくご説明します。</p>
          </button>

          <button type="button" class="home-ask reveal reveal--delay-1" data-chat="AIアノテーションを5万件お願いしたいです。見積もりをください。">
            <span class="home-ask__icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xf1b6;</span>
            </span>
            <p class="home-ask__title">見積もりをお願いしたい。</p>
            <p class="home-ask__body">必要な情報をヒアリングし、概算費用をご提示します。</p>
          </button>

          <button type="button" class="home-ask reveal reveal--delay-2" data-chat="ミャンマーの体制について知りたいです。">
            <span class="home-ask__icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe80b;</span>
            </span>
            <p class="home-ask__title">ミャンマーの体制について知りたい。</p>
            <p class="home-ask__body">拠点情報やセキュリティ体制をご案内します。</p>
          </button>

          <button type="button" class="home-ask reveal reveal--delay-3" data-chat="契約から納品までの流れを教えてください。">
            <span class="home-ask__icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe97a;</span>
            </span>
            <p class="home-ask__title">導入までの流れを教えてほしい。</p>
            <p class="home-ask__body">ご契約から納品までの流れを説明します。</p>
          </button>

          <button type="button" class="home-ask reveal reveal--delay-3" data-chat="資料をダウンロードしたいです。">
            <span class="home-ask__icon">
              <span class="material-symbols-outlined" aria-hidden="true">&#xe873;</span>
            </span>
            <p class="home-ask__title">資料をダウンロードしたい。</p>
            <p class="home-ask__body">各種資料をすぐにダウンロードできます。</p>
          </button>
        </div>
      </div>
    </section>


    <section class="home-features">
      <div class="home-features__inner">
        <h2 class="home-features__title reveal reveal--pop">AIアシスタント<em>の主な機能</em></h2>

        <div class="home-features__grid">
          <div class="home-feature reveal">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>サービス診断・提案</span>
          </div>
          <div class="home-feature reveal reveal--delay-1">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>概算費用シミュレーション</span>
          </div>
          <div class="home-feature reveal reveal--delay-2">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>AIチャット相談（FAQ対応）</span>
          </div>
          <div class="home-feature reveal reveal--delay-1">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>資料ダウンロード案内</span>
          </div>
          <div class="home-feature reveal reveal--delay-2">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>問い合わせフォーム自動生成</span>
          </div>
          <div class="home-feature reveal reveal--delay-3">
            <div class="home-feature__check"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="8 12.5 11 15.5 16 9"></polyline></svg></div>
            <span>オンライン商談予約（カレンダー連携）</span>
          </div>
        </div>
      </div>
    </section>
    <!-- ========================================================== -->
    <!-- SERVICE.PHP UI SECTION                                       -->
    <!-- ========================================================== -->
    <section class="service-php-section" id="services">
      <!-- ── Hero Banner ── -->
      <div class="dl-hero">
        <div class="dl-hero__content">
          <p class="dl-hero__eyebrow">SERVICE</p>
          <h2 class="dl-hero__title">サービス</h2>
          <p class="dl-hero__lead">AI × Humanで、企業の業務を次のステージへ。</p>
          <p class="dl-hero__desc">
            AI・データ活用からBPO/KPO、Webサイト開発、デザイン、<br />ミャンマー進出支援まで。<br />日本品質のマネジメントとミャンマーの高度人材を組み合わせ、<br />企業の課題に最適なサービスをご提供します。
          </p>
        </div>
      </div>

      <div class="svc-wrap">

        <!-- ── Primary Service Cards ── -->
        <section class="svc-section">
          <div class="svc-grid">

            <!-- AI・データサービス -->
            <div class="svc-card svc-card--blue blue-50">
              <div class="svc-card__icon">
                <img class="iconimage" src="assets/img/36008214-3d96-42d4-90c8-ca6ba62e20dd.webp" alt="AI・データサービス" loading="lazy" decoding="async" width="750" height="800" />
              </div>
              <h3 class="svc-card__title">AI・データサービス</h3>
              <p class="svc-card__subtitle">AI &amp; Data Services</p>
              <p class="svc-card__desc">
                AI開発やデータ活用を支える高品質な<br />
                データ作成・評価サービスを提供します。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/ig-1.webp" alt="AIアノテーション" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="800" />
                  </span>
                  <span class="svc-card__feature-label">AI<br />アノテーション</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/ig-2.webp" alt="AI学習データ作成" class="feature-img-icon" loading="lazy" decoding="async" width="78" height="70" />
                  </span>
                  <span class="svc-card__feature-label">AI学習データ<br />作成</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/ig-3.webp" alt="LLM Evaluation" class="feature-img-icon" loading="lazy" decoding="async" width="650" height="800" />
                  </span>
                  <span class="svc-card__feature-label">LLM<br />Evaluation</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/ig-4.webp" alt="OCR×AI・データ確認" class="feature-img-icon" loading="lazy" decoding="async" width="80" height="82" />
                  </span>
                  <span class="svc-card__feature-label">OCR×AI・<br />データ確認</span>
                </div>
              </div>
              <a href="#data-services" class="svc-card__btn">
                <span>AI・データサービスの詳細を見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>

            <!-- BPOサービス -->
            <div class="svc-card svc-card--navy">
              <div class="svc-card__icon">
               <img class="iconimage" src="assets/img/718519d4-f896-4328-acc6-3e6d15dd0790.webp" alt="BPOサービス" loading="lazy" decoding="async" width="536" height="800" />
              </div>
              <h3 class="svc-card__title">BPOサービス</h3>
              <p class="svc-card__subtitle">Business Process Outsourcing</p>
              <p class="svc-card__desc">
                業務プロセスを最適化し、<br />
                高品質・低コスト・スピードを実現します。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/b-1.webp" alt="データ入力・加工" class="feature-img-icon" loading="lazy" decoding="async" width="762" height="800" />
                  </span>
                  <span class="svc-card__feature-label">データ入力・<br />加工</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/b-2.webp" alt="カスタマーサポート" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="661" />
                  </span>
                  <span class="svc-card__feature-label">カスタマー<br />サポート</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/b-3.webp" alt="Webリサーチ・情報収集" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="770" />
                  </span>
                  <span class="svc-card__feature-label">Webリサーチ・<br />情報収集</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/b-4.webp" alt="OCR・データ確認" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="800" />
                  </span>
                  <span class="svc-card__feature-label">OCR・<br />データ確認</span>
                </div>
              </div>
              <a href="#bpo-services" class="svc-card__btn">
                <span>BPOサービスの詳細を見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>

            <!-- KPOサービス -->
            <div class="svc-card svc-card--green">
              <div class="svc-card__icon">
                <img class="iconimage" src="assets/img/fb3d79f9-3a90-4007-a14a-719e8df1a8c1.webp" alt="KPOサービス" loading="lazy" decoding="async" width="800" height="770" />
              </div>
              <h3 class="svc-card__title">KPOサービス</h3>
              <p class="svc-card__subtitle">Knowledge Process Outsourcing</p>
              <p class="svc-card__desc">
                専門知識と高度なスキルで、<br />
                ビジネスの付加価値を向上させます。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/k-1.webp" alt="データ分析・レポート作成" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="636" />
                  </span>
                  <span class="svc-card__feature-label">データ分析・<br />レポート作成</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/k-2.webp" alt="市場調査・競合分析" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="781" />
                  </span>
                  <span class="svc-card__feature-label">市場調査・<br />競合分析</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/k-3.webp" alt="業務改善・プロセス設計" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="782" />
                  </span>
                  <span class="svc-card__feature-label">業務改善・<br />プロセス設計</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/k-4.webp" alt="プロンプト設計・AI活用支援" class="feature-img-icon" loading="lazy" decoding="async" width="1254" height="1254" />
                  </span>
                  <span class="svc-card__feature-label">プロンプト設計・<br />AI活用支援</span>
                </div>
              </div>
              <a href="#kpo-services" class="svc-card__btn">
                <span>KPOサービスの詳細を見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>


            <!-- ── Secondary Service Cards (same grid, so tablets flow 2 / 2 / 2) ── -->

            <!-- Technology -->
            <div class="svc-card svc-card--purple">
              <div class="svc-card__icon">
                <img class="iconimage" src="assets/img/1609111b-24c2-4eff-b654-f0261413f595.webp" alt="Technology" loading="lazy" decoding="async" width="800" height="800" />
              </div>
              <h3 class="svc-card__title">Technology</h3>
              <p class="svc-card__subtitle">&nbsp;</p>
              <p class="svc-card__desc">
                Webサイト構築やシステム開発、業務自動化な<br />
                ど、テクノロジーの力でビジネスを支援します。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/T-1.webp" alt="Webサイト構築" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="800" />
                  </span>
                  <span class="svc-card__feature-label">Webサイト<br />構築</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/T-2.webp" alt="システム開発" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="767" />
                  </span>
                  <span class="svc-card__feature-label">システム開発</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/T-3.webp" alt="業務自動化・効率化" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="771" />
                  </span>
                  <span class="svc-card__feature-label">業務自動化・<br />効率化</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/T-4.webp" alt="データベース構築" class="feature-img-icon" loading="lazy" decoding="async" width="726" height="800" />
                  </span>
                  <span class="svc-card__feature-label">データベース<br />構築</span>
                </div>
              </div>
              <a href="#technology" class="svc-card__btn">
                <span>Technologyの詳細を見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>

            <!-- Design / Creative -->
            <div class="svc-card svc-card--orange">
              <div class="svc-card__icon">
                <img class="iconimage" src="assets/img/917bbb21-4687-4d29-9c41-fe7518b3ca49.webp" alt="Design / Creative" loading="lazy" decoding="async" width="800" height="789" />
              </div>
              <h3 class="svc-card__title">Design / Creative</h3>
              <p class="svc-card__subtitle">&nbsp;</p>
              <p class="svc-card__desc">
                デザイン・動画・コンテンツ制作で、<br />
                ブランド価値の向上をサポートします。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/D-1.webp" alt="画像加工・編集" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="634" />
                  </span>
                  <span class="svc-card__feature-label">画像加工・<br />編集</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/D-2.webp" alt="動画制作・モーショングラフィックス" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="800" />
                  </span>
                  <span class="svc-card__feature-label">動画制作・<br />モーション<br />グラフィックス</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/D-3.webp" alt="Webデザイン" class="feature-img-icon" loading="lazy" decoding="async" width="789" height="800" />
                  </span>
                  <span class="svc-card__feature-label">Webデザイン</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/D-4.webp" alt="コンテンツ制作・ライティング" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="675" />
                  </span>
                  <span class="svc-card__feature-label">コンテンツ制作・<br />ライティング</span>
                </div>
              </div>
              <a href="#design-team" class="svc-card__btn">
                <span>Designの詳細を見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>

            <!-- Myanmar Business Support -->
            <div class="svc-card svc-card--teal">
              <div class="svc-card__icon">
                <img class="iconimage" src="assets/img/Untibbbtled (2).webp" alt="Myanmar Business Support" loading="lazy" decoding="async" width="133" height="128" />
              </div>
              <h3 class="svc-card__title">Myanmar Business Support</h3>
              <p class="svc-card__subtitle">&nbsp;</p>
              <p class="svc-card__desc">
                ミャンマー進出や現地業務の立ち上げを<br />
                トータルでサポートします。
              </p>
              <div class="svc-card__features">
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/M-1.webp" alt="ミャンマー進出支援" class="feature-img-icon" loading="lazy" decoding="async" width="782" height="800" />
                  </span>
                  <span class="svc-card__feature-label">ミャンマー<br />進出支援</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/M-2.webp" alt="現地市場調査・分析" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="781" />
                  </span>
                  <span class="svc-card__feature-label">現地市場調査・<br />分析</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/M-3.webp" alt="人材採用・教育支援" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="533" />
                  </span>
                  <span class="svc-card__feature-label">人材採用・<br />教育支援</span>
                </div>
                <div class="svc-card__feature">
                  <span class="svc-card__feature-icon">
                    <img src="assets/img/M-4.webp" alt="業務体制構築支援" class="feature-img-icon" loading="lazy" decoding="async" width="800" height="502" />
                  </span>
                  <span class="svc-card__feature-label">業務体制構築<br />支援</span>
                </div>
              </div>
              <a href="myanmar-situation" class="svc-card__btn">
                <span>ミャンマー進出支援の詳細を<br />見る</span>
                <span class="svc-card__btn-icon">
                  <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </a>
            </div>

          </div>
        </section>

        <!-- ── Bottom CTA ── -->
        <section class="svc-cta">
          <div class="svc-cta__text">
            <h3>どのサービスが最適かわからない方へ</h3>
            <p>
              現在の業務や課題をお聞かせください。<br />
              BPO・KPO・AI・システムを組み合わせ、<br />
              最適な業務体制をご提案します。
            </p>
          </div>
          <div class="svc-cta__icon">
            <svg viewBox="0 0 170 145" width="170" height="145" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g fill="#4c82e6">
                <!-- Back Bubble -->
                <rect x="10" y="24" width="95" height="70" rx="16" />
                <path d="M32 94 L15 125 L58 94 Z" />
                
                <!-- Front Bubble Cutout/Border -->
                <path d="M46 10 C37.2 10 30 17.2 30 26 V82 C30 90.8 37.2 98 46 98 H92 L120 126 V98 H136 C144.8 98 152 90.8 152 82 V26 C152 17.2 144.8 10 136 10 Z" stroke="#EDF4FF" stroke-width="8" stroke-linejoin="round" fill="#4c82e6" />
                
                <!-- Question Mark -->
                <text x="91" y="67" font-family="'Inter', 'Noto Sans JP', sans-serif" font-weight="800" font-size="54" fill="#FFFFFF" text-anchor="middle">?</text>
              </g>
            </svg>
          </div>
          <div class="svc-cta__actions">
            <a href="contactus" class="svc-cta__btn svc-cta__btn--primary">
              <span>お問い合わせ</span>
              <span class="svc-cta__btn-icon">
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </span>
            </a>
            <a href="download" class="svc-cta__btn svc-cta__btn--secondary">
              <span>資料ダウンロード</span>
              <span class="svc-cta__btn-icon">
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </span>
            </a>
          </div>
        </section>

        <!-- ── Feature highlights row ── -->
        <div class="svc-features-row">
          <div class="svc-feature-item">
            <span class="svc-feature-item__icon">
              <img src="assets/img/FF-1.webp" alt="日本品質の管理体制" class="feature-row-img-icon" loading="lazy" decoding="async" width="171" height="200" />
            </span>
            <div>
              <strong>日本品質の管理体制</strong>
              <span>日本基準の品質管理とセキュリティ体制で<br />安心のサービスを提供します。</span>
            </div>
          </div>
          <div class="svc-feature-item">
            <span class="svc-feature-item__icon">
              <img src="assets/img/FF-2.webp" alt="ミャンマーの高度人材" class="feature-row-img-icon" loading="lazy" decoding="async" width="200" height="166" />
            </span>
            <div>
              <strong>ミャンマーの高度人材</strong>
              <span>日本語対応可能な優秀な人材が業務をサポート<br />します</span>
            </div>
          </div>
          <div class="svc-feature-item">
            <span class="svc-feature-item__icon">
              <img src="assets/img/FF-3.webp" alt="柔軟な対応力" class="feature-row-img-icon" loading="lazy" decoding="async" width="198" height="200" />
            </span>
            <div>
              <strong>柔軟な対応力</strong>
              <span>小規模PoCから大規模運用まで、柔軟に対応<br />します</span>
            </div>
          </div>
        </div>

      </div><!-- /svc-wrap -->
    </section>



    <!-- ========================================================== -->
    <!-- DATA SERVICES SECTION (imported from data-services.php)      -->
    <!-- AI・データサービス                                           -->
    <!-- ========================================================== -->
    <div class="ai-page" id="data-services">

        <!-- HERO SECTION -->
        <section class="ai-hero">
            <div class="ai-inner">
                <div class="ai-hero__content">
                    <p class="ai-bc">
                        <a href="/">HOME</a> ＞ <a href="/#services">サービス</a> ＞ <span>AI・データサービス</span>
                    </p>
                    <h1 class="ai-hero__title">AI・データサービス</h1>
                    <p class="ai-hero__subtitle">AI &amp; Data Services</p>
                    <p class="ai-hero__lead">
                        AI開発やデータ活用を支える<br />高品質なデータ作成・評価サービスを提供します。
                    </p>
                    <p class="ai-hero__desc">
                        AIの精度向上には、質の高いデータと評価が不可欠です。<br />
                        A CAN SOLUTIONSは、データの収集・アノテーションから<br />
                        AIモデルの評価まで、AI開発の全プロセスを支援します。
                    </p><br>
                </div>
            </div>
        </section>

        <div class="ai-inner">

            <!-- SECTION 1: AI開発を加速する、データの力 -->
            <section class="ai-sec">
                <div class="ai-sec__head">
                    <h2 class="ai-sec__title">AI開発を加速する、データの力</h2>
                    <p class="ai-sec__intro">
                        高品質なデータは、AIモデルの学習精度と判断性能を左右します。<br />
                        A CAN SOLUTIONSは、各種AI開発・運用フェーズで必要なデータサービスをワンストップで提供します。
                    </p>
                </div>

                <div class="ai-features-box">
                    <div class="ai-fcard">
                        <div class="ai-fcard__ic" aria-hidden="true">
                            <img src="assets/img/dd-1.webp" alt="高品質なデータ作成" style="width: 44px; height: 44px;" loading="lazy" decoding="async" width="1288" height="1221" />
                        </div>
                        <h3 class="ai-fcard__title">高品質なデータ作成</h3>
                        <p class="ai-fcard__desc">専門のアノテーターが正確かつ一貫性のあるデータを作成します。</p>
                    </div>

                    <div class="ai-fcard">
                        <div class="ai-fcard__ic" aria-hidden="true">
                            <img src="assets/img/dd-2.webp" alt="多様なデータ形式に対応" style="width: 44px; height: 44px;" loading="lazy" decoding="async" width="1263" height="1246" />
                        </div>
                        <h3 class="ai-fcard__title">多様なデータ形式に対応</h3>
                        <p class="ai-fcard__desc">画像・テキスト・音声・動画など、様々なデータ形式に対応します。</p>
                    </div>

                    <div class="ai-fcard">
                        <div class="ai-fcard__ic" aria-hidden="true">
                            <img src="assets/img/dd-3.webp" alt="厳格な品質管理" style="width: 44px; height: 44px;" loading="lazy" decoding="async" width="1378" height="1141" />
                        </div>
                        <h3 class="ai-fcard__title">厳格な品質管理</h3>
                        <p class="ai-fcard__desc">日本品質の理解と複数チェックで、高い品質を保証します。</p>
                    </div>

                    <div class="ai-fcard">
                        <div class="ai-fcard__ic" aria-hidden="true">
                            <img src="assets/img/dd-4.webp" alt="AI開発の全工程を支援" style="width: 44px; height: 44px;" loading="lazy" decoding="async" width="1254" height="1254" />
                        </div>
                        <h3 class="ai-fcard__title">AI開発の全工程を支援</h3>
                        <p class="ai-fcard__desc">データ作成から評価まで、AI開発の各フェーズをサポートします。</p>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: 主なサービス -->
            <section class="ai-sec">
                <div class="ai-sec__head">
                    <h2 class="ai-sec__title">主なサービス</h2>
                </div>

                <div class="ai-services-grid">
                    <div class="ai-scard">
                        <div class="ai-scard__media">
                            <img src="assets/img/blogpost-1.webp" alt="AIアノテーション" class="ai-scard__img" loading="lazy" decoding="async" width="1604" height="981" />
                            <div class="ai-scard__badge-ic" aria-hidden="true">
                                <img src="assets/img/dd-1.webp" alt="" style="width: 28px; height: 28px;" loading="lazy" decoding="async" width="1288" height="1221" />
                            </div>
                        </div>
                        <div class="ai-scard__body">
                            <h3 class="ai-scard__title">AIアノテーション</h3>
                            <p class="ai-scard__desc">
                                画像・動画・点群・テキストなどにラベル付けを行い、AI学習用データを作成します。
                            </p>
                            <ul class="ai-scard__list">
                                <li>画像アノテーション</li>
                                <li>動画アノテーション</li>
                                <li>3D点群アノテーション</li>
                                <li>テキストアノテーション</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ai-scard">
                        <div class="ai-scard__media">
                            <img src="assets/img/blogpost-2.webp" alt="AI学習データ作成" class="ai-scard__img" loading="lazy" decoding="async" width="1663" height="945" />
                            <div class="ai-scard__badge-ic" aria-hidden="true">
                                <img src="assets/img/dd-2.webp" alt="" style="width: 28px; height: 28px;" loading="lazy" decoding="async" width="1263" height="1246" />
                            </div>
                        </div>
                        <div class="ai-scard__body">
                            <h3 class="ai-scard__title">AI学習データ作成</h3>
                            <p class="ai-scard__desc">
                                AIのモデル学習に最適化した高品質でバランスの取れたデータセットを作成します。
                            </p>
                            <ul class="ai-scard__list">
                                <li>データ収集、クレンジング</li>
                                <li>データ整形、変換</li>
                                <li>データセット構築</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ai-scard">
                        <div class="ai-scard__media">
                            <img src="assets/img/blogpost-3.webp" alt="OCR×AI・データ確認" class="ai-scard__img" loading="lazy" decoding="async" width="1607" height="979" />
                            <div class="ai-scard__badge-ic" aria-hidden="true">
                                <img src="assets/img/dd-4.webp" alt="" style="width: 28px; height: 28px;" loading="lazy" decoding="async" width="1254" height="1254" />
                            </div>
                        </div>
                        <div class="ai-scard__body">
                            <h3 class="ai-scard__title">OCR×AI・データ確認</h3>
                            <p class="ai-scard__desc">
                                OCRの読み取り精度を確認、修正し、高精度なデータを提供します。
                            </p>
                            <ul class="ai-scard__list">
                                <li>OCR結果の確認／修正</li>
                                <li>データ整形</li>
                                <li>帳票データ化</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: サービス提供の流れ -->
            <section class="ai-sec">
                <div class="ai-sec__head">
                    <h2 class="ai-sec__title">サービス提供の流れ</h2>
                </div>

                <div class="ai-workflow-box">
                    <div class="ai-steps-grid">
                        <div class="ai-step">
                            <div class="ai-step__icon-wrap">
                                <div class="ai-step__num">1</div>
                                <div class="ai-step__ic" aria-hidden="true">
                                    <img src="assets/img/fff-1.webp" alt="" loading="lazy" decoding="async" width="1254" height="1254" />
                                </div>
                            </div>
                            <h3 class="ai-step__title">ヒアリング・要件定義</h3>
                            <p class="ai-step__desc">お客様の課題や目的をヒアリングし、<br>最適なご提案を行います</p>
                        </div>

                        <div class="ai-step">
                            <div class="ai-step__icon-wrap">
                                <div class="ai-step__num">2</div>
                                <div class="ai-step__ic" aria-hidden="true">
                                    <img src="assets/img/fff-2.webp" alt="" loading="lazy" decoding="async" width="1254" height="1254" />
                                </div>
                            </div>
                            <h3 class="ai-step__title">データ準備</h3>
                            <p class="ai-step__desc">必要なデータを収集、準備し作業環境<br>を構築します。</p>
                        </div>

                        <div class="ai-step">
                            <div class="ai-step__icon-wrap">
                                <div class="ai-step__num">3</div>
                                <div class="ai-step__ic" aria-hidden="true">
                                    <img src="assets/img/fff-3.webp" alt="" loading="lazy" decoding="async" width="1254" height="1254" />
                                </div>
                            </div>
                            <h3 class="ai-step__title">データ作成・評価</h3>
                            <p class="ai-step__desc">専門スタッフがデータ作成・評価を実<br>施し、品質を管理します。</p>
                        </div>

                        <div class="ai-step">
                            <div class="ai-step__icon-wrap">
                                <div class="ai-step__num">4</div>
                                <div class="ai-step__ic" aria-hidden="true">
                                    <img src="assets/img/fff-4.webp" alt="" loading="lazy" decoding="async" width="1254" height="1254" />
                                </div>
                            </div>
                            <h3 class="ai-step__title">納品・検収</h3>
                            <p class="ai-step__desc">成果物を納品し、品質をご確認いただ<br>きます。</p>
                        </div>

                        <div class="ai-step">
                            <div class="ai-step__icon-wrap">
                                <div class="ai-step__num">5</div>
                                <div class="ai-step__ic" aria-hidden="true">
                                    <img src="assets/img/fff-5.webp" alt="" loading="lazy" decoding="async" width="1254" height="1254" />
                                </div>
                            </div>
                            <h3 class="ai-step__title">改善・運用サポート</h3>
                            <p class="ai-step__desc">AIの運用・改善に向けた継続的なサポート<br>を提供します。</p>
                        </div>
                    </div>
                </div>
            </section>

        </div><!-- /ai-inner -->
    </div><!-- /ai-page -->



    <!-- ========================================================== -->
    <!-- ACAN-DEV.PHP SECTION (imported from acan-dev.php)             -->
    <!-- Technology / Webサイト・システム開発                          -->
    <!-- ========================================================== -->
    <div class="dev" id="technology">

        <!-- HERO -->
        <section class="dev-hero">
            <div class="dev__inner">
                <p class="dev-bc"><a href="/" style="color: #000;">HOME</a> <span style="color: #000;">＞</span> <a href="/#services" style="color: #000;">サービス</a> <span style="color: #000;">＞</span> <span style="font-weight: bolder;">Technology（Webサイト・システム開発）</span></p>

                <div class="dev-hero__content">
                    <p class="dev-hero__eyebrow">Technology</p>
                    <h1 class="dev-hero__title">Webサイト・システム開発</h1>
                    <p class="dev-hero__lead">日本品質 × ミャンマー開発チームで、<br>高品質なWeb・システム開発を。</p>
                    <p class="dev-hero__desc">
                        文化やコミュニケーションの違いは、日本側のマネジメントがサポート。<br>ミャンマーのIT人材と連携し、Webサイト制作から<br>システム開発・保守まで対応します。
                    </p>
                </div>

                <!-- 3 feature columns in one white panel -->
                <div class="dev-hcards">
                    <div class="dev-hcard">
                        <span class="dev-hcard__ic" aria-hidden="true">
                            <img src="./assets/img/dev-hero3.webp" alt="" loading="lazy" decoding="async" width="64" height="62" >
                        </span>
                        <h3 class="dev-hcard__title">Web制作・開発に対応</h3>
                        <p class="dev-hcard__desc ">コーポレートサイト、LP<br>システム開発まで幅広く対応。</p>
                    </div>
                    <div class="dev-hcard">
                        <span class="dev-hcard__ic" aria-hidden="true">
                            <img src="./assets/img/dev-hero1.webp" alt="" loading="lazy" decoding="async" width="64" height="49" >
                        </span>
                        <h3 class="dev-hcard__title">ミャンマーIT人材</h3>
                        <p class="dev-hcard__desc">若く優秀な人材を育成し、<br>開発チームとして活躍。</p>
                    </div>
                    <div class="dev-hcard">
                        <span class="dev-hcard__ic" aria-hidden="true">
                            <img src="./assets/img/dev-hero2.webp" alt="" loading="lazy" decoding="async" width="44" height="54" >
                        </span>
                        <h3 class="dev-hcard__title">日本品質のサポート</h3>
                        <p class="dev-hcard__desc">日本側が品質管理・進行管理<br>を行い、安心の体制を構築。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHY MYANMAR -->
        <section class="dev-sec dev-sec--tint">
            <div class="dev__inner">
                <div class="dev-sec__head">
                    <h2 class="dev-sec__title">なぜミャンマーでIT人材を育成したのか</h2>
                </div>
                <div class="dev-why">
                    <div class="dev-why__item">
                        <span class="dev-why__num">1</span>
                        <div class="dev-why__main">
                            <div class="dev-why__text">
                                <h3 class="dev-why__title">IT人材不足への課題</h3>
                                <p class="dev-why__desc">日本国内では、IT人材の不足が深刻であり、開発コストの高騰や納期遅延が問題となっていました。</p>
                            </div>
                            <img class="dev-why__ic" src="assets/img/dev-sectioin2.1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="59" height="70" />
                        </div>
                    </div>
                    <img class="dev-why__arrow" src="assets/img/dev-section-arrow.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="47" height="26" />
                    <div class="dev-why__item">
                        <span class="dev-why__num">2</span>
                        <div class="dev-why__main">
                            <div class="dev-why__text">
                                <h3 class="dev-why__title">ミャンマーとの出会い</h3>
                                <p class="dev-why__desc">現地視察を通じて、若い人材の学習意欲やポテンシャルの高さ、誠実さに大きな可能性を感じました。</p>
                            </div>
                            <img class="dev-why__ic myanmar-flag" src="assets/img/dev-section-2.2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="76" height="140" />
                        </div>
                    </div>
                    <img class="dev-why__arrow" src="assets/img/dev-section-arrow.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="47" height="26" />
                    <div class="dev-why__item">
                        <span class="dev-why__num">3</span>
                        <div class="dev-why__main">
                            <div class="dev-why__text">
                                <h3 class="dev-why__title">日本の案件で人材を育成</h3>
                                <p class="dev-why__desc">単なる外注先ではなく、共に成長し、長期的に信頼できるITチームを育成しています。</p>
                            </div>
                            <img class="dev-why__ic" src="assets/img/dev-section2.3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="78" height="60" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE CONTENT -->
        <section class="dev-sec dev-sec-service">
            <div class="dev__inner">
                <div class="dev-sec__head">
                    <h2 class="dev-sec__title">サービス内容</h2>
                </div>
                <div class="dev-serv">
                    <div class="dev-scard">
                        <div class="dev-scard__ic"><img src="assets/img/dev-service1.webp" alt="" loading="lazy" decoding="async" width="89" height="76" /></div>
                        <h3 class="dev-scard__title">Webサイトデザイン</h3>
                        <p class="dev-scard__desc">UI/UX設計、デザインカンプ作<br>成、レスポンシブデザインなど、<br>ユーザーに伝わるデザインを<br>ご提案します。</p>
                        <span class="dev-scard__tag">対応例：コーポレートサイト / LP</span>
                    </div>
                    <div class="dev-scard">
                        <div class="dev-scard__ic"><img src="assets/img/dev-service2.webp" alt="" loading="lazy" decoding="async" width="77" height="76" /></div>
                        <h3 class="dev-scard__title">Webサイト構築</h3>
                        <p class="dev-scard__desc">WordPress等のCMS構築や、<br>独自システム開発まで対応。<br>要件に合わせて最適な技術で<br>開発します。</p>
                        <span class="dev-scard__tag">対応例：WordPress / PHP / Laravel</span>
                    </div>
                    <div class="dev-scard">
                        <div class="dev-scard__ic"><img src="assets/img/dev-service3.webp" alt="" loading="lazy" decoding="async" width="78" height="76" /></div>
                        <h3 class="dev-scard__title">Webサイト保守・更新</h3>
                        <p class="dev-scard__desc">定期更新、バグ修正、セキュリティ<br>対応など、公開後の運用保守を<br>サポートし、安定稼働を支えます。</p>
                        <span class="dev-scard__tag">対応例：更新代行 / 障害対応</span>
                    </div>
                    <div class="dev-scard">
                        <div class="dev-scard__ic"><img src="assets/img/dev-service4.webp" alt="" loading="lazy" decoding="async" width="56" height="76" /></div>
                        <h3 class="dev-scard__title">データ比較・システム開発</h3>
                        <p class="dev-scard__desc">新旧データの比較プログラムや<br>業務システムの開発、レポート<br>自動化など、業務効率化を支援<br>します。</p>
                        <span class="dev-scard__tag">対応例：データ比較 / 業務システム</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- DEVELOPMENT TEAM -->
        <section class="dev-sec dev-sec--tint dev-sec-team">
            <div class="dev__inner">
                <div class="dev-team__grid">
                    <div class="dev-team__text">
                        <h2 class="dev-team__jp">ミャンマー開発チーム</h2>
                        <p class="dev-team__en">Development Team in Myanmar</p>
                        <p class="dev-team__desc">A CAN SOLUTIONSでは、ミャンマーの若いIT人材を自社で育成。<br>単なる外注先ではなく、日本側と日常的に連携しながら、Webサイト制作・システム開発・保守を担うチームとして成長しています。</p>

                        <div class="dev-team__points" style="margin-top:2.2rem;">
                            <div class="dev-tp">
                                <div class="dev-tp__ic" aria-hidden="true">
                                    <img src="./assets/img/dev-team1.1.webp" alt="" loading="lazy" decoding="async" width="1366" height="1152" >
                                </div>
                                <p class="dev-tp__t">若手人材の育成</p>
                                <p class="dev-tp__d">継続的な教育とOJT<br>でスキルを向上</p>
                            </div>
                            <div class="dev-tp">
                                <div class="dev-tp__ic" aria-hidden="true">
                                    <img src="./assets/img/dev-team1.2.webp" alt="" loading="lazy" decoding="async" width="1330" height="1182" >
                                </div>
                                <p class="dev-tp__t">日本側との連携</p>
                                <p class="dev-tp__d">日々のコミュニケーション<br>で品質と納期を徹底管理</p>
                            </div>
                            <div class="dev-tp">
                                <div class="dev-tp__ic" aria-hidden="true">
                                    <img src="./assets/img/dev-team1.3.webp" alt="" loading="lazy" decoding="async" width="1223" height="864" >
                                </div>
                                <p class="dev-tp__t">継続的な技術教育</p>
                                <p class="dev-tp__d">最新技術の学習機会を提<br>供し、高い技術力を保持</p>
                            </div>
                        </div>

                    </div>
                    <div class="dev-team__media"><img src="./assets/img/dev-team.webp" alt="" loading="lazy" decoding="async" width="1024" height="768" ></div>
                </div>
            </div>
        </section>

        <!-- PORTFOLIO -->
        <section class="dev-sec">
            <div class="dev__inner">
                <div class="dev-sec__head">
                    <h2 class="dev-sec__title skip-underline">制作実績例</h2>
                    <p class="dev-work__note">＊守秘義務のため、加工して掲載しています。</p>
                </div>
                <div class="dev-work">
                    <div class="dev-wcard">
                        <div class="dev-wcard__media">
                            <img src="./assets/img/dev-team2.1.webp" alt="制作実績 1" loading="lazy" decoding="async" width="250" height="141" >
                        </div>
                        <div class="dev-wcard__body">
                            <p class="dev-wcard__row">業種：介護・福祉</p>
                            <p class="dev-wcard__row">対応内容：デザイン／WordPress構築／レスポンシブ対応<br>／運用保守</p>
                            <p class="dev-wcard__row">制作期間：約1ヶ月</p>
                        </div>
                    </div>
                    <div class="dev-wcard">
                        <div class="dev-wcard__media">
                            <img src="./assets/img/dev-team2.2.webp" alt="制作実績 2" loading="lazy" decoding="async" width="250" height="141" >
                        </div>
                        <div class="dev-wcard__body">
                            <p class="dev-wcard__row">業種：教育機関</p>
                            <p class="dev-wcard__row">対応内容：企画／デザイン／レスポンシブ対応</p>
                            <p class="dev-wcard__row">制作期間：約2ヶ月</p>
                        </div>
                    </div>
                    <div class="dev-wcard">
                        <div class="dev-wcard__media">
                            <img src="./assets/img/dev-team2.3.webp" alt="制作実績 3" loading="lazy" decoding="async" width="254" height="143" >
                        </div>
                        <div class="dev-wcard__body">
                            <p class="dev-wcard__row">業種：玩具メーカー</p>
                            <p class="dev-wcard__row">対応内容：デザイン／WordPress構築／レスポンシブ対応</p>
                            <p class="dev-wcard__row">制作期間：約2ヶ月</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div><!-- /dev -->
    <!-- ========================================================== -->
    <!-- SERVICES OVERVIEW                                            -->
    <!-- ========================================================== -->
   

    <!-- ========================================================== -->
    <!-- DESIGN SECTION (imported from case-design.php)                 -->
    <!-- デザインチーム（Graphic & Motion）                              -->
    <!-- ========================================================== -->
    <style>
        /* ── Scoped to .dsg (page-level nav/footer overrides from case-design.php omitted) ── */
        /* =========================================================
       PAGE 13 — Design / デザインチーム（Graphic & Motion）
       ========================================================= */
        .dsg {
            --dsg-ink: #004aad;
            --dsg-blue: #0a26d5;
            --dsg-blue2: #004cc7;
            --dsg-blue3: #0a66c2;
            --dsg-soft: #eaf1fb;
            --dsg-tint: #f5f8fd;
            --dsg-muted: #5b6472;
            --dsg-soft-muted: #737373;
            --dsg-rule: #8ea0bd;
            padding-top: 60px;
            /* clear fixed header */
            color: var(--dsg-ink);
            font-family: "Noto Sans JP", sans-serif;
        }

        .dsg__inner {
            max-width: var(--container-max);
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* ── breadcrumb ── */
        .dsg-bc {
            font-size: 0.75rem;
            color: #000;
            padding: 0.9rem 0 0.2rem;
            margin: 0;
        }

        .dsg-bc a {
            color: #000;
            text-decoration: none;
        }

        .dsg-bc a:hover {
            text-decoration: underline;
        }

        .dsg-bc span {
            font-weight: 700;
            color: var(--dsg-ink);
        }

        /* ── placeholder shown until the real artwork is dropped in ── */
        .dsg-ph {
            background: repeating-linear-gradient(45deg, rgba(18, 73, 158, 0.05) 0 12px, rgba(18, 73, 158, 0.09) 12px 24px);
        }

        .dsg-team__shot.dsg-i {
            aspect-ratio: 16 / 9;
        }

        /* icon slot: dashed box until the real icon image replaces the placeholder */
        .dsg-icon-ph {
            border-radius: 8px;
        }

        .dsg-icon-ph.is-empty {
            background: rgba(0, 74, 173, 0.06);
            border: 1.5px dashed rgba(0, 74, 173, 0.35);
        }

        /* ── HERO (full-bleed background image) ── */
        .dsg-hero { 
            margin: 0 auto;
            width: 86%;
            position: relative;
            background-color: #eef4fc;
            background-image: url("assets/img/design-hero2.webp");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: right center;
        }

        .dsg-bg-1 {
            position: relative;
            background-image: url("assets/img/design-hero3.webp");
            background-repeat: no-repeat;
            background-size: 700px;
            background-position: right 350px top -75px;
        }

        .dsg-bg-2 {
            position: relative;
            background-image: url("assets/img/design-hero.webp");
            background-repeat: no-repeat;
            background-size: 700px;
            background-position: right 10px;
        }

        .dsg-bg-2:after {
            content: "";
            width: 100px;
            height: 100px;

            position: absolute;
            background: url("assets/img/acan-logo-small.webp") no-repeat center;
            background-size: 45px;

            right: 405px;
            bottom: -30px;
        }

        .dsg-hero .dsg__inner {
            position: relative;
            z-index: 2;
            min-height: 500px;
            padding-top: 0.4rem;
            padding-bottom: 2rem;
            display: flex;
            flex-direction: column;
        }

        .dsg-hero__content {
            max-width: 620px;
            padding: 1rem 0 1.6rem;
        }

        .dsg-hero__eyebrow {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--dsg-ink);
            margin: 0 0 0.2rem;
        }

        .dsg-hero__title {
            margin: 0 0 0.3rem;
            font-size: clamp(2.4rem, 5.2vw, 58px);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: 0.01em;
            color: #000;
        }

        .dsg-hero__en {
            margin: 0 0 1.1rem;
            font-size: clamp(1.25rem, 2.4vw, 26px);
            font-weight: 400;
            color: var(--dsg-ink);
        }

        .dsg-hero__lead {
            margin: 0 0 0.9rem;
            font-size: clamp(1.05rem, 2.2vw, 1.3rem);
            font-weight: 500;
            line-height: 1.6;
            color: var(--dsg-ink);
        }

        .dsg-hero__desc {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.9;
            color: #001524;
            font-weight: 500;
            max-width: 36em;
        }

        /* 3 feature columns in one white panel, overlapping the bottom of the hero */
        .dsg-hcards {
            margin-top: auto;
            align-self: flex-start;
            width: 100%;
            max-width: 620px;
            background: #fff;
            border: 1px solid #cfd9e8;
            border-radius: 18px;
            box-shadow: 0 18px 42px rgba(20, 33, 58, 0.13);
            padding: 1.3rem 1rem;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
        }

        .dsg-hcard {
            padding: 0 0.9rem;
            position: relative;
        }

        .dsg-hcard+.dsg-hcard::before {
            content: "";
            position: absolute;
            left: 0;
            top: 6%;
            bottom: 6%;
            width: 1px;
            background: #c3ccdb;
        }

        .dsg-hcard__head {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.45rem;
        }

        .dsg-hcard__ic {
            flex: 0 0 auto;
            width: 30px;
            height: 30px;
            color: var(--dsg-ink);
        }

        .dsg-hcard__ic img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .dsg-hcard__title {
            margin: 0;
            font-size: 0.8rem;
            font-weight: 700;
            line-height: 1.35;
            color: var(--dsg-muted);
        }

        .dsg-hcard__desc {
            margin: 0;
            font-size: 0.68rem;
            line-height: 1.7;
            color: var(--dsg-muted);
            font-weight: 700;
        }

        /* ── SECTION shell ── */
        .dsg-sec {
            padding: 3.2rem 0;
        }

        .dsg-sec--tint {
            background: var(--dsg-tint);
        }

        .dsg-sec__head {
            text-align: center;
            margin-bottom: 2.2rem;
        }

        .dsg-sec__title {
            position: relative;
            display: inline-block;
            margin: 0;
            padding-bottom: 0.55rem;
            font-size: clamp(1.3rem, 3vw, 1.72rem);
            font-weight: 700;
            color: var(--dsg-blue);
        }

        .dsg-sec__title--ink {
            color: var(--dsg-ink);
        }

        .dsg-sec__title::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: calc(100% + 110px);
            max-width: 92vw;
            height: 3px;
            opacity: 0.3;
            background: var(--dsg-muted);
        }

        /* ── WHY (3 cards with arrows) ── */
        .dsg-why {
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            justify-content: center;
            gap:19px;
        }

        .dsg-why__item {
            position: relative;
            flex: 1 1 0;
            min-width: 0;
            max-width: 340px;
            text-align: left;
            padding: 1.3rem 1.4rem;
            border: 2px solid var(--dsg-soft);
            border-radius: 14px;
            background: #fff;
            overflow: hidden;
        }

        .dsg-why__num {
            position: absolute;
            top: 1.3rem;
            left: 1.4rem;
            z-index: 2;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 6px solid var(--dsg-ink);
            color: var(--dsg-ink);
            display: grid;
            place-items: center;
            font-family: 'Roboto Mono', monospace;
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1;
        }

        .dsg-why__title {
            margin: 0 0 0.7rem;
            padding-left: calc(38px + 1rem);
            min-height: 38px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--dsg-ink);
        }

        .dsg-why__main {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin-top: 18px;
        }

        .dsg-why__text {
            flex: 1 1 auto;
            min-width: 0;
        }

        .dsg-why__desc {
            margin: 0;
            font-size: 0.82rem;
            line-height: 1.85;
            color: var(--dsg-ink);
        }

        .dsg-why__ic {
            flex: 0 0 auto;
            width: 64px;
            height: 64px;
            color: var(--dsg-ink);
        }

        .dsg-why__ic img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .dsg-why__arrow {
            flex: 0 0 auto;
            width: 44px;
            height: auto;
            align-self: center;
            object-fit: contain;
            margin: 0 -12px;
            z-index: 100;
        }

        @media (max-width: 1000px) {
            .dsg-why {
                flex-direction: column;
                align-items: center;
                gap: 0.6rem;
            }

            .dsg-why__item {
                flex: 0 0 auto;
                max-width: 440px;
                width: 100%;
            }

            .dsg-why__arrow {
                width: 34px;
                transform: rotate(90deg);
            }
        }

        /* ── SERVICE CONTENT (4 cards) ── */
        .dsg-serv {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.2rem;
        }

        @media (min-width: 600px) {
            .dsg-serv {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1000px) {
            .dsg-serv {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .dsg-scard {
            background: #fff;
            border: 1px solid #737373;
            border-radius: 14px;
            padding: 1.2rem 1.1rem 1.4rem;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 20px rgba(20, 33, 58, 0.05);
        }

        .dsg-scard__head {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 0.9rem;
        }

        .dsg-scard__ic {
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            color: var(--dsg-ink);
        }

        .dsg-scard__ic img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .dsg-scard__title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dsg-ink);
        }

        .dsg-scard__media {
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0.9rem;
            aspect-ratio: 4 / 3;
        }

        .dsg-scard__media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .dsg-scard__list {
            margin: 0;
            padding: 0;
            list-style: none;
            flex: 1;
        }

        .dsg-scard__list li {
            position: relative;
            padding-left: 0.85rem;
            margin-bottom: 0.4rem;
            font-size: 0.74rem;
            line-height: 1.75;
            color: var(--dsg-muted);
            font-weight: 700;
        }

        .dsg-scard__list li::before {
            content: "・";
            position: absolute;
            left: 0;
            top: 0;
        }

        /* ── CAPACITY / 制作体制と運用力 (6 stats) ── */
        .dsg-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem 1rem;
            text-align: center;
        }

        @media (min-width: 640px) {
            .dsg-stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1000px) {
            .dsg-stats {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .dsg-stat__ic {
            display: block;
            width: 64px;
            height: 64px;
            margin: 0 auto 0.7rem;
            color: var(--dsg-ink);
        }

        .dsg-stat__ic img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .dsg-stat__label {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            line-height: 1.45;
            color: var(--dsg-muted);
        }

        .dsg-stat__n {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dsg-blue3);
        }

        /* ── 制作イメージ (3 cards) ── */
        .dsg-work {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.4rem;
        }

        @media (min-width: 760px) {
            .dsg-work {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .dsg-wcard {
            background: #fff;
            border: 1px solid var(--dsg-soft-muted);
            border-radius: 14px;
            padding: 1.1rem 1.3rem 1.3rem;
            display: flex;
            flex-direction: column;
        }

        .dsg-wcard__title {
            margin: 0 0 0.9rem;
            text-align: center;
            font-size: 1rem;
            font-weight: 700;
            color: var(--dsg-ink);
        }

        .dsg-wcard__media {
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0.9rem;
            aspect-ratio: 3 / 2;
        }

        .dsg-wcard__media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .dsg-wcard__desc {
            margin: 0;
            font-size: 1rem;
            line-height: 1.85;
            color: #1f2937;
            font-weight: 500;
        }

        /* ── TEAM blocks (画像制作チーム / 動画制作チーム) ── */
        .dsg-team__grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            align-items: center;
        }

        @media (min-width: 900px) {
            .dsg-team__grid {
                grid-template-columns: 1fr 1fr;
            }

            .dsg-team__grid.dsg-team__i {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .dsg-team__jp {
            margin: 0 0 0.25rem;
            font-size: clamp(1.5rem, 3.5vw, 2.05rem);
            font-weight: 900;
            color: var(--dsg-blue2);
        }

        .dsg-team__en {
            font-family: "Anonymous Pro", monospace;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dsg-blue2);
            margin: 0 0 .8rem;
        }

        .dsg-team__desc {
            margin: 0 0 1.8rem;
            font-size: 0.85rem;
            line-height: 1.95;
            color: var(--dsg-ink);
        }

        .dsg-team__media {
            display: grid;
            gap: 1rem;
        }

        .dsg-team__media--pair {
            grid-template-columns: repeat(2, 1fr);
        }

        .dsg-team__shot {
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            box-shadow: 0 18px 36px rgba(20, 33, 58, 0.14);
        }

        .dsg-team__shot img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dsg-team__points {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        @media (min-width: 520px) {
            .dsg-team__points {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .dsg-tp__card {
            display: flex;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .dsg-tp__ic {
            display: block;
            width: 60px;
            height: 60px;
            margin-bottom: 0.6rem;
            color: var(--dsg-ink);
        }

        .dsg-tp__ic img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .dsg-tp__t {
            margin: 0 0 0.3rem;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--dsg-ink);
        }

        .dsg-tp__d {
            margin: 0;
            font-size: 0.74rem;
            line-height: 1.7;
            color: var(--dsg-muted);
        }

        @media (min-width: 641px) and (max-width: 1023px) {
          /* Tablets: same treatment as the BPO hero (.dev-hero) — the photo
             covers the whole hero and a white fade from the left keeps the
             copy readable. The two offset collage layers are dropped. */
          .dsg-hero {
            background-image:
              linear-gradient(90deg, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.82) 55%, rgba(255, 255, 255, 0.2) 100%),
              url("assets/img/design-hero.webp"),
              url("assets/img/design-hero2.webp");
            background-size: cover, cover, cover;
            background-position: center, center right, center;
          }
          .dsg-bg-1,
          .dsg-bg-2 { background-image: none; }
          .dsg-bg-2:after { display: none; }
        }

        @media (max-width: 640px) {
            .dsg-hero {
                background-image:
                    linear-gradient(180deg, rgba(255, 255, 255, 0.93) 0%, rgba(255, 255, 255, 0.82) 45%, rgba(255, 255, 255, 0.64) 100%),
                    url("assets/img/design-hero.webp");
                background-position: center, center right;
            }

            /* .dsg-bg-1 / .dsg-bg-2 are nested wrapper divs that each carry
               their own fixed-offset 700px background photo. The rule above
               only fades .dsg-hero's own background, so on mobile these two
               un-faded photos were still painting on top of it, burying the
               text. Drop them here so only .dsg-hero's faded photo shows. */
            .dsg-bg-1,
            .dsg-bg-2 {
                background-image: none;
            }

            .dsg-bg-2::after {
                display: none;
            }

            .dsg-hero .dsg__inner {
                min-height: 0;
            }

            .dsg-hero__content {
                max-width: 100%;
            }

            /* the hero copy carries the layout's hard line breaks; drop them
               on narrow screens so the paragraph reflows naturally */
            .dsg-hero__desc br {
                display: none;
            }

            .dsg-hcards {
                grid-template-columns: 1fr;
                gap: 1.2rem;
                max-width: 100%;
            }

            .dsg-hcard+.dsg-hcard::before {
                left: 12%;
                right: 12%;
                top: -0.6rem;
                bottom: auto;
                width: auto;
                height: 1px;
            }

            .dsg-team__media--pair {
                grid-template-columns: 1fr;
            }

            .dsg-tp {
                text-align: center;
            }

            .dsg-tp__ic {
                margin-left: auto;
                margin-right: auto;
            }
        }

        .dsg-dl-banner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.9rem;
            margin-top: 1.5rem;
            padding: 1.1rem 1.5rem;
            background: #f5f8fd;
            flex-wrap: wrap;
            text-align: center;
        }

        .dsg-dl-banner__text {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
            color: #1a1a1a;
        }

        .dsg-dl-banner__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.6rem;
            background: #f5a623;
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: underline;
            border-radius: 999px;
            white-space: nowrap;
            transition: background var(--transition, 0.2s);
        }

        .dsg-dl-banner__btn:hover {
            background: #e0951a;
        }

        @media (max-width: 640px) {
            .dsg-dl-banner {
                padding: 1rem 1.1rem;
            }

            .dsg-dl-banner__text {
                font-size: 0.95rem;
            }
        }

    </style>

    <div class="dsg" id="design-team">
        <!-- HERO -->
        <section class="dsg-hero">
            <div class="dsg-bg-1">
                <div class="dsg-bg-2">
                    <div class="dsg__inner">
                        <!-- <p class="dsg-bc">
                            <a href="/">HOME</a> ＞ <a href="/#services">サービス</a> ＞ <span>Design（デザインチーム）</span>
                        </p> -->
                             <p class="dev-bc"><a href="/" style="color: #000;">HOME</a> <span style="color: #000;"> &nbsp;&nbsp;＞</span> <a href="/#services" style="color: #000;">サービス</a> <span style="color: #000;"> &nbsp;&nbsp;＞</span> <span style="font-weight: bolder;">Design</span></p>

                        <div class="dsg-hero__content">
                            <p class="dsg-hero__eyebrow">Design</p>
                            <h1 class="dsg-hero__title">デザインチーム</h1>
                            <p class="dsg-hero__en">Graphic &amp; Motion</p>
                            <p class="dsg-hero__lead">アパレルに特化した高難度の画像・動画編集を、<br>24時間365日体制で。</p>
                            <p class="dsg-hero__desc">
                                A CAN SOLUTIONSのデザインチームは、ミャンマー拠点の専任デザイナーと<br>日本側の管理体制のもと、シースルー素材の合成や影の微調整、モデル着せ替<br>え、動画制作までを高品質・短納期でご提供します。
                            </p>
                        </div>

                        <!-- 3 feature columns in one white panel -->
                        <div class="dsg-hcards">
                            <div class="dsg-hcard">
                                <div class="dsg-hcard__head">
                                    <span class="dsg-hcard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-hero1.webp" alt="" loading="lazy" decoding="async" width="57" height="74" /></span>
                                    <h3 class="dsg-hcard__title">高難度画像編集</h3>
                                </div>
                                <p class="dsg-hcard__desc">シースルー素材や影調整など<br>高難易度な編集に対応します。</p>
                            </div>
                            <div class="dsg-hcard">
                                <div class="dsg-hcard__head">
                                    <span class="dsg-hcard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-hero2.webp" alt="" loading="lazy" decoding="async" width="75" height="74" /></span>
                                    <h3 class="dsg-hcard__title">24時間365日対応</h3>
                                </div>
                                <p class="dsg-hcard__desc">ミャンマー拠点で<br>24時間365日体制を実現。</p>
                            </div>
                            <div class="dsg-hcard">
                                <div class="dsg-hcard__head">
                                    <span class="dsg-hcard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-hero3.webp" alt="" loading="lazy" decoding="async" width="75" height="73" /></span>
                                    <h3 class="dsg-hcard__title">AIによる品質安定</h3>
                                </div>
                                <p class="dsg-hcard__desc">編集・チェックプロセスに<br>AIを活用し品質を安定化。</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </section>

        <!-- WHY -->
        <section class="dsg-sec">
            <div class="dsg__inner">
                <div class="dsg-sec__head">
                    <h2 class="dsg-sec__title dsg-sec__title--ink">なぜA CAN SOLUTIONSのデザインチームなのか</h2>
                </div>
                <div class="dsg-why">
                    <div class="dsg-why__item">
                        <span class="dsg-why__num">1</span>
                        <h3 class="dsg-why__title">アパレル業界に特化</h3>
                        <div class="dsg-why__main">
                            <div class="dsg-why__text">
                                <p class="dsg-why__desc">アパレル商品の特性を理解し、シースルー素材やアクセサリー等の質感も高い精度で編集します。</p>
                            </div>
                            <span class="dsg-why__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-why1.webp" alt="" loading="lazy" decoding="async" width="651" height="800" /></span>
                        </div>
                    </div>
                    <img class="dsg-why__arrow" src="assets/img/dev-section-arrow.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="47" height="26" />
                    <div class="dsg-why__item">
                        <span class="dsg-why__num">2</span>
                        <h3 class="dsg-why__title">量産と短納期に対応</h3>
                        <div class="dsg-why__main">
                            <div class="dsg-why__text">
                                <p class="dsg-why__desc">金曜データアップ、翌週月曜日納品など大量データ・短納期案件でも対応します。</p>
                            </div>
                            <span class="dsg-why__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-why2.webp" alt="" loading="lazy" decoding="async" width="800" height="781" /></span>
                        </div>
                    </div>
                    <img class="dsg-why__arrow" src="assets/img/dev-section-arrow.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="47" height="26" />
                    <div class="dsg-why__item">
                        <span class="dsg-why__num">3</span>
                        <h3 class="dsg-why__title">AIと人のチェックで品質を安定化</h3>
                        <div class="dsg-why__main">
                            <div class="dsg-why__text">
                                <p class="dsg-why__desc">AIによる一次チェックと、人の目視チェックを組み合わせ、品質を安定化させます。</p>
                            </div>
                            <span class="dsg-why__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-why3.webp" alt="" loading="lazy" decoding="async" width="173" height="173" /></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICE CONTENT -->
        <section class="dsg-sec">
            <div class="dsg__inner">
                <div class="dsg-sec__head">
                    <h2 class="dsg-sec__title">サービス内容</h2>
                </div>
                <div class="dsg-serv">
                    <div class="dsg-scard">
                        <div class="dsg-scard__head">
                            <span class="dsg-scard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-service1.webp" alt="" loading="lazy" decoding="async" width="800" height="710" /></span>
                            <h3 class="dsg-scard__title">高難度画像編集</h3>
                        </div>
                        <div class="dsg-scard__media">
                            <img src="assets/img/design-service1.webp" alt="シースルー素材の合成やモデル着せ替えなどの高難度画像編集" loading="lazy" decoding="async" width="546" height="800" />
                        </div>
                        <ul class="dsg-scard__list">
                            <li>シースルー素材の合成</li>
                            <li>微妙な影調整</li>
                            <li>モデル着せ替え</li>
                            <li>モデルの修正などの、高品質画像加工</li>
                        </ul>
                    </div>
                    <div class="dsg-scard">
                        <div class="dsg-scard__head">
                            <span class="dsg-scard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-service2.webp" alt="" loading="lazy" decoding="async" width="800" height="523" /></span>
                            <h3 class="dsg-scard__title">画像編集、レタッチ</h3>
                        </div>
                        <div class="dsg-scard__media">
                            <img src="assets/img/design-service2.webp" alt="大量の商品画像編集・レタッチ" loading="lazy" decoding="async" width="1536" height="1024" />
                        </div>
                        <ul class="dsg-scard__list">
                            <li>金曜データUP→翌月曜納品</li>
                            <li>1,000枚以上の画像編集</li>
                            <li>24時間、365日対応で量産体制を実現</li>
                        </ul>
                    </div>
                    <div class="dsg-scard">
                        <div class="dsg-scard__head">
                            <span class="dsg-scard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-service3.webp" alt="" loading="lazy" decoding="async" width="800" height="741" /></span>
                            <h3 class="dsg-scard__title">動画編集・短尺量産</h3>
                        </div>
                        <div class="dsg-scard__media">
                            <img src="assets/img/design-service3.webp" alt="短尺ファッション動画の編集・量産" loading="lazy" decoding="async" width="371" height="191" />
                        </div>
                        <ul class="dsg-scard__list">
                            <li>高級アパレルブランド向け、実績5年以上</li>
                            <li>5分素材から15〜20秒へ編集</li>
                            <li>60本/日制作</li>
                        </ul>
                    </div>
                    <div class="dsg-scard">
                        <div class="dsg-scard__head">
                            <span class="dsg-scard__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-service4.webp" alt="" loading="lazy" decoding="async" width="763" height="800" /></span>
                            <h3 class="dsg-scard__title">仕様作りから伴走</h3>
                        </div>
                        <div class="dsg-scard__media">
                            <img src="assets/img/design-service4.webp" alt="お客様と仕様を整理しながら伴走" loading="lazy" decoding="async" width="1536" height="1024" />
                        </div>
                        <ul class="dsg-scard__list">
                            <li>「良い感じ」に仕上げてからスタート可能</li>
                            <li>お客様と随時仕様を整理</li>
                            <li>継続改善で品質を向上</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- CAPACITY -->
        <section class="dsg-sec">
            <div class="dsg__inner">
                <div class="dsg-sec__head">
                    <h2 class="dsg-sec__title">制作体制と運用力</h2>
                </div>
                <div class="dsg-stats">
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat1.webp" alt="" loading="lazy" decoding="async" width="800" height="800" /></span>
                        <p class="dsg-stat__label"><span class="dsg-stat__n">24</span>時間<span class="dsg-stat__n">365</span>日<br>体制で対応</p>
                    </div>
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat2.webp" alt="" loading="lazy" decoding="async" width="800" height="800" /></span>
                        <p class="dsg-stat__label"><span class="dsg-stat__n">1,000</span>枚以上<br>／週末対応</p>
                    </div>
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat3.webp" alt="" loading="lazy" decoding="async" width="621" height="800" /></span>
                        <p class="dsg-stat__label"><span class="dsg-stat__n">5</span>年以上の<br>動画制作実績</p>
                    </div>
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat4.webp" alt="" loading="lazy" decoding="async" width="779" height="800" /></span>
                        <p class="dsg-stat__label"><span class="dsg-stat__n">50</span>本/日の<br>短尺動画制作</p>
                    </div>
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat5.webp" alt="" loading="lazy" decoding="async" width="788" height="800" /></span>
                        <p class="dsg-stat__label">夕方入稿→<br>翌朝納品対応</p>
                    </div>
                    <div class="dsg-stat">
                        <span class="dsg-stat__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-stat6.webp" alt="" loading="lazy" decoding="async" width="173" height="173" /></span>
                        <p class="dsg-stat__label">AI活用による<br>編集・チェック</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- WORK IMAGES -->
        <section class="dsg-sec">
            <div class="dsg__inner">
                <div class="dsg-sec__head">
                    <h2 class="dsg-sec__title">制作イメージ</h2>
                </div>
                <div class="dsg-work">
                    <div class="dsg-wcard">
                        <h3 class="dsg-wcard__title">アパレル画像編集・レタッチ</h3>
                        <div class="dsg-wcard__media">
                            <img src="assets/img/design-work1.webp" alt="アパレル画像編集・レタッチの制作イメージ" 
                                style="
                                    object-fit: cover;
                                    object-position: center -40px;
                                " loading="lazy" decoding="async" width="800" height="600" />
                        </div>
                        <p class="dsg-wcard__desc">シースルー素材の合成・影調整・レタッチでラグジュアリーな質感を表現。</p>
                    </div>
                    <div class="dsg-wcard">
                        <h3 class="dsg-wcard__title">商品・モデル合成</h3>
                        <div class="dsg-wcard__media">
                            <img src="assets/img/design-work2.webp" alt="商品とモデルの合成の制作イメージ" loading="lazy" decoding="async" width="800" height="450" />
                        </div>
                        <p class="dsg-wcard__desc">商品とモデルの自然な合成で、統一感のあるビジュアル制作</p>
                    </div>
                    <div class="dsg-wcard">
                        <h3 class="dsg-wcard__title">短尺ファッション動画</h3>
                        <div class="dsg-wcard__media">
                            <img src="assets/img/design-work3.webp" alt="短尺ファッション動画の制作イメージ" 
                                style="
                                    margin: 0 auto;
                                    width: 80%;
                                " loading="lazy" decoding="async" width="800" height="450" />
                        </div>
                        <p class="dsg-wcard__desc">15〜20秒のショート動画を大量制作。SNS・広告・ECで高い訴求力を発揮</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- IMAGE PRODUCTION TEAM -->
        <section class="dsg-sec dsg-sec--tint">
            <div class="dsg__inner">
                <div class="dsg-team__grid dsg-team__i">
                    <div class="dsg-team__text">
                        <h2 class="dsg-team__jp">画像制作チーム</h2>
                        <p class="dsg-team__en">Image Production Team in Myanmar</p>
                        <p class="dsg-team__desc">A CAN SOLUTIONSでは、ミャンマーに自社の画像制作チームを構え、アパレル向けの画像編集・レタッチ・モデル合成・商品画像加工などを担当しています。日本側と日常的に連携しながら、確かなスキルの向上、業務の規律、そして品質意識を持ち、継続的に成長し続けています。</p>

                        <div class="dsg-team__points">
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-image1.webp" alt="" loading="lazy" decoding="async" width="142" height="101" /></span>
                                <p class="dsg-tp__t">高度な画像編集</p>
                                <p class="dsg-tp__d">レタッチや合成、色調整など幅広い画像制作に対応</p>
                            </div>
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-image2.webp" alt="" loading="lazy" decoding="async" width="141" height="121" /></span>
                                <p class="dsg-tp__t">日本側との連携</p>
                                <p class="dsg-tp__d">日々のコミュニケーションで品質と納期を管理</p>
                            </div>
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-image3.webp" alt="" loading="lazy" decoding="async" width="142" height="121" /></span>
                                <p class="dsg-tp__t">継続的な技術教育</p>
                                <p class="dsg-tp__d">最新の編集手法やAI活用を学び、成長を支援</p>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="dsg-team__media dsg-team__media--pair">
                        <div class="dsg-team__shot dsg-ph"><img src="assets/img/design-team-image1.webp" alt="ミャンマーの画像制作チーム" loading="lazy" decoding="async" width="800" height="450" ></div>
                        <div class="dsg-team__shot dsg-ph"><img src="assets/img/design-team-image2.webp" alt="ミャンマーの画像制作チーム" loading="lazy" decoding="async" width="800" height="450" ></div>
                    </div> -->

                    <div class="dsg-team__shot dsg-ph dsg-i"><img src="assets/img/design-team-image1.webp" alt="ミャンマーの画像制作チーム" loading="lazy" decoding="async" width="800" height="450" ></div>
                    <div class="dsg-team__shot dsg-ph dsg-i"><img src="assets/img/design-team-image2.webp" alt="ミャンマーの画像制作チーム" loading="lazy" decoding="async" width="800" height="450" ></div>
                </div>
            </div>
        </section>

        <!-- VIDEO PRODUCTION TEAM -->
        <section class="dsg-sec dsg-sec--tint">
            <div class="dsg__inner">
                <div class="dsg-team__grid">
                    <div class="dsg-team__text">
                        <h2 class="dsg-team__jp">動画制作チーム</h2>
                        <p class="dsg-team__en">Video Production Team in Myanmar</p>
                        <p class="dsg-team__desc">A CAN SOLUTIONSは、ミャンマーに動画制作チームを構築・運用しています。日本側のマネジメントのもと、SNS向けの短尺動画編集やコンテンツ制作のサポートを行い、スピードと品質を両立した安定的な制作体制を実現しています。日本とミャンマーの協働を活かし、継続的に価値ある映像コンテンツをお届けします。</p>

                        <div class="dsg-team__points">
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-video1.webp" alt="" loading="lazy" decoding="async" width="800" height="741" /></span>
                                <p class="dsg-tp__d">SNS・広告向けの<br>15〜20秒動画を<br>効率よく制作。</p>
                            </div>
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-video2.webp" alt="" loading="lazy" decoding="async" width="141" height="121" /></span>
                                <p class="dsg-tp__d">企画意図や品質基準を<br>共有し、安定した<br>制作体制を構築。</p>
                            </div>
                            <div class="dsg-tp dsg-tp__card">
                                <span class="dsg-tp__ic dsg-icon-ph" aria-hidden="true"><img src="assets/img/design-icon-team-video3.webp" alt="" loading="lazy" decoding="async" width="800" height="800" /></span>
                                <p class="dsg-tp__d">日々の制作を通じて、<br>編集品質とスピードを<br>向上。</p>
                            </div>
                        </div>
                    </div>

                    <div class="dsg-team__media">
                        <div class="dsg-team__shot dsg-ph" style="aspect-ratio:16/10"><img src="assets/img/design-team-video1.webp" alt="ミャンマーの動画制作チーム" loading="lazy" decoding="async" width="1600" height="1198" ></div>
                    </div>
                     
                </div>
                <div class="dsg-dl-banner">
                    <p class="dsg-dl-banner__text">ミャンマーデザインチームの資料はこちら→</p>
                    <a href="assets/pdf/デザインチーム営業資料.pdf" target="_blank" rel="noopener" class="dsg-dl-banner__btn">ダウンロード</a>
                </div>
            </div>


        </section>

    </div><!-- /dsg -->

    <script>
        // Photos and icons for this page are still being prepared: if a placeholder image
        // is missing, hide the <img loading="lazy" decoding="async" > so the placeholder fill shows instead of a broken icon.
        document.querySelectorAll('.dsg-ph img, .dsg-icon-ph img').forEach(function (img) {
            function hide() {
                img.style.display = 'none';
                if (img.parentNode.classList.contains('dsg-icon-ph')) img.parentNode.classList.add('is-empty');
            }
            img.addEventListener('error', hide);
            if (img.complete && img.naturalWidth === 0) hide();
        });
    </script>





    <!-- ========================================================== -->
    <!-- BPOHOME.PHP SECTION (imported from bpohome.php)               -->
    <!-- BPOサービス                                                   -->
    <!-- ========================================================== -->
    <div class="bpo-page" id="bpo-services">

        <!-- ── HERO SECTION ── -->
        <section class="bpo-hero">
            <div class="bpo__inner">
                <p class="bpo-bc">
                    <a href="/">HOME</a> <span class="bpo-bc__sep">／</span>
                    <a href="/services">サービス</a> <span class="bpo-bc__sep">／</span>
                    <span class="bpo-bc__current">BPOサービス</span>
                </p>

                <div class="bpo-hero__content">
                    <p class="bpo-hero__eyebrow">BPO</p>
                    <h1 class="bpo-hero__title">BPOサービス</h1>
                    <p class="bpo-hero__subtitle">Business Process Outsourcing</p>
                    <p class="bpo-hero__lead">
                        OCR+AIで処理されたデータの<br>確認・修正に特化したBPOサービス。
                    </p>
                    <p class="bpo-hero__desc">
                        高品質なデータ処理を、より早く、より柔軟に。<br>
                        日本語ブリッジと24時間365日の体制で、安心の運用を実現します。
                    </p>
                </div>

                <!-- 4 Hero Feature Items -->
                <div class="bpo-hero-cards">
                    <div class="bpo-hero-card">
                        <div class="bpo-hero-card__ic">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M24 44H11a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h17l9 9v9" />
                                <path d="M28 4v9h9" />
                                <path d="M15 18h13M15 24h10M15 30h6" />
                                <circle cx="33" cy="33" r="7.5" />
                                <path d="M38.5 38.5 45 45" stroke-width="3.4" />
                            </svg>
                        </div>
                        <p class="bpo-hero-card__title">OCR+AI</p>
                        <p class="bpo-hero-card__sub">確認・修正に特化</p>
                    </div>

                    <div class="bpo-hero-card">
                        <div class="bpo-hero-card__ic">
                            <svg viewBox="0 0 48 48" fill="currentColor" aria-hidden="true">
                                <circle cx="24" cy="13" r="6.5" />
                                <circle cx="10.5" cy="17" r="5" />
                                <circle cx="37.5" cy="17" r="5" />
                                <path d="M13 40v-4.5a11 11 0 0 1 22 0V40z" />
                                <path d="M1.5 38v-3a8 8 0 0 1 11.3-7.3A13.5 13.5 0 0 0 10 36v2z" />
                                <path d="M46.5 38v-3a8 8 0 0 0-11.3-7.3A13.5 13.5 0 0 1 38 36v2z" />
                            </svg>
                        </div>
                        <p class="bpo-hero-card__title">日本語ブリッジ</p>
                        <p class="bpo-hero-card__sub">指示を正確に展開</p>
                    </div>

                    <div class="bpo-hero-card">
                        <div class="bpo-hero-card__ic">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="24" cy="24" r="19.5" />
                                <path d="M24 12.5V24l7.5 6" />
                            </svg>
                        </div>
                        <p class="bpo-hero-card__title">24時間365日</p>
                        <p class="bpo-hero-card__sub">土日も対応可能</p>
                    </div>

                    <div class="bpo-hero-card bpo-hero-card--highlight">
                        <div class="bpo-hero-card__ic">
                            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="9" width="40" height="30" rx="7" />
                                <path d="M20 17.5 31.5 24 20 30.5z" fill="currentColor" stroke-width="1.5" />
                            </svg>
                        </div>
                        <p class="bpo-hero-card__title">動画で学んで</p>
                        <p class="bpo-hero-card__sub">すぐにスタート</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 1: なぜ A CAN SOLUTIONSのBPOなのか ── -->
        <section class="bpo-sec bpo-sec--why">
            <div class="bpo__inner">
                <div class="bpo-sec__head">
                    <h2 class="bpo-sec__title">なぜ A CAN SOLUTIONSのBPOなのか</h2>
                </div>

                <div class="bpo-why-grid">
                    <!-- Card 1 -->
                    <div class="bpo-why-card">
                        <span class="bpo-why-card__badge">01</span>
                        <svg class="bpo-why-card__icon" viewBox="0 0 62 54" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="4" width="54" height="36" rx="2.5" />
                            <path d="M25 13.5 L39 22 L25 30.5 Z" fill="currentColor" stroke-width="2" />
                            <path d="M31 40 v8 M20 50 h22" />
                        </svg>
                        <svg class="bpo-why-card__deco" viewBox="0 0 46 50" fill="currentColor" aria-hidden="true">
                            <circle cx="23" cy="14" r="10" />
                            <path d="M3 50 v-8 c0-9 7-15 16-15 h8 c9 0 16 6 16 15 v8 z" />
                            <path d="M23 28 l-3 4 3 12 3-12 z" fill="#ffffff" opacity="0.85" />
                        </svg>
                        <h3 class="bpo-why-card__title">マニュアル不要で開始</h3>
                        <p class="bpo-why-card__desc">動画共有で業務を理解し、スムーズに立ち上げ</p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bpo-why-card">
                        <span class="bpo-why-card__badge">02</span>
                        <svg class="bpo-why-card__icon" viewBox="0 0 62 54" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 5 h26 a5 5 0 0 1 5 5 v14 a5 5 0 0 1 -5 5 H19 l-8 7 v-7 H8 a5 5 0 0 1 -5 -5 V10 a5 5 0 0 1 5 -5 z" />
                            <path d="M11 14 h20 M11 21 h13" />
                            <path d="M44 16 h9 a5 5 0 0 1 5 5 v14 a5 5 0 0 1 -5 5 h-2 v7 l-8 -7 H30 a5 5 0 0 1 -5 -5 v-2" />
                        </svg>
                        <svg class="bpo-why-card__deco" viewBox="0 0 46 50" fill="currentColor" aria-hidden="true">
                            <circle cx="23" cy="14" r="10" />
                            <path d="M3 50 v-8 c0-9 7-15 16-15 h8 c9 0 16 6 16 15 v8 z" />
                            <path d="M23 28 l-3 4 3 12 3-12 z" fill="#ffffff" opacity="0.85" />
                        </svg>
                        <h3 class="bpo-why-card__title">日本語堪能なブリッジ</h3>
                        <p class="bpo-why-card__desc">日本語での指示を正確に理解し現場へ展開</p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bpo-why-card">
                        <span class="bpo-why-card__badge">03</span>
                        <svg class="bpo-why-card__icon" viewBox="0 0 62 54" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M13 3 h22 l10 10 v12 M45 44 v5 a2 2 0 0 1 -2 2 H13 a2 2 0 0 1 -2 -2 V5 a2 2 0 0 1 2 -2" />
                            <path d="M35 3 v10 h10" />
                            <path d="M17 19 h18 M17 27 h14 M17 35 h9" />
                            <circle cx="45" cy="37" r="10" fill="#ffffff" />
                            <path d="M40.5 37 l3.2 3.2 6 -6.4" />
                        </svg>
                        <svg class="bpo-why-card__deco" viewBox="0 0 46 50" fill="currentColor" aria-hidden="true">
                            <path d="M20 3 h6 l1.2 5.6 a16 16 0 0 1 4.6 1.9 l4.8 -3.1 4.2 4.2 -3.1 4.8 a16 16 0 0 1 1.9 4.6 L45 22 v6 l-5.6 1.2 a16 16 0 0 1 -1.9 4.6 l3.1 4.8 -4.2 4.2 -4.8 -3.1 a16 16 0 0 1 -4.6 1.9 L26 47 h-6 l-1.2 -5.6 a16 16 0 0 1 -4.6 -1.9 l-4.8 3.1 -4.2 -4.2 3.1 -4.8 a16 16 0 0 1 -1.9 -4.6 L1 28 v-6 l5.6 -1.2 a16 16 0 0 1 1.9 -4.6 L5.4 11.4 9.6 7.2 l4.8 3.1 a16 16 0 0 1 4.6 -1.9 z M23 17 a8 8 0 1 0 0 16 a8 8 0 1 0 0 -16 z" fill-rule="evenodd" />
                        </svg>
                        <h3 class="bpo-why-card__title">OCR＋AI後工程に特化</h3>
                        <p class="bpo-why-card__desc">確認・修正に集中し、入力品質を安定化</p>
                    </div>

                    <!-- Card 4 -->
                    <div class="bpo-why-card">
                        <span class="bpo-why-card__badge">04</span>
                        <svg class="bpo-why-card__icon" viewBox="0 0 62 54" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="31" cy="27" r="23" />
                            <path d="M31 13 v14 l9 7" />
                        </svg>
                        <svg class="bpo-why-card__deco" viewBox="0 0 46 50" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                            <circle cx="23" cy="25" r="20" />
                            <ellipse cx="23" cy="25" rx="8.5" ry="20" />
                            <path d="M3 25 h40 M6 15 h34 M6 35 h34" />
                        </svg>
                        <h3 class="bpo-why-card__title">24時間365日対応</h3>
                        <p class="bpo-why-card__desc">お客様の業務時間に合わせて柔軟に対応</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 2: 主な業務 ── -->
        <section class="bpo-sec bpo-sec--tasks">
            <div class="bpo__inner">
                <div class="bpo-sec__head">
                    <h2 class="bpo-sec__title bpo-sec__title--light">主な業務</h2>
                </div>

                <div class="bpo-tasks-grid">
                    <!-- Task 1 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 28 30 5l25 23" />
                                <path d="M11 22.5V52h38V22.5" />
                                <path d="M41 13.5V6h6.5v13.5" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">不動産データチェック</h3>
                            <span class="bpo-task-card__badge">200件/日以上対応</span>
                            <p class="bpo-task-card__desc">OCR結果確認・物件情報のチェック</p>
                        </div>
                    </div>

                    <!-- Task 2 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="14" y="12" width="32" height="32" rx="6" transform="rotate(45 30 28)" stroke="currentColor" stroke-width="2.8" />
                                <path d="M19 28.5 27 36.5 43 17" stroke="#0d4a9c" stroke-width="6" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">ポイント不正チェック</h3>
                            <span class="bpo-task-card__badge">2,000件/日以上対応</span>
                            <p class="bpo-task-card__desc">不正判定補助・データチェック</p>
                        </div>
                    </div>

                    <!-- Task 3 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M28 5h4v6" />
                                <path d="M22 17v-6h16v6" />
                                <path d="M15 27v-10h30v10" />
                                <path d="M7 27h46l-6 13H13z" />
                                <path d="M30 17v23" />
                                <circle cx="21" cy="22" r="1" fill="currentColor" />
                                <circle cx="39" cy="22" r="1" fill="currentColor" />
                                <path d="M4 46c2.7 0 2.7-2 5.3-2s2.7 2 5.4 2 2.6-2 5.3-2 2.7 2 5.3 2 2.7-2 5.4-2 2.6 2 5.3 2 2.7-2 5.3-2 2.7 2 5.4 2 2.6-2 5.3-2" />
                                <path d="M4 52c2.7 0 2.7-2 5.3-2s2.7 2 5.4 2 2.6-2 5.3-2 2.7 2 5.3 2 2.7-2 5.4-2 2.6 2 5.3 2 2.7-2 5.3-2 2.7 2 5.4 2 2.6-2 5.3-2" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">寄港情報システム入力</h3>
                            <span class="bpo-task-card__badge">5件/日以上</span>
                            <p class="bpo-task-card__desc">船舶情報のデータ入力・登録</p>
                        </div>
                    </div>

                    <!-- Task 4 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="11" width="52" height="34" rx="3" />
                                <path d="M5 13 30 32 55 13" />
                                <path d="M5 43 23 27M55 43 37 27" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">メール添付ファイル入力</h3>
                            <span class="bpo-task-card__badge">5件/日以上</span>
                            <p class="bpo-task-card__desc">添付メールの内容を転記・入力</p>
                        </div>
                    </div>

                    <!-- Task 5 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h7.5l6.5 32h32l5-22H13" />
                                <path d="M17 38l-2.5 6H50" />
                                <circle cx="21" cy="49.5" r="3.2" />
                                <circle cx="44" cy="49.5" r="3.2" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">ECサイト商品登録</h3>
                            <span class="bpo-task-card__badge">100件/日</span>
                            <p class="bpo-task-card__desc">商品説明・サイズ・カテゴリ入力</p>
                        </div>
                    </div>

                    <!-- Task 6 -->
                    <div class="bpo-task-card">
                        <div class="bpo-task-card__ic">
                            <svg viewBox="0 0 60 56" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 16V7a2 2 0 0 1 2-2h9M41 5h9a2 2 0 0 1 2 2v9M52 40v9a2 2 0 0 1-2 2h-9M19 51h-9a2 2 0 0 1-2-2v-9" />
                                <circle cx="30" cy="20" r="7" fill="currentColor" stroke="none" />
                                <path d="M17 43v-2a13 13 0 0 1 26 0v2z" fill="currentColor" stroke="none" />
                            </svg>
                        </div>
                        <div class="bpo-task-card__content">
                            <h3 class="bpo-task-card__title">人物アノテーション</h3>
                            <span class="bpo-task-card__badge">8,000件/日以上</span>
                            <p class="bpo-task-card__desc">販売店向けの画像タグ付け</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 3: 運用フロー ── -->
        <section class="bpo-sec">
            <div class="bpo__inner">
                <div class="bpo-sec__head">
                    <h2 class="bpo-sec__title">運用フロー</h2>
                </div>

                <div class="bpo-flow-wrap">
                    <!-- Flow Step 1 -->
                    <div class="bpo-flow-card">
                        <span class="bpo-flow-card__badge">01</span>
                        <div class="bpo-flow-card__ic">
                            <img src="assets/img/bpo/flow-ic1.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="83" height="70" >
                        </div>
                        <h3 class="bpo-flow-card__title">動画共有で理解</h3>
                        <p class="bpo-flow-card__desc">実際の業務動画を共有し、作業内容を視覚的に理解。</p>
                    </div>

                    <div class="bpo-flow-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>

                    <!-- Flow Step 2 -->
                    <div class="bpo-flow-card">
                        <span class="bpo-flow-card__badge">02</span>
                        <div class="bpo-flow-card__ic">
                            <img src="assets/img/bpo/flow-ic2.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="87" height="65" >
                        </div>
                        <h3 class="bpo-flow-card__title">日本語ブリッジが整理・指示</h3>
                        <p class="bpo-flow-card__desc">日本語での指示を整理し、現場に正確に展開。</p>
                    </div>

                    <div class="bpo-flow-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>

                    <!-- Flow Step 3 -->
                    <div class="bpo-flow-card">
                        <span class="bpo-flow-card__badge">03</span>
                        <div class="bpo-flow-card__ic">
                            <img src="assets/img/bpo/flow-ic3.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="73" height="80" >
                        </div>
                        <h3 class="bpo-flow-card__title">現場オペレーション</h3>
                        <p class="bpo-flow-card__desc">経験豊富なオペレーターが作業を実施。</p>
                    </div>

                    <div class="bpo-flow-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>

                    <!-- Flow Step 4 -->
                    <div class="bpo-flow-card">
                        <span class="bpo-flow-card__badge">04</span>
                        <div class="bpo-flow-card__ic">
                            <img src="assets/img/bpo/flow-ic4.webp" alt="" aria-hidden="true" loading="lazy" decoding="async" width="64" height="81" >
                        </div>
                        <h3 class="bpo-flow-card__title">確認・修正して納品</h3>
                        <p class="bpo-flow-card__desc">品質チェックを行い、データを納品。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 4: BPOチーム ── -->
        <section class="bpo-sec bpo-sec-team">
            <div class="bpo__inner">
                <div class="bpo-team-grid">
                    <!-- Left: Description & Micro-features -->
                    <div class="bpo-team-left">
                        <h2 class="bpo-team__jp">BPOチーム</h2>
                        <p class="bpo-team__en">BPO Team in Myanmar</p>

                        <div class="bpo-team__desc-wrap">
                            <p class="bpo-team__desc">A CAN SOLUTIONSは、ミャンマーにBPOチームを構築・運用しています。</p>
                            <p class="bpo-team__desc">データの確認・登録・入力修正・アノテーション作業など、幅広い業務をサポートし、</p>
                            <p class="bpo-team__desc">日本のマネジメントと現地運用を組み合わせて、安定した品質と柔軟な対応を実現しています。</p>
                        </div>

                        <div class="bpo-team__features">
                            <!-- Feature 1 -->
                            <div class="bpo-team-feat">
                                <div class="bpo-team-feat__ic">
                                    <img src="assets/img/bpo/team-ic1.webp" alt="確認・修正業務" loading="lazy" decoding="async" width="71" height="64" />
                                </div>
                                <h3 class="bpo-team-feat__t">確認・修正業務</h3>
                                <p class="bpo-team-feat__d">OCR・AI処理後の<br>データ確認・修正に対応。</p>
                            </div>

                            <!-- Feature 2 -->
                            <div class="bpo-team-feat">
                                <div class="bpo-team-feat__ic">
                                    <img src="assets/img/bpo/team-ic2.webp" alt="日本語ブリッジ" loading="lazy" decoding="async" width="100" height="64" />
                                </div>
                                <h3 class="bpo-team-feat__t">日本語ブリッジ</h3>
                                <p class="bpo-team-feat__d">日本語の指示を現場へ<br>正確に展開。</p>
                            </div>

                            <!-- Feature 3 -->
                            <div class="bpo-team-feat">
                                <div class="bpo-team-feat__ic">
                                    <img src="assets/img/bpo/team-ic3.webp" alt="24時間365日対応" loading="lazy" decoding="async" width="86" height="64" />
                                </div>
                                <h3 class="bpo-team-feat__t">24時間365日対応</h3>
                                <p class="bpo-team-feat__d">土日・深夜も含めて<br>柔軟に対応。</p>
                            </div>
                            
                        </div>
                        
                    </div>

                    <!-- Right: Myanmar Team Image -->
                    <div class="bpo-team-right">
                        <div class="bpo-team-media">
                            <img src="assets/img/bpo/team-photo.webp" alt="ミャンマーBPOチーム" loading="lazy" decoding="async" width="1672" height="941" />
                        </div>
                    </div>
                </div>
                <div class="dsg-dl-banner" style="background-color: white;">
                    <p class="dsg-dl-banner__text">ミャンマーBPOチームの資料はこちら→</p>
                    <a href="assets/pdf/BPOチーム営業資料.pdf" target="_blank" rel="noopener" class="dsg-dl-banner__btn" data-ga-event="download_bpo_guide">ダウンロード</a>
                </div>
            </div>
            
        </section>

    </div>
    <!-- ========================================================== -->
    <!-- KPO-PAGE.PHP SECTION (imported from kpo-page.php)             -->
    <!-- KPOサービス                                                    -->
    <!-- ========================================================== -->
    <div class="kpo-page" id="kpo-services">

        <!-- ── HERO ── -->
        <section class="kpo-hero">
            <div class="kpo-hero__inner">
                <p class="kpo-bc">
                    <a href="/">HOME</a> ／
                    <a href="/services">サービス</a> ／
                    <span class="kpo-bc__current">KPOサービス</span>
                </p>

                <div class="kpo-hero__content">
                    <p class="kpo-hero__eyebrow">KPO</p>
                    <h1 class="kpo-hero__title">KPOサービス</h1>
                    <p class="kpo-hero__subtitle">Knowledge Process Outsourcing</p>
                    <div class="kpo-hero__panel">
                        <p class="kpo-hero__lead">
                            手書き帳票も、分析業務も。<br>
                            AI×人で、求められた形式まで仕上げる<br>
                            KPOサービス。
                        </p>
                        <p class="kpo-hero__desc">
                            A CAN SOLUTIONSのKPOサービスは、手書き帳票の理解、情報整理、集計、分析、レポート作成、ダッシュボードまで対応。<br>
                            日本語ブリッジと24時間365日体制で、業務理解から出力設計まで柔軟に支援します。
                        </p>
                    </div>
                </div>

                <!-- Floating glass chips -->
                <div class="kpo-chips" aria-hidden="true">
                    <span class="kpo-chip-link kpo-chip-link--1"></span>
                    <span class="kpo-chip-link kpo-chip-link--2"></span>
                    <div class="kpo-chip kpo-chip--1"><img src="assets/img/kpo/chip-ic1.svg" alt="" loading="lazy" decoding="async" />検索理解</div>
                    <div class="kpo-chip kpo-chip--2"><img src="assets/img/kpo/chip-ic2.webp" alt="" loading="lazy" decoding="async" width="800" height="636" />データ分析</div>
                    <div class="kpo-chip kpo-chip--3"><img src="assets/img/kpo/chip-ic3.webp" alt="" loading="lazy" decoding="async" width="800" height="800" />レポート作成</div>
                    <div class="kpo-chip kpo-chip--4"><img src="assets/img/kpo/chip-ic4.webp" alt="" loading="lazy" decoding="async" width="800" height="601" />ダッシュボード</div>
                </div>

                <!-- 4-item feature bar -->
                <div class="kpo-hero-bar">
                    <div class="kpo-hero-item">
                        <img src="assets/img/kpo/hero-ic1.svg" alt="" width="62" height="71" loading="lazy" decoding="async" />
                        <div>
                            <p class="kpo-hero-item__title">手書き帳票対応</p>
                            <p class="kpo-hero-item__sub">難読な帳票の理解・分別に対応</p>
                        </div>
                    </div>
                    <div class="kpo-hero-item">
                        <img src="assets/img/kpo/hero-ic2.webp" alt="" width="77" height="73" loading="lazy" decoding="async" />
                        <div>
                            <p class="kpo-hero-item__title">提案型運用</p>
                            <p class="kpo-hero-item__sub">動画共有で理解し<br>出力方法も提案</p>
                        </div>
                    </div>
                    <div class="kpo-hero-item">
                        <img src="assets/img/kpo/hero-ic3.webp" alt="" width="64" height="64" loading="lazy" decoding="async" />
                        <div>
                            <p class="kpo-hero-item__title">日本語ブリッジ</p>
                            <p class="kpo-hero-item__sub">指示理解から現場展開まで対応</p>
                        </div>
                    </div>
                    <div class="kpo-hero-item">
                        <img src="assets/img/kpo/hero-ic4.webp" alt="" width="73" height="61" loading="lazy" decoding="async" />
                        <div>
                            <p class="kpo-hero-item__title">24時間365日対応</p>
                            <p class="kpo-hero-item__sub">土日・深夜も柔軟に対応</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 1: なぜ A CAN SOLUTIONSのKPOなのか ── -->
        <section class="kpo-sec kpo-sec-why">
            <div class="kpo__inner">
                <div class="kpo-sec__head">
                    <h2 class="kpo-sec__title">なぜ A CAN SOLUTIONSのKPOなのか</h2>
                    <span class="kpo-sec__rule" aria-hidden="true"></span>
                </div>

                <div class="kpo-why-wrap">
                    <div class="kpo-why-card">
                        <span class="kpo-badge">01</span>
                        <img class="kpo-why-card__icon" src="assets/img/kpo/why-ic1.webp" alt="" style="left:110px;top:17px;width:78px;height:72px" loading="lazy" decoding="async" width="800" height="733" />
                        <img class="kpo-why-card__wm" src="assets/img/kpo/why-wm1.webp" alt="" style="right:34px;top:36px;width:73px;height:86px" loading="lazy" decoding="async" width="121" height="143" />
                        <h3 class="kpo-why-card__title">入力だけで終わらない</h3>
                        <p class="kpo-why-card__desc">AI入力後の確認だけでなく、<br>求められたフォーマットへの整形・<br>レポート化まで対応。</p>
                    </div>

                    <svg class="kpo-arrow" viewBox="0 0 28 39" fill="none" aria-hidden="true">
                        <polyline points="7,6 21,19.5 7,33" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="kpo-why-card">
                        <span class="kpo-badge">02</span>
                        <img class="kpo-why-card__icon" src="assets/img/kpo/why-ic2.webp" alt="" style="left:100px;top:21px;width:84px;height:71px" loading="lazy" decoding="async" width="800" height="675" />
                        <img class="kpo-why-card__wm" src="assets/img/kpo/why-wm2.webp" alt="" style="right:8px;top:46px;width:73px;height:68px" loading="lazy" decoding="async" width="121" height="112" />
                        <h3 class="kpo-why-card__title">動画共有ですぐ開始</h3>
                        <p class="kpo-why-card__desc">開始時に詳細マニュアルが<br>なくても、動画共有で理解し、<br>作業内容と出力結果を提案可能。</p>
                    </div>

                    <svg class="kpo-arrow" viewBox="0 0 28 39" fill="none" aria-hidden="true">
                        <polyline points="7,6 21,19.5 7,33" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="kpo-why-card">
                        <span class="kpo-badge">03</span>
                        <img class="kpo-why-card__icon" src="assets/img/kpo/why-ic3.webp" alt="" style="left:100px;top:25px;width:64px;height:64px" loading="lazy" decoding="async" width="800" height="800" />
                        <img class="kpo-why-card__wm" src="assets/img/kpo/why-wm3.webp" alt="" style="right:17px;top:8px;width:91px;height:162px" loading="lazy" decoding="async" width="151" height="269" />
                        <h3 class="kpo-why-card__title">日本語と現場運用を橋渡し</h3>
                        <p class="kpo-why-card__desc">日本語が堪能なブリッジが<br>指示を理解し、現場へ正確に展開。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 2: 主な業務 ── -->
        <section class="kpo-sec kpo-sec-tasks">
            <div class="kpo__inner">
                <div class="kpo-sec__head">
                    <h2 class="kpo-sec__title">主な業務</h2>
                    <span class="kpo-sec__rule" aria-hidden="true"></span>
                </div>

                <div class="kpo-tasks-grid">
                    <div class="kpo-task-card">
                        <div class="kpo-task-card__ic"><img src="assets/img/kpo/task-ic1.webp" alt="" width="71" height="71" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-task-card__title">構造物検査データ整備</h3>
                        <p class="kpo-task-card__desc">各種フォーマットへの<br>落とし込み</p>
                        <span class="kpo-task-card__badge">対応実績：200件/年以上</span>
                    </div>

                    <div class="kpo-task-card">
                        <div class="kpo-task-card__ic"><img src="assets/img/kpo/task-ic2.webp" alt="" width="78" height="72" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-task-card__title">EC価格調査・報告</h3>
                        <p class="kpo-task-card__desc">商品価格データ収集と<br>客先報告</p>
                        <span class="kpo-task-card__badge">実績：10,000件以上</span>
                    </div>

                    <div class="kpo-task-card">
                        <div class="kpo-task-card__ic"><img src="assets/img/kpo/task-ic3.svg" alt="" width="62" height="71" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-task-card__title">高難度手書き帳票対応</h3>
                        <p class="kpo-task-card__desc">登記簿・契約書の理解、<br>分類、報告書作成</p>
                        <span class="kpo-task-card__badge">市町村関連業務にも対応</span>
                    </div>

                    <div class="kpo-task-card">
                        <div class="kpo-task-card__ic"><img src="assets/img/kpo/task-ic4.webp" alt="" width="56" height="78" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-task-card__title">アンケート集計・可視化</h3>
                        <p class="kpo-task-card__desc">集計・分析・ダッシュボード化</p>
                        <span class="kpo-task-card__badge">1案件2,000件〜対応</span>
                    </div>

                    <div class="kpo-task-card">
                        <div class="kpo-task-card__ic"><img src="assets/img/kpo/task-ic5.webp" alt="" width="75" height="66" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-task-card__title">資料デザイン・PR動画制作</h3>
                        <p class="kpo-task-card__desc">在ミャンマー日本政府機関<br>向けの資料・動画制作</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 3: 運用フロー ── -->
        <section class="kpo-sec kpo-sec-flow">
            <div class="kpo__inner">
                <div class="kpo-sec__head">
                    <h2 class="kpo-sec__title">運用フロー</h2>
                    <span class="kpo-sec__rule" aria-hidden="true"></span>
                </div>

                <div class="kpo-flow-wrap">
                    <div class="kpo-flow-card">
                        <span class="kpo-badge">01</span>
                        <div class="kpo-flow-card__ic"><img src="assets/img/kpo/flow-ic1.webp" alt="" width="84" height="71" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-flow-card__title">動画共有で理解</h3>
                        <p class="kpo-flow-card__desc">実際の業務動画を共有し、<br>作業内容を視覚的に理解。</p>
                    </div>

                    <svg class="kpo-arrow" viewBox="0 0 28 39" fill="none" aria-hidden="true">
                        <polyline points="7,6 21,19.5 7,33" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="kpo-flow-card">
                        <span class="kpo-badge">02</span>
                        <div class="kpo-flow-card__ic"><img src="assets/img/kpo/flow-ic2.webp" alt="" width="87" height="66" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-flow-card__title">日本語ブリッジが整理・指示</h3>
                        <p class="kpo-flow-card__desc">日本語での指示を整理<br>し、現場に正確に展開。</p>
                    </div>

                    <svg class="kpo-arrow" viewBox="0 0 28 39" fill="none" aria-hidden="true">
                        <polyline points="7,6 21,19.5 7,33" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="kpo-flow-card">
                        <span class="kpo-badge">03</span>
                        <div class="kpo-flow-card__ic"><img src="assets/img/kpo/flow-ic3.webp" alt="" width="74" height="81" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-flow-card__title">現場オペレーション</h3>
                        <p class="kpo-flow-card__desc">経験豊富なオペレーター<br>が作業を実施。</p>
                    </div>

                    <svg class="kpo-arrow" viewBox="0 0 28 39" fill="none" aria-hidden="true">
                        <polyline points="7,6 21,19.5 7,33" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="kpo-flow-card">
                        <span class="kpo-badge">04</span>
                        <div class="kpo-flow-card__ic"><img src="assets/img/kpo/flow-ic4.webp" alt="" width="64" height="82" loading="lazy" decoding="async" /></div>
                        <h3 class="kpo-flow-card__title">確認・修正して納品</h3>
                        <p class="kpo-flow-card__desc">品質チェックを行い、<br>データを納品。</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── SECTION 4: KPOチーム ── -->
        <section class="kpo-sec kpo-sec-team">
            <div class="kpo-team-grid">
                <div class="kpo-team-left">
                    <h2 class="kpo-team__jp">KPOチーム</h2>
                    <p class="kpo-team__en">KPO Team in Myanmar</p>

                    <div class="kpo-team__desc-wrap">
                        <p class="kpo-team__desc">A CAN SOLUTIONSでは、ミャンマーにKPOチームを構築・運用しています。</p>
                        <p class="kpo-team__desc">帳票や各種データを読み取り、単純な入力だけで終わらず、内容を理解・整理し、お客様が求めるフォーマットへの変換、集計・分析、レポート作成まで対応します。</p>
                        <p class="kpo-team__desc">日本語が堪能なブリッジと現場メンバーが連携し、専門性の高い業務を柔軟に支援します。</p>
                    </div>

                    <div class="kpo-team__features">
                        <div class="kpo-team-feat">
                            <div class="kpo-team-feat__ic"><img src="assets/img/kpo/team-ic1.webp" alt="" width="78" height="72" loading="lazy" decoding="async" /></div>
                            <h3 class="kpo-team-feat__t">内容理解・データ整形</h3>
                            <p class="kpo-team-feat__d">手書き帳票や複雑な資料も理解<br>し、必要な形式へ整理・変換。</p>
                        </div>

                        <div class="kpo-team-feat">
                            <div class="kpo-team-feat__ic"><img src="assets/img/kpo/team-ic2.webp" alt="" width="81" height="60" loading="lazy" decoding="async" /></div>
                            <h3 class="kpo-team-feat__t">日本語ブリッジ</h3>
                            <p class="kpo-team-feat__d">日本語の指示を理解し<br>現場へ正確に展開。</p>
                        </div>

                        <div class="kpo-team-feat">
                            <div class="kpo-team-feat__ic"><img src="assets/img/kpo/team-ic3.webp" alt="" width="56" height="78" loading="lazy" decoding="async" /></div>
                            <h3 class="kpo-team-feat__t">分析・レポート対応</h3>
                            <p class="kpo-team-feat__d">集計・分析・ダッシュボード化<br>など、入力後の工程まで対応。</p>
                        </div>
                    </div>
                </div>

                <div class="kpo-team-right">
                    <div class="kpo-team-media">
                        <img src="assets/img/kpo/kpo-team.webp" alt="ミャンマーKPOチーム" width="687" height="386" loading="lazy" decoding="async" />
                    </div>
                </div>
            </div>

                <div class="dsg-dl-banner" style="background-color: #f5f9ff;">
                    <p class="dsg-dl-banner__text">ミャンマーKPOチームの資料はこちら→</p>
                    <a href="assets/pdf/KPOチーム営業資料.pdf" target="_blank" rel="noopener" class="dsg-dl-banner__btn" data-ga-event="download_bpo_guide">ダウンロード</a>
                </div>
          

        </section>

    </div>
    
    <!-- /kpo-page -->
    
    <!-- /bpo-page -->
    <!-- CTA Section -->
  
    <!-- ========================================================== -->
    <!-- CASE: DESIGN                                                  -->
    <!-- ========================================================== -->
   

    <!-- ========================================================== -->
    <!-- CASE: KPO/BPO                                                 -->
    <!-- ========================================================== -->
    <!-- <section class="case case--kpo" id="case-kpo" aria-labelledby="case-kpo-title">
      <div class="container">
        <header class="case__head">
          <h2 class="case__title reveal reveal--pop" id="case-kpo-title">KPO/BPO services</h2>
          <p class="case__subtitle reveal reveal--pop reveal--delay-1">JAPAN Quality</p>
        </header>
        <p class="case__desc reveal reveal--slide-l">
          <strong>日本国内企業様とのお取引で培ったノウハウで専門性の高い日本語を使った業務でも大丈夫です。</strong><br />
          細かな仕様が無くとも大丈夫です。実務の中で理解を重ね、お客様のニーズを実現します。
        </p>

        <article class="case-block reveal reveal--slide-l">
          <h3 class="case-block__ja">弊社サービス導入のきっかけ</h3>
          <p class="case-block__en">Reason for introducing the service</p>
          <p class="case-block__lead">・人材を確保したい</p>
          <ul class="case-block__list">
            <li>コストバランス良く、データ入力／加工を委託したい</li>
            <li>細かい仕様書の準備なくとも、手間をかけずに委託したい</li>
            <li>日本語でコミュニケーションをしたい</li>
            <li>業務量に合わせてリソースをフレキシブルに調整したい</li>
            <li>時間問わず、業務を任せたい</li>
          </ul>
        </article>

        <article class="case-block reveal reveal--slide-r">
          <h3 class="case-block__ja">実績</h3>
          <p class="case-block__en">Achievements</p>
          <ul class="case-block__list case-block__list--indent">
            <li>不動産データー入力</li>
            <li>エネルギー企業向けポイントデータ入力</li>
            <li>海運業様向け船舶スケジュール入力</li>
            <li>ECサイト運営業者向け、商品登録作業</li>
          </ul>
        </article>
      </div>
    </section> -->
  


    <!-- CONSULTING-SERVICES.PHP SECTION (imported from consulting-services.php) -->
    <div class="cs-page" id="consulting-services">

        <!-- ── HERO ── -->
        <section class="cs-hero">
            <div class="cs-stage">
                <span class="cs-layer cs-layer--white" aria-hidden="true"></span>
                <img class="cs-layer cs-layer--map" src="assets/img/cs-hero-map.webp" alt="" loading="lazy" decoding="async" width="490" height="248" />
                <span class="cs-layer cs-layer--band" aria-hidden="true"></span>
                <svg class="cs-layer cs-layer--arc" viewBox="0 0 92 32" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M7.4 28.8 Q44.3 13 88 9.3" stroke="rgba(15,56,119,0.32)" stroke-width="1.4" stroke-linecap="round" />
                </svg>
                <img class="cs-layer cs-layer--figure" src="assets/img/cs-hero-figure.webp" alt="ミャンマーの伝統衣装を着たキャラクター" loading="lazy" decoding="async" width="1292" height="1218" />
                <svg class="cs-layer cs-layer--swoosh" viewBox="0 0 64 13" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M2 8 Q32 5.4 62 7.2" stroke="rgba(249,227,183,0.6)" stroke-width="1.3" stroke-linecap="round" />
                </svg>

                <div class="cs-hero__content">
                    <p class="cs-bc">
                        <a href="/">HOME</a> ／ <a href="/services">サービス</a> ／ <span>ミャンマー進出支援</span>
                    </p>
                    <p class="cs-hero__eyebrow">Consulting services</p>
                    <h1 class="cs-hero__title">
                        ミャンマーでの<br>
                        ビジネスの可能性を、<br>
                        ともに実現する。
                    </h1>
                    <p class="cs-hero__en">Support for expansion into Myanmar</p>
                    <p class="cs-hero__lead">
                        ミャンマーでビジネスを行う為のノウハウがある弊社が<br>
                        戦略的パートナーとしてミャンマーでの事業を強力に支援します。<br>
                        ちょっとしたアイデアでも大丈夫。<br>
                        「何かミャンマーでやってみたい」を、私たちがカタチにします。
                    </p>
                </div>

                <p class="cs-hero__arch">
                    <span>つながる、</span>
                    <span>ひろがる、</span>
                    <span>ミャンマーの未来へ</span>
                </p>

                <p class="cs-hero__words">
                    <span>People</span>
                    <span>Business</span>
                    <span>A Brighter</span>
                    <span>Tomorrow</span>
                </p>

                <p class="cs-hero__bandtext">
                    アジアの、その先へ<br>
                    ビジネスの新しい可能性を
                </p>
            </div>
        </section>

        <!-- ── FEATURE CARDS ── -->
        <section class="cs-cards">
            <div class="cs-cards__inner">
                <a class="cs-fcard" href="#cs-reasons">
                    <span class="cs-fcard__circle"><img src="assets/img/cs-card-ic1.webp" alt="" width="60" height="74" loading="lazy" decoding="async" /></span>
                    <span class="cs-fcard__title">ミャンマー進出支援</span>
                    <span class="cs-fcard__desc">会社設立から事業立ち上げまで<br>現地の実情に即したサポートで<br>スムーズな進出を実現します。</span>
                    <img class="cs-fcard__arrow" src="assets/img/cs-card-arrow.webp" alt="" loading="lazy" decoding="async" width="72" height="50" />
                </a>

                <a class="cs-fcard" href="#cs-reasons">
                    <span class="cs-fcard__circle"><img src="assets/img/cs-card-ic2.webp" alt="" width="78" height="65" loading="lazy" decoding="async" /></span>
                    <span class="cs-fcard__title">人材確保・育成</span>
                    <span class="cs-fcard__desc">ミャンマー人材の採用・育成を通じ<br>て、貴社の事業の成長を支援します。</span>
                    <img class="cs-fcard__arrow" src="assets/img/cs-card-arrow.webp" alt="" loading="lazy" decoding="async" width="72" height="50" />
                </a>

                <a class="cs-fcard" href="#cs-achievements">
                    <span class="cs-fcard__circle"><img src="assets/img/cs-card-ic3.webp" alt="" width="88" height="56" loading="lazy" decoding="async" /></span>
                    <span class="cs-fcard__title">現地ネットワーク活用</span>
                    <span class="cs-fcard__desc">長年の現地ネットワークを活かし、<br>信頼できるパートナー・機関と<br>つなぎます。</span>
                    <img class="cs-fcard__arrow" src="assets/img/cs-card-arrow.webp" alt="" loading="lazy" decoding="async" width="72" height="50" />
                </a>
            </div>
        </section>

        <!-- ── REASONS / ACHIEVEMENTS ── -->
        <section class="cs-sec">
            <div class="cs-sec__inner">
                <!-- Left: 弊社サービス導入のきっかけ -->
                <div class="cs-col cs-col--left" id="cs-reasons">
                    <div class="cs-col__head">
                        <span class="cs-col__bar" aria-hidden="true"></span>
                        <h2 class="cs-col__jp">弊社サービス導入のきっかけ</h2>
                        <p class="cs-col__en">Reason for introducing the service</p>
                    </div>

                    <div class="cs-reason-lead">
                        <img src="assets/img/cs-icon-person.webp" alt="" loading="lazy" decoding="async" width="118" height="92" />
                        <p>ミャンマー（東南アジア）事業を管理できる<br>人材を確保し育てたい</p>
                    </div>

                    <div class="cs-rule" aria-hidden="true"></div>

                    <div class="cs-checks">
                        <div class="cs-check">
                            <img src="assets/img/cs-icon-check.webp" alt="" loading="lazy" decoding="async" width="94" height="90" />
                            <p>ミャンマーでの会社設立を支援してほしい</p>
                        </div>
                        <div class="cs-check">
                            <img src="assets/img/cs-icon-check.webp" alt="" loading="lazy" decoding="async" width="94" height="90" />
                            <p>委託先のミャンマー事業撤退で、リソースの確保に困っている</p>
                        </div>
                        <div class="cs-check">
                            <img src="assets/img/cs-icon-check.webp" alt="" loading="lazy" decoding="async" width="94" height="90" />
                            <p>ミャンマー人材を日本国内の事業に導入したい</p>
                        </div>
                    </div>
                </div>

                <!-- Right: 実績 -->
                <div class="cs-col cs-col--right" id="cs-achievements">
                    <div class="cs-col__head">
                        <span class="cs-col__bar" aria-hidden="true"></span>
                        <h2 class="cs-col__jp">実績</h2>
                        <p class="cs-col__en">Achievements</p>
                    </div>

                    <div class="cs-achieves">
                        <div class="cs-achieve">
                            <span class="cs-achieve__ic"><img src="assets/img/cs-ach-ic1.webp" alt="" loading="lazy" decoding="async" width="72" height="68" /></span>
                            <p>ミャンマー人材（IT）紹介とビザ取得</p>
                        </div>
                        <div class="cs-rule" aria-hidden="true"></div>
                        <div class="cs-achieve cs-achieve--2">
                            <span class="cs-achieve__ic"><img src="assets/img/cs-ach-ic2.webp" alt="" loading="lazy" decoding="async" width="72" height="70" /></span>
                            <p>外国人材の導入に向けた、適正な送り出し機関の紹介とアテンド</p>
                        </div>
                        <div class="cs-rule" aria-hidden="true"></div>
                        <div class="cs-achieve">
                            <span class="cs-achieve__ic"><img src="assets/img/cs-ach-ic3.webp" alt="" loading="lazy" decoding="async" width="72" height="68" /></span>
                            <p>電子部品加工工場向け、作業者のリクルーティング</p>
                        </div>
                        <div class="cs-rule" aria-hidden="true"></div>
                        <div class="cs-achieve">
                            <span class="cs-achieve__ic"><img src="assets/img/cs-ach-ic4.webp" alt="" loading="lazy" decoding="async" width="72" height="68" /></span>
                            <p>商店立ち上げ（洋服販売業）などの事業開始支援</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── CTA ── -->
        <section class="cs-cta">
            <div class="cs-cta__inner">
                <img class="cs-cta__photo" src="assets/img/cs-cta-photo.webp" alt="" width="432" height="234" loading="lazy" decoding="async" />

                <div class="cs-cta__text">
                    <p class="cs-cta__title">ミャンマーでのビジネス展開を、<br>確かなパートナーとともに。</p>
                    <p class="cs-cta__sub">まずはお気軽にご相談ください。<br>貴社の課題に合わせた最適なご提案をいたします。</p>
                </div>

                <div class="cs-btns">
                    <a class="cs-btn cs-btn--primary" href="contactus">
                        <img class="cs-btn__ic" src="assets/img/cs-btn-mail.webp" alt="" loading="lazy" decoding="async" width="72" height="64" />
                        お問い合わせ
                        <img class="cs-btn__arrow" src="assets/img/cs-btn-arrow-white.webp" alt="" loading="lazy" decoding="async" width="72" height="34" />
                    </a>
                    <a class="cs-btn cs-btn--ghost" href="download">
                        <img class="cs-btn__ic" src="assets/img/cs-btn-dl.webp" alt="" loading="lazy" decoding="async" width="72" height="80" />
                        資料ダウンロード
                        <img class="cs-btn__arrow" src="assets/img/cs-btn-arrow-gold.webp" alt="" loading="lazy" decoding="async" width="72" height="50" />
                    </a>
                </div>
            </div>
        </section>

    </div>
    <!-- ========================================================== -->
    <!-- CASE: CONSULTING                                              -->
    <!-- ========================================================== -->
    <!-- <section class="case case--consulting" id="case-consulting" aria-labelledby="case-consulting-title">
      <div class="container">
        <header class="case__head">
          <h2 class="case__title reveal reveal--pop" id="case-consulting-title">Consulting services</h2>
          <p class="case__subtitle reveal reveal--pop reveal--delay-1">Support for expansion into Myanmar</p>
        </header>
        <p class="case__desc reveal reveal--slide-l">
          <strong>ミャンマーでビジネスをする為のノウハウがある弊社が戦略的パートナーとしてミャンマーでの事業化を強力に支援します。</strong><br />
          ちょっとしたアイディアでも大丈夫。<br />
          「何かミャンマーでやってみたい」を形にします。
        </p>

        <article class="case-block reveal reveal--slide-l">
          <h3 class="case-block__ja">弊社サービス導入のきっかけ</h3>
          <p class="case-block__en">Reason for introducing the service</p>
          <p class="case-block__lead">・ミャンマー（東南アジア）事業を管理できる人材を確保し育てたい</p>
          <ul class="case-block__list">
            <li>ミャンマーでの会社設立を支援してほしい</li>
            <li>委託先のミャンマー事業撤退で、リソースの確保に困っている</li>
            <li>ミャンマー人材を日本国内の事業に導入したい</li>
          </ul>
        </article>

        <article class="case-block reveal reveal--slide-r">
          <h3 class="case-block__ja">実績</h3>
          <p class="case-block__en">Achievements</p>
          <ul class="case-block__list case-block__list--indent">
            <li>ミャンマー人材（IT）紹介とビザ取得</li>
            <li>外国人財の導入に向けた、適正な送り出し機関の紹介とアテンド</li>
            <li>電子部品加工工場向け、作業者のリクルーティング</li>
            <li>商店立ち上げ（洋服販売業）</li>
          </ul>
        </article>
      </div>
    </section> -->


    <!-- ========================================================== -->
    <!-- BLOG                                                          -->
    <!-- ========================================================== -->
    



    <!-- ========================================================== -->
    <!-- Myanmar situation                                                         -->
    <!-- ========================================================== -->
   

    
  </main>
  <?php include 'footer.php'; ?>
  <!-- ========================================================== -->
  <!-- BACK TO TOP                                                  -->
  <!-- ページ右端中央に常設の Up Arrow ボタン。                     -->
  <!-- Canva デザインに合わせ、青色のダブルシェブロン（背景なし）とする。 -->
  <!-- ========================================================== -->
  <a class="back-to-top" href="#top" aria-label="ページの先頭へ戻る">
    <svg class="back-to-top__icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
      <path d="M6 19 L16 9 L26 19" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M6 27 L16 17 L26 27" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </a>

  <script src="assets/js/main.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Hero Video Mute Toggle
      const heroVideo = document.querySelector('.home-hero__video');
      const muteBtn = document.getElementById('heroVideoMute');
      const muteIcon = muteBtn.querySelector('.mute-icon');
      const unmuteIcon = muteBtn.querySelector('.unmute-icon');

      if (heroVideo && muteBtn) {
        muteBtn.addEventListener('click', function() {
          if (heroVideo.muted) {
            heroVideo.muted = false;
            muteIcon.style.display = 'none';
            unmuteIcon.style.display = 'block';
            muteBtn.setAttribute('aria-label', 'ミュート');
          } else {
            heroVideo.muted = true;
            muteIcon.style.display = 'block';
            unmuteIcon.style.display = 'none';
            muteBtn.setAttribute('aria-label', 'ミュート解除');
          }
        });
      }

      // Contact Form
      const form        = document.getElementById('contactForm');
      const email       = document.getElementById('email');
      const emailCfm    = document.getElementById('email-confirm');
      const submitBtn   = document.getElementById('submitBtn');
      const msgBox      = document.getElementById('formMessage');

      function showMsg(text, isError) {
        msgBox.textContent = text;
        msgBox.style.display = 'block';
        msgBox.style.backgroundColor = isError ? '#f8d7da' : '#d4edda';
        msgBox.style.color           = isError ? '#721c24' : '#155724';
        msgBox.style.border          = isError ? '1px solid #f5c6cb' : '1px solid #c3e6cb';
        msgBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }

      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();

          // Email match validation
          if (email.value !== emailCfm.value) {
            showMsg('メールアドレスが一致しません。/ Email addresses do not match.', true);
            return;
          }

          // Disable button while sending
          submitBtn.disabled = true;
          submitBtn.querySelector('.btn-send__label').textContent = '送信中...';
          msgBox.style.display = 'none';

          const formData = new FormData(form);

          fetch('https://formsubmit.co/ajax/info@acan-sol.com', {
            method : 'POST',
            headers: { 'Accept': 'application/json' },
            body   : formData
          })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.success === 'true' || data.success === true) {
              showMsg('お問い合わせありがとうございます。\nご連絡いただいた内容を確認し、担当者よりご連絡いたします。', false);
              form.reset();
            } else {
              showMsg('送信に失敗しました。時間をおいて再度お試しください。', true);
            }
          })
          .catch(function () {
            showMsg('ネットワークエラーが発生しました。インターネット接続を確認してください。', true);
          })
          .finally(function () {
            submitBtn.disabled = false;
            submitBtn.querySelector('.btn-send__label').textContent = 'Send';
          });
        });
      }
    });
  </script>
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-P0PTLK09E6"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-P0PTLK09E6');
</script>

</body>
</html>
