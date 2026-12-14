# The Metro Luxury Hotel — Hotel Reservation Management System

A PHP + MySQL DBMS project based on the supplied Hotel Reservation Management System proposal.

## Requirements
- XAMPP (Apache and MySQL)
- PHP 8.x recommended
- Web browser

## Installation
1. Extract the project folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/hotel_reservation.sql`, and click **Import**.
5. Check `config/database.php`. Default XAMPP settings are host `localhost`, user `root`, blank password.
6. Open `http://localhost/Hotel_Reservation_Management_System/`.

## Demo administrator
- Username: `admin`
- Password: `password`

Change the demo password before using this project beyond a classroom demonstration. The SQL file stores a password hash.

## Customer workflow
1. Register a customer account.
2. Log in.
3. Select a room and enter check-in/check-out dates.
4. The application checks date overlap and calculates the total using the room's nightly price.
5. View or cancel eligible future reservations from **My Bookings**.

## Admin workflow
1. Open `http://localhost/Hotel_Reservation_Management_System/admin/login.php`.
2. Log in using the demo admin credentials.
3. Manage rooms, reservations and view registered customers.

## Database design
- `customers`: customer profile and password hash.
- `admins`: administrator credentials.
- `rooms`: room details, room type, nightly price, capacity and operational status.
- `reservations`: customer-room relationship, dates, total cost and booking status.

`reservations.customer_id` references `customers.customer_id`; `reservations.room_id` references `rooms.room_id`.

## Important DBMS logic
The booking overlap condition is:

```sql
check_in < requested_check_out
AND check_out > requested_check_in
```

Only `Confirmed` reservations block a room. This permits a new booking when one reservation ends on the same date another begins. The booking process uses a database transaction and locks the selected room row while checking and inserting.

## Suggested demonstration
- Show all four tables in phpMyAdmin.
- Register a customer and show the row in `customers`.
- Make a reservation and show the row in `reservations`.
- Try to reserve the same room for overlapping dates; the system should reject it.
- Log in as admin, add or edit a room, and update a reservation status.
- Demonstrate CRUD operations and the foreign-key relationships.

## Notes
- This is a classroom/demo application, not a production hotel platform.
- It uses PHP PDO prepared statements and password hashing.
- For production, add CSRF protection, email verification, stronger admin account management, audit logs, payment gateway integration and deployment security.
