# Navigation Architecture & Figma Design Specification Guide

**Project:** MovieReview Relational CRUD & Community Platform  
**Module:** COMP1841 Web Programming 1  
**Architecture:** Front Controller Pattern (`index.php?action=<name>`)  
**Target Design Tool:** Figma (Desktop 1440px / Mobile 375px)  
**Design System Theme:** Modern Cinema Dark Theme (`#0b0f19` canvas, `#111827` surface, `#f43f5e` rose/pink accent)

---

## 1. Goal Description

This document provides a **meticulous, complete, screen-by-screen architectural blueprint** of the MovieReview website's navigation system. It is specifically structured for a UI/UX designer to draw a full, professional **Navigation Diagram, Site Map, and User Flow in Figma**.

It covers:
1. **Global Header Component States** (Guest vs Member vs Admin vs Mobile Hamburger).
2. **All 28 Controller Routes & Actions** categorized by Access Tier.
3. **Screen-by-Screen Navigation Triggers** (Every button, link, form submission, and redirect target).
4. **Decision Logic Gates** (Authentication check, Role check, and Record Ownership check for self-deletion).
5. **Figma Design Tokens & Visual Styling Specs** (Colors, stroke styles, arrow types).

---

## 2. Figma Canvas Architecture & Design Tokens

When drawing the Navigation Diagram in Figma, organize the canvas into **4 distinct vertical swimlanes / columns**:

```
+---------------------------------------------------------------------------------------------------------------+
|                                          FIGMA MASTER CANVAS (2400 x 1600 px)                                 |
+-----------------------+-----------------------+-----------------------+---------------------------------------+
|  COLUMN 1: PUBLIC     |  COLUMN 2: AUTH       |  COLUMN 3: MEMBER     |  COLUMN 4: ADMIN                      |
|  (Guest & Browsing)   |  (Pipeline & States)  |  (Interactions & Bio) |  (Catalog CRUD & Moderation Queue)    |
|                       |                       |                       |                                       |
|  • Home               |  • Login Modal/Page   |  • Account Dashboard  |  • Manage Movies (Catalog Toolbar)    |
|  • Movies Catalog     |  • Register Modal     |    (8 Sub-tabs)       |  • Add Movie Form                     |
|  • Genres Dropdown    |  • Validation Errors  |  • Write Review Form  |  • Edit Movie Form                    |
|  • Discover           |  • Active Session     |  • Toggle Favorites   |  • Delete Movie (CSRF Guard)          |
|  • Actors Directory   |  • Logout Action      |  • Toggle Watchlist   |  • Review Moderation Panel            |
|  • Actor Detail       |  • 403 Access Denied  |  • Like & Comment     |  • Comment Moderation (Approve/Del)   |
|  • Movie Detail       |                       |  • Self-Delete Review |  • Messages Inbox (Unread Badge)      |
|  • Contact Us         |                       |  • Self-Delete Comment|                                       |
|  • 404 Error State    |                       |                       |                                       |
+-----------------------+-----------------------+-----------------------+---------------------------------------+
```

### 2.1 Color Coding & Visual Style Tokens

To make the Figma diagram easy to read, use these standardized colors for cards, badges, and connector lines:

| Tier / Element | Figma Hex Code | Border / Line | Description / Purpose |
|---|---|---|---|
| **Public / Hub** | `#0c4a6e` (Deep Sky) | `#38bdf8` (Cyan) | Pages accessible to everyone without logging in |
| **Authentication** | `#312e81` (Indigo) | `#818cf8` (Light Indigo) | Login, Register, Session establishment |
| **Member Feature** | `#064e3b` (Forest Emerald)| `#34d399` (Mint) | Actions requiring authenticated login (`player`, `member`) |
| **Administrator** | `#701a75` (Dark Plum) | `#f472b6` (Pink/Magenta) | Back-office management accessible only to `admin` |
| **Decision Gate** | `#78350f` (Dark Amber) | `#fbbf24` (Amber Gold) | Decision Diamonds (`isLoggedIn?`, `isAdmin?`, `isOwner?`) |
| **Error / Alert** | `#450a0a` (Dark Crimson) | `#f87171` (Red) | 404 Not Found, 403 Forbidden, Validation Errors |
| **Destructive** | `#7f1d1d` (Blood Red) | `#ef4444` (Vibrant Red) | Delete Review, Delete Comment, Delete Movie |
| **Brand Accent** | `#881337` (Deep Rose) | `#f43f5e` (Cinema Pink) | Live site primary buttons, logo highlight, active tabs |

