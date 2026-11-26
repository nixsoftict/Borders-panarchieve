-- Restores three "à" characters lost when the Frankfurt Book Fair 2018 press release
-- (Event table) was first saved: "Vol � Vif" -> "Vol à Vif", "au-del� des" -> "au-delà des".
-- The lost "à" left the replacement character U+FFFD followed by a space.
-- Run once in phpMyAdmin (borderslite_db, SQL tab). Running it again changes nothing.
UPDATE `Event`
SET `details` = REPLACE(`details`, CONCAT(CONVERT(UNHEX('EFBFBD') USING utf8mb4), ' '), CONVERT(UNHEX('C3A0') USING utf8mb4))
WHERE `details` LIKE CONCAT('%', CONVERT(UNHEX('EFBFBD') USING utf8mb4), '%');
