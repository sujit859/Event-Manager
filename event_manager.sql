SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `attendees` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `status` enum('going','declined') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `attendees` (`id`, `user_id`, `event_id`, `status`) VALUES
(3, 4, 1, 'going'),
(5, 4, 3, 'going'),
(10, 4, 2, 'declined');



CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `event_type` varchar(20) DEFAULT NULL,
  `max_attendees` int(11) DEFAULT 100,
  `is_published` tinyint(1) DEFAULT 1,
  `event_datetime` datetime DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `events` (`id`, `title`, `description`, `category`, `event_type`, `max_attendees`, `is_published`, `event_datetime`, `location`, `poster_url`, `created_by`, `created_at`) VALUES
(1, 'Tech Conference', 'Annual technology conference', 'academic', '', 100, 1, '2024-03-15 09:00:00', 'University Hall', NULL, 1, '2026-02-05 17:24:02'),
(2, 'Music Festival', 'Live performances and food stalls', 'cultural', '', 100, 1, '2024-04-20 18:00:00', 'Park', NULL, 1, '2026-02-05 17:24:02'),
(3, 'Career Fair', 'Meet employers and find jobs', 'career', 'free', 100, 1, '2024-03-25 10:00:00', 'Student Center Office', NULL, 2, '2026-02-05 17:24:02');


CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `interests` varchar(255) DEFAULT NULL,
  `newsletter` varchar(3) DEFAULT 'no',
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `users` (`id`, `name`, `email`, `password`, `age`, `gender`, `interests`, `newsletter`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 'no', 'admin', '2026-02-05 16:56:31'),
(2, 'Regular User', 'user@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 'no', 'user', '2026-02-05 16:56:31'),
(4, 'tooo', 'samit12@gmail.com', '$2y$10$bI4UtE.2jYuOfCbGrO0C.ufo4RashqfJhRQ1.jHxs6kkaVtRH.bOO', NULL, NULL, NULL, 'no', 'user', '2026-02-05 16:58:47');


ALTER TABLE `attendees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rsvp` (`user_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);


ALTER TABLE `attendees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `attendees`
  ADD CONSTRAINT `attendees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `attendees_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);


ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);
COMMIT;

