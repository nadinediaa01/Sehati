# Sehati Project Context File

## 1. Project Identity

**Project Name:** Sehati  
**Project Type:** Web Application  
**Main Stack:** Laravel + Vue.js  
**Primary Goal:** Transform health awareness from traditional advice into an interactive, engaging, community-based digital experience.

Sehati is a health awareness platform that provides educational content, daily and weekly challenges, quizzes, rewards, health guidance, community participation, alerts, and access to nearby health centers. The application should support both online and offline usage where possible.

This file defines the engineering rules, architectural constraints, coding standards, and product context that Codex or any AI coding assistant must follow when generating, editing, or reviewing code for this project.

---

## 2. Product Vision

Sehati must help users build healthier habits through:

- Interactive health education
- Daily and weekly challenges
- Quizzes and learning journeys
- Rewards and motivational systems
- Health alerts and emergency notifications
- Community engagement activities
- Access to nearby health centers
- A dedicated children’s learning section
- Offline-friendly access to important materials

The system must always stay focused on public health awareness, hygiene education, community support, and safe guidance. It must not become a generic social media app, entertainment-only platform, or unrelated e-commerce system.

---

## 3. Main Educational Stations

The first version of Sehati must support these educational stations:

1. Personal Hygiene
2. Menstrual Hygiene Management (MHM)

The architecture must allow adding more stations later without rewriting the core system.

Future stations may include:

- Safe Water Chain
- Waterborne Diseases
- Waste Management and Sanitation Facilities
- Vector-Borne Diseases
- Handling Decomposed Bodies
- Surrounding Environment

---

## 4. Core Features Per Station

Each educational station may include:

1. Educational materials
   - Text content
   - Brochures
   - Images
   - Videos
   - Audio clips

2. Daily and weekly challenges

3. Interactive learning journeys

4. Quick quizzes

5. Rewards and motivation systems

6. Health Consultant Corner

7. Interactive maps for nearby health centers

8. Community engagement activities
   - Example: environmental clean-up photo challenges

Codex must preserve this structure when creating models, routes, components, database tables, APIs, and UI flows.

---

## 5. Dedicated Children’s Section

The platform must include a separate children’s section with:

- Educational cartoon stories and adventures
- Interactive games
- Handwashing step arrangement game
- Handwashing timer
- Simplified hygiene education
- Epidemic prevention content for children and mothers

Children’s content must be simple, visual, safe, and age-appropriate.

Codex must not mix children’s content with adult educational flows unless explicitly requested.

---

## 6. Additional Platform Sections

Sehati must include separate modules for:

### 6.1 Health Alerts

Purpose:

- Send emergency and health notifications to users.
- Allow displaced people and community members to submit urgent alerts or reports through the application.

Required behavior:

- Alerts must have status tracking.
- User-submitted alerts must be reviewed or moderated before being treated as official.
- Emergency alerts must be clearly separated from normal daily messages.

Suggested statuses:

- pending
- reviewed
- approved
- rejected
- resolved

### 6.2 Daily Media Messages

Purpose:

- Publish daily health awareness messages and updates.

Content may include:

- Short text messages
- Images
- Videos
- Audio clips
- Links to educational materials

### 6.3 Complaints and Suggestions Box

Purpose:

- Allow users to submit feedback, complaints, and recommendations.

Required behavior:

- Each submission must have a status.
- Admin users must be able to review and respond.
- Sensitive personal information must be handled carefully.

Suggested statuses:

- new
- in_review
- responded
- closed

---

## 7. Required User Roles

The system should support role-based access.

Suggested roles:

1. Guest
   - Can browse public educational content if enabled.

2. User
   - Can participate in challenges.
   - Can complete quizzes.
   - Can submit alerts.
   - Can send complaints and suggestions.
   - Can view rewards and learning progress.

3. Health Consultant
   - Can answer health guidance questions.
   - Can review assigned consultation requests.
   - Cannot change core system settings unless also an admin.

4. Content Manager
   - Can create and edit educational content.
   - Can manage daily media messages.
   - Can manage quizzes and challenges.

5. Admin
   - Full access to users, content, alerts, complaints, stations, settings, and reports.

Codex must never hardcode permissions inside Vue components only. Backend authorization is required.

---

## 8. Technical Stack Rules

### Backend

Use:

