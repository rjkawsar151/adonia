<?php
$pageTitle = 'Book an Appointment – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

$services   = $pdo->query("SELECT id, name, price, duration, category_id FROM services WHERE is_active = 1 ORDER BY name")->fetchAll();
$phone      = getSetting($pdo, 'site_phone');
$wa         = getSetting($pdo, 'whatsapp');
$preselect  = isset($_GET['service']) ? (int)$_GET['service'] : 0;
$preOffer   = isset($_GET['offer']) ? trim(strip_tags($_GET['offer'])) : '';
?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="whatsapp-float">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>

<!-- Page Hero -->
<section class="hero-bg py-20 text-center relative overflow-hidden">
    <div class="hero-blob w-64 h-64 bg-pink-300/40 top-0 right-0"></div>
    <div class="relative max-w-7xl mx-auto px-4">
        <!-- Breadcrumbs -->
        <nav class="flex justify-center text-pink-700/60 text-xs font-semibold uppercase tracking-wider mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-pink-900 transition-colors">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="mx-2 text-pink-400">/</span>
                        <span class="text-pink-900">Book Appointment</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">Easy & Quick</span>
        <div class="pink-divider my-3 fade-in"><span>📅</span></div>
        <h1 class="section-title fade-in">Book Your Appointment</h1>
        <p class="section-desc mx-auto mt-4 fade-in">Choose your service, pick a date & time, and we'll confirm your booking. It's that simple!</p>
    </div>
</section>

<!-- Booking Section -->
<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <div class="grid lg:grid-cols-3 gap-10">

            <!-- Booking Form -->
            <div class="lg:col-span-2 fade-in-left">
                <div class="glass-card p-8">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900 mb-2">Fill Your Details</h2>
                    <p class="text-pink-600 text-sm mb-8">We'll confirm your appointment via phone/WhatsApp.</p>

                    <?php if ($preOffer): ?>
                    <!-- Offer Banner -->
                    <div class="flex items-start gap-4 mb-6 p-4 rounded-2xl" style="background: linear-gradient(135deg, #fce7f3, #fdf2f8); border: 1.5px solid rgba(233,30,140,0.2);">
                        <div class="w-12 h-12 rounded-xl flex-shrink-0 flex items-center justify-center" style="background: linear-gradient(135deg, #E91E8C, #C2185B);">
                            <i class="fa-solid fa-tag text-white text-lg"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-pink-400 uppercase tracking-widest mb-0.5">🎁 Special Offer Selected</p>
                            <p class="font-playfair text-lg font-bold text-pink-900"><?= htmlspecialchars($preOffer) ?></p>
                            <p class="text-pink-500 text-xs mt-1">This offer will be noted with your booking.</p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <form id="bookingForm" novalidate>
                        <div class="grid sm:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Your Name *</label>
                                <input type="text" name="client_name" required placeholder="e.g. Fatima Rahman"
                                       class="form-input" id="bookName">
                            </div>
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Phone Number *</label>
                                <input type="tel" name="client_phone" required placeholder="+880 1XXX-XXXXXX"
                                       class="form-input" id="bookPhone">
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Email Address</label>
                            <input type="email" name="client_email" placeholder="your@email.com" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Select Service *</label>
                            <select name="service_id" required class="form-input" id="bookService">
                                <option value="">-- Choose a Service --</option>
                                <?php foreach ($services as $svc): ?>
                                <option value="<?= $svc['id'] ?>" <?= $preselect == $svc['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($svc['name']) ?> – ৳<?= number_format($svc['price'], 0) ?> (<?= htmlspecialchars($svc['duration']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Preferred Date *</label>
                                <input type="date" name="appointment_date" required class="form-input"
                                       min="<?= date('Y-m-d') ?>">
                            </div>
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Preferred Time *</label>
                                <select name="appointment_time" required class="form-input">
                                    <option value="">-- Select Time --</option>
                                    <?php
                                    $times = ['10:00','10:30','11:00','11:30','12:00','12:30','13:00','13:30',
                                              '14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30',
                                              '18:00','18:30','19:00','19:30','20:00','20:30','21:00','21:30'];
                                    foreach ($times as $t) {
                                        $display = date('h:i A', strtotime($t));
                                        echo "<option value='$t'>$display</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-8">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Additional Notes</label>
                            <textarea name="notes" rows="3" placeholder="Any special requests or notes..."
                                      class="form-input resize-none"><?= $preOffer ? 'I want to book the offer: ' . htmlspecialchars($preOffer) : '' ?></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center text-base py-3.5">
                            <i class="fa-regular fa-calendar-check"></i> Book Appointment
                        </button>
                        <p class="text-pink-500 text-xs text-center mt-3">* We'll send a confirmation within 1 hour</p>
                    </form>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6 fade-in-right">
                <!-- Contact -->
                <div class="glass-card p-6">
                    <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">Need Help?</h3>
                    <?php $phone2 = getSetting($pdo, 'site_phone2'); ?>
                    <?php $address = getSetting($pdo, 'site_address'); ?>
                    <div class="space-y-4">
                        <a href="tel:<?= htmlspecialchars($phone) ?>" class="flex items-center gap-3 glass px-4 py-3 rounded-xl hover:bg-pink-50 transition-colors group">
                            <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-pink-500 transition-colors">
                                <i class="fa-solid fa-phone text-pink-600 group-hover:text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-pink-800 font-medium text-sm"><?= htmlspecialchars($phone) ?></p>
                                <p class="text-pink-400 text-xs">Call us directly</p>
                            </div>
                        </a>
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="flex items-center gap-3 glass px-4 py-3 rounded-xl hover:bg-green-50 transition-colors group">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-green-500 transition-colors">
                                <i class="fa-brands fa-whatsapp text-green-600 group-hover:text-white text-lg"></i>
                            </div>
                            <div>
                                <p class="text-pink-800 font-medium text-sm">WhatsApp Booking</p>
                                <p class="text-pink-400 text-xs">Quick chat booking</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Working Hours -->
                <div class="glass-card p-6">
                    <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">
                        <i class="fa-regular fa-clock text-pink-400 me-2"></i>Working Hours
                    </h3>
                    <div class="space-y-3">
                        <?php foreach ([
                            ['Everyday', '10:00 AM – 10:00 PM'],
                        ] as [$day, $time]): ?>
                        <div class="flex justify-between items-center py-2 border-b border-pink-100 last:border-0">
                            <span class="text-pink-700 text-sm"><?= $day ?></span>
                            <span class="text-pink-600 font-semibold text-sm"><?= $time ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Location -->
                <div class="glass-card p-6">
                    <h3 class="font-playfair text-xl font-bold text-pink-900 mb-3">
                        <i class="fa-solid fa-location-dot text-pink-400 me-2"></i>Find Us
                    </h3>
                    <p class="text-pink-700 text-sm mb-4"><?= htmlspecialchars($address) ?></p>
                    <a href="https://maps.google.com/?q=Bashundhara+Residential+Area+Dhaka" target="_blank"
                       class="btn-outline text-sm w-full justify-center py-2.5">
                        <i class="fa-solid fa-map"></i> Get Directions
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
