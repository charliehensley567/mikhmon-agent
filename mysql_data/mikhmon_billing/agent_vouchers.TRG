TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER after_agent_voucher_insert\nAFTER INSERT ON agent_vouchers\nFOR EACH ROW\nBEGIN\n    \n    DECLARE v_commission_enabled BOOLEAN;\n    DECLARE v_commission_percent DECIMAL(5,2);\n    \n    SELECT CAST(setting_value AS UNSIGNED) INTO v_commission_enabled\n    FROM agent_settings WHERE setting_key = \'commission_enabled\';\n    \n    IF v_commission_enabled THEN\n        SELECT commission_percent INTO v_commission_percent\n        FROM agents WHERE id = NEW.agent_id;\n        \n        IF v_commission_percent > 0 AND NEW.sell_price IS NOT NULL THEN\n            INSERT INTO agent_commissions (\n                agent_id, voucher_id, commission_amount,\n                commission_percent, voucher_price\n            ) VALUES (\n                NEW.agent_id, NEW.id, (NEW.sell_price * v_commission_percent / 100),\n                v_commission_percent, NEW.sell_price\n            );\n        END IF;\n    END IF;\nEND'
sql_modes=1411383296
definers='root@localhost'
client_cs_names='utf8'
connection_cl_names='utf8_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1763479920354443
