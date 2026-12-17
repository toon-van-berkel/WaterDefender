# Content generation

Use [context.md](context.md) or an archived [context version](versions/) with any relevant [reference files](references/). See [ai.md](../ai.md) for AI chats and usage guidelines.

## Prompts

| Prompt                                                | Purpose                                                        |
| ----------------------------------------------------- | -------------------------------------------------------------- |
| [News article](prompts/news-article.md)               | Announcements, updates and reports on organisational events.   |
| [Project](prompts/project.md)                         | Previous, ongoing and planned environmental projects.          |
| [Partnership](prompts/partnership.md)                 | Fictional collaborations and partner profiles.                 |
| [Campaign](prompts/campaign.md)                       | Fundraising, awareness and participation initiatives.          |
| [Educational article](prompts/educational-article.md) | Environmental issues, research concepts and practical actions. |
| [Impact update](prompts/impact-update.md)             | Environmental results and organisational progress.             |

## Usage

1. Select the latest context or an archived version from `versions/`. Include relevant files from `references/`, such as `names.md`.
2. Open a prompt and replace the bracketed placeholders. Leave optional fields blank if they are not relevant.
3. Paste the completed prompt into an AI chat and supply the selected context and reference files. Do not mix incompatible versions.
4. Review the generated content for accuracy, consistency and tone. Share newly accepted fictional details with the team.
5. Save the generated output in `/docs/ai/` as `[content-type]-[YYYY-MM-DD].md`.
6. Document the AI usage in `/docs/ai.md` using the following format:

   ```md
   AI was used to generate content for [page or purpose]:

   - Link to chat: [shared conversation URL]
   - Context version: [version]
   - Generated output: [relative path to the output file]
   ```


Always follow the writing guidelines defined in
[tone-of-voice.md](tone-of-voice.md) when generating
or rewriting WaterDefender content.

## Context versions

- `context.md` is the current context.
- `versions/v1.md`, `versions/v2.md`, etc. preserve previous context revisions. Keep snapshots unchanged and add a new version when the context changes.
- `references/` contains additional fictional information. Record compatibility with context versions where relevant. Supply the actual reference content used, not just filenames.

> [!WARNING]
> WaterDefender is fictional. Never introduce real people, organisations, companies, institutions, campaigns or projects. Real geographical locations are permitted.