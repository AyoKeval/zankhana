# Website Shortest Core Color Palette

Compressed palette consolidating all colors used across the **Zankhana International E-Journal** website into **13 essential colors**:

| Role | Name / Tailwind Class | Hex | Where to Use |
|---|---|---|---|
| **Primary Brand** | `ugcOrange` | `#f37021` | Navbar, logo, ISSN, primary buttons, active tabs/links |
| **Primary Hover** | `ugcDark` | `#d95a15` | Button hover (`hover:bg-ugcDark`) & dark accents |
| **Brand Tint** | `orange-50` | `#fff7ed` | Active sidebar items, highlight banners, hover rows |
| **Brand Border** | `orange-200` | `#fed7aa` | Borders on active items, banners & notice cards |
| **Card Surface** | `white` | `#ffffff` | Header, cards, modals, main content panels |
| **Soft Surface** | `gray-50` | `#f9fafb` | Page/filter backgrounds & subtle containers |
| **Border / Divider** | `gray-200` | `#e5e7eb` | Card borders, section dividers, table lines |
| **Muted Text** | `gray-500` | `#6b7280` | Subtitles, metadata, captions, inactive icons |
| **Body & Headings** | `gray-900` / `gray-800` | `#111827` | Headings, body text, top utility bar, footer (`bg-gray-900`) |
| **Success** | `emerald-700` | `#047857` | Published status & non-zero issue counts `(01)` |
| **Info / Links** | `blue-600` | `#2563eb` | Academic profile links & informational badges |
| **Warning** | `amber-600` | `#d97706` | Warnings, maintenance & session notices |
| **Danger / Alert** | `red-600` | `#dc2626` | Errors, required `*`, marquee notice |

---

### Compression Summary (What Was Merged)
- `orange-100 / 300 / 500 / 600` & `ugcLight (#fff5ee)` → merged into **`#f37021`**, **`#fff7ed`**, **`#fed7aa`**
- `stone-50`, `#fafaf9`, `#f8fafc`, `gray-100 / 300` → merged into **`#f9fafb`** & **`#e5e7eb`**
- `gray-400 / 600 / 700`, `#1e293b` → merged into **`#6b7280`** & **`#111827`**
- `green-*` → merged into **`emerald-700` (`#047857`)**
- `indigo-*` → merged into **`blue-600` (`#2563eb`)**
- `rose-*` → merged into **`red-600` (`#dc2626`)**

# Website Color Palette & Design Tokens

Complete reference of all colors configured and used across the **Zankhana International E-Journal** public website (`resources/views/layouts/web/`, `resources/views/web/`, and `resources/views/error/`).

---

## 1. Brand & Primary Theme Colors

Defined in `tailwind.config` inside [`resources/views/layouts/web/head.blade.php`](../../resources/views/layouts/web/head.blade.php) and [`resources/views/error/layout.blade.php`](../../resources/views/error/layout.blade.php):

| Token / Class | Hex Value | Usage |
|---|---|---|
| `ugcOrange` | `#f37021` | Primary brand color: navbar background, logo heading, ISSN highlight, primary buttons, active tabs/links, icons, section accents |
| `ugcDark` | `#d95a15` | Hover/pressed state for primary buttons (`hover:bg-ugcDark`) and dark orange accents |
| `ugcLight` | `#fff5ee` | Soft warm tint used in error page highlights (`resources/views/error/layout.blade.php`) |

### Brand Orange Support Scale (Tailwind `orange-*`)
| Tailwind Class | Hex | Usage |
|---|---|---|
| `orange-50` | `#fff7ed` | Active sidebar items, gradient highlight banners (`from-orange-50 to-white`), notice boxes, hover rows (`hover:bg-orange-50`) |
| `orange-100` | `#ffedd5` | Numbered policy/guideline badges (`bg-orange-100 text-ugcOrange`), subtle icon containers |
| `orange-200` | `#fed7aa` | Borders on active sidebar links, highlight banners, checklists, and active issue banners |
| `orange-300` | `#fdba74` | Focus/accent borders and hover rings |
| `orange-500` | `#f97316` | Accent highlights and secondary indicators |
| `orange-600` | `#ea580c` | Deep orange borders/dividers (`border-orange-600/30` in Issue widget header) |

---

## 2. Layout, Surface & Background Colors

| Section | Classes / Hex | Value | Where Used |
|---|---|---|---|
| **Top Utility Bar** | `bg-gray-800` / `text-gray-300` | `#1f2937` / `#d1d5db` | Accessibility bar (`Home`, `Skip to main content`, `Contact Us`, `Login`) |
| **Header Branding Banner** | `bg-white` | `#ffffff` | Main logo, Impact Factor, and ISSN header |
| **Main Navigation Bar** | `bg-ugcOrange` / `text-white` | `#f37021` / `#ffffff` | Primary menu, dropdown menus (`min-w-56 bg-ugcOrange`) |
| **Navbar Active / Hover** | `bg-black/20` / `hover:bg-black/10` | `rgba(0,0,0,0.2)` / `0.1` | Active route highlight and desktop hover state |
| **Marquee Notification Bar** | `#f8fafc` bg, `#e2e8f0` border, `#dc2626` text | Slate 50 / 200 / Red 600 | Submission & issue date scrolling banner (`.marquee-container`) |
| **Main Page & Cards** | `bg-white`, `bg-gray-50`, `bg-stone-50` | `#ffffff`, `#f9fafb`, `#fafaf9` | Content cards, filter bars, Issue widget scroll area |
| **Error Page Canvas** | `#fafaf9` + radial dots (`#f3712080`, `#d95a1580`) | Warm stone + 50% orange | Subtle dotted background in `resources/views/error/layout.blade.php` |
| **Global Footer** | `bg-gray-900` / `text-gray-400` / `border-gray-800` | `#111827` / `#9ca3af` / `#1f2937` | Footer background, links, publisher attribution, and version bar |

