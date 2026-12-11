# Build: Vehicle Rental System (Laravel + Vue + Inertia)

You are helping me build a vehicle rental system from scratch. Customers rent motorbikes, cars, buses, trucks and vans. They must pay before they can take a vehicle, and every vehicle is tracked by GPS. I'm the developer and will review each phase before we move on.

## Tech stack

- Latest stable Laravel, PHP 8.3+, MySQL 8
- Vue 3 + Inertia.js, using Laravel's official Vue starter kit, with Tailwind CSS
- Laravel Reverb for real-time updates (later phase)
- Laravel Pest for tests
- Payments: Malawian mobile money (Airtel Money, TNM Mpamba) through a payment aggregator such as PayChangu, plus card and cash at the branch
- GPS tracking: hardware GPS trackers reporting to a self-hosted Traccar server. Our app reads from Traccar's API.

## How to work

- **Work one phase at a time.** At the end of each phase, stop and give me a short summary of what you built, the commands to run, and anything I need to decide. Don't start the next phase until I say so.
- **Before writing code in a phase, list the files you plan to create or change** and wait for my go-ahead if the list is large.
- **Follow Laravel conventions:** plural snake_case tables, singular models, `foreignId()->constrained()`, Form Requests for validation, Policies for authorisation, and Resource controllers where they fit.
- **Put business logic in Service or Action classes** (for example `app/Services/BookingService.php`), not in controllers or Vue components.
- **Use PHP backed enums** (`app/Enums`) for every ENUM column and cast them on the models.
- **Use `DECIMAL(12,2)` for money.** Never use floats. The default currency is MWK.
- **Don't add packages without asking**, except the ones listed in this prompt.
- **Write Pest feature tests** for the important rules: booking availability, payment confirmation and licence checks.
- **Keep the UI clean and simple.** Use Tailwind with a neutral palette and no heavy UI libraries.

## Database schema

Build the database exactly from this ERD. If you think something should change, tell me and ask before changing it. Tables marked "timestamps" use `$table->timestamps()`.

### Users & Customers

- **branches** (timestamps): id BIGINT [PK]; name VARCHAR(100); address VARCHAR(255); city VARCHAR(60); phone VARCHAR(20); latitude DECIMAL(10,7) [nullable]; longitude DECIMAL(10,7) [nullable]
- **users** (timestamps): id BIGINT [PK]; branch_id BIGINT [FK, nullable]; name VARCHAR(150); email VARCHAR(150) [UQ]; phone VARCHAR(20) [UQ]; password VARCHAR(255); role ENUM('admin','staff','customer'); status ENUM('active','suspended')
- **customers** (timestamps): id BIGINT [PK]; user_id BIGINT [FK, UQ]; national_id_number VARCHAR(30) [UQ]; date_of_birth DATE; address VARCHAR(255); licence_number VARCHAR(30) [nullable]; licence_class VARCHAR(10) [nullable]; licence_expiry DATE [nullable]; licence_image VARCHAR(255) [nullable]; id_image VARCHAR(255); verification_status ENUM('pending','verified','rejected'); verified_by BIGINT [FK, nullable]; verified_at TIMESTAMP [nullable]

### Fleet

- **vehicle_types** (timestamps): id BIGINT [PK]; name VARCHAR(50) [UQ]; required_licence_class VARCHAR(10) [nullable]; description TEXT [nullable]
- **vehicles** (timestamps): id BIGINT [PK]; vehicle_type_id BIGINT [FK]; branch_id BIGINT [FK]; registration_number VARCHAR(20) [UQ]; make VARCHAR(50); model VARCHAR(50); year YEAR; colour VARCHAR(30); seats TINYINT; fuel_type ENUM('petrol','diesel','electric'); transmission ENUM('manual','automatic') [nullable]; mileage INT; status ENUM('available','reserved','rented','maintenance','retired')
- **rental_rates** (timestamps): id BIGINT [PK]; vehicle_id BIGINT [FK]; rate_period ENUM('hourly','daily','weekly'); amount DECIMAL(12,2); deposit_amount DECIMAL(12,2); late_fee_per_hour DECIMAL(12,2); is_active BOOLEAN
- **vehicle_images** (created_at only): id BIGINT [PK]; vehicle_id BIGINT [FK]; path VARCHAR(255); is_primary BOOLEAN

