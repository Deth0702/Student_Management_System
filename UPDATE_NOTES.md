# StudentHub update – how to apply

1. Copy ALL folders from this zip into your project root (D:\laravel\StudentManagementSystem),
   choose "Replace files" when asked. (Back up your project first.)
2. Run in the project folder:

       php artisan migrate
       php artisan db:seed
       php artisan view:clear
       php artisan route:clear
       php artisan test

3. Login accounts created by the seeder (CHANGE THE PASSWORDS!):

       admin@example.com       / ChangeMe@123   (everything)
       teacher@example.com     / ChangeMe@123   (students read-only, attendance, grades)
       accountant@example.com  / ChangeMe@123   (students read-only, payments, payment reports)

New migrations: users.role, payments.deleted_at, students.graduated_at
