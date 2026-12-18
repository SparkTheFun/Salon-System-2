# Salon Module System (App) — Software Design Document

**Status:** Proposed  
**Version:** 1.0  
**Date:** 2026-12-16  
**Deployment target:** Localhost first; production after validation  
**Recommended stack:** PHP 8.3+, Laravel 12, Blade, Livewire, Alpine.js, PostgreSQL

## 1. Purpose

Salon Module System is a salon operations application for clients, services,
stations, staff schedules, appointments, and business performance. It supports
different workflows for nail, hair, and body services while preventing staff
and station conflicts.

The first release runs on localhost with disposable demo data and remains
structured for later hosted deployment.

## 2. Users and permissions

| Role | Main permissions |
|---|---|
| Owner | Full salon setup, staff, services, stations, schedules, reports |
| Manager | Daily operations, team scheduling, appointments, clients, KPIs |
| Receptionist | Clients, bookings, rescheduling, check-in, payments |
| Stylist/Technician | Assigned schedule, client history, service notes, statuses |

All salon-owned records are scoped to the authenticated user's salon. Policies
must reject cross-salon reads and writes.

## 3. Functional modules

### 3.1 Dashboard and KPI

The dashboard shows today's schedule, occupancy, alerts, quick actions, and
period comparisons. KPI cards support today, week, month, and custom ranges.

Initial KPIs:

- booked, completed, cancelled, and no-show appointments;
- service revenue and average ticket value;
- staff utilization: booked service minutes / available minutes;
- station utilization: booked station minutes / available station minutes;
- rebooking rate: completed visits with a future appointment / completed visits;
- new versus returning clients;
- average wait time when check-in timestamps exist;
- rejected scheduling conflicts.

KPIs must be calculated from persisted appointment/payment data. Cancelled
appointments are excluded from revenue and utilization by default.

### 3.2 Scheduling

Support day/week views and appointment create, edit, confirm, check-in, start,
complete, cancel, and no-show actions. Times are stored in UTC and rendered in
the salon timezone. End time defaults to the selected service duration.

The UI may warn about availability, but a database transaction is the final
guard against overlapping staff or station bookings.

### 3.3 Client management

Client profiles contain contact details, consent, preferences, private notes,
appointments, payments, visit history, and client-specific service versions.
Email is unique within a salon when present, not globally.

### 3.4 Staff and availability

Manage staff profiles, roles, working hours, breaks, time off, commission
settings, service eligibility, and station eligibility.

### 3.5 Service catalog

Services contain category, name, duration, price in integer cents, active flag,
required station type, required equipment, and optional processing stages.

Initial categories:

- **Nail:** manicure, pedicure, nail art, gel/removal;
- **Hair:** haircut, backwash, coloring, styling/blow-dry;
- **Body:** massage and other configured treatments.

New categories must be configurable without a schema rewrite.

### 3.6 Station and room mapping

Stations are physical or logical resources. Each has a type, label, zone,
capacity, active state, and optional equipment list.

Initial station types:

- manicure station;
- pedicure station;
- haircut station;
- backwash station;
- massage room/bed;
- styling station;
- shelving/storage unit;
- waiting chair.

Service-to-station mapping determines valid stations. A booking may require one
primary station and can later support multiple resources. Shelving units and
waiting chairs are mapped resources but are not bookable service stations unless
enabled by the owner.

### 3.7 Administration

Owners configure salon identity, timezone, opening hours, services, station map,
staff, currency, and demo data. Demo reset is localhost-only and disabled in
production.

## 4. Client-specific service versioning

“Version per client” means each visit preserves the service configuration used
at booking time while the catalog can change later.

Each appointment stores an immutable snapshot of:

- service name, category, duration, and price;
- required station type;
- assigned staff member and station;
- client preferences or formula notes relevant to that visit;
- catalog version or snapshot timestamp.

The client profile may also store preferred service variant, preferred staff,
allergy/sensitivity flags, and repeatable notes, subject to consent and privacy
rules. Historical appointments must never change when the service catalog is
edited.

## 5. Core data model

Every salon-owned table includes salon_id and foreign keys.

- users: authenticated accounts;
- salons: business identity, timezone, branding, currency;
- salon_user: membership and role;
- clients: contact, preferences, notes, consent timestamps;
- staff_profiles: staff details, capabilities, commission settings;
- services: current service catalog records;
- service_versions: immutable duration, price, category, station requirements;
- staff_service: staff eligibility mapping;
- stations: resource map and active state;
- station_service: allowed service/station mappings;
- business_hours: weekly opening hours and breaks;
- staff_time_off and station_time_off: unavailable ranges;
- appointments: client, staff, service version, station, UTC start/end, status;
- appointment_events: lifecycle and schedule audit trail;
- client_service_profiles: client-specific preferences and variants;
- payments: amount, method, status, tip, refund reference;
- settings: salon-scoped configuration;
- kpi_daily_summaries: optional cached reporting aggregates.

