<?php
require "auth.php";

// Not logged in: go log in. Logged in but not an admin: back to your account.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] !== "admin") {
    header("Location: account.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="title.admin">Admin - Grand Hotel</title>
  <script>
    try {
      if (localStorage.getItem("theme") === "dark") {
        document.documentElement.setAttribute("data-theme", "dark");
      }
      if (localStorage.getItem("lang") === "ar") {
        document.documentElement.lang = "ar";
        document.documentElement.dir = "rtl";
      }
    } catch (e) { }
  </script>
  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
</head>

<body>
  <header class="navbar">
    <div class=" navbar-inner">
      <a class="brand" style="margin-inline-start: 20px;" href="index.html" aria-label="Grand Hotel"><img
          src="images/logo.webp" alt="Grand Hotel"></a>
      <nav aria-label="Main navigation">
        <ul class="nav-links">
          <li class="dropdown" data-dropdown>
            <button type="button" class="btn" data-dropdown-toggle>
              <span data-i18n="nav.explore">Explore</span>
              <span aria-hidden="true">&#9662;</span>
            </button>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="index.html" data-i18n="nav.home">Home</a>
              <a class="dropdown-item" href="rooms.html" data-i18n="nav.rooms">Rooms</a>
              <a class="dropdown-item" href="checkout.html" data-i18n="nav.checkout">Checkout</a>
              <a class="dropdown-item" href="account.php" data-i18n="nav.account">Account</a>
              <a class="dropdown-item active" href="admin.php" data-i18n="nav.admin">Admin</a>
            </div>
          </li>
          <!-- <li><a class="nav-link" href="index.html" data-i18n="nav.home">Home</a></li>
          <li><a class="nav-link" href="rooms.html" data-i18n="nav.rooms">Rooms</a></li>
          <li><a class="nav-link" href="account.php" data-i18n="nav.account">Account</a></li>
          <li><a class="nav-link active" href="admin.php" data-i18n="nav.admin">Admin</a></li>
          <li><a class="nav-link" href="login.php" data-i18n="nav.login">Log In</a></li>
          <li><a class="nav-link" href="signup.php" data-i18n="nav.signup">Sign Up</a></li> -->
        </ul>
      </nav>
      <div class="nav-actions">
        <button type="button" class="btn" id="lang-toggle">العربية</button>
        <button type="button" class="btn" id="theme-toggle">Dark Mode</button>
        <a href="account.php" class="nav-pfp" style="margin-inline-end: 20px;" title="Account" aria-label="Account">
          <img src="images/default-pfp.svg" alt="Profile">
        </a>
      </div>
    </div>
  </header>

  <main class="page-main">
    <div style="text-align: center;">
      <h1 data-i18n="admin.title">Admin Dashboard</h1>
      <p class="text-muted" data-i18n="admin.subtitle">Manage hotel rooms, bookings, and registered guests.</p>
    </div>
    <div class="tabs" role="tablist">
      <button type="button" class="btn tab active" data-tab="overview" data-i18n="admin.tabOverview">Overview</button>
      <button type="button" class="btn tab" data-tab="rooms" data-i18n="admin.tabRooms">Rooms</button>
      <button type="button" class="btn tab" data-tab="bookings" data-i18n="admin.tabBookings">Bookings</button>
      <button type="button" class="btn tab" data-tab="users" data-i18n="admin.tabUsers">Users</button>
    </div>

    <section class="tab-panel active" data-panel="overview" style="padding: 30px;">
      <div class="grid grid-4 section">
        <div class="card">
          <p class="text-muted" data-i18n="admin.statTotalRooms">Total Rooms</p>
          <h2>24</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statActiveBookings">Active Bookings</p>
          <h2>16</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statAvailable">Available Today</p>
          <h2>8</h2>
        </div>
        <div class="card">
          <p class="text-muted" data-i18n="admin.statRevenue">Monthly Revenue</p>
          <h2>$14,820</h2>
        </div>
      </div>

      <div class="card">
        <h2 style="margin-bottom: 12px;" data-i18n="admin.recentActivity">Recent Activity</h2>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="admin.colTime">Time</th>
                <th data-i18n="admin.colEvent">Event</th>
                <th data-i18n="account.colStatus">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td data-i18n="admin.time10m">10 mins ago</td>
                <td data-i18n="admin.event1">New booking #1024 for Deluxe Suite</td>
                <td><span class="badge" data-i18n="account.statusConfirmed">Confirmed</span></td>
              </tr>
              <tr>
                <td data-i18n="admin.time1h">1 hour ago</td>
                <td data-i18n="admin.event2">Room 204 marked ready for check-in</td>
                <td><span class="badge" data-i18n="admin.statusAvailable">Available</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-panel" data-panel="rooms">
      <div class="card">
        <div class="page-header">
          <h2 data-i18n="admin.tabRooms">Rooms</h2>
          <button type="button" class="btn btn-primary" data-i18n="admin.addRoom">Add Room</button>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="admin.colRoomNum">Room #</th>
                <th data-i18n="admin.colName">Name</th>
                <th data-i18n="admin.colPrice">Price</th>
                <th data-i18n="account.colStatus">Status</th>
                <th data-i18n="admin.colActions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>101</td>
                <td data-i18n="room.standard">Standard Room</td>
                <td>$120</td>
                <td><span class="badge" data-i18n="admin.statusAvailable">Available</span></td>
                <td><button type="button" class="btn" data-i18n="admin.edit">Edit</button></td>
              </tr>
              <tr>
                <td>204</td>
                <td data-i18n="room.deluxe">Deluxe Suite</td>
                <td>$220</td>
                <td><span class="badge" data-i18n="admin.statusOccupied">Occupied</span></td>
                <td><button type="button" class="btn" data-i18n="admin.edit">Edit</button></td>
              </tr>
              <tr>
                <td>501</td>
                <td data-i18n="room.penthouse">Penthouse</td>
                <td>$400</td>
                <td><span class="badge" data-i18n="admin.statusAvailable">Available</span></td>
                <td><button type="button" class="btn" data-i18n="admin.edit">Edit</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-panel" data-panel="bookings">
      <div class="card">
        <div class="page-header">
          <h2 data-i18n="admin.tabBookings">Bookings</h2>
          <select class="select" aria-label="Filter bookings" style="max-width: 220px;">
            <option value="all" data-i18n="admin.allStatuses">All Statuses</option>
            <option value="confirmed" data-i18n="account.statusConfirmed">Confirmed</option>
            <option value="pending" data-i18n="admin.statusPending">Pending</option>
          </select>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="account.colId">ID</th>
                <th data-i18n="admin.colGuest">Guest</th>
                <th data-i18n="account.colRoom">Room</th>
                <th data-i18n="account.colDates">Dates</th>
                <th data-i18n="account.colStatus">Status</th>
                <th data-i18n="admin.colActions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#1024</td>
                <td>Alex Morgan</td>
                <td data-i18n="room.deluxe">Deluxe Suite</td>
                <td>Dec 12 - Dec 14</td>
                <td><span class="badge" data-i18n="account.statusConfirmed">Confirmed</span></td>
                <td><button type="button" class="btn" data-i18n="account.cancel">Cancel</button></td>
              </tr>
              <tr>
                <td>#1025</td>
                <td>Samira Lee</td>
                <td data-i18n="room.penthouse">Penthouse</td>
                <td>Dec 20 - Dec 23</td>
                <td><span class="badge" data-i18n="admin.statusPending">Pending</span></td>
                <td><button type="button" class="btn btn-primary" data-i18n="admin.approve">Approve</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="tab-panel" data-panel="users">
      <div class="card">
        <h2 style="margin-bottom: 12px;" data-i18n="admin.tabUsers">Users</h2>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th data-i18n="admin.colName">Name</th>
                <th data-i18n="admin.colEmail">Email</th>
                <th data-i18n="admin.colRole">Role</th>
                <th data-i18n="admin.colActions">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Alex Morgan</td>
                <td>alex@example.com</td>
                <td><span class="badge" data-i18n="admin.roleGuest">Guest</span></td>
                <td><button type="button" class="btn" data-i18n="admin.remove">Remove</button></td>
              </tr>
              <tr>
                <td>Jordan Taylor</td>
                <td>admin@grandhotel.com</td>
                <td><span class="badge" data-i18n="admin.roleAdmin">Admin</span></td>
                <td><button type="button" class="btn" data-i18n="admin.edit">Edit</button></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer" data-i18n="footer.copy">
    Grand Hotel &copy; 2026
  </footer>

  <script src="js/i18n.js"></script>
  <script src="js/main.js"></script>
</body>

</html>