### Bookings & Payments

- **bookings** (timestamps): id BIGINT [PK]; booking_number VARCHAR(20) [UQ]; customer_id BIGINT [FK]; vehicle_id BIGINT [FK]; rental_rate_id BIGINT [FK]; pickup_branch_id BIGINT [FK]; return_branch_id BIGINT [FK]; start_at DATETIME; end_at DATETIME; picked_up_at DATETIME [nullable]; returned_at DATETIME [nullable]; rental_amount DECIMAL(12,2); deposit_amount DECIMAL(12,2); total_amount DECIMAL(12,2); status ENUM('pending_payment','confirmed','active','overdue','completed','cancelled'); cancellation_reason VARCHAR(255) [nullable]; created_by BIGINT [FK, nullable]
- **vehicle_inspections** (no timestamps): id BIGINT [PK]; booking_id BIGINT [FK]; type ENUM('pickup','return'); mileage INT; fuel_level TINYINT; condition_notes TEXT [nullable]; inspected_by BIGINT [FK]; inspected_at DATETIME
- **inspection_photos** (created_at only): id BIGINT [PK]; vehicle_inspection_id BIGINT [FK]; path VARCHAR(255); caption VARCHAR(150) [nullable]
- **booking_extensions** (timestamps): id BIGINT [PK]; booking_id BIGINT [FK]; previous_end_at DATETIME; new_end_at DATETIME; extra_amount DECIMAL(12,2); status ENUM('pending_payment','approved','rejected')
- **penalties** (timestamps): id BIGINT [PK]; booking_id BIGINT [FK]; type ENUM('late_return','damage','fuel','traffic_fine','other'); amount DECIMAL(12,2); description VARCHAR(255); status ENUM('unpaid','paid','waived'); created_by BIGINT [FK]
- **payments** (timestamps): id BIGINT [PK]; booking_id BIGINT [FK]; booking_extension_id BIGINT [FK, nullable]; penalty_id BIGINT [FK, nullable]; payment_type ENUM('rental','deposit','extension','penalty'); amount DECIMAL(12,2); currency CHAR(3); method ENUM('airtel_money','tnm_mpamba','card','cash'); phone_number VARCHAR(20) [nullable]; gateway VARCHAR(30); gateway_reference VARCHAR(100) [UQ, nullable]; status ENUM('pending','successful','failed','refunded'); paid_at DATETIME [nullable]; gateway_response JSON [nullable]
- **refunds** (timestamps): id BIGINT [PK]; payment_id BIGINT [FK]; amount DECIMAL(12,2); deductions DECIMAL(12,2); reason VARCHAR(255); status ENUM('pending','processed','failed'); processed_by BIGINT [FK, nullable]; processed_at DATETIME [nullable]

### GPS Tracking

- **gps_devices** (timestamps): id BIGINT [PK]; vehicle_id BIGINT [FK, UQ, nullable]; imei VARCHAR(20) [UQ]; model VARCHAR(50); sim_number VARCHAR(20); traccar_device_id BIGINT [nullable]; status ENUM('active','inactive','faulty'); last_seen_at DATETIME [nullable]; installed_at DATE [nullable]
- **engine_commands** (created_at only): id BIGINT [PK]; vehicle_id BIGINT [FK]; gps_device_id BIGINT [FK]; command ENUM('immobilise','restore'); reason VARCHAR(255); issued_by BIGINT [FK]; status ENUM('queued','sent','confirmed','failed'); sent_at DATETIME [nullable]; confirmed_at DATETIME [nullable]
- **vehicle_locations** (no timestamps): id BIGINT [PK]; gps_device_id BIGINT [FK]; vehicle_id BIGINT [FK]; booking_id BIGINT [FK, nullable]; latitude DECIMAL(10,7); longitude DECIMAL(10,7); speed DECIMAL(6,2); heading SMALLINT; ignition BOOLEAN; recorded_at DATETIME
- **geofences** (timestamps): id BIGINT [PK]; branch_id BIGINT [FK, nullable]; name VARCHAR(100); boundary JSON; max_speed SMALLINT [nullable]; is_active BOOLEAN
- **tracking_alerts** (no timestamps): id BIGINT [PK]; vehicle_id BIGINT [FK]; booking_id BIGINT [FK, nullable]; geofence_id BIGINT [FK, nullable]; type ENUM('geofence_exit','overspeed','overdue','device_offline','unauthorised_movement'); message VARCHAR(255); triggered_at DATETIME; acknowledged_by BIGINT [FK, nullable]; acknowledged_at DATETIME [nullable]

