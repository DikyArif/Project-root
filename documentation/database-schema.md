# Database Schema

## users

Stores application users with role-based metadata. Passwords are bcrypt hashes.

## tasks

Stores task records with status, priority, assignee, creator, and due date. Indexed by status, priority, assignee, and due date.

## task_attachments

Stores upload metadata. Files are stored outside the public web root and served through authenticated download endpoints. Includes version and scan status.

## task_comments

Stores task discussion entries.

## queued_jobs

Stores background jobs for email notifications, bulk updates, upload processing, and exports.

## task_events

Stores realtime events consumed by Server-Sent Events.

