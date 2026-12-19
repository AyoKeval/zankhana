# Project Version History & Developer Changelog

This document tracks the technical evolution, structural updates, and version changelog for the **Zankhana International E-Journal** (formerly Booknest) academic publishing platform.

### Versioning Convention
Versions follow the format: **`1.MM.DD`** where:
- `1`: Major project release generation.
- `MM`: Two-digit month.
- `DD`: Two-digit day of the update.

---

## 📌 Executive Developer Guide

### Core System Stack
- **Framework:** Laravel 11 / 13 on PHP 8.2+
- **Styling:** Tailwind CSS (UGC-inspired academic theme with custom colors: `ugcOrange: #f37021`, `ugcDark: #d95a15`)
- **Database:** SQLite (`database/database.sqlite`) / MySQL compatible
- **Routing:** Web routes defined in `routes/web.php`
- **Controllers:** `App\Http\Controllers\Web\DashboardController` & `BookController`

### Key Entities & Journal Metadata
- **Journal Name:** Zankhana International E-Journal
- **ISSN:** 2350-0271
- **Publisher:** Madhav Publication, "Manas", Panch Pada, Shivaji Nagar, Botad, Gujarat, India
- **Official Email:** `zankhanaejournal@gmail.com`
- **Publication Frequency:** Monthly (12 issues per year, released online)
- **Review Model:** Double-Blind Peer Review
- **Supported Languages:** English, Hindi (हिन्दी), Gujarati (ગુજરાતી), Sanskrit (संस्कृतम्)

---

## 📅 Version Changelog

---

### [Version 1.12.19] (Editorial Board Admin CRUD, Sidebar Profile & Theme Switcher, Plagiarism Screening & Login Toggle Fix)

#### 🎯 Highlights:
1. **Editorial Board Management in Admin Panel (`panel/board`):**
   - **Where:** `app/Http/Controllers/Panel/EditorialBoardController.php`, `routes/panel.php`, `resources/views/panel/board/` (`_form.blade.php`, `create.blade.php`, `edit.blade.php`, `index.blade.php`, `show.blade.php`), `resources/views/layouts/panel/sidebar.blade.php`, `app/Http/Controllers/Panel/DashboardController.php`, & `resources/views/panel/dashboard.blade.php`
   - **What:**
     - Built complete admin CRUD for Editorial Board scholars across all 5 committee types (`editorial`, `overseas`, `advisory`, `review`, `other`) with committee filter pills, live search, AJAX create/update validation, status toggle switch (`is_active`), detail view, and soft delete (`is_del = 1`).
     - Added the **Editorial Board** accordion menu in the panel sidebar and **Board Members** KPI card + Quick Actions on the admin dashboard.

2. **Sidebar User Profile Dropdown & Light / Dark / System Theme Switcher:**
   - **Where:** `resources/views/layouts/panel/sidebar.blade.php`, `resources/views/layouts/panel.blade.php`, `resources/views/components/ui/card.blade.php`, & `resources/views/layouts/panel/footer.blade.php`
   - **What:**
     - Replaced the static sidebar footer card with a Metronic Demo 6 `data-kt-dropdown="true"` profile menu displaying the authenticated user's initials, name, email, role badge, quick panel/site links, **Theme** submenu (**Light**, **Dark**, **System**), synchronized **Dark Mode** toggle switch, and **Log out** button.
     - Added `setPanelTheme()`, `resolvePanelTheme()`, and `syncPanelThemeUI()` in `panel.blade.php` persisting preference in `localStorage.getItem('kt-theme')` and tracking OS `prefers-color-scheme: dark` changes in `system` mode.

3. **Plagiarism Checker Tools, Step-by-Step Verification & Screening Database Columns:**
   - **Where:** `database/migrations/2026_12_19_114500_add_plagiarism_fields_to_tbl_books_table.php`, `app/Models/Book.php`, `app/Services/PlagiarismService.php`, `app/Http/Controllers/Panel/BookController.php`, `app/Http/Controllers/Panel/PlagiarismController.php`, `routes/panel.php`, `resources/views/panel/books/show.blade.php`, `resources/views/panel/books/index.blade.php`, `resources/views/panel/plagiarism/index.blade.php`, & `resources/views/web/privacy/plagiarism-policy.blade.php`
   - **What:**
     - Added `similarity_score`, `plagiarism_status` (`pending`, `cleared`, `flagged`), `plagiarism_notes`, and `plagiarism_checked_at` columns to `tbl_books` and wired `Book` model `$fillable` / `casts()`.
     - Created `PlagiarismService` centralizing tool links (**Quetext**, **DupliChecker**, **SmallSEOTools**, **PlagiarismDetector**) and user-friendly status badges (`Pending`, `Verified`, `Flagged`).
     - Added a clear **3-step Plagiarism Check & Verification** workflow on `panel/books/{id}` (`show.blade.php`): Step 1 in-browser PDF text extraction (via PDF.js) with word count & copy button, Step 2 external tool launchers, and Step 3 AJAX verification form (`POST panel/books/{id}/plagiarism`).
     - Added a dedicated `/panel/plagiarism-tools` workbench (`PlagiarismController@index`) with status filter pills, tool cards, text/word-count scratchpad, and manuscript screening queue, plus a **Screening** badge column in `panel/books/index.blade.php` and a **Recommended Plagiarism Checker Tools** card on `web/privacy/plagiarism-policy.blade.php`.

4. **Admin Sign-In Password Visibility Toggle Fix:**
   - **Where:** `resources/views/panel/auth/signin.blade.php`
   - **What:**
     - Fixed the password hide/show button conflict where both `ktui.min.js` (`KTTogglePassword`) and an inline fallback handler toggled `input.type` simultaneously while purged `kt-toggle-password-active:*` CSS classes prevented icon updates. Replaced with clean `#togglePasswordBtn`, `#eyeIcon`, and `#eyeSlashIcon` toggling.

---

### [Version 1.12.06] (Separated Board Seeders, New Editorial Scholar & Plagiarism Checker Guide)

