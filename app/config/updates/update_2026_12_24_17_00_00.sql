-- Theme 11: option to show or hide the header icon badge
INSERT IGNORE INTO `options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) VALUES (1, 'o_t11_show_logo', 99, 'Yes|No::Yes', NULL, 'enum', NULL, 0, NULL);
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('lblT11ShowLogo', 'backend', 'Label / Show header icon', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Show the header icon', 'script' FROM `fields` WHERE `key`='lblT11ShowLogo';
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