- Laravel
- Laravel migrations
- Laravel seeders
- Laravel factories where useful
- Laravel Form Requests for validation
- Laravel Policies or Gates for authorization
- Laravel API Resources for API responses
- Eloquent relationships
- Service classes for complex business logic

Avoid:

- Fat controllers
- Raw SQL unless absolutely necessary
- Business logic directly inside routes
- Unvalidated request data
- Hardcoded role checks scattered across the codebase

### Frontend

Use:

- Vue.js
- Component-based architecture
- Reusable components
- Clear page-level views
- API service layer
- State management if needed
- Tailwind CSS if the project uses it

Avoid:

- Repeating UI blocks across pages
- Direct API calls scattered randomly in components
- Hardcoded text everywhere
- Mixing unrelated responsibilities inside one component

---

## 9. Recommended Architecture

### Laravel Backend Structure

Use this general structure when possible:

```text
app/
  Models/
  Http/
    Controllers/
    Requests/
    Resources/
  Policies/
  Services/
  Actions/
  Notifications/
  Enums/
  Support/
database/
  migrations/
  seeders/
  factories/
routes/
  api.php
  web.php
```

### Vue Frontend Structure

Use this general structure when possible:

```text
resources/js/
  components/
    common/
    layout/
    station/
    quiz/
    challenge/
    children/
    alerts/
    maps/
  pages/
  services/
  stores/
  composables/
  router/
  utils/
```

---

## 10. Database Design Rules

Every main feature must have a clean database structure.

Suggested core entities:

- users
- roles
- stations
- educational_materials
- challenges
- challenge_submissions
- quizzes
- quiz_questions
- quiz_answers
- quiz_attempts
- rewards
- user_rewards
- learning_journeys
- learning_steps
- health_consultations
- health_alerts
- daily_media_messages
- complaints
- suggestions
- health_centers
- children_stories
- children_games
- media_files

Database rules:

- Use migrations for all schema changes.
- Use foreign keys where appropriate.
- Use soft deletes for important user-generated or admin-managed content where useful.
- Add indexes for frequently queried columns.
- Use clear column names.
- Do not store large files directly in the database.
- Store file paths or media references instead.

---

## 11. API Design Rules

API routes must be clear, RESTful, and version-ready if possible.

Recommended prefix:

```text
/api/v1
```

Examples:

```text
GET    /api/v1/stations
GET    /api/v1/stations/{station}
GET    /api/v1/stations/{station}/materials
GET    /api/v1/challenges
POST   /api/v1/challenges/{challenge}/submit
GET    /api/v1/quizzes/{quiz}
POST   /api/v1/quizzes/{quiz}/attempt
GET    /api/v1/health-alerts
POST   /api/v1/health-alerts
GET    /api/v1/health-centers
POST   /api/v1/complaints
POST   /api/v1/suggestions
```

API response format should be consistent.

Recommended success response:

```json
{
  "success": true,
  "message": "Operation completed successfully.",
  "data": {}
}
```

