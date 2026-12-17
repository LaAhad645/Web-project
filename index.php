<?php
$title = "Grand Hotel - Home";
$titleKey = "title.home";
$pageCss = "css/pages/home.css?v=4";
include "header.php";
?>
    <main class="page-main">
        <section class="hero">
            <span class="badge" data-i18n="home.badge">Open for 2026 Bookings</span>
            <h1 data-i18n="home.heroTitle">Welcome to Grand Hotel</h1>
            <p data-i18n="home.heroSubtitle">Simple comfort, warm service, and modern rooms in the heart of the city.
                Book your stay in minutes.
            </p>
            <div class="hero-actions">
                <a href="rooms.php" class="btn btn-primary" data-i18n="home.browseRooms">Browse Rooms</a>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2 data-i18n="home.featuredRooms">Featured Rooms</h2>
            </div>
            <div class="grid grid-3">
                <article class="card room-card">
                    <div class="room-photo">
                        <img src="images/room-standard.jpg" alt="Standard room with a queen bed and city view" loading="lazy">
                        <span class="badge room-badge" data-i18n="home.badgePopular">Popular</span>
                        <span class="room-guests" title="Guests"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>2</span>
                    </div>
                    <div class="room-body">
                        <div class="room-head">
                            <h3 data-i18n="room.standard">Standard Room</h3>
                            <p class="price" data-i18n="home.standardPrice">$120 / night</p>
                        </div>
                        <p class="text-muted" data-i18n="home.standardDesc">Queen bed, free Wi-Fi, desk, and city view for up to 2 guests.</p>
                        <div class="row-actions">
                            <a href="checkout.php?room=standard" class="btn btn-primary" data-i18n="home.bookNow">Book Now</a>
                            <a href="rooms.php" class="btn" data-i18n="home.details">Details</a>
                        </div>
                    </div>
                </article>
                <article class="card room-card">
                    <div class="room-photo">
                        <img src="images/room-deluxe.jpg" alt="Deluxe suite with a king bed and lounge area" loading="lazy">
                        <span class="badge room-badge" data-i18n="home.badgeSuite">Suite</span>
                        <span class="room-guests" title="Guests"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>2</span>
                    </div>
                    <div class="room-body">
                        <div class="room-head">
                            <h3 data-i18n="room.deluxe">Deluxe Suite</h3>
                            <p class="price" data-i18n="home.deluxePrice">$220 / night</p>
                        </div>
                        <p class="text-muted" data-i18n="home.deluxeDesc">King bed, private lounge area, balcony, and breakfast included.</p>
                        <div class="row-actions">
                            <a href="checkout.php?room=deluxe" class="btn btn-primary" data-i18n="home.bookNow">Book Now</a>
                            <a href="rooms.php" class="btn" data-i18n="home.details">Details</a>
                        </div>
                    </div>
                </article>
                <article class="card room-card">
                    <div class="room-photo">
                        <img src="images/room-penthouse.jpg" alt="Penthouse suite with panoramic city windows" loading="lazy">
                        <span class="badge room-badge" data-i18n="home.badgeLuxury">Luxury</span>
                        <span class="room-guests" title="Guests"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>4</span>
                    </div>
                    <div class="room-body">
                        <div class="room-head">
                            <h3 data-i18n="room.penthouse">Penthouse</h3>
                            <p class="price" data-i18n="home.penthousePrice">$400 / night</p>
                        </div>
                        <p class="text-muted" data-i18n="home.penthouseDesc">Top-floor panoramic suite, 2 bedrooms, terrace, and VIP check-in.</p>
                        <div class="row-actions">
                            <a href="checkout.php?room=penthouse" class="btn btn-primary" data-i18n="home.bookNow">Book Now</a>
                            <a href="rooms.php" class="btn" data-i18n="home.details">Details</a>
                        </div>
                    </div>
                </article>
            </div>
            <div class="section-foot">
                <a href="rooms.php" class="btn" data-i18n="home.viewAllRooms">View All Rooms</a>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2 data-i18n="home.amenitiesTitle">Hotel Amenities</h2>
            </div>
            <div class="grid grid-3">
                <article class="card amenity-card">
                    <div class="amenity-body">
                        <span class="amenity-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9a15 15 0 0 1 20 0"/><path d="M5.5 12.5a10 10 0 0 1 13 0"/><path d="M9 16a5 5 0 0 1 6 0"/><circle cx="12" cy="19.5" r="1.2"/></svg></span>
                        <h3 data-i18n="home.wifiTitle">High-Speed Wi-Fi</h3>
                        <p data-i18n="home.wifiDesc">Complimentary wireless internet across all rooms and lobby areas.</p>
                    </div>
                </article>
                <article class="card amenity-card">
                    <div class="amenity-body">
                        <span class="amenity-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17h16"/><path d="M5 17a7 7 0 0 1 14 0"/><path d="M12 10V8"/><path d="M10 8h4"/><path d="M3 20h18"/></svg></span>
                        <h3 data-i18n="home.serviceTitle">24/7 Room Service</h3>
                        <p data-i18n="home.serviceDesc">Order fresh meals, coffee, and snacks anytime day or night.</p>
                    </div>
                </article>
                <article class="card amenity-card">
                    <div class="amenity-body">
                        <span class="amenity-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 18c2 0 2-1.5 4-1.5s2 1.5 4 1.5 2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5"/><path d="M2 21.5c2 0 2-1.5 4-1.5s2 1.5 4 1.5 2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5"/><path d="M8 15V5a2 2 0 0 1 4 0"/><path d="M16 15V5a2 2 0 0 0-4 0"/><path d="M8 9h8"/></svg></span>
                        <h3 data-i18n="home.poolTitle">Rooftop Pool &amp; Gym</h3>
                        <p data-i18n="home.poolDesc">Free access to our heated rooftop pool and fitness center.</p>
                    </div>
                </article>
            </div>
        </section>
    </main>

<?php include "footer.php"; ?>
