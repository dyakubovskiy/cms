-- Migration: 001_initial_schema
-- Description: Initial database schema with UUID v7 support
-- Created: 2026-01-02

-- Enable UUID extension (для генерации UUID если потребуется в БД)
CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- Таблица для отслеживания миграций
CREATE TABLE IF NOT EXISTS migrations (
                                          id SERIAL PRIMARY KEY,
                                          migration VARCHAR(255) UNIQUE NOT NULL,
    executed_at TIMESTAMP NOT NULL DEFAULT NOW()
    );

-- Функция для генерации UUID v7 (time-ordered)
-- UUID v7 = timestamp + random, сортируется по времени создания
CREATE OR REPLACE FUNCTION uuid_generate_v7()
RETURNS UUID AS $$
DECLARE
unix_ts_ms BIGINT;
    uuid_bytes BYTEA;
BEGIN
    -- Получаем timestamp в миллисекундах
    unix_ts_ms := FLOOR(EXTRACT(EPOCH FROM clock_timestamp()) * 1000);

    -- Генерируем UUID v7
    uuid_bytes :=
        SUBSTRING(int8send(unix_ts_ms) FROM 3 FOR 6) || -- 48 bits timestamp
        gen_random_bytes(10); -- 80 bits random

    -- Устанавливаем version (0111) и variant (10)
    uuid_bytes := SET_BYTE(uuid_bytes, 6, (GET_BYTE(uuid_bytes, 6) & 15) | 112);
    uuid_bytes := SET_BYTE(uuid_bytes, 8, (GET_BYTE(uuid_bytes, 8) & 63) | 128);

RETURN ENCODE(uuid_bytes, 'hex')::UUID;
END;
$$ LANGUAGE plpgsql VOLATILE;

-- Тестируем функцию
SELECT uuid_generate_v7() as test_uuid_v7;

-- Записываем выполнение миграции
INSERT INTO migrations (migration) VALUES ('001_initial_schema');