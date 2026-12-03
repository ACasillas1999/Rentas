# DESIGN.MD — Rentas Client Portal

## Brand Identity

This is a **tenant-facing portal** for a real estate rental management system called "Rentas"
(also referenced as "Arrendamientos"). Maintain a professional, trustworthy, and clean aesthetic
consistent with the admin system.

---

## Color Palette

| Token              | Value       | Usage                          |
|--------------------|-------------|--------------------------------|
| `--bg`             | `#f2f5fb`   | Page background                |
| `--surface`        | `#ffffff`   | Cards, panels                  |
| `--surface-soft`   | `#f7f9fc`   | Table headers, subtle sections |
| `--text`           | `#182230`   | Primary body text              |
| `--muted`          | `#66768a`   | Labels, secondary info         |
| `--border`         | `#dfe6f1`   | Card and input borders         |
| `--primary`        | `#2063cf`   | Main brand blue, CTAs          |
| `--primary-dark`   | `#194ea4`   | Button hover states            |
| `--sidebar`        | `#0f1b2e`   | Navigation background          |
| `--sidebar-soft`   | `#142844`   | Navigation gradient end        |
| `--sidebar-text`   | `#c8d4e4`   | Nav link text                  |
| `--sidebar-active` | `#243b5f`   | Active nav item background     |
| `--success`        | `#1b7b39`   | Paid / confirmed status text   |
| `--success-bg`     | `#e9fbe8`   | Paid status background         |
| `--danger`         | `#a13434`   | Overdue / error text           |
| `--danger-bg`      | `#ffe6e6`   | Overdue status background      |

### Page Background Gradient
Apply a radial gradient on `<body>`:
```css
background:
  radial-gradient(circle at 10% -15%, #dce7ff 0%, transparent 35%),
  radial-gradient(circle at 100% 0%,  #e8f3ff 0%, transparent 30%),
  #f2f5fb;
```

### Status Badge Color Map (portal-specific)

| Status                  | Background  | Text color  |
|-------------------------|-------------|-------------|
| Pendiente               | `#ffe6e6`   | `#a13434`   |
| Facturado               | `#fdf1c9`   | `#8a5a0b`   |
| Comprobante enviado     | `#fff3e0`   | `#7a4400`   |
| Pagado                  | `#dbf8e1`   | `#19703a`   |

---

## Typography

- **Font stack**: `"Trebuchet MS", "Segoe UI", Tahoma, sans-serif`
- **H1**: `1.58rem`, bold, color `#182230`
- **H3**: `1.05rem`, bold, margin-bottom `0.9rem`
- **Body / table cells**: `0.92rem`
- **Form labels**: `0.85rem`, weight `600`, color `#384658`
- **Uppercase section labels**: `0.78rem`, letter-spacing `0.7px`, color `#66768a`
- **Muted / helper text**: `0.87rem`, color `#66768a`

---

## Shape & Spacing

| Element            | Border Radius | Shadow / Border                            |
|--------------------|---------------|--------------------------------------------|
| Cards              | `14px`        | `0 8px 20px rgba(15,45,100,0.05)` + `1px solid #dfe6f1` |
| Buttons            | `8px`         | none                                       |
| Badges (pills)     | `999px`       | none                                       |
| Inputs / selects   | `8px`         | `1px solid #ccd7e6`                        |
| Modals             | `14px`        | `0 14px 30px rgba(8,18,34,0.28)`           |
| Nav links          | `10px`        | `1px solid transparent` → hover border    |
| Nav groups         | `12px`        | `1px solid rgba(255,255,255,0.11)`         |
| Topbar             | `14px`        | `1px solid #dfe6f1`, backdrop-blur `3px`   |
| Alert banners      | `10px`        | `1px solid` (color-matched)               |
| Pagination buttons | `7px`         | `1px solid #dfe6f1`                        |

- **Card padding**: `1rem`
- **Content padding desktop**: `1.5rem 2rem`
- **Content padding mobile**: `1.2rem 1rem`
- **Grid gap**: `1rem`

---

## Navigation — Bottom Bar (Mobile Portal)

The client portal uses a **bottom navigation bar** (no sidebar). Dark background matching the admin sidebar. 4 items with icon + label:

