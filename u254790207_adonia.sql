-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 09, 2026 at 10:51 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u254790207_adonia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$dthoWz54PNTYPFO9RLpG3OXjTHCNjZYAcHZ1inYADZqBRr9FA4OlS', 'Adonia Admin', 'admin@adoniabeauty.com', '2026-02-27 11:08:21'),
(2, 'adonia_user', '$2y$10$4IpIvwNW9NGPJ2LV8bxiru12Lv/aTYhenJXKp779VY5tNBxx2bfG.', 'New Adonia Admin', '', '2026-04-22 09:00:47');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `client_phone` varchar(20) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `service_name` varchar(150) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `image`, `meta_title`, `meta_description`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Best Bridal Makeup Artist in Bashundhara R/A: Complete Guide', 'est-bridal-makeup-artist-in-bashundhara-ra-complete-guide', '<h3 class=\"summernote-h3\"><p data-start=\"107\" data-end=\"446\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Your wedding day is one of the most memorable moments of your life, and your bridal look plays a huge role in how confident and radiant you feel. If you are searching for the <span data-start=\"282\" data-end=\"330\">best bridal makeup artist in Bashundhara R/A</span>, this complete guide will help you choose the right salon, understand what to expect, and prepare for your big day.</span></p>\r\n<hr data-start=\"448\" data-end=\"451\" style=\"text-align: justify; \">\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\">💄 Why Choosing the Right Bridal Makeup Artist Matters</h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"512\" data-end=\"575\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Bridal makeup is not just about applying products. It is about:</span></p>\r\n<ul data-start=\"576\" data-end=\"799\">\r\n<li data-section-id=\"90snp5\" data-start=\"576\" data-end=\"609\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nEnhancing your natural beauty\r\n</span></li>\r\n<li data-section-id=\"uek2fo\" data-start=\"610\" data-end=\"673\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nMatching your makeup with outfit, lighting, and event style\r\n</span></li>\r\n<li data-section-id=\"1rd74q6\" data-start=\"674\" data-end=\"735\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nEnsuring long-lasting performance throughout the অনুষ্ঠান\r\n</span></li>\r\n<li data-section-id=\"tgsq5a\" data-start=\"736\" data-end=\"799\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nCreating a flawless look for both real life and photography\r\n</span></li>\r\n</ul>\r\n<p data-start=\"801\" data-end=\"953\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">A professional bridal makeup artist understands <span data-start=\"849\" data-end=\"903\">skin tone, face structure, and lighting conditions</span>, which makes a big difference in your final look.</span></p>\r\n<hr data-start=\"955\" data-end=\"958\" style=\"text-align: justify; \">\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\">📍 Why Bashundhara R/A is a Top Location for Bridal Beauty Services</h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"1032\" data-end=\"1120\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Bashundhara R/A has become one of the most popular beauty destinations in Dhaka because:</span></p>\r\n<ul data-start=\"1121\" data-end=\"1330\">\r\n<li data-section-id=\"p3ss64\" data-start=\"1121\" data-end=\"1164\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nIt offers <span data-start=\"1133\" data-end=\"1164\">premium and hygienic salons</span>\r\n</span></li>\r\n<li data-section-id=\"rl7hi9\" data-start=\"1165\" data-end=\"1212\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nEasy accessibility for clients across Dhaka\r\n</span></li>\r\n<li data-section-id=\"sy545i\" data-start=\"1213\" data-end=\"1281\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nAvailability of <span data-start=\"1231\" data-end=\"1279\">experienced and trained beauty professionals</span>\r\n</span></li>\r\n<li data-section-id=\"y41twz\" data-start=\"1282\" data-end=\"1330\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nModern salons with advanced beauty equipment\r\n</span></li>\r\n</ul>\r\n<p data-start=\"1332\" data-end=\"1461\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">If you are located in or near Bashundhara, choosing a bridal makeup artist here ensures both <span data-start=\"1425\" data-end=\"1460\">convenience and quality service</span>.</span></p>\r\n<hr data-start=\"1463\" data-end=\"1466\" style=\"text-align: justify; \">\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\"><span style=\"font-weight: normal;\">👰 How to Choose the Best Bridal Makeup Artist in Bashundhara R/A</span></h3><h3 data-section-id=\"7nj1jy\" data-start=\"1538\" data-end=\"1578\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">1. Check Portfolio and Previous Work</span></h3><h3 class=\"summernote-h3\">\r\n\r\n<p data-start=\"1579\" data-end=\"1593\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Always review:</span></p>\r\n<ul data-start=\"1594\" data-end=\"1728\">\r\n<li data-section-id=\"14e3x84\" data-start=\"1594\" data-end=\"1641\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nReal bridal photos (not only edited images)\r\n</span></li>\r\n<li data-section-id=\"bn1xga\" data-start=\"1642\" data-end=\"1674\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nBefore-after transformations\r\n</span></li>\r\n<li data-section-id=\"1xsoo1p\" data-start=\"1675\" data-end=\"1728\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nDifferent makeup styles (soft, glam, traditional)\r\n</span></li>\r\n</ul>\r\n<p data-start=\"1730\" data-end=\"1794\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">👉 This helps you understand the artist’s consistency and skill.</span></p>\r\n<hr data-start=\"1796\" data-end=\"1799\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"1e3pem2\" data-start=\"1801\" data-end=\"1846\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">2. Understand Your Preferred Makeup Style</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"1847\" data-end=\"1887\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Different brides prefer different looks:</span></p>\r\n<ul data-start=\"1888\" data-end=\"1966\">\r\n<li data-section-id=\"39jtk4\" data-start=\"1888\" data-end=\"1909\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nNatural soft glow\r\n</span></li>\r\n<li data-section-id=\"uxc4hj\" data-start=\"1910\" data-end=\"1930\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHD or matte glam\r\n</span></li>\r\n<li data-section-id=\"128bkfi\" data-start=\"1931\" data-end=\"1966\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nTraditional Bengali bridal look\r\n</span></li>\r\n</ul>\r\n<p data-start=\"1968\" data-end=\"2056\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Make sure your artist can deliver <span data-start=\"2002\" data-end=\"2024\">your desired style</span>, not just their signature look.</span></p>\r\n<hr data-start=\"2058\" data-end=\"2061\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"3i86jx\" data-start=\"2063\" data-end=\"2100\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">3. Ask About Products and Hygiene</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"2101\" data-end=\"2129\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">A professional salon should:</span></p>\r\n<ul data-start=\"2130\" data-end=\"2238\">\r\n<li data-section-id=\"1h6diiu\" data-start=\"2130\" data-end=\"2165\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nUse branded, skin-safe products\r\n</span></li>\r\n<li data-section-id=\"1fcmgqk\" data-start=\"2166\" data-end=\"2202\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nMaintain clean tools and brushes\r\n</span></li>\r\n<li data-section-id=\"19pmt6z\" data-start=\"2203\" data-end=\"2238\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nFollow strict hygiene standards\r\n</span></li>\r\n</ul>\r\n<p data-start=\"2240\" data-end=\"2304\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">This is crucial for avoiding skin reactions before your wedding.</span></p>\r\n<hr data-start=\"2306\" data-end=\"2309\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"gip6lk\" data-start=\"2311\" data-end=\"2338\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">4. Book a Trial Session</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"2339\" data-end=\"2357\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">A trial helps you:</span></p>\r\n<ul data-start=\"2358\" data-end=\"2442\">\r\n<li data-section-id=\"1fcr6jo\" data-start=\"2358\" data-end=\"2382\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nTest your final look\r\n</span></li>\r\n<li data-section-id=\"u0ixfh\" data-start=\"2383\" data-end=\"2410\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nAdjust makeup intensity\r\n</span></li>\r\n<li data-section-id=\"8glxo6\" data-start=\"2411\" data-end=\"2442\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nCheck comfort and longevity\r\n</span></li>\r\n</ul>\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\"><span style=\"font-weight: normal;\">👉 This step is highly recommended for stress-free wedding preparation.</span></h3>\r\n<hr data-start=\"2517\" data-end=\"2520\" style=\"text-align: justify; \">\r\n<h3 data-section-id=\"14xlk75\" data-start=\"2522\" data-end=\"2562\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">5. Check Bridal Packages and Pricing</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"2563\" data-end=\"2600\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Most salons in Bashundhara R/A offer:</span></p>\r\n<ul data-start=\"2601\" data-end=\"2691\">\r\n<li data-section-id=\"cqls3a\" data-start=\"2601\" data-end=\"2627\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nBridal makeup packages\r\n</span></li>\r\n<li data-section-id=\"lum9e7\" data-start=\"2628\" data-end=\"2662\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nPre-bridal skincare treatments\r\n</span></li>\r\n<li data-section-id=\"1fm8sf8\" data-start=\"2663\" data-end=\"2691\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHair styling and draping\r\n</span></li>\r\n</ul>\r\n<p data-start=\"2693\" data-end=\"2771\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Choose a package that covers <span data-start=\"2722\" data-end=\"2753\">complete beauty preparation</span>, not just makeup.</span></p>\r\n<hr data-start=\"2773\" data-end=\"2776\" style=\"text-align: justify; \">\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\"><span style=\"font-weight: normal;\">✨ Essential Bridal Services You Should Consider<br></span><span style=\"font-weight: normal;\">A complete bridal experience includes:</span></h3><h3 class=\"summernote-h3\">\r\n\r\n<ul data-start=\"2870\" data-end=\"3043\">\r\n<li data-section-id=\"kblvr3\" data-start=\"2870\" data-end=\"2915\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nBridal Makeup (HD / Airbrush / Soft Glam)\r\n</span></li>\r\n<li data-section-id=\"2nql54\" data-start=\"2916\" data-end=\"2932\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHair Styling\r\n</span></li>\r\n<li data-section-id=\"it9h8s\" data-start=\"2933\" data-end=\"2960\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nSaree / Lehenga Draping\r\n</span></li>\r\n<li data-section-id=\"d4zyu6\" data-start=\"2961\" data-end=\"2994\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nPre-Bridal Facial &amp; Skin Care\r\n</span></li>\r\n<li data-section-id=\"14ip0sa\" data-start=\"2995\" data-end=\"3019\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHair Spa &amp; Treatment\r\n</span></li>\r\n<li data-section-id=\"1o6nznh\" data-start=\"3020\" data-end=\"3043\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nManicure &amp; Pedicure\r\n<br><br></span></li>\r\n</ul>\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\"><span style=\"font-weight: normal;\">👉 Combining these services ensures a polished and flawless final look.</span></h3>\r\n<hr data-start=\"3118\" data-end=\"3121\" style=\"text-align: justify; \">\r\n<h2 data-section-id=\"10b4qha\" data-start=\"3123\" data-end=\"3171\" style=\"text-align: justify; \">🧴 Pre-Bridal Skin Care Routine (Must Follow)</h2><h3 class=\"summernote-h3\">\r\n<p data-start=\"3173\" data-end=\"3222\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Start at least <span data-start=\"3188\" data-end=\"3221\">3–4 weeks before your wedding</span>:</span></p>\r\n<ul data-start=\"3224\" data-end=\"3371\">\r\n<li data-section-id=\"i8391b\" data-start=\"3224\" data-end=\"3251\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nRegular facial sessions\r\n</span></li>\r\n<li data-section-id=\"g4b0pl\" data-start=\"3252\" data-end=\"3285\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHydration and proper skincare\r\n</span></li>\r\n<li data-section-id=\"43sze\" data-start=\"3286\" data-end=\"3327\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nAvoid experimenting with new products\r\n</span></li>\r\n<li data-section-id=\"19fwrst\" data-start=\"3328\" data-end=\"3371\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nMaintain a healthy diet and sleep cycle\r\n</span></li>\r\n</ul>\r\n<p data-start=\"3373\" data-end=\"3433\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">This ensures your skin is naturally glowing on your big day.</span></p>\r\n<hr data-start=\"3435\" data-end=\"3438\" style=\"text-align: justify; \">\r\n</h3><h2 data-section-id=\"66adq0\" data-start=\"3440\" data-end=\"3486\" style=\"text-align: justify; \">📸 Makeup Tips for Long-Lasting Bridal Look</h2><h3 class=\"summernote-h3\">\r\n<ul data-start=\"3488\" data-end=\"3654\">\r\n<li data-section-id=\"1wf0qot\" data-start=\"3488\" data-end=\"3534\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nChoose <span data-start=\"3497\" data-end=\"3532\">HD or long-wear makeup products</span>\r\n</span></li>\r\n<li data-section-id=\"e34idg\" data-start=\"3535\" data-end=\"3574\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nUse a proper primer and setting spray\r\n</span></li>\r\n<li data-section-id=\"genxp3\" data-start=\"3575\" data-end=\"3614\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nAvoid touching your face frequently\r\n</span></li>\r\n<li data-section-id=\"1qmcy42\" data-start=\"3615\" data-end=\"3654\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nKeep blotting paper for oil control\r\n</span></li>\r\n</ul>\r\n<p data-start=\"3656\" data-end=\"3737\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Professional bridal makeup should last <span data-start=\"3695\" data-end=\"3736\">8–12 hours without frequent touch-ups</span>.</span></p>\r\n<hr data-start=\"3739\" data-end=\"3742\" style=\"text-align: justify; \">\r\n</h3><h2 data-section-id=\"129wzcf\" data-start=\"3744\" data-end=\"3814\" style=\"text-align: justify; \">⭐ Why Adonia Women’s Parlour is a Trusted Choice in Bashundhara R/A</h2><h3 class=\"summernote-h3\">\r\n<p data-start=\"3816\" data-end=\"3927\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">If you are looking for a reliable and premium experience, <span data-start=\"3874\" data-end=\"3900\">Adonia Women’s Parlour</span> in Bashundhara R/A offers:</span></p>\r\n<ul data-start=\"3929\" data-end=\"4172\">\r\n<li data-section-id=\"ks5pas\" data-start=\"3929\" data-end=\"3971\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nExperienced and skilled makeup artists\r\n</span></li>\r\n<li data-section-id=\"167jzrr\" data-start=\"3972\" data-end=\"4024\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nCustomized bridal looks based on your preference\r\n</span></li>\r\n<li data-section-id=\"b9yzwr\" data-start=\"4025\" data-end=\"4070\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nHygienic environment and premium products\r\n</span></li>\r\n<li data-section-id=\"38u8by\" data-start=\"4071\" data-end=\"4125\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nComplete bridal packages including pre-bridal care\r\n</span></li>\r\n<li data-section-id=\"14nxq8w\" data-start=\"4126\" data-end=\"4172\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">\r\nComfortable and luxurious salon experience\r\n</span></li>\r\n</ul>\r\n<p data-start=\"4174\" data-end=\"4267\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Adonia focuses on creating a look that is <span data-start=\"4216\" data-end=\"4266\">elegant, timeless, and perfectly suited to you</span>.</span></p>\r\n<hr data-start=\"4269\" data-end=\"4272\" style=\"text-align: justify; \">\r\n</h3><h2 data-section-id=\"1idaiwr\" data-start=\"4274\" data-end=\"4311\" style=\"text-align: justify; \">❓ Frequently Asked Questions (FAQ)</h2><h3 data-section-id=\"1cdygxc\" data-start=\"4313\" data-end=\"4354\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">What is the best bridal makeup style?</span></h3><h3 class=\"summernote-h3\">\r\n\r\n<p data-start=\"4355\" data-end=\"4472\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">It depends on your preference, skin type, and wedding theme. Soft glam and natural glow looks are currently trending.</span></p>\r\n<hr data-start=\"4474\" data-end=\"4477\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"1tgvukp\" data-start=\"4479\" data-end=\"4531\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">How early should I book my bridal makeup artist?</span></h3><h3 class=\"summernote-h3\">\r\n</h3><h3 style=\"text-align: justify; \" class=\"summernote-h3\"><span style=\"font-weight: normal;\">At least <span data-start=\"4541\" data-end=\"4575\">1–2 months before your wedding</span> to secure your preferred date.</span><hr data-start=\"4608\" data-end=\"4611\" style=\"text-align: justify; \"></h3>\r\n\r\n<h3 data-section-id=\"1syrzef\" data-start=\"4613\" data-end=\"4645\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Is a bridal trial necessary?</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"4646\" data-end=\"4711\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Yes, it helps finalize your look and avoid last-minute surprises.</span></p>\r\n<hr data-start=\"4713\" data-end=\"4716\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"hsiawi\" data-start=\"4718\" data-end=\"4755\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">How long does bridal makeup take?</span></h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"4756\" data-end=\"4813\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Usually <span data-start=\"4764\" data-end=\"4777\">2–3 hours</span>, including makeup and hair styling.</span></p>\r\n<hr data-start=\"4815\" data-end=\"4818\" style=\"text-align: justify; \">\r\n</h3><h2 data-section-id=\"1lia8un\" data-start=\"4820\" data-end=\"4868\" style=\"text-align: justify; \">📞 Book Your Bridal Makeup in Bashundhara R/A</h2><h3 class=\"summernote-h3\">\r\n<p data-start=\"4870\" data-end=\"4935\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Looking for the <span data-start=\"4886\" data-end=\"4934\">best bridal makeup artist in Bashundhara R/A</span>?</span></p>\r\n<p data-start=\"4937\" data-end=\"5024\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Visit <span data-start=\"4943\" data-end=\"4969\">Adonia Women’s Parlour</span> for a premium bridal experience designed just for you.</span></p>\r\n<p data-start=\"5026\" data-end=\"5081\"></p><div style=\"text-align: justify;\"><span style=\"font-weight: normal; font-size: 1.75rem;\">📞 Call Now: 01770-060031</span></div><span style=\"font-weight: normal;\"><div style=\"text-align: justify;\"><span style=\"font-size: 1.75rem;\">🌐 Website: adonia.com.bd</span></div></span><p></p>\r\n<hr data-start=\"5083\" data-end=\"5086\" style=\"text-align: justify; \">\r\n</h3><h3 data-section-id=\"7905uo\" data-start=\"5088\" data-end=\"5109\" style=\"text-align: justify; \">🌸 Final Thoughts</h3><h3 class=\"summernote-h3\">\r\n<p data-start=\"5111\" data-end=\"5325\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Your bridal look should reflect your personality, elegance, and confidence. Choosing the right makeup artist in Bashundhara R/A ensures you feel beautiful, comfortable, and camera-ready throughout your special day.</span></p>\r\n<p data-start=\"5327\" data-end=\"5407\" data-is-last-node=\"\" data-is-only-node=\"\" style=\"text-align: justify; \"><span style=\"font-weight: normal;\">Plan early, choose wisely, and let your beauty shine on your most important day.</span></p></h3>', 'uploads/blog/blog_69eb27ae24466.png', 'est Bridal Makeup Artist in Bashundhara R/A: Complete Guide', 'Discover the best bridal makeup artist in Bashundhara R/A. Get expert tips, bridal packages, and complete beauty solutions at Adonia Women’s Parlour for your perfect wedding look.', 1, '2026-04-24 08:19:58', '2026-04-24 08:20:57'),
(5, 'Exclusive Rewards On Referral Program!', 'exclusive-rewards-on-referral-program', '<section class=\"text-token-text-primary w-full focus:outline-none [--shadow-height:45px] has-data-writing-block:pointer-events-none has-data-writing-block:-mt-(--shadow-height) has-data-writing-block:pt-(--shadow-height) [&amp;:has([data-writing-block])&gt;*]:pointer-events-auto [content-visibility:auto] supports-[content-visibility:auto]:[contain-intrinsic-size:auto_100lvh] R6Vx5W_threadScrollVars scroll-mb-[calc(var(--scroll-root-safe-area-inset-bottom,0px)+var(--thread-response-height))] scroll-mt-[calc(var(--header-height)+min(200px,max(70px,20svh)))]\" dir=\"auto\" data-turn-id=\"request-WEB:891f59bf-b1bd-4401-9cd1-e88db0552d4b-6\" data-testid=\"conversation-turn-2\" data-scroll-anchor=\"false\" data-turn=\"assistant\"><div class=\"text-base my-auto mx-auto pb-10 [--thread-content-margin:var(--thread-content-margin-xs,calc(var(--spacing)*4))] @w-sm/main:[--thread-content-margin:var(--thread-content-margin-sm,calc(var(--spacing)*6))] @w-lg/main:[--thread-content-margin:var(--thread-content-margin-lg,calc(var(--spacing)*16))] px-(--thread-content-margin)\"><div class=\"[--thread-content-max-width:40rem] @w-lg/main:[--thread-content-max-width:48rem] mx-auto max-w-(--thread-content-max-width) flex-1 group/turn-messages focus-visible:outline-hidden relative flex w-full min-w-0 flex-col agent-turn\"><div class=\"flex max-w-full flex-col gap-4 grow\"><div data-message-author-role=\"assistant\" data-message-id=\"6a9e50d8-8c99-49af-b5e7-e265ff2a7b2a\" dir=\"auto\" data-message-model-slug=\"gpt-5-3\" class=\"min-h-8 text-message relative flex w-full flex-col items-end gap-2 text-start break-words whitespace-normal outline-none keyboard-focused:focus-ring [.text-message+&amp;]:mt-1\" data-turn-start-message=\"true\" tabindex=\"0\"><div class=\"flex w-full flex-col gap-1 empty:hidden\"><div class=\"markdown prose dark:prose-invert w-full wrap-break-word dark markdown-new-styling\"><h2 dir=\"ltr\" style=\"line-height:1.38;margin-top:18pt;margin-bottom:4pt;\"><span style=\"font-size:17pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Unlock Exclusive Rewards with Our Referral Program!</span></h2><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Love the results you\'re getting? Why keep it a secret? Share the experience with your friends and family, and we’ll reward you both. Our new </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Referral &amp; Loyalty System</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> is designed to give back to our most vocal supporters.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"></p><hr><p></p><h3 dir=\"ltr\" style=\"line-height:1.38;margin-top:14pt;margin-bottom:4pt;\"><span style=\"font-size:13pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">1. Refer a Friend, Get 20% Off</span></h3><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">It’s simple: bring a friend, and we’ll take care of the rest.</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">The Reward:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> When you refer someone to us, you’ll receive an </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">instant 20% discount</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> on your next service.</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">How to Claim:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> Tell your friend to mention your </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">registered phone number</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> during their first visit or checkout. Once their transaction is complete, your 20% discount is automatically unlocked!</span></p></li></ul><h3 dir=\"ltr\" style=\"line-height:1.38;margin-top:14pt;margin-bottom:4pt;\"><span style=\"font-size:13pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">2. Earn Points While They Shop</span></h3><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">The rewards don\'t stop after the first visit. You earn passive points just for being the one who introduced them to us.</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Double Earnings:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> You earn reward points on your own transactions </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">AND</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> a percentage of points every time your referred friend makes a purchase.</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Watch Your Balance Grow:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> Every dollar spent turns into points that sit in your digital wallet, ready to be used whenever you like.</span></p></li></ul><h3 dir=\"ltr\" style=\"line-height:1.38;margin-top:14pt;margin-bottom:4pt;\"><span style=\"font-size:13pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">3. Pay Half-Price with Points</span></h3><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Accumulated a stack of points? Put them to work!</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">50% Off Everything:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> You can use your reward points to cover </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">up to 50%</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> of your total service charge.</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Flexible Spending:</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> Whether it\'s a routine visit or a premium treatment, your points act like cash to slash your bill in half.</span></p></li></ul><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"></p><hr><p></p><h3 dir=\"ltr\" style=\"line-height:1.38;margin-top:14pt;margin-bottom:4pt;\"><span style=\"font-size:13pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Ready to get started?</span></h3><ol style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:decimal;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Share</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> your phone number with your network.</span></p></li><li dir=\"ltr\" style=\"list-style-type:decimal;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Remind</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> them to provide your number when they join.</span></p></li><li dir=\"ltr\" style=\"list-style-type:decimal;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Save</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\"> big on your next appointment!</span></p></li></ol></div></div></div></div></div></div></section>', 'uploads/blog/blog_69f3008535117.png', 'Exclusive Rewards On Referral Program!', 'Unlock exclusive rewards with Adonia’s referral program. Refer a friend, enjoy special benefits, and let them get instant discounts on their first visit. Beauty feels better when shared.', 1, '2026-04-30 07:11:01', '2026-04-30 07:11:01');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'General',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_path`, `caption`, `category`, `is_active`, `created_at`, `title`) VALUES
(1, 'uploads/gallery/gallery_1778323032_0.png', 'Get a stunning Yellow Night Makeover at Adonia Women’s Parlour in Dhaka. Our expert beauty artists create glamorous party makeup looks with flawless skin finish, elegant styling, and long-lasting beauty for weddings, parties, and special occasions.', 'General', 1, '2026-05-09 10:37:12', 'Yellow Night Makeover at Adonia Women’s Parlour | Premium Party Makeup in Dhaka'),
(2, 'uploads/gallery/gallery_1778323032_1.png', 'Get a stunning Yellow Night Makeover at Adonia Women’s Parlour in Dhaka. Our expert beauty artists create glamorous party makeup looks with flawless skin finish, elegant styling, and long-lasting beauty for weddings, parties, and special occasions.', 'General', 1, '2026-05-09 10:37:12', 'Yellow Night Makeover at Adonia Women’s Parlour | Premium Party Makeup in Dhaka'),
(3, 'uploads/gallery/gallery_1778323032_2.png', 'Get a stunning Yellow Night Makeover at Adonia Women’s Parlour in Dhaka. Our expert beauty artists create glamorous party makeup looks with flawless skin finish, elegant styling, and long-lasting beauty for weddings, parties, and special occasions.', 'General', 1, '2026-05-09 10:37:12', 'Yellow Night Makeover at Adonia Women’s Parlour | Premium Party Makeup in Dhaka'),
(4, 'uploads/gallery/gallery_1778323106_0.png', 'Experience a premium Yellow Bridal Night Makeover at Adonia Women’s Parlour  in Dhaka. Our expert bridal makeup artists create elegant, long-lasting bridal looks with flawless skin finish, glamorous eye makeup, and luxurious styling for weddings, receptio', 'General', 1, '2026-05-09 10:38:26', 'Yellow Bridal Night Makeover at Adonia Women’s Parlour  | Luxury Bridal Makeup in Dhaka'),
(5, 'uploads/gallery/gallery_1778323106_1.jpg', 'Experience a premium Yellow Bridal Night Makeover at Adonia Women’s Parlour  in Dhaka. Our expert bridal makeup artists create elegant, long-lasting bridal looks with flawless skin finish, glamorous eye makeup, and luxurious styling for weddings, receptio', 'General', 1, '2026-05-09 10:38:26', 'Yellow Bridal Night Makeover at Adonia Women’s Parlour  | Luxury Bridal Makeup in Dhaka'),
(6, 'uploads/gallery/gallery_1778323106_2.jpg', 'Experience a premium Yellow Bridal Night Makeover at Adonia Women’s Parlour  in Dhaka. Our expert bridal makeup artists create elegant, long-lasting bridal looks with flawless skin finish, glamorous eye makeup, and luxurious styling for weddings, receptio', 'General', 1, '2026-05-09 10:38:26', 'Yellow Bridal Night Makeover at Adonia Women’s Parlour  | Luxury Bridal Makeup in Dhaka'),
(7, 'uploads/gallery/gallery_1778323106_3.png', 'Experience a premium Yellow Bridal Night Makeover at Adonia Women’s Parlour  in Dhaka. Our expert bridal makeup artists create elegant, long-lasting bridal looks with flawless skin finish, glamorous eye makeup, and luxurious styling for weddings, receptio', 'General', 1, '2026-05-09 10:38:26', 'Yellow Bridal Night Makeover at Adonia Women’s Parlour  | Luxury Bridal Makeup in Dhaka'),
(8, 'uploads/gallery/gallery_1778323194_0.png', 'Book your Reception Bridal Makeover at Adonia Women’s Parlour  in Dhaka for a glamorous and elegant bridal look. Our professional makeup artists provide flawless reception makeup, premium hairstyling, and long-lasting beauty services to make your special ', 'General', 1, '2026-05-09 10:39:54', 'Reception Bridal Makeover at Adonia Women’s Parlour  | Luxury Reception Makeup in Dhaka'),
(9, 'uploads/gallery/gallery_1778323194_1.png', 'Book your Reception Bridal Makeover at Adonia Women’s Parlour  in Dhaka for a glamorous and elegant bridal look. Our professional makeup artists provide flawless reception makeup, premium hairstyling, and long-lasting beauty services to make your special ', 'General', 1, '2026-05-09 10:39:54', 'Reception Bridal Makeover at Adonia Women’s Parlour  | Luxury Reception Makeup in Dhaka'),
(10, 'uploads/gallery/gallery_1778323194_2.jpg', 'Book your Reception Bridal Makeover at Adonia Women’s Parlour  in Dhaka for a glamorous and elegant bridal look. Our professional makeup artists provide flawless reception makeup, premium hairstyling, and long-lasting beauty services to make your special ', 'General', 1, '2026-05-09 10:39:54', 'Reception Bridal Makeover at Adonia Women’s Parlour  | Luxury Reception Makeup in Dhaka'),
(11, 'uploads/gallery/gallery_1778323538_0.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(12, 'uploads/gallery/gallery_1778323538_1.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(13, 'uploads/gallery/gallery_1778323538_2.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(14, 'uploads/gallery/gallery_1778323538_3.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(15, 'uploads/gallery/gallery_1778323538_4.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(16, 'uploads/gallery/gallery_1778323538_5.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(17, 'uploads/gallery/gallery_1778323538_6.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(18, 'uploads/gallery/gallery_1778323538_7.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(19, 'uploads/gallery/gallery_1778323538_8.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(20, 'uploads/gallery/gallery_1778323538_9.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(21, 'uploads/gallery/gallery_1778323538_10.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(22, 'uploads/gallery/gallery_1778323538_11.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(23, 'uploads/gallery/gallery_1778323538_12.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(24, 'uploads/gallery/gallery_1778323538_13.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(25, 'uploads/gallery/gallery_1778323538_14.jpg', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(26, 'uploads/gallery/gallery_1778323538_15.png', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(27, 'uploads/gallery/gallery_1778323538_16.png', '', 'General', 1, '2026-05-09 10:45:38', 'Explore our Works'),
(28, 'uploads/gallery/gallery_1778323917_0.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(29, 'uploads/gallery/gallery_1778323917_1.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(30, 'uploads/gallery/gallery_1778323917_2.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(31, 'uploads/gallery/gallery_1778323917_3.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(32, 'uploads/gallery/gallery_1778323917_4.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(33, 'uploads/gallery/gallery_1778323917_5.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(34, 'uploads/gallery/gallery_1778323917_6.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(35, 'uploads/gallery/gallery_1778323917_7.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(36, 'uploads/gallery/gallery_1778323917_8.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(37, 'uploads/gallery/gallery_1778323917_9.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(38, 'uploads/gallery/gallery_1778323917_10.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(39, 'uploads/gallery/gallery_1778323917_11.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(40, 'uploads/gallery/gallery_1778323917_12.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(41, 'uploads/gallery/gallery_1778323917_13.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(42, 'uploads/gallery/gallery_1778323917_14.jpg', '', 'General', 1, '2026-05-09 10:51:57', 'Explore our works'),
(43, 'uploads/gallery/gallery_1778323974_0.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(44, 'uploads/gallery/gallery_1778323974_1.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(45, 'uploads/gallery/gallery_1778323974_2.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(46, 'uploads/gallery/gallery_1778323974_3.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(47, 'uploads/gallery/gallery_1778323974_4.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(48, 'uploads/gallery/gallery_1778323974_5.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(49, 'uploads/gallery/gallery_1778323974_6.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(50, 'uploads/gallery/gallery_1778323974_7.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(51, 'uploads/gallery/gallery_1778323974_8.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(52, 'uploads/gallery/gallery_1778323974_9.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(53, 'uploads/gallery/gallery_1778323974_10.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(54, 'uploads/gallery/gallery_1778323974_11.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior'),
(55, 'uploads/gallery/gallery_1778323974_12.jpg', '', 'General', 1, '2026-05-09 10:52:54', 'Luxury Salon Interior');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Sunday Special: 30% Off Permanent Hair Treatments', 'Upgrade your hair care routine with Adonia’s exclusive Sunday Deal, designed to give you smoother, shinier, and more manageable hair at an unbeatable value. Every Sunday, enjoy 30% off on all types of permanent hair treatments including Botox, Kerasilk, and Brazilian treatments. Whether you are looking to repair damaged hair, reduce frizz, or achieve a sleek, long-lasting finish, our expert stylists ensure a premium experience tailored to your hair type and goals.\r\n\r\nAt Adonia, we combine high-quality products with professional techniques to deliver visible and lasting results. Our treatments not only enhance the appearance of your hair but also improve its overall health, leaving it soft, nourished, and easy to style. This limited-time offer is perfect for anyone who wants salon-quality transformation with real value.\r\n\r\nTake advantage of this weekly offer and treat yourself to a luxury hair experience in a comfortable and professional environment. Appointments fill up quickly, so early booking is highly recommended to secure your preferred time.\r\n\r\nBook your appointment now and transform your hair with Adonia:\r\nhttps://adonia.com.bd/book\r\n\r\nOffer valid every Sunday. Terms and conditions apply.', 'uploads/offers/offer_1777019083.webp', 0, '2026-04-24 08:24:43'),
(2, 'Wednesday Special: 30% Off Advanced Hair Treatments', 'Experience the next level of hair care with Adonia’s exclusive Wednesday Deal, where beauty meets advanced treatment technology. Every Wednesday, enjoy 30% off on all advanced hair treatments designed to transform your hair from dull and damaged to smooth, vibrant, and healthy.\r\n\r\nOur advanced hair treatments are carefully curated to address a wide range of hair concerns including dryness, frizz, damage, and lack of shine. Using high-quality products and professional techniques, our expert stylists ensure each treatment is customized to your hair type and condition. Whether you want deep nourishment, long-lasting smoothness, or a complete hair transformation, Adonia delivers results that you can see and feel.\r\n\r\nThis is more than just a treatment, it is a premium salon experience focused on care, comfort, and visible results. From consultation to finishing, every step is handled with precision to ensure your satisfaction. With this limited-time offer, you get luxury hair care at a special price, making it the perfect opportunity to invest in your hair.\r\n\r\nDo not miss out on this weekly exclusive. Book your appointment in advance to secure your preferred time slot and enjoy a relaxing, result-driven experience at Adonia.\r\n\r\nBook now: https://adonia.com.bd/book\r\n\r\nOffer valid every Wednesday. Terms and conditions apply.', 'uploads/offers/offer_1777019122.webp', 0, '2026-04-24 08:25:22'),
(3, 'Monday Glow Offer: 30% Off Advanced Facial Treatments', 'Start your week with confidence and a radiant glow through Adonia’s exclusive Monday Facial Offer. Every Monday, enjoy 30% off on all advanced facial treatments designed to deeply cleanse, nourish, and rejuvenate your skin.\r\n\r\nOur advanced facials are tailored to target multiple skin concerns including dullness, acne, dryness, uneven texture, and signs of aging. Using premium products and modern skincare techniques, our expert professionals ensure each session delivers visible results while maintaining the health and balance of your skin. Whether you are preparing for a special occasion or simply investing in your self-care routine, this is the perfect opportunity to experience luxury skincare at a special price.\r\n\r\nAt Adonia, every facial begins with a personalized consultation to understand your skin type and concerns, followed by a carefully curated treatment process that restores hydration, improves texture, and enhances your natural glow. The calm and professional environment adds to a relaxing experience, making it more than just a facial, it is a complete skin wellness session.\r\n\r\nDo not miss this weekly glow-up opportunity. Book early to secure your preferred time and let your skin experience the care it truly deserves.\r\n\r\nBook your appointment now:\r\nhttps://adonia.com.bd/book\r\n\r\nOffer valid every Monday. Terms and conditions apply.', 'uploads/offers/offer_1777019156.webp', 0, '2026-04-24 08:25:56'),
(4, 'Tuesday Color Special: 30% Off Hair Color', 'Refresh your look and express your style with Adonia’s exclusive Tuesday Hair Color Offer. Every Tuesday, enjoy 30% off on all types of hair color services, from subtle shades to bold transformations.\r\nWhether you are looking to cover greys, enhance your natural tone, or completely reinvent your look, our expert colorists at Adonia ensure a flawless and personalized experience. We use high-quality products and professional techniques to achieve vibrant, long-lasting color while maintaining the health and shine of your hair.\r\nFrom global color to highlights, balayage, and creative shades, every service is tailored to suit your personality, skin tone, and hair condition. Our team focuses not just on color, but on delivering a complete transformation that feels fresh, confident, and uniquely you.\r\nThis is the perfect opportunity to try a new look or maintain your signature style at a special price. Step into a relaxing and premium salon environment where your hair gets the attention it deserves.\r\nDo not miss out on this weekly offer. Book your appointment in advance and let your color speak for itself.\r\nBook now:\r\nhttps://adonia.com.bd/book\r\nOffer valid every Tuesday. Terms and conditions apply.', 'uploads/offers/offer_1777019195.webp', 0, '2026-04-24 08:26:35'),
(5, 'Saturday Relax Offer: 30% Off Signature Pedicure & Manicure', 'Give your hands and feet the care they deserve with Adonia’s exclusive Saturday Signature Offer. Every Saturday, enjoy 30% off on our premium manicure and pedicure services, designed to refresh, relax, and restore your natural beauty.\r\nOur signature manicure and pedicure treatments go beyond basic grooming. From deep cleansing and exfoliation to nail shaping, cuticle care, and relaxing massage, every step is crafted to improve skin texture, promote healthy nails, and leave you feeling completely rejuvenated. Using high-quality products and hygienic tools, our professionals ensure a safe and luxurious experience every time.\r\nWhether you are preparing for a special occasion or simply taking time for yourself, this is the perfect opportunity to enjoy a calm and indulgent self-care session. Step into a soothing environment where comfort meets professional care, and walk out feeling confident, polished, and refreshed.\r\nMake your weekends more relaxing with Adonia’s signature treatment experience. Book early to secure your preferred time slot and avoid the rush.\r\nBook your appointment now:\r\nhttps://adonia.com.bd/book\r\nOffer valid every Saturday. Terms and conditions apply.', 'uploads/offers/offer_1777019248.webp', 0, '2026-04-24 08:27:28'),
(6, 'Monthly Package 03: Complete Beauty Care at Special Price', 'Upgrade your self-care routine with Adonia’s exclusive Monthly Deal – Package 03, carefully designed to give you a complete beauty and grooming experience at an unbeatable value. This all-in-one package combines essential treatments for your skin, hair, and overall grooming, ensuring you look and feel your best throughout the month.\r\n\r\nThe package includes a Herbal Shahnaz Facial to deeply cleanse, nourish, and restore your natural glow. Alongside that, enjoy an Aroma Protein Hair Treatment that strengthens your hair, reduces damage, and improves texture for a smooth, healthy finish. To complete your pampering session, the package also features a Herbal Pedicure and Manicure that refreshes your hands and feet, leaving them soft, clean, and well-groomed.\r\n\r\nIn addition, you will receive Underarm Scrubbing with a Brightening Pack to enhance skin tone and smoothness, along with Eyebrow and Upper Lip grooming for a polished and refined look. Each service is delivered by skilled professionals using quality products, ensuring both visible results and a relaxing salon experience.\r\n\r\nWith a regular price of 7,900 TK, this complete beauty package is now available at a special discounted price of just 5,000 TK for a limited time. This is the perfect opportunity to enjoy multiple premium services together at a highly affordable rate.\r\n\r\nDo not miss this limited-time monthly offer. Book your appointment now and enjoy a full beauty transformation at Adonia.\r\n\r\nBook now:\r\nhttps://adonia.com.bd/book\r\n\r\nOffer valid from April 1 to May 31. Terms and conditions apply.', 'uploads/offers/offer_1777019311.webp', 1, '2026-04-24 08:28:31'),
(7, 'Monthly Package 02: Premium Beauty & Hair Care Experience', 'Experience a complete luxury self-care session with Adonia’s Monthly Deal – Package 02, designed for those who want advanced care for both skin and hair along with total relaxation. This carefully curated package combines premium treatments to give you visible results while ensuring a soothing and refreshing salon experience.\r\n\r\nThe package includes the Esthemax Hydrojelly Facial, a highly effective treatment that deeply hydrates, brightens, and revitalizes your skin, leaving it soft, smooth, and glowing. Complementing this is the Keratin Repair Hair Treatment, which works to restore damaged hair, reduce frizz, and improve overall strength and shine.\r\n\r\nTo enhance your grooming experience, enjoy a Deluxe Pedicure and Manicure that cleanses, exfoliates, and nourishes your hands and feet, followed by a relaxing 20-minute Foot Massage to relieve stress and improve circulation. The package is completed with Eyebrow and Upper Lip grooming for a clean, polished finish.\r\n\r\nWith a regular price of 11,000 TK, this premium package is now available at a special discounted price of 7,700 TK for a limited time. It is the perfect opportunity to enjoy multiple high-end services together at exceptional value.\r\n\r\nTreat yourself to a full beauty transformation in one session. Book your appointment now and experience the premium care Adonia is known for.\r\n\r\nBook now:\r\nhttps://adonia.com.bd/book\r\n\r\nOffer valid from April 1 to May 31. Terms and conditions apply.', 'uploads/offers/offer_1777019370.webp', 1, '2026-04-24 08:29:30'),
(8, 'Monthly Package 01: Ultimate Beauty & Relaxation Experience', 'Indulge in the most complete self-care experience with Adonia’s Monthly Deal – Package 01, thoughtfully designed to cover your skin, hair, and full-body relaxation in one premium package. This all-inclusive offer is perfect for anyone looking to enjoy a total beauty transformation with long-lasting results.\r\n\r\nThe package begins with a Hydrating and Brightening Facial that deeply cleanses, nourishes, and restores your skin’s natural glow. Paired with this is the Intensive Damage Care Hair Treatment, which repairs, strengthens, and revitalizes your hair, leaving it smooth, healthy, and manageable.\r\n\r\nTo enhance your grooming experience, enjoy a Crystal Bubble Pedicure and Manicure that softens, exfoliates, and refreshes your hands and feet, giving them a polished and well-maintained look. You will also receive a relaxing Shoulder and Back Massage that helps release stress, improve circulation, and provide a calming, therapeutic experience.\r\n\r\nAdditionally, the package includes Underarm Waxing for clean and smooth skin, along with Eyebrow and Upper Lip grooming to complete your look with a neat and refined finish.\r\n\r\nWith a regular price of 14,700 TK, this premium package is now available at a special discounted price of 10,200 TK for a limited time. It is the perfect opportunity to enjoy multiple high-end services together in one session at exceptional value.\r\n\r\nDo not miss this limited-time monthly offer. Book your appointment now and experience complete beauty care at Adonia.\r\n\r\nBook now:\r\nhttps://adonia.com.bd/book\r\n\r\nOffer valid from April 1 to May 31. Terms and conditions apply.', 'uploads/offers/offer_1777019409.webp', 1, '2026-04-24 08:30:09'),
(9, 'Monthly Package 04: Essential Beauty Care at Best Value', 'Enjoy a refreshing and complete self-care experience with Adonia’s Monthly Deal – Package 04, designed for those who want essential beauty services at an affordable price without compromising on quality.\r\nThis thoughtfully curated package begins with a Herbal Brightening Facial that helps cleanse, nourish, and enhance your skin’s natural glow. It works to reduce dullness and improve overall skin texture, leaving your face looking fresh and radiant. Alongside this, the Regular Hair Spa deeply conditions your hair, repairs dryness, and restores softness and shine for a healthier look.\r\nTo complete your grooming routine, the package also includes a Herbal Pedicure and Manicure that cleans, exfoliates, and revitalizes your hands and feet, ensuring they feel smooth, relaxed, and well-maintained. Additionally, Eyebrow and Upper Lip grooming provide a clean and polished finish, enhancing your overall appearance.\r\nWith a regular price of 6,400 TK, this package is now available at a special discounted price of just 4,200 TK for a limited time. It is the perfect option for maintaining your beauty routine with multiple services in one convenient session.\r\nDo not miss this limited-time monthly offer. Book your appointment today and enjoy professional care in a relaxing and premium environment at Adonia.\r\nBook now:\r\nhttps://adonia.com.bd/book\r\nOffer valid from April 1 to May 31. Terms and conditions apply.', 'uploads/offers/offer_1777019454.webp', 1, '2026-04-24 08:30:54'),
(10, 'Enjoy Flat 20% off', '🌙✨ Eid Glam Starts Here at ADONIA ✨🌙\r\n\r\nThis festive season, pamper yourself with our exclusive *EID Essentials* offers and step into Eid looking radiant! 💖\r\n\r\n💆‍♀️ Advanced Treatment Facial\r\n💇‍♀️ Advanced Regular Hair Treatment\r\n🎨 Hair Colour Services\r\n✨ Permanent Hair Treatments\r\n(Keratin | Kerasilk | Deep Shine | Botox | Brazilian)\r\n\r\n🎉 Enjoy FLAT 20% OFF on all featured services!\r\n\r\n📅 Offer valid from 21st May till Chand Raat\r\n\r\nBook your slot today and celebrate Eid with confidence, beauty & shine! 🌸', 'uploads/offers/offer_1779367220.png', 1, '2026-05-21 12:40:20'),
(11, 'Flat 20% off on Advanced treatment facial', '🌙✨ Eid Glam Starts Here at ADONIA ✨🌙\r\n\r\nThis festive season, pamper yourself with our exclusive *EID Essentials* offers and step into Eid looking radiant! 💖\r\n\r\n💆‍♀️ Advanced Treatment Facial\r\n💇‍♀️ Advanced Regular Hair Treatment\r\n🎨 Hair Colour Services\r\n✨ Permanent Hair Treatments\r\n(Keratin | Kerasilk | Deep Shine | Botox | Brazilian)\r\n\r\n🎉 Enjoy FLAT 20% OFF on all featured services!\r\n\r\n📅 Offer valid from 21st May till Chand Raat\r\n\r\nBook your slot today and celebrate Eid with confidence, beauty & shine! 🌸\r\n\r\n#EidEssentials #AdoniaBeauty #EidGlow #SalonOffers #HairCare #FacialTreatment #EidReady #BeautyDeals #GlowUp #EidSpecialOffer', 'uploads/offers/offer_1779367612.png', 1, '2026-05-21 12:46:52'),
(12, 'Flat 20% off on Advanced regular hair treatment', '🌙✨ Eid Glam Starts Here at ADONIA ✨🌙\r\n\r\nThis festive season, pamper yourself with our exclusive *EID Essentials* offers and step into Eid looking radiant! 💖\r\n\r\n💆‍♀️ Advanced Treatment Facial\r\n💇‍♀️ Advanced Regular Hair Treatment\r\n🎨 Hair Colour Services\r\n✨ Permanent Hair Treatments\r\n(Keratin | Kerasilk | Deep Shine | Botox | Brazilian)\r\n\r\n🎉 Enjoy FLAT 20% OFF on all featured services!\r\n\r\n📅 Offer valid from 21st May till Chand Raat\r\n\r\nBook your slot today and celebrate Eid with confidence, beauty & shine! 🌸\r\n\r\n#EidEssentials #AdoniaBeauty #EidGlow #SalonOffers #HairCare #FacialTreatment #EidReady #BeautyDeals #GlowUp #EidSpecialOffer', 'uploads/offers/offer_1779367696.png', 1, '2026-05-21 12:48:16'),
(13, 'Flat 20% off on Hair color', '🌙✨ Eid Glam Starts Here at ADONIA ✨🌙\r\n\r\nThis festive season, pamper yourself with our exclusive *EID Essentials* offers and step into Eid looking radiant! 💖\r\n\r\n💆‍♀️ Advanced Treatment Facial\r\n💇‍♀️ Advanced Regular Hair Treatment\r\n🎨 Hair Colour Services\r\n✨ Permanent Hair Treatments\r\n(Keratin | Kerasilk | Deep Shine | Botox | Brazilian)\r\n\r\n🎉 Enjoy FLAT 20% OFF on all featured services!\r\n\r\n📅 Offer valid from 21st May till Chand Raat\r\n\r\nBook your slot today and celebrate Eid with confidence, beauty & shine! 🌸\r\n\r\n#EidEssentials #AdoniaBeauty #EidGlow #SalonOffers #HairCare #FacialTreatment #EidReady #BeautyDeals #GlowUp #EidSpecialOffer', 'uploads/offers/offer_1779367760.png', 1, '2026-05-21 12:49:20'),
(14, 'Flat 20% off on Permanent Hair Treatment', '🌙✨ Eid Glam Starts Here at ADONIA ✨🌙\r\n\r\nThis festive season, pamper yourself with our exclusive *EID Essentials* offers and step into Eid looking radiant! 💖\r\n\r\n💆‍♀️ Advanced Treatment Facial\r\n💇‍♀️ Advanced Regular Hair Treatment\r\n🎨 Hair Colour Services\r\n✨ Permanent Hair Treatments\r\n(Keratin | Kerasilk | Deep Shine | Botox | Brazilian)\r\n\r\n🎉 Enjoy FLAT 20% OFF on all featured services!\r\n\r\n📅 Offer valid from 21st May till Chand Raat\r\n\r\nBook your slot today and celebrate Eid with confidence, beauty & shine! 🌸\r\n\r\n#EidEssentials #AdoniaBeauty #EidGlow #SalonOffers #HairCare #FacialTreatment #EidReady #BeautyDeals #GlowUp #EidSpecialOffer', 'uploads/offers/offer_1779367802.png', 1, '2026-05-21 12:50:02');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` varchar(50) DEFAULT '30 min',
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `name`, `description`, `price`, `duration`, `is_featured`, `is_active`, `created_at`) VALUES
(1, 1, 'Any kind of fashionable hair cut', NULL, 1500.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(2, 1, 'Front layer', NULL, 500.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(3, 1, 'Front layer with bangs', NULL, 600.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(4, 1, 'Normal U & V cut', NULL, 600.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(5, 1, 'Deep U/V cut', NULL, 700.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(6, 1, 'Straight cut', NULL, 500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(7, 1, 'Split end with machine', NULL, 1500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(8, 1, 'Baby hair cut', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(9, 1, 'Full hair shave', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(10, 2, 'Eyebrow threading', NULL, 100.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(11, 2, 'Upper lip threading', NULL, 100.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(12, 2, 'Forehead threading', NULL, 50.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(13, 2, 'Chin', NULL, 100.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(14, 2, 'Two cheek', NULL, 200.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(15, 2, 'Full face threading', NULL, 800.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(16, 2, 'Nose threading', NULL, 50.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(17, 3, 'Hot oil massage without wash (S)', NULL, 700.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(18, 3, 'Hot oil massage without wash (M)', NULL, 900.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(19, 3, 'Hot oil massage without wash (L)', NULL, 1100.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(20, 3, 'Hot oil massage without wash (XL)', NULL, 1300.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(21, 3, 'Hot oil massage without wash (XXL)', NULL, 1500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(22, 4, 'Hair smoothing (S)', NULL, 8000.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(23, 4, 'Hair smoothing (M)', NULL, 10000.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(24, 4, 'Hair smoothing (L)', NULL, 12000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(25, 4, 'Hair smoothing (XL)', NULL, 15000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(26, 4, 'Hair smoothing (XXL)', NULL, 18000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(27, 5, 'Gray coverage', NULL, 2000.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(28, 5, 'Global/Base', NULL, 8000.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(29, 5, 'Highlights full hair', NULL, 10000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(30, 5, 'Balayage color', NULL, 15000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(31, 5, 'Ombre', NULL, 7000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(32, 6, 'Basic herbal cleansing', NULL, 1000.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(33, 6, 'Deep cleansing facial', NULL, 1200.00, '30 min', 1, 1, '2026-02-27 11:41:17'),
(34, 6, 'Herbal fruit facial', NULL, 1500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(35, 6, 'De-tan facial', NULL, 1800.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(36, 6, 'Acne facial', NULL, 1800.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(37, 7, 'Esthemax hydrojelly facial', NULL, 3500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(38, 7, 'Glycolic facial', NULL, 4000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(39, 7, 'Alpha beta facial', NULL, 4500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(40, 7, 'Active tightening glow facial', NULL, 5000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(41, 7, 'Anti wrinkle facial', NULL, 5000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(42, 8, 'Upper lip polish', NULL, 200.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(43, 8, 'Under arms polish', NULL, 700.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(44, 8, 'Full face polish', NULL, 800.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(45, 8, 'Full body polish with bikini', NULL, 10000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(46, 9, 'Herbal manicure', NULL, 700.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(47, 9, 'Herbal pedicure', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(48, 9, 'Deluxe manicure', NULL, 900.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(49, 9, 'Deluxe pedicure', NULL, 1200.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(50, 10, 'Upper lip wax', NULL, 200.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(51, 10, 'Full face wax', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(52, 10, 'Full leg wax', NULL, 2000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(53, 10, 'Full body wax with bikini', NULL, 8000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(54, 11, 'Foot massage (30 min)', NULL, 700.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(55, 11, 'Foot massage (60 min)', NULL, 1500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(56, 11, 'Back massage (30 min)', NULL, 800.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(57, 11, 'Back massage (60 min)', NULL, 1600.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(58, 12, 'Nose piercing', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(59, 12, 'Ear piercing', NULL, 2000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(60, 12, 'One ear piercing', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(61, 13, 'Blowout set', NULL, 1000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(62, 13, 'Bridal bun', NULL, 2000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(63, 13, 'Hair extension added', NULL, 2500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(64, 14, 'Only face light makeup', NULL, 2500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(65, 14, 'Glam makeup only face', NULL, 3000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(66, 14, 'Customisable makeup with sharee drapping', NULL, 7500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(67, 15, 'Simple glam look', NULL, 8000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(68, 15, 'Gorgeous glam look', NULL, 12000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(69, 15, 'Coutomised glam look', NULL, 15000.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(70, 16, 'Sharee drapping', NULL, 300.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(71, 16, 'Hijab setting', NULL, 500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(72, 16, 'Eyelash added', NULL, 300.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(73, 16, 'Fake nail setting', NULL, 500.00, '30 min', 0, 1, '2026-02-27 11:41:17'),
(74, 17, 'Simple string (one side)', '', 300.00, '30 min', 1, 1, '2026-05-24 06:17:45'),
(75, 17, 'Gorgeous string (one side', '', 400.00, '', 1, 1, '2026-05-24 06:18:20'),
(76, 17, 'Simple string till wrist (One side)', '', 500.00, '', 1, 1, '2026-05-24 06:18:47'),
(77, 17, 'Gorgeous string till wrist (One side)', '', 750.00, '', 0, 1, '2026-05-24 06:19:01'),
(78, 17, 'Simple Mandala design (One side)', '', 350.00, '', 0, 1, '2026-05-24 06:19:12'),
(79, 17, 'Mandala design till wrist (One side)', '', 500.00, '', 0, 1, '2026-05-24 06:19:29'),
(80, 17, 'Quater Length Mid-way Mehendi design (One side)', '', 1000.00, '', 0, 1, '2026-05-24 06:19:41'),
(81, 17, 'Semi Bridal Mehendi Design (Both Hand)', '', 4500.00, '', 0, 1, '2026-05-24 06:19:54'),
(82, 17, 'Full Bridal Mehendi design', '', 6000.00, '', 0, 1, '2026-05-24 06:20:06'),
(83, 17, 'Feet simple design (Both feet)', '', 1000.00, '', 0, 1, '2026-05-24 06:20:17'),
(84, 17, 'Gorgeous design (Both feet)', '', 2500.00, '', 0, 1, '2026-05-24 06:20:28');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(100) DEFAULT 'fa-star',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `icon`, `sort_order`, `is_active`) VALUES
(1, 'Hair Cut', 'fa-scissors', 1, 1),
(2, 'Threading', 'fa-spa', 2, 1),
(3, 'Hair Treatment Basic', 'fa-scissors', 3, 1),
(4, 'Permanent Hair Treatment', 'fa-scissors', 4, 1),
(5, 'Hair Color', 'fa-scissors', 5, 1),
(6, 'Basic Facial', 'fa-face-smile', 6, 1),
(7, 'Advance Facial', 'fa-face-smile', 7, 1),
(8, 'Fair Polish', 'fa-spa', 8, 1),
(9, 'Hand & Foot Care', 'fa-spa', 9, 1),
(10, 'Wax', 'fa-spa', 10, 1),
(11, 'Massage & Scrubbing', 'fa-hand-sparkles', 11, 1),
(12, 'Piercing', 'fa-spa', 12, 1),
(13, 'Hair Do', 'fa-scissors', 13, 1),
(14, 'Party Make Up', 'fa-spa', 14, 1),
(15, 'Bridal Package', 'fa-gem', 15, 1),
(16, 'Makeover Add On', 'fa-spa', 16, 1),
(17, 'Mehendi', 'fa-hand-sparkles', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'Adonia', '2026-02-27 12:59:45'),
(2, 'site_tagline', 'Where Beauty Meets Elegance', '2026-02-27 11:08:21'),
(3, 'site_phone', '+8801770060031', '2026-02-27 12:59:45'),
(4, 'site_phone2', '+880 1800-000000', '2026-02-27 11:08:21'),
(5, 'site_email', 'info@adonia.com.bd', '2026-02-27 12:59:45'),
(6, 'site_address', 'Rahman Tower, Level 4, Bashundhara R/A, Dhaka-1212', '2026-02-27 11:30:15'),
(7, 'working_hours', '10AM–10PM All Days', '2026-04-22 09:27:35'),
(8, 'whatsapp', '+8801770060031', '2026-02-27 12:59:45'),
(9, 'facebook', 'https://facebook.com/adoniabd', '2026-02-27 12:59:45'),
(10, 'instagram', 'https://instagram.com/adoniabd', '2026-02-27 12:59:45'),
(11, 'map_embed', 'https://share.google/fDS2agh4093tWEpUB', '2026-02-27 12:59:45'),
(23, 'chairman_name', 'Ansar F.M.Q Rahman', '2026-02-27 12:59:45'),
(24, 'chairman_title', 'Chairman', '2026-02-27 12:59:45'),
(25, 'chairman_message', 'At Adonia, our vision is to become a leading and trusted beauty destination where confidence, elegance, and professionalism unite. We believe that true beauty reflects inner confidence, and our purpose is to help every individual feel empowered, valued, and radiant. Through expert hands, premium products, modern techniques, and a welcoming environment, we are committed to delivering excellence in every service we provide.\r\n\r\nWe continuously strive to raise our standards, embrace innovation, and ensure complete client satisfaction with integrity and care. Your trust and support inspire us to grow stronger each day. Together, we will continue building Adonia as a symbol of beauty, confidence, and excellence.\r\n\r\nWarm regards,', '2026-02-27 12:59:45'),
(26, 'md_name', 'Mahmuda Rahman', '2026-02-27 12:59:45'),
(27, 'md_title', 'Managing Director', '2026-02-27 11:40:57'),
(28, 'md_message', 'At Adonia, we do more than provide beauty services, we create experiences that inspire confidence and self expression. As Managing Director, my focus is on building a culture of professionalism, creativity, and personalized care. Our vision is to make Adonia a name that stands for trust, innovation, and consistent excellence in the beauty industry.\r\n\r\nEvery day, we work to refine our skills, embrace modern trends, and maintain the highest standards of hygiene and service quality. Our commitment is simple: to ensure that every client leaves Adonia feeling confident, valued, and beautiful. Your continued trust motivates us to grow, improve, and serve you with dedication.\r\n\r\nSincerely,', '2026-02-27 12:59:45'),
(29, 'site_logo', 'assets/images/logo/logo_1772197185.png', '2026-02-27 12:59:45'),
(47, 'smtp_host', 'smtp.hostinger.com', '2026-04-24 09:00:49'),
(48, 'smtp_port', '465', '2026-04-24 09:00:49'),
(49, 'smtp_user', 'info@adonia.com.bd', '2026-04-24 09:00:49'),
(50, 'smtp_pass', 'G1a/!$W|3^e', '2026-04-24 09:00:49'),
(51, 'smtp_secure', 'ssl', '2026-04-24 09:00:49'),
(52, 'notify_emails', 'kawsarhosen.dev@gmail.com,itdepartmnet.adonis@gmail.com,shadiadisha@gmail.com', '2026-04-24 09:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `suggestions`
--

CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_photo` varchar(255) DEFAULT NULL,
  `review` text NOT NULL,
  `rating` tinyint(4) DEFAULT 5,
  `service` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `client_photo`, `review`, `rating`, `service`, `is_active`, `created_at`) VALUES
(1, 'Fatima Rahman', NULL, 'Absolutely loved my experience at Adonia! The bridal makeup was stunning and the team was so professional. Highly recommend!', 5, 'Bridal Makeup', 1, '2026-02-27 11:08:21'),
(2, 'Sadia Islam', NULL, 'The hair spa treatment left my hair feeling silky smooth. The environment is so relaxing and the staff is the best!', 5, 'Hair Spa', 1, '2026-02-27 11:08:21'),
(3, 'Nusrat Jahan', NULL, 'Got my gel nail extensions done here and they look amazing! Very detailed work and the best nail art in Bashundhara.', 5, 'Gel Nail Extension', 1, '2026-02-27 11:08:21'),
(4, 'Maliha Ahmed', NULL, 'The gold facial gave me such a glow! Adonia is my go-to salon for all beauty needs. Love this place!', 5, 'Gold Facial', 1, '2026-02-27 11:08:21'),
(5, 'Tahmina Akter', NULL, 'Best salon in Bashundhara R/A by far. The staff is friendly, skilled and the ambiance is beautiful. Will definitely come back!', 5, 'Hair Coloring', 1, '2026-02-27 11:08:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'customer',
  `google_id` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `otp_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `google_id`, `is_verified`, `otp_code`, `created_at`, `profile_image`, `birth_date`, `address`) VALUES
(1, 'test', 'test@co.com', '+8801919700800', '$2y$10$As4VuKfjeTm1QwglSAToiueU2V94MpB32M2SMym.9eADxDhtJiz0C', 'customer', NULL, 0, NULL, '2026-04-22 10:29:20', NULL, NULL, NULL),
(4, 'Adonis IT depertment', 'itdepartmnet.adonis@gmail.com', NULL, '', 'admin', '114190417812424255578', 1, NULL, '2026-04-22 11:02:34', NULL, NULL, NULL),
(5, 'ITdepartment.adonis', 'itdepartment.adonis@gmail.com', NULL, '', 'admin', '115417468218111853029', 1, NULL, '2026-04-23 08:14:12', NULL, NULL, NULL),
(6, 'MD KAWSAR', 'rjkawsar151@gmail.com', NULL, '', 'manager', '116463831068407909579', 1, NULL, '2026-04-24 06:43:24', 'uploads/profiles/profile_6_1777013163.png', '2026-04-23', ''),
(7, 'kawsar', 'kawsar@adonia.com.bd', NULL, '$2y$10$UM0WOC/wlZlFVBsmM5S.Xe5PVET44XC1G4QTxFjyHO9DkHgLwLlEi', 'customer_support', NULL, 0, NULL, '2026-04-24 09:36:53', NULL, NULL, NULL),
(8, 'jawied', 'ryuukatsumi21@gmail.com', '9182748362', '$2y$10$NfWra1c9I9tPURxcdG7SKOUv8B4yhIC0EgwrEgbcFzKyXeCML/gKG', 'customer', NULL, 1, NULL, '2026-04-27 13:53:47', 'uploads/profiles/profile_8_1777298132.shtml', '2026-04-27', 'tex');

-- --------------------------------------------------------

--
-- Table structure for table `user_images`
--

CREATE TABLE `user_images` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `publisher_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_images`
--
ALTER TABLE `user_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `suggestions`
--
ALTER TABLE `suggestions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_images`
--
ALTER TABLE `user_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD CONSTRAINT `suggestions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_images`
--
ALTER TABLE `user_images`
  ADD CONSTRAINT `user_images_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
