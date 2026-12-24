-- Stripe: public + secret key (no webhook)
DELETE FROM `options` WHERE `foreign_id`=1 AND `key`='o_stripe_webhook_secret';
INSERT IGNORE INTO `options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`) VALUES (1, 'o_stripe_api_key', 2, '', NULL, 'string', 6, 1, NULL);
UPDATE `options` SET `order`=7 WHERE `foreign_id`=1 AND `key`='o_stripe_secret_key';
INSERT IGNORE INTO `fields` (`key`, `type`, `label`, `source`, `modified`) VALUES ('opt_o_stripe_api_key', 'backend', 'Options / Stripe public key', 'script', NULL);
INSERT IGNORE INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`) SELECT `id`, 'pjField', ::LOCALE::, 'title', 'Stripe public key', 'script' FROM `fields` WHERE `key`='opt_o_stripe_api_key';
UPDATE `multi_lang` SET `content`='Set "Allow Stripe card payments" to Yes and paste your Stripe public key (pk_test_... / pk_live_...) and secret key (sk_test_... / sk_live_...), both from the same mode. The Stripe button is shown on the listing payment page only when this is Yes and both keys are valid. Use test keys first, then switch to live keys.' WHERE `model`='pjField' AND `field`='title' AND `foreign_id` IN (SELECT `id` FROM `fields` WHERE `key`='opt_stripe_note');
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
