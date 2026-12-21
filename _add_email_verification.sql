ALTER TABLE users
    ADD COLUMN email_verified TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN email_verification_code_hash VARCHAR(255) DEFAULT NULL,
    ADD COLUMN email_verification_expires_at DATETIME DEFAULT NULL,
    ADD COLUMN email_verification_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN email_verification_sent_at DATETIME DEFAULT NULL;
