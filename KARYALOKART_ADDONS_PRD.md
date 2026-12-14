# KARYALOKART ADDONS FOR ELEMENTOR

## Product Requirements Document (PRD) --- v1.0

**Product name:** Karyalokart Addons for Elementor\
**Plugin slug:** `karyalokart-addons`\
**PHP namespace:** `Karyalokart\Addons`\
**Text domain:** `karyalokart-addons`\
**Author / brand:** Karyalokart\
**Document status:** Development source of truth\
**Initial release target:** MVP 1.0.0\
**Primary environment:** WordPress + Elementor Free\
**Development environment:** Windows + VS Code + Codex

------------------------------------------------------------------------

# 0. INSTRUCTIONS FOR THE AI CODING AGENT

This document is the product source of truth. Read it completely before
making changes.

## 0.1 Mandatory first actions

Before writing plugin code:

1.  Inspect the current project folder and available tools.
2.  Read this entire PRD.
3.  Install and activate **Antislop** in this project using Section 1.
4.  Start a new Codex session after Antislop installation.
5.  Confirm that Antislop is loaded. Ask the agent to identify the
    Antislop rules and skills available to it.
6.  Create `DESIGN.md` from Section 7 of this PRD before implementing
    any user-facing interface. Antislop is a filter, not a visual style
    guide; the design direction in this PRD must be translated into a
    usable `DESIGN.md`.
7.  Preserve any Antislop pointer block written to `AGENTS.md`. Never
    delete, rewrite, or move the block between `<!-- antislop:start -->`
    and `<!-- antislop:end -->`.
8.  Propose the implementation plan and test strategy before coding. Do
    not generate the entire plugin in one unreviewed pass.

If Antislop cannot be installed or loaded, stop before implementing UI.
Explain the issue and provide the exact recovery steps. Do not claim
Antislop checks passed when they were not run.

## 0.2 Agent working rules

-   Follow this PRD unless the user explicitly approves a change.
-   Do not invent features, controls, integrations, sample data,
    ratings, testimonials, or performance claims.
-   Do not create placeholder buttons or controls that appear functional
    but do nothing.
-   Do not mark work complete without evidence from tests or direct
    verification.
-   Do not silently add dependencies, frameworks, remote services,
    telemetry, or external assets.
-   Explain material architecture decisions before making irreversible
    changes.
-   Keep changes focused. Avoid unrelated refactors.
-   Prefer small, testable implementation steps.
-   When a requirement is ambiguous, identify the ambiguity and ask one
    focused question rather than guessing.
-   Report what changed, what was tested, what passed, what failed, and
    what remains.
-   Use Antislop's relevant skills and complete its Delivery Gate for
    applicable work.
-   Keep the code readable and maintainable; do not add comments that
    merely narrate obvious code.
-   Never weaken security, accessibility, or compatibility to make a
    demo look finished.

## 0.3 Definition of an honest completion report

Every milestone report must include:

-   Implemented scope.
-   Files added or changed.
-   Commands/tests actually run.
-   PASS/FAIL result for each relevant check.
-   Known limitations.
-   Remaining work.
-   Antislop Delivery Gate result, when applicable.

A test that was not run must be labelled **NOT RUN**, not PASS.

------------------------------------------------------------------------

# 1. ANTISLOP INSTALLATION --- REQUIRED FOR THE AI AGENT

Antislop is an AI-agent rulebook and skills collection. It is not a PHP
dependency and must not be bundled into the WordPress plugin ZIP. Its
purpose is to guide the coding agent while developing the product.

Official repository:\
https://github.com/miqdadbadjuber/anti-slop

Official installer package: `antislop-ai`

**Do not use `npx antislop`**. That is not the installer for this
repository.

## 1.1 Windows + VS Code + Codex setup

Open the VS Code integrated terminal using **Terminal → New Terminal**.

Move into the project folder. Replace the example path if the project is
stored elsewhere:

``` powershell
cd "D:\PROJECT\karyalokart-addons"
```

Check that Node.js and npm are available:

``` powershell
node -v
npm -v
```

If either command is unavailable, install the current Node.js LTS
release from:

