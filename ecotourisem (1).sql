-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 04:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecotourisem`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `experience_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `group_size` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','waitlisted') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `experience_id`, `booking_date`, `group_size`, `total_price`, `promo_code`, `discount_amount`, `final_price`, `status`, `created_at`) VALUES
(1, 134, 131, '2026-05-05 14:28:58', 5, 4275.00, NULL, 475.00, 4275.00, 'pending', '2026-05-05 14:28:58'),
(2, 134, 135, '2026-05-05 14:51:30', 4, 20000.00, NULL, 0.00, 20000.00, 'pending', '2026-05-05 14:51:30');

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` int(11) NOT NULL,
  `guide_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `tier` enum('Standard','VIP') DEFAULT 'Standard',
  `capacity` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `sustainability_score` decimal(5,2) DEFAULT 0.00,
  `itinerary_details` longtext DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `season` enum('Summer','Winter','Spring','Autumn','All Year') DEFAULT 'All Year',
  `required_resources` text DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `tags` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `guide_id`, `name`, `description`, `location`, `price`, `tier`, `capacity`, `available_seats`, `sustainability_score`, `itinerary_details`, `cancellation_policy`, `category`, `season`, `required_resources`, `start_date`, `end_date`, `image_url`, `approval_status`, `tags`, `is_active`, `created_at`) VALUES