#### 🎯 Highlights:
1. **Separated Advisory Board Seeder & Added Editorial Member (`Dr Nehal K Shingala`):**
   - **Where:** `database/seeders/TblEditorialBoardSeeder.php`, `database/seeders/TblAdvisoryBoardSeeder.php`, `database/seeders/DatabaseSeeder.php`, & `tbl_editorial_board` table
   - **What:**
     - Added **Dr Nehal K Shingala** (`board_type = 'editorial'`, Assistant Professor, Institute of Language Teaching, Rajkot, Saurashtra University) into `TblEditorialBoardSeeder.php`.
     - Extracted all 8 National Advisory Board scholars from `private/text/NATIONAL ADVISORY BOARD.txt` (`board_type = 'advisory'`) into a dedicated `TblAdvisoryBoardSeeder.php`.
     - Kept both seeders idempotent (checking `name` and `board_type` before inserting) and registered both `TblEditorialBoardSeeder::class` and `TblAdvisoryBoardSeeder::class` in `DatabaseSeeder.php` (fixing the earlier `TblEditorialBordSeeder` typo).
     - Seeded the database (`tbl_editorial_board` now holds `29` total active scholars: `21` `editorial` + `8` `advisory`).

2. **Plagiarism Checker Implementation Architecture Guide (`plagiarism_checker.md`):**
   - **Where:** `public/md/plagiarism_checker.md`
   - **What:**
     - Documented plagiarism checker tools (`Quetext`, `DupliChecker`, `SmallSEOTools`, `PlagiarismDetector`) and contrasted three Laravel integration models (semi-automated editor workflow, automated API/queue/webhook integration, and local `tbl_books` duplicate detection) with a phased roadmap.

---

### [Version 1.12.05] (Shared Sidebars, Download Category Dropdown, Advisory Board & Color Palette)

#### 🎯 Highlights:
1. **Shared Privacy & Policy Sidebar Partial (`aside.blade.php`):**
   - **Where:** `resources/views/web/privacy/aside.blade.php`, `resources/views/web/privacy/plagiarism-policy.blade.php`, `resources/views/web/privacy/publication-ethics.blade.php`, & `resources/views/web/privacy/copyright-policy.blade.php`
   - **What:**
     - Extracted the duplicated `<aside>` sidebar from all three policy views into a single shared partial `web.privacy.aside`.
     - Dynamically highlights the active policy link based on `$activePolicy` (falling back to `request()->route('page')`), maps the corresponding downloadable policy PDF, and renders the Journal Details summary card with configurable `$emailLabel`.

2. **Updated Plagiarism Policy Content from Official Text Specification:**
   - **Where:** `resources/views/web/privacy/plagiarism-policy.blade.php` (sourced from `private/text/Plagiarism Policy.txt`)
   - **What:**
     - Updated the overview banner to reflect **ZANKHANA International E-Journal**'s commitment to academic integrity, originality, and editorial screening for plagiarism, inappropriate text similarities, duplicate publication, and academic misconduct.
     - Restructured the policy into 6 sections matching the official document:
       1. **Plagiarism Screening**
       2. **Similarity Assessment**
       3. **Author Responsibility** (5-point checklist)
       4. **Similarity Threshold**
       5. **Revision and Rejection** (4 editorial actions with link to Publication Ethics Policy)
       6. **Editorial Decision**

3. **Added National Advisory Board Members (`board_type = advisory`):**
   - **Where:** `database/seeders/TblEditorialBoardSeeder.php` & `tbl_editorial_board` table
   - **What:**
     - Imported all 8 scholars from `private/text/NATIONAL ADVISORY BOARD.txt` into `TblEditorialBoardSeeder.php` with `board_type = 'advisory'` (names, designations, institutions, universities, and emails).
     - Made `TblEditorialBoardSeeder::run()` idempotent by checking `name` and `board_type` before inserting so existing records are preserved without duplication.
     - Seeded the database (`tbl_editorial_board` now holds `28` total active scholars: `20` `editorial` + `8` `advisory`).

4. **Download Dropdown Menu & Category Routes (`Article` / `Volume`):**
   - **Where:** `resources/views/layouts/web/navbar.blade.php`, `routes/web.php`, `app/Http/Controllers/Web/BookController.php`, `resources/views/web/books.blade.php`, & `resources/views/web/partials/issue-sidebar.blade.php`
   - **What:**
     - Converted the top **Download** menu item into a dropdown containing **Article** (`/book/article`) and **Volume** (`/book/volume`) links.
     - Registered `Route::get('/book/{type}', [BookController::class, 'index'])->whereIn('type', ['article', 'volume'])->name('book')` before `/book/{any}` (`book.show`).
     - Updated `BookController@index` to accept optional `$type` filtering, fixed relative card URLs (`route('book.show', $book->title)`), synced `#categoryFilter` with the active route type, and scoped Issue sidebar counts/links to `$selectedType`.

5. **Shared Guidelines Sidebar Partial (`aside.blade.php`):**
   - **Where:** `resources/views/web/guidelines/aside.blade.php`, `resources/views/web/guidelines/author-guidelines.blade.php`, `resources/views/web/guidelines/manuscript-template-part-a.blade.php`, & `resources/views/web/guidelines/manuscript-template-part-b.blade.php`
   - **What:**
     - Extracted the duplicated `<aside>` sidebar from all three guideline views into a unified `web.guidelines.aside` partial with sticky positioning.
     - Dynamically sets active navigation links, official PDF download buttons, contextual checklists/notices (Quick Submission Checklist, Double-Blind Review Notice, Anonymization Requirement), and Journal Details.

6. **Shortest Core Website Color Palette Documentation (`colour.md`):**
   - **Where:** `public/md/colour.md`
   - **What:**
     - Audited all custom Tailwind tokens (`ugcOrange`, `ugcDark`, `ugcLight`) and color classes across the public website and error pages, then consolidated them into a compressed **13-color** palette covering brand, neutral surfaces/text, and semantic status colors.

7. **Mobile Navbar Single-Open Accordion, Smooth Slide Animation & 500ms Navigation Delay:**
   - **Where:** `resources/views/layouts/web/navbar.blade.php`
   - **What:**
     - Enforced single-open mobile submenu accordion behavior so expanding one section (e.g., **Download**) automatically closes any other open submenu (**Guidelines**) and syncs `[data-chevron]` rotation.
     - Added smooth CSS Grid height & opacity slide transitions (`grid-rows-[0fr]` ↔ `grid-rows-[1fr]`, `duration-500` on `#mobile-menu` and `duration-300` on submenus).
     - Added a `500ms` delayed navigation handler on mobile menu links (`setMenuOpen(false)` followed by `setTimeout(..., 500)`) so the menu visibly animates closed before redirecting, while preserving normal browser behavior for modifier keys, external/new-tab links, and downloads.

