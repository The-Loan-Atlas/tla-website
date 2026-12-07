#!/usr/bin/env bash
# Convert public/*.html marketing pages into WordPress theme partials under
# wp-theme/responsiveChild-theme/tla/pages/<slug>.php for the "TLA Full HTML"
# template. Idempotent: regenerates partials from the source HTML each run.
#
# Per page it:
#   - extracts the body (from after <body> up to the universal nav.js script),
#     preserving page-specific scripts (carousel, inline JS, form embeds) and
#     any post-footer markup (e.g. the faculty modal)
#   - replaces the baked-in <header class="site-header"> block with an include
#     of tla/partials/header.php (passing $tla_active)
#   - replaces the baked-in <footer class="site-footer"> block with an include
#     of tla/partials/footer.php
#   - rewrites relative asset/css/js paths to TLA_BASE
#   - rewrites internal *.html links to real WordPress slugs
#   - prepends a PHP header setting $tla_title / $tla_description / $tla_active
set -euo pipefail

SRC="public"
TLA="wp-theme/responsiveChild-theme/tla"
OUT="$TLA/pages"
SIDEBAR="$SRC/live-events/_event-sidebar.html"   # shared live-event sidebar (TLA_EVENT_SIDEBAR marker)
MISSING=()   # source files listed below that no longer exist (see end-of-run warning)
mkdir -p "$OUT"

# Sync shared static assets from public/ into the theme. These (css/js/assets)
# are the files the deploy Action SFTPs to WP Engine, so public/ must be the
# single edit point and the theme copies are generated. Direction is always
# public/ -> tla/, never the reverse.
#
# rsync is used when available (Mac/Linux). Windows Git Bash has no rsync, so
# fall back to a clean wipe-and-copy, which gives the same result as
# `rsync -a --delete` (an exact mirror of the public/ folder).
sync_dir() {
  local from="$1" to="$2"
  if command -v rsync >/dev/null 2>&1; then
    rsync -a --delete "$from/" "$to/"
  else
    rm -rf "$to"
    mkdir -p "$to"
    cp -R "$from/." "$to/"
  fi
}
echo "Syncing css / js / assets from public/ into the theme…"
sync_dir "$SRC/css"    "$TLA/css"
sync_dir "$SRC/js"     "$TLA/js"
sync_dir "$SRC/assets" "$TLA/assets"

