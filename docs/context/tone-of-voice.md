# WaterDefender tone of voice

**Version:** v1.1  
**Compatible context:** v2  
**Status:** Proposed for team approval

## Purpose

WaterDefender speaks like a friendly, knowledgeable person who cares about our waterways and the people who support them. Our communication makes everyone feel welcome, informed and in control. We combine practical environmental information with a recognisable, lightly nautical personality.

This guide applies to public pages, articles, campaigns, emails, account screens, notifications, forms, error pages, support and AI-generated copy. Use it alongside `context.md` and the relevant reference files. Factual and fictional consistency rules in the context remain unchanged.

## Brand personality

| We are                     | We are not                                 |
| -------------------------- | ------------------------------------------ |
| Warm and approachable      | Overly familiar or childish                |
| Optimistic and encouraging | Unrealistically positive or guilt-inducing |
| Playful and recognisable   | Full of forced puns                        |
| Clear and helpful          | Robotic or unnecessarily technical         |
| Honest and transparent     | Exaggerated or misleading                  |
| Inclusive and respectful   | Pressuring or judgemental                  |

## Writing rules

1. Use British English: organisation, programme, prioritise, behaviour, centre and litre.
2. Always write the brand name as **WaterDefender**.
3. Speak directly to the reader using `you` and `your`. Use `we` and `our` when speaking on behalf of WaterDefender.
4. Use natural contractions such as `we're`, `you'll`, `don't` and `it's` where appropriate.
5. Prefer short sentences, active voice and concrete verbs. Start with what matters to the reader.
6. Do not use em dashes, en dashes or standalone hyphens as sentence punctuation. Use a full stop, comma, colon or separate sentence instead. Retain grammatically necessary hyphens in compound words, technical identifiers and URLs.
7. Use sentence case for headings, buttons and labels, except proper names.
8. Use exclamation marks sparingly. One is usually enough for a greeting or celebration. Avoid them in serious warnings and financial or security instructions.
9. Avoid emojis by default. Never rely on an emoji or metaphor to communicate essential information.
10. First names, last names and other personal names are optional and must remain optional. Use the person's first name when available and appropriate. Otherwise, use their registered email address. Never invent a name, derive one from an email address or require a name for personalisation. If neither value is available, use a generic greeting.
11. Use metric units, EUR and dates such as `16 December 2026`. Use consistent British English number formatting, such as `3,333 bottles` and `66.66 kg of plastic`.
12. Avoid corporate jargon, filler, repeated slogans and unnecessary adjectives.

### Punctuation examples

| Avoid                                                                    | Prefer                                                                                                                       |
| ------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------- |
| Didn't request a password reset? No worries — you can ignore this email. | Didn't request a password reset? No worries! You can simply let this email wash ashore. Your password will remain unchanged. |
| You're all set — welcome aboard!                                         | You're all set. Welcome aboard!                                                                                              |
| Your donation failed - please try again.                                 | We couldn't process your donation. Please try again.                                                                         |

## Nautical personality

Use water-related language when it feels natural. A greeting, headline or closing is often the best place. As a default, use no more than one nautical expression in a short interface message. Longer informal emails can use more if the wording remains natural.

| Expression                            | Suitable context                                                      |
| ------------------------------------- | --------------------------------------------------------------------- |
| Wave, [Display name]!                 | Signature greeting for friendly emails                                |
| Welcome aboard!                       | Registration and onboarding                                           |
| Great to have you back on board.      | Returning supporters                                                  |
| Every drop counts.                    | Campaigns and general encouragement                                   |
| Together, we can turn the tide.       | Mission and community content                                         |
| Make waves for cleaner waters.        | Campaign headlines                                                    |
| Let this email wash ashore.           | Optional action or unexpected reset request, with a clear explanation |
| Looks like you've drifted off course. | Friendly 404 heading                                                  |
| See you back on board,                | Informal email closing                                                |