(123, 123, 'Hurghada Red Sea Snorkeling', 'Explore the vibrant coral reefs and marine life of the Red Sea. This eco-friendly tour includes professional guides and sustainable equipment.', 'Hurghada', 57.00, 'Standard', 1, 12, 66.99, '09:00 AM: Boat Departure | 11:00 AM: First Snorkeling Spot | 01:00 PM: Organic Lunch on Boat | 03:00 PM: Second Spot | 05:00 PM: Return to Harbor', 'Cancel 24h before for full refund', 'Island & Beach', 'Summer', '\'Swimwear, Towel, Sunglasses\'', '2026-06-01 08:00:00', '2026-06-01 16:00:00', 'Hurghada.jpg', 'approved', '#Adventure #sea', 1, '2026-05-03 16:53:13'),
(124, 124, 'Dolphin House Snorkeling', 'Swim with wild dolphins in their natural habitat. A strictly eco-monitored tour.', 'Marsa Alam', 60.00, 'Standard', 0, 9, 80.00, '08:00 AM Departure | Briefing on Dolphin safety | 2 Snorkeling sessions | Lunch', 'Full refund if cancelled 48 hours before the trip', 'Marine Life', 'All Year', 'Snorkeling gear, Life vest, Sunblock', '2026-06-01 08:00:00', '2026-06-01 16:00:00', 'Dolphin House Snorkeling.jpg', 'approved', '#Marsa Alam', 1, '2026-05-03 20:44:05'),
(125, 125, 'Saint Catherine Hiking', 'Hike the sacred Mount Sinai for a breathtaking sunrise experience.', 'Sinai, Egypt', 65.00, 'Standard', 0, 15, 55.00, '11:00 PM Arrival | Night Hike | Sunrise at Summit | Visit Monastery', '50% refund if cancelled 3 days before', 'Hiking', 'Spring', 'Hiking boots, Heavy jacket, Flashlight', '2026-04-12 23:00:00', '2026-04-13 11:00:00', 'Saint Catherine Hiking.jpg', 'approved', 'Sinai #Hiking #Sunrise#', 1, '2026-05-03 21:12:26'),
(126, 126, 'Siwa Oasis Cultural Eco-Tour', 'Discover the ancient salt lakes and the Temple of the Oracle while staying in an eco-lodge.', 'Siwa, Egypt', 50.00, 'Standard', 3, 15, 90.00, 'Day 1: Salt Lakes | Day 2: Shali Fortress | Day 3: Cleopatra Bath', 'Non-refundable within 7 days of the trip.', 'Cultural Heritage', 'All Year', 'Desert clothing, Camera, Water bottle', '2026-11-15 10:00:00', '2026-11-18 18:00:00', 'Siwa Oasis Cultural Eco-Tour.jpg', 'approved', 'Siwa #History #Salt #Lakes#', 1, '2026-05-03 21:40:48'),
(127, 127, 'Nile Kayaking Adventure', 'Paddle through the granite islands of the Nile in Aswan. Zero carbon footprint tour.', 'Aswan, Egypt', 25.00, 'Standard', 3, 3, 87.60, 'Meeting at Elephantine Island | Kayak Training | 2-hour paddle | Sunset Tea', 'Full refund up to 24 hours before', 'Adventure', 'Autumn', 'Comfortable clothes, Sandals', '2026-10-05 15:30:00', '2026-10-05 18:30:00', 'Nile Kayaking Adventure.jpg', 'approved', 'Kayaking #Nile #Aswan#', 1, '2026-05-03 21:51:13'),
(128, 128, 'Magical Luxor & Karnak Temple', 'Explore the world\'s greatest open-air museum. Visit the Valley of the Kings and enjoy a traditional Felucca ride on the Nile at sunset', 'Luxor, Egypt', 30.00, 'Standard', 3, 12, 80.40, 'Day 1: Karnak & Luxor Temples. Day 2: Valley of the Kings & Colossi of Memnon', 'Free cancellation up to 48 hours before start', 'Historical', 'Winter', 'Tour Guide, Transportation', '2026-05-10 09:00:00', '2026-05-15 18:00:00', 'Luxor Ancient Treasures.jpg', 'approved', 'History #Temple #No-Sea#', 1, '2026-05-03 22:00:44'),
(129, 129, 'Amazon Eco-Lodge Discovery', 'An immersive journey into the heart of the Amazon rainforest. Stay in sustainable floating lodges, discover rare pink dolphins, and learn about indigenous conservation efforts.', 'Manaus, Brazil', 800.00, 'Standard', 5, 11, 91.00, 'Day 1: Arrival & Night Safari. Day 2: Pink Dolphin watching. Day 3: Indigenous village visit. Day 4: Canopy walk. Day 5: Departure.', 'Free cancellation up to 14 days before start date', 'Wildlife', 'Autumn', 'Hiking boots, Insect repellent, Raincoat.', '2026-06-01 08:00:00', '2026-06-05 18:00:00', 'Amazon Eco-Lodge Discovery.jpg', 'approved', 'nature #wildlife #adventure #brazil#', 1, '2026-05-04 17:38:12'),
(130, 130, 'Iceland Northern Lights Expedition', 'Experience the magical Aurora Borealis in carbon-neutral glass igloos.', 'Reykjavik & South Coast', 750.00, 'Standard', 3, 9, 99.99, 'Day 1: Reykjavik city tour. Day 2: Blue Lagoon & Hot springs. Day 3: Northern Lights hunting. Day 4: Departure.', 'Non-refundable within 7 days of departure.', 'Nature', 'Winter', 'Thermal clothing, Camera with tripod, Warm gloves.', '2026-11-15 17:00:00', '2026-11-19 10:00:00', 'Iceland Northern Lights Expedition.jpg', 'approved', 'aurora #iceland #eco-friendly #winter#', 1, '2026-05-04 17:50:22'),
(131, 131, 'Swiss Alps Alpine Trek', 'Hike through the pristine Swiss National Park. Stay in traditional mountain huts that use solar energy and local organic sourcing, offering breathtaking views of the Eiger and Jungfrau peaks', 'Interlaken, Switzerland', 950.00, 'Standard', 5, 12, 97.00, 'Day 1-2: Interlaken trekking. Day 3: Glacial lake visit. Day 4-5: Alpine herb foraging. Day 6: Panoramic train ride back.', '50% refund if cancelled 10 days before', 'Hiking', 'Summer', 'Professional hiking gear, Water bottle, Sunscreen.', '2026-08-10 07:00:00', '2026-08-16 16:00:00', 'Swiss Alps Alpine Trek.jpg', 'approved', 'hiking #mountains #switzerland #clean-#energy', 1, '2026-05-04 17:50:22'),
(133, 134, '', 'good', 'helwan', 500.00, '', 15, 15, 9.90, 'fun', 'late', 'sea', 'Winter', 'not', '2026-09-12 00:00:00', '2026-09-15 00:00:00', 'As a B2B Chardham Yatra Travel Agent, Global Path Holidays is recognized for_.jpg', 'approved', '', 1, '2026-05-05 13:17:48'),
(135, 134, '', 'funnnny', 'helwan', 5000.00, '', 10, 6, 9.90, 'long dayes', 'lateeee', 'no', 'Autumn', 'not needing', '2026-12-15 00:00:00', '2026-09-12 00:00:00', 'Fairytale villages do exist… and they’re in Switzerland! 🏔️🌸.jpg', 'approved', 'no', 1, '2026-05-05 14:16:22'),
(136, 134, '', 'ssssssss', 'ssssss', 200.00, '', 15, 15, 9.90, 'ssssss', 'sssssss', 'ssss', 'Autumn', '', '2026-12-09 00:00:00', '2026-12-10 00:00:00', '', 'pending', 'sdsssss', 1, '2026-05-05 14:54:46'),
(138, 134, '', 'يييي', 'تتت', 15.00, '', 15, 15, 9.90, 'اااا', 'للالل', 'ااا', 'All Year', 'تاتت', '2202-12-15 00:00:00', '2000-12-15 00:00:00', '', 'rejected', 'تتت', 1, '2026-05-05 21:49:54');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `user_id` int(11) NOT NULL,
  `profile_image` varchar(255) DEFAULT 'default_profile.png',
  `bio` text DEFAULT NULL,
  `years_of_experience` int(3) DEFAULT 0,
  `languages` text DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT 0.00,
  `verification_status` enum('pending','verified','rejected') DEFAULT 'pending',
  `commission_rate` decimal(5,2) DEFAULT 10.00,
  `strike_count` int(2) DEFAULT 0,
  `badges` text DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`user_id`, `profile_image`, `bio`, `years_of_experience`, `languages`, `rating`, `verification_status`, `commission_rate`, `strike_count`, `badges`, `is_available`) VALUES
