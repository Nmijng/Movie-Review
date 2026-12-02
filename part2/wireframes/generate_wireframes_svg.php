<?php
// Script to generate high-resolution Vector SVG Wireframes (Desktop & Mobile)
// Fully compliant with HCI standards, zero Unicode emojis (PDF/Word safe),
// Featuring all 8 key application screens, dual rating scales, and explicit RBAC views.

function generateDesktopWireframes() {
    $width = 1600;
    $height = 2320;

    ob_start();
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    ?>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 <?= $width ?> <?= $height ?>" width="<?= $width ?>" height="<?= $height ?>">
      <defs>
        <style>
          @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap');
          .bg { fill: #0d1117; }
          .canvas-border { stroke: #30363d; stroke-width: 1.5; fill: #161b22; rx: 8; }
          .screen-title { font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 700; fill: #58a6ff; letter-spacing: 0.5px; }
          .browser-bar { fill: #21262d; rx: 8 8 0 0; }
          .dot-red { fill: #ff5f56; } .dot-yellow { fill: #ffbd2e; } .dot-green { fill: #27c93f; }
          .url-box { fill: #0d1117; rx: 4; stroke: #30363d; stroke-width: 1; }
          .url-text { font-family: monospace; font-size: 10px; fill: #8b949e; }
          .wf-rect { fill: #21262d; stroke: #30363d; stroke-width: 1; rx: 4; }
          .wf-img-box { fill: #1c2128; stroke: #484f58; stroke-dasharray: 4,4; stroke-width: 1.2; rx: 4; }
          .wf-text-h1 { font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700; fill: #f0f6fc; }
          .wf-text-h2 { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; fill: #c9d1d9; }
          .wf-text-body { font-family: 'Inter', sans-serif; font-size: 9.5px; fill: #8b949e; }
          .wf-btn { rx: 4; fill: #238636; stroke: #2ea043; stroke-width: 1; }
          .wf-btn-secondary { rx: 4; fill: #21262d; stroke: #30363d; stroke-width: 1; }
          .wf-btn-text { font-family: 'Inter', sans-serif; font-size: 9px; font-weight: 600; fill: #ffffff; text-anchor: middle; }
          .callout { font-family: 'Inter', sans-serif; font-size: 9px; fill: #d29922; font-weight: 600; }
          .admin-banner { fill: #701a75; stroke: #f472b6; stroke-width: 1; rx: 4; }
          .admin-banner-text { font-family: 'Inter', sans-serif; font-size: 9px; font-weight: 700; fill: #fdf2f8; text-anchor: middle; letter-spacing: 0.5px; }
        </style>
      </defs>

      <rect width="100%" height="100%" class="bg" />

      <!-- Master Title (No Unicode Emojis for PDF / Word compatibility) -->
      <g transform="translate(40, 35)">
        <text x="0" y="0" font-family="'Inter', sans-serif" font-size="24" font-weight="700" fill="#f0f6fc">MovieReview CRUD System — Comprehensive Desktop UI Wireframe Blueprints</text>
        <text x="0" y="22" font-family="'Inter', sans-serif" font-size="12" fill="#8b949e">Low-to-Mid Fidelity Desktop Wireframes (1280px+ Viewport Grid) • 8 Full Architectural Screens • Dual Rating Scale &amp; RBAC Specifications</text>
      </g>

      <!-- ========================================== -->
      <!-- ROW 1: SCREEN 1 (Home) & SCREEN 2 (Catalog) -->
      <!-- ========================================== -->

      <!-- SCREEN 1: Home Page (Top Left) -->
      <g transform="translate(40, 80)">
        <text x="0" y="-8" class="screen-title">1. Home Page Wireframe (action=home)</text>
        <rect width="730" height="490" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="360" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=home</text>

        <!-- Navbar (Consistent with Navigation Hub: Home, Movies, Discover, Actors, Contact) -->
        <rect x="15" y="45" width="700" height="40" class="wf-rect" />
        <text x="30" y="70" class="wf-text-h1" fill="#f43f5e">MOVIEREVIEW</text>
        <text x="160" y="69" class="wf-text-body">Home    Movies    Discover    Actors    Contact</text>
        <rect x="470" y="52" width="130" height="26" class="url-box" />
        <text x="480" y="69" class="url-text">Search catalog...</text>
        <rect x="615" y="52" width="45" height="26" class="wf-btn-secondary" />
        <text x="637" y="69" class="wf-btn-text">Login</text>
        <rect x="665" y="52" width="42" height="26" class="wf-btn" style="fill: #e11d48; stroke: #f43f5e;" />
        <text x="686" y="69" class="wf-btn-text">Reg</text>

        <!-- Hero Section -->
        <rect x="15" y="95" width="700" height="140" class="wf-rect" />
        <rect x="25" y="105" width="200" height="120" class="wf-img-box" />
        <line x1="25" y1="105" x2="225" y2="225" stroke="#484f58" stroke-width="1" />
        <line x1="25" y1="225" x2="225" y2="105" stroke="#484f58" stroke-width="1" />
        <text x="125" y="170" text-anchor="middle" class="callout">[HERO 16:9 POSTER]</text>

        <!-- Hero details -->
        <text x="245" y="125" class="wf-text-h1">THE KING'S WARDEN (2026)</text>
        <text x="245" y="145" class="callout" fill="#e3b341">Critic Score: 9.6 / 10  •  Genre: Drama  •  South Korea</text>
        <text x="245" y="165" class="wf-text-body">In Joseon-era Yeongwol, village headman reluctantly guards</text>
        <text x="245" y="178" class="wf-text-body">deposed young King Danjong during royal mountain exile...</text>
        <rect x="245" y="195" width="105" height="26" class="wf-btn" />
        <text x="297" y="212" class="wf-btn-text">Play Trailer</text>
        <rect x="360" y="195" width="115" height="26" class="wf-btn-secondary" />
        <text x="417" y="212" class="wf-btn-text">+ Add to Watchlist</text>

        <!-- Section 1: Featured 6 (2 rows of 3 film cards = exactly 6) -->
        <text x="15" y="255" class="wf-text-h2">FEATURED HIGHLIGHTS (FEATURED 6)</text>
        <text x="620" y="255" class="callout">View All Movies -> </text>

        <?php for ($i = 0; $i < 6; $i++): 
            $col = $i % 3;
            $row = floor($i / 3);
            $cx = 15 + ($col * 145);
            $cy = 265 + ($row * 95);
        ?>
        <rect x="<?= $cx ?>" y="<?= $cy ?>" width="135" height="88" class="wf-rect" />
        <rect x="<?= $cx + 6 ?>" y="<?= $cy + 6 ?>" width="40" height="76" class="wf-img-box" />
        <text x="<?= $cx + 52 ?>" y="<?= $cy + 22 ?>" class="wf-text-h2" style="font-size: 9px;">Movie <?= $i + 1 ?></text>
        <text x="<?= $cx + 52 ?>" y="<?= $cy + 36 ?>" class="callout" style="font-size: 8px;">★ 9.<?= 8 - $i ?> / 10</text>
        <text x="<?= $cx + 52 ?>" y="<?= $cy + 50 ?>" class="wf-text-body" style="font-size: 7.5px;">Drama/Action</text>
        <rect x="<?= $cx + 52 ?>" y="<?= $cy + 58 ?>" width="76" height="18" class="wf-btn-secondary" />
        <text x="<?= $cx + 90 ?>" y="<?= $cy + 70 ?>" class="wf-btn-text" style="font-size: 7.5px;">View Detail</text>
        <?php endfor; ?>

        <!-- Section 2: Recent Community Reviews -->
        <g transform="translate(460, 265)">
          <rect width="255" height="183" class="wf-rect" />
          <text x="12" y="20" class="wf-text-h2" fill="#58a6ff">RECENT COMMUNITY REVIEWS</text>
          <!-- Review 1 -->
          <rect x="10" y="32" width="235" height="65" class="wf-img-box" />
          <text x="18" y="48" class="wf-text-h2" style="font-size: 9px;">@seoul_critic on "Pavane"</text>
          <text x="18" y="62" class="callout" style="font-size: 8px;">★★★★★ (5/5) • 2 days ago</text>
          <text x="18" y="76" class="wf-text-body" style="font-size: 8px;">"An intensely poetic study of urban solace..."</text>
          <text x="18" y="89" class="callout" style="font-size: 7px;">14 Likes • 3 Comments</text>

          <!-- Review 2 -->
          <rect x="10" y="105" width="235" height="65" class="wf-img-box" />
          <text x="18" y="121" class="wf-text-h2" style="font-size: 9px;">@minji_film on "Warden"</text>
          <text x="18" y="135" class="callout" style="font-size: 8px;">★★★★★ (5/5) • 4 days ago</text>
          <text x="18" y="149" class="wf-text-body" style="font-size: 8px;">"Sublime winter cinematography in Joseon..."</text>
          <text x="18" y="162" class="callout" style="font-size: 7px;">9 Likes • 1 Comment</text>
        </g>
      </g>

      <!-- SCREEN 2: Catalog Page (Top Right) [ADMINISTRATOR VIEW] -->
      <g transform="translate(830, 80)">
        <text x="0" y="-8" class="screen-title">2. Movie Catalog &amp; Filter Wireframe (action=movies) [ADMIN VIEW]</text>
        <rect width="730" height="490" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=movies</text>

        <!-- Admin View Banner -->
        <rect x="15" y="40" width="700" height="22" class="admin-banner" />
        <text x="365" y="55" class="admin-banner-text">ADMINISTRATOR VIEW: Management Toolbar &amp; Inline Edit/Delete Controls Enabled</text>

        <!-- Navbar with Logged-in admin -->
        <rect x="15" y="68" width="700" height="38" class="wf-rect" />
        <text x="30" y="92" class="wf-text-h1" fill="#f43f5e">MOVIEREVIEW</text>
        <text x="150" y="91" class="wf-text-body">Home    Movies*    Discover    Actors    Manage Reviews    Messages</text>
        <rect x="580" y="74" width="125" height="24" class="wf-btn" style="fill: #e11d48; stroke: #f43f5e;" />
        <text x="642" y="90" class="wf-btn-text">+ Add New Movie</text>

        <!-- Search & Filter Controls Card -->
        <rect x="15" y="112" width="700" height="45" class="wf-rect" />
        <text x="25" y="138" class="wf-text-h2">Search:</text>
        <rect x="75" y="123" width="130" height="22" class="url-box" />
        <text x="85" y="138" class="url-text">Parasite...</text>

        <text x="220" y="138" class="wf-text-h2">Genre:</text>
        <rect x="265" y="123" width="110" height="22" class="url-box" />
        <text x="275" y="138" class="url-text">All Genres v</text>

        <text x="390" y="138" class="wf-text-h2">Sort:</text>
        <rect x="425" y="123" width="105" height="22" class="url-box" />
        <text x="435" y="138" class="url-text">Top Rated v</text>

        <rect x="550" y="123" width="65" height="22" class="wf-btn-secondary" />
        <text x="582" y="138" class="wf-btn-text">Filter</text>
        <rect x="625" y="123" width="60" height="22" class="wf-btn-secondary" />
        <text x="655" y="138" class="wf-btn-text">Reset</text>

        <!-- 8 Cards Grid (2 rows x 4 cols) with Admin Edit / Del -->
        <?php for ($r = 0; $r < 2; $r++): ?>
          <?php for ($c = 0; $c < 4; $c++): 
              $cx = 15 + ($c * 180);
              $cy = 165 + ($r * 135);
          ?>
          <rect x="<?= $cx ?>" y="<?= $cy ?>" width="165" height="125" class="wf-rect" />
          <rect x="<?= $cx + 8 ?>" y="<?= $cy + 8 ?>" width="60" height="109" class="wf-img-box" />
          <text x="<?= $cx + 75 ?>" y="<?= $cy + 24 ?>" class="wf-text-h2" style="font-size: 9.5px;">Film Item <?= ($r * 4) + $c + 1 ?></text>
          <text x="<?= $cx + 75 ?>" y="<?= $cy + 38 ?>" class="callout" style="font-size: 8px;">Critic: 9.<?= 4 - $c ?> / 10</text>
          <text x="<?= $cx + 75 ?>" y="<?= $cy + 52 ?>" class="wf-text-body" style="font-size: 7.5px;">Drama • 2026</text>
          <rect x="<?= $cx + 75 ?>" y="<?= $cy + 64 ?>" width="80" height="20" class="wf-btn-secondary" />
          <text x="<?= $cx + 115 ?>" y="<?= $cy + 78 ?>" class="wf-btn-text" style="font-size: 7.5px;">View Detail</text>
          <!-- Admin inline actions -->
          <rect x="<?= $cx + 75 ?>" y="<?= $cy + 90 ?>" width="38" height="18" class="wf-btn-secondary" />
          <text x="<?= $cx + 94 ?>" y="<?= $cy + 102 ?>" class="wf-btn-text" style="font-size: 7.5px;">Edit</text>
          <rect x="<?= $cx + 117 ?>" y="<?= $cy + 90 ?>" width="38" height="18" class="wf-btn" style="fill: #b91c1c; stroke: #dc2626;" />
          <text x="<?= $cx + 136 ?>" y="<?= $cy + 102 ?>" class="wf-btn-text" style="font-size: 7.5px;">Del</text>
          <?php endfor; ?>
        <?php endfor; ?>

        <!-- Pagination & Public Note -->
        <g transform="translate(180, 445)">
          <rect x="0" y="0" width="45" height="22" class="wf-btn-secondary" /><text x="22" y="15" class="wf-btn-text">« Prev</text>
          <rect x="55" y="0" width="25" height="22" class="wf-btn" /><text x="67" y="15" class="wf-btn-text">1</text>
          <rect x="85" y="0" width="25" height="22" class="wf-btn-secondary" /><text x="97" y="15" class="wf-btn-text">2</text>
          <rect x="115" y="0" width="25" height="22" class="wf-btn-secondary" /><text x="127" y="15" class="wf-btn-text">3</text>
          <rect x="150" y="0" width="45" height="22" class="wf-btn-secondary" /><text x="172" y="15" class="wf-btn-text">Next »</text>
          <text x="230" y="15" class="wf-text-body" style="font-size: 8px;">* Public view omits [+Add Movie] and [Edit/Del] buttons</text>
        </g>
      </g>

      <!-- ============================================== -->
      <!-- ROW 2: SCREEN 3 (Detail) & SCREEN 4 (Add/Edit) -->
      <!-- ============================================== -->

      <!-- SCREEN 3: Movie Detail & Review Page (Bottom Left) -->
      <g transform="translate(40, 620)">
        <text x="0" y="-8" class="screen-title">3. Movie Detail &amp; Community Review Wireframe (action=detail&amp;id=1)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=detail&amp;id=1</text>

        <!-- Breadcrumb & Back -->
        <text x="25" y="58" class="callout">« Back to Movies Catalog</text>

        <!-- Movie Header Block -->
        <rect x="25" y="70" width="160" height="220" class="wf-img-box" />
        <line x1="25" y1="70" x2="185" y2="290" stroke="#484f58" stroke-width="1" />
        <line x1="25" y1="290" x2="185" y2="70" stroke="#484f58" stroke-width="1" />
        <text x="105" y="185" text-anchor="middle" class="callout">[POSTER IMAGE]</text>

        <!-- Movie Details & Explicit Dual Rating Distinction -->
        <g transform="translate(200, 75)">
          <text x="0" y="20" class="wf-text-h1" font-size="16">THE KING'S WARDEN (2026)</text>
          <text x="0" y="40" class="callout">Genre: Drama  •  Duration: 118 min  •  Year: 2026  •  Media: Movie</text>
          <!-- Distinct Dual Rating Scale Callout -->
          <rect x="0" y="48" width="500" height="24" class="wf-rect" />
          <text x="10" y="64" class="wf-text-h2" fill="#58a6ff">Critic Score: ★ 9.6 / 10 (Editorial Base)  |  Community Score: ★ 4.8 / 5.0 (38 User Reviews)</text>

          <text x="0" y="92" class="wf-text-body">Cast: Song Kang-ho • Lee Byung-hun • Jeon Do-yeon • Im Si-wan</text>
          <text x="0" y="106" class="wf-text-body">SYNOPSIS: In Joseon-era Yeongwol, village headman reluctantly</text>
          <text x="0" y="119" class="wf-text-body">guards deposed young King Danjong during mountain exile...</text>
          <!-- Buttons -->
          <rect x="0" y="135" width="95" height="28" class="wf-btn" style="fill: #e11d48; stroke: #f43f5e;" />
          <text x="47" y="153" class="wf-btn-text">Play Trailer</text>
          <rect x="105" y="135" width="95" height="28" class="wf-btn-secondary" />
          <text x="152" y="153" class="wf-btn-text">Favorite</text>
          <rect x="210" y="135" width="100" height="28" class="wf-btn-secondary" />
          <text x="260" y="153" class="wf-btn-text">+ Watchlist</text>
          <rect x="320" y="135" width="105" height="28" class="wf-btn" style="fill: #be123c; stroke: #f43f5e;" />
          <text x="372" y="153" class="wf-btn-text">Write Review</text>
        </g>

        <!-- Reviews Header & Rating Distribution -->
        <line x1="25" y1="310" x2="705" y2="310" stroke="#30363d" stroke-width="1" />
        <text x="25" y="332" class="wf-text-h2">COMMUNITY REVIEWS &amp; RATING BREAKDOWN (38 REVIEWS)</text>

        <!-- Breakdown bars -->
        <g transform="translate(25, 345)">
          <text x="0" y="12" class="wf-text-body">5★</text>
          <rect x="25" y="3" width="140" height="10" rx="3" fill="#238636" />
          <text x="175" y="12" class="wf-text-body">82% (31)</text>

          <text x="0" y="27" class="wf-text-body">4★</text>
          <rect x="25" y="18" width="30" height="10" rx="3" fill="#238636" fill-opacity="0.6" />
          <text x="175" y="27" class="wf-text-body">15% (6)</text>
        </g>

        <!-- Review Card 1 (Public View: Shows Verified Review, NOT internal status) -->
        <g transform="translate(250, 345)">
          <rect width="455" height="75" class="wf-rect" />
          <text x="15" y="20" class="wf-text-h2">@seoul_critic</text>
          <text x="110" y="20" class="callout">★★★★★ (5/5)</text>
          <text x="360" y="20" class="wf-text-body">2 days ago</text>
          <text x="15" y="38" class="wf-text-body" font-weight="600" fill="#f0f6fc">"A poignant portrait of duty versus conscience"</text>
          <text x="15" y="54" class="wf-text-body">The performance of the village headman creates an extraordinary...</text>
          <text x="15" y="68" class="callout" style="font-size: 8px;">14 Likes    3 Comments    Verified Review (Public)</text>
        </g>

        <!-- Review Card 2 (User's Own Review with Self-Delete Button) -->
        <g transform="translate(250, 430)">
          <rect width="455" height="75" class="wf-rect" />
          <text x="15" y="20" class="wf-text-h2">@minji_film (Your Review)</text>
          <text x="155" y="20" class="callout">★★★★★ (5/5)</text>
          <text x="360" y="20" class="wf-text-body">4 days ago</text>
          <text x="15" y="38" class="wf-text-body" font-weight="600" fill="#f0f6fc">"Sublime winter cinematography in Joseon"</text>
          <text x="15" y="54" class="wf-text-body">A tender and heartbreaking bond that defies the politics of the court...</text>
          <text x="15" y="68" class="callout" style="font-size: 8px;">9 Likes    1 Comment    Helpful (9)</text>
          <rect x="375" y="52" width="65" height="18" rx="3" fill="#450a0a" stroke="#f87171" stroke-width="1" />
          <text x="407" y="64" class="wf-btn-text" fill="#f87171" style="font-size: 8px;">Delete</text>
        </g>
        </g>
      </g>

      <!-- SCREEN 4: Add / Edit Movie Admin Form (Bottom Right) -->
      <g transform="translate(830, 620)">
        <text x="0" y="-8" class="screen-title">4. Add / Edit Movie Admin Form Wireframe (action=add)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=add</text>

        <!-- Card Container -->
        <g transform="translate(40, 55)">
          <rect width="650" height="440" class="wf-rect" />
          <text x="30" y="35" class="wf-text-h1">ADD / EDIT MOVIE ENTRY (ADMINISTRATOR)</text>
          <text x="30" y="55" class="wf-text-body">Fields marked with an asterisk (*) are mandatory and enforced via HTML5 and PHP PDO</text>

          <!-- Title Field -->
          <text x="30" y="90" class="wf-text-h2">Movie Title *:</text>
          <rect x="30" y="98" width="590" height="28" class="url-box" />
          <text x="40" y="116" class="url-text">Enter film title (e.g. Parasite)...</text>

          <!-- Genre Dropdown (Shortened label prevents collision!) -->
          <text x="30" y="150" class="wf-text-h2">Genre Category * (Dynamic):</text>
          <rect x="30" y="158" width="270" height="28" class="url-box" />
          <text x="40" y="176" class="url-text">-- Select Genre -- v</text>

          <!-- Critic Rating (Clear 10-point scale label!) -->
          <text x="330" y="150" class="wf-text-h2">Critic Rating (0.0 - 10.0 Scale) *:</text>
          <rect x="330" y="158" width="290" height="28" class="url-box" />
          <text x="340" y="176" class="url-text">9.0 (Editorial Scale 0.0 - 10.0)</text>

          <!-- Description -->
          <text x="30" y="210" class="wf-text-h2">Synopsis &amp; Plot Summary *:</text>
          <rect x="30" y="218" width="590" height="65" class="url-box" />
          <text x="40" y="238" class="url-text">Enter complete editorial synopsis, director details, and key themes...</text>

          <!-- File Upload -->
          <text x="30" y="305" class="wf-text-h2">Poster Image Upload (JPG, PNG, WebP - max 5MB):</text>
          <rect x="30" y="315" width="590" height="45" class="wf-img-box" />
          <text x="325" y="342" text-anchor="middle" class="callout">[ Choose File or Drag &amp; Drop Poster Image ]</text>

          <!-- Hidden CSRF Notice (No Unicode Emojis) -->
          <text x="30" y="380" class="callout" style="font-size: 8px;">Security Guard: Includes hidden input name="csrf_token" value="..." validated via hash_equals()</text>

          <!-- Buttons -->
          <rect x="30" y="395" width="140" height="32" class="wf-btn" />
          <text x="100" y="415" class="wf-btn-text">Save Movie Entry</text>

          <rect x="180" y="395" width="110" height="32" class="wf-btn-secondary" />
          <text x="235" y="415" class="wf-btn-text">Cancel / Return</text>
        </g>
      </g>

      <!-- ============================================== -->
      <!-- ROW 3: SCREEN 5 (Auth) & SCREEN 6 (Review Form) -->
      <!-- ============================================== -->

      <!-- SCREEN 5: Authentication Modal & Form (action=login / action=register) -->
      <g transform="translate(40, 1190)">
        <text x="0" y="-8" class="screen-title">5. Authentication &amp; Registration Modal Wireframe (action=login / register)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=login</text>

        <!-- Modal Dialog Box -->
        <g transform="translate(140, 60)">
          <rect width="450" height="430" class="wf-rect" stroke="#58a6ff" stroke-width="1.5" />

          <!-- Tabs: Login vs Register -->
          <rect x="30" y="25" width="190" height="34" class="wf-btn" />
          <text x="125" y="47" class="wf-btn-text">Sign In (Login)</text>
          <rect x="230" y="25" width="190" height="34" class="wf-btn-secondary" />
          <text x="325" y="47" class="wf-btn-text">Create Account (Register)</text>

          <text x="30" y="85" class="wf-text-h1">MEMBER AUTHENTICATION</text>
          <text x="30" y="102" class="wf-text-body">Access personalized watchlists, favorites, and community review posting</text>

          <!-- Input 1: Username -->
          <text x="30" y="130" class="wf-text-h2">Username or Email Address *:</text>
          <rect x="30" y="138" width="390" height="30" class="url-box" />
          <text x="42" y="158" class="url-text">Enter your username or registered email...</text>

          <!-- Input 2: Password -->
          <text x="30" y="195" class="wf-text-h2">Password *:</text>
          <rect x="30" y="203" width="390" height="30" class="url-box" />
          <text x="42" y="223" class="url-text">••••••••••••••••</text>

          <!-- Checkbox: Remember -->
          <rect x="30" y="248" width="14" height="14" rx="2" fill="#21262d" stroke="#58a6ff" />
          <text x="52" y="260" class="wf-text-body">Keep me signed in on this computer</text>

          <!-- Primary Submit Button -->
          <rect x="30" y="280" width="390" height="36" class="wf-btn" />
          <text x="225" y="303" class="wf-btn-text">Sign In to MovieReview</text>

          <!-- Security Specs Annotation -->
          <rect x="30" y="330" width="390" height="75" class="wf-img-box" />
          <text x="40" y="348" class="callout" style="font-size: 8.5px;">SECURITY &amp; STORAGE SPECIFICATIONS:</text>
          <text x="40" y="364" class="wf-text-body">• Passwords verified via password_verify() with Bcrypt (cost 10)</text>
          <text x="40" y="378" class="wf-text-body">• Flashed session validation error alert displayed on invalid credentials</text>
          <text x="40" y="392" class="wf-text-body">• Sets $_SESSION['user_id', 'username', 'role'] upon successful match</text>
        </g>
      </g>

      <!-- SCREEN 6: Write Community Review Form (action=review&id=1) -->
      <g transform="translate(830, 1190)">
        <text x="0" y="-8" class="screen-title">6. Write &amp; Submit Review Wireframe (action=review&amp;id=1)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=review&amp;id=1</text>

        <!-- Form Container -->
        <g transform="translate(40, 50)">
          <rect width="650" height="450" class="wf-rect" />
          <text x="30" y="30" class="wf-text-h1">AUTHOR A COMMUNITY REVIEW</text>
          <text x="30" y="48" class="callout">Target Film: The King's Warden (2026)  •  Drama</text>

          <!-- Star Rating Selector (1 to 5 scale) -->
          <text x="30" y="80" class="wf-text-h2">Your Rating Score (1 to 5 Stars) *:</text>
          <g transform="translate(30, 90)">
            <rect width="240" height="34" class="url-box" />
            <text x="15" y="23" font-size="16" fill="#e3b341">★ ★ ★ ★ ★</text>
            <text x="120" y="22" class="callout">5.0 / 5.0 (Masterpiece)</text>
          </g>

          <!-- Spoiler Flag Checkbox -->
          <g transform="translate(320, 95)">
            <rect width="16" height="16" rx="3" fill="#21262d" stroke="#f87171" />
            <text x="25" y="13" class="wf-text-h2" fill="#f87171">Spoiler Warning Flag (Will conceal review body)</text>
          </g>

          <!-- Review Title Input -->
          <text x="30" y="152" class="wf-text-h2">Review Headline / Summary Title *:</text>
          <rect x="30" y="160" width="590" height="28" class="url-box" />
          <text x="40" y="178" class="url-text">A tender, heartbreaking historical drama that defies court politics...</text>

          <!-- Review Content Textarea -->
          <text x="30" y="212" class="wf-text-h2">Review Details &amp; Critical Impression * (Min 20 characters):</text>
          <rect x="30" y="220" width="590" height="110" class="url-box" />
          <text x="40" y="240" class="url-text">Enter in-depth analysis of cinematography, performances, pacing, and emotional impact...</text>

          <!-- Moderation Workflow Notice -->
          <rect x="30" y="342" width="590" height="42" class="wf-img-box" />
          <text x="40" y="358" class="callout" style="font-size: 8.5px;">MODERATION POLICY:</text>
          <text x="40" y="372" class="wf-text-body">Submitted reviews are stored with status='pending' and queued for administrator inspection before public listing.</text>

          <!-- Action Buttons -->
          <rect x="30" y="398" width="160" height="32" class="wf-btn" />
          <text x="110" y="418" class="wf-btn-text">Submit Review for Approval</text>
          <rect x="205" y="398" width="100" height="32" class="wf-btn-secondary" />
          <text x="255" y="418" class="wf-btn-text">Cancel / Return</text>
        </g>
      </g>

      <!-- ============================================== -->
      <!-- ROW 4: SCREEN 7 (Account) & SCREEN 8 (Admin Mod) -->
      <!-- ============================================== -->

      <!-- SCREEN 7: Member Account Dashboard (action=account) -->
      <g transform="translate(40, 1750)">
        <text x="0" y="-8" class="screen-title">7. Member Account Dashboard Wireframe (action=account)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=account</text>

        <!-- Profile Top Bar -->
        <g transform="translate(25, 45)">
          <rect width="680" height="85" class="wf-rect" />
          <!-- Avatar placeholder -->
          <circle cx="45" cy="42" r="28" fill="#1e293b" stroke="#58a6ff" stroke-width="1.5" />
          <text x="45" y="47" text-anchor="middle" class="wf-text-h1" fill="#58a6ff">A</text>
          <text x="90" y="35" class="wf-text-h1">@alex_cinephile</text>
          <text x="90" y="52" class="callout">Role: Member  •  Registered: Jan 2026  •  Reviews: 3  •  Watchlist: 8</text>
          <text x="90" y="68" class="wf-text-body">Biography: Independent film enthusiast focusing on East Asian cinema and historical dramas.</text>
        </g>

        <!-- Genre Preference Tags (1NF/3NF junction user_favorite_genres) -->
        <g transform="translate(25, 140)">
          <text x="0" y="14" class="wf-text-h2">FAVORITE GENRES (3NF Junction):</text>
          <rect x="180" y="0" width="60" height="20" rx="3" fill="#312e81" stroke="#818cf8" /><text x="210" y="14" text-anchor="middle" class="badge-tag" fill="#c7d2fe">Drama ✓</text>
          <rect x="250" y="0" width="60" height="20" rx="3" fill="#312e81" stroke="#818cf8" /><text x="280" y="14" text-anchor="middle" class="badge-tag" fill="#c7d2fe">Action ✓</text>
          <rect x="320" y="0" width="60" height="20" rx="3" fill="#312e81" stroke="#818cf8" /><text x="350" y="14" text-anchor="middle" class="badge-tag" fill="#c7d2fe">Sci-Fi ✓</text>
          <rect x="390" y="0" width="85" height="20" class="wf-btn-secondary" /><text x="432" y="14" class="wf-btn-text">+ Edit Preferences</text>
        </g>

        <!-- Dashboard Content Tabs -->
        <g transform="translate(25, 175)">
          <rect x="0" y="0" width="115" height="28" class="wf-btn" style="fill: #e11d48; stroke: #f43f5e;" /><text x="57" y="18" class="wf-btn-text">Watchlist (8)</text>
          <rect x="125" y="0" width="115" height="28" class="wf-btn-secondary" /><text x="182" y="18" class="wf-btn-text">Favorites (12)</text>
          <rect x="250" y="0" width="125" height="28" class="wf-btn-secondary" /><text x="312" y="18" class="wf-btn-text">My Reviews (3)</text>
          <rect x="385" y="0" width="125" height="28" class="wf-btn-secondary" /><text x="447" y="18" class="wf-btn-text">My Comments (5)</text>
          <rect x="520" y="0" width="125" height="28" class="wf-btn-secondary" /><text x="582" y="18" class="wf-btn-text">Activity History</text>
        </g>

        <!-- Watchlist Cards Grid (3 cards preview) -->
        <g transform="translate(25, 215)">
          <?php for ($i = 0; $i < 3; $i++): 
              $cx = $i * 228;
          ?>
          <rect x="<?= $cx ?>" y="0" width="220" height="135" class="wf-rect" />
          <rect x="<?= $cx + 8 ?>" y="8" width="60" height="119" class="wf-img-box" />
          <text x="<?= $cx + 76 ?>" y="26" class="wf-text-h2">Watchlist Item <?= $i + 1 ?></text>
          <text x="<?= $cx + 76 ?>" y="42" class="callout" style="font-size: 8px;">Critic: 9.<?= 5 - $i ?> / 10</text>
          <text x="<?= $cx + 76 ?>" y="58" class="wf-text-body" style="font-size: 7.5px;">Added: 3 days ago</text>
          <rect x="<?= $cx + 76 ?>" y="72" width="65" height="20" class="wf-btn-secondary" /><text x="<?= $cx + 108 ?>" y="85" class="wf-btn-text" style="font-size: 7.5px;">View</text>
          <rect x="<?= $cx + 76 ?>" y="98" width="65" height="20" class="wf-btn" style="fill: #7f1d1d; stroke: #991b1b;" /><text x="<?= $cx + 108 ?>" y="111" class="wf-btn-text" style="font-size: 7.5px;">Remove</text>
          <?php endfor; ?>
        </g>

        <!-- Submitted Reviews Status Summary -->
        <g transform="translate(25, 365)">
          <text x="0" y="14" class="wf-text-h2">MY RECENT REVIEWS STATUS:</text>
          <rect x="0" y="24" width="680" height="115" class="wf-rect" />
          <text x="15" y="44" class="wf-text-h2">1. The King's Warden (2026)</text>
          <text x="220" y="44" class="callout">★★★★★</text>
          <rect x="290" y="32" width="75" height="18" rx="3" fill="#065f46" stroke="#10b981" /><text x="327" y="45" text-anchor="middle" class="badge-tag" fill="#a7f3d0">ACCEPTED</text>
          <text x="375" y="44" class="wf-text-body">Published live • 14 likes • 3 comments</text>
          <rect x="605" y="32" width="60" height="18" rx="3" fill="#450a0a" stroke="#f87171" stroke-width="1" />
          <text x="635" y="44" class="wf-btn-text" fill="#f87171" style="font-size: 8px;">Delete</text>

          <line x1="15" y1="58" x2="665" y2="58" stroke="#30363d" stroke-width="1" />

          <text x="15" y="78" class="wf-text-h2">2. Project Y (2026)</text>
          <text x="220" y="78" class="callout">★★★★☆</text>
          <rect x="290" y="66" width="75" height="18" rx="3" fill="#78350f" stroke="#f59e0b" /><text x="327" y="79" text-anchor="middle" class="badge-tag" fill="#fef3c7">PENDING</text>
          <text x="375" y="78" class="wf-text-body">Queued in moderation desk • Visible only to author</text>
          <rect x="605" y="66" width="60" height="18" rx="3" fill="#450a0a" stroke="#f87171" stroke-width="1" />
          <text x="635" y="78" class="wf-btn-text" fill="#f87171" style="font-size: 8px;">Delete</text>
        </g>
      </g>

      <!-- SCREEN 8: Review & Comment Moderation Desk (action=manageReviews) -->
      <g transform="translate(830, 1750)">
        <text x="0" y="-8" class="screen-title">8. Review Moderation Desk Wireframe (action=manageReviews)</text>
        <rect width="730" height="520" class="canvas-border" />
        <rect width="730" height="32" class="browser-bar" />
        <circle cx="20" cy="16" r="4.5" class="dot-red" /><circle cx="34" cy="16" r="4.5" class="dot-yellow" /><circle cx="48" cy="16" r="4.5" class="dot-green" />
        <rect x="70" y="7" width="380" height="18" class="url-box" />
        <text x="80" y="20" class="url-text">http://localhost/COMP1841/coursework/index.php?action=manageReviews</text>

        <!-- KPI Metric Cards -->
        <g transform="translate(20, 45)">
          <rect x="0" y="0" width="165" height="52" class="wf-rect" />
          <text x="15" y="22" class="wf-text-body">PENDING REVIEW</text>
          <text x="15" y="44" class="wf-text-h1" fill="#f59e0b">4 Records</text>

          <rect x="175" y="0" width="165" height="52" class="wf-rect" />
          <text x="15" y="22" class="wf-text-body">ACCEPTED (LIVE)</text>
          <text x="15" y="44" class="wf-text-h1" fill="#10b981">38 Published</text>

          <rect x="350" y="0" width="165" height="52" class="wf-rect" />
          <text x="15" y="22" class="wf-text-body">REJECTED</text>
          <text x="15" y="44" class="wf-text-h1" fill="#ef4444">2 Rejected</text>

          <rect x="525" y="0" width="165" height="52" class="wf-rect" />
          <text x="15" y="22" class="wf-text-body">TOTAL SUBMISSIONS</text>
          <text x="15" y="44" class="wf-text-h1" fill="#58a6ff">44 Lifetime</text>
        </g>

        <!-- Filter Tabs & Search Bar -->
        <g transform="translate(20, 108)">
          <rect x="0" y="0" width="60" height="24" class="wf-btn" /><text x="30" y="16" class="wf-btn-text">All</text>
          <rect x="68" y="0" width="85" height="24" class="wf-btn-secondary" /><text x="110" y="16" class="wf-btn-text">Pending (4)</text>
          <rect x="160" y="0" width="85" height="24" class="wf-btn-secondary" /><text x="202" y="16" class="wf-btn-text">Accepted</text>
          <rect x="252" y="0" width="85" height="24" class="wf-btn-secondary" /><text x="294" y="16" class="wf-btn-text">Rejected</text>

          <rect x="420" y="0" width="270" height="24" class="url-box" />
          <text x="430" y="16" class="url-text">Filter reviews by author or movie...</text>
        </g>

        <!-- Moderation Data Table -->
        <g transform="translate(20, 142)">
          <rect width="690" height="225" class="wf-rect" />
          <!-- Header -->
          <rect width="690" height="24" fill="#161b22" />
          <text x="12" y="16" class="wf-text-h2">Reviewer</text>
          <text x="110" y="16" class="wf-text-h2">Target Movie</text>
          <text x="240" y="16" class="wf-text-h2">Rating</text>
          <text x="300" y="16" class="wf-text-h2">Headline Excerpt</text>
          <text x="490" y="16" class="wf-text-h2">Status</text>
          <text x="560" y="16" class="wf-text-h2">Moderator Action</text>

          <!-- Row 1: Pending review with Accept / Reject / Delete -->
          <g transform="translate(0, 26)">
            <rect width="690" height="42" fill="#151e2e" />
            <text x="12" y="24" class="wf-text-h2" fill="#58a6ff">@filmfan99</text>
            <text x="110" y="24" class="wf-text-body">The King's Warden</text>
            <text x="240" y="24" class="callout">★★★★★</text>
            <text x="300" y="24" class="wf-text-body">"Extraordinary costume design..."</text>
            <rect x="490" y="12" width="55" height="18" rx="3" fill="#78350f" /><text x="517" y="25" text-anchor="middle" class="badge-tag" fill="#fde68a">PENDING</text>
            <!-- Actions -->
            <rect x="560" y="11" width="38" height="20" class="wf-btn" /><text x="579" y="24" class="wf-btn-text" style="font-size: 8px;">Accept</text>
            <rect x="602" y="11" width="38" height="20" class="wf-btn-secondary" /><text x="621" y="24" class="wf-btn-text" style="font-size: 8px;">Reject</text>
            <rect x="644" y="11" width="38" height="20" class="wf-btn" style="fill: #b91c1c;" /><text x="663" y="24" class="wf-btn-text" style="font-size: 8px;">Del</text>
          </g>

          <!-- Row 2: Accepted review -->
          <g transform="translate(0, 70)">
            <rect width="690" height="42" fill="#111827" />
            <text x="12" y="24" class="wf-text-h2" fill="#58a6ff">@seoul_critic</text>
            <text x="110" y="24" class="wf-text-body">The King's Warden</text>
            <text x="240" y="24" class="callout">★★★★★</text>
            <text x="300" y="24" class="wf-text-body">"Poignant duty versus conscience..."</text>
            <rect x="490" y="12" width="55" height="18" rx="3" fill="#065f46" /><text x="517" y="25" text-anchor="middle" class="badge-tag" fill="#a7f3d0">ACCEPTED</text>
            <rect x="644" y="11" width="38" height="20" class="wf-btn" style="fill: #b91c1c;" /><text x="663" y="24" class="wf-btn-text" style="font-size: 8px;">Del</text>
          </g>
        </g>

        <!-- Comments Moderation Sub-Section (Addressing Comment Removal) -->
        <g transform="translate(20, 380)">
          <text x="0" y="14" class="wf-text-h2">THREADED COMMENT MODERATION (REVIEW_COMMENTS):</text>
          <rect x="0" y="24" width="690" height="100" class="wf-rect" />
          <text x="15" y="46" class="wf-text-body">Comment #14 by @troll_user on Review #1: "Inappropriate spam comment..."</text>
          <rect x="580" y="32" width="95" height="22" class="wf-btn" style="fill: #b91c1c; stroke: #ef4444;" />
          <text x="627" y="47" class="wf-btn-text">Delete Comment</text>

          <line x1="15" y1="62" x2="675" y2="62" stroke="#30363d" stroke-width="1" />

          <text x="15" y="82" class="wf-text-body">Comment #15 by @valid_user on Review #1: "Totally agree with your point on pacing."</text>
          <rect x="580" y="68" width="95" height="22" class="wf-btn" style="fill: #b91c1c; stroke: #ef4444;" />
          <text x="627" y="83" class="wf-btn-text">Delete Comment</text>
          <text x="15" y="112" class="callout" style="font-size: 8px;">* Admin executes action=deleteReviewComment to remove abusive replies without impacting 3NF integrity</text>
        </g>
      </g>

    </svg>
    <?php
    $svg = ob_get_clean();
    file_put_contents(__DIR__ . '/wireframes_desktop.svg', $svg);
    echo "Desktop Wireframes SVG created with 8 complete architectural screens (" . strlen($svg) . " bytes)\n";
}

function generateMobileWireframes() {
    $width = 1400;
    $height = 980;

    ob_start();
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    ?>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 <?= $width ?> <?= $height ?>" width="<?= $width ?>" height="<?= $height ?>">
      <defs>
        <style>
          @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap');
          .bg { fill: #0d1117; }
          .phone-frame { fill: #161b22; stroke: #30363d; stroke-width: 3; rx: 36; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.6)); }
          .phone-notch { fill: #0d1117; rx: 10; }
          .screen-title { font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700; fill: #58a6ff; letter-spacing: 0.5px; text-anchor: middle; }
          .wf-rect { fill: #21262d; stroke: #30363d; stroke-width: 1; rx: 6; }
          .wf-img-box { fill: #1c2128; stroke: #484f58; stroke-dasharray: 4,4; stroke-width: 1.2; rx: 4; }
          .wf-text-h1 { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 700; fill: #f0f6fc; }
          .wf-text-h2 { font-family: 'Inter', sans-serif; font-size: 10.5px; font-weight: 600; fill: #c9d1d9; }
          .wf-text-body { font-family: 'Inter', sans-serif; font-size: 9px; fill: #8b949e; }
          .wf-btn { rx: 4; fill: #238636; stroke: #2ea043; stroke-width: 1; }
          .wf-btn-secondary { rx: 4; fill: #21262d; stroke: #30363d; stroke-width: 1; }
          .wf-btn-text { font-family: 'Inter', sans-serif; font-size: 8.5px; font-weight: 600; fill: #ffffff; text-anchor: middle; }
          .callout { font-family: 'Inter', sans-serif; font-size: 8.5px; fill: #d29922; font-weight: 600; }
          .bottom-bar { fill: #161b22; stroke: #30363d; stroke-width: 1; }
        </style>
      </defs>

      <rect width="100%" height="100%" class="bg" />

      <!-- Title (No Unicode Emojis for PDF / Word compatibility) -->
      <g transform="translate(50, 40)">
        <text x="0" y="0" font-family="'Inter', sans-serif" font-size="24" font-weight="700" fill="#f0f6fc">Mobile Responsive Wireframe Blueprints (375px Viewport)</text>
        <text x="0" y="22" font-family="'Inter', sans-serif" font-size="12" fill="#8b949e">Adaptive Layouts • Thumb-Friendly Touch Targets • Off-Canvas Drawer • Responsive Bottom Bar</text>
      </g>

      <!-- PHONE 1: Mobile Home View -->
      <g transform="translate(70, 90)">
        <text x="180" y="-12" class="screen-title">1. Mobile Home View</text>
        <rect width="360" height="780" class="phone-frame" />
        <!-- Notch -->
        <rect x="110" y="10" width="140" height="20" class="phone-notch" />
        <circle cx="230" cy="20" r="4" fill="#1f2937" />

        <!-- Header -->
        <g transform="translate(20, 45)">
          <text x="0" y="20" class="callout" style="font-size: 16px;">[=]</text>
          <text x="35" y="20" class="wf-text-h1" fill="#58a6ff">MOVIEREVIEW</text>
          <text x="290" y="20" class="callout" style="font-size: 11px;">Search</text>
        </g>

        <!-- Hero Card (16:9) -->
        <g transform="translate(20, 85)">
          <rect width="320" height="150" class="wf-img-box" />
          <line x1="0" y1="0" x2="320" y2="150" stroke="#484f58" stroke-width="1" />
          <line x1="0" y1="150" x2="320" y2="0" stroke="#484f58" stroke-width="1" />
          <text x="160" y="80" text-anchor="middle" class="callout">[HERO 16:9 BANNER]</text>
        </g>

        <!-- Hero Title & Buttons -->
        <g transform="translate(20, 250)">
          <text x="0" y="15" class="wf-text-h1">The King's Warden (2026)</text>
          <text x="0" y="32" class="callout">Critic: 9.6 / 10 • Joseon Drama • 118 min</text>
          <rect x="0" y="45" width="150" height="28" class="wf-btn" />
          <text x="75" y="63" class="wf-btn-text">Play Trailer</text>
          <rect x="160" y="45" width="160" height="28" class="wf-btn-secondary" />
          <text x="240" y="63" class="wf-btn-text">+ Add to Watchlist</text>
        </g>

        <!-- Section: Featured Row -->
        <g transform="translate(20, 345)">
          <text x="0" y="15" class="wf-text-h2">FEATURED FILMS</text>
          <rect x="0" y="25" width="150" height="180" class="wf-rect" />
          <rect x="8" y="33" width="134" height="95" class="wf-img-box" />
          <text x="75" y="85" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>
          <text x="8" y="145" class="wf-text-h2" style="font-size: 9.5px;">HUMINT (2026)</text>
          <text x="8" y="160" class="callout" style="font-size: 8px;">Critic: 9.0 • Action</text>

          <rect x="165" y="25" width="155" height="180" class="wf-rect" />
          <rect x="173" y="33" width="139" height="95" class="wf-img-box" />
          <text x="242" y="85" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>
          <text x="173" y="145" class="wf-text-h2" style="font-size: 9.5px;">Project Y (2026)</text>
          <text x="173" y="160" class="callout" style="font-size: 8px;">Critic: 8.8 • Crime</text>
        </g>

        <!-- Latest Review excerpt -->
        <g transform="translate(20, 570)">
          <text x="0" y="15" class="wf-text-h2">LATEST COMMUNITY VOICE</text>
          <rect x="0" y="25" width="320" height="90" class="wf-rect" />
          <text x="12" y="45" class="wf-text-h2">@minji_film on "Pavane"</text>
          <text x="12" y="60" class="callout">★★★★★ (5/5)</text>
          <text x="12" y="75" class="wf-text-body">"An intensely poetic study of urban solace..."</text>
          <text x="12" y="95" class="callout" style="font-size: 7.5px;">14 Likes • 3 Comments</text>
        </g>

        <!-- Bottom Tab Bar -->
        <g transform="translate(0, 715)">
          <rect width="360" height="65" class="bottom-bar" />
          <text x="45" y="35" text-anchor="middle" class="callout">Home</text>
          <text x="135" y="35" text-anchor="middle" class="wf-text-body">Catalog</text>
          <text x="225" y="35" text-anchor="middle" class="wf-text-body">Favorites</text>
          <text x="315" y="35" text-anchor="middle" class="wf-text-body">Account</text>
        </g>
      </g>

      <!-- PHONE 2: Mobile Catalog / Search View -->
      <g transform="translate(520, 90)">
        <text x="180" y="-12" class="screen-title">2. Mobile Catalog &amp; Filter View</text>
        <rect width="360" height="780" class="phone-frame" />
        <rect x="110" y="10" width="140" height="20" class="phone-notch" />
        <circle cx="230" cy="20" r="4" fill="#1f2937" />

        <!-- Header -->
        <g transform="translate(20, 45)">
          <text x="0" y="20" class="callout" style="font-size: 16px;">[=]</text>
          <text x="35" y="20" class="wf-text-h1" fill="#58a6ff">MOVIE CATALOG</text>
          <text x="295" y="20" class="callout" style="font-size: 11px;">Filter</text>
        </g>

        <!-- Mobile Search Input -->
        <g transform="translate(20, 85)">
          <rect width="320" height="34" class="wf-rect" />
          <text x="15" y="22" class="url-text" font-size="11">Search title, cast, keyword...</text>
        </g>

        <!-- Filter Pill Chips -->
        <g transform="translate(20, 130)">
          <rect x="0" y="0" width="60" height="24" class="wf-btn" /><text x="30" y="16" class="wf-btn-text">All</text>
          <rect x="68" y="0" width="70" height="24" class="wf-btn-secondary" /><text x="103" y="16" class="wf-btn-text">Drama</text>
          <rect x="146" y="0" width="70" height="24" class="wf-btn-secondary" /><text x="181" y="16" class="wf-btn-text">Action</text>
          <rect x="224" y="0" width="70" height="24" class="wf-btn-secondary" /><text x="259" y="16" class="wf-btn-text">Horror</text>
        </g>

        <!-- Stacked Card 1 -->
        <g transform="translate(20, 170)">
          <rect width="320" height="110" class="wf-rect" />
          <rect x="10" y="10" width="65" height="90" class="wf-img-box" />
          <text x="42" y="60" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>
          <text x="85" y="28" class="wf-text-h1">The King's Warden</text>
          <text x="85" y="44" class="callout">Critic: 9.6 • Drama (2026)</text>
          <text x="85" y="60" class="wf-text-body">Joseon mountain exile drama...</text>
          <rect x="85" y="72" width="100" height="24" class="wf-btn-secondary" />
          <text x="135" y="88" class="wf-btn-text">View Movie -></text>
        </g>

        <!-- Stacked Card 2 -->
        <g transform="translate(20, 290)">
          <rect width="320" height="110" class="wf-rect" />
          <rect x="10" y="10" width="65" height="90" class="wf-img-box" />
          <text x="42" y="60" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>
          <text x="85" y="28" class="wf-text-h1">HUMINT</text>
          <text x="85" y="44" class="callout">Critic: 9.0 • Action (2026)</text>
          <text x="85" y="60" class="wf-text-body">Vladivostok subzero intelligence...</text>
          <rect x="85" y="72" width="100" height="24" class="wf-btn-secondary" />
          <text x="135" y="88" class="wf-btn-text">View Movie -></text>
        </g>

        <!-- Stacked Card 3 -->
        <g transform="translate(20, 410)">
          <rect width="320" height="110" class="wf-rect" />
          <rect x="10" y="10" width="65" height="90" class="wf-img-box" />
          <text x="42" y="60" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>
          <text x="85" y="28" class="wf-text-h1">Project Y</text>
          <text x="85" y="44" class="callout">Critic: 8.8 • Crime (2026)</text>
          <text x="85" y="60" class="wf-text-body">Gangnam underworld gold heist...</text>
          <rect x="85" y="72" width="100" height="24" class="wf-btn-secondary" />
          <text x="135" y="88" class="wf-btn-text">View Movie -></text>
        </g>

        <!-- Mobile Pagination -->
        <g transform="translate(20, 540)">
          <rect x="0" y="0" width="90" height="30" class="wf-btn-secondary" />
          <text x="45" y="19" class="wf-btn-text">« Prev</text>
          <text x="160" y="19" text-anchor="middle" class="wf-text-body">Page 1 of 3</text>
          <rect x="230" y="0" width="90" height="30" class="wf-btn-secondary" />
          <text x="275" y="19" class="wf-btn-text">Next »</text>
        </g>

        <!-- Bottom Tab Bar -->
        <g transform="translate(0, 715)">
          <rect width="360" height="65" class="bottom-bar" />
          <text x="45" y="35" text-anchor="middle" class="wf-text-body">Home</text>
          <text x="135" y="35" text-anchor="middle" class="callout">Catalog</text>
          <text x="225" y="35" text-anchor="middle" class="wf-text-body">Favorites</text>
          <text x="315" y="35" text-anchor="middle" class="wf-text-body">Account</text>
        </g>
      </g>

      <!-- PHONE 3: Mobile Detail & Review View -->
      <g transform="translate(970, 90)">
        <text x="180" y="-12" class="screen-title">3. Mobile Movie Detail &amp; Review View</text>
        <rect width="360" height="780" class="phone-frame" />
        <rect x="110" y="10" width="140" height="20" class="phone-notch" />
        <circle cx="230" cy="20" r="4" fill="#1f2937" />

        <!-- Header -->
        <g transform="translate(20, 45)">
          <text x="0" y="20" class="callout" style="font-size: 14px;">« Back</text>
          <text x="140" y="20" class="wf-text-h1" fill="#58a6ff">DETAILS</text>
          <text x="280" y="20" class="callout" style="font-size: 11px;">Fav</text>
        </g>

        <!-- Poster & Title -->
        <g transform="translate(20, 85)">
          <rect width="110" height="150" class="wf-img-box" />
          <text x="55" y="80" text-anchor="middle" class="callout" style="font-size: 7px;">[POSTER]</text>

          <g transform="translate(125, 0)">
            <text x="0" y="18" class="wf-text-h1" font-size="13">The King's Warden</text>
            <text x="0" y="36" class="callout">Critic: 9.6 / 10</text>
            <text x="0" y="52" class="wf-text-body">Drama • 2026 • 118 min</text>
            <rect x="0" y="70" width="180" height="26" class="wf-btn" />
            <text x="90" y="87" class="wf-btn-text">Play Trailer</text>
            <rect x="0" y="104" width="180" height="26" class="wf-btn-secondary" />
            <text x="90" y="121" class="wf-btn-text">+ Add to Watchlist</text>
          </g>
        </g>

        <!-- Synopsis -->
        <g transform="translate(20, 255)">
          <text x="0" y="15" class="wf-text-h2">SYNOPSIS</text>
          <text x="0" y="32" class="wf-text-body">In Joseon-era Yeongwol, village headman Eom</text>
          <text x="0" y="45" class="wf-text-body">Heung-do reluctantly guards deposed King Danjong...</text>
        </g>

        <!-- Sticky CTA Button -->
        <g transform="translate(20, 320)">
          <rect width="320" height="34" class="wf-btn" style="fill: #d29922; stroke: #e3b341;" />
          <text x="160" y="21" class="wf-btn-text" font-size="11">Write Community Review</text>
        </g>

        <!-- Reviews List -->
        <g transform="translate(20, 375)">
          <text x="0" y="15" class="wf-text-h2">COMMUNITY REVIEWS (38)</text>

          <!-- Single Review Card -->
          <rect x="0" y="25" width="320" height="95" class="wf-rect" />
          <text x="10" y="44" class="wf-text-h2">@seoul_critic</text>
          <text x="95" y="44" class="callout">★★★★★</text>
          <text x="10" y="60" class="wf-text-body" font-weight="600" fill="#f0f6fc">"Poignant duty vs conscience"</text>
          <text x="10" y="74" class="wf-text-body">Extraordinary quiet emotional defiance...</text>
          <text x="10" y="95" class="callout" style="font-size: 7.5px;">14 Likes • 3 Replies</text>

          <!-- Single Review Card 2 (Own Review with Delete Action) -->
          <rect x="0" y="130" width="320" height="95" class="wf-rect" />
          <text x="10" y="149" class="wf-text-h2">@minji_film (Your Review)</text>
          <text x="145" y="149" class="callout">★★★★★</text>
          <text x="10" y="165" class="wf-text-body" font-weight="600" fill="#f0f6fc">"Sublime winter cinematography"</text>
          <text x="10" y="179" class="wf-text-body">Tender bond across court politics...</text>
          <text x="10" y="200" class="callout" style="font-size: 7.5px;">9 Likes • 1 Reply</text>
          <rect x="240" y="190" width="70" height="22" rx="3" fill="#450a0a" stroke="#f87171" stroke-width="1" />
          <text x="275" y="204" class="wf-btn-text" fill="#f87171" style="font-size: 8px;">Delete</text>
        </g>

        <!-- Bottom Tab Bar -->
        <g transform="translate(0, 715)">
          <rect width="360" height="65" class="bottom-bar" />
          <text x="45" y="35" text-anchor="middle" class="wf-text-body">Home</text>
          <text x="135" y="35" text-anchor="middle" class="callout">Catalog</text>
          <text x="225" y="35" text-anchor="middle" class="wf-text-body">Favorites</text>
          <text x="315" y="35" text-anchor="middle" class="wf-text-body">Account</text>
        </g>
      </g>
    </svg>
    <?php
    $svg = ob_get_clean();
    file_put_contents(__DIR__ . '/wireframes_mobile.svg', $svg);
    echo "Mobile Wireframes SVG created (" . strlen($svg) . " bytes)\n";
}

generateDesktopWireframes();
generateMobileWireframes();
?>
