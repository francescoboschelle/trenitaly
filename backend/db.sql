CREATE TABLE `bookings` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `trip_id` bigint(20) NOT NULL,
  `departure_station_id` bigint(20) NOT NULL,
  `arrival_station_id` bigint(20) NOT NULL,
  `booking_code` varchar(255) NOT NULL,
  `passengers` int(10) NOT NULL,
  `class` varchar(255) NOT NULL DEFAULT 'second',
  `total_price` decimal(8,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'confirmed',
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null,
  `deleted_at` timestamp DEFAULT null
);

CREATE TABLE `stations` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `region` varchar(255) DEFAULT null,
  `address` varchar(255) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `station_trip` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `trip_id` bigint(20) NOT NULL,
  `station_id` bigint(20) NOT NULL,
  `stop_order` int(10) NOT NULL,
  `arrival_time` time DEFAULT null,
  `departure_time` time DEFAULT null,
  `price_from_origin` decimal(8,2) NOT NULL DEFAULT 0,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `trains` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `train_code` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `carriages` int(10) NOT NULL,
  `total_seats` int(10) NOT NULL,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `trips` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `train_id` bigint(20) NOT NULL,
  `trip_date` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

CREATE TABLE `users` (
  `id` bigint(20) PRIMARY KEY NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp DEFAULT null,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT null,
  `created_at` timestamp DEFAULT null,
  `updated_at` timestamp DEFAULT null
);

ALTER TABLE `bookings` ADD CONSTRAINT `bookings_arrival_station_id_foreign` FOREIGN KEY (`arrival_station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

ALTER TABLE `bookings` ADD CONSTRAINT `bookings_departure_station_id_foreign` FOREIGN KEY (`departure_station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

ALTER TABLE `bookings` ADD CONSTRAINT `bookings_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

ALTER TABLE `bookings` ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `station_trip` ADD CONSTRAINT `station_trip_station_id_foreign` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

ALTER TABLE `station_trip` ADD CONSTRAINT `station_trip_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

ALTER TABLE `trips` ADD CONSTRAINT `trips_train_id_foreign` FOREIGN KEY (`train_id`) REFERENCES `trains` (`id`) ON DELETE CASCADE;