---

## 3. Neutral Text & Border Scale (Tailwind `gray-*`)

| Tailwind Class | Hex | Usage |
|---|---|---|
| `gray-900` | `#111827` | Page titles (`h1`), section headings (`h2`/`h3`), card titles, dark secondary buttons (`Show All Issues`) |
| `gray-800` | `#1f2937` | Default `<body>` text, top utility bar background, subheadings |
| `slate-800` (`#1e293b`) | `#1e293b` | Default body text on error pages |
| `gray-700` | `#374151` | Standard paragraph copy, inactive sidebar links, checklist items, secondary button text |
| `gray-600` | `#4b5563` | Subtitles, author names, italic notices, footer separators |
| `gray-500` | `#6b7280` | Helper descriptions, metadata labels, empty state copy |
| `gray-400` | `#9ca3af` | Overline widget headers (`All Policies`, `Journal Details`), muted `(00)` issue counts, chevron icons, footer text |
| `gray-300` | `#d1d5db` | Form input borders, outline button borders (`border-gray-300`), top bar text |
| `gray-200` | `#e5e7eb` | Primary card borders, section header dividers (`border-b border-gray-200`) |
| `gray-100` | `#f3f4f6` | Filter bar borders, card internal dividers, badge backgrounds (`bg-gray-100`) |
| `gray-50` | `#f9fafb` | Filter toolbars, policy review notice boxes, hover states (`hover:bg-gray-50`) |

---

## 4. Semantic & Status Colors

Used for status badges, alerts, research profile links, issue publication counters, and error pages:

### Success / Published (`emerald-*`, `green-*`)
| Classes | Hex | Usage |
|---|---|---|
| `emerald-50` / `emerald-100` / `emerald-200` | `#ecfdf5` / `#d1fae5` / `#a7f3d0` | Success alerts, verified/open-access badges |
| `emerald-500` / `emerald-600` / `emerald-700` / `emerald-800` | `#10b981` / `#059669` / `#047857` / `#065f46` | Non-zero issue publication counts `(01)`, active issue labels, confirmation icons |
| `green-100` / `green-700` | `#dcfce7` / `#15803d` | Active status indicators |

### Info / Academic Profiles (`blue-*`, `indigo-*`)
| Classes | Hex | Usage |
|---|---|---|
| `blue-50` / `blue-100` / `blue-200` | `#eff6ff` / `#dbeafe` / `#bfdbfe` | Academic & Research profile badges (Google Scholar / ResearchGate links), info panels |
| `blue-500` / `blue-600` / `blue-700` | `#3b82f6` / `#2563eb` / `#1d4ed8` | Profile link text and icons |
| `indigo-500` | `#6366f1` | Accent icons / badges |

### Warning / Maintenance (`amber-*`)
| Classes | Hex | Usage |
|---|---|---|
| `amber-50` / `amber-100` / `amber-200` | `#fffbeb` / `#fef3c7` / `#fde68a` | Warning banners, `503` maintenance & `419` session expired notices |
| `amber-500` / `amber-600` / `amber-800` / `amber-900` | `#f59e0b` / `#d97706` / `#92400e` / `#78350f` | Warning icons and dark amber heading/body text |

### Danger / Error (`red-*`, `rose-*`)
| Classes | Hex | Usage |
|---|---|---|
| `red-50` / `red-100` / `red-200` | `#fef2f2` / `#fee2e2` / `#fecaca` | Error alert cards (`500`, `db`, `403`, `429`), validation error containers |
| `red-500` / `red-600` / `red-700` | `#ef4444` / `#dc2626` / `#b91c1c` | Required field asterisks, marquee alert text (`#dc2626`), error headings/icons |
| `rose-50` / `rose-100` / `rose-200` / `rose-500` / `rose-600` / `rose-700` | `#fff1f2` – `#be123c` | Forbidden/error status accents (`403` / `429`) |

---

## 5. Common UI Component Patterns

| Component | Standard Tailwind Classes |
|---|---|
| **Primary CTA Button** | `bg-ugcOrange hover:bg-ugcDark text-white font-bold rounded-lg shadow-sm transition` |
| **Secondary Outline Button** | `bg-white border border-gray-300 text-gray-700 hover:text-ugcOrange hover:border-ugcOrange font-bold rounded-lg shadow-sm transition` |
| **Standard Card** | `bg-white rounded-xl border border-gray-200 shadow-sm` |
| **Highlight Banner** | `bg-gradient-to-r from-orange-50 to-white rounded-xl border border-orange-200 shadow-sm` |
| **Sidebar Link (Active)** | `bg-orange-50 text-ugcOrange border border-orange-200 font-bold rounded-lg` |
| **Sidebar Link (Default)** | `text-gray-700 hover:bg-gray-50 hover:text-ugcOrange font-medium rounded-lg transition` |
| **Form Input Focus** | `border-gray-300 focus:ring-2 focus:ring-ugcOrange focus:border-ugcOrange` |

---

## 6. Tailwind Config Reference

Used in [`resources/views/layouts/web/head.blade.php`](../../resources/views/layouts/web/head.blade.php):

```js
tailwind.config = {
  theme: {
    extend: {
      colors: {
        ugcOrange: '#f37021',
        ugcDark: '#d95a15',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      }
    }
  }
}
```
