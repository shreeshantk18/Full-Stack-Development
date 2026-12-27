-- Week 3: Student Learning Resource Platform
-- Run in the project database after importing week3_database.sql.
-- Compare matching courses with all courses.

-- INNER JOIN: only courses with resources
SELECT c.course_title, r.resource_title
FROM courses c
INNER JOIN learning_resources r ON r.course_id = c.course_id;

-- LEFT JOIN: includes Study Skills with NULL resource_title
SELECT c.course_title, r.resource_title
FROM courses c
LEFT JOIN learning_resources r ON r.course_id = c.course_id;

-- Count resources for every course, including courses with zero
SELECT c.course_id, c.course_title, COUNT(r.resource_id) AS resource_count
FROM courses c
LEFT JOIN learning_resources r ON r.course_id = c.course_id
GROUP BY c.course_id, c.course_title;

-- CTE: rank courses that have resources
WITH resource_counts AS (
    SELECT course_id, COUNT(*) AS resource_count
    FROM learning_resources
    GROUP BY course_id
)
SELECT c.course_title, rc.resource_count
FROM resource_counts rc
INNER JOIN courses c ON c.course_id = rc.course_id
ORDER BY rc.resource_count DESC;

-- View definition, also present in the database export
-- Run only if the view does not already exist.
-- CREATE VIEW course_resource_overview AS
-- SELECT c.course_id, c.course_title, c.level, c.duration_weeks,
--        r.resource_title, rt.type_name AS resource_type
-- FROM courses c
-- LEFT JOIN learning_resources r ON c.course_id = r.course_id
-- LEFT JOIN resource_types rt ON r.resource_type_id = rt.resource_type_id;

SELECT * FROM course_resource_overview;
