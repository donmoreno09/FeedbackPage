-- init.sql — Automatically executed by MySQL when the container starts for the first time.
-- Docker mounts this file at /docker-entrypoint-initdb.d/init.sql inside the MySQL container.
-- MySQL runs every .sql file in that directory on first boot, creating the initial database schema.

-- CREATE TABLE creates a new table in the database.
-- IF NOT EXISTS means: if the table already exists, do nothing instead of crashing.
-- This makes the script safe to run multiple times.
CREATE TABLE IF NOT EXISTS feedback (

    -- 'id' is the primary key — a unique number that identifies each row.
    -- INT: a whole number (integer).
    -- NOT NULL: this column can never be empty.
    -- AUTO_INCREMENT: MySQL automatically assigns the next number (1, 2, 3...) on each insert.
    -- PRIMARY KEY: marks this column as the unique identifier for the table.
    id    INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,

    -- 'name' stores the submitter's name.
    -- VARCHAR(100): variable-length string, maximum 100 characters.
    -- NOT NULL: the name field is required — cannot be empty in the database.
    name  VARCHAR(100) NOT NULL,

    -- 'email' stores the submitter's email address.
    -- VARCHAR(150): up to 150 characters — email addresses can be longer than names.
    -- NOT NULL: required field.
    email VARCHAR(150) NOT NULL,

    -- 'body' stores the actual feedback message.
    -- TEXT: a larger string type suitable for paragraphs of text (up to 65,535 characters).
    -- VARCHAR would be too limiting for free-text feedback messages.
    -- NOT NULL: required field.
    body  TEXT         NOT NULL,

    -- 'date' stores when the feedback was submitted.
    -- TIMESTAMP: stores date and time (e.g. "2026-02-25 14:30:00").
    -- NOT NULL: always recorded.
    -- DEFAULT CURRENT_TIMESTAMP: MySQL automatically fills this with the current date/time
    -- when a new row is inserted — no application code needs to set it.
    date  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP

); -- End of CREATE TABLE statement