https://nodejs.org/

Then reopen the VS Code terminal.

Run the recommended Antislop installer:

``` powershell
npx antislop-ai
```

Answer the installer prompts as follows:

1.  **Extra skills:** keep the core Antislop skill and select the
    additional skills relevant to this project.
2.  **Install location:** choose **This project** so the rules are
    attached to this repository.
3.  **Agent:** select **Codex**. If it is not preselected, select it
    manually.
4.  **Install confirmation:** confirm installation.

Recommended extra skills for this project:

-   `antislop-ui` --- widget layout, visual quality, components, motion,
    and UI decisions.
-   `antislop-human` --- accessibility, contrast, keyboard behavior,
    focus, and interaction states.
-   `antislop-layoutmobile` --- responsive layout, breakpoints,
    overflow, grids, and touch targets.
-   `antislop-code` --- code quality and removal of unnecessary
    AI-shaped comments.
-   `antislop-copywriting` --- widget labels, interface text,
    documentation, and copy quality.

The core `antislop` skill is included by the installer. Add
`antislop-pixel` only if a later task requires measuring or reproducing
a supplied visual reference.

Set Antislop to guide work while it is being built:

``` powershell
npx antislop-ai --mode during
```

This avoids relying only on a final audit. Antislop should guide
relevant work as it happens.

Close and reopen the Codex session after installation. Skills are loaded
when a new agent session starts.

## 1.2 Verify installation

Ask Codex:

> Confirm that Antislop is installed for this project. Identify the core
> skill, the additional skills available, the project pointer location,
> and the Delivery Gate requirements. Do not modify any files yet.

The agent must inspect the actual installed files and pointer. It must
not guess based on this PRD.

If Antislop is not detected:

1.  Confirm the terminal is inside the project root.
2.  Run `npx antislop-ai` again and choose **This project** and
    **Codex**.
3.  Check the installer's output for the skills directory and pointer
    file.
4.  Restart Codex.
5.  Verify again.

To update a project installation later:

``` powershell
npx antislop-ai --update
```

Official instructions and agent-specific installation details:

https://github.com/miqdadbadjuber/anti-slop\
https://github.com/miqdadbadjuber/anti-slop/blob/main/GUIDE.md

## 1.3 Antislop is not a substitute for product direction

Antislop filters generic output; it does not choose the product's visual
identity. The agent must use Section 7 of this PRD to create `DESIGN.md`
before building or approving UI.

Do not copy Antislop files into the distributable WordPress plugin. They
belong to the development environment only.

------------------------------------------------------------------------

# 2. PRODUCT VISION

Karyalokart Addons for Elementor is a modular collection of practical
Elementor widgets for real business websites.

It combines a focused set of universal website components with deeper
travel and tourism components. It should be useful across different
WordPress projects, not tied to one website or one theme.

The product must prioritize:

1.  Practical usefulness over widget quantity.
2.  Distinctive, intentional design over generic templates.
3.  Low frontend overhead.
4.  Clear and functional Elementor controls.
5.  Accessibility and responsive behavior.
6.  Compatibility with Elementor Free.
7.  Maintainable architecture that can grow without rewriting the core.

**Product principle: Build fewer widgets with better execution.**

## 2.1 Product positioning

A lightweight, design-conscious Elementor addon for developers,
freelancers, agencies, and small businesses.

## 2.2 Target users

-   WordPress developers and freelancers.
-   Small digital agencies.
-   Travel and tour operators.
-   Hotels and hospitality businesses.
-   Local service businesses.
-   Small and medium businesses that use Elementor.

## 2.3 Main use cases

-   Build a tour and destination catalogue.
-   Present a multi-day travel itinerary.
-   Display destination photography.
-   Compare service or tour packages.
-   Add a clear WhatsApp enquiry action.
-   Reuse the same widgets across multiple WordPress websites.

------------------------------------------------------------------------

# 3. PRODUCT SCOPE AND RELEASE STRATEGY

## 3.1 MVP 1.0 widgets

The first release contains six widgets:

### Travel & Tourism

