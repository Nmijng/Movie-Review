# UI/UX Wireframe Specifications & Blueprint Designs
**Module:** COMP1841 Web Programming 1  
**Project:** MovieReview CRUD & Community Platform  
**Target Viewports:** Desktop (1280px+), Tablet (768px - 1024px), Mobile (375px - 480px)  
**Design System:** Modern Cinema Dark Theme (`#0b0f19` background, `#111827` surface, `#f43f5e` / `#e11d48` cinema rose/pink accents, `#fbbf24` amber stars)  

---

## 1. Design Principles & Accessibility (WCAG 2.1 AA)

1. **Typographic Hierarchy:** Modern sans-serif stack (`Inter`, system UI font) with clearly graduated headings (`h1`: 28-34px, `h2`: 22-26px, `h3`: 18-20px, body: 14-16px, captions: 12-13px).
2. **Colour Contrast & Readability:** Text-to-background contrast exceeds WCAG AA requirements (> 4.5:1 for normal text, > 3:1 for large text) utilizing dynamic pink accent tones (`#f43f5e`) against obsidian canvas (`#0b0f19`).
3. **Form Accessibility & UX:** Explicit `<label for="...">` associations, HTML5 semantic validation (`required`, `type="email"`, `min`, `max`), clear visual focus outlines (`:focus-visible`), and ARIA live regions for server flash alerts (`role="alert"`, `role="status"`).
4. **Responsive Layout Grid & Mobile Collapsing Navbar:** Built using a 12-column flexible CSS Grid paired with Flexbox. When viewport narrows below 768px, horizontal navigation automatically morphs into a hamburger drawer preventing overflow or item loss.

---

## 2. Low-to-Mid Fidelity Wireframe Blueprints