8. **Public Website Responsive Spacing & UI Refinements:**
   - **Where:** `resources/views/web/board.blade.php`, `resources/views/web/partials/board-member-table.blade.php`, `resources/views/web/home.blade.php`, `resources/views/web/aboutUs.blade.php`, `resources/views/web/details.blade.php`, `resources/views/web/starter.blade.php`, `resources/views/web/others.blade.php`, & `public/dist/assets/css/styles.css`
   - **What:**
     - Improved mobile responsiveness on the Editorial Board table (inline `Sr.No.` badge on small screens, compact icon-only View button on `< sm`, unified `md:` tab/filter breakpoints).
     - Tightened grid and vertical section spacing across `home`, `aboutUs`, `details`, and `starter` (`space-y-4`, `gap-4`, `py-4 md:py-10`).
     - Added `space-y-2`, `space-y-3`, and `space-y-4` utility rules to `public/dist/assets/css/styles.css` and tuned `details.blade.php` progress interval to `600ms`.

---

### [Version 1.11.15] (Custom HTTP & Database Error Handling System)

#### 🎯 Highlights:
1. **Database Failure & Connection Exception Interception:**
   - **Where:** `bootstrap/app.php` & `resources/views/error/db.blade.php`
   - **What:**
     - Registered custom exception render callbacks in `bootstrap/app.php` for `\Illuminate\Database\QueryException`, `\PDOException`, and `HttpExceptionInterface`.
     - When MySQL is turned off or connection is refused, the application intercepts the crash before debug stack traces (Ignition) are displayed, serving a clean, professional, user-facing **Database Server Unavailable** page with HTTP 500 status.
     - For API / JSON requests (`$request->expectsJson()`), returns structured JSON error payloads instead of unhandled crash responses.
     - Includes actionable troubleshooting guidance for administrators (service status, port 3306, `.env` credentials) with collapsible technical traces when `APP_DEBUG=true`.

2. **Complete Suite of Academic Error Pages by Status Code:**
   - **Where:** `resources/views/error/`
   - **What:** Designed and built a dedicated error view suite matching the UGC-Orange (`#f37021`) academic journal design language:
     - `layout.blade.php`: Shared responsive master layout with inline fallback styling, journal branding (Zankhana International E-Journal, ISSN: 2350-0271), dynamic status watermark, action buttons ("Return to Homepage", "Try Again / Reload", "Go Back"), and publisher attribution.
     - `404.blade.php`: **Page Not Found • Lost in Space** with cosmic academic illustration and quick links to publications and editorial board.
     - `500.blade.php`: **Internal Server Error** with gear/server alert graphics and graceful user messaging.
     - `db.blade.php` & `database.blade.php`: **Database Server Unavailable** with retry triggers and local connection guidance.
     - `403.blade.php`: **Access Forbidden • Restricted Area** with shield lock graphics and administrator sign-in links.
     - `419.blade.php`: **Page Expired • Session Timeout** with refresh and continue buttons.
     - `503.blade.php`: **Service Unavailable • Scheduled Maintenance** with platform upgrade messaging.
     - `429.blade.php`: **Too Many Requests • Rate Limit Exceeded** with rate protection notice.
   - Clean, unified single-directory architecture in `resources/views/error/` mapped directly in `bootstrap/app.php`.

3. **Dynamic Application Versioning (`APP_VERSION` in `.env`):**
   - **Where:** `config/app.php`, `.env`, `resources/views/layouts/panel/footer.blade.php`, `resources/views/layouts/web/footer.blade.php`, `resources/views/error/layout.blade.php`
   - **What:**
     - Registered `'version' => env('APP_VERSION', '1.0.0')` in `config/app.php`.
     - Replaced all hardcoded static version strings with dynamic `config('app.version')`.
     - Changing `APP_VERSION` in `.env` now instantly and centrally updates the version number displayed across the admin panel footer badge, public website footer, and error page layouts.

4. **Complete Editorial Board Member Modal with Universal "N/A" Fallback:**
   - **Where:** `resources/views/web/board.blade.php`
   - **What:**
     - Restructured the member detail modal to present all 11 scholar profile fields with structured labels and clear typography.
     - Never hides profile rows or cards when values are blank; instead displays a clean muted `N/A` fallback for any missing value.
     - Displays all 4 academic identifiers under the dedicated **Academic & Research Links** (`#modalProfilesRow`):
       1. **Google Scholar Profile** (direct link with icon or `N/A`)
       2. **ResearchGate Profile** (direct link with badge or `N/A`)
       3. **Scopus ID** (monospace identifier badge or `N/A`)
       4. **Other** (comma-separated profile links/tags or `N/A`)
     - Accurately renders Name of Expert, Designation, Name of Institution, University Name, Subject / Area of Expertise, E-mail ID (mailto link), and Residential Address.

5. **Added `published_at` (Date) Column & Admin Date Picker to Books:**
   - **Where:** `database/migrations/2026_11_15_113329_add_published_at_to_tbl_books_table.php`, `app/Models/Book.php`, `app/Http/Controllers/Panel/BookController.php`, `resources/views/panel/books/create.blade.php`, `resources/views/panel/books/edit.blade.php`, `resources/views/panel/books/show.blade.php`, `resources/views/panel/books/index.blade.php`, & `resources/views/web/books.blade.php`
   - **What:**
     - Created and executed a dedicated migration adding a `date` column `published_at` positioned directly after `is_del` in `tbl_books`.
     - Updated `App\Models\Book` with `$fillable` inclusion and `'published_at' => 'date'` cast.
     - Added an interactive **Published Date** date picker (`<x-ui.input type="date" icon="calendar-8">`) in both the Add Book (`panel/books/create`) and Edit Book (`panel/books/edit`) forms, paired alongside the Publication Category for a balanced 2-column layout. Defaults to current date on creation.
     - Displayed the publication date on the manuscript detail page (`panel/books/show`) and in the panel books table (`panel/books/index`).
     - Wired the public book catalog sorting (`web/books.blade.php`) to use `published_at`.

6. **UUID v4 File Naming with `CommonService`:**
   - **Where:** `app/Services/CommonService.php` & `app/Http/Controllers/Panel/BookController.php`
   - **What:**
     - Injected `App\Services\CommonService` via constructor dependency injection into `BookController`.
     - Replaced legacy `md5(uniqid())` PDF file naming with RFC 4122 compliant UUID v4 generation via `$this->commonService->generateUUID()`.