### 2.2 Line & Connector Styles in Figma

- **Solid Line with Arrow (`->`)**: Direct user navigation click (e.g. clicking a link or menu item).
- **Dashed Line (`-->`)**: Controller redirection after a `POST` form submission (e.g. `POST toggleFavorite -> Redirect to detail`).
- **Red Line (`==>`)**: Destructive deletion flows requiring confirmation modal.
- **Orange Line**: Fallback / Redirect on permission failure (e.g. Non-admin blocked from admin page).

---

## 3. Global Header Component Navigation States

The persistent navigation bar (`templates/header.php`) has **3 desktop states** and **1 mobile responsive state**.

```mermaid
flowchart TD
    UserVisit([User Opens Site]) --> HeaderComponent["Header Navigation Component"]
    HeaderComponent --> SessionCheck{"User Session Active?"}

    SessionCheck -- "No (Guest)" --> GuestHeader["State A: Guest Navbar\n[Home] [Discover] [Movies] [Genres v] [Actors] [Contact]\n[Search Bar] [Login Button] [Register Button]"]
    
    SessionCheck -- "Yes (Role: member)" --> MemberHeader["State B: Member Navbar\n[Home] [Discover] [Movies] [Genres v] [Actors] [Contact]\n[Search Bar] [Avatar: @username -> Account] [Logout Button]"]
    
    SessionCheck -- "Yes (Role: admin)" --> AdminHeader["State C: Admin Navbar\n[Home] [Discover] [Movies] [Genres v] [Actors] [Contact]\n[Manage Movies] [Manage Reviews] [Messages (Unread Count)]\n[Search Bar] [Avatar: @admin -> Manage Reviews] [Logout Button]"]

    HeaderComponent --> ViewportCheck{"Viewport < 768px?"}
    ViewportCheck -- "Yes" --> MobileHeader["State D: Mobile Hamburger Navbar\n[Logo] [Search Icon] [Hamburger Toggle =]\n↳ Opens Collapsible Off-Canvas Drawer Menu"]
```

### 3.1 Header State Details

1. **Brand Logo (`.logo`)**: Always present. Clicking redirects to `index.php?action=home`.
2. **Main Menu (`.nav-menu`)**:
   - `Home`: `index.php?action=home` (Active on home page)
   - `Discover`: `index.php?action=discover` (Curated collections)
   - `Movies`: `index.php?action=movies` (Full catalog)
   - `Genres` (Dropdown):
     - `All Genres`: `index.php?action=movies`
     - Individual Genres: `index.php?action=movies&genre=Action`, `Drama`, `Sci-Fi`, etc.
   - `Actors`: `index.php?action=actors` (Cast directory)
3. **Admin-Exclusive Menu Items (Rendered only when `$isAdminNav === true`)**:
   - `Manage Movies`: `index.php?action=list` (Catalog administration toolbar)
   - `Manage Reviews`: `index.php?action=manageReviews` (Pending review queue)
   - `Messages`: `index.php?action=messages` (Displays `<span class="nav-badge">X</span>` with unread message count)
4. **Header Right Actions (`.nav-right`)**:
   - **Search Form**: Input with datalist autocomplete. Submits `GET index.php?action=games&search=...`.
   - **If Guest**:
     - `[Login]` button (`btn-ghost`) -> opens `index.php?action=login`
     - `[Register]` button (`btn-primary`, pink) -> opens `index.php?action=register`
   - **If Member**:
     - `[Avatar + @username]` -> opens `index.php?action=account`
     - `[Logout]` button -> executes `index.php?action=logout` (destroys session, redirects to home)
   - **If Admin**:
     - `[Avatar + @admin]` -> opens `index.php?action=manageReviews`
     - `[Logout]` button -> executes `index.php?action=logout`
5. **Mobile Viewport Toggle (`.nav-toggle`)**:
   - 3-line hamburger button displayed on screens `< 768px`.
   - Toggles open/close state of the navigation drawer so links never disappear.

---

## 4. Master Navigation Flow & Routing Table

Below is the complete user journey and interactive routing map across all 28 actions in `index.php`.

