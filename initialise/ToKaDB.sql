CREATE DATABASE IF NOT EXISTS ToKa_Fitness_DB;
USE ToKa_Fitness_DB;

CREATE TABLE IF NOT EXISTS `user`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `firstname` VARCHAR(255) NOT NULL,
    `lastname` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `ccnumber` VARCHAR(19) NOT NULL,
    `ccexpiry` VARCHAR(5) NOT NULL,
    `ccscode` VARCHAR(4) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(255) NOT NULL,
    `address` VARCHAR(255) NOT NULL,
    `planid` BIGINT UNSIGNED
);
CREATE TABLE IF NOT EXISTS `memberships`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `planname` VARCHAR(255) NOT NULL,
    `price` FLOAT(53) NOT NULL,
	`details` LONGTEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS `activities`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `hostid` BIGINT UNSIGNED NOT NULL,
    `articleid` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `sessiontime` DATETIME NOT NULL,
    `length` INT NOT NULL
);
CREATE TABLE IF NOT EXISTS `staff`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS `bookings`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT UNSIGNED NOT NULL,
    `activityid` BIGINT UNSIGNED,
    `articleid` BIGINT UNSIGNED NOT NULL,
    `bookingtime` DATETIME NOT NULL,
    `length` BIGINT NOT NULL,
    `trainerid` BIGINT UNSIGNED
);
CREATE TABLE IF NOT EXISTS `meals`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT UNSIGNED NOT NULL,
    `articleid` BIGINT UNSIGNED NOT NULL,
    `mealtime` DATETIME NOT NULL
);
CREATE TABLE IF NOT EXISTS `articles`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `category` INT NOT NULL,
    `content` LONGTEXT NOT NULL,
    `posterpath` VARCHAR(255) NOT NULL,
    `mediapath` VARCHAR(255) NOT NULL,
	`alttext` VARCHAR(255) NOT NULL,
    `calories` FLOAT(53) NOT NULL,
    `activitytime` INT NOT NULL
);
CREATE TABLE IF NOT EXISTS `posts`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `staffid` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
	`category` INT NOT NULL,
    `content` LONGTEXT NOT NULL,
    `mediapath` VARCHAR(255) NOT NULL,
	`alttext` VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS `comment`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT UNSIGNED NOT NULL,
    `postid` BIGINT UNSIGNED NOT NULL,
    `reaction` INT NOT NULL,
    `content` LONGTEXT NOT NULL
);
ALTER TABLE
    `user` ADD CONSTRAINT `user_planid_foreign` FOREIGN KEY IF NOT EXISTS(`planid`) REFERENCES `memberships`(`id`);
ALTER TABLE
    `activities` ADD CONSTRAINT `activities_hostid_foreign` FOREIGN KEY IF NOT EXISTS(`hostid`) REFERENCES `staff`(`id`);
ALTER TABLE
    `comment` ADD CONSTRAINT `comment_userid_foreign` FOREIGN KEY IF NOT EXISTS(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `activities` ADD CONSTRAINT `activities_articleid_foreign` FOREIGN KEY IF NOT EXISTS(`articleid`) REFERENCES `articles`(`id`);
ALTER TABLE
    `comment` ADD CONSTRAINT `comment_postid_foreign` FOREIGN KEY IF NOT EXISTS(`postid`) REFERENCES `posts`(`id`);
ALTER TABLE
    `meals` ADD CONSTRAINT `meals_userid_foreign` FOREIGN KEY IF NOT EXISTS(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `posts` ADD CONSTRAINT `posts_staffid_foreign` FOREIGN KEY IF NOT EXISTS(`staffid`) REFERENCES `staff`(`id`);
ALTER TABLE
    `meals` ADD CONSTRAINT `meals_articleid_foreign` FOREIGN KEY IF NOT EXISTS(`articleid`) REFERENCES `articles`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_userid_foreign` FOREIGN KEY IF NOT EXISTS(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_activityid_foreign` FOREIGN KEY IF NOT EXISTS(`activityid`) REFERENCES `activities`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_trainerid_foreign` FOREIGN KEY IF NOT EXISTS(`trainerid`) REFERENCES `staff`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_articleid_foreign` FOREIGN KEY IF NOT EXISTS(`articleid`) REFERENCES `articles`(`id`);