7. **Dedicated `FileUploadService` & Global Helper Functions:**
   - **Where:** `app/Services/FileUploadService.php`, `app/Helpers/helpers.php`, `composer.json`, & `app/Http/Controllers/Panel/BookController.php`
   - **What:**
     - Created `App\Services\FileUploadService` containing reusable business logic for handling uploads (`upload`, `delete`, `replace`, `exists`, `getUrl`, `getSize`) using injected `CommonService` for unique UUID filenames.
     - Refactored `BookController@store` to delegate PDF storage and old file replacement to `FileUploadService`.
     - Created `app/Helpers/helpers.php` for lightweight global utility functions (`app_version()`, `format_bytes()`, `format_date()`, `is_blank_value()`) and autoloaded via `composer.json`.

8. **Dynamic Database-Driven Issue & Volume Archive with Publication Counters:**
   - **Where:** `resources/views/web/partials/issue-sidebar.blade.php`, `resources/views/web/home.blade.php`, `resources/views/web/books.blade.php`, `app/Models/Book.php`, & `app/Http/Controllers/Web/BookController.php`
   - **What:**
     - Replaced hardcoded `$startYear = 2012` and `$currentYear = (int) date('Y')` with a direct SQL aggregate query against `tbl_books`:
       ```sql
       SELECT
           YEAR(published_at) AS year,
           MONTH(published_at) AS month,
           COUNT(*) AS total_books
       FROM tbl_books
       WHERE is_del = 0 AND is_active = 1 AND published_at IS NOT NULL
       GROUP BY YEAR(published_at), MONTH(published_at)
       ORDER BY year ASC, month ASC;
       ```
     - Formulated a dynamic `$years` array containing only the publication years present in `tbl_books` (e.g., `[1923, 1924, 1925, 2026]`), eliminating empty decade spans while accurately reflecting the catalog.
     - Formatted and mapped publication counts:
       - Each Volume accordion header displays its annual total: `Volume {index} - year {YYYY} ({volTotal})`.
       - Each monthly issue displays its real total book count formatted in two digits: `Issue {1-12} ({count})`.
     - Wired the catalog filter in `BookController@index` to query by `year` and `month` or `volume` and `issue`, with active filter chips and clear triggers.

---

### [Version 1.11.08] (Documentation Directory Reorganization & Editorial Board Table with Live Filter)

#### 🎯 Highlights:
1. **Documentation Path Relocation to Public Assets:**
   - **Where:** Relocated `private/md/` to `public/md/`
   - **What:** Moved all project documentation markdown files (`version.md`, `what_i_want.md`) to [`public/md/`]. Updated local memory and project documentation pointers to track [`public/md/version.md`].

2. **Editorial Board Table Layout Transformation:**
   - **Where:** `resources/views/web/board.blade.php` & `resources/views/web/partials/board-member-table.blade.php`
   - **What:** Replaced the card grid view with a clean academic table format across all committee tabs (`editorial`, `overseas`, `advisory`, `review`, and `other`). Columns feature:
     - `Sr.No.`: Formatted sequence number (`01`, `02`, etc.)
     - `Name of member`: Scholar's full name in bold, accompanied by designation and institutional affiliation
     - `View`: Direct action button with eye icon opening the interactive modal dialog containing full scholar credentials and profiles (university, subject expertise, email, address, Google Scholar, ResearchGate, Scopus ID, ORCID/Vidwan).

3. **Real-Time Live Filter by Name, Designation, and Institution:**
   - **Where:** `resources/views/web/board.blade.php` & `resources/views/web/partials/board-member-table.blade.php`
   - **What:**
     - Added an instant client-side search input filter with search icon, clear button (`x`), and dynamic member match counter (`Found X of Y members`).
     - Added search data attributes (`data-name`, `data-designation`, `data-institution`, and combined `data-search`) across table rows and leadership cards.
     - Real-time filtering updates as user types without page reloads, works across all active committee tabs, and displays an empty state placeholder ("No members matching your filter") when no results match.


---

### [Version 1.11.07] (Editorial Board Dynamic Data & Interactive Modal)

#### 🎯 Highlights of What Was Done:
1. **Database-Driven Editorial Board:**
   - **Where:** `database/seeders/TblEditorialBoardSeeder.php`, `app/Models/EditorialBoard.php`, & `app/Http/Controllers/Web/DashboardController.php`
   - **What:** Re-synchronized and seeded all 20 editorial board records from `TblEditorialBoardSeeder.php` into `tbl_editorial_board` with updated `board_type` categories (`editorial`, `overseas`, `advisory`, `review`, `other`). Created Eloquent model `EditorialBoard` and updated `DashboardController@board` to fetch active records and group them by committee type.

2. **Editorial Board Clean UI Restoration (`web/board.blade.php`):**
   - **Where:** `resources/views/web/board.blade.php` & `resources/views/web/partials/board-member-card.blade.php`
   - **What:**
     - Restored the clean, classic typography and tab UI from the original design.
     - Streamlined outside card view to strictly show only **Name**, **Designation**, and **Institution** alongside the watermark index number.
     - Kept full details (university, subject expertise, email, address, Google Scholar, ResearchGate, Scopus, ORCID/Vidwan) inside the interactive click-to-open modal dialog.

3. **Interactive Full-Details Modal Dialog:**
   - **Where:** `resources/views/web/board.blade.php`
   - **What:**
     - Added an interactive modal dialog that opens instantly when clicking any member card.
     - Displays comprehensive scholar credentials: designation, committee badge, institution, university, subject expertise/methodology, clickable email link (`mailto:`), official mailing address, and scholarly links (Google Scholar, ResearchGate, Scopus ID, ORCID, Vidwan).
     - Supports closing via button, backdrop click, and `ESC` key, with body scroll locking.

---

### [Version 1.11.01]

#### 🎯 Highlights of What Was Done:
1. **Complete Admin Panel Migration to Metronic Theme (Demo 6):**
   - **Where:** `resources/views/layouts/panel.blade.php` and `resources/views/layouts/panel/*`
   - **What:** Replaced the legacy Phoenix admin theme with the **Metronic v9.4.6 Demo 6** Tailwind CSS architecture:
     - Configured Inter font typography and theme mode detection (light, dark, system).
     - Linked Metronic asset bundles (`dist/assets/css/styles.css`, `vendors/keenicons/styles.bundle.css`, `vendors/apexcharts/apexcharts.css`, `js/core.bundle.js`, `vendors/ktui/ktui.min.js`, `js/widgets/general.js`).
     - Rebuilt mobile header (`header.blade.php`) with offcanvas drawer toggle (`data-kt-drawer-toggle="#sidebar"`).
     - Built comprehensive fixed Metronic sidebar (`sidebar.blade.php`) featuring Zankhana International E-Journal branding crest, collapsible accordion navigation, live website link, and user card with quick sign-out.
     - Built Metronic panel footer (`footer.blade.php`) with Madhav Publication attribution, quick support links, and version badge.

