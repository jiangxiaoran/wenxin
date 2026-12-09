-- 测站/本机可选：全站 Media 上传图片上限 20MB（config_value 单位为 KB → 20480 = 20MB）
UPDATE `shop_base_config` SET `config_value` = '20480' WHERE `config_key` = 'image_max_filesize' AND `config_type` = 'upload';