(123, 'default_profile.png', 'mmmm', 3, 'English', 3.00, 'pending', 10.00, 0, '1', 1),
(124, 'default_profile.png', 'sss', 4, 'French', 9.99, 'pending', 10.00, 0, '222', 1),
(125, 'default_profile.png', 'rrrr', 7, 'German', 0.00, 'pending', 10.00, 0, '888', 1),
(126, 'default_profile.png', 'nnnnnnnn', 0, 'British', 0.00, 'pending', 10.00, 0, 'hhhhhh', 1),
(127, 'default_profile.png', 'bbbbbb', 0, 'German', 0.00, 'pending', 10.00, 0, 'bbbbbbbbbb', 1),
(128, 'default_profile.png', 'hhhhhhhhhhhhhhhh', 0, 'Spanish', 0.00, 'pending', 10.00, 0, 'gggggggggg', 1),
(129, 'default_profile.png', 'kkkkk', 0, 'German', 3.00, 'pending', 10.00, 0, 'ddddd', 1),
(130, 'default_profile.png', 'ddddddd', 0, 'ddddd', 0.00, 'pending', 10.00, 0, 'ddddd', 1),
(131, 'default_profile.png', 'sssss', 0, 'ssssssssss', 0.00, 'pending', 10.00, 0, 'sssssss', 1),
(132, 'default_profile.png', 'queen', 10, 'Arabic, English, Italian', 0.00, 'pending', 10.00, 0, NULL, 1),
(134, 'Me after discovering I can put collagen in my iced coffee and nobody can stop me 😎____._._._._._._._._.jpg', 'queeeen', 10, 'Arabic, English', 0.00, 'pending', 10.00, 2, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT 'EGP',
  `payment_method` enum('credit_card','paypal','wallet','cash') NOT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_escrow` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `amount`, `currency`, `payment_method`, `status`, `transaction_id`, `payment_date`, `is_escrow`) VALUES
(1, 1, 4275.00, 'EGP', 'credit_card', 'pending', NULL, '2026-05-05 14:28:58', 1),
(2, 2, 20000.00, 'EGP', 'credit_card', 'pending', NULL, '2026-05-05 14:51:30', 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `experience_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` between 1 and 5),
  `eco_rating` int(1) NOT NULL CHECK (`eco_rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guide','user') NOT NULL DEFAULT 'user',
  `credits` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `credits`, `created_at`, `is_blocked`) VALUES
(123, 'sarah', 'sarah123@gmail.com', '123', 'user', 9000.00, '2026-05-03 16:38:01', 0),
(124, 'Karim', 'Karim124@gmail.com', '124', 'user', 3000.00, '2026-05-03 20:33:14', 0),
(125, 'Mariam', 'Mariam124@gmail.com', '125', 'user', 4500.00, '2026-05-03 20:34:42', 0),
(126, 'Asmaa', 'Asmaa126@gmail.com', '126', 'user', 0.00, '2026-05-03 21:27:48', 0),
(127, 'fatama', 'fatama127@gmail.com', '127', 'user', 0.00, '2026-05-03 21:29:19', 0),
(128, 'Salma', 'Salma128@gmail.com', '128', 'user', 0.00, '2026-05-03 21:29:19', 0),
(129, 'ِِAmmar', 'Ammar129@gmail.com', '129', 'user', 5000.00, '2026-05-04 17:26:05', 0),
(130, 'Ahmed', 'Ahmed130@gmail.com', '130', 'user', 3000.00, '2026-05-04 17:28:01', 0),
(131, 'jana', 'jana131@gmail.com', '131', 'user', 0.00, '2026-05-04 17:28:01', 0),
(132, 'sara', 'sm@gmail.com', '$2y$10$C19wZtMScbEwqGI6rlGAiuKr4RSutHFbkBME4NohpaEv5IoT.6Zm.', 'user', 0.00, '2026-05-04 21:58:20', 0),
(133, 'sara', 'sm20@gmail.com', '$2y$10$Y1hjaud7u6sq48Y5ARSpUeSQAlhw//0ADq7SCdHG0hN.Etnrt1pR2', 'user', 0.00, '2026-05-04 23:34:07', 0),
(134, 'sarsora', 'sm2015@gmail.com', '$2y$10$FIX5Gj6PTWY/yHFU6/hhROSE/AJUJfH/nquvei7J6MhMG.BgeTn02', 'guide', 0.00, '2026-05-05 12:57:58', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_experience` (`experience_id`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_experience_guide` (`guide_id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `fk_payment_booking` (`booking_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_user` (`user_id`),
  ADD KEY `fk_review_experience` (`experience_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_booking_experience` FOREIGN KEY (`experience_id`) REFERENCES `experiences` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `experiences`
--
ALTER TABLE `experiences`
  ADD CONSTRAINT `fk_experience_guide` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `guides`
--
ALTER TABLE `guides`
  ADD CONSTRAINT `fk_guide_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_review_experience` FOREIGN KEY (`experience_id`) REFERENCES `experiences` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
