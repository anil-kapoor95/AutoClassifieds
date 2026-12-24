-- PayPal on/off (default Yes = existing behaviour) + message when no online method is enabled
INSERT IGNORE INTO `options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) VALUES (1, 'o_allow_paypal', 2, 'Yes|No::Yes', NULL, 'enum', 10, 1, NULL);
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('opt_o_allow_paypal', 'backend', 'Options / Allow PayPal payments', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Allow PayPal payments', 'script' FROM `fields` WHERE `key`='opt_o_allow_paypal';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('listing_payment_no_methods', 'backend', 'Label / No online payment method', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Online payment is currently not available.', 'script' FROM `fields` WHERE `key`='listing_payment_no_methods';
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
