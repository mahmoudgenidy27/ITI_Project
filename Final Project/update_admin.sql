UPDATE users SET password='$2y$10$8UvwMbAogty4908ChJ73XOTU4h7/kKDEm8.fkS3EjbF/cUuGOdGnG
' WHERE LOWER(email)=LOWER('admin@example.com') AND role='admin';
