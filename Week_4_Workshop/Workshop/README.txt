LearnHub Workshop

Files
index.php - Week 2 homepage with database-backed courses
courses.php - searchable, filterable course list with pagination
add.php, edit.php, delete.php - course management
resources.php - learning resources from the database
config.php and connect.php - database settings and connection
db-test.php - connection test
database/ - Week 3 SQL export and queries

Setup
1. Enter your college-provided database settings in config.php.
2. Make sure your Week 3 tables already exist in your project database.
3. From this folder run: php -S localhost:8000
4. Open http://localhost:8000/db-test.php and then http://localhost:8000/
5. Test course creation, editing and deletion with a disposable test course.
6. Open courses.php to test search, level filters and page links.

The project currently uses image URLs in the course form. Image file upload from Part 2 is still outstanding.
The SQL export is for reference or restoring to an empty database. Importing it into an existing database can replace tables. The live database connection has not been tested here.
