# MyMEEDO Design System

This document records UI constraints for future changes to MyMEEDO.

## Product context
MyMEEDO is a citizen/client portal for the Municipal Economic Enterprise Development Office in San Jose de Buenavista, Antique. Core tasks are to browse six service request types, complete the matching form, and review saved requests and notification status.

## Visual direction
- Use a civic, editorial visual language: navy, restrained municipal blue, neutral surfaces, and a limited amber accent.
- Use Manrope for headings and Source Sans 3 for body text. Maintain a consistent type scale and readable line lengths.
- Build pages from asymmetric grids, editorial rows, and grouped content. Do not default to centered single-column sections or identical three-card feature grids.
- Use existing MEEDO and facility photographs. Do not invent logos, customer photos, or social proof.
- Use Font Awesome icons with accessible labels instead of emoji as interface icons.
- Keep elevation to three roles: flat content, restrained raised panels, and floating overlays.
- Use solid colour fields for page backgrounds. Keep photographic overlays functional; do not add decorative gradient orbs or gradient text.

## Content integrity
- Do not invent visitor counts, tenant counts, reviews, testimonials, awards, certifications, contact details, or service promises.
- Distinguish a saved request from an email successfully delivered. Show the recorded notification status rather than guaranteeing delivery.
- Describe each service according to its actual form and supported request types.
- Keep contact information only when verified. Do not replace missing details with sample phone numbers or office hours.

## Interaction and accessibility
- Every control needs visible hover, focus-visible, active, disabled, loading, and error feedback where applicable.
- Preserve keyboard navigation and meaningful labels/ARIA state.
- Honour reduced-motion preferences.
- Prefer short ease-out transitions for menus and restrained active feedback.
- Keep empty, loading, validation, and error states understandable. Never hide core content until a scroll observer runs.

## Responsive intent
- Design mobile reading and action order intentionally rather than merely stacking desktop columns.
- Keep tap targets at least 44px.
- Check layouts at approximately 375px, 768px, and 1440px before release.
- Avoid horizontal overflow in tables, forms, and navigation.

## Architecture guardrails
- Preserve PHP view/controller boundaries, routes, Supabase persistence, authentication, CSRF protection, and PHPMailer integration.
- UI updates must not change transaction schemas or service validation rules unless separately reviewed.
- Prefer shared tokens and reusable classes over page-specific inline styling.
