INSERT INTO users (id, name, email, password, role, created_at, updated_at) VALUES
(1, 'Alya Pratama', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin', NOW(), NOW()),
(2, 'Bima Santoso', 'bima@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'manager', NOW(), NOW()),
(3, 'Citra Lestari', 'citra@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member', NOW(), NOW()),
(4, 'Dimas Nugroho', 'dimas@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member', NOW(), NOW()),
(5, 'Eka Maharani', 'eka@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member', NOW(), NOW());

INSERT INTO tasks (id, title, description, status, priority, assigned_user_id, created_by, due_date, created_at, updated_at) VALUES
(1, 'Prepare onboarding checklist', 'Collect first-week materials for new hires.', 'todo', 'high', 3, 1, '2026-06-03', NOW(), NOW()),
(2, 'Review invoice export', 'Validate CSV columns and finance totals.', 'in_progress', 'medium', 2, 1, '2026-06-05', NOW(), NOW()),
(3, 'Update dashboard empty state', 'Make filters clearer when no rows match.', 'review', 'low', 4, 2, '2026-06-07', NOW(), NOW()),
(4, 'Audit upload validation', 'Confirm MIME, size, and extension checks.', 'todo', 'urgent', 5, 2, '2026-06-01', NOW(), NOW()),
(5, 'Write sprint notes', 'Summarize decisions from planning.', 'done', 'low', 3, 1, '2026-05-28', NOW(), NOW()),
(6, 'Create thumbnail worker', 'Move image thumbnails to queue processing.', 'in_progress', 'high', 4, 1, '2026-06-04', NOW(), NOW()),
(7, 'Add task search', 'Search by title and description.', 'todo', 'medium', 5, 2, '2026-06-08', NOW(), NOW()),
(8, 'Prepare release checklist', 'Include backup and smoke test steps.', 'todo', 'high', 2, 1, '2026-06-10', NOW(), NOW()),
(9, 'Clean archived uploads', 'Draft retention policy for deleted files.', 'review', 'medium', 3, 2, '2026-06-11', NOW(), NOW()),
(10, 'Improve mobile filters', 'Keep filters usable on small screens.', 'todo', 'medium', 4, 1, '2026-06-12', NOW(), NOW()),
(11, 'Document queue commands', 'Add worker examples and job types.', 'done', 'low', 5, 1, '2026-05-30', NOW(), NOW()),
(12, 'Implement report export', 'Generate task CSV from current filters.', 'todo', 'high', 2, 1, '2026-06-14', NOW(), NOW()),
(13, 'Add comment stream', 'Push new comments through realtime events.', 'in_progress', 'medium', 3, 2, '2026-06-15', NOW(), NOW()),
(14, 'Video preview spike', 'Check MP4 and WebM browser preview.', 'todo', 'low', 4, 1, '2026-06-18', NOW(), NOW()),
(15, 'Optimize task list query', 'Review indexes and pagination plan.', 'review', 'urgent', 5, 2, '2026-06-02', NOW(), NOW());

INSERT INTO task_comments (task_id, user_id, comment, created_at) VALUES
(1, 2, 'Please include account setup and first login checks.', NOW()),
(1, 3, 'I added the HR documents to the shared folder.', NOW()),
(2, 1, 'Finance wants the due date column included.', NOW()),
(3, 4, 'The empty state copy is ready for review.', NOW()),
(4, 5, 'I will test large files after MIME checks are merged.', NOW()),
(6, 4, 'Thumbnail generation should run after virus scanning.', NOW()),
(8, 2, 'Backup verification is the most important release step.', NOW()),
(9, 3, 'Retention policy draft is in progress.', NOW()),
(13, 1, 'Realtime comments can reuse the task event stream.', NOW()),
(15, 5, 'The combined status and priority index should help here.', NOW());
