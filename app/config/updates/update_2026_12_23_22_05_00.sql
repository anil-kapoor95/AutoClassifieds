-- Payment info text should not mention the old "Buy now" button name
UPDATE `multi_lang` SET `content`=REPLACE(`content`, '''Buy now'' button', 'payment button') WHERE `model`='pjField' AND `field`='title' AND `content` LIKE '%''Buy now'' button%' AND `foreign_id` IN (SELECT `id` FROM `fields` WHERE `key`='infoListingExtendBody');
UPDATE `options` SET `value`=MD5(CONCAT(RAND(), NOW())) WHERE `key`='o_fields_index';