2. **Creation of Reusable Metronic Blade UI Components (`<x-ui.*>`):**
   - **Where:** `resources/views/components/ui/`
   - **What:** Built a clean, extensible component suite for the entire application:
     - `card.blade.php` (`<x-ui.card>`): Standard Metronic card with title, description, custom header, toolbar, and footer slots.
     - `stat-card.blade.php` (`<x-ui.stat-card>`): Metric KPI widget with KeenIcon badges, dynamic color palettes (primary, success, danger, warning, info), values, and sub-labels.
     - `badge.blade.php` (`<x-ui.badge>`): Metronic badges with multiple variants (`primary`, `success`, `destructive`, `warning`, `info`, `secondary`), sizing, and outline states.
     - `button.blade.php` (`<x-ui.button>`): Buttons with auto-detection for links (`<a>`) or action triggers (`<button>`), variants, sizes, and KeenIcons.
     - `input.blade.php` (`<x-ui.input>`): Metronic form input container (`kt-input`) with label, inner KeenIcon, validation error handling, and help text.
     - `select.blade.php` (`<x-ui.select>`): Standardized select input with label and feedback styling.
     - `switch.blade.php` (`<x-ui.switch>`): Metronic toggle switch (`kt-switch`) for Boolean fields.
     - `page-header.blade.php` (`<x-ui.page-header>`): Standardized page toolbar with title, description, breadcrumb trail, and action button slot.

3. **Dashboard Page Redesign:**
   - **Where:** `resources/views/panel/dashboard.blade.php`
   - **What:** Rebuilt with Metronic stat cards, journal metadata cards (ISSN: 2350-0271, monthly publication, peer-review model), quick action launchers (Add Book, Manage Books, View Live Website).

4. **Books & Manuscripts Management Overhaul:**
   - **Where:** `resources/views/panel/books/index.blade.php`
   - **What:**
     - Quick filter statistics pills (All, Published, Drafts).
     - Live client-side instant search filter powered by KeenIcon magnifier.
     - Metronic data table (`kt-table`) with interactive status switches (`kt-switch`), formatted category badges, download counts, and action buttons (View, Edit, Delete).
     - Asynchronous AJAX status switcher communicating with `/panel/books/{id}/status/{status}` with immediate UI counter updates.

5. **Manuscript Create & Edit Form Upgrades:**
   - **Where:** `resources/views/panel/books/create.blade.php` & `resources/views/panel/books/edit.blade.php`
   - **What:**
     - Transformed forms into clean Metronic cards with responsive multi-column layouts.
     - Drag-and-drop styled PDF upload zone with client-side file inspection and interactive PDF viewer iframe preview.
     - Clean AJAX form submissions with validation feedback error badges.

6. **Manuscript Inspection Page (`show.blade.php`):**
   - **Where:** `resources/views/panel/books/show.blade.php`
   - **What:** 2-column layout displaying manuscript metadata, category badge, download stats, uploader IP, live status toggle, and full-height PDF reader embed with direct download options.

7. **Custom Metronic Laravel Pagination Component:**
   - **Where:** `resources/views/vendor/pagination.blade.php`
   - **What:** Replaced Bootstrap pagination classes with Metronic icon buttons (`kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm`) and active states.

8. **Login Page Alignment with Metronic Classic Sign-In:**
   - **Where:** `resources/views/panel/auth/signin.blade.php` & `resources/views/layouts/auth.blade.php`
   - **What:** Replaced the legacy bespoke authentication layout with the exact **Metronic Demo 6 Classic Sign-In** layout (`private/metronic/demo6/authentication/classic/sign-in.html`):
     - Updated `layouts/auth.blade.php` to use Metronic core stylesheets and scripts (`styles.css`, `keenicons`, `ktui.min.js`, `core.bundle.js`) with theme-mode detection.
     - Metronic card layout (`kt-card max-w-[390px]`, `kt-card-content`).
     - Metronic form elements (`kt-input`, `kt-form-label`, `kt-checkbox`, `kt-btn kt-btn-primary`).
     - Password visibility toggle using Metronic `data-kt-toggle-password="true"` with KeenIcons (`ki-eye` / `ki-eye-slash`) and client fallback.
     - Preserved Zankhana branding, session flash error alerts, form validation feedback, and journal home return link.

---

### [Version 1.10.31]

#### 🎯 Highlights of What Was Done Today:
1. **Full Requirements Ingestion & Project Specification:**
   - **Where:** `public/md/what_i_want.md`
   - **What:** Ingested and synthesized all 12 raw source policy and guideline text files from `private/text/`. Produced a complete 360-degree project specification covering public portal architecture, author/reviewer/editor workflows, database requirements, and academic indexing standards.

2. **Controller & Route Expansion for Static Pages:**
   - **Where:** `routes/web.php` & `app/Http/Controllers/Web/DashboardController.php`
   - **What:** Registered routes and controller action methods:
     - Route `GET /about-us` -> `DashboardController@aboutUs`
     - Route `GET /privacy/{page}` -> `DashboardController@privacy` (`publication-ethics`, `plagiarism-policy`, `copyright-policy`)
     - Route `GET /guidelines/{page}` -> `DashboardController@guidelines` (`author-guidelines`, `manuscript-template-part-a`, `manuscript-template-part-b`)
   - **Navbar Navigation:** Updated `resources/views/layouts/web/navbar.blade.php` with dropdown menus linking cleanly to `/about-us`, `/privacy/*`, and `/guidelines/*`.

3. **Complete Implementation of About Us Page:**
   - **Where:** `resources/views/web/aboutUs.blade.php`
   - **What:** Replaced the empty starter blade template with a comprehensive, authoritative page integrating all information from `private/text/About Zankhana International E-Journal.txt`:
     - Quick metadata cards (ISSN: 2350-0271, Monthly Frequency, Peer-Reviewed, Open Access).
     - Official Vision & Mission statements.
     - 7 Core Commitments (Original Research, Interdisciplinary Collaboration, Dissemination, Diverse Formats, Multilingual, Ethics, Social Progress).
     - Multidisciplinary Scope with 20+ academic discipline tags.
     - 4 Languages of Publication cards (English, Hindi, Gujarati, Sanskrit).
     - 9 Accepted Manuscript contribution categories (Empirical, Theoretical, Reviews, Case Studies, Conceptual, Book Reviews, etc.).