### Wireframe 1: Home / Landing Page (`index.php?action=home`)
*Purpose:* Provides an immersive gateway to featured movies, curated cinema collections, classic retrospectives, and the latest community reviews.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Discover]  [Actors]  [Contact]      [Search...] [Login] [Reg] |
+---------------------------------------------------------------------------------------------------------+
|                                                                                                         |
|  +---------------------------------------------------------------------------------------------------+  |
|  | [HERO POSTER BANNER - THE KING'S WARDEN]                                                          |  |
|  |                                                                                                   |  |
|  | ★ 9.6 / 10  |  Joseon Dynasty Drama  |  2026                                                      |  |
|  | "In Joseon-era Yeongwol, village headman Eom Heung-do reluctantly guards deposed King Danjong..."   |  |
|  |                                                                                                   |  |
|  | [ > Watch Trailer ]     [ + Add to Watchlist ]     [ Read Full Reviews ]                           |  |
|  +---------------------------------------------------------------------------------------------------+  |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  FEATURED REVIEWS & CRITIC PICKS                                          [View All Catalog ->]         |
|  -----------------------------------------------------------------------------------------------------  |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|  | [Poster Img]      |  | [Poster Img]      |  | [Poster Img]      |  | [Poster Img]      |             |
|  |                   |  |                   |  |                   |  |                   |             |
|  | The King's Warden |  | HUMINT            |  | Project Y         |  | Pavane            |             |
|  | ★ 9.6 | Drama     |  | ★ 9.0 | Action    |  | ★ 8.8 | Crime     |  | ★ 8.6 | Romance   |             |
|  | [View Details]    |  | [View Details]    |  | [View Details]    |  | [View Details]    |             |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  CLASSIC CINEMA REVISITED (PREVIOUS ERA HIGHLIGHTS)                                                     |
|  -----------------------------------------------------------------------------------------------------  |
|  +-------------------------------------------------+  +-------------------------------------------------+  |
|  | [POSTER]  THE DARK KNIGHT (2008) • 9.0 ★        |  | [POSTER]  INCEPTION (2010) • 8.8 ★              |  |
|  |           Genre: Action, Crime, Thriller        |  |           Genre: Sci-Fi, Action, Adventure      |  |
|  |           "When the menace known as the Joker   |  |           "A thief who steals corporate secrets |  |
|  |            wreaks havoc and chaos on Gotham..." |  |            through the use of dream-sharing..." |  |
|  |           [ Explore Reviews ]                   |  |           [ Explore Reviews ]                   |  |
|  +-------------------------------------------------+  +-------------------------------------------------+  |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  LATEST COMMUNITY VOICES                                                                                |
|  -----------------------------------------------------------------------------------------------------  |
|  +---------------------------------------------+   +---------------------------------------------+      |
|  | @minji_film on "Pavane"                     |   | @seoul_critic on "The King's Warden"        |      |
|  | ★★★★★ (5/5) • Verified Reviewer             |   | ★★★★★ (5/5) • Verified Reviewer             |      |
|  | "An intensely poetic study of urban solace... |   | "A masterclass in quiet emotional defiance...|      |
|  | [❤ 14 Likes]  [💬 3 Comments]  [Read More]   |   | [❤ 28 Likes]  [💬 7 Comments]  [Read More]   |      |
|  +---------------------------------------------+   +---------------------------------------------+      |
|                                                                                                         |
+---------------------------------------------------------------------------------------------------------+
| © 2026 MovieReview CRUD System | COMP1841 Coursework | Built with PHP PDO & MySQL InnoDB | [Top ^]      |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 2: Movie Catalog & Filter Page (`index.php?action=games` / `action=list`)
*Purpose:* Core searchable, filterable catalog listing all movie entries with instant visual feedback and pagination.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog*]  [Discover]  [Actors]  [Contact]   [Search...] [player v]       |
+---------------------------------------------------------------------------------------------------------+
|  Breadcrumbs: Home > Movie Catalog                                             [ + Add New Movie (Admin)|
|                                                                                                         |
|  FILTERS & SEARCH CONTROLS                                                                              |
|  +---------------------------------------------------------------------------------------------------+  |
|  |  Search Title/Desc: [ Parasite_____________ ]   Genre: [ Drama         v ]   Sort: [ Highest Rated v ]|
|  |  Layout: [ [Grid] | [List] ]                     [ Reset Filters ]            Showing 1-12 of 24     |
|  +---------------------------------------------------------------------------------------------------+  |
|                                                                                                         |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|  | [POSTER IMAGE]    |  | [POSTER IMAGE]    |  | [POSTER IMAGE]    |  | [POSTER IMAGE]    |             |
|  |                   |  |                   |  |                   |  |                   |             |
|  | Inception         |  | The Dark Knight   |  | Interstellar      |  | Parasite          |             |
|  | Genre: Sci-Fi     |  | Genre: Action     |  | Genre: Sci-Fi     |  | Genre: Drama      |             |
|  | ★ 8.8 / 10        |  | ★ 9.0 / 10        |  | ★ 8.6 / 10        |  | ★ 8.5 / 10        |             |
|  | [View] [❤ Fav]    |  | [View] [❤ Fav]    |  | [View] [❤ Fav]    |  | [View] [❤ Fav]    |             |
|  | (Edit | Del)*     |  | (Edit | Del)*     |  | (Edit | Del)*     |  | (Edit | Del)*     |             |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|                                                                                                         |
|  PAGINATION CONTROLS:                                                                                   |
|                   [ << Previous ]   [ 1 ]   [ [2] ]   [ 3 ]   [ Next >> ]                               |
+---------------------------------------------------------------------------------------------------------+
| © 2026 MovieReview Platform • Showing data populated via PDO JOIN across movies & genres tables        |
+---------------------------------------------------------------------------------------------------------+
*(Edit | Del) and (+ Add New Movie) visible only when logged in as Administrator (`admin`).
```

---

### Wireframe 3: Movie Detail & Review Page (`index.php?action=detail&id=X`)
*Purpose:* Displays exhaustive movie metadata, YouTube trailer embed trigger, cast & character carousel, 5-star rating breakdown, and moderated user reviews with self-delete capability.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Discover]  [Actors]  [Contact]      [Search...] [player v]    |
+---------------------------------------------------------------------------------------------------------+
|  < Back to Catalog                                                                                      |
|                                                                                                         |
|  +-------------------+  +----------------------------------------------------------------------------+  |
|  |                   |  | THE KING'S WARDEN (2026)                                                   |  |
|  |  [POSTER IMAGE]   |  | Genre: [ Drama ]  •  Duration: 118 min  •  Language: Korean (EN Subs)      |  |
|  |                   |  | Editorial Rating: ★ 9.6 / 10   |   Community Score: ★ 4.8 / 5 (38 Reviews)   |  |
|  |                   |  |                                                                            |  |
|  |                   |  | CAST & CHARACTERS:                                                         |  |
|  |                   |  | [Song Kang-ho] (Heung-do) • [Lee Byung-hun] (Kim) • [Jeon Do-yeon] (Park)  |  |
|  |                   |  |                                                                            |  |
|  |                   |  | SYNOPSIS:                                                                  |  |
|  |                   |  | In Joseon-era Yeongwol, village headman Eom Heung-do reluctantly guards...  |  |
|  |                   |  |                                                                            |  |
|  | [ > Play Trailer] |  | [ ❤ Saved in Favorites ]   [ + Add to Watchlist ]   [ ✍ Write a Review ]   |  |
|  |                   |  | (Admin Controls: [ ✏ Edit Movie ]   [ 🗑 Delete Movie ])                    |  |
|  +-------------------+  +----------------------------------------------------------------------------+  |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  COMMUNITY REVIEWS & RATINGS DISTRIBUTION (38 Verified Reviews)                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  RATING BREAKDOWN:                                                                                      |
|  5 Stars: [████████████████████████████████████] 82% (31)                                               |
|  4 Stars: [████████                            ] 15% (6)                                                |
|  3 Stars: [█                                   ]  3% (1)                                                |
|  2 Stars: [                                    ]  0% (0)                                                |
|  1 Star:  [                                    ]  0% (0)                                                |
|                                                                                                         |
|  +---------------------------------------------------------------------------------------------------+  |
|  | @minji_film (Your Review)  ★★★★★ (5/5)  •  4 days ago  •  [Verified Member]    [Status: Accepted]  |  |
|  | TITLE: "Sublime winter cinematography in Joseon"                                                  |  |
|  | "A tender and heartbreaking bond that defies the politics of the royal court..."                  |  |
|  |                                                                                                   |  |
|  | [ ❤ Liked (9) ]   [ 💬 1 Comment ]   [ Helpful (9) ]   [ 🚩 Report ]   [ 🗑 Delete Review ]          |  |
|  |                                                                                                   |  |
|  |   ↳ @seoul_critic: "Completely agree with your analysis on the snow scene!" [ 🗑 Delete ]          |  |
|  |   ↳ [ Write a reply comment...                                                ] [ Post Reply ]    |  |
|  +---------------------------------------------------------------------------------------------------+  |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 4: Add / Edit Movie Admin Form (`action=add` / `action=edit&id=X`)
*Purpose:* Form allowing administrators to insert or update movie records with image upload handling and server-side validation.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Manage Reviews]  [Messages]             [Logged as: admin]  |
+---------------------------------------------------------------------------------------------------------+
|  Admin Panel > Add New Movie                                                                            |
|                                                                                                         |
|  +---------------------------------------------------------------------------------------------------+  |
|  |                                      ADD MOVIE ENTRY                                              |  |
|  +---------------------------------------------------------------------------------------------------+  |
|  |                                                                                                   |  |
|  |  Movie Title *:                                                                                   |  |
|  |  [ Enter full movie title...                                                                    ] |  |
|  |                                                                                                   |  |
|  |  Genre Category * (Populated via PDO from genres table):                                          |  |
|  |  [ -- Select Genre --                                                                         v ] |  |
|  |                                                                                                   |  |
|  |  Rating Score (1.0 to 5.0 Stars) *:                                                               |  |
|  |  [ 4.5                                                                                          ] |  |
|  |  <small>Converted into 0.0 - 10.0 scale upon database storage</small>                             |  |
|  |                                                                                                   |  |
|  |  Description / Synopsis *:                                                                        |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |  | Enter plot overview, critical reception, directors, and cast information...                |  |
|  |  |                                                                                             |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |                                                                                                   |  |
|  |  Movie Poster Image (JPG, PNG, WebP - Max 5MB):                                                   |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |  |  [↑ Upload File]  or drag and drop poster image here...                                      |  |
|  |  |  Selected: [ poster_preview.jpg ]                                                           |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |                                                                                                   |  |
|  |  <input type="hidden" name="csrf_token" value="9f8a3c...b2" />                                    |  |
|  |                                                                                                   |  |
|  |  [  💾 Save Movie Entry  ]                     [ Cancel & Return to Catalog ]                     |  |
|  +---------------------------------------------------------------------------------------------------+  |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 5: Contact Us Form (`index.php?action=contact`)
*Purpose:* Public enquiry form with dual-layer validation (HTML5 + PHP PDO prepared statement storage and admin notification).

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Discover]  [Genres v]  [Contact*]               [Login] [Reg]   |
+---------------------------------------------------------------------------------------------------------+
|                                                                                                         |
|  +---------------------------------------------------------------------------------------------------+  |
|  |                                        GET IN TOUCH                                               |  |
|  |  Have feedback, film suggestions, or technical issues? Send our editorial team a message.         |  |
|  +---------------------------------------------------------------------------------------------------+  |
|  |                                                                                                   |  |
|  |  Your Full Name *:                                                                                |  |
|  |  [ John Doe                                                                                     ] |  |
|  |                                                                                                   |  |
|  |  Your Email Address *:                                                                            |  |
|  |  [ john.doe@example.com                                                                         ] |  |
|  |  <small>We will reply to this address within 1-2 business days.</small>                           |  |
|  |                                                                                                   |  |
|  |  Enquiry Message *:                                                                               |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |  | Please provide details regarding your query...                                             |  |
|  |  |                                                                                             |  |
|  |  +---------------------------------------------------------------------------------------------+  |
|  |                                                                                                   |  |
|  |  [  ✉ Send Message  ]                                                                            |  |
|  +---------------------------------------------------------------------------------------------------+  |
|                                                                                                         |
|  (Upon submission: Stored in MySQL contact_messages + triggers PHP mail() notification to admin)     |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 6: User Account / Profile Dashboard (`index.php?action=account`)
*Purpose:* Member dashboard for managing bookmarks, watchlists, personal reviews, and profile biography.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Discover]  [Actors]  [Contact]      [player (Profile) v]       |
+---------------------------------------------------------------------------------------------------------+
|  MEMBER DASHBOARD: @player                                                        [ Logout ]            |
|                                                                                                         |
|  [ Overview* ] [ My Reviews (3) ] [ Liked ] [ Watchlist (8) ] [ Favorites (12) ] [ Comments ] [ History ]|
|                                                                                                         |
|  +---------------------------------------------+  +--------------------------------------------------+  |
|  | PROFILE OVERVIEW                            |  | EDIT BIOGRAPHY & PREFERENCES                     |  |
|  | [Avatar: P]  player                         |  | Biography:                                       |  |
|  | Email: player@moviereview.local             |  | [ Passionate cinephile and Korean cinema buff..] |  |
|  | Member Since: November 2026                 |  | Favorite Genres:                                 |  |
|  | Stats: 5 Reviews • 12 Favorites • 8 Queued  |  | [Drama x] [Thriller x] [Sci-Fi x]                |  |
|  |                                             |  | [ 💾 Save Profile Changes ]                      |  |
|  +---------------------------------------------+  +--------------------------------------------------+  |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  MY FAVORITE MOVIES (12 Saved)                                                                          |
|  -----------------------------------------------------------------------------------------------------  |
|  [Card: The King's Warden]   [Card: Parasite]   [Card: Inception]   [Card: Pavane]   [Card: Dark Knight]   |
|                                                                                                         |
|  -----------------------------------------------------------------------------------------------------  |
|  MY SUBMITTED REVIEWS & SELF-MANAGEMENT                                                                 |
|  -----------------------------------------------------------------------------------------------------  |
|  • "The King's Warden" | ★★★★★ (5/5) | Status: [ ACCEPTED - Live ]    | [ View Page ] | [ 🗑 Delete ]    |
|  • "Salmokji"          | ★★★★☆ (4/5) | Status: [ PENDING - In Review ] | [ Preview ]   | [ 🗑 Delete ]    |
|  • "Dark Nuns"         | ★★☆☆☆ (2/5) | Status: [ REJECTED - Policy ]   | Reason: AI    | [ 🗑 Delete ]    |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 7: Admin Review Moderation Panel (`index.php?action=manageReviews`)
*Purpose:* Editorial pipeline interface allowing administrators to review, approve, reject, or delete submitted community reviews.

```
+---------------------------------------------------------------------------------------------------------+
| [LOGO] MOVIEREVIEW      [Home]  [Catalog]  [Manage Reviews*]  [Messages]            [Logged as: admin]  |
+---------------------------------------------------------------------------------------------------------+
|  EDITORIAL REVIEW MODERATION DESK                                                                       |
|                                                                                                         |
|  STATUS COUNTERS:                                                                                       |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|  | Total Reviews     |  | Pending Review    |  | Accepted (Live)   |  | Rejected          |             |
|  |       42          |  |       5           |  |       33          |  |       4           |             |
|  +-------------------+  +-------------------+  +-------------------+  +-------------------+             |
|                                                                                                         |
|  MODERATION QUEUE: Filter: [ All | Pending (5) | Accepted | Rejected ]       Search: [ _________ ]      |
|  +---------------------------------------------------------------------------------------------------+  |
|  | Author / Film          | Rating | Review Headline & Excerpt               | Status    | Actions   |  |
|  +------------------------+--------+-----------------------------------------+-----------+-----------+  |
|  | @hyun_cinema           | ★ 5/5  | "Visually staggering masterpiece"       | [PENDING] | [✔ Accept]|  |
|  | on "The King's Warden" |        | "The lighting in the cabin scenes..."   |           | [✖ Reject]|  |
|  |                        |        |                                         |           | [🗑 Del]  |  |
|  +------------------------+--------+-----------------------------------------+-----------+-----------+  |
|  | @jihoon_k              | ★ 4/5  | "Intense subzero espionage action"      | [PENDING] | [✔ Accept]|  |
|  | on "HUMINT"            |        | "The Vladivostok docks chase scene..."  |           | [✖ Reject]|  |
|  |                        |        |                                         |           | [🗑 Del]  |  |
|  +------------------------+--------+-----------------------------------------+-----------+-----------+  |
+---------------------------------------------------------------------------------------------------------+
```

---

### Wireframe 8: Mobile Responsive Blueprint (375px Viewport)
*Purpose:* Seamlessly adapts desktop features into a thumb-friendly mobile layout with off-canvas navigation and card stacks.

```
+------------------------------------+
| [=] MOVIEREVIEW       [🔍]  [👤]   |
+------------------------------------+
|  +------------------------------+  |
|  | [HERO POSTER: 16:9 BANNER]   |  |
|  | The King's Warden            |  |
|  | ★ 9.6 | Joseon Drama         |  |
|  | [ > Watch Trailer ]          |  |
|  | [ + Add to Watchlist ]       |  |
|  +------------------------------+  |
|                                    |
|  CATALOG SEARCH & FILTER           |
|  [ 🔍 Search movies...           ] |
|  [ Genre: All Genres          v ]  |
|  [ Sort: Rating (High - Low)  v ]  |
|                                    |
|  +------------------------------+  |
|  | [POSTER]   The King's Warden |  |
|  |            ★ 9.6 • Drama     |  |
|  |            [ View Movie -> ] |  |
|  +------------------------------+  |
|  | [POSTER]   HUMINT            |  |
|  |            ★ 9.0 • Action    |  |
|  |            [ View Movie -> ] |  |
|  +------------------------------+  |
|                                    |
|  PAGINATION:                       |
|  [ < Prev ]   Page 1 of 3  [ Next >|
|                                    |
|  ================================= |
|  BOTTOM NAV:                       |
|  [Home]  [Catalog]  [Favs]  [Account|
+------------------------------------+
```