1.  Tour Card
2.  Tour Grid
3.  Tour Itinerary
4.  Destination Gallery

### Business & Marketing

5.  Pricing Table
6.  WhatsApp CTA

Each widget must be usable independently and have meaningful Elementor
Content, Style, and Advanced controls where appropriate.

## 3.2 Future widget candidates --- not part of MVP

These are candidates for later releases, not permission to implement
them now:

-   Advanced Tabs.
-   Advanced Accordion.
-   Image Comparison.
-   Content Timeline.
-   Testimonial.
-   Logo Carousel.
-   Counter.
-   Before/After Gallery.
-   WooCommerce product widgets.
-   Dynamic content/query widgets.
-   Additional travel booking components.

The agent must not implement future widgets unless the user explicitly
approves a later milestone.

## 3.3 Explicit non-goals for MVP

The MVP is not:

-   A page builder or Elementor replacement.
-   A booking engine.
-   A payment gateway.
-   A tour inventory or reservation management system.
-   A WooCommerce replacement.
-   A CRM or customer database.
-   A theme.
-   A cloud service.
-   A plugin that requires Elementor Pro for its core widgets.

Do not add a custom post type, booking database, payment workflow,
external API, or account system to MVP.

------------------------------------------------------------------------

# 4. FUNCTIONAL REQUIREMENTS

## 4.1 Core plugin

The core must provide:

-   Correct WordPress plugin bootstrap and metadata.
-   Unique PHP namespace and prefixed identifiers.
-   Activation and deactivation safety.
-   Elementor dependency detection.
-   Clear admin notice when Elementor is missing or inactive.
-   PHP and WordPress compatibility checks.
-   Elementor widget category named **Karyalokart**.
-   Modular widget registration.
-   Widget Manager with individual enable/disable controls.
-   Settings persistence using WordPress APIs.
-   Translation-ready strings using the plugin text domain.
-   Centralized asset registration.
-   Version constant and changelog.
-   No external telemetry or tracking.

The plugin must fail gracefully if Elementor is unavailable. It must not
cause a fatal error on WordPress activation.

## 4.2 Widget Manager

Admin location:

**WordPress Dashboard → Karyalokart Addons**

The Widget Manager must:

-   Show all MVP widgets grouped by category.
-   Show each widget's name and short purpose.
-   Allow an administrator to enable or disable each widget.
-   Save preferences safely.
-   Default to a documented, predictable state.
-   Avoid registering disabled widgets with Elementor.
-   Avoid enqueueing disabled widget assets.
-   Show a useful empty or dependency state if Elementor is unavailable.

Only users with the appropriate administrative capability may change
settings. Use nonce verification and sanitization.

## 4.3 Tour Card

Purpose: present one tour or travel product with clear, scannable
information.

Content controls:

-   Tour image.
-   Image alternative text where applicable.
-   Tour title.
-   Destination or location.
-   Duration.
-   Short description.
-   Starting price.
-   Currency symbol or label.
-   Optional original price.
-   Optional small contextual label.
-   CTA label.
-   CTA URL.
-   Optional external-link behavior.

Style controls:

-   Image dimensions and aspect ratio.
-   Content alignment.
-   Title and description typography.
-   Price typography.
-   Text and background colors.
-   Spacing.
-   Border and radius.
-   Optional shadow, disabled by default.
-   Button styling.
-   Responsive adjustments.

Requirements:

-   Do not invent ratings, review counts, availability, or discount
    claims.
-   Do not display empty fields as awkward blank rows.
-   Do not hardcode one brand color.
-   Do not force a pill-shaped button or card.
-   The widget must inherit the website's visual system when custom
    styles are not set.

## 4.4 Tour Grid

Purpose: arrange multiple tour items into a responsive catalogue.

MVP data source:

-   Manually configured Elementor repeater items.
-   Each item contains the fields required by Tour Card.
-   The user controls item order in the editor.

Controls:

-   Repeater items.
-   Desktop, tablet, and mobile column settings.
-   Gap and alignment.
-   Image ratio.
-   Card layout variant.
-   Optional equal-height behavior, only if implemented correctly.
-   CTA and typography styling where relevant.

