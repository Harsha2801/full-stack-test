# Answers to Technical Questions

## 1. How long did you spend on the coding test? What would you add to your solution if you had more time?

I spent approximately 10-12 hours on this coding test, including database design, CRUD functionality, frontend implementation, responsive layouts, and testing.

Given more time, I would further improve the solution by:

* Implementing a more structured MVC architecture.
* Adding server-side validation and sanitization for all inputs.
* Creating a reusable admin layout and components.
* Implementing AJAX-based CRUD operations for a smoother user experience.
* Adding unit tests and integration tests.
* Optimizing database queries and reducing duplicate queries.
* Enhancing accessibility (ARIA attributes, keyboard navigation, screen reader support).
* Adding drag-and-drop slide ordering in the admin panel.
* Improving image management with thumbnail generation and validation.

The current implementation focuses on meeting all functional requirements while maintaining clean, readable, and maintainable code.

---

## 2. How would you track down a performance issue in production? Have you ever had to do this?

When investigating a production performance issue, I typically follow a systematic approach:

1. Identify the bottleneck by gathering metrics such as response times, CPU usage, memory usage, and database query performance.
2. Review application logs and error logs to detect unusual behavior.
3. Analyze slow database queries using query logs and execution plans.
4. Use browser developer tools and network monitoring to identify frontend issues.
5. Profile the application to locate expensive operations or inefficient code paths.
6. Verify caching strategies and check for unnecessary API or database calls.
7. Reproduce the issue in a staging environment whenever possible.
8. Apply optimizations, retest, and monitor results after deployment.

In my previous projects, I have worked on optimizing slow-loading pages by reducing unnecessary database queries, improving image handling, and optimizing frontend assets. These changes significantly improved page load times and overall user experience.

---

## 3. Please describe yourself using JSON.

```json
{
  "name": "Harshada",
  "role": "Full Stack Developer",
  "experience_years": 1.5,
  "skills": [
    "PHP",
    "MySQL",
    "JavaScript",
    "jQuery",
    "Bootstrap",
    "HTML5",
    "CSS3",
    "WordPress"
  ],
  "strengths": [
    "Problem Solving",
    "Attention to Detail",
    "Quick Learning",
    "Debugging",
    "Responsive Design"
  ],
  "interests": [
    "Web Development",
    "UI/UX",
    "Performance Optimization",
    "Learning New Technologies"
  ],
  "career_goal": "To build scalable, user-friendly web applications and continuously grow as a full stack developer."
}
```
