-- Run this SQL in your database to add user_id and password fields to employees table
ALTER TABLE employees 
ADD COLUMN user_id VARCHAR(100) UNIQUE AFTER id,
ADD COLUMN password VARCHAR(255) AFTER email;