Requirements:

-   Do not create a database or custom post type for MVP.
-   Do not claim dynamic query support.
-   Ensure the grid reflows without horizontal overflow.
-   Keep markup and styling scoped to this widget.
-   Do not load a carousel library for a static grid.

## 4.5 Tour Itinerary

Purpose: communicate the sequence of a multi-day trip.

Each repeater item represents one day and may contain:

-   Day label or number.
-   Day title.
-   Location.
-   Description.
-   Optional image.
-   Optional time or activity summary.

Presentation options:

-   Vertical timeline.
-   Stacked day sections.
-   Accessible accordion, if implemented and tested.

Requirements:

-   The user controls the order of days.
-   No invented itinerary content.
-   Accordion controls must work with keyboard and assistive technology.
-   Expanded/collapsed state must be communicated accessibly.
-   Do not add nested repeaters unless the implementation is proven
    stable in the supported Elementor version.
-   If nested activities are deferred, document the limitation clearly.

## 4.6 Destination Gallery

Purpose: make destination photography the primary content.

Controls:

-   Image repeater or supported WordPress media selection.
-   Captions, when supplied.
-   Alt text.
-   Column settings.
-   Gap.
-   Image aspect ratio.
-   Object-fit behavior.
-   Optional lightbox.

Requirements:

-   Do not add sample photos or stock imagery automatically.
-   Do not rely on an external image service.
-   A lightbox, if included, must support keyboard operation, focus
    management, Escape to close, and an accessible name.
-   If a complete accessible lightbox cannot be delivered in MVP,
    provide normal image links and defer the lightbox rather than
    shipping a broken interaction.

## 4.7 Pricing Table

Purpose: compare packages, services, or plans.

Controls:

-   Plan name.
-   Price.
-   Currency.
-   Billing period or price qualifier.
-   Short description.
-   Repeater feature list.
-   CTA label and URL.
-   Optional highlighted plan, selected by the editor.
-   Optional contextual note.

Requirements:

-   No payment processing.
-   No subscription management.
-   No fake scarcity or countdown.
-   Do not label a plan "Most Popular" unless the editor explicitly
    enters that label.
-   Use clear semantic structure and comparison hierarchy.
-   Highlighting must not depend on color alone.

## 4.8 WhatsApp CTA

Purpose: provide a direct WhatsApp enquiry action.

Controls:

-   Phone number with country code.
-   Pre-filled message.
-   Button label.
-   Optional icon.
-   Alignment.
-   Link opening behavior.
-   Visual styling.

Requirements:

-   Normalize and validate the phone number before creating the link.
-   Encode the message safely for a URL.
-   Generate a valid `https://wa.me/` URL.
-   Do not send messages automatically.
-   Do not collect or transmit visitor data.
-   Do not display a fake online status or unread count.
-   Provide a meaningful accessible label.

------------------------------------------------------------------------

# 5. ELEMENTOR EDITOR EXPERIENCE

Each widget must:

-   Appear under the Karyalokart category.
-   Have a clear widget name and useful description.
-   Use Elementor's supported widget and control APIs.
-   Separate Content, Style, and Advanced controls appropriately.
-   Show a useful editor preview.
-   Render correctly on the frontend.
-   Respect Elementor responsive controls where relevant.
-   Respect Global Colors and Global Fonts.
-   Avoid controls that do not affect the rendered output.

Do not build a custom editor or duplicate Elementor's existing
functionality.

Do not require Elementor Pro for the six MVP widgets.

------------------------------------------------------------------------

# 6. TECHNICAL ARCHITECTURE

## 6.1 Technology

-   PHP for the WordPress plugin.
-   WordPress Plugin API.
-   Elementor Widget API.
-   CSS for widget presentation.
-   Vanilla JavaScript only when interaction requires it.
-   Git for source control.

Do not add React, Vue, Tailwind, Bootstrap, jQuery plugins, or another
frontend framework to the MVP unless a documented technical requirement
justifies it.

## 6.2 Architecture principles

