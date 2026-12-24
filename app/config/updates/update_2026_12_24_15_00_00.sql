-- Theme 11 cards: placeholder shown when a car has no price / location / year / mileage / power
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('front_t11_na', 'frontend', 'Label / Not available', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'N/A', 'script' FROM `fields` WHERE `key`='front_t11_na';
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
