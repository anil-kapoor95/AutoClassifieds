-- Consistent payment button labels (only where the default text is still in place)
UPDATE `multi_lang` SET `content`='Pay with PayPal' WHERE `model`='pjField' AND `field`='title' AND `content`='Buy now' AND `foreign_id` IN (SELECT `id` FROM `fields` WHERE `key`='listing_payment_renew_paypal');
UPDATE `multi_lang` SET `content`='Pay with Stripe' WHERE `model`='pjField' AND `field`='title' AND `content`='Pay by card (Stripe)' AND `foreign_id` IN (SELECT `id` FROM `fields` WHERE `key`='listing_payment_pay_stripe');
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