Recommended error response:

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {}
}
```

---

## 12. Validation Rules

All user input must be validated on the backend.

Use Laravel Form Requests for:

- Creating educational content
- Updating educational content
- Submitting challenge entries
- Submitting quizzes
- Sending health alerts
- Sending complaints
- Sending suggestions
- Asking health consultation questions
- Uploading images, videos, audio, and brochures

Never trust frontend validation alone.

---

## 13. Security Rules

Codex must follow these security rules:

- Use Laravel authentication properly.
- Protect private routes with middleware.
- Use authorization policies for admin and role-based actions.
- Validate all requests.
- Sanitize user-generated content where needed.
- Prevent XSS in Vue rendering.
- Do not expose sensitive user data in API responses.
- Do not store passwords manually.
- Do not log sensitive health-related messages.
- Restrict file upload types and sizes.
- Store uploaded files in controlled storage paths.
- Avoid exposing internal IDs where public UUIDs are more appropriate.
- Admin actions must be protected.

---

## 14. Privacy and Health Guidance Rules

Sehati is a health awareness and guidance platform, not a replacement for professional medical care.

The system must:

- Avoid presenting general content as diagnosis.
- Encourage users to seek professional medical care for urgent or serious symptoms.
- Treat health consultation messages as sensitive.
- Keep consultation access limited to authorized users.
- Avoid exposing personal health information publicly.
- Provide disclaimers where health advice is shown.

Suggested disclaimer:

> This content is for health awareness and guidance only. It does not replace consultation with a qualified healthcare provider.

---

## 15. Offline-Friendly Rules

The application should support offline-friendly behavior where possible.

Codex should consider:

- Caching educational materials
- Allowing users to access previously loaded content offline
- Queuing submissions when offline where technically possible
- Syncing when the internet connection returns
- Showing clear offline/online status

Do not assume that every user has stable internet.

---

## 16. UI/UX Rules

The interface must be:

- Simple
- Friendly
- Clear
- Mobile-first
- Accessible
- Suitable for low-literacy users where possible
- Visual and interactive
- Supportive of Arabic and English if localization is enabled

UI rules:

- Use consistent buttons, cards, forms, and page layouts.
- Use icons and visual cues for children’s content.
- Avoid crowded screens.
- Keep health alerts visually distinct.
- Make emergency content easy to recognize.
- Keep forms short and clear.
- Use progress indicators for learning journeys.
- Use reward feedback after completing challenges or quizzes.

---

## 17. Localization Rules

The project should be prepared for multilingual support.

Priority languages:

- Arabic
- English

Possible future language:

- German

Rules:

- Do not hardcode user-facing text in components when localization is active.
- Keep translation files organized.
- Support RTL layout for Arabic.
- Use clear and simple Arabic wording for health content.

---

## 18. Media Handling Rules

Educational content may include:

- Images
- Videos
- Audio clips
- PDF brochures
- Documents

Rules:

- Validate file type and file size.
- Use Laravel storage.
- Do not store files directly in public folders without control.
- Generate safe URLs for media.
- Keep media metadata in the database.
- Use alt text for images where possible.
- Support low-bandwidth users by offering lightweight content options.

---

## 19. Maps and Health Centers

The application includes interactive maps showing nearby health centers.

Health center data may include:

- Name
- Type
- Address
- Latitude
- Longitude
- Phone number
- Working hours
- Available services
- Emergency availability
- Notes

Rules:

- Do not assume user location without permission.
- Provide manual location search if geolocation is unavailable.
- Show clear distance and contact information.
- Keep map logic separate from health center data logic.

---

## 20. Challenge and Reward Rules

Challenges should encourage healthy behavior.

Examples:

- Handwashing challenge
- Hygiene kit checklist
- Clean environment photo challenge
- MHM awareness quiz challenge
- Safe water storage challenge

Rules:

- Challenges must have start and end dates where needed.
- Submissions must be reviewable.
- Photo submissions should be moderated.
- Rewards must be based on clear actions.
- Prevent duplicate reward abuse where possible.

---

## 21. Quiz Rules

Quizzes must be simple and educational.

Rules:

- Each quiz belongs to a station or children’s section.
- Questions may be multiple choice, true/false, or image-based.
- Store attempts.
- Show score and feedback.
- Explain correct answers where possible.
- Avoid shaming users for wrong answers.

---

## 22. Health Consultant Corner Rules

The Health Consultant Corner allows users to ask health-related questions.

Rules:

- Mark consultations as sensitive.
- Only authorized consultants and admins may view full consultation details.
- Use statuses such as:
  - submitted
  - assigned
  - answered
  - closed
- Show a disclaimer that the answer is guidance, not a medical diagnosis.
- Urgent cases should direct users to emergency services or nearest health center.

---

## 23. Children’s Section Rules

Children’s features must be separated and safe.

Rules:

- No public comments for children unless explicitly designed and moderated.
- No private messaging for children.
- Games must be educational.
- Use friendly language.
- Avoid frightening images.
- Use cartoons and step-by-step guidance.

Suggested children’s modules:

- Stories
- Games
- Handwashing Timer
- Hygiene Adventures
- Mother and Child Tips

---

## 24. Admin Panel Rules

The admin panel should allow authorized users to manage:

- Stations
- Materials
- Challenges
- Quizzes
- Rewards
- Daily media messages
- Health alerts
- Complaints and suggestions
- Health centers
- Children’s content
- Users and roles

Rules:

- Admin routes must be protected.
- Admin actions must be logged where useful.
- Delete actions should ask for confirmation in UI.
- Important records should use soft delete where appropriate.

---

## 25. Coding Style Rules

Codex must follow these coding style rules:

- Write clean, readable, maintainable code.
- Use meaningful names for variables, classes, methods, and components.
- Keep functions small.
- Avoid duplicated code.
- Add comments only when they clarify non-obvious logic.
- Follow Laravel naming conventions.
- Follow Vue naming conventions.
- Use strict validation.
- Avoid unnecessary packages.
- Do not introduce unrelated features.
- Do not rewrite large parts of the project without need.

---

## 26. Testing Rules

Where possible, generate tests for:

- Authentication and authorization
- Station listing
- Educational materials
- Quiz attempts
- Challenge submissions
- Health alert submission
- Complaints and suggestions
- Admin-only actions
- File uploads
- API validation errors

Use Laravel feature tests for backend behavior.

---

## 27. Accessibility Rules

The project should be accessible.

Rules:

- Use readable font sizes.
- Provide labels for form inputs.
- Use alt text for important images.
- Ensure buttons are clear.
- Avoid relying only on color to communicate meaning.
- Support keyboard navigation where possible.
- Keep language simple.

---

## 28. Performance Rules

Codex must consider performance.

Rules:

- Use pagination for lists.
- Avoid loading large media files unnecessarily.
- Use eager loading to prevent N+1 query problems.
- Optimize images.
- Cache public educational content where useful.
- Lazy-load Vue components where appropriate.
- Avoid unnecessary API requests.

---

## 29. Error Handling Rules

Errors must be handled clearly.

Rules:

- Show user-friendly error messages.
- Do not expose internal server errors to users.
- Log technical errors on the backend.
- Validate forms before submission on frontend and backend.
- Show loading states.
- Show empty states.
- Show offline states.

---

## 30. AI/Codex Behavior Rules

When Codex works on this project, it must:

1. Stay within the Sehati health awareness context.
2. Ask before adding unrelated features.
3. Prefer simple, maintainable solutions.
4. Respect Laravel and Vue best practices.
5. Never remove existing functionality unless explicitly asked.
6. Never ignore validation, authorization, or privacy.
7. Keep the application scalable for more educational stations.
8. Keep children’s features separated and safe.
9. Keep health consultation data sensitive.
10. Keep user-facing content simple and accessible.
11. Generate code that fits the existing project structure.
12. Explain any major architectural decision briefly.
13. Avoid overengineering.
14. Avoid installing packages unless truly needed.
15. Keep offline-friendly usage in mind.
16. Maintain consistent API responses.
17. Maintain consistent UI components.
18. Support future multilingual expansion.

---

## 31. Forbidden Directions

Codex must not:

- Turn Sehati into a generic social network.
- Add e-commerce features unless explicitly requested.
- Add unrelated entertainment features.
- Store sensitive health information publicly.
- Allow unmoderated public health advice.
- Allow children to interact in unsafe public spaces.
- Skip backend authorization.
- Depend only on frontend validation.
- Hardcode admin access.
- Expose private user data.
- Upload unrestricted files.
- Generate code that breaks offline-friendly goals.
- Replace the core project vision.

---

## 32. Preferred Development Order

Recommended implementation order:

1. Authentication and roles
2. Station structure
3. Educational materials
4. Quizzes
5. Challenges
6. Rewards
7. Health alerts
8. Complaints and suggestions
9. Daily media messages
10. Health consultant corner
11. Health centers and maps
12. Children’s section
13. Offline-friendly caching
14. Admin dashboard improvements
15. Reports and analytics

---

## 33. Minimum MVP Scope

The MVP should include:

- User authentication
- Admin role
- Educational stations
- Personal Hygiene station
- MHM station
- Educational materials
- Simple quiz system
- Simple challenge system
- Health alerts
- Complaints and suggestions
- Basic children’s section
- Basic admin management
- Mobile-friendly UI

---

## 34. Definition of Done

A feature is considered complete only when:

- Backend validation is added.
- Authorization is applied.
- Database migration is included.
- API response is consistent.
- Vue UI handles loading, success, error, and empty states.
- User-facing text is clear.
- The feature fits the Sehati context.
- Basic tests are added where possible.
- No unrelated functionality is introduced.
- Code is readable and maintainable.

---

## 35. Default Instruction for Codex

When generating code for Sehati, always follow this instruction:

> Build this feature as part of the Sehati health awareness web application using Laravel and Vue.js. Keep the code clean, secure, scalable, mobile-first, offline-aware where possible, and aligned with the project modules: educational stations, quizzes, challenges, rewards, health alerts, health consultant corner, maps, daily media messages, complaints and suggestions, and children’s health education. Do not add unrelated features or skip backend validation and authorization.
