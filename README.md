# Admin panel for Food Delivery — improvements

This repository will contain an admin panel for a food delivery site (PHP 8.4 + MySQL + Telegram MTProto).

This initial commit creates the repository README and will be followed by a feature branch `feature/admin-food-delivery-improvements` containing database migrations, admin controllers, delivery dispatch logic, and basic views for drivers, dispatch and kitchen.

Planned changes in the feature branch:
- Migrations for delivery-specific tables (drivers, delivery_zones, order_events, assignments, etc.)
- Admin controllers: Drivers, Dispatch, Kitchen, DeliveryZones
- Dispatch logic: Dispatcher and DriverManager (simple nearest/free selection)
- QueueWorker for processing queued notification jobs
- Telegram notifier improvements for driver/client notifications
- Basic views and JS polling for dispatch dashboard

Created by GitHub Copilot assistant on user request.
