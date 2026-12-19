# Plagiarism Checker Tools & Laravel Implementation Guide

Reference guide for **Zankhana International E-Journal** (`booknest`) explaining what plagiarism checker tools do, how the public tools compare, and the three architectural options for implementing plagiarism screening inside this Laravel project.

---

## 1. What Are Plagiarism Checker Tools?

Plagiarism checker tools scan a manuscript or document (`.pdf`, `.docx`, or plain text) against published web pages, documents, and research repositories to detect **copied, matching, or unattributed text**.

### Core Functions
- **Text Comparison:** Checks sentences/phrases against billions of indexed sources.
- **Similarity Report (%):** Outputs a similarity percentage (e.g., *12% Matched, 88% Unique*) and highlights matching passages with source URLs.
- **Citation Verification:** Helps editors identify missing quotation marks, uncredited paraphrasing, or duplicate submissions.

### About the Listed Online Tools
- `https://www.quetext.com/plagiarism-checker`
- `https://www.duplichecker.com/`
- `https://smallseotools.com/plagiarism-checker/`
- `https://plagiarismdetector.net/`

These are **public web-based plagiarism checkers** (typically freemium with per-scan word limits in the browser).
- **Important limitation:** They are built as **browser web UIs** (often guarded by CAPTCHAs, session limits, and ads) and do **not** provide free public REST APIs for direct Laravel backend integration.
- **Policy reminder:** As stated in our [Plagiarism Policy](../../resources/views/web/privacy/plagiarism-policy.blade.php), a similarity percentage alone never decides acceptance or rejection—editors must inspect highlighted matches to exclude bibliographies, standard terminology, and properly cited quotations.

---

## 2. Three Ways to Implement Plagiarism Checking in Laravel (`booknest`)

### Option 1: Semi-Automated Editor Workflow (External Web Tools + DB Tracking)
Editors continue screening manuscripts in browser tools (Quetext, DupliChecker, Turnitin/iThenticate), while Laravel prepares the text and records the verification audit trail before publishing.

- **Architecture in `booknest`:**
  1. Admin uploads a manuscript PDF via `FileUploadService` (`panel/books/create`).
  2. Laravel extracts plain text from the PDF (e.g., via `smalot/pdfparser`) and displays a **"Copy Manuscript Text"** button alongside quick links to external checkers inside `panel/books/show`.
  3. Editor runs the check in Quetext / DupliChecker / institutional software and logs `similarity_score`, `plagiarism_status` (`pending` / `cleared` / `flagged`), and `plagiarism_notes` on the record.
  4. Only manuscripts marked `cleared` are toggled `is_active = 1` (published).

---

### Option 2: Fully Automated External Plagiarism API (In-App Integration)
Laravel automatically sends uploaded PDFs/text via HTTP to an **API-first plagiarism provider** (such as Copyleaks API, PlagiarismCheck.org API, Winston AI, or iThenticate/Turnitin API).

- **Architecture in `booknest`:**
  1. Upload PDF via `FileUploadService`.
  2. Dispatch a queued background job (`CheckBookPlagiarismJob`) calling `app/Services/PlagiarismService.php` (`Http::post(...)`).
  3. Provider scans web & academic indexes and calls a Laravel webhook route with the similarity score and matched source URLs.
  4. Store the structured report in `tbl_books` / `tbl_plagiarism_reports` and render the report inside `panel/books/show`.

---

### Option 3: Self-Hosted Internal Duplicate Check (Local Database Only)
Laravel checks newly uploaded manuscripts **only against manuscripts already stored in `tbl_books`** (no external internet calls).

- **Architecture in `booknest`:**
  1. Extract PDF text on upload and save normalized text or n-gram/shingle hashes in a dedicated table (e.g., `book_texts`).
  2. Run text similarity matching (n-gram overlap / TF-IDF / `similar_text`) against existing books in `tbl_books`.
  3. Instantly flags internal duplicate submissions or self-plagiarism within Zankhana E-Journal.
- **Limitation:** Cannot detect text copied from external websites or other journals.

---

## 3. Side-by-Side Contrast

| Feature | Option 1: Manual Tools + DB Tracking | Option 2: External Plagiarism API | Option 3: Local DB Check Only |
|---|---|---|---|
| **Works with Quetext / DupliChecker / SmallSEOTools?** | **Yes** (used manually in browser) | **No** (requires a paid API provider) | **No** (100% local PHP/DB) |
| **Checks the whole Internet?** | **Yes** (public web; academic DBs with paid tools) | **Yes** (web + academic indexes) | **No** (only checks your `tbl_books`) |
| **Automation level** | Semi-auto (extract text + log score) | **100% automated** (queue + webhook) | **100% automated** |
| **Cost** | **Free** (or manual tool plan) | **Paid per scan / API subscription** | **Free** |
| **Development effort** | **Low** | **High** | **Medium** |
| **Data privacy** | Depends on external website | Contracted API terms | **Highest** (files never leave server) |

---

## 4. Recommended Roadmap for *Zankhana International E-Journal*

1. **Phase 1 (Immediate — Option 1):**
   - Add `similarity_score` (`decimal(5,2)` nullable), `plagiarism_status` (`enum: pending, cleared, flagged`), `plagiarism_notes` (`text` nullable), and `plagiarism_checked_at` (`timestamp` nullable) to `tbl_books`.
   - Add a **Plagiarism Screening** card in `panel/books/show` to copy extracted PDF text and record the editor's verified similarity score before setting `is_active = 1`.
2. **Phase 2 (Optional Free Enhancement — Option 3):**
   - Pair Phase 1 with an internal `tbl_books` text-overlap check to automatically catch duplicate submissions inside the journal archive.
3. **Phase 3 (Scale-Up — Option 2):**
   - Integrate a commercial API provider inside `app/Services/PlagiarismService.php` with Laravel Queues once submission volume justifies per-manuscript API costs.