### Maintenance

- **maintenance_records** (timestamps): id BIGINT [PK]; vehicle_id BIGINT [FK]; type ENUM('service','repair','inspection','tyres','other'); description TEXT; cost DECIMAL(12,2); mileage INT; service_date DATE; next_service_date DATE [nullable]; next_service_mileage INT [nullable]; status ENUM('scheduled','in_progress','completed'); recorded_by BIGINT [FK]

### Foreign keys
- users.branch_id → branches.id (0..1 to 0..*)
- customers.user_id → users.id (1 to 0..1)
- customers.verified_by → users.id (0..1 to 0..*)
- vehicles.vehicle_type_id → vehicle_types.id (1 to 0..*)
- vehicles.branch_id → branches.id (1 to 0..*)
- rental_rates.vehicle_id → vehicles.id (1 to 1..*)
- vehicle_images.vehicle_id → vehicles.id (1 to 0..*)
- bookings.customer_id → customers.id (1 to 0..*)
- bookings.vehicle_id → vehicles.id (1 to 0..*)
- bookings.rental_rate_id → rental_rates.id (1 to 0..*)
- bookings.pickup_branch_id → branches.id (1 to 0..*)
- bookings.return_branch_id → branches.id (1 to 0..*)
- bookings.created_by → users.id (0..1 to 0..*)
- vehicle_inspections.booking_id → bookings.id (1 to 0..2)
- inspection_photos.vehicle_inspection_id → vehicle_inspections.id (1 to 0..*)
- vehicle_inspections.inspected_by → users.id (1 to 0..*)
- booking_extensions.booking_id → bookings.id (1 to 0..*)
- penalties.booking_id → bookings.id (1 to 0..*)
- payments.booking_id → bookings.id (1 to 1..*)
- payments.booking_extension_id → booking_extensions.id (0..1 to 0..*)
- payments.penalty_id → penalties.id (0..1 to 0..*)
- penalties.created_by → users.id (1 to 0..*)
- refunds.payment_id → payments.id (1 to 0..*)
- refunds.processed_by → users.id (0..1 to 0..*)
- maintenance_records.vehicle_id → vehicles.id (1 to 0..*)
- maintenance_records.recorded_by → users.id (1 to 0..*)
- gps_devices.vehicle_id → vehicles.id (0..1 to 0..1)
- vehicle_locations.gps_device_id → gps_devices.id (1 to 0..*)
- vehicle_locations.vehicle_id → vehicles.id (1 to 0..*)
- vehicle_locations.booking_id → bookings.id (0..1 to 0..*)
- engine_commands.gps_device_id → gps_devices.id (1 to 0..*)
- engine_commands.vehicle_id → vehicles.id (1 to 0..*)
- engine_commands.issued_by → users.id (1 to 0..*)
- tracking_alerts.geofence_id → geofences.id (0..1 to 0..*)
- tracking_alerts.vehicle_id → vehicles.id (1 to 0..*)
- tracking_alerts.booking_id → bookings.id (0..1 to 0..*)
- tracking_alerts.acknowledged_by → users.id (0..1 to 0..*)
- geofences.branch_id → branches.id (0..1 to 0..*)