-   Namespaced PHP classes.
-   Modular widget registration.
-   One widget class per widget.
-   Shared helpers only for genuinely shared behavior.
-   Centralized asset registration.
-   Scoped CSS selectors.
-   Small, purposeful JavaScript modules.
-   Sanitization on input.
-   Escaping on output.
-   Translation-ready strings.
-   No unnecessary global state.
-   No runtime dependency on external CDNs.

Use official WordPress and Elementor APIs. Verify API details against
current official documentation during implementation rather than relying
on memory.

## 6.3 Suggested project structure

The agent may refine this structure if it explains why. Keep the
architecture understandable and avoid unnecessary abstraction.

``` text
karyalokart-addons/
├── karyalokart-addons.php
├── readme.txt
├── KARYALOKART_ADDONS_PRD.md
├── DESIGN.md
├── AGENTS.md
├── includes/
│   ├── Core/
│   │   ├── Plugin.php
│   │   ├── Compatibility.php
│   │   └── Assets.php
│   ├── Elementor/
│   │   ├── Category.php
│   │   ├── WidgetManager.php
│   │   └── Widgets/
│   │       ├── TourCard.php
│   │       ├── TourGrid.php
│   │       ├── TourItinerary.php
│   │       ├── DestinationGallery.php
│   │       ├── PricingTable.php
│   │       └── WhatsAppCTA.php
│   └── Admin/
│       └── Settings.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── languages/
└── tests/
```

The Antislop installer may create or update `AGENTS.md`. Preserve its
pointer block. The agent must not overwrite it when adding project
instructions.

## 6.4 Asset loading and performance

-   Register assets centrally.
-   Load widget CSS and JavaScript only when the corresponding widget is
    rendered or otherwise required by Elementor.
-   A static widget must not load JavaScript without a reason.
-   A page using Tour Card must not load unrelated itinerary or gallery
    scripts.
-   Do not load a carousel library for a static grid.
-   Do not import Google Fonts automatically.
-   Prefer Elementor or WordPress-provided functionality when it avoids
    duplicate dependencies.
-   Avoid large icon libraries.
-   Avoid unnecessary DOM wrappers and deeply nested markup.
-   Do not use remote requests in the frontend.
-   Keep CSS scoped to unique widget classes.
-   Do not promise a specific PageSpeed score; measure actual output.

## 6.5 Compatibility baseline

During Phase 0, inspect the current official WordPress and Elementor
requirements and the target local environment.

Then document and test the actual minimum supported versions in plugin
metadata and readme.

Do not silently claim compatibility with versions that were not tested.

The initial development target is a current supported WordPress release,
current stable Elementor Free, and a modern supported PHP runtime. The
plugin must not depend on Elementor Pro.

------------------------------------------------------------------------

# 7. DESIGN DIRECTION --- REQUIRED SOURCE FOR DESIGN.MD

This section is the visual direction for the product. Before building
UI, the agent must convert it into a concise project `DESIGN.md` and
then follow that file.

## 7.1 Design philosophy

**Contemporary Editorial --- Functional, considered, and distinctive.**

The plugin should feel like a professionally art-directed toolkit for
real business websites, not a generic AI-generated component pack.

The visual language must support different kinds of websites. It must
not impose a single brand palette or font on the site owner.

## 7.2 Visual principles

-   Strong, intentional typographic hierarchy.
-   Photography-led composition when images are meaningful.
-   Purposeful whitespace.
-   Clear information hierarchy.
-   Restrained decoration.
-   Functional interactions.
-   Distinct layout choices for different widget purposes.
-   Consistent interaction behavior without making every widget look
    identical.

## 7.3 Anti-generic rules

Avoid:

-   Gradient backgrounds used only for decoration.
-   Excessive glow, blur, and ornamental shadows.
-   Random floating shapes.
-   Repeated pill badges.
-   Making every widget a rounded card.
-   Identical card layouts for unrelated content.
-   Icons used only to fill empty space.
-   Fake statistics, fake ratings, fake testimonials, and fake urgency.
-   Generic headings such as "Everything You Need" without a real
    product reason.
-   Decorative animation that does not communicate state or aid
    interaction.
