-- Theme 11: more quick palettes (idempotent)
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalEstate', 'backend', 'Label / Emerald Estate', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Emerald Estate', 'script' FROM `fields` WHERE `key`='lblT11PalEstate';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalGraphite', 'backend', 'Label / Graphite Night', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Graphite Night', 'script' FROM `fields` WHERE `key`='lblT11PalGraphite';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalPlum', 'backend', 'Label / Plum & Rose Gold', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Plum & Rose Gold', 'script' FROM `fields` WHERE `key`='lblT11PalPlum';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalTeal', 'backend', 'Label / Ocean Teal', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Ocean Teal', 'script' FROM `fields` WHERE `key`='lblT11PalTeal';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalTerracotta', 'backend', 'Label / Terracotta Brick', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Terracotta Brick', 'script' FROM `fields` WHERE `key`='lblT11PalTerracotta';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalIndigo', 'backend', 'Label / Royal Indigo', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Royal Indigo', 'script' FROM `fields` WHERE `key`='lblT11PalIndigo';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11PalSlate', 'backend', 'Label / Slate & Amber', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Slate & Amber', 'script' FROM `fields` WHERE `key`='lblT11PalSlate';
UPDATE `options` SET `value`=CONCAT('coral|navy|ocean|royal|emerald|estate|graphite|plum|teal|terracotta|indigo|slate|custom::', SUBSTRING_INDEX(`value`, '::', -1)) WHERE `key`='o_t11_palette' AND `value` NOT LIKE '%estate%';
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