# source-basename | slug | active-key | title | description
# (title/description pulled from the file; active-key drives nav highlight)
convert() {
  local src="$1" slug="$2" active="$3"
  local file="$SRC/$src.html"
  [ -f "$file" ] || { echo "SKIP (missing): $file"; MISSING+=("$file -> /$slug/"); return; }

  local title desc
  title=$(grep -oE '<title>[^<]*</title>' "$file" | head -1 | sed -E 's/<[^>]*>//g')
  desc=$(perl -0ne 'if(/<meta\s+name="description"\s+content="([^"]*)"/s){ $v=$1; $v=~s/\s+/ /g; print $v; exit }' "$file")

  # Body boundaries. The body runs from after <body> to before </body>; the
  # shared header/footer are marked in the source by <!-- TLA_HEADER --> /
  # <!-- TLA_FOOTER --> sentinels, which we swap for PHP includes below.
  local body_open body_close
  body_open=$(grep -nE '<body' "$file" | head -1 | cut -d: -f1)
  body_close=$(grep -nE '</body>' "$file" | tail -1 | cut -d: -f1)

  local tmp; tmp=$(mktemp)

  # 1. PHP header
  {
    echo "<?php"
    echo "/**"
    echo " * Body partial for /$slug/ (TLA Full HTML template)."
    echo " * Generated from public/$src.html by scripts/convert-pages.sh — do not hand-edit;"
    echo " * edit the source HTML (or the shared header/footer partials) and re-run."
    echo " */"
    echo "if ( ! defined( 'ABSPATH' ) ) { exit; }"
    echo ""
    printf '$tla_title       = %s;\n' "$(php_str "$title")"
    printf '$tla_description = %s;\n' "$(php_str "$desc")"
    printf '$tla_active      = %s;\n' "$(php_str "$active")"

    # Page-family stylesheets: any css/*.css the source links other than the
    # two the template always loads (styles.css, chrome.css). The template
    # renders these between those two. Lets a group of pages share one
    # stylesheet instead of each inlining a copy of it.
    local extra_css
    extra_css=$(perl -0ne 'while (/<link[^>]+href="(?:\.\.\/)*css\/([A-Za-z0-9._-]+\.css)"/g) {
        next if $1 eq "styles.css" || $1 eq "chrome.css";
        print "$1\n";
      }' "$file" | awk '!seen[$0]++')
    if [ -n "$extra_css" ]; then
      printf '$tla_styles      = array('
      local first=1
      while IFS= read -r css; do
        [ -n "$css" ] || continue
        [ $first -eq 1 ] || printf ', '
        printf '%s' "$(php_str "$css")"
        first=0
      done <<< "$extra_css"
      printf ');\n'
    fi
    echo "?>"
  } > "$tmp"

  # 2. Inline <style> from <head> (lines before </head>), if present.
  local style_start style_end head_end
  style_start=$(awk 'NR<'"$body_open"' && /<style>/{print NR; exit}' "$file" || true)
  if [ -n "${style_start:-}" ]; then
    style_end=$(awk 'NR>='"$style_start"' && /<\/style>/{print NR; exit}' "$file")
    awk 'NR>='"$style_start"' && NR<='"$style_end"'' "$file" >> "$tmp"
    echo "" >> "$tmp"
  fi

  # 3. Body: everything between <body> and </body>, with the header/footer
  #    sentinels swapped for the shared PHP includes. Drops the two universal
  #    scripts (nav.js, animations.js) the template already adds; page-specific
  #    scripts (carousel, inline blocks, form embeds) and post-footer markup
  #    (e.g. the faculty modal) are preserved wherever they sit.
  #    Also expands <!-- TLA_EVENT_SIDEBAR title="..." --> into the shared live-event
  #    sidebar (public/live-events/_event-sidebar.html), filling {{TITLE}}. Runs before
  #    rewrite() so the sidebar's ../assets/ and join.html links get rewritten too.
  awk 'NR>'"$body_open"' && NR<'"$body_close"'' "$file" \
    | grep -vE '<script[^>]*src="(\.\./)*js/(nav|animations)\.js' \
    | SB="$SIDEBAR" SRCFILE="$file" perl -0pe '
        BEGIN { local $/; open my $fh, "<", $ENV{SB} or die "Cannot read $ENV{SB}\n"; $sb = <$fh>;
                $sb =~ s/^[ \t]*<!--\s*BUILD-NOTE.*?-->[ \t]*\n//gms; }
        s{^[ \t]*<!--\s*TLA_EVENT_SIDEBAR\s+title="([^"]*)"\s*-->[ \t]*\n?}{ my $t = $1; (my $o = $sb) =~ s/\{\{TITLE\}\}/$t/g; $o }gme;
        die "Malformed TLA_EVENT_SIDEBAR marker in $ENV{SRCFILE} (needs title=\"...\", on its own line)\n"
          if /<!--\s*TLA_EVENT_SIDEBAR/;' \
    | perl -0pe "s{<!-- TLA_HEADER_MINIMAL -->}{<?php include get_stylesheet_directory() . '/tla/partials/header-minimal.php'; ?>}g;
                 s{<!-- TLA_HEADER -->}{<?php include get_stylesheet_directory() . '/tla/partials/header.php'; ?>}g;
                 s{<!-- TLA_FOOTER -->}{<?php include get_stylesheet_directory() . '/tla/partials/footer.php'; ?>}g" \
    >> "$tmp"

  # 6. Path + link rewrites on the assembled file.
  rewrite "$tmp"

  mv "$tmp" "$OUT/$slug.php"
  echo "OK: $OUT/$slug.php  (from $src.html, active=$active)"
}

# Emit a PHP single-quoted string literal for $1.
# In a PHP single-quoted string only \ and ' need escaping, each as a SINGLE
# backslash: \\ and \'. (bash ${//} substitution doubles backslashes, so use
# sed, which escapes to exactly one backslash.) Escape backslash, then quote.
php_str() {
  local s
  s=$(printf '%s' "$1" | sed -e 's/\\/\\\\/g' -e "s/'/\\\\'/g")
  printf "'%s'" "$s"
}

