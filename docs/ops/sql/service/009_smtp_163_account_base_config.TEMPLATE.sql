-- 生产/测站手工执行：163 SMTP → account_base_config（将占位符替换为真实值，勿提交含密码文件）
-- 执行后：后台「邮件设置」点测试，或 Base_ConfigModel::incDataVersionIni + Redis base 缓存刷新

SET NAMES utf8mb4;

-- 发信账号
SET @addr = 'wxjk668@163.com';
SET @pass = '<163授权码>';
SET @fromname = '文心科技';

INSERT INTO account_base_config (config_key, config_value, config_type) VALUES
('email_host', 'smtp.163.com', 'email'),
('email_port', '465', 'email'),
('email_addr', @addr, 'email'),
('email_id', @fromname, 'email'),
('email_pass', @pass, 'email'),
('email_secure', 'ssl', 'email'),
('email_debug', '0', 'email')
ON DUPLICATE KEY UPDATE config_value = VALUES(config_value), config_type = VALUES(config_type);

SELECT config_key,
       CASE WHEN config_key = 'email_pass' THEN '***' ELSE LEFT(config_value, 60) END AS v
FROM account_base_config
WHERE config_key LIKE 'email_%'
ORDER BY config_key;