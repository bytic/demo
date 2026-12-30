-- Second database, for the tests
CREATE DATABASE IF NOT EXISTS bytic_demo_test CHARACTER SET utf8mb4;
GRANT ALL ON bytic_demo_test.* TO 'demo'@'%';