4. **Publication & Frequency Page Update (`FREQUENCY OF PUBLICATION.txt`):**
   - **Where:** `resources/views/web/publication.blade.php`
   - **What:** Added the official Frequency of Publication section with the 12 issues/year monthly schedule, peer review requirement statement, and structured metric badges alongside existing editorial and production contact profiles.

5. **Contact Page Modernization (`CONTECT US.txt`):**
   - **Where:** `resources/views/web/contact.blade.php`
   - **What:**
     - Added official Publisher card for **Madhav Publication** with complete postal address in Botad, Gujarat and official email `zankhanaejournal@gmail.com`.
     - Preserved Chief Editor Dr. Prashant K. Chauhan's office contact.
     - Replaced outdated placeholder text with an academic query form (manuscript submission, peer review status, publication/certificates, copyright).
     - Enhanced AJAX form submission with CSRF token support (`X-CSRF-TOKEN`) communicating with `DashboardController@contactSubmit`.

6. **Implementation of All Policy Pages (`privacy/*`):**
   - **Where:**
     - `resources/views/web/privacy/publication-ethics.blade.php`
     - `resources/views/web/privacy/plagiarism-policy.blade.php`
     - `resources/views/web/privacy/copyright-policy.blade.php`
   - **What:**
     - `publication-ethics.blade.php`: Ingested `PUBLICATION ETHICS.txt` (Research integrity, originality, plagiarism prevention, authorship standards, conflict of interest disclosure, peer reviewer ethics, corrections & retractions, complaints & appeals, ethical commitment).
     - `plagiarism-policy.blade.php`: Ingested `Plagiarism Policy.txt` (Zero tolerance, screening tools & contextual evaluation, unacceptable misconduct, disciplinary penalties, author confirmation).
     - `copyright-policy.blade.php`: Ingested `COPYRIGHT POLICY.txt` (All 9 points: copyright retained by author, open access policy, author rights for teaching/research, publication rights, third-party copyrighted materials permissions, originality, previously published submissions, complaints mechanism, website branding copyright, and policy review).

7. **Implementation of All Guidelines Pages (`guidelines/*`):**
   - **Where:**
     - `resources/views/web/guidelines/author-guidelines.blade.php`
     - `resources/views/web/guidelines/manuscript-template-part-a.blade.php`
     - `resources/views/web/guidelines/manuscript-template-part-b.blade.php`
   - **What:**
     - `author-guidelines.blade.php`: Ingested `AUTHOR GUIDELINES.txt` with scope, originality, preparation, font specs, authorship, review, references (APA 7), and AI disclosures.
     - `manuscript-template-part-a.blade.php`: Com  plete title page template with author identification fields, double-blind review notices, and 9-point signed declaration checklist.
     - `manuscript-template-part-b.blade.php`: Complete anonymized research paper template (Abstract, Keywords, Intro, Methodology, Results, Discussion, and APA 7 Reference examples).

8. **PDF Download & View Button Integration Across All Policies and Guidelines:**
   - **Where:** Both `privacy/*` and `guidelines/*` views.
   - **What:** Added direct download and browser-viewing buttons connecting to authenticated files:
     - `public/uploads/web/guidelines/author-guidelines.pdf`
     - `public/uploads/web/guidelines/manuscript-template-part-a.pdf`
     - `public/uploads/web/guidelines/manuscript-template-part-b.pdf`
     - `public/uploads/web/policy/publication-ethics.pdf`
     - `public/uploads/web/policy/plagiarism-policy.pdf`
     - `public/uploads/web/policy/copyright-policy.pdf`

9. **Navbar Responsiveness & Title Wrapping Fix:**
   - **Where:** `resources/views/layouts/web/navbar.blade.php` & `resources/views/web/aboutUs.blade.php`
   - **What:** Added `whitespace-nowrap`, `shrink-0`, and responsive padding to prevent navigation links (`ABOUT US`, `CONTACT US`) from wrapping onto two lines on constrained desktop screens; wrapped `E-Journal` to eliminate ugly word-breaking.

10. **Login Page UI/UX Redesign:**
    - **Where:** `resources/views/panel/auth/signin.blade.php` & `resources/views/layouts/auth.blade.php`
    - **What:** Replaced the generic unbranded template with an authoritative academic portal design:
      - Zankhana branding crest, ISSN 2350-0271, and peer-reviewed badge.
      - Ambient orange radial glows with a dark glassmorphic card container.
      - Sleek inputs with inner left SVG icons and UGC orange focus rings.
      - Interactive password show/hide visibility toggle.
      - Styled authentication failure alerts and return-to-home navigation.

11. **Documentation & Version System Establishment:**
    - **Where:** `public/md/version.md`
    - **What:** Initialized this file to document all today's work, past project reconstruction, and developer guidance for future maintainers.

---

### [Version 1.10.25]

#### 🎯 Highlights:
- **Where:** `private/assets/All Policies/` & `private/assets/GUIDELINES/`
- **What:** Asset ingestion and standardization of official journal governance documents:
  - Added `1. PUBLICATION ETHICS.pdf`
  - Added `2. Plagiarism Policy.pdf`
  - Added `AUTHOR GUIDELINES.pdf`
  - Added `MANUSCRIPT TEMPLATE Part  A.pdf` (Title page & declarations)
  - Added `MANUSCRIPT TEMPLATE Part  B.pdf` (Anonymized main paper)

---

### [Version 1.10.11]

#### 🎯 Highlights:
- **Where:** `resources/views/web/home.blade.php`
- **What:** Home Page Content Update (`home.txt`):
  - Updated the main welcome hero section to reflect the official multi-paragraph text from `private/text/home.txt`.
  - Clarified the multidisciplinary scope, peer-reviewed nature, online monthly release cycle, and academic mission for researchers and students across India and globally.

---

### [Version 1.10.03]

#### 🎯 Highlights:
- **Where:** `resources/views/layouts/web/header.blade.php`, `resources/views/layouts/web.blade.php`
- **What:** Visual redesign and layout refactoring:
  - Integrated UGC-inspired orange color theme (`#f37021`) across top headers, active navigation pills, and button accents.
  - Added dynamic announcement marquee banner in the layout header.
  - Refactored package discovery and bootstrap service caching.