| # | Icon | Label        | Route          |
|---|------|--------------|----------------|
| 1 | 🏠   | Inicio       | /portal        |
| 2 | 💳   | Mis Cargos   | /portal/cargos |
| 3 | 📄   | Documentos   | /portal/docs   |
| 4 | 👤   | Mi Perfil    | /portal/perfil |

- Background: `linear-gradient(180deg, #0f1b2e 0%, #142844 100%)`
- Active item: bg `#243b5f`, text `#ffffff`, border `1px solid rgba(255,255,255,0.16)`
- Inactive text: `#c8d4e4`
- Icon wrapper: `26px × 26px`, radius `7px`, bg `rgba(255,255,255,0.09)`

---

## Components

### Cards
```
background: #ffffff
border: 1px solid #dfe6f1
border-radius: 14px
padding: 1rem
box-shadow: 0 8px 20px rgba(15, 45, 100, 0.05)
```

### Buttons

| Variant      | Background  | Text       | Hover bg    |
|--------------|-------------|------------|-------------|
| btn-primary  | `#2063cf`   | `#ffffff`  | `#194ea4`   |
| btn-light    | `#e8effa`   | `#1a3b6d`  | `#dbe7f8`   |
| btn-danger   | `#ffe6e6`   | `#a13434`  | —           |

- Padding: `0.45rem 0.78rem`
- Font size: `0.88rem`
- Border-radius: `8px`
- Transition: `0.15s ease`

### Status Badges
```
border-radius: 999px
padding: 0.22rem 0.55rem
font-size: 0.76rem
font-weight: 700
```
Use the Status Badge Color Map above.

### Inputs / Textareas / Selects
```
border: 1px solid #ccd7e6
border-radius: 8px
padding: 0.53rem
font-size: 0.91rem
background: #ffffff
```
Focus state:
```
border-color: #7aa2e8
box-shadow: 0 0 0 3px rgba(32, 99, 207, 0.13)
outline: none
```

### Topbar (page header bar)
```
background: rgba(255, 255, 255, 0.86)
backdrop-filter: blur(3px)
border: 1px solid #dfe6f1
border-radius: 14px
padding: 0.85rem 1rem
```

### Alert Banners
- **Success**: bg `#e9fbe8`, border `#beeccb`, text `#1b7b39`
- **Error**: bg `#fff2f2`, border `#ffd1d1`, text `#a13434`
- Padding: `0.72rem 0.9rem`, radius `10px`, font-size `0.9rem`

### Tables
```
border-collapse: collapse
border: 1px solid #dfe6f1
border-radius: 12px
overflow: hidden
```
- `th`: bg `#f7f9fc`, weight `700`, color `#2a3f5d`
- `td`: padding `0.65rem`, font-size `0.92rem`, border-bottom `1px solid #e9eef6`
- Row hover: `#fafcff`

---

## Animations

| Name         | From                              | To                  | Duration     |
|--------------|-----------------------------------|---------------------|--------------|
| pageFadeIn   | opacity 0, translateX(15px)       | opacity 1, X(0)     | 0.45s ease-out |
| card-appear  | opacity 0, translateY(10px)       | opacity 1, Y(0)     | 0.4s ease-out  |
| modal-in     | opacity 0, translateY(8px)        | opacity 1, Y(0)     | 0.15s ease-out |
| Nav/buttons  | —                                 | —                   | 0.2s ease      |

Apply `pageFadeIn` on `.content-shell` and `card-appear` on list cards with staggered `animation-delay`.

---

## Layout

- **Desktop**: Sidebar (260px fixed) + main content area, `display: flex`, `min-height: 100vh`
- **Portal mobile**: Full width, bottom navigation bar (60px height, fixed)
- **Grid columns**:
  - `grid-2`: `repeat(auto-fit, minmax(300px, 1fr))`
  - `grid-3`: `repeat(auto-fit, minmax(280px, 1fr))` → `repeat(3, 1fr)` at ≥992px
  - `grid-4`: `repeat(4, 1fr)` → 2 cols at ≤1024px → 1 col at ≤640px
- **Breakpoints**: 640px, 720px, 1024px, 1100px

---

## Tone & Language

- Language: **Spanish** (`lang="es"`)
- Formal but approachable for tenants
- Labels are concise and action-oriented
- Use title case for section headings
- Status labels always capitalized: `Pendiente`, `Facturado`, `Comprobante enviado`, `Pagado`
