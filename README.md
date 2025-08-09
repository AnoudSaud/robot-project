# PHP server (XAMPP)

1. Copy everything in this `server_php` folder into: `C:\xampp\htdocs\robot\`
2. Open phpMyAdmin at `http://localhost/phpmyadmin`
3. Import `schema.sql` (or run its SQL) to create DB `robot_db` and table `poses`.
4. Test:
   - `http://localhost/robot/get_run_pose.php` → JSON
   - `http://localhost/robot/update_status.php?id=1` → OK