---

### [Version 1.06.27]

#### 🎯 Highlights:
- **Where:** `public/assets/img/favicons/`, `public/assets/img/icons/`, `resources/views/layouts/panel/`
- **What:** Branding and Admin Panel UI Polish:
  - Generated and uploaded full favicon suite (`apple-touch-icon.png`, `favicon-16x16.png`, `favicon-32x32.png`, `favicon.ico`).
  - Added official white and standard journal logos in `public/assets/img/icons/`.
  - Refined admin dashboard navigation (`layouts/panel/navbar.blade.php`) and footer (`layouts/panel/footer.blade.php`).
  - Updated frontend package dependencies via `package-lock.json`.

---

### [Version 1.06.07] (Project Inception & Core Scaffolding)

#### 🎯 Highlights:
- **Where:** Database migrations, seeders, controllers, models, and initial views.
- **What:** Initial Laravel application setup:
  - **Database Migrations:**
    - `0001_01_01_000000_create_tbl_users_table.php`
    - `0001_01_01_000001_create_tbl_cache_table.php`
    - `0001_01_01_000002_create_tbl_jobs_table.php`
    - `2026_05_13_100940_create_tbl_contact_messages.php`
  - **Models & Seeders:** Created `Book` model and seeded sample research volumes/books via `TblBooksSeeder.php`.
  - **Controllers:** Created `DashboardController` and `BookController`.
  - **Public Views:** Scaffolded `home.blade.php`, `board.blade.php`, `books.blade.php`, `details.blade.php`, `contact.blade.php`, and `publication.blade.php`.
  - **Admin Panel:** Scaffolded administrative panel layout and authentication infrastructure under `layouts/panel/`.

---

## 🗺️ Project Directory Map for Developers

