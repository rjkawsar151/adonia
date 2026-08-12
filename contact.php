<?php
$pageTitle = 'Contact Us – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';
$phone   = getSetting($pdo, 'site_phone');
$email   = getSetting($pdo, 'site_email');
$address = getSetting($pdo, 'site_address');
$hours   = getSetting($pdo, 'working_hours');
$wa      = getSetting($pdo, 'whatsapp');
$mapEmbed = getSetting($pdo, 'map_embed');
$fb      = getSetting($pdo, 'facebook');
$ig      = getSetting($pdo, 'instagram');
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
                        <span class="text-pink-900">Contact Us</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">Get In Touch</span>
        <div class="pink-divider my-3 fade-in"><span>📍</span></div>
        <h1 class="section-title fade-in">Contact Us</h1>
        <p class="section-desc mx-auto mt-4 fade-in">We'd love to hear from you! Reach out for appointments, enquiries or just to say hello.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-12">

            <!-- Contact Form -->
            <div class="fade-in-left">
                <div class="glass-card p-8">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900 mb-2">Send Us a Message</h2>
                    <p class="text-pink-600 text-sm mb-8">Fill the form below and we'll respond promptly.</p>
                    <form id="contactForm" novalidate>
                        <div class="grid sm:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Your Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Fatima Rahman" class="form-input">
                            </div>
                            <div>
                                <label class="block text-pink-800 font-medium text-sm mb-2">Phone Number</label>
                                <input type="tel" name="phone" placeholder="+880 1XXX-XXXXXX" class="form-input">
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Email Address</label>
                            <input type="email" name="email" placeholder="your@email.com" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Subject</label>
                            <input type="text" name="subject" placeholder="e.g. Appointment inquiry" class="form-input">
                        </div>
                        <div class="mb-8">
                            <label class="block text-pink-800 font-medium text-sm mb-2">Message *</label>
                            <textarea name="message" required rows="5" placeholder="Write your message here..." class="form-input resize-none"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center text-base py-3.5">
                            <i class="fa-solid fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info & Map -->
            <div class="space-y-6 fade-in-right">
                <!-- Contact Cards -->
                <div class="grid sm:grid-cols-2 gap-4">
                    <?php foreach ([
                        ['fa-phone',       'Call Us',       $phone,               "tel:$phone",              'bg-pink-100 text-pink-600'],
                        ['fa-envelope',    'Email Us',      $email,               "mailto:$email",            'bg-rose-100 text-rose-600'],
                        ['fa-brands fa-whatsapp','WhatsApp','Chat Now',           "https://wa.me/" . preg_replace('/\D/', '', $wa), 'bg-green-100 text-green-600'],
                        ['fa-location-dot','Location',      'Bashundhara R/A, Dhaka', '#',               'bg-purple-100 text-purple-600'],
                    ] as [$icon, $label, $val, $link, $iconClass]): ?>
                    <a href="<?= htmlspecialchars($link) ?>" <?= $link === '#' ? '' : 'target="_blank"' ?>
                       class="glass-card p-5 flex items-center gap-4 hover:bg-pink-50 transition-colors group">
                        <div class="w-12 h-12 <?= $iconClass ?> rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid <?= $icon ?> text-lg"></i>
                        </div>
                        <div>
                            <p class="text-pink-400 text-xs font-medium"><?= $label ?></p>
                            <p class="text-pink-800 font-semibold text-sm"><?= htmlspecialchars($val) ?></p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Working Hours -->
                <div class="glass-card p-6">
                    <h3 class="font-playfair text-xl font-bold text-pink-900 mb-4">
                        <i class="fa-regular fa-clock text-pink-400 me-2"></i>Working Hours
                    </h3>
                    <div class="space-y-3">
                        <?php foreach ([
                            ['Everyday', '10:00 AM – 10:00 PM', true],
                        ] as [$day, $time, $open]): ?>
                        <div class="flex justify-between items-center py-2 border-b border-pink-100 last:border-0">
                            <span class="text-pink-700 text-sm"><?= $day ?></span>
                            <span class="text-green-600 font-semibold text-sm"><?= $time ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Social -->
                <div class="glass-card p-6">
                    <h3 class="font-playfair text-xl font-bold text-pink-900 mb-4">Follow Us</h3>
                    <div class="flex gap-4">
                        <a href="<?= htmlspecialchars($fb) ?>" target="_blank"
                           class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-600 font-medium text-sm transition-all">
                            <i class="fa-brands fa-facebook-f"></i> Facebook
                        </a>
                        <a href="<?= htmlspecialchars($ig) ?>" target="_blank"
                           class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl bg-pink-50 hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-600 hover:text-white text-pink-600 font-medium text-sm transition-all">
                            <i class="fa-brands fa-instagram"></i> Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Map -->
        <div class="mt-12 fade-in">
            <div class="glass-card p-4 overflow-hidden">
                <h3 class="font-playfair text-xl font-bold text-pink-900 mb-4 px-2">Find Us on the Map</h3>
                <div class="grid lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2 rounded-xl overflow-hidden" style="height:400px">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.173349145796!2d90.42442724320374!3d23.812434050426614!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c7c535ff301f%3A0xe8e6fca8b2fe78ab!2sAdonia%20%7C%20Best%20Parlour%20for%20Women!5e0!3m2!1sen!2sbd!4v1772262383364!5m2!1sen!2sbd" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Location Images -->
                    <div class="grid grid-cols-2 lg:grid-cols-1 gap-4">
                        <div class="rounded-xl overflow-hidden group relative h-full max-h-[192px]">
                            <img src="assets/images/interior/executiveLaounge.png" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="Salon Lounge">
                            <div class="absolute inset-0 bg-gradient-to-t from-pink-900/60 to-transparent flex items-end p-3 pointer-events-none">
                                <span class="text-white text-sm font-medium drop-shadow-md">Our Lounge</span>
                            </div>
                        </div>
                        <div class="rounded-xl overflow-hidden group relative h-full max-h-[192px]">
                            <img src="assets/images/interior/MakeupRoom.png" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="Makeup Studio">
                            <div class="absolute inset-0 bg-gradient-to-t from-pink-900/60 to-transparent flex items-end p-3 pointer-events-none">
                                <span class="text-white text-sm font-medium drop-shadow-md">Makeup Studio</span>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-pink-600 text-sm text-center mt-3">
                    <i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($address) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
