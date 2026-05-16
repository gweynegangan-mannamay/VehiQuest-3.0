-- Run this once in phpMyAdmin or MySQL CLI to add contact_number to user_info
ALTER TABLE `user_info`
  ADD COLUMN `contact_number` varchar(20) DEFAULT NULL AFTER `email`;