```mermaid
flowchart TD
    %% Entry
    Start([User Request]) --> Router[index.php Router]

    %% Tier 1: Public Pages
    subgraph PUBLIC_TIER ["🌐 Tier 1: Public / Guest Screens"]
        Router --> P_Home["Home Page\naction=home"]
        Router --> P_Catalog["Movie Catalog\naction=movies | games"]
        Router --> P_Discover["Discover Page\naction=discover"]
        Router --> P_Actors["Actors Directory\naction=actors"]
        Router --> P_ActorDetail["Actor Profile\naction=actor&id=X"]
        Router --> P_Detail["Movie Detail & Reviews\naction=detail&id=X"]
        Router --> P_Contact["Contact Us\naction=contact"]

        P_Home -->|"Click Featured / Hero"| P_Detail
        P_Home -->|"Click Vintage Spotlight"| P_Detail
        P_Catalog -->|"Click Movie Poster"| P_Detail
        P_Discover -->|"Click Spotlight Film"| P_Detail
        P_Actors -->|"Click Actor Card"| P_ActorDetail
        P_ActorDetail -->|"Click Filmography Poster"| P_Detail
        P_Contact -->|"POST Submit Inquiry"| InqSubmit["Save to contact_messages"]
    end

    %% Tier 2: Auth Pipeline
    subgraph AUTH_PIPELINE ["🔐 Tier 2: Authentication Pipeline"]
        Router --> A_Login["Login Screen\naction=login"]
        Router --> A_Register["Register Screen\naction=register"]
        Router --> A_Logout["Logout Action\naction=logout"]

        A_Login -->|"POST Verify Hash"| AuthGate{"Credentials Valid?"}
        AuthGate -- "Yes" --> SetSession["Set $_SESSION['user']\n(id, username, role)"]
        AuthGate -- "No" --> LoginErr["Flash Error Banner\nPreserve username"] --> A_Login

        A_Register -->|"POST Validate"| RegGate{"Username Unique & Valid?"}
        RegGate -- "Yes" --> InsertUser["Bcrypt Hash & INSERT users"] --> RegOk["Redirect action=login&registered=1"] --> A_Login
        RegGate -- "No" --> RegErr["Flash Validation Errors"] --> A_Register

        A_Logout -->|"session_destroy()"| P_Home
    end

    %% Tier 3: Member Features
    subgraph MEMBER_TIER ["👤 Tier 3: Member Dashboard & Social Features"]
        Router --> M_Account["Account Dashboard\naction=account"]
        Router --> M_WriteRev["Write Review Form\naction=review&id=X"]

        M_Account --> M_TabReviews["Tab: My Reviews\n(View & Delete buttons)"]
        M_Account --> M_TabLiked["Tab: Liked Reviews"]
        M_Account --> M_TabWatch["Tab: Watchlist"]
        M_Account --> M_TabFavs["Tab: Favorites"]
        M_Account --> M_TabComments["Tab: My Comments\n(Delete comment buttons)"]
        M_Account --> M_TabRatings["Tab: My Ratings"]
        M_Account --> M_TabActivity["Tab: Activity Feed"]
        M_Account -->|"POST save_profile"| M_UpdateBio["Update Bio & Favorite Genres"]

        P_Detail -->|"Click Write Review"| M_WriteRev
        M_WriteRev -->|"POST saveReview"| RevSaved["Insert/Update submitted_reviews\n(Status: Pending, AI Flagged)"]
        RevSaved -->|"Redirect saved=1"| P_Detail

        P_Detail -->|"POST toggleFavorite"| Act_Fav["Insert/Delete movie_favorites"] --> P_Detail
        P_Detail -->|"POST toggleWatchlist"| Act_Watch["Insert/Delete movie_watchlist"] --> P_Detail
        P_Detail -->|"POST toggleReviewLike"| Act_Like["Insert/Delete review_likes"] --> P_Detail
        P_Detail -->|"POST addReviewComment"| Act_Comment["Insert review_comments (Pending/Approved)"] --> P_Detail

        %% Self-Deletion Flows
        P_Detail -->|"Click Delete on Own Review"| ConfirmRevDel{"Browser confirm()"}
        ConfirmRevDel -- "OK" --> Act_DelOwnRev["POST deleteSubmittedReview\n(Verify user_id === author_id)"]
        Act_DelOwnRev -->|"Redirect deleted=1#reviews"| P_Detail

        P_Detail -->|"Click Delete on Own Comment"| ConfirmComDel{"Browser confirm()"}
        ConfirmComDel -- "OK" --> Act_DelOwnCom["POST deleteReviewComment\n(Verify user_id === author_id)"]
        Act_DelOwnCom -->|"Redirect #reviews"| P_Detail

        M_TabReviews -->|"Delete Review from Account"| Act_DelOwnRev
        M_TabComments -->|"Delete Comment from Account"| Act_DelOwnCom
    end

    %% Tier 4: Administrator Back-Office
    subgraph ADMIN_TIER ["🛡️ Tier 4: Administrator Management & Moderation"]
        Router --> Adm_Gate{"isAdmin() Verification"}
        Adm_Gate -- "No (Member/Guest)" --> Err_403["403 Access Denied\nRedirect action=movies"]
        Adm_Gate -- "Yes (Admin)" --> Adm_Hub["Admin Toolbar"]

        Adm_Hub --> Adm_Add["Add Movie Form\naction=add"]
        Adm_Add -->|"POST + Upload Poster + CSRF"| Adm_AddSave["Insert movies & movie_genres"] --> P_Catalog

        P_Detail -->|"Admin Click Edit"| Adm_Edit["Edit Movie Form\naction=edit&id=X"]
        Adm_Edit -->|"POST Update + CSRF"| Adm_EditSave["Update movies & movie_genres"] --> P_Catalog

        P_Detail -->|"Admin Click Delete"| Adm_DelMovie["POST action=delete + CSRF"] --> P_Catalog

        Adm_Hub --> Adm_ModReviews["Review Moderation Desk\naction=manageReviews"]
        Adm_ModReviews -->|"Filter: Pending/Accepted/Rejected"| Adm_ModList["List Filtered Reviews"]
        Adm_ModList -->|"action=acceptReview"| Adm_Accept["Status = 'Accepted'"] --> Adm_ModReviews
        Adm_ModList -->|"action=rejectReview"| Adm_Reject["Status = 'Rejected'"] --> Adm_ModReviews
        Adm_ModList -->|"action=deleteSubmittedReview"| Adm_DelRev["Delete Review Record"] --> Adm_ModReviews

        P_Detail -->|"Admin Click Approve Comment"| Adm_ApproveCom["POST action=approveComment"] --> P_Detail
        P_Detail -->|"Admin Click Delete Review"| Act_DelOwnRev
        P_Detail -->|"Admin Click Delete Comment"| Act_DelOwnCom

        Adm_Hub --> Adm_Messages["Contact Messages Inbox\naction=messages"]
        Adm_Messages -->|"Delete Inquiry"| Adm_DelMsg["Delete contact_messages row"] --> Adm_Messages
    end
```