# Apply path/link rewrites in-place to file $1.
rewrite() {
  local f="$1"
  # assets/, js/, css/ in src="" / href="" -> TLA_BASE
  perl -0pi -e 's/((?:src|href)=")(?:\.\.\/)*assets\//$1<?php echo TLA_BASE; ?>\/assets\//g' "$f"
  perl -0pi -e 's/((?:src|href)=")(?:\.\.\/)*js\//$1<?php echo TLA_BASE; ?>\/js\//g'         "$f"
  perl -0pi -e 's/((?:src|href)=")(?:\.\.\/)*css\//$1<?php echo TLA_BASE; ?>\/css\//g'       "$f"
  # CSS url(assets/...) inside inline <style>
  perl -0pi -e "s/url\((['\"]?)(?:\.\.\/)*assets\//url(\${1}<?php echo TLA_BASE; ?>\/assets\//g" "$f"

  # Internal *.html links -> WP slugs
  perl -0pi -e 's/href="index\.html"/href="\/"/g'                         "$f"
  perl -0pi -e 's/href="membership\.html"/href="\/membership\/"/g'  "$f"
  perl -0pi -e 's/href="enterprise\.html"/href="\/enterprise\/"/g'         "$f"
  perl -0pi -e 's/href="consultation\.html"/href="\/consultation\/"/g'    "$f"
  perl -0pi -e 's/href="enterprise-consultation\.html"/href="\/enterprise-consultation\/"/g' "$f"
  perl -0pi -e 's/href="consultation-mastermind-2026\.html"/href="\/consultation-mastermind-2026\/"/g' "$f"
  perl -0pi -e 's/href="join\.html"/href="\/join\/"/g'                 "$f"
  perl -0pi -e 's/href="faculty\.html"/href="\/faculty\/"/g'             "$f"
  perl -0pi -e 's/href="whats-inside\.html"/href="\/whats-inside\/"/g'    "$f"
  perl -0pi -e 's/href="ai-originator-masterplan\.html"/href="\/ai-originator-masterplan\/"/g' "$f"
  perl -0pi -e 's/href="ai-business-planner\.html"/href="\/ai-business-planner\/"/g' "$f"
  perl -0pi -e 's/href="follow-up-pro\.html"/href="\/follow-up-pro\/"/g' "$f"
  perl -0pi -e 's/href="perfect-loan-process\.html"/href="\/perfect-loan-process\/"/g' "$f"
  perl -0pi -e 's/href="5-scripts-for-dominating-point-of-sale\.html"/href="\/5-scripts-for-dominating-point-of-sale\/"/g' "$f"
  perl -0pi -e 's/href="live-events\.html"/href="\/live-events\/"/g'           "$f"
  perl -0pi -e 's/href="office-hours-caleb-legrand\.html"/href="\/office-hours-caleb-legrand\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-trevor-carlson\.html"/href="\/office-hours-trevor-carlson\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-michael-belfor\.html"/href="\/office-hours-michael-belfor\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-becky-staples\.html"/href="\/office-hours-becky-staples\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-tyler-osby\.html"/href="\/office-hours-tyler-osby\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-josh-mettle\.html"/href="\/office-hours-josh-mettle\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-marc-bui\.html"/href="\/office-hours-marc-bui\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-brent-hicks\.html"/href="\/office-hours-brent-hicks\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-julie-weix\.html"/href="\/office-hours-julie-weix\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-steve-grossman\.html"/href="\/office-hours-steve-grossman\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-katrinka-condie\.html"/href="\/office-hours-katrinka-condie\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-jay-dacey\.html"/href="\/office-hours-jay-dacey\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-josh-burruss\.html"/href="\/office-hours-josh-burruss\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-mark-robertson\.html"/href="\/office-hours-mark-robertson\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-holly-walther\.html"/href="\/office-hours-holly-walther\/"/g' "$f"
  perl -0pi -e 's/href="office-hours-kelly-marsh\.html"/href="\/office-hours-kelly-marsh\/"/g' "$f"
  perl -0pi -e 's/href="talk-to-tim\.html"/href="\/talk-to-tim\/"/g' "$f"
  perl -0pi -e 's/href="lead-generation-that-converts\.html"/href="\/lead-generation-that-converts\/"/g' "$f"
  perl -0pi -e 's/href="ai-lab-success-with-follow-up-pro\.html"/href="\/ai-lab-success-with-follow-up-pro\/"/g' "$f"
  perl -0pi -e 's/href="market-update-with-barry-habib\.html"/href="\/market-update-with-barry-habib\/"/g' "$f"
  perl -0pi -e 's/href="leveraging-google-reviews-to-attract-clients-and-agents\.html"/href="\/leveraging-google-reviews-to-attract-clients-and-agents\/"/g' "$f"
  perl -0pi -e 's/href="winning-mortgage-referrals-from-listing-agents\.html"/href="\/winning-mortgage-referrals-from-listing-agents\/"/g' "$f"
  perl -0pi -e 's/href="realtor-pitch-session\.html"/href="\/realtor-pitch-session\/"/g' "$f"
  perl -0pi -e 's/href="emergency-game-plan\.html"/href="\/emergency-game-plan\/"/g' "$f"
  perl -0pi -e 's/href="2027-business-planning\.html"/href="\/2027-business-planning\/"/g' "$f"
  perl -0pi -e 's/href="winning-the-ai-game\.html"/href="\/winning-the-ai-game\/"/g' "$f"
  perl -0pi -e 's/href="2027-business-planning-series\.html"/href="\/2027-business-planning-series\/"/g' "$f"
  perl -0pi -e 's/href="ai-lab-follow-up-pro\.html"/href="\/ai-lab-follow-up-pro\/"/g' "$f"
  perl -0pi -e 's/href="2026-mid-year-playbook\.html"/href="\/2026-mid-year-playbook\/"/g' "$f"
  perl -0pi -e 's/href="join-mastermind-2026\.html"/href="\/join-mastermind-2026\/"/g'   "$f"
  perl -0pi -e 's/href="privacy-policy\.html"/href="\/privacy-policy\/"/g'      "$f"
  perl -0pi -e 's/href="terms-of-use\.html"/href="\/terms-of-use\/"/g'          "$f"
  perl -0pi -e 's/href="end-user-agreement\.html"/href="\/end-user-agreement\/"/g' "$f"
  perl -0pi -e 's/href="platinum-marketing\.html"/href="\/platinum-marketing\/"/g' "$f"
  perl -0pi -e 's/href="contact\.html"/href="\/contact\/"/g'             "$f"
  perl -0pi -e 's/href="blog\.html"/href="\/blog\/"/g'                   "$f"
  perl -0pi -e 's/href="blog-post\.html"/href="\/blog-post\/"/g'         "$f"
  perl -0pi -e 's/href="blog-archive\.html"/href="\/blog-archive\/"/g'   "$f"
}

