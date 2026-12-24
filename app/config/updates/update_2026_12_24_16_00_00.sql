-- Theme 11: admin can choose the icon shown in the header badge (name from the bundled icon library)
INSERT IGNORE INTO `options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) VALUES (1, 'o_t11_logo_icon', 99, 'car', NULL, 'string', NULL, 0, NULL);
UPDATE `options` SET `type`='string', `value`=SUBSTRING_INDEX(`value`, '::', -1) WHERE `key`='o_t11_logo_icon' AND `value` LIKE '%::%';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11LogoIcon', 'backend', 'Label / Header icon', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Header icon', 'script' FROM `fields` WHERE `key`='lblT11LogoIcon';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11IconSearch', 'backend', 'Label / Search icons', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Search icons...', 'script' FROM `fields` WHERE `key`='lblT11IconSearch';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11IconNone', 'backend', 'Label / No icons found', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'No icons found.', 'script' FROM `fields` WHERE `key`='lblT11IconNone';
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
