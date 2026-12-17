<?php
$title = "Rooms - Grand Hotel";
$titleKey = "title.rooms";
include "header.php";

$roomDetails = [
    "standard"  => ["2 Guests &bull; Queen Bed &bull; Free Wi-Fi", "Cozy room with 1 Queen bed, work desk, flat-screen TV, air conditioning, and free Wi-Fi for up to 2 guests."],
    "deluxe"    => ["2 Guests &bull; King Bed &bull; Balcony &amp; Breakfast", "Spacious suite featuring a King bed, private balcony, seating lounge, mini-bar, and daily breakfast for 2."],
    "family"    => ["4 Guests &bull; 2 Queen Beds &bull; Kitchenette", "Designed for families with 2 Queen beds, kitchenette, dining table, and extra space for up to 4 guests."],
    "penthouse" => ["4 Guests &bull; 2 Bedrooms &bull; Rooftop Terrace", "Top-floor penthouse with 2 bedrooms, private rooftop terrace, panoramic city views, and priority concierge service."],
];
$roomList = mysqli_fetch_all(mysqli_query($conn, "SELECT type, MIN(price) AS price, MAX(capacity) AS capacity FROM rooms WHERE status <> 'out_of_service' GROUP BY type ORDER BY MIN(price)"), MYSQLI_ASSOC);
?>
  <main class="page-main">
    <div>
      <h1 data-i18n="rooms.title" style="text-align: center;">Our Rooms</h1>
      <p class="text-muted" data-i18n="rooms.subtitle" style="text-align: center;">Choose a room that fits your stay.
      </p>
    </div>

    <section class="card section" style="margin-inline:auto; margin-top: 20px;  width:90% ">
      <div class="grid grid-3">
        <div class="field">
          <label for="filter-type" data-i18n="rooms.filterType">Room Type</label>
          <select class="select" id="filter-type">
            <option value="all" data-i18n="rooms.allTypes">All Types</option>
            <option value="standard" data-i18n="rooms.typeStandard">Standard</option>
            <option value="deluxe" data-i18n="rooms.typeDeluxe">Deluxe</option>
            <option value="family" data-i18n="rooms.typeFamily">Family</option>
            <option value="penthouse" data-i18n="rooms.typePenthouse">Penthouse</option>
          </select>
        </div>
        <div class="field">
          <label for="filter-guests" data-i18n="rooms.filterGuests">Guests</label>
          <select class="select" id="filter-guests">
            <option value="any" data-i18n="rooms.anyGuests">Any Guests</option>
            <option value="2" data-i18n="rooms.upTo2">Up to 2 Guests</option>
            <option value="4" data-i18n="rooms.upTo4">Up to 4 Guests</option>
          </select>
        </div>
        <div class="field">
          <label for="sort-rooms" data-i18n="rooms.sortBy">Sort By</label>
          <select class="select" id="sort-rooms">
            <option value="recommended" data-i18n="rooms.sortRecommended">Recommended</option>
            <option value="price-low" data-i18n="rooms.sortLow">Price: Low to High</option>
            <option value="price-high" data-i18n="rooms.sortHigh">Price: High to Low</option>
          </select>
        </div>
      </div>
    </section>

    <section class="grid grid-2" id="rooms-grid" style="padding: 30px;">
      <?php foreach ($roomList as $r) { $type = $r["type"]; $key = ucfirst($type); ?>
        <article class="card" data-type="<?php echo $type; ?>" data-guests="<?php echo (int) $r["capacity"]; ?>" data-price="<?php echo (int) $r["price"]; ?>">
          <span class="badge" data-i18n="rooms.type<?php echo $key; ?>"><?php echo $key; ?></span>
          <h2 style="margin-top: 10px;" data-i18n="<?php echo $roomTypes[$type][1]; ?>"><?php echo $roomTypes[$type][0]; ?></h2>
          <p style="font-weight: 700; margin: 6px 0;">$<?php echo (int) $r["price"]; ?> <span data-i18n="rooms.perNight">/ night</span></p>
          <p class="text-muted" data-i18n="rooms.<?php echo $type; ?>Meta"><?php echo $roomDetails[$type][0]; ?></p>
          <div class="row-actions">
            <button type="button" class="btn" data-open-modal data-room="<?php echo $type; ?>" data-price="$<?php echo (int) $r["price"]; ?>"
              data-title-key="<?php echo $roomTypes[$type][1]; ?>" data-type-key="rooms.type<?php echo $key; ?>" data-desc-key="rooms.<?php echo $type; ?>LongDesc"
              data-i18n="rooms.viewDetails">View Details</button>
            <a href="checkout.php?room=<?php echo $type; ?>" class="btn btn-primary" data-i18n="home.bookNow">Book Now</a>
          </div>
        </article>
      <?php } ?>
    </section>
  </main>

  <div class="modal" id="room-modal" role="dialog" aria-modal="true" aria-labelledby="modal-room-title">
    <div class="card modal-box">
      <div class="modal-header">
        <div>
          <span class="badge" id="modal-room-type">Room</span>
          <h2 id="modal-room-title" style="margin-top: 8px;">Room Details</h2>
        </div>
        <button type="button" class="btn" data-close-modal data-i18n="rooms.modalClose">Close</button>
      </div>
      <p id="modal-room-price" style="font-weight: 700; margin-bottom: 10px;"></p>
      <p id="modal-room-desc" class="text-muted"></p>
      <div class="modal-actions">
        <button type="button" class="btn" data-close-modal data-i18n="rooms.modalCancel">Cancel</button>
        <a href="checkout.php" class="btn btn-primary" id="modal-book" data-i18n="rooms.modalBook">Book This Room</a>
      </div>
    </div>
  </div>

<?php include "footer.php"; ?>