```
booknest/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Panel/
│   │   │   │   ├── AuthController.php            # Handles admin login, session verification, and logout
│   │   │   │   ├── BookController.php            # Admin CRUD for publications/manuscripts & plagiarism verification logging
│   │   │   │   ├── DashboardController.php       # Admin dashboard KPI metrics, article summary, and stats
│   │   │   │   ├── EditorialBoardController.php  # Admin CRUD for editorial, advisory, overseas & review board scholars
│   │   │   │   └── PlagiarismController.php      # Dedicated plagiarism checker workbench & screening queue
│   │   │   └── Web/
│   │   │       ├── DashboardController.php       # Public static pages (home, board, aboutUs, privacy, guidelines, contact)
│   │   │       └── BookController.php            # Public publication/manuscript listing, search, and detail viewer
│   │   └── Middleware/
│   │       ├── ApiMiddleware.php                 # API request validation middleware
│   │       ├── NoCacheMiddleware.php             # Prevents back-button browser caching on protected pages
│   │       ├── PanelMiddleware.php               # Admin authentication and session guard
│   │       └── WebMiddleware.php                 # Web group core middleware
│   ├── Helpers/
│   │   └── helpers.php                           # Global utility functions (format_bytes, format_date, app_version)
│   ├── Models/
│   │   ├── Book.php                              # Publication/Article model (title, author, category, pdf, sell_count, is_active)
│   │   ├── EditorialBoard.php                    # Editorial board member model (name, designation, institution, board_type, profiles)
│   │   └── User.php                              # Administrative user model
│   └── Services/
│       ├── CommonService.php                     # General utility service (UUID v4 generator)
│       ├── FileUploadService.php                 # Reusable file upload, replacement, deletion, and validation logic
│       └── PlagiarismService.php                 # Shared external plagiarism checker tools & verification status definitions
├── bootstrap/
│   └── app.php                                   # Application configuration, routing setup (web, panel, console), and middleware aliases
├── database/
│   ├── migrations/                               # Database migrations:
│   │   ├── 0001_01_01_000000_create_tbl_users_table.php
│   │   ├── 0001_01_01_000001_create_tbl_cache_table.php
│   │   ├── 0001_01_01_000002_create_tbl_jobs_table.php
│   │   ├── 2026_05_13_100755_create_tbl_books_table.php
│   │   ├── 2026_05_13_100940_create_tbl_contact_messages_table.php
│   │   ├── 2026_06_07_155254_add_user_fields_to_tbl_users_table.php
│   │   ├── 2026_11_07_183626_create_tbl_editorial_board_table.php
│   │   ├── 2026_11_15_113329_add_published_at_to_tbl_books_table.php
│   │   └── 2026_12_19_114500_add_plagiarism_fields_to_tbl_books_table.php
│   └── seeders/                                  # Seeders:
│       ├── DatabaseSeeder.php                    # Master seeder caller
│       ├── TblAdvisoryBoardSeeder.php            # Seeds 8 national advisory board scholars (idempotent)
│       ├── TblBooksSeeder.php                    # Seeds research books and publications
│       ├── TblEditorialBoardSeeder.php           # Seeds 21 editorial board scholars (idempotent)
│       └── TblUserSeeder.php                     # Seeds default administrative user
├── private/
│   ├── assets/                                   # Official PDF & DOCX source files
│   └── text/                                     # Raw text extracts of journal policies, editorial board, and templates
├── public/
│   ├── assets/                                   # Public UI assets:
│   │   ├── css/                                  # Public stylesheets
│   │   ├── js/                                   # Public JavaScript helpers
│   │   └── img/                                  # Logos, icons, and favicon suite
│   ├── dist/                                     # Metronic production asset bundle:
│   │   └── assets/
│   │       ├── css/styles.css                    # Compiled Metronic Tailwind CSS
│   │       ├── js/core.bundle.js                 # Metronic core framework bundle
│   │       └── vendors/                          # KeenIcons, KTUI, ApexCharts libraries
│   ├── md/                                       # Project documentation:
│   │   ├── colour.md                             # Shortest 13-color website palette & design tokens
│   │   ├── plagiarism_checker.md                 # Plagiarism checker tools & Laravel implementation contrast
│   │   ├── what_i_want.md                        # Complete project blueprint & functional specification
│   │   └── version.md                            # This changelog & developer roadmap
│   └── uploads/
│       ├── pdfs/                                 # Uploaded research publication/manuscript PDF files
│       └── web/
│           ├── guidelines/                       # Official downloadable guidelines & template PDFs
│           │   ├── author-guidelines.pdf
│           │   ├── manuscript-template-part-a.pdf
│           │   └── manuscript-template-part-b.pdf
│           └── policy/                           # Official downloadable policy PDFs
│               ├── publication-ethics.pdf
│               ├── plagiarism-policy.pdf
│               └── copyright-policy.pdf
├── resources/
│   └── views/
│       ├── components/                           # Reusable Blade UI components:
│       │   └── ui/                               # Metronic UI component suite:
│       │       ├── badge.blade.php               # <x-ui.badge> (status pills & labels)
│       │       ├── button.blade.php              # <x-ui.button> (action buttons & links)
│       │       ├── card.blade.php                # <x-ui.card> (standard Metronic container)
│       │       ├── input.blade.php               # <x-ui.input> (form inputs with icon & validation)
│       │       ├── page-header.blade.php         # <x-ui.page-header> (toolbar, title & breadcrumbs)
│       │       ├── select.blade.php              # <x-ui.select> (dropdown form control)
│       │       ├── stat-card.blade.php           # <x-ui.stat-card> (KPI metric counters with KeenIcon)
│       │       └── switch.blade.php              # <x-ui.switch> (toggle switches)
│       ├── error/                                # HTTP & Exception Status Error Pages:
│       │   ├── layout.blade.php                  # Master academic error layout with UGC-orange styling
│       │   ├── 404.blade.php                     # Page Not Found / Lost in Space
│       │   ├── 500.blade.php                     # Internal Server Error
│       │   ├── db.blade.php / database.blade.php # Database Not Found / Connection Unavailable
│       │   ├── 403.blade.php                     # Access Forbidden / Restricted Area
│       │   ├── 419.blade.php                     # Page Expired / CSRF Security Token Timeout
│       │   ├── 503.blade.php                     # Service Unavailable / Scheduled Maintenance
│       │   └── 429.blade.php                     # Too Many Requests / Rate Limit Exceeded
│       ├── layouts/                              # Master site and panel layouts:
│       │   ├── auth.blade.php                    # Minimal authentication layout for sign-in
│       │   ├── panel.blade.php                   # Master Metronic v9.4.6 Demo 6 admin panel layout
│       │   ├── web.blade.php                     # Master UGC-inspired public website layout
│       │   ├── panel/                            # Admin panel partials:
│       │   │   ├── customizer.blade.php          # Metronic theme customizer drawer
│       │   │   ├── footer.blade.php              # Admin footer with publisher attribution
│       │   │   ├── head.blade.php                # Admin head (Inter font, CSS & KeenIcons)
│       │   │   ├── header.blade.php              # Admin top header bar & mobile drawer trigger
│       │   │   ├── navbar.blade.php              # Admin top secondary navbar
│       │   │   └── sidebar.blade.php             # Metronic fixed sidebar with collapsible nav & user card
│       │   └── web/                              # Public website layout partials:
│       │       ├── footer.blade.php              # Global footer with links & indexing badges
│       │       ├── head.blade.php                # Meta tags, SEO & Tailwind CDN setup
│       │       ├── header.blade.php              # UGC-orange header banner with announcement marquee
│       │       └── navbar.blade.php              # Top responsive navigation bar & dropdowns
│       ├── panel/                                # Admin panel views:
│       │   ├── dashboard.blade.php               # Admin overview with KPI cards, charts & quick actions
│       │   ├── auth/
│       │   │   └── signin.blade.php              # Metronic classic sign-in page
│       │   ├── board/                            # Editorial board management CRUD views:
│       │   │   ├── _form.blade.php               # Shared scholar form partial with validation
│       │   │   ├── create.blade.php              # Add new editorial/advisory board scholar
│       │   │   ├── edit.blade.php                # Edit board scholar profile
│       │   │   ├── index.blade.php               # Board members table with type filters & status toggles
│       │   │   └── show.blade.php                # Board scholar detailed profile preview
│       │   ├── books/                            # Publication management CRUD views:
│       │   │   ├── create.blade.php              # Add new manuscript/book with PDF upload
│       │   │   ├── edit.blade.php                # Edit manuscript metadata & file
│       │   │   ├── index.blade.php               # Publications datatable with status & screening badges
│       │   │   └── show.blade.php                # Publication preview & 3-step plagiarism verification card
│       │   └── plagiarism/
│       │       └── index.blade.php               # Plagiarism tools workbench, scratchpad & screening queue
│       └── web/                                  # Public website views:
│           ├── aboutUs.blade.php                 # Journal profile, aims, multidisciplinary scope & indexing
│           ├── board.blade.php                   # Editorial Board with tabs, real-time filter & details modal
│           ├── books.blade.php                   # Published articles & research paper archive
│           ├── contact.blade.php                 # Publisher & editorial office contacts + inquiry form
│           ├── details.blade.php                 # Single article viewer with PDF viewer & citation metadata
│           ├── home.blade.php                    # Homepage with welcome hero, stats, and latest papers
│           ├── publication.blade.php             # Publication frequency, peer review policy & ethics
│           ├── guidelines/                       # Author submission guidelines & templates:
│           │   ├── aside.blade.php               # Shared guidelines navigation, PDF download & checklist sidebar
│           │   ├── author-guidelines.blade.php
│           │   ├── manuscript-template-part-a.blade.php
│           │   └── manuscript-template-part-b.blade.php
│           ├── partials/                         # Reusable public page partials:
│           │   ├── board-member-card.blade.php   # Editorial board member card view
│           │   ├── board-member-table.blade.php  # Academic table view with filter data attributes
│           │   └── issue-sidebar.blade.php       # Dynamic DB-driven Volume & Monthly Issue (1-12) archive
│           └── privacy/                          # Official journal policy pages:
│               ├── aside.blade.php               # Shared policy navigation, PDF download & journal details sidebar
│               ├── copyright-policy.blade.php
│               ├── plagiarism-policy.blade.php
│               └── publication-ethics.blade.php
└── routes/
    ├── console.php                               # Artisan scheduled tasks and console commands
    ├── panel.php                                 # Authenticated admin panel routes (dashboard, books, auth)
    └── web.php                                   # Public journal routes (home, board, publications, policies)
```

---

## 🚀 Recommended Next Steps for Future Developers

1. **Manuscript Submission Portal:** Build author manuscript submission forms for uploading Part A (Title page with author metadata) and Part B (Anonymized manuscript for double-blind review).
2. **Peer Review Process Page:** Create a dedicated route and view for `/peer-review-process` (from `PEER REVIEW PROCESS.txt`).
3. **Volume & Monthly Issue Management:** Implement archive filtering by Volume and Issue number (Issues 1 to 12).