-   Placeholder controls that do nothing.
-   Excessive nested containers.
-   Unnecessary glassmorphism.
-   Defaulting every component to purple/blue gradients or the same
    AI-style palette.

These are constraints, not a replacement for visual judgment. The agent
must explain meaningful design decisions and use Antislop's relevant UI
skill.

## 7.4 Widget-specific visual direction

**Tour Card:** image-led editorial composition; destination, duration,
title, and price should be easy to scan.

**Tour Grid:** a catalogue layout with deliberate rhythm; avoid a
dashboard made of identical nested cards.

**Tour Itinerary:** communicate progression through days; the sequence
must remain readable without relying on color alone.

**Destination Gallery:** photography is the focus; avoid unnecessary
overlays and labels.

**Pricing Table:** comparison-first hierarchy; make price and inclusions
easy to scan.

**WhatsApp CTA:** a clear conversion action; do not disguise it as a
decorative floating element.

## 7.5 Theme compatibility

-   Inherit theme and Elementor global styles by default.
-   Allow explicit overrides through Elementor controls.
-   Do not force Karyalokart brand colors on every website.
-   Avoid broad CSS selectors that alter the theme or other plugins.
-   Ensure styles do not leak outside the widget.

## 7.6 Responsive design

Desktop, tablet, and mobile are intentional layouts, not merely scaled
desktop layouts.

Design and test at minimum:

-   360px mobile.
-   390px mobile.
-   768px tablet.
-   1024px laptop.
-   1440px desktop.

No horizontal overflow, clipped controls, unreadable text, or
inaccessible interactions.

------------------------------------------------------------------------

# 8. ACCESSIBILITY REQUIREMENTS

-   Use semantic HTML.
-   Provide meaningful alternative text support.
-   Maintain visible keyboard focus.
-   Support keyboard operation for interactive components.
-   Use accessible names for controls.
-   Communicate expanded/collapsed state.
-   Do not communicate status by color alone.
-   Respect reduced-motion preferences.
-   Maintain WCAG AA color contrast for plugin-controlled text and
    controls.
-   Use practical touch target sizes.
-   Avoid keyboard traps.
-   Manage focus correctly if a modal/lightbox is implemented.

Accessibility must be tested, not merely asserted.

------------------------------------------------------------------------

# 9. SECURITY REQUIREMENTS

-   Sanitize all user-provided settings and widget controls where
    appropriate.
-   Escape output at render time.
-   Validate URLs and external link behavior.
-   Validate WhatsApp phone numbers.
-   Use capability checks for admin settings.
-   Use nonces for settings changes.
-   Use WordPress Settings API or another documented WordPress-safe
    method.
-   Avoid direct file access where applicable.
-   Do not use `eval()`.
-   Do not expose secrets or credentials.
-   Do not create public endpoints without a documented need.
-   Do not collect visitor data.
-   Do not transmit analytics or telemetry without explicit consent.
-   Do not trust editor input merely because it comes from Elementor.

------------------------------------------------------------------------

# 10. TESTING AND QUALITY ASSURANCE

## 10.1 Required test scenarios

### Installation and lifecycle

-   Plugin activates successfully.
-   Plugin deactivates safely.
-   Plugin can be installed from a ZIP.
-   Missing Elementor produces a clear admin notice, not a fatal error.
-   Elementor being deactivated after plugin activation does not break
    WordPress.
-   Settings remain valid after deactivation/reactivation.

### Widget behavior

-   All six widgets appear in the Karyalokart category.
-   Each widget renders in the Elementor editor.
-   Each widget renders on the frontend.
-   Content controls change the output.
-   Style controls change the output.
-   Empty optional fields are handled cleanly.
-   Invalid URLs are rejected or safely handled.
-   Widget Manager enable/disable works.
-   Disabled widgets are not registered.

### Responsive and accessibility

-   Test all required viewport widths.
-   No horizontal overflow.
-   Keyboard navigation works.
-   Focus states are visible.
-   Accordion and lightbox interactions, if present, are accessible.
-   Reduced-motion behavior is respected.
-   Contrast is checked.

### Security and code quality

