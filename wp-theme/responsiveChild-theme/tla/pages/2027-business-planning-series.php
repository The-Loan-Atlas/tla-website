<?php
/**
 * Body partial for /2027-business-planning-series/ (TLA Full HTML template).
 * Generated from public/webinar-registration/2027-business-planning-series.html by scripts/convert-pages.sh — do not hand-edit;
 * edit the source HTML (or the shared header/footer partials) and re-run.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$tla_title       = '2027 Business Planning: The Two-Part Live Series — The Loan Atlas';
$tla_description = 'Join The Loan Atlas before December 15 to get both live sessions of the 2027 business planning series with Tim Braheem and Josh Mettle, presented with MBS Highway.';
$tla_active      = '';
?>
  <style>
    .oh { background: var(--background); }

    /* --- Two-column grid (content + sticky sidebar) ------------------ */
    .oh-layout { padding-block: clamp(32px, 4vw, 56px) clamp(56px, 7vw, 104px); }
    .oh-grid {
      display: grid; grid-template-columns: 1.6fr 1fr;
      gap: clamp(32px, 4vw, 64px); align-items: start;
    }

    /* --- Left column: white drop-shadowed card on the grey ground ----- */
    .oh-main {
      background: var(--surface-container-lowest);
      border: 1px solid var(--outline-variant);
      border-radius: var(--radius-3xl);
      box-shadow: var(--shadow-lg);
      padding: clamp(28px, 3.5vw, 48px);
    }
    /* Section rhythm — the visible space between consecutive blocks in the card.
       Capped at 48px: the container stops growing at 1280px, so a vw-tracked gap
       keeps expanding after the text column has stopped, which over-spaces the
       card on wide screens. */
    .oh-main { --oh-section-gap: clamp(36px, 3.6vw, 48px); }
    /* Body copy holds 4px of leading below; a display h2's ink overflows its box
       3px above — so the margin gives back the 3px and trims the 4px. */
    .oh-main > * + * { margin-top: calc(var(--oh-section-gap) - 1px); }
    /* sections carry no extra leading space of their own — the flow gap is the gap */
    .oh-main section > :first-child { margin-top: 0; }

    /* Hero image bleeds to the top edges of the white card (artifact-style) */
    .oh-thumb {
      overflow: hidden; aspect-ratio: 16 / 9;
      margin: calc(-1 * clamp(28px, 3.5vw, 48px));
      margin-bottom: 0;
      border-radius: var(--radius-3xl) var(--radius-3xl) 0 0;
    }
    .oh-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

    /* Header order: thumb → title → meta (recorded date).
       The title leads directly under the bled image; the recorded date sits
       centered beneath the bottom CTA button.

       --oh-title-gap is the VISIBLE space binding the title to the image above
       it. Each rule subtracts the line-height slack its own pairing carries
       (measured off the rendered page: the display face's ink OVERFLOWS its box
       by 7px above and 5.4px below; .oh-prose holds 4px of leading; .oh-meta
       sits flush at 0) so the *ink* gaps land on the token rather than just the
       box margins. */
    .oh-header > * + * { margin-top: 0; }
    .oh-main { --oh-title-gap: clamp(22px, 2.4vw, 30px); }

    /* Eyebrow — brass label introducing the title, on the canonical .t-eyebrow
       scale (0.875rem / 0.18em) rather than the smaller .tlc-eyebrow, which is
       sized for callout cards and reads undersized beneath a 46px display title.
       It's a block so it can carry its own margin; the image edge is hard (0)
       and uppercase Inter sits flush in its box, so the margin IS the gap. */
    .oh-eyebrow {
      display: block;
      color: var(--brass);
      font-size: 0.875rem;
      letter-spacing: 0.18em;
    }
    .oh-header .oh-thumb + .oh-eyebrow { margin-top: clamp(20px, 2.2vw, 26px); }
    /* Eyebrow to title — a tight pairing, so it sits well inside the title
       rhythm. The eyebrow sits flush below (0); title ink overflows 7px above. */
    .oh-eyebrow + .oh-title { margin-top: calc(10px + 7px); }
    .oh-header .oh-thumb + .oh-title {
      /* image edge is hard (0); title ink overflows its box 7px above,
         so the margin has to give that 7px back */
      margin-top: calc(var(--oh-title-gap) + 7px);
    }
    .oh-main > .oh-header + section {
      /* a section boundary, so it takes the section rhythm. Title ink overflows
         5.4px below; body copy holds 4px of leading above. */
      margin-top: calc(var(--oh-section-gap) + 1.4px);
    }
    /* Bottom CTA — centered below the Taught By section, with the recorded
       date centered beneath the button as a caption. The button is full-width,
       so stretch is the default; center the date within the column. */
    .oh-cta-foot { display: flex; flex-direction: column; align-items: center; }
    .oh-cta-foot .oh-watch-btn { align-self: stretch; }
    /* Caption gap — the button edge is hard (0) and the meta sits flush (0),
       so the margin IS the visible gap. */
    .oh-cta-foot .oh-meta { margin-top: 16px; justify-content: center; }

    /* Full-width watch CTA (gold .tlc-btn, stretched) — at the bottom
       of the card */
    .oh-watch-btn { width: 100%; font-size: 1.125rem; padding-block: 16px; }

    .oh-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 1.4rem + 2.4vw, 2.875rem);
      line-height: 1.1; letter-spacing: -0.025em; font-weight: 800;
      color: var(--on-surface); margin: 0;
    }
    .oh-meta {
      display: flex; flex-wrap: wrap; align-items: center; gap: 10px 20px;
      font-family: var(--font-body); font-size: 0.9375rem; font-weight: 600;
      color: var(--on-surface-variant);
    }
    .oh-meta__item { display: inline-flex; align-items: center; gap: 8px; }
    .oh-meta__item svg { width: 16px; height: 16px; color: var(--brass); }

    .oh-h2 {
      font-family: var(--font-display);
      font-size: clamp(1.375rem, 1.1rem + 1vw, 1.75rem);
      line-height: 1.2; letter-spacing: -0.015em; font-weight: 700;
      color: var(--on-surface); margin: 8px 0 0;
    }
    .oh-prose {
      font-family: var(--font-body); font-size: 1.0625rem; line-height: 1.65;
      color: var(--on-surface-variant); margin: 14px 0 0;
    }

    /* "You'll learn" list — brass check bullets */
    .oh-list {
      list-style: none; margin: 18px 0 0; padding: 0;
      display: flex; flex-direction: column; gap: 14px;
    }
    .oh-list li {
      display: grid; grid-template-columns: 20px 1fr; gap: 12px; align-items: start;
      font-family: var(--font-body); font-size: 1.0625rem; line-height: 1.6;
      color: var(--on-surface-variant);
    }
    .oh-list svg { width: 20px; height: 20px; margin-top: 3px; color: var(--brass); }
    /* bolded lead-in sentence on each learning point */
    .oh-list strong { font-weight: 700; color: var(--on-surface); }
    /* Pull-quote — shared .quote-card testimonial block (styles.css).
       Override the marquee-specific flex sizing so it flows in the column;
       with the gold mark omitted, let the text span its empty grid column. */
    .oh-main .quote-card {
      flex: initial;
      width: auto;
    }
    .oh-main .quote-card__quote,
    .oh-main .quote-card__attr { grid-column: 1 / -1; }
    /* The quote is a bordered box: its own edges are hard, so unlike the text
       blocks it needs no trim above. Below it, the next block opens with a
       display h2 whose ink overflows its box 3px, so that side gives the 3px
       back — landing both visible gaps on the section rhythm. */
    .oh-main > .quote-card { margin-top: var(--oh-section-gap); }
    .oh-main > .quote-card + * { margin-top: calc(var(--oh-section-gap) + 3px); }

    /* Taught By — presenter medallion cards on the canonical dark band.
       Brass-gradient ring around the headshot; role split into a brass
       eyebrow (title) + muted company line. */
    .oh-people { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px; }
    .oh-person {
      position: relative; overflow: hidden;
      display: flex; align-items: center; gap: 18px;
      background: linear-gradient(160deg, #060e1c 0%, #021c36 55%, #081527 100%);
      border: 1px solid rgba(234, 194, 90, 0.22);
      border-radius: var(--radius-2xl);
      padding: 20px 22px;
      transition: transform 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
    }
    /* faint brass glow drifting in from the top-right corner */
    .oh-person::before {
      content: ""; position: absolute; top: -70%; right: -18%;
      width: 220px; height: 220px; border-radius: 50%;
      background: radial-gradient(closest-side, rgba(234, 194, 90, 0.16), transparent);
      filter: blur(28px); pointer-events: none;
    }
    .oh-person:hover {
      transform: translateY(-3px);
      border-color: rgba(234, 194, 90, 0.55);
      box-shadow: 0 16px 36px rgba(2, 28, 54, 0.38);
    }
    .oh-person__photo {
      width: 80px; height: 80px; flex: none;
      border-radius: 50%; padding: 3px;
      background: linear-gradient(135deg, #c9961c 0%, #eac25a 50%, #ffd56c 100%);
      box-shadow: 0 6px 18px rgba(2, 12, 26, 0.5);
    }
    .oh-person__photo img {
      width: 100%; height: 100%; object-fit: cover; display: block;
      border-radius: 50%;
      /* Headshots are portrait (~475x600) cropped into a square medallion.
         Default centering cuts the top of the head off, so bias the crop
         upward to keep the face framed. */
      object-position: 50% 18%;
      /* navy gap between photo and gradient ring — reads as a medallion */
      border: 3px solid #081527;
      /* headshot PNGs are cut out on transparency — fill behind them so the
         brass ring gradient doesn't show through the subject */
      background: #081527;
    }
    /* The guest headshots are already square, well-framed crops (500x500) —
       the portrait crop bias above would push their faces down, so center them. */
    .oh-person__photo--square img { object-position: 50% 50%; }
    .oh-person__body { position: relative; z-index: 1; }
    .oh-person__name {
      font-family: var(--font-display); font-size: 1.125rem; font-weight: 800;
      letter-spacing: -0.01em; color: #fff; margin: 0;
    }
    .oh-person__role {
      font-family: var(--font-body); font-size: 0.6875rem; font-weight: 700;
      letter-spacing: 0.14em; text-transform: uppercase; line-height: 1.45;
      color: var(--brass-bright); margin: 6px 0 0;
    }
    .oh-person__org {
      font-family: var(--font-body); font-size: 0.875rem; font-weight: 500;
      line-height: 1.4; color: rgba(255, 255, 255, 0.65); margin: 3px 0 0;
    }

    /* Replay video — 16:9 embed */
    .oh-video {
      position: relative; aspect-ratio: 16 / 9; overflow: hidden;
      border-radius: var(--radius-xl); border: 1px solid var(--outline-variant);
      background: #000; box-shadow: var(--shadow);
    }
    .oh-video iframe { width: 100%; height: 100%; border: 0; display: block; }

    /* --- Right column (sticky sidebar) ------------------------------- */
    .oh-side { position: sticky; top: calc(var(--header-h) + 16px); display: flex; flex-direction: column; gap: 18px; }

    /* Column header — frames the either/or choice */
    .oh-side__head { margin-bottom: 2px; }
    .oh-side__title {
      font-family: var(--font-display); font-weight: 800;
      font-size: clamp(1.375rem, 1.1rem + 1vw, 1.75rem);
      line-height: 1.12; letter-spacing: -0.02em; color: var(--on-surface); margin: 0;
    }
    .oh-side__sub {
      font-family: var(--font-body); font-size: 0.9375rem; line-height: 1.55;
      color: var(--on-surface-variant); margin: 10px 0 0;
    }


    /* Image at the bottom of the A1 navy slab (.tlc-navy), below the button —
       bleeds flush to the card edges with no frame (the artwork carries its
       own composition). The content above keeps its own bottom padding. */
    .oh-join__media img { display: block; width: 100%; height: auto; }

    /* "or" divider between the two cards */
    .oh-or {
      display: flex; align-items: center; gap: 14px;
      color: var(--on-surface-variant);
      font-family: var(--font-display); font-weight: 700; font-size: 0.8125rem;
      text-transform: uppercase; letter-spacing: 0.12em;
    }
    .oh-or::before, .oh-or::after {
      content: ""; flex: 1; height: 1px; background: var(--outline-variant);
    }

    /* Booking card header — restyled to match the navy slab above it:
       navy gradient cap with the 4px gold gradient line (vs. the shared
       component's solid gold cap). Scoped to the sidebar only. */
    .oh-side .tlc-split__cap {
      position: relative;
      background: linear-gradient(160deg, #060e1c 0%, #021c36 50%, #060e1c 100%);
      padding-top: 19px;
    }
    .oh-side .tlc-split__cap::before {
      content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px;
      background: linear-gradient(135deg, #c9961c 0%, #eac25a 50%, #ffd56c 100%);
    }
    .oh-side .tlc-split__cap-title { color: #fff; }

    /* Booking calendar embed — mirrors consultation.html .booking-card__iframe.
       Bleeds to the card edges below the A2 split body's intro copy. */
    .oh-book__iframe {
      display: block; width: calc(100% + 44px); margin-left: -22px;
      min-height: 620px; border: none; overflow: hidden;
    }

    /* --- Responsive -------------------------------------------------- */
    @media (max-width: 900px) {
      .oh-grid { grid-template-columns: 1fr; }
      .oh-side { position: static; }
    }
    @media (max-width: 520px) {
      .oh-people { grid-template-columns: 1fr; }
    }

    /* --- Motion fallback --------------------------------------------- */
    @media (prefers-reduced-motion: reduce) {
      .oh-person { transition: none; }
      .oh-person:hover { transform: none; }
    }

    /* --- 2-part series schedule (promo only) -------------------------- */
    .oh-series { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px; }
    .oh-series__card {
      border: 1px solid var(--outline-variant, #dfe3e8); border-radius: var(--radius-xl);
      padding: 20px 22px; background: var(--surface);
      border-top: 3px solid var(--brass);
    }
    .oh-series__part {
      font-family: var(--font-body); font-size: 0.8125rem; font-weight: 700;
      letter-spacing: 0.08em; text-transform: uppercase; color: var(--brass);
    }
    .oh-series__name {
      font-family: var(--font-display); font-weight: 700; font-size: 1.125rem;
      line-height: 1.3; color: var(--primary); margin: 6px 0 12px;
    }
    .oh-series__card .oh-meta { flex-direction: column; align-items: flex-start; gap: 6px; font-size: 0.875rem; }
    .oh-header .oh-register-top { display: inline-flex; margin-top: 20px; text-decoration: none; }
    .oh-cta-foot a.oh-watch-btn { text-align: center; text-decoration: none; }
    @media (max-width: 600px) { .oh-series { grid-template-columns: 1fr; } }
    .oh-subtitle { font-family: var(--font-display); font-weight: 600; font-size: clamp(1.125rem, 1.6vw, 1.375rem); color: var(--brass); margin: 8px 0 0; }
    .oh-h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.0625rem; color: var(--primary); margin: 22px 0 10px; }
  </style>


<?php include get_stylesheet_directory() . '/tla/partials/header.php'; ?>

  <main class="site-main oh">

    <div class="oh-layout">
      <div class="container">
        <div class="oh-grid">

          <!-- ─────────── LEFT: content ─────────── -->
          <div class="oh-main">

            <!-- Header: thumbnail → eyebrow → title → schedule → CTA -->
            <div class="oh-header" data-reveal="up">
              <div class="oh-thumb">
                <img src="<?php echo TLA_BASE; ?>/assets/2027-planning-workshop.png" alt="2027 Business Planning &mdash; a 2-part live workshop with Tim Braheem and Josh Mettle" loading="eager" />
              </div>
              <span class="tlc-eyebrow oh-eyebrow">The Two-Part Live Series &middot; Presented with MBS Highway</span>
              <h1 class="oh-title">2027 Business Planning</h1>
              <p class="oh-subtitle">Build the Plan. Then Actually Execute It.</p>

              <div class="oh-series">
                <div class="oh-series__card">
                  <span class="oh-series__part">Part 1</span>
                  <p class="oh-series__name">Build Your Plan</p>
                  <div class="oh-meta">
                    <span class="oh-meta__item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> Tuesday, December 15</span>
                    <span class="oh-meta__item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg> 10:00 AM PT</span>
                  </div>
                </div>
                <div class="oh-series__card">
                  <span class="oh-series__part">Part 2</span>
                  <p class="oh-series__name">Put It Into Action</p>
                  <div class="oh-meta">
                    <span class="oh-meta__item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> Thursday, January 7</span>
                    <span class="oh-meta__item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg> 11:00 AM PT</span>
                  </div>
                </div>
              </div>
              <a class="tlc-btn oh-register-top" href="/join/">Join Before December 15</a>
            </div>

            <!-- About this series -->
            <section data-reveal="up">
              <p class="oh-prose">The stress of an unpredictable business can weigh you down all year. Most loan officers set real goals in January, then the phone rings, a loan blows up, and suddenly it&rsquo;s March. If you want 2027 to be better than 2026, you need to know your numbers, where your business will come from, and exactly what you&rsquo;ll do each week to get there.</p>
              <p class="oh-prose">Join The Loan Atlas before December 15 and you&rsquo;ll get access to both live sessions of this 2027 business planning series with Tim Braheem and Josh Mettle, presented with MBS Highway. In Part 1 on Tuesday, December 15, you&rsquo;ll build your plan using the process top-producing loan officers use to grow their business and stay confident while others struggle. In Part 2 on Thursday, January 7, you&rsquo;ll turn that plan into action you&rsquo;ll actually follow, including how Josh protects the recurring activities that produce most of his business.</p>
            </section>

            <!-- What you'll learn -->
            <section data-reveal="up">
              <h2 class="oh-h2">What You&rsquo;ll Learn</h2>
              <h3 class="oh-h3">Part 1, December 15: Build Your Plan</h3>
              <ul class="oh-list">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>How to work backward from your income goal to determine the loans and leads you need.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Why your lead-to-close ratio matters most and how improving it can boost your income.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>How to spot gaps in your business that may be costing you loans.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>How to focus on the priorities that will have the biggest impact in 2027.</span></li>
              </ul>
              <h3 class="oh-h3">Part 2, January 7: Put It Into Action</h3>
              <ul class="oh-list">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>How to break each of your goals into the specific action items it takes to accomplish it.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Why &ldquo;call Realtors&rdquo; isn&rsquo;t a plan, and how adding when, where and how often turns it into one.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>The five rules of implementation that keep you consistent without relying on willpower.</span></li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span>How to track the activities that produce loans, not just the loans you close, so you stay on pace all year.</span></li>
              </ul>
            </section>

            <!-- Taught by -->
            <section data-reveal="up">
              <h2 class="oh-h2">Taught By</h2>
              <div class="oh-people">
                <div class="oh-person">
                  <div class="oh-person__photo"><img src="<?php echo TLA_BASE; ?>/assets/tim-braheem-headshot.png" alt="Tim Braheem" loading="lazy" /></div>
                  <div class="oh-person__body">
                    <p class="oh-person__name">Tim Braheem</p>
                    <p class="oh-person__role">Founder</p>
                    <p class="oh-person__org">The Loan Atlas</p>
                  </div>
                </div>
                <div class="oh-person">
                  <div class="oh-person__photo"><img src="<?php echo TLA_BASE; ?>/assets/josh-mettle-headshot.png" alt="Josh Mettle" loading="lazy" /></div>
                  <div class="oh-person__body">
                    <p class="oh-person__name">Josh Mettle</p>
                    <p class="oh-person__role">Head of Faculty</p>
                    <p class="oh-person__org">The Loan Atlas</p>
                  </div>
                </div>
              </div>
            </section>

            <!-- Bottom CTA -->
            <div class="oh-cta-foot" data-reveal="up">
              <a class="tlc-btn oh-watch-btn" href="/join/">Join The Loan Atlas Before December 15</a>
              <div class="oh-meta">
                <span class="oh-meta__item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> Part 1: Tue, Dec 15 &nbsp;&middot;&nbsp; Part 2: Thu, Jan 7</span>
              </div>
            </div>

          </div>

          <!-- ─────────── RIGHT: sticky sidebar (shared — public/live-events/_event-sidebar.html) ─────────── -->
          <aside class="oh-side" data-reveal="up">

            <!-- Column header — frames the two cards as an either/or choice -->
            <div class="oh-side__head">
              <h2 class="oh-side__title">Get Both Sessions When You Join</h2>
              <p class="oh-side__sub">Join The Loan Atlas to get immediate access, or schedule your free business assessment to see everything inside.</p>
            </div>

            <!-- Card 1 — Join The Loan Atlas — A1 Navy Slab callout (.tlc-navy) -->
            <div class="tlc-navy">
              <div class="tlc-navy__in">
                <h3 class="tlc-navy__title">Join The Loan Atlas</h3>
                <p class="tlc-navy__text">Every masterclass, office hours, and special session is included with your membership — live and on demand. Here's everything you unlock inside The Loan Atlas:</p>
                <!-- Brass gradient definition for the bare checkmarks below -->
                <svg width="0" height="0" aria-hidden="true" style="position:absolute"><defs><linearGradient id="tlcGoldCheck" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#c9961c"/><stop offset="50%" stop-color="#eac25a"/><stop offset="100%" stop-color="#ffd56c"/></linearGradient></defs></svg>
                <ul class="tlc-list">
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>Live + on-demand access</strong> to every masterclass, office hours and AI Lab</span></li>
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>Seven live coaching calls</strong> every month</span></li>
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>200+ training modules</strong> across the 8 Disciplines of Loan Origination Mastery</span></li>
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>An all-star faculty</strong> with over $29 billion in collective loan funding</span></li>
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>The Perfect Loan Process™</strong> — from initial inquiry to final approval</span></li>
                  <li><svg class="tlc-chk tlc-chk--bare" viewBox="0 0 24 24" fill="none" stroke="url(#tlcGoldCheck)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg><span><strong>The Ultimate AI GPT Coach</strong> for scripting, follow-up, realtor relationships and more</span></li>
                </ul>
                <a class="tlc-btn" href="/join/">View Membership Options</a>
              </div>
              <div class="oh-join__media">
                <img src="<?php echo TLA_BASE; ?>/assets/hero image.png" alt="The Loan Atlas member platform" loading="lazy" />
              </div>
            </div>

            <!-- Either/or divider -->
            <div class="oh-or" aria-hidden="true"><span>or</span></div>

            <!-- Card 2 — Free coaching session — A2 Gold-Header Split (.tlc-split) -->
            <div class="tlc-split">
              <div class="tlc-split__cap">
                <h3 class="tlc-split__cap-title">Schedule Your Free Business Assessment</h3>
              </div>
              <div class="tlc-split__body" style="padding-bottom:0;">
                <p style="margin-bottom:14px;">Get a tour of The Loan Atlas and walk away with a clear read on what's actually holding your production back and what you can do to fix it.</p>
                <!-- LeadConnector booking widget — same as consultation.html -->
                <iframe src="https://api.leadconnectorhq.com/widget/booking/5MfGSBd2cfTjpKzdFXGi"
                  class="oh-book__iframe" allow="payment" scrolling="no"
                  id="oh-booking" data-embed-id="oh-booking" title="Schedule Booking"></iframe>
              </div>
            </div>

          </aside>

        </div>
      </div>
    </div>

  </main>

<?php include get_stylesheet_directory() . '/tla/partials/footer.php'; ?>

  <script src="https://link.msgsndr.com/js/form_embed.js" type="text/javascript"></script>