# slug map (source | slug | active)
# RULE: the source filename must equal the slug (public/<folder>/<slug>.html -> /<slug>/).
# Only exception: index -> home. If a slug changes, git mv the file to match, then update
# its line here, its href="<name>\.html" rule in rewrite(), and every link to it.
convert index                   home                          ""
convert join                    join                          join
convert faculty                 faculty                       faculty
convert enterprise              enterprise                    enterprise
convert whats-inside            whats-inside                  whats-inside
convert membership        membership                    membership
convert consultation            consultation                  ""
convert live-events                  live-events                   events
convert live-events/office-hours-caleb-legrand office-hours-caleb-legrand  ""
convert live-events/office-hours-trevor-carlson office-hours-trevor-carlson ""
convert live-events/office-hours-michael-belfor office-hours-michael-belfor ""
convert live-events/office-hours-becky-staples office-hours-becky-staples ""
convert live-events/office-hours-tyler-osby office-hours-tyler-osby ""
convert live-events/office-hours-josh-mettle office-hours-josh-mettle ""
convert live-events/office-hours-marc-bui office-hours-marc-bui ""
convert live-events/office-hours-brent-hicks office-hours-brent-hicks ""
convert live-events/office-hours-julie-weix office-hours-julie-weix ""
convert live-events/office-hours-steve-grossman office-hours-steve-grossman ""
convert live-events/office-hours-katrinka-condie office-hours-katrinka-condie ""
convert live-events/office-hours-jay-dacey office-hours-jay-dacey ""
convert live-events/office-hours-josh-burruss office-hours-josh-burruss ""
convert live-events/office-hours-mark-robertson office-hours-mark-robertson ""
convert live-events/office-hours-holly-walther office-hours-holly-walther ""
convert live-events/office-hours-kelly-marsh office-hours-kelly-marsh ""
convert live-events/talk-to-tim              talk-to-tim                  ""
convert live-events/lead-generation-that-converts lead-generation-that-converts ""
convert live-events/ai-lab-success-with-follow-up-pro ai-lab-success-with-follow-up-pro ""
convert live-events/market-update-with-barry-habib market-update-with-barry-habib ""
convert live-events/leveraging-google-reviews-to-attract-clients-and-agents leveraging-google-reviews-to-attract-clients-and-agents ""
# Upcoming live-event (masterclass) detail pages. public/live-events/_template.html
# is the copy-and-fill source and is deliberately NOT listed here (never deploys);
# the pages themselves live in public/live-events/ and are listed individually.
convert live-events/winning-mortgage-referrals-from-listing-agents winning-mortgage-referrals-from-listing-agents ""
convert live-events/realtor-pitch-session   realtor-pitch-session         ""
convert live-events/emergency-game-plan     emergency-game-plan           ""
convert live-events/2027-business-planning  2027-business-planning        ""
# Revolution Mortgage webinar registration (.evc-* suite). The two
# webinar-registration*-draft lines are unused design drafts (uncommitted).
convert webinar-registration/webinar-registration-draft    webinar-registration-draft    ""
convert webinar-registration/webinar-registration-b-draft  webinar-registration-b-draft  ""
convert webinar-registration/revolution-register    revolution-register           ""
convert webinar-registration/register-121726       register-121726               ""
convert webinar-registration/2027-business-planning-series 2027-business-planning-series ""
convert live-events/winning-the-ai-game winning-the-ai-game        ""
convert live-events/ai-lab-follow-up-pro ai-lab-follow-up-pro      ""
convert live-events/2026-mid-year-playbook 2026-mid-year-playbook   ""
convert webinar-sales-pages/execute-on-mastermind execute-on-mastermind    ""
convert webinar-sales-pages/acm-replay-072326 acm-replay-072326 ""
convert webinar-sales-pages/join-mastermind-2026 join-mastermind-2026          ""
convert custom-sales-pages/camp-irvine             camp-irvine                   ""
convert custom-sales-pages/acm       acm                           ""
convert custom-sales-pages/namb      namb                          ""
convert webinar-sales-pages/join-mbs-111926          join-mbs-111926               ""
convert webinar-sales-pages/join-121726            join-121726                   ""
convert webinar-sales-pages/join-mbs-121526       join-mbs-121526               ""
convert webinar-sales-pages/vmba-convention-2026 vmba-convention-2026 ""
convert webinar-sales-pages/namb-conference-2026 namb-conference-2026 ""
convert custom-sales-pages/neo                  neo                           ""
convert webinar-sales-pages/apm-symposium-2026 apm-symposium-2026 ""
convert custom-sales-pages/apm                  apm                           ""
convert custom-sales-pages/certainty-home-lending certainty-home-lending ""
convert custom-sales-pages/revolution           revolution                    ""
convert custom-sales-pages/black-friday-2026    black-friday-2026             ""
convert custom-download-pages/launch-namb-ai-operating-manual launch-namb-ai-operating-manual  ""
convert custom-download-pages/namb-ai-operating-manual namb-ai-operating-manual      ""
convert custom-download-pages/namb-build-your-custom-gpt namb-build-your-custom-gpt    ""
convert webinar-sales-pages/mbs-seller-advantage    mbs-seller-advantage          ""
convert enterprise-consultation  enterprise-consultation       ""
convert custom-consultation-pages/consultation-mastermind-2026 consultation-mastermind-2026  ""
convert privacy-policy          privacy-policy                ""
convert terms-of-use            terms-of-use                  ""
convert end-user-agreement      end-user-agreement            ""
convert ai-originator-masterplan ai-originator-masterplan     ""
convert product-pages/ai-business-planner ai-business-planner ""
convert product-pages/follow-up-pro follow-up-pro ""
convert perfect-loan-process    perfect-loan-process          ""
convert 5-scripts-for-dominating-point-of-sale               5-scripts-for-dominating-point-of-sale  ""
# Lead magnet.
convert refinance-masterplan    refinance-masterplan          ""
convert contact                 contact                       ""
convert platinum-marketing      platinum-marketing            ""
# Individual training sales pages (public/product-pages/, .trn-* suite). One page
# per training sold à la carte. public/product-pages/_template.html is the
# copy-and-fill source and is deliberately NOT listed here (never deploys).
# Staged on a draft slug for review; move to its real slug once approved.
convert product-pages/standalone-product-draft standalone-product-draft ""
# NOTE: blog/blog-post/blog-archive are NOT fullhtml partials — the live blog
# is rendered by home.php/single.php/archive.php (WP post loop) with CSS in
# tla/css/blog.css. Do NOT add them here. The blog*.html link rewrites in
# rewrite() are still useful (relative blog links -> /blog/ etc.).

if [ ${#MISSING[@]} -gt 0 ]; then
  echo
  echo "⚠️  ${#MISSING[@]} page(s) SKIPPED — source file not found. Their live partials were NOT"
  echo "   regenerated (the old .php stays as-is). Fix the path in the slug map in scripts/convert-pages.sh:"
  printf "     %s\n" "${MISSING[@]}"
fi

echo "Done."
