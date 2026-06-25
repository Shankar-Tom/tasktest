Build a single Laravel Volt single-file component for a simple task list backed by MySQL via Eloquent.
Requirements
Create a minimal but complete implementation that includes:

1. List all tasks
   * Show all tasks from the database.
   * Display whether each task is complete or incomplete.
2. Create a task
   * Include a title input and submit action.
   * Validate that `title` is required and not empty.
   * If validation fails, show the validation error and do not save the task.
3. Toggle task completion
   * Allow toggling a task between complete and incomplete.
   * Persist the change in the database.
Technical constraints

* Use Laravel Volt single-file component syntax.
* Use Eloquent with a MySQL table.
* Keep the code simple, clean, and readable.
* No need for fancy UI or styling.
* Prefer straightforward Laravel conventions.
Please provide

1. The migration for the `tasks` table.
2. The Task Eloquent model.
3. The single Volt component file containing:
   * state
   * validation
   * actions/methods
   * Blade markup in the same file
4. Any route definition needed to render it.
5. A short explanation of how it works.
Suggested schema
Use a task  table with:

* `id`
* `title` (string)
* `is_completed` (boolean, default false)
* timestamps
Output format
Return the code in separate sections:

* Migration
* Model
* Volt component
* Route
Make sure the component is fully working and uses proper Laravel/Volt patterns.

for the UI use Tailwind , create table with heading and add table , also for status update add alert

