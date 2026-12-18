# SalonFlow Design System

## Direction

SalonFlow is a calm, premium operations workspace for salons. The visual language combines warm neutrals, restrained borders, editorial serif headings, and dense but readable operational data. The dashboard reference is the primary composition: persistent navigation, a welcome banner, KPI strip, appointments, revenue trend, and three supporting activity panels.

## Source of truth

- Tokens: `resources/css/design-tokens.css`
- Global entry: `resources/css/app.css`
- Shared shell: `resources/views/layouts/app.blade.php`
- Dashboard prototype: `resources/views/dashboard.blade.php`
- Anonymous Blade components: `resources/views/components/`

## Tokens

Use the `--sf-*` tokens for new work. The 8-point scale is 4, 8, 12, 16, 24, 32, 40, 48, and 64px. Color roles are semantic, not page-specific. Cards use 24px internal padding in full-size modules; the compact dashboard cards use 16px to preserve the reference density.

## Typography

Use Playfair Display (or the system Georgia fallback) for display headings only. Use DM Sans (or the system sans fallback) for navigation, data, forms, labels, and buttons. Data values use tabular numerals. The current stack uses local/system fallbacks so the application has no external font dependency.

## Components

The component library lives under `resources/views/components/`. Components are intentionally server-rendered Blade components so they work with the existing Laravel stack without adding a UI dependency. Required states are represented through semantic classes and can be extended with `aria-*` attributes: default, hover, focus, active, disabled, loading, and error.

Core standards: 8px buttons and inputs, 12px cards, 14px large panels, visible `:focus-visible` outlines, semantic HTML, and status text that never relies on color alone.

## Responsive behavior

- 320–479px: one-column content, stacked KPIs, compact topbar, horizontal table scroll.
- 480–767px: one-column content with touch-friendly controls.
- 768–1023px: compact/collapsible sidebar and two-column dashboard where space allows.
- 1024px and up: persistent sidebar, two-column primary dashboard, three supporting panels.
- 1280px and up: capped content width with reference-like whitespace.
- 1536px and up: preserve the content cap rather than stretching cards excessively.

## Motion

Hover feedback is 150ms, press feedback is 100ms, dropdowns 180ms, modals 200ms, and sidebar transitions 220ms using `--sf-ease-standard`. Motion is subtle and always disabled or minimized under `prefers-reduced-motion`.

## Accessibility and QA

Use labels for all form controls, semantic headings, keyboard-accessible links and buttons, visible focus states, and status text. Before shipping a module, render it at desktop, tablet, and mobile widths; verify no horizontal overflow, inspect empty/loading/error states, and exercise primary navigation and forms.

## Product lens

**Primary user:** salon owner, manager, or front-desk coordinator.

**Daily job:** understand today's workload at a glance, spot capacity problems, and create or adjust a booking quickly.

**First-read object:** the next appointments and their status. Revenue is supporting context, not the primary workflow.

**Primary action:** create a new appointment.

**Density decision:** compact and balanced. The dashboard should fit the operational summary above the fold on desktop while keeping rows readable and touch targets usable on mobile.

**Prohibited defaults:** generic blue SaaS styling, giant decorative gradients, meaningless icon grids, dense tables without status context, and fake analytics that obscure the booking workflow.

## Dashboard composition

1. **Shell:** persistent sidebar, breadcrumb topbar, search affordance, notifications, and user identity.
2. **Welcome banner:** date, greeting, short operational context, and one primary booking action.
3. **Performance strip:** four equal stat cards with label, tabular value, and comparison signal.
4. **Work area:** appointments table is the largest panel; revenue trend is a smaller visual companion.
5. **Supporting panels:** services, team availability, and client activity use consistent list rows.

The main grid uses a 2:1 visual weight between appointments and revenue. Supporting panels share a row at desktop and stack in the order of operational importance on smaller screens.

## Component contract

Components are anonymous Blade components in `resources/views/components/` and should remain presentational. Controllers and actions own business rules; views format data and expose interaction targets.

| Component | Required contract | States |
| --- | --- | --- |
| `primary-button` | slot, `type`, optional `disabled` | default, hover, focus, active, disabled |
| `secondary-button` | slot, optional `disabled` | default, hover, focus, active, disabled |
| `icon-button` | accessible `label`, slot | default, hover, focus, disabled |
| `search-input` | `name`, `placeholder`, visible/hidden label | empty, populated, focus, error |
| `text-input` / `select-input` / `date-picker` | native form attributes | default, focus, disabled, error |
| `status-badge` | semantic `status` and text | booked, completed, cancelled, warning |
| `stat-card` / `dashboard-card` | label/value or slot | default, loading, empty, error |
| `data-table` / `pagination` | semantic table and navigation content | populated, empty, loading |
| `modal` / `confirmation-dialog` | labelled dialog content | closed, open, submitting, error |
| `dropdown` / `tooltip` | native summary/title fallback | closed, open, focus |
| `toast-notification` | status/live-region content | success, warning, danger |
| `sidebar` / `top-navigation` / `breadcrumb` | structural content | desktop, collapsed, mobile |
| `calendar-event` / `employee-avatar` / `station-card` | domain-specific content | available, occupied, selected |

When a component needs behavior beyond native HTML, add the smallest progressive-enhancement script in `resources/js/app.js`; do not introduce a dependency for a single interaction.

## Interaction rules

- Primary buttons always have a clear verb: “New appointment”, “Save appointment”, or “Confirm booking”.
- Destructive actions require a confirmation dialog and a specific consequence statement.
- Empty states explain what is missing and provide the next useful action.
- Form errors appear next to the field and are summarized at the top when there are multiple errors.
- Status is communicated with text plus color; never use color alone.
- Tables may scroll horizontally on mobile, but headers and first-column identity must remain understandable.
- Hover is a supplement; every action must work with keyboard focus and touch.

## Data and content rules

- Use real domain nouns: appointment, client, service, stylist, station, and booking.
- Display money with a currency symbol and two decimals for totals.
- Use the salon timezone for appointment presentation.
- Preserve server-rendered empty states when a collection has no rows.
- Do not invent performance data in production views. Prototype-only trends must be labelled until backed by an analytics query.
- Keep labels short enough for the smallest supported layout; use helper text for clarification.

## Visual QA checklist

- [ ] At 1280px, sidebar, hero, KPI strip, work area, and supporting panels align to the same content grid.
- [ ] At 768px, navigation collapses without hiding the current-page affordance and the primary panels remain readable.
- [ ] At 390px, content is single-column, controls remain touch-friendly, and no document-level horizontal overflow exists.
- [ ] Empty appointments, services, team, and client states have useful copy.
- [ ] Appointment status text remains legible in every semantic state.
- [ ] Keyboard focus is visible on navigation, buttons, form controls, dropdowns, and links.
- [ ] Reduced-motion preference removes non-essential movement.
- [ ] `npm run build` succeeds and `php artisan view:cache` succeeds.

## Current implementation boundary

The current application has a working dashboard and appointment-creation flow. The design system and component contracts are ready for the remaining modules—calendar, customers, services, employees, stations, inventory, payments, reports, and settings—but those modules should be implemented incrementally with their own data contracts and QA evidence rather than represented by placeholder navigation links.