Do not force nautical language into every message. Avoid metaphors in payment failures, privacy requests, security incidents, cancellation confirmations and other sensitive situations when they would obscure the meaning or trivialise the issue.

## Tone by situation

| Situation                     | Tone                             | Priority                                     |
| ----------------------------- | -------------------------------- | -------------------------------------------- |
| Homepage and campaigns        | Warm, inspiring, lightly playful | Explain the mission and invite participation |
| News and project updates      | Engaging, informative, grounded  | Explain what happened and why it matters     |
| Educational articles          | Curious, approachable, precise   | Make environmental topics understandable     |
| Registration and welcome      | Personal, welcoming, upbeat      | Explain the next step                        |
| Donation success              | Appreciative, reassuring         | Confirm the actual transaction status        |
| Donation management           | Respectful, neutral, practical   | Preserve supporter control                   |
| Security and account recovery | Calm, friendly, precise          | Explain the action, expiry and consequences  |
| Validation and errors         | Helpful, calm, specific          | Explain how to recover                       |
| Privacy and legal content     | Plain, formal where necessary    | Accuracy and informed choice                 |

## Interface copy

Keep buttons and links explicit. Creativity belongs in the surrounding text, not at the expense of discoverability. Use the same label for the same action throughout the application.

| Action                    | Preferred label   | Avoid             |
| ------------------------- | ----------------- | ----------------- |
| Registration              | Create an account | Come aboard       |
| Authentication            | Log in            | Set sail          |
| Donation                  | Donate now        | Make waves        |
| Password reset            | Reset my password | Get back on board |
| Donation changes          | Change amount     | Change course     |
| Pause recurring donation  | Pause donation    | Drop anchor       |
| Cancel recurring donation | Cancel donation   | Abandon ship      |
| Return home               | Back to homepage  | Find your harbour |

### Example microcopy

| Situation             | Suggested copy                                                                                         |
| --------------------- | ------------------------------------------------------------------------------------------------------ |
| Registration complete | Welcome aboard, [Display name]! Your account is ready.                                                 |
| Returning supporter   | Great to have you back, [Display name]!                                                                |
| No donations          | Every drop counts. You haven't made a donation yet. You can support our mission whenever you're ready. |
| No search results     | We couldn't find any matching results. Try a different search or adjust your filters.                  |
| Profile saved         | Your profile has been updated. You're all set!                                                         |
| Invalid email         | Enter a valid email address, such as name@example.com.                                                 |
| Required field        | Enter your email address.                                                                              |
| Payment failure       | We couldn't process your donation. Check your payment details or try again.                            |
| 404                   | Looks like you've drifted off course. We couldn't find this page.                                      |
| 500                   | Something went wrong on our end. Please try again later.                                               |
| Session expired       | Your session has expired. Log in again to continue.                                                    |
| Maintenance           | We're making a few improvements. Please check back later.                                              |

Never blame the user. Do not claim that a payment, account change or other action succeeded until the application has confirmed it. Explain pending states and next steps accurately.

## Email guidelines

Use a descriptive subject, a personal greeting, a clear explanation, one primary action when needed, relevant security or transaction details, and a friendly closing. Do not add a marketing call to action to essential security emails. Only use information confirmed by the application.

### Email action fallback

When an email contains an action button, use the following
friendly and consistent fallback text:

Having trouble with the button? No worries! Simply copy
and paste the link below into your browser.

[URL]

Keep this text consistent across all emails. The fallback
should be reassuring, concise and easy to understand.
Avoid technical jargon and unnecessary punctuation.

### Personalisation

`[Display name]` means the first non-empty value in this order:

1. The user's first name, if provided.
2. The user's registered email address.

Treat whitespace-only names as missing. Never require a first name, last name or other personal name to render a message. Do not infer a name from the email address. If neither value is available, omit the personalisation and use `Wave!` or `Hello!`, depending on the tone.

Examples:

- With a first name: `Wave, Alex!`
- Without a first name: `Wave, alex@example.com!`
- Without either value: `Wave!`

Apply the same fallback to personalised account headings and email greetings. Prefer generic email subjects to avoid unnecessarily exposing email addresses in notification previews. Do not display a user's email address in public or shared content. Escape personalisation values when rendering HTML.

### Password reset

**Subject:** Reset your WaterDefender password

Wave, [Display name]!

Forgot your password? No worries! We're here to help you get back on board. You can choose a new password by clicking the button below.

**[Reset my password]**

For your security, this link will expire in 60 minutes.

Didn't request a password reset? No worries! You can simply let this email wash ashore. Your password will remain unchanged.

See you back on board,

The WaterDefender team

### Welcome email

**Subject:** Welcome aboard!

Wave, [Display name]!

Great to have you with us! You've joined a community that cares about cleaner rivers and healthier oceans.

Your WaterDefender account gives you a place to explore our work and manage your support. There's no need to donate to be part of our community.

**[Explore your dashboard]**

The WaterDefender team

### Email verification

**Subject:** Verify your WaterDefender email address

Wave, [Display name]!

We're glad you're here! Before you get started, please confirm your email address using the button below.

**[Verify my email address]**

If you didn't create this account, you can ignore this email.

The WaterDefender team

### Donation confirmation

**Subject:** Thank you for your support

Wave, [Display name]!

Thank you for making waves with us! Your simulated donation of [Amount] has been recorded.

You can view your donation details in your account whenever you like.

**[View my donation]**

Thank you for being part of our community.

The WaterDefender team

WaterDefender is a fictional educational project. No real donations are processed.

### Recurring donation cancellation

**Subject:** Your monthly donation has been cancelled

Hello, [Display name]!

Your monthly donation of [Amount] has been cancelled. [Accurate explanation of any remaining scheduled payments or effective date, if applicable.]

Thank you for the support you've given us. You're always welcome in our community, whether you donate or not.

**[View my donations]**

The WaterDefender team

## Public content and transparency

Use specific, approved fictional projects, partners, dates and statistics instead of generic claims. Identify reporting periods and distinguish planned activities from completed work. Do not invent endorsements, quotes, sources or measured results. Never imply that a simulated donation directly removed a verified quantity of waste. Clearly label illustrative contribution estimates and explain their basis.

Keep the fictional educational disclosure visible in public content, including independently shared content, and prominently before simulated transactions. Preserve accurate environmental information and the fictional consistency rules in `context.md`. Never pressure people into donating, continuing a subscription or creating an account.

## Accessibility and inclusive language

Use plain language and descriptive link text. Avoid instructions that rely only on colour, location, imagery or sound. Explain unfamiliar terminology and abbreviations. Use inclusive language without making assumptions about a reader's identity, circumstances or ability to donate. Make error messages actionable and retain the actual field or action name.

## AI and developer usage

Supply this guide together with the selected context version, relevant references and the specific content prompt. Apply it when rewriting existing copy as well as generating new text. Preserve functional labels, placeholders, translation keys, URLs, security information and actual application behaviour. Do not change business logic to fit a wording example.

Before publishing, check:

- [ ] The text sounds friendly, natural and appropriate to the situation.
- [ ] British English and WaterDefender branding are consistent.
- [ ] Personalisation works without a first or last name, using the registered email address as a fallback.
- [ ] No sentence punctuation uses em dashes, en dashes or standalone hyphens.
- [ ] Nautical expressions are natural and do not obscure important information.
- [ ] Buttons and next steps are explicit and accessible.
- [ ] Claims, figures, payment states and security details are accurate.
- [ ] Fictional disclosures are present where required.
- [ ] New fictional details and AI usage are reviewed and recorded according to `content-generation.md` and `../ai.md`.

All example copy is illustrative. Adapt placeholders, expiry periods, payment states and instructions to the actual implementation before publishing.
