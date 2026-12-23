EventRegistration (part of Student-Registration)

Setup
1. In phpMyAdmin, open the SQL tab and run database.sql (or Import it).
2. Open http://localhost/Student-Registration/ and choose Event Registration.
3. Admin login: type admin in the Student ID box, password admin

Folders
auth.php     session start, CSRF token and helper functions used by the View and Controller files
Model/       Database.php (connection), Student.php (student queries), Authentication.php (login check)
View/        event-index.php, event-admin.php, event-edit.php
Controller/  validate.php (register), loginValidation.php, logout.php, update.php, delete.php,
             check_id.php (AJAX: is this student ID registered?), search.php (AJAX: admin live search, JSON)
assets/      css, js (ajax.js = requestJSON helper, event-script.js, admin-script.js) and imgs
uploads/     uploaded student ID cards

The session and remember cookies use the path of this folder, so every registration
folder keeps its own cookies.
