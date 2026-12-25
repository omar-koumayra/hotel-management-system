# Hotel management system

![The dashboard: reservations, free rooms, cleaning and revenue](screenshots/dashboard.jpg)

A hotel front desk that runs in the browser. Staff can take bookings, manage rooms and guests, assign cleaning and record payments.

This is a university team project from December 2025, built with PHP and MySQL. The guests in the pictures are made up.

## What it does

- **Bookings:** finds a free room of the chosen type for the chosen dates, works out the price on the server and refuses a double booking
- **Rooms:** adds rooms and shows which are available, occupied, being cleaned or under maintenance
- **Guests and staff:** keeps profiles, with search and membership levels for guests
- **Housekeeping:** assigns a staff member to a room
- **Payments:** records payments and shows how much is still to collect

## The database

```mermaid
erDiagram
  GUESTS ||--o{ RESERVATIONS : makes
  ROOM_TYPES ||--o{ ROOMS : describes
  ROOM_TYPES ||--o{ RESERVATIONS : "is booked as"
  ROOMS ||--o{ RESERVATIONS : hosts
  RESERVATIONS ||--o{ PAYMENTS : "is paid by"
  STAFF |o--o{ ROOMS : "looks after"
  ROOMS ||--o{ HOUSEKEEPING : needs
  STAFF ||--o{ HOUSEKEEPING : does
```

Part of the work happens inside the database:

- **Triggers** mark a room as occupied when a stay starts today, and free it when that reservation is deleted
- **A stored procedure** goes through the reservations with a cursor, sets each one to upcoming, ongoing or checked out, then updates the rooms
- **Foreign keys** delete a guest's reservations and payments along with the guest

The double booking check is one query. A room is free if no reservation overlaps the new dates:

```sql
AND NOT EXISTS (
    SELECT 1 FROM RESERVATIONS b
    WHERE b.room_id = r.room_id
    AND b.status <> 'Cancelled'
    AND b.check_in_date < ? AND b.check_out_date > ?
)
```

## Run it

1. Install [XAMPP](https://www.apachefriends.org/), then start Apache and MySQL.
2. Put this folder in `htdocs`.
3. In phpMyAdmin, create a database called `hotel_db`.
4. Import the three files in `database`, in order.
5. Open `localhost/hotel-management-system`.

## Its limits

It's a course project, so run it only on your own computer. It has no login, and some actions, like changing a room's status, run from a plain link. A real hotel would need accounts, protected forms and a log of who changed what.

## What changed since the course

The first commit is the team's project as submitted. In December 2026 I went back to it with AI assistance (Claude Code) to fix the setup files, the double booking check, the room status logic and a missing "add room" page.
