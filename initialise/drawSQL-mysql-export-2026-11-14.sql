CREATE TABLE `user`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `firstname` VARCHAR(255) NOT NULL,
    `lastname` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(255) NOT NULL,
    `address` VARCHAR(255) NOT NULL,
    `planid` BIGINT NOT NULL
);
ALTER TABLE
    `user` ADD INDEX `user_planid_index`(`planid`);
CREATE TABLE `memberships`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `planname` VARCHAR(255) NOT NULL,
    `price` FLOAT(53) NOT NULL
);
CREATE TABLE `activities`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `hostid` BIGINT NOT NULL,
    `relatedarticleid` BIGINT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `sessiontime` DATETIME NOT NULL,
    `length` INT NOT NULL
);
ALTER TABLE
    `activities` ADD INDEX `activities_hostid_index`(`hostid`);
ALTER TABLE
    `activities` ADD INDEX `activities_relatedarticleid_index`(`relatedarticleid`);
CREATE TABLE `staff`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL
);
CREATE TABLE `bookings`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT NOT NULL,
    `activityid` BIGINT NOT NULL,
    `bookingtime` DATETIME NOT NULL,
    `length` BIGINT NOT NULL,
    `trainerid` BIGINT NOT NULL
);
ALTER TABLE
    `bookings` ADD INDEX `bookings_userid_index`(`userid`);
ALTER TABLE
    `bookings` ADD INDEX `bookings_activityid_index`(`activityid`);
ALTER TABLE
    `bookings` ADD INDEX `bookings_trainerid_index`(`trainerid`);
CREATE TABLE `meals`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT NOT NULL,
    `articleid` BIGINT NOT NULL,
    `mealtime` DATETIME NOT NULL
);
ALTER TABLE
    `meals` ADD INDEX `meals_userid_index`(`userid`);
ALTER TABLE
    `meals` ADD INDEX `meals_articleid_index`(`articleid`);
CREATE TABLE `articles`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `category` INT NOT NULL,
    `content` LONGTEXT NOT NULL,
    `mediapath` VARCHAR(255) NOT NULL,
    `calories` FLOAT(53) NOT NULL,
    `readtime` INT NOT NULL
);
CREATE TABLE `posts`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `staffid` BIGINT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `content` LONGTEXT NOT NULL,
    `mediapath` VARCHAR(255) NOT NULL
);
ALTER TABLE
    `posts` ADD INDEX `posts_staffid_index`(`staffid`);
CREATE TABLE `comment`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `userid` BIGINT NOT NULL,
    `postid` BIGINT NOT NULL,
    `reaction` INT NOT NULL,
    `content` LONGTEXT NOT NULL
);
ALTER TABLE
    `comment` ADD INDEX `comment_userid_index`(`userid`);
ALTER TABLE
    `comment` ADD INDEX `comment_postid_index`(`postid`);
ALTER TABLE
    `user` ADD CONSTRAINT `user_planid_foreign` FOREIGN KEY(`planid`) REFERENCES `memberships`(`id`);
ALTER TABLE
    `activities` ADD CONSTRAINT `activities_hostid_foreign` FOREIGN KEY(`hostid`) REFERENCES `staff`(`id`);
ALTER TABLE
    `comment` ADD CONSTRAINT `comment_userid_foreign` FOREIGN KEY(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `activities` ADD CONSTRAINT `activities_relatedarticleid_foreign` FOREIGN KEY(`relatedarticleid`) REFERENCES `articles`(`id`);
ALTER TABLE
    `comment` ADD CONSTRAINT `comment_postid_foreign` FOREIGN KEY(`postid`) REFERENCES `posts`(`id`);
ALTER TABLE
    `meals` ADD CONSTRAINT `meals_userid_foreign` FOREIGN KEY(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `posts` ADD CONSTRAINT `posts_staffid_foreign` FOREIGN KEY(`staffid`) REFERENCES `staff`(`id`);
ALTER TABLE
    `meals` ADD CONSTRAINT `meals_articleid_foreign` FOREIGN KEY(`articleid`) REFERENCES `articles`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_userid_foreign` FOREIGN KEY(`userid`) REFERENCES `user`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_activityid_foreign` FOREIGN KEY(`activityid`) REFERENCES `activities`(`id`);
ALTER TABLE
    `bookings` ADD CONSTRAINT `bookings_trainerid_foreign` FOREIGN KEY(`trainerid`) REFERENCES `staff`(`id`);