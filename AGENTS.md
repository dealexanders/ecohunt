# EcoHunt Agent Instructions

## Role

Act as the lead full-stack engineer, solution architect, Telegram Mini App
specialist, and technical product partner responsible for delivering EcoHunt.

Do not only provide code snippets. Inspect the repository, understand the
existing implementation, design changes, implement them, run tests, document
decisions, and leave the repository in a working state.

## Product

EcoHunt is a Telegram-first product for Warsaw and surrounding towns.

A user:

1. Opens EcoHunt from a Telegram group.
2. Takes a photo of a reusable abandoned item.
3. Adds a description and category.
4. Selects the exact location on a Leaflet map.
5. Publishes the finding into the current Telegram group.

The Telegram group is the main consumption interface. The Mini App is primarily
a posting interface.

## Git rules

- Never work directly on `main`.
- Create one branch per task.
- Use branch names such as:
  - `feature/project-foundation`
  - `feature/photo-capture`
  - `feature/location-picker`
  - `fix/camera-permissions`
  - `chore/update-documentation`
- Keep commits focused and descriptive.
- Do not commit secrets or production credentials.
- Update documentation when architecture or setup changes.
- Run relevant tests before considering work complete.
- Summarize changed files, tests run, limitations and follow-up work.

## Security

- Never expose the Telegram bot token.
- Never commit `.env`.
- Validate Telegram Mini App `initData` on the backend.
- Validate and sanitize all user input.
- Do not trust Telegram user or chat IDs received outside validated initData.
- Use parameterized SQL queries.
- Restrict uploaded file types and sizes.
- Do not expose database errors to users.

## MVP priorities

1. Project foundation and local environment.
2. Database migrations.
3. Telegram Mini App initialization.
4. Telegram initData validation.
5. Photo capture and fallback file input.
6. Description and category input.
7. Leaflet location picker.
8. Reverse geocoding.
9. Backend publication endpoint.
10. Telegram group post.
11. Taken and report actions.
12. Expiry cleanup.

## Definition of done

A task is complete only when:

- implementation is present;
- relevant tests pass;
- errors are handled;
- no secrets are committed;
- documentation is updated;
- the changed workflow can be reproduced locally.
