# UniGuide Database Design (Version 1)

## Project Goal

UniGuide is a mentorship platform that connects university students with experienced mentors for academic guidance, career development, and personal growth.

The system is designed to reduce student confusion, improve career preparedness, encourage meaningful mentorship relationships, and help reduce university dropout rates.

---

## User Roles

- Student
- Mentor
- Administrator

---

## Core Database Tables

### Authentication

- users

### Student Information

- student_profiles

### Mentor Information

- mentor_profiles

### Mentorship

- mentor_requests
- mentorships
- appointments

### Communication

- conversations
- messages

### Learning Resources

- resources

### Community

- forums
- forum_posts

### System

- notifications

---

## Database Design Principles

- Authentication data is stored only in the `users` table.
- Student and mentor-specific information is separated into profile tables.
- Relationships are maintained using foreign keys.
- Data duplication is minimized.
- The design supports future enhancements such as AI mentor recommendations and career roadmap generation.
