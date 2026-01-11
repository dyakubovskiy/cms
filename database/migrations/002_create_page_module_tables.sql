-- Migration: 002_create_page_module_tables
-- Description: Page module tables with pg_ prefix and data versioning
-- Created: 2026-01-02

CREATE TABLE pg_pages (
                          id UUID PRIMARY KEY DEFAULT uuid_generate_v7(),
                          slug VARCHAR(255) UNIQUE NOT NULL,
                          title VARCHAR(500) NOT NULL,
                          status VARCHAR(20) NOT NULL,
                          data_version INTEGER NOT NULL,
                          created_at TIMESTAMP NOT NULL,
                          updated_at TIMESTAMP NOT NULL,
                          status_at TIMESTAMP NOT NULL
);

CREATE INDEX idx_pg_pages_slug ON pg_pages(slug);
CREATE INDEX idx_pg_pages_status ON pg_pages(status);
CREATE INDEX idx_pg_pages_created_at ON pg_pages(created_at DESC);

CREATE TABLE pg_block_templates (
                                    id UUID PRIMARY KEY DEFAULT uuid_generate_v7(),
                                    name VARCHAR(200) NOT NULL,
                                    description TEXT,
                                    field_definitions JSONB NOT NULL,
                                    created_at TIMESTAMP NOT NULL,
                                    updated_at TIMESTAMP NOT NULL
);

CREATE INDEX idx_pg_block_templates_created_at ON pg_block_templates(created_at DESC);

CREATE TABLE pg_blocks (
                           id UUID PRIMARY KEY DEFAULT uuid_generate_v7(),
                           page_id UUID NOT NULL REFERENCES pg_pages(id) ON DELETE CASCADE,
                           template_id UUID NOT NULL REFERENCES pg_block_templates(id) ON DELETE RESTRICT,
                           field_values JSONB NOT NULL,
                           created_at TIMESTAMP NOT NULL
);

CREATE INDEX idx_pg_blocks_page_id ON pg_blocks(page_id);
CREATE INDEX idx_pg_blocks_template_id ON pg_blocks(template_id);

INSERT INTO migrations (migration) VALUES ('002_create_page_module_tables');