---

## 5. Screen-by-Screen Detailed Figma Specification

### 5.1 Screen 1: Home / Landing Page
* **Figma Frame Name:** `Frame_01_Home`
* **Route:** `index.php?action=home`
* **Access Level:** Public / Guest / Member / Admin
* **Key Components to Draw:**
  1. **Hero Cinema Showcase**:
     - 16:9 Backdrop banner (e.g., *The King's Warden*).
     - Badge: `Critic Score: 9.6 / 10 • Joseon Dynasty Drama • 2026`.
     - Synopsis excerpt text.
     - Button `[ > Play Trailer ]`: Opens YouTube video modal.
     - Button `[ + Add to Watchlist ]`: Submits `POST action=toggleWatchlist` (or redirects to login if guest).
     - Button `[ Read Full Reviews ]`: Scrolls down to reviews.
  2. **Section 1: Featured 6 Highlights**:
     - Grid of 6 movie cards with poster thumbnails, titles, critic scores, and genres.
     - Clicking any card navigates to `index.php?action=detail&id=X`.
     - Link `[ View All Movies -> ]`: Navigates to `index.php?action=movies`.
  3. **Section 2: Classic Cinema Revisited (Old Movies Showcase)**:
     - 4 horizontal vintage film cards (e.g. *The Dark Knight*, *Inception*, *The Godfather*, *Pulp Fiction*).
     - Displays release year, genre tags, and `[ Explore Reviews ]` button.
  4. **Section 3: Recent Community Voices**:
     - Cards showing accepted reviews by members (Username, 5-star rating, quote, likes/replies count).
     - Clicking reviewer or movie title navigates to `action=detail&id=X#review-Y`.

---

### 5.2 Screen 2: Movies Catalog & Filtering
* **Figma Frame Name:** `Frame_02_Movie_Catalog`
* **Route:** `index.php?action=movies` (or `action=games`)
* **Access Level:** Public (Guest, Member) + Dynamic Admin Controls
* **Key Components to Draw:**
  1. **Admin Management Toolbar (Visible ONLY to Admin)**:
     - Magenta banner: `Administrator Mode Active`.
     - Button `[ + Add New Movie ]`: Navigates to `index.php?action=add`.
     - Button `[ Manage Reviews ]`: Navigates to `index.php?action=manageReviews`.
     - Button `[ Messages (X) ]`: Navigates to `index.php?action=messages`.
  2. **Filter & Search Bar**:
     - Text search input: `Search movies by title/description...`
     - Genre dropdown: `All Genres`, `Action`, `Drama`, etc.
     - Sort dropdown: `Highest Rated`, `Newest Releases`, `Title (A-Z)`, `Most Reviewed`.
     - View toggle: `[ Grid View ]` / `[ List View ]`.
  3. **Movie Grid / List**:
     - Movie cards showing poster, rating badge (0.0 to 10.0), title, genre tags.
     - Action buttons:
       - `[ View Detail ]`: Navigates to `action=detail&id=X`.
       - `[ ♥ Favorite ]`: Submits `POST action=toggleFavorite`.
       - *(Admin Only)*: Red `[ Edit ]` and `[ Delete ]` buttons on each card.
  4. **Pagination Bar**:
     - Buttons `<< Previous`, `[ 1 ]`, `[ 2 ]`, `[ 3 ]`, `Next >>`.

---

### 5.3 Screen 3: Discover & Curated Collections
* **Figma Frame Name:** `Frame_03_Discover`
* **Route:** `index.php?action=discover`
* **Access Level:** Public
* **Key Components to Draw:**
  1. **Cinematic Universes Spotlight**: Curated franchise groupings (e.g. Nolan Masterpieces, Korean Thrillers, Anime Epics).
  2. **Top-Rated by Decade Carousel**: 2020s, 2010s, 2000s classics.
  3. **Genre Tiles Grid**: 10 clickable category tiles leading to `action=movies&genre=...`.

---

### 5.4 Screen 4: Actors Directory & Actor Profile
* **Figma Frame Name:** `Frame_04_Actors_Directory` & `Frame_04B_Actor_Detail`
* **Routes:** `index.php?action=actors` & `index.php?action=actor&id=X`
* **Access Level:** Public
* **Key Components to Draw:**
  1. **Actors Directory (`action=actors`)**:
     - Grid of performer cards with circular portraits, full name, nationality, and known-for titles.
     - Clicking an actor navigates to `action=actor&id=X`.
  2. **Actor Profile (`action=actor&id=X`)**:
     - Large portrait, biographical overview, career milestones.
     - **Filmography Grid**: Movies in the catalog featuring this actor. Clicking any movie navigates to `action=detail&id=X`.

---

### 5.5 Screen 5: Movie Detail & Review Page (CRITICAL)
* **Figma Frame Name:** `Frame_05_Movie_Detail`
* **Route:** `index.php?action=detail&id=X`
* **Access Level:** Public viewing; Member/Admin interactive features
* **Key Components to Draw:**
  1. **Breadcrumb**: `< Back to Movies Catalog` -> `action=movies`.
  2. **Movie Hero & Metadata Block**:
     - Portrait poster image (left column).
     - Title, Release Year, Age Rating, Duration, Language.
     - **Dual Rating Scale Indicator**:
       - `★ 9.6 / 10 Critic Score (Editorial)`
       - `★ 4.8 / 5.0 Community Score (38 Reviews)`
     - Synopsis body text.
     - **Cast & Characters Row**: Circular portraits of main actors linking to `action=actor&id=X`.
     - **Action Buttons Bar**:
       - `[ > Play Trailer ]`: Opens embedded YouTube trailer modal.
       - `[ ♥ Favorite ]`: Toggles favorite state (`POST action=toggleFavorite`).
       - `[ + Watchlist ]`: Toggles watchlist state (`POST action=toggleWatchlist`).
       - `[ ✍ Write a Review ]`: Navigates to `index.php?action=review&id=X`.
       - *(Admin Only)*: `[ ✏ Edit Movie ]` (`action=edit&id=X`) & `[ 🗑 Delete Movie ]` (`POST action=delete`).
  3. **Rating Histogram**:
     - 5 progress bars showing percentage breakdown for 5★, 4★, 3★, 2★, 1★.
  4. **Community Reviews Feed (`.review-card`)**:
     - Review Author avatar, username, star rating, submission date.
     - Review Title & Content (with spoiler blur toggle if flagged as spoiler).
     - **Social Action Toolbar**:
       - `[ Read More ]`: Expands long review text.
       - `[ ♥ Like (X) ]`: `POST action=toggleReviewLike`.
       - `[ Write a comment ]` input + `[ Comment ]` button: `POST action=addReviewComment`.
       - `[ Helpful (X) ]` and `[ Report ]`.
       - **🔴 `[ 🗑 Delete ]` Review Button (NEW)**:
         - **Condition:** Visible ONLY if current logged-in user is the review author (`user_id === author_id`) OR user is Admin.
         - **Interaction:** Triggers browser confirmation: *"Are you sure you want to permanently delete your review?"*.
         - **Submit:** `POST action=deleteSubmittedReview` with hidden `id` (movie ID) and `index` (review ID).
         - **Result:** Deletes review + child likes + child comments, redirects to `#reviews` with green flash alert: *"The review has been permanently deleted."*.
     - **Discussion Comments Thread (`.review-comments-thread`)**:
       - Nested replies under each review.
       - Displays commenter username, timestamp, and comment content.
       - **🔴 `[ 🗑 Delete ]` Comment Button**:
         - Visible ONLY to comment author or Admin.
         - Triggers confirm dialog, submits `POST action=deleteReviewComment`.
       - *(Admin Only)*: If comment is pending, shows green `[ ✔ Approve ]` button (`POST action=approveComment`).

---

### 5.6 Screen 6: Write / Edit Review Form
* **Figma Frame Name:** `Frame_06_Review_Form`
* **Route:** `index.php?action=review&id=X`
* **Access Level:** Authenticated Member (Redirects to `action=login` if guest)
* **Key Components to Draw:**
  1. Header: `Write a Review for [Movie Title]`.
  2. Star Rating Input: 1 to 5 clickable interactive stars.
  3. Review Title text input: Max 120 characters.
  4. Content textarea: Rich text area for in-depth review thoughts.
  5. Checkbox: `Contains spoilers (will blur review content for others)`.
  6. Buttons:
     - `[ Submit Review ]`: Submits `POST saveReview`. Evaluated by AI moderation and saved as `Pending` or `Accepted`. Redirects to `action=detail&id=X&saved=1#reviews`.
     - `[ Cancel ]`: Returns to `action=detail&id=X`.

---

### 5.7 Screen 7: Member Account Dashboard (CRITICAL)
* **Figma Frame Name:** `Frame_07_Account_Dashboard`
* **Route:** `index.php?action=account`
* **Access Level:** Authenticated Member
* **Key Components to Draw:**
  1. **Profile Banner & Bio**:
     - User Avatar initial circle, `@username`, Member since date.
     - Biography text.
     - Button `[ Edit Profile ]`: Expands form to edit bio and select multiple favorite genres (`<select multiple>`).
  2. **Stats Counters Bar**:
     - `Reviews (X)` • `Comments (Y)` • `Likes Given (Z)` • `Average Rating (4.5★)`.
  3. **8 Interactive Dashboard Tabs**:
     - `[ Overview ]`: Quick summary of recent reviews, watchlist thumbnails, and activity feed.
     - `[ My Reviews ]`: List of all reviews submitted by the user. Shows title, stars, status pill (`ACCEPTED`, `PENDING`, `REJECTED`), `[ Go to discussion ]` link, and **🔴 `[ 🗑 Delete ]` button**.
     - `[ Liked Reviews ]`: List of community reviews upvoted by this user with link to discussion.
     - `[ Watchlist ]`: Grid of movies queued to watch, each with `[ Remove ]` button (`POST action=toggleWatchlist`).
     - `[ Favorites ]`: Grid of bookmarked favorite movies with `[ Remove ]` button (`POST action=toggleFavorite`).
     - `[ My Comments ]`: List of discussion comments posted by this user across all movies, with **🔴 `[ 🗑 Delete ]` button** (`POST action=deleteReviewComment&from=account`).
     - `[ My Ratings ]`: Historical log of all star ratings given.
     - `[ Activity History ]`: Chronological audit feed of joining, reviewing, and liking.

---

### 5.8 Screen 8: Admin Review Moderation Desk
* **Figma Frame Name:** `Frame_08_Admin_Review_Moderation`
* **Route:** `index.php?action=manageReviews`
* **Access Level:** Administrator Only (`isAdmin() === true`)
* **Key Components to Draw:**
  1. **Summary Stat Boxes**:
     - Total Reviews • Pending Moderation • Accepted Live • Rejected.
  2. **Filter Tabs**:
     - `[ All ]` • `[ Pending (X) ]` • `[ Accepted ]` • `[ Rejected ]` + Search input.
  3. **Moderation Review Cards**:
     - Author username, movie title, star rating, submission date.
     - Review title and content.
     - **AI Moderation Flag**: Displays AI analysis note (e.g. `AI Note: Clean review, no policy violation`).
     - **Editorial Action Buttons**:
       - `[ ✔ Accept ]`: `POST action=acceptReview&id=X&index=Y`.
       - `[ ✖ Reject ]`: `POST action=rejectReview&id=X&index=Y`.
       - `[ 🗑 Delete ]`: `POST action=deleteSubmittedReview&id=X&index=Y&from=manage`.

---

### 5.9 Screen 9: Admin Contact Messages Inbox
* **Figma Frame Name:** `Frame_09_Admin_Messages`
* **Route:** `index.php?action=messages`
* **Access Level:** Administrator Only
* **Key Components to Draw:**
  1. Header: `Inbound Contact Messages (X unread)`.
  2. Table / Card list of inquiries:
     - Inquirer Name, Email address, Timestamp, Read/Unread status.
     - Message content body.
     - Action button `[ Delete Message ]`.

---

## 6. Logic Gates & Redirection Matrix for Figma Connectors

When creating transition noodles/connectors in Figma, use this **Logic Decision Table**:

| User Condition / Trigger | Target Route | Gate Condition | Result if TRUE | Result if FALSE |
|---|---|---|---|---|
| Clicks `Account` or `Write Review` | `action=account` / `action=review` | `isLoggedIn()` | Displays Member page | Redirects to `action=login` |
| Requests Admin URL (`list`, `add`, `manageReviews`, `messages`) | Any Admin Action | `isAdmin()` | Displays Admin interface | Redirects to `action=movies` with 403 Flash |
| Clicks `Delete Review` on Review Card | `action=deleteSubmittedReview` | `user_id === author_id \|\| isAdmin()` | Executes permanent deletion, redirects `#reviews` with success banner | Rejects with error flash "You do not have permission" |
| Clicks `Delete Comment` | `action=deleteReviewComment` | `user_id === author_id \|\| isAdmin()` | Executes permanent deletion, redirects `#reviews` | Rejects with error flash |
| Submits `Add Movie` / `Delete Movie` | `action=add` / `action=delete` | `hash_equals(csrf_token)` | Executes database update | Aborts with `CSRF token validation failed` |
| Viewport width shrinks below 768px | Global Navbar | `window.innerWidth < 768` | Shows hamburger toggle, opens collapsible drawer | Shows standard horizontal desktop navbar |

---

## 7. Recommended Figma File Structure for the Designer

Instruct your Figma designer to organize the Figma file into the following pages:

1. **Page 1: Architecture & User Flow Diagram**:
   - The master swimlane diagram containing all 4 tiers, connecting arrows, decision diamonds, and routing badges.
2. **Page 2: Component Library & Design Tokens**:
   - Master Header Component (with 4 variants: Guest, Member, Admin, Mobile).
   - Review Card Component (with variants: Normal, Spoiler Blurred, Own Review with Delete button, Admin view).
   - Color palettes, typography styles, button variants.
3. **Page 3: Desktop Screen Blueprints (1440px)**:
   - 9 complete high-fidelity frames matching Screen 1 through Screen 9.
4. **Page 4: Mobile Screen Blueprints (375px)**:
   - Mobile Home View, Mobile Catalog View, Mobile Detail View with Delete button, Mobile Hamburger Drawer Menu.

---

## 8. Verification & Delivery Checklist

- [x] All 28 controller actions mapped from `index.php`.
- [x] All 3 user access tiers (Guest, Member, Admin) clearly demarcated.
- [x] Global navbar states documented (including new `Actors` link and Admin `Messages` unread badge).
- [x] Review and comment self-deletion rules specified (`user_id === author_id` ownership verification).
- [x] Classic cinema retrospective section layout on Home documented.
- [x] Cast and character carousel on Movie Detail documented.
- [x] 8 account tabs and profile self-management specified.
- [x] Exact hex color codes, typography, and line style conventions provided for Figma.