Store money as integer cents, timestamps in UTC, and IDs as UUIDs or ULIDs.

## 6. Critical invariants

1. An appointment belongs to the current user's salon.
2. Start time is before end time and matches service duration by default.
3. A staff member cannot have overlapping active appointments.
4. A station cannot have overlapping active appointments.
5. Staff must be eligible for the selected service.
6. The assigned station must match the service mapping.
7. Cancelled appointments cannot be completed or block future bookings.
8. Conflict checks and writes run in one transaction with database locking.
9. Status and schedule changes create audit events.
10. Historical service snapshots are immutable.

## 7. Appointment conflict algorithm

The CreateAppointment and UpdateAppointment actions must:

1. Validate with a Laravel Form Request.
2. Authorize the salon, service version, staff member, and station.
3. Calculate end time from the service duration unless an authorized override exists.
4. Begin a database transaction.
5. Lock relevant staff and station rows.
6. Find active appointments where start_at is before requested_end and end_at is
   after requested_start.
7. Return a validation error if a conflict exists.
8. Persist the appointment and immutable service snapshot.
9. Persist an appointment_events row.
10. Commit, then dispatch notifications.

The UI is never the only conflict guard. PostgreSQL timestamp-range exclusion
constraints may be added as a second defense.

## 8. Routes and screens

### Public/local

- / — SalonFlow landing page;
- /login and /forgot-password — authentication;
- /book/{salon} — deferred public booking flow.

### Authenticated

- /dashboard — schedule summary, KPI cards, alerts, quick actions;
- /appointments — day/week calendar and editor;
- /clients and /clients/{client} — client list and history;
- /team — staff, hours, time off, eligibility;
- /services — service catalog and versions;
- /stations — station map and service mappings;
- /reports — KPI detail and exports;
- /settings — salon, timezone, roles, demo controls.

## 9. Recommended application structure

    app/
      Actions/Appointments/
      Actions/Kpis/
      Actions/Stations/
      Livewire/Dashboard/
      Livewire/Appointments/
      Livewire/Clients/
      Livewire/Staff/
      Livewire/Services/
      Livewire/Stations/
      Models/
      Policies/
      Rules/
    database/migrations/
    database/seeders/
    resources/views/layouts/
    resources/views/components/
    resources/views/livewire/
    routes/web.php
    tests/Feature/

Use policies for access, Form Requests for validation, application actions for
multi-step writes, queued jobs for reminders/reports, and interfaces for future
payment and messaging providers.

## 10. MVP implementation sequence

### Slice 1 — localhost foundation

- Create Laravel configuration and authentication.
- Add salons, users, clients, services, staff, stations, and appointments.
- Seed one demo salon with hair and nail station mappings.
- Build dashboard and appointment day view.

### Slice 2 — proof workflow

1. Sign in as salon owner.
2. Create a client, service, staff member, and station mapping.
3. Create an appointment for today.
4. Attempt a conflicting appointment for the same staff member or station.
5. Show an inline validation message and persist no conflicting row.
6. Cancel the original appointment.
7. Book the same time again successfully.
8. Verify KPI cards and appointment event history.

### Slice 3 — operating completeness

Add week view, working hours, time off, service versions, client profiles,
station administration, and feature tests for tenant isolation, overlap
rejection, lifecycle, and KPI totals.

## 11. Non-functional requirements

- PHP 8.3+, Laravel 12, PostgreSQL 16+, optional Redis for queues/cache;
- responsive and accessible UI with semantic headings and visible focus states;
- no credentials, private notes, or payment secrets in logs;
- migrations run through deployment tooling, never a browser request;
- audit authentication failures, permission failures, appointment changes, and provider failures;
- automated tests run against an isolated test database.

## 12. Localhost environment

Use a local .env, PostgreSQL, and optional Redis. A local-only seed command
creates a demo salon, owner, staff, services, stations, clients, and today's
appointments. Demo credentials must never be committed as production secrets.

Suggested commands:

    php artisan migrate --seed
    php artisan serve
    php artisan queue:listen
    php artisan test

## 13. Deferred scope

Public booking, SMS, deposits, Stripe payments, tips/refunds, commissions,
inventory, multi-location permissions, native mobile apps, campaigns, loyalty,
accounting integrations, and AI features are deferred until core booking and
station allocation are proven.

## 14. Open decisions

1. Confirm Laravel + Livewire and PostgreSQL.
2. Decide whether payments are needed before public booking.
3. Decide whether SMS is excluded from MVP; email is recommended first.
4. Select production hosting after localhost acceptance.
5. Confirm whether station capacity can exceed one in release 1.
6. Confirm whether duration overrides require owner/manager approval.