-   PHP syntax checks pass.
-   No PHP warnings/notices in normal tested flows.
-   No JavaScript console errors in tested flows.
-   Input sanitization and output escaping are reviewed.
-   Admin permissions and nonce checks are verified.
-   No unintended external network calls.
-   No duplicated or unnecessary frontend dependencies.

### Performance

-   Assets are not globally loaded without need.
-   Unused widget scripts are not loaded.
-   Static widgets do not load unnecessary JavaScript.
-   No unnecessary frontend framework is bundled.
-   Compare the page with and without the widget where practical.

## 10.2 Required quality report

For every release candidate, provide a table:

  Check                    Result                  Evidence / Notes
  ------------------------ ----------------------- --------------------
  PHP syntax               PASS / FAIL / NOT RUN   Command and output
  Plugin activation        PASS / FAIL / NOT RUN   Tested environment
  Elementor dependency     PASS / FAIL / NOT RUN   Tested behavior
  Widget rendering         PASS / FAIL / NOT RUN   Widget names
  Responsive               PASS / FAIL / NOT RUN   Viewport sizes
  Accessibility            PASS / FAIL / NOT RUN   Checks performed
  Security review          PASS / FAIL / NOT RUN   Findings
  Asset loading            PASS / FAIL / NOT RUN   Evidence
  Antislop Delivery Gate   PASS / FAIL / NOT RUN   Actual report

Never fill a PASS result without evidence.

------------------------------------------------------------------------

# 11. DEVELOPMENT ROADMAP

## Phase 0 --- Project foundation

Deliverables:

-   Inspect development environment.
-   Initialize Git repository.
-   Install Antislop locally for Codex.
-   Verify Antislop is loaded.
-   Create `DESIGN.md` from Section 7.
-   Confirm WordPress, PHP, and Elementor versions.
-   Confirm plugin slug, namespace, and text domain.
-   Produce a concise implementation plan.

Exit criteria: project instructions and environment are verified; no
widget implementation has started.

## Phase 1 --- Core engine

Implement:

-   Main plugin bootstrap.
-   Namespaced class loading.
-   Compatibility checks.
-   Elementor dependency handling.
-   Plugin lifecycle.
-   Karyalokart Elementor category.
-   Widget registration system.
-   Widget Manager.
-   Central asset manager.
-   Basic admin settings interface.

Exit criteria: plugin installs and activates safely; category and widget
manager work; no MVP widget is falsely represented as complete.

## Phase 2 --- Travel widgets

Implement in this order:

1.  Tour Card.
2.  Tour Grid.
3.  Tour Itinerary.
4.  Destination Gallery.

Each widget must pass editor, frontend, responsive, accessibility, and
Antislop checks before the next widget is considered complete.

## Phase 3 --- Business widgets

Implement:

5.  Pricing Table.
6.  WhatsApp CTA.

Apply the same quality requirements.

## Phase 4 --- Quality and compatibility

-   Run full functional tests.
-   Run security review.
-   Test accessibility.
-   Test responsive behavior.
-   Test asset loading.
-   Test with Hello Elementor.
-   Test with at least one additional compatible theme.
-   Fix confirmed defects.
-   Complete Antislop Delivery Gate.

## Phase 5 --- Packaging and distribution

Prepare:

-   Installable plugin ZIP.
-   Plugin readme.
-   Changelog.
-   Installation guide.
-   Widget documentation.
-   Version metadata.
-   WordPress.org submission-ready package.
-   Separate update infrastructure only if private distribution requires
    it.

The plugin must be usable through manual ZIP installation without
waiting for WordPress.org approval. WordPress.org publication is a
separate review and distribution track.

------------------------------------------------------------------------

# 12. RELEASE AND DISTRIBUTION RULES

## 12.1 Manual ZIP

The build process must create a clean installable ZIP containing only
runtime plugin files.

Exclude:

-   `.git`
-   Antislop skill folders
-   local WordPress files
-   caches
-   test artifacts not required at runtime
-   local credentials
-   development-only dependencies
-   temporary screenshots
-   private environment files

The ZIP must have one top-level plugin directory:

`karyalokart-addons/`

## 12.2 Versioning

Use semantic versioning:

-   Patch: bug fixes.
-   Minor: backward-compatible features.
-   Major: breaking changes.

Maintain a changelog for every release.

## 12.3 Distribution tracks

Track A --- Manual distribution:

-   Build ZIP.
-   Install through WordPress Plugins → Add Plugin → Upload Plugin.
-   Test on staging websites.
-   Distribute from Karyalokart-controlled channels if desired.

Track B --- WordPress.org:

-   Review current WordPress.org plugin guidelines.
-   Prepare source and readme.
-   Submit for review.
-   Address reviewer feedback.
-   Publish only after approval.

Do not claim WordPress.org approval before it is granted.

If a private update service is added later, design it as a separate,
documented component. Do not add an update server to MVP.

------------------------------------------------------------------------

# 13. MVP ACCEPTANCE CRITERIA

MVP 1.0 is accepted only when all conditions below are satisfied:

1.  The plugin installs and activates without fatal errors in the
    documented environment.
2.  Elementor Free is sufficient for all six MVP widgets.
3.  The Karyalokart widget category appears in Elementor.
4.  Widget Manager can enable and disable widgets.
5.  All six widgets work in editor and frontend.
6.  Content and Style controls have real effects.
7.  Assets are loaded only when required.
8.  The plugin does not impose global fonts or colors.
9.  Responsive behavior is verified at required widths.
10. Security and accessibility checks are documented.
11. Manual ZIP installation is tested.
12. Antislop Delivery Gate is completed with a real report.
13. Known limitations are documented.
14. No unapproved future-scope features have been added.

A visually attractive screenshot alone is not proof of completion.

------------------------------------------------------------------------

# 14. OFFICIAL TECHNICAL REFERENCES

Use current official documentation and verify API behavior during
implementation.

**Antislop** - Repository: https://github.com/miqdadbadjuber/anti-slop -
Installation guide:
https://github.com/miqdadbadjuber/anti-slop/blob/main/GUIDE.md -
Official README: https://github.com/miqdadbadjuber/anti-slop

**Elementor** - Addon development:
https://developers.elementor.com/docs/addons/ - Widget API:
https://developers.elementor.com/docs/widgets/ - Best practices:
https://developers.elementor.com/docs/getting-started/best-practices/

**WordPress** - Plugin Handbook:
https://developer.wordpress.org/plugins/ - Plugin security:
https://developer.wordpress.org/plugins/security/ - Coding standards:
https://developer.wordpress.org/coding-standards/wordpress-coding-standards/

Do not treat third-party tutorials as more authoritative than current
official API documentation.

------------------------------------------------------------------------

# 15. FIRST TASK FOR CODEX

After Antislop is installed and verified, begin with this task. Do not
skip ahead to all six widgets.

``` text
We are building Karyalokart Addons for Elementor.

Read KARYALOKART_ADDONS_PRD.md completely.
Read the installed Antislop rules and relevant skills.
Preserve the Antislop pointer block in AGENTS.md.

Before coding:
1. Inspect the current folder and environment.
2. Confirm Antislop is loaded for this project.
3. Confirm WordPress, PHP, and Elementor versions.
4. Create DESIGN.md using Section 7 of the PRD.
5. Present a short implementation plan and test plan.

Then implement Phase 1 only:
- Main plugin bootstrap.
- Namespaced class loading.
- Compatibility checks.
- Elementor dependency detection.
- Safe plugin lifecycle.
- Karyalokart Elementor category.
- Modular widget registration foundation.
- Widget Manager.
- Central asset registration.

Do not implement the six MVP widgets yet.
Do not add unapproved features or dependencies.
Do not overwrite the Antislop pointer in AGENTS.md.

Run the available syntax, activation, compatibility, and security checks.
Complete the relevant Antislop Delivery Gate.

Report:
- Files created or changed.
- Architecture decisions.
- Commands and tests actually run.
- PASS / FAIL / NOT RUN results.
- Remaining issues.

Do not claim success without evidence.
```

**End of PRD --- v1.0**