## Business rules

1. **Booking eligibility:** a customer can book only if `customers.verification_status = verified`, their licence hasn't expired, and their `licence_class` covers the vehicle type's `required_licence_class`.
2. **No double booking:** a vehicle can't have two bookings with overlapping periods whose status is confirmed, active or overdue. Check this inside a database transaction with row locking.
3. **Payment before confirmation:**
   - A booking is created as `pending_payment` and becomes `confirmed` only when the payment gateway's webhook reports success. Never confirm a booking from the frontend.
   - Use `gateway_reference` to make webhook handling safe to repeat, so the same webhook can't record a payment twice.
   - If a `pending_payment` booking isn't paid within 30 minutes, cancel it automatically with a scheduled job.
4. **Vehicle status:** a vehicle becomes `reserved` when its booking is confirmed, `rented` at the pickup inspection, and `available` again after the return inspection. It is `maintenance` while an open maintenance record exists.
5. **Overdue returns:** a scheduled job marks bookings as `overdue` once `end_at` has passed without a return. It creates a `late_return` penalty from `rental_rates.late_fee_per_hour` and raises a `tracking_alerts` record of type `overdue`.
6. **Extensions:** an extension is `approved`, and `bookings.end_at` is updated, only after the extension's payment succeeds and the vehicle is still free for the new period.
7. **Deposit refund:** after the return inspection, refund the deposit minus any unpaid penalties, and record the amount kept in `refunds.deductions`.
8. **Engine commands:** only admins can send immobilise or restore commands. Every command is logged with `issued_by`.

## Roles

- **admin:** everything, including users, branches, rates, refunds and engine commands.
- **staff:**
  - Manages their own branch's vehicles and bookings.
  - Does pickup and return inspections, verifies customers, records cash payments and adds penalties.
- **customer:**
  - Registers and uploads their ID and licence.
  - Browses available vehicles, books and pays, and extends a booking.
  - Sees their own bookings, payments and penalties.

## Build phases

**Phase 1 – Foundation (do this now)**
- Create the Laravel project with the Vue + Inertia starter kit and set it up for MySQL.
- Write all migrations from the schema above, in the right dependency order, with indexes on foreign keys and on `bookings.status`, `bookings.start_at`, `bookings.end_at` and `vehicle_locations.recorded_at`.
- Add all Eloquent models with relationships, enum casts, `$fillable` and date casts.
- Add all PHP enums.
- Add factories and seeders:
  - one admin, two branches with staff and five customers
  - the five vehicle types, with about 15 vehicles and their rates
- Add role middleware and a basic Policy structure.
- Make sure `php artisan migrate:fresh --seed` runs cleanly.

**Phase 2 – Fleet and customers:**
- Admin and staff CRUD for branches, vehicle types, vehicles (with image upload) and rental rates.
- Customer registration with ID and licence upload.
- A staff verification screen.

**Phase 3 – Bookings:**
- Customers search for available vehicles by type, branch and dates.
- The booking flow: create a `pending_payment` booking and show the total and deposit.
- A staff booking dashboard.
- Pickup and return inspections with photos.

**Phase 4 – Payments:**
- A `PaymentGateway` interface with a PayChangu implementation and a fake gateway for local testing.
- Payment initiation and the webhook endpoint.
- Recording cash payments.
- Extensions, penalties, refunds, and the scheduled jobs from the business rules.

**Phase 5 – Tracking:**
- A `TraccarClient` service.
- Syncing locations into `vehicle_locations` with a scheduled job.
- A live fleet map using Leaflet and OpenStreetMap, updated through Reverb.
- Geofences and alerts.
- Engine commands.

**Phase 6 – Maintenance and reports:**
- Maintenance records and service-due reminders.
- An admin dashboard with revenue, utilisation, overdue bookings and active alerts.

Start with **Phase 1** only. First check the environment (PHP, Composer, Node and MySQL versions) and tell me anything that's missing. Then show me your file plan for Phase 1.
