<?php
// Determine current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* White Sidebar */
    .sidebar { 
        min-height: 100vh;
        background-color: #ffffff;
        color: #212529;
        position: sticky;
        top: 0;
        z-index: 1020;
        border-right: 1px solid #e5e7eb;
    }

    .sidebar-header {
        background-color: #ffffff;
        border-bottom: 1px solid #e5e7eb;
    }

    .sidebar a { 
        color: #495057;
        text-decoration: none; 
        padding: 10px 15px; 
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out; 
    }

    /* Hover */
    .sidebar a:hover { 
        background-color: #f1f3f5;
        color: #212529; 
    }

.sidebar a.active { 
    background-color: #7c3aed; /* Purple */
    color: #ffffff;
    font-weight: 600;

    /* ROUND EFFECT ✅ */
    border-radius: 999px;   /* fully rounded pill */
    margin: 4px 10px;
    padding: 10px 18px;
}

.sidebar a {
    transition: background-color 0.2s ease, 
                color 0.2s ease, 
                transform 0.15s ease;
}

.sidebar a.active {
    transform: scale(1.02);
}


    .sidebar a.active i {
        color: #ffffff;
    }

    .sidebar i { 
        margin-right: 12px; 
        width: 20px; 
        text-align: center; 
        color: #6c757d;
        font-size: 1.1rem;
    }

    .sidebar a:not(.active):hover {
    background-color: #ede9fe;
}


    .sidebar-heading { 
        font-size: 0.7rem; 
        text-transform: uppercase; 
        letter-spacing: 0.1em; 
        color: #868e96; 
        padding: 1rem 1rem 0.5rem; 
        font-weight: 700;
    }

    .text-muted-link {
        color: #adb5bd !important;
    }

    .user-profile {
        background-color: #ffffff;
        border-top: 1px solid #e5e7eb;
        margin-top: auto;
    }
</style>


<div class="col-md-2 sidebar p-0 d-none d-md-flex flex-column h-100">
    
    <div class="d-flex align-items-center justify-content-center p-3 border-bottom border-dark sidebar-header">
        <h4 class="text-white m-0 fs-5 fw-bold"><i class="bi bi-buildings-fill text-primary"></i> HMS Admin</h4>
    </div>
    
    <div class="py-2 flex-grow-1">
        
        <div class="sidebar-heading">Front Desk</div>
        <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="reservations.php" class="<?php echo ($current_page == 'reservations.php') ? 'active' : ''; ?>">
            <i class="bi bi-calendar-check"></i> Reservations
        </a>
        <a href="guests.php" class="<?php echo ($current_page == 'guests.php') ? 'active' : ''; ?>">
            <i class="bi bi-people"></i> Guests
        </a>
        <a href="add_guest.php" class="<?php echo ($current_page == 'add_guest.php') ? 'active' : ''; ?>">
            <i class="bi bi-person-plus"></i> Add Guest
        </a>
        <a href="add_reservation.php" class="<?php echo ($current_page == 'add_reservation.php') ? 'active' : ''; ?>">
            <i class="bi bi-calendar-plus"></i> New Reservation
        </a>
        
        <div class="sidebar-heading">Operations</div>
        <a href="room_types.php" class="<?php echo ($current_page == 'room_types.php') ? 'active' : ''; ?>">
            <i class="bi bi-list-ul"></i> Room Types
        </a>
        <a href="rooms.php" class="<?php echo ($current_page == 'rooms.php') ? 'active' : ''; ?>">
            <i class="bi bi-houses"></i> Manage Rooms
        </a>
        <a href="houseKeeping.php" class="<?php echo ($current_page == 'houseKeeping.php') ? 'active' : ''; ?>"">
            <i class="bi bi-broom"></i> Housekeeping
        </a>
        <a href="#" class="text-muted-link" title="Coming Soon">
            <i class="bi bi-cup-hot"></i> Services
        </a>
        
        <div class="sidebar-heading">Management</div>
        <a href="staff.php" class="<?php echo ($current_page == 'staff.php') ? 'active' : ''; ?> ">
            <i class="bi bi-person-badge"></i> Staff
        </a>
        <a href="payments.php" class="<?php echo ($current_page == 'payments.php') ? 'active' : ''; ?>">
            <i class="bi bi-cash-stack"></i> Payments
        </a>
    </div>
    
    <div class="p-3 border-top border-dark user-profile mt-auto">
        <div class="d-flex align-items-center">
            <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 36px; height: 36px;">A</div>
            <div class="small">
                <div class="fw-bold text-white">Admin User</div>
                <div class="text-muted" style="font-size: 0.75rem;">Manager</div>
            </div>
        </div>
    </div>
</div>