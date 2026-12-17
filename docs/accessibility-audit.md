# WaterDefender accessibility audit

## Scope and conclusion

Target [WCAG 2.2 Level A](https://www.w3.org/TR/WCAG22/). Verification date 17 December 2026. No application-wide conformance claim is made. Pass entries describe the reviewed scope. Manual Verification Required means evidence is insufficient for a whole-application result.

## Method and coverage

Playwright drove Chromium at 1440 × 900 and 390 × 844 as guest, user, support and administrator. Isolated sessions used temporary local accounts and a synthetic monthly subscription to reach populated views. Axe-core 4.14.1 used the wcag2a, wcag21a and wcag22a tags. Browser checks also used the Chromium accessibility tree, keyboard and pointer input, and focus inspection. Source review covered Blade, Livewire, JavaScript and SCSS. Accessibility-tree names do not establish screen-reader announcements.

The local Herd site had a stale Vite hot-file. The harness substituted freshly built manifest assets in HTML responses without changing the hot-file. Normal browsing requires a working Vite server or removal of the stale file. The local Reverb connection was refused during inspection, so live chat delivery was not verified.

### Pages and states

| Role | Reviewed routes and states |
| --- | --- |
| Guest | Home, About, FAQ, privacy, donation terms, login, registration, forgot/reset password, donate and result. Signed activation checked separately. |
| User | Dashboard, profile and edit, donations and detail, monthly guidance, donation flow, change/pause/stop dialogs and automatic updates. |
| Support | User routes, inbox, search and supporter overview, new-conversation dialog and keyboard exit. |
| Administrator | User routes, dashboard, activity, directory, support inbox and search, create and edit dialogs, action popover and chart data table. |
| Shared | Skip link, mobile navigation, support launcher and dialog, form errors, responsive layouts, impact guide and active playground. |

POST/JSON endpoints are not standalone pages. Receipt PDFs, email clients, all permission/error variants, all pagination and filters, and real-time delivery were not fully verified. A fabricated reset token only tests the form. A result route without a checkout session returns 404.

### Behavioural evidence

* Tab then Enter reached the main landmark at both widths. Mobile navigation exposed expanded state, cycled through role-specific links and returned focus to its opener on Escape.
* Support chat exposed a named Support dialog and named controls. Escape returned focus to Open support chat for each role. Monthly change and administrator edit dialogs exposed names and returned focus to their triggers. Native dialog Tab traversal included browser/body focus between cycles.
* FAQ disclosures opened with Enter and closed with Space. Donation validation focused the first invalid field and exposed required/invalid states and alert nodes. Business selection revealed the company field and billing expansion exposed aria-expanded.
* The homepage impact scene initially collapsed to zero width. Its grid item now fills the available width. Keyboard start focused the scene at both widths. Page Down populated the status region with a selected object's name. Arrow keys were exercised, Tab reached Close playground and Enter restored focus to the start button. Source maps arrows to movement. A synthetic pointer-cancel event released an active drag without a throw.
* A guest completed an iDEAL €10 test payment through Stripe's test authorization page and returned to the local result page showing Paid. Stripe reported test mode. This establishes one successful redirect path. Authenticated external payment, failure/retry, monthly collection, webhook delivery and receipts remain unverified.

## Changes

* Removed prohibited ARIA on footer and pagination placeholders, replaced the custom dropdown with a native select, added skip links and mobile focus handling, corrected nested landmarks and associated donation errors with fields.
* Added required first and last names to registration and activation with server validation. Removed the timed sign-in redirect and stopped continuous decorative footer motion.
* Corrected three editorial image alternatives and duplicate required markers.
* Added a Pause automatic updates toggle to the monthly donations table. A browser check observed no Livewire requests for 33 seconds while paused, and the poll attribute returned when resumed.
* Added keyboard selection and movement to the impact scene, with instructions and a selection status. Fixed its collapsed homepage width.
* Corrected outdated FAQ wording about monthly changes and donation history.

## Level A success criteria

| Criterion | Status | Evidence and limitations |
| --- | --- | --- |
| 1.1.1 Non-text Content | Manual Verification Required | Reviewed editorial photographs against alternative text and corrected three descriptions. Decorative SVGs use hidden semantics and chart data has a table. Third-party graphics and all alternatives still need review. |
| 1.2.1 Audio-only and Video-only (Prerecorded) | Not Applicable | No prerecorded audio-only or video-only content found in project views. |
| 1.2.2 Captions (Prerecorded) | Not Applicable | No prerecorded synchronized media found. |
| 1.2.3 Audio Description or Media Alternative (Prerecorded) | Not Applicable | No prerecorded synchronized media found. |
| 1.3.1 Info and Relationships | Manual Verification Required | Chromium exposed landmarks, headings, dialog names and required fields. Source uses fieldsets and table header scopes. Complex relationships need assistive-technology review. |
| 1.3.2 Meaningful Sequence | Manual Verification Required | Sampled heading order, Tab traces and donation step focus. Responsive charts and inbox need linear reading review. |
| 1.3.3 Sensory Characteristics | Pass | Reviewed application instructions identify fields and actions by text. Scene instructions now name keys as well as dragging. External payment content remains unassessed. |
| 1.4.1 Use of Color | Manual Verification Required | Required controls, error messages and subscription statuses have text cues. Chart legend and table provide text equivalents. Visual series differentiation without color remains unverified. |
| 1.4.2 Audio Control | Not Applicable | No automatically playing audio found in application source or tested pages. |
| 2.1.1 Keyboard | Manual Verification Required | Tested skip links, menus, FAQ, dialogs, forms and scene keys. External payment and all role-specific actions were not completed by keyboard alone. |
| 2.1.2 No Keyboard Trap | Pass | Tab and Escape exited sampled mobile menus, support chat and donation/admin dialogs. Scene Tab reached Close playground and Enter restored focus to the start button. |
| 2.1.4 Character Key Shortcuts | Not Applicable | Source review found no global single-character shortcuts. Scene controls use named navigation keys. |
| 2.2.1 Timing Adjustable | Manual Verification Required | Removed automatic sign-in redirect. Activation links expire after 30 minutes and session lifetime defaults to 120 minutes. Warning, extension, recovery and essential-security exceptions remain unverified. |
| 2.2.2 Pause, Stop, Hide | Pass | Removed continuous footer motion. The user-started scene has a close control. Monthly donation polling now has a pause/resume control, tested over 33 seconds. |
| 2.3.1 Three Flashes or Below Threshold | Manual Verification Required | Reviewed CSS keyframes and scene rendering. No deliberate strobe identified. No frame-by-frame luminance or red-flash threshold analysis performed. |
| 2.4.1 Bypass Blocks | Pass | Tab and Enter activated the skip link and moved focus to main-content at both viewport sizes. |
| 2.4.2 Page Titled | Pass | Recorded titles on sampled routes. Layouts provide page titles and forgot/reset password titles were corrected. The invalid result route returned a 404 with Not Found title. |
| 2.4.3 Focus Order | Manual Verification Required | Tested mobile menu cycles, modal return, donation step and error focus. Full Livewire navigation and every dynamic state remain unverified. |
| 2.4.4 Link Purpose (In Context) | Pass | Reviewed link names and surrounding headings on Home, About, FAQ and role navigation. Repeated editorial links lead to About. |
| 2.5.1 Pointer Gestures | Pass | Native controls use single-pointer activation. Scene selection and movement have keyboard equivalents and guide buttons expose information without dragging. |
| 2.5.2 Pointer Cancellation | Pass | Standard buttons activate on click. A synthetic pointer-cancel event released an active scene drag without applying throw velocity. |
| 2.5.3 Label in Name | Pass | Compared visible button text and accessibility-tree names in navigation, donation and dialogs. Mobile menu glyphs are hidden and names describe the action. Mobile axe reported an incomplete check. |
| 2.5.4 Motion Actuation | Not Applicable | No device-motion or orientation input handlers found in application source. |
| 3.1.1 Language of Page | Pass | Both layouts set the document language from the app locale. Sampled pages exposed lang=en. |
| 3.2.1 On Focus | Pass | Tab traces stayed on the current page. Impact guide focus changes the displayed fact without navigation or focus movement. |
| 3.2.2 On Input | Pass | Donor type, address disclosure and filters update related controls in place. Source redirects occur in explicit action handlers. |
| 3.2.6 Consistent Help | Pass | Shared layouts place the support launcher consistently and the footer links to FAQ. Checked launcher access and Escape for all four roles at both widths. |
| 3.3.1 Error Identification | Manual Verification Required | Invalid donation details exposed field names, invalid/required states and alerts, with focus on the first invalid field. Server and third-party announcements remain unverified. |
| 3.3.2 Labels or Instructions | Pass | Reviewed native labels, fieldsets, required markers and validation rules for registration and donation details. Both personal names are required. Popup duplicate markers were corrected. |
| 3.3.7 Redundant Entry | Manual Verification Required | Authenticated identity is prefilled and the billing form offers address reuse. Guest iDEAL succeeded without retyping the name in the app. Retry and activation paths need end-to-end verification. |
| 4.1.2 Name, Role, Value | Manual Verification Required | CDP exposed named dialogs, expanded navigation, required/invalid textboxes and pressed toggle state. External frames and dynamic announcements require assistive-technology checks. |

## Developer-conducted usability test

One participant completed a separate human usability test. Results and feedback were supplied by the developer. This is not an automated result or proof of WCAG conformance.

| Task | Result |
| --- | --- |
| Make a donation in Stripe test mode | Successful |
| Create an account and log in | Successful |
| Find a previous donation | Successful |
| Change or cancel a monthly donation | Successful |
| Find a way to contact support | Successful |
| Understand what WaterDefender does | Successful with discoverability concerns |

The participant reported that the purpose could have been clearer initially. After finding and reading the FAQ, the purpose became considerably clearer.

### Content recommendations

The homepage headline describes cleaner waterways and its primary action is Donate now. The mission explanation appears farther down. The About hero similarly leads with a broad statement, while the FAQ answers “What is WaterDefender?” directly in its final group.

* Put a short, plain-language description of the existing mission and supporter role near the homepage and About headings.
* Link to the FAQ near the mission introduction and move the existing “What is WaterDefender?” question toward the top of the FAQ.
* Retain the fictional educational project notice. Avoid adding unsupported claims about operations or outcomes.

These recommendations reflect one participant and do not establish a Level A violation.

## Test results

| Check | Before | After |
| --- | --- | --- |
| Earlier main axe run | 88 scans, 82 with violations, 328 affected nodes | 88 scans, 0 with violations |
| Follow-up browser scan | Prior audit had incomplete ARIA checks | 88 scans, 0 reported violations, 45 incomplete checks |
| Focused axe checks | No baseline | 4 scans of scene and paused donations, 0 violations |
| Application tests | 459 passed, 1,989 assertions | 460 passed, 1,993 assertions |
| Browser timing check | Polling every 30 seconds in source | No requests in 33 seconds while paused, polling attribute restored on resume |

The 45 incomplete follow-up scans were mobile label-content-name-mismatch checks. A targeted home scan identified the navigation button as the target. Its glyph is hidden from the accessibility tree and its name describes the open/close action. Incomplete results are not automated passes. Route responses included 70 HTTP 200 and 2 HTTP 404.

## Remaining verification

1. Test NVDA with Firefox/Chrome and VoiceOver with Safari, including mobile. Check error announcements, chat updates, focus return, charts and reading order.
2. Complete authenticated and failed/retried Stripe test payments, monthly management and receipt delivery. Check third-party frames and receipt PDF accessibility separately.
3. Review session and checkout expiry with recoverable drafts and any essential timing exceptions. Assess visual flash thresholds and chart series without color.
4. Check all authorization errors, dynamic navigation, pagination and filter combinations, plus production asset loading and error pages.
