/* ============================================================== 
   MYSQL VERSION FOR PHPMYADMIN
   ============================================================== */

/* 1. DROP TABLES IN CORRECT ORDER */
DROP TABLE IF EXISTS HOUSEKEEPING;
DROP TABLE IF EXISTS PAYMENTS;
DROP TABLE IF EXISTS RESERVATIONS;
DROP TABLE IF EXISTS ROOMS;
DROP TABLE IF EXISTS ROOM_TYPES;
DROP TABLE IF EXISTS STAFF;
DROP TABLE IF EXISTS GUESTS;

/* ============================================================== 
   2. CREATE TABLES
   ============================================================== */

/* -------------------------
      GUESTS
-------------------------- */
CREATE TABLE GUESTS (
    guest_id INT NOT NULL,
    name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(255),
    vip_status VARCHAR(255),
    created_at DATE,
    PRIMARY KEY (guest_id)
);

/* -------------------------
      STAFF
-------------------------- */
CREATE TABLE STAFF (
    staff_id INT NOT NULL,
    name VARCHAR(255),
    position VARCHAR(255),
    phone VARCHAR(255),
    PRIMARY KEY (staff_id)
);

/* -------------------------
      ROOM_TYPES
-------------------------- */
CREATE TABLE ROOM_TYPES (
    type_id INT NOT NULL,
    type_name VARCHAR(255),
    base_price DECIMAL(10,2),
    max_occupancy INT,
    bed_type VARCHAR(255),
    amenties VARCHAR(255),
    PRIMARY KEY (type_id)
);

/* -------------------------
      ROOMS
-------------------------- */
CREATE TABLE ROOMS (
    room_id INT NOT NULL,
    type_id INT NOT NULL,
    room_number VARCHAR(255),
    floor INT,
    status VARCHAR(255),
    PRIMARY KEY (room_id),

    FOREIGN KEY (type_id)
        REFERENCES ROOM_TYPES(type_id)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT
);

/* -------------------------
      HOUSEKEEPING
-------------------------- */
CREATE TABLE HOUSEKEEPING (
    task_id INT NOT NULL,
    room_id INT NOT NULL,
    staff_id INT NOT NULL,
    status VARCHAR(255),
    PRIMARY KEY (task_id),

    FOREIGN KEY (room_id)
        REFERENCES ROOMS(room_id)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT,

    FOREIGN KEY (staff_id)
        REFERENCES STAFF(staff_id)
        ON UPDATE RESTRICT
        ON DELETE RESTRICT
);

/* -------------------------
      RESERVATIONS
-------------------------- */
CREATE TABLE RESERVATIONS (
    reservation_id INT NOT NULL,
    guest_id INT NOT NULL,
    room_id INT NOT NULL,
    room_type_id INT NOT NULL,
    check_in_date DATE,
    check_out_date DATE,
    total_amount DECIMAL(10,2),
    status VARCHAR(255),
    created_at DATE,
    PRIMARY KEY (reservation_id),

    FOREIGN KEY (guest_id)
        REFERENCES GUESTS(guest_id),

    FOREIGN KEY (room_id)
        REFERENCES ROOMS(room_id),

    FOREIGN KEY (room_type_id)
        REFERENCES ROOM_TYPES(type_id)
);

/* -------------------------
      PAYMENTS
-------------------------- */
CREATE TABLE PAYMENTS (
    payment_id INT NOT NULL,
    reservation_id INT NOT NULL,
    amount DECIMAL(10,2),
    payment_date DATETIME,
    method VARCHAR(255),
    status VARCHAR(255),
    PRIMARY KEY (payment_id),

    FOREIGN KEY (reservation_id)
        REFERENCES RESERVATIONS(reservation_id)
);
