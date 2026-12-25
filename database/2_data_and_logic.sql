-- =====================================================
-- INSERT DATA
-- =====================================================

INSERT INTO ROOM_TYPES (type_id, type_name, base_price, max_occupancy, bed_type) VALUES 
(1, 'Single Standard', 80.00, 1, 'Single'),
(2, 'Double Deluxe', 150.00, 2, 'Queen'),
(3, 'Presidential Suite', 500.00, 4, 'King');

INSERT INTO ROOMS (room_id, room_number, type_id, floor, status) VALUES 
(1, '101', 1, 1, 'Available'),
(2, '102', 1, 1, 'Available'),
(3, '103', 1, 1, 'Available'),
(4, '104', 1, 1, 'Cleaning'),
(5, '201', 2, 2, 'Available'),
(6, '202', 2, 2, 'Maintenance'),
(7, '203', 2, 2, 'Available'),
(8, '204', 2, 2, 'Available'),
(9, '301', 2, 3, 'Available'),
(10, '302', 2, 3, 'Available'),
(11, '303', 1, 3, 'Available'),
(12, '401', 3, 4, 'Available');

INSERT INTO GUESTS (guest_id, name, email, phone, vip_status) VALUES 
(1, 'John Doe', 'john@example.com', '555-0101', 'Regular'),
(2, 'Sarah Connor', 'sarah@example.com', '555-0102', 'Gold'),
(3, 'Bruce Wayne', 'bruce@example.com', '555-0103', 'Platinum');

INSERT INTO STAFF (staff_id, name, position, phone) VALUES 
(1, 'Alice', 'Maid', '555-0111'),
(2, 'Bob', 'Manager', '555-0112');

INSERT INTO HOUSEKEEPING (task_id, room_id, staff_id, status) VALUES 
(1, 2, 1, 'Pending');


-- =====================================================
-- TRIGGERS
-- =====================================================

DELIMITER $$

CREATE TRIGGER trg_room_occupied_after_reservation
AFTER INSERT ON RESERVATIONS
FOR EACH ROW
BEGIN
    -- A booking for later must not mark the room as occupied today
    IF NEW.check_in_date <= CURRENT_DATE() AND NEW.check_out_date >= CURRENT_DATE() THEN
        UPDATE ROOMS
        SET status = 'Occupied'
        WHERE room_id = NEW.room_id;
    END IF;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_room_available_after_reservation_delete
BEFORE DELETE ON RESERVATIONS
FOR EACH ROW
BEGIN
    -- Only a stay that is happening now frees the room
    IF OLD.check_in_date <= CURRENT_DATE() AND OLD.check_out_date >= CURRENT_DATE() THEN
        UPDATE ROOMS
        SET status = 'Available'
        WHERE room_id = OLD.room_id AND status = 'Occupied';
    END IF;
END$$

DELIMITER ;




-- =====================================================
-- PROCEDURES
-- =====================================================



DELIMITER $$

CREATE PROCEDURE update_reservations_and_rooms()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_reservation_id INT;
    DECLARE v_check_in DATE;
    DECLARE v_check_out DATE;

    -- Cursor to loop through reservations
    DECLARE res_cursor CURSOR FOR
        SELECT reservation_id, check_in_date, check_out_date
        FROM RESERVATIONS;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    OPEN res_cursor;

    res_loop: LOOP
        FETCH res_cursor INTO v_reservation_id, v_check_in, v_check_out;
        IF done THEN
            LEAVE res_loop;
        END IF;

        -- Update reservation status
        IF v_check_out < CURRENT_DATE() THEN
            UPDATE RESERVATIONS 
            SET status = 'Checked-Out' 
            WHERE reservation_id = v_reservation_id;

        ELSEIF v_check_in <= CURRENT_DATE() AND v_check_out >= CURRENT_DATE() THEN
            UPDATE RESERVATIONS 
            SET status = 'Ongoing' 
            WHERE reservation_id = v_reservation_id;

        ELSEIF v_check_in > CURRENT_DATE() THEN
            UPDATE RESERVATIONS 
            SET status = 'Upcoming' 
            WHERE reservation_id = v_reservation_id;
        END IF;

    END LOOP res_loop;

    CLOSE res_cursor;

    -- Set the rooms once, after every reservation has its status.
    -- One room can have several reservations, so the loop can't decide this.
    UPDATE ROOMS
    SET status = 'Available'
    WHERE status = 'Occupied'
      AND room_id NOT IN (SELECT room_id FROM RESERVATIONS WHERE status = 'Ongoing');

    UPDATE ROOMS
    SET status = 'Occupied'
    WHERE room_id IN (SELECT room_id FROM RESERVATIONS WHERE status = 'Ongoing');
END$$

DELIMITER ;


