-- Thelia MCP API Keys
CREATE TABLE IF NOT EXISTS `thelia_mcp_api_key` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `key_hash` VARCHAR(255) NOT NULL,
    `key_prefix` VARCHAR(20) NOT NULL,
    `permissions` TEXT NOT NULL,
    `rate_limit` INT DEFAULT 100,
    `is_active` TINYINT(1) DEFAULT 1,
    `last_used_at` DATETIME DEFAULT NULL,
    `created_at` DATETIME DEFAULT NULL,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_mcp_api_key_prefix` (`key_prefix`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thelia MCP Logs
CREATE TABLE IF NOT EXISTS `thelia_mcp_log` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `api_key_id` INT DEFAULT NULL,
    `transport` VARCHAR(20) NOT NULL,
    `method` VARCHAR(50) NOT NULL,
    `tool_name` VARCHAR(100) DEFAULT NULL,
    `parameters` TEXT DEFAULT NULL,
    `result_status` VARCHAR(20) NOT NULL,
    `result_message` TEXT DEFAULT NULL,
    `execution_time_ms` INT DEFAULT NULL,
    `created_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_mcp_log_created` (`created_at`),
    INDEX `idx_mcp_log_tool` (`tool_name`),
    FOREIGN KEY (`api_key_id`) REFERENCES `thelia_mcp_api_key`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
