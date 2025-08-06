# Мастерская писателей Design System Documentation

## Overview

The Мастерская писателей design system is built on a creative writing theme, using semantic color names and a mobile-first approach. This document provides comprehensive guidelines for using the design system consistently across the platform.

---

## Color System

### Design Philosophy

Our color palette is inspired by traditional writing tools and materials, creating a warm, inviting atmosphere that encourages creativity while maintaining professional aesthetics.

### Color Palettes

#### Ink (Primary Text & Dark Elements)
Deep blue-purple tones reminiscent of fountain pen ink.

```css
--color-ink-50:  oklch(0.98 0.01 264);  /* #f8f9fc */
--color-ink-100: oklch(0.95 0.02 264);  /* #f0f1f7 */
--color-ink-200: oklch(0.89 0.04 264);  /* #d9dce8 */
--color-ink-300: oklch(0.80 0.07 264);  /* #b3b9d0 */
--color-ink-400: oklch(0.67 0.11 264);  /* #7d87b0 */
--color-ink-500: oklch(0.51 0.15 264);  /* #4a5689 */
--color-ink-600: oklch(0.39 0.17 264);  /* #313d6b */
--color-ink-700: oklch(0.30 0.16 264);  /* #242d52 */
--color-ink-800: oklch(0.22 0.12 264);  /* #1a1f3a */
--color-ink-900: oklch(0.15 0.08 264);  /* #111528 */
--color-ink-950: oklch(0.09 0.04 264);  /* #0a0c19 */
```

#### Parchment (Warm Neutral Backgrounds)
Warm, paper-like tones for comfortable reading.

```css
--color-parchment-50:  oklch(0.99 0.01 65);  /* #fffef9 */
--color-parchment-100: oklch(0.97 0.02 65);  /* #fdf9f0 */
--color-parchment-200: oklch(0.94 0.03 65);  /* #f7f0e1 */
--color-parchment-300: oklch(0.89 0.05 65);  /* #ede1c7 */
--color-parchment-400: oklch(0.82 0.07 65);  /* #dcc7a3 */
--color-parchment-500: oklch(0.73 0.09 65);  /* #c5a574 */
--color-parchment-600: oklch(0.63 0.10 65);  /* #a78550 */
--color-parchment-700: oklch(0.53 0.10 65);  /* #876839 */
--color-parchment-800: oklch(0.43 0.09 65);  /* #6b4f2d */
--color-parchment-900: oklch(0.34 0.07 65);  /* #523b23 */
--color-parchment-950: oklch(0.22 0.04 65);  /* #312315 */
```

#### Quill (Primary Actions)
Sophisticated teal for primary interactive elements.

```css
--color-quill-50:  oklch(0.97 0.02 190);  /* #f0fdfb */
--color-quill-100: oklch(0.93 0.05 190);  /* #d9f9f3 */
--color-quill-200: oklch(0.87 0.09 190);  /* #b3f2e6 */
--color-quill-300: oklch(0.78 0.14 190);  /* #7de7d3 */
--color-quill-400: oklch(0.66 0.17 190);  /* #3fd4b8 */
--color-quill-500: oklch(0.54 0.18 190);  /* #15b89a */
--color-quill-600: oklch(0.44 0.16 190);  /* #0e9479 */
--color-quill-700: oklch(0.36 0.13 190);  /* #0c7361 */
--color-quill-800: oklch(0.30 0.11 190);  /* #0b5a4d */
--color-quill-900: oklch(0.26 0.08 190);  /* #0a453d */
--color-quill-950: oklch(0.16 0.05 190);  /* #052922 */
```

#### Manuscript (Secondary/Highlights)
Warm golden tones for highlights and special elements.

```css
--color-manuscript-50:  oklch(0.98 0.02 85);  /* #fffdf5 */
--color-manuscript-100: oklch(0.95 0.05 85);  /* #fff6dd */
--color-manuscript-200: oklch(0.89 0.10 85);  /* #ffebb3 */
--color-manuscript-300: oklch(0.81 0.17 85);  /* #ffd973 */
--color-manuscript-400: oklch(0.73 0.21 85);  /* #ffc336 */
--color-manuscript-500: oklch(0.65 0.19 85);  /* #f5a623 */
--color-manuscript-600: oklch(0.55 0.16 85);  /* #d98515 */
--color-manuscript-700: oklch(0.45 0.13 85);  /* #b36611 */
--color-manuscript-800: oklch(0.38 0.11 85);  /* #924f11 */
--color-manuscript-900: oklch(0.32 0.09 85);  /* #733d10 */
--color-manuscript-950: oklch(0.20 0.05 85);  /* #44230a */
```

#### Contest (Accent for Competitions)
Vibrant purple for contest-related elements.

```css
--color-contest-50:  oklch(0.97 0.03 295);  /* #fcf5ff */
--color-contest-100: oklch(0.93 0.07 295);  /* #f5e6ff */
--color-contest-200: oklch(0.86 0.13 295);  /* #e9ccff */
--color-contest-300: oklch(0.76 0.21 295);  /* #d7a3ff */
--color-contest-400: oklch(0.64 0.27 295);  /* #bd6fff */
--color-contest-500: oklch(0.53 0.29 295);  /* #9f3fff */
--color-contest-600: oklch(0.43 0.27 295);  /* #7f1fe6 */
--color-contest-700: oklch(0.35 0.23 295);  /* #6417b8 */
--color-contest-800: oklch(0.29 0.19 295);  /* #501494 */
--color-contest-900: oklch(0.25 0.15 295);  /* #3f1273 */
--color-contest-950: oklch(0.16 0.11 295);  /* #270a4d */
```

### Semantic Colors

#### Status Colors
```css
/* Success */
--color-success-600: oklch(0.48 0.26 142);  /* #22c55e */

/* Warning */
--color-warning-600: oklch(0.60 0.19 85);   /* #f59e0b */

/* Error */
--color-error-600: oklch(0.47 0.24 15);     /* #ef4444 */

/* Info */
--color-info-600: oklch(0.44 0.24 230);     /* #3b82f6 */
```

### Color Usage Guidelines

#### Text Colors
- **Primary Text**: `ink-900` (light) / `parchment-100` (dark)
- **Secondary Text**: `ink-700` (light) / `parchment-200` (dark)
- **Muted Text**: `ink-600` (light) / `parchment-300` (dark)
- **Placeholder Text**: `ink-500` (light) / `parchment-400` (dark)

#### Background Colors
- **Page Background**: `white` (light) / `ink-900` (dark)
- **Card Background**: `white` (light) / `ink-800` (dark)
- **Subtle Background**: `parchment-50` (light) / `ink-800/50` (dark)
- **Hover State**: `parchment-100` (light) / `ink-700` (dark)

#### Interactive Elements
- **Primary Buttons**: `quill-600` background
- **Secondary Buttons**: `parchment-100` background
- **Links**: `quill-600` (light) / `quill-400` (dark)
- **Focus Ring**: `quill-500` with opacity

---

## Typography

### Font Families

```css
/* Display headings */
--font-display: 'Inter', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;

/* Body text */
--font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;

/* Literary content */
--font-serif: 'Crimson Text', 'Georgia', 'Times New Roman', serif;

/* Code blocks */
--font-mono: 'JetBrains Mono', 'Fira Code', ui-monospace, monospace;
```

### Type Scale

#### Mobile (Base)
```css
--text-2xs: 0.625rem;   /* 10px */
--text-xs:  0.75rem;    /* 12px */
--text-sm:  0.875rem;   /* 14px */
--text-base: 1rem;      /* 16px */
--text-lg:  1.125rem;   /* 18px */
--text-xl:  1.25rem;    /* 20px */
--text-2xl: 1.5rem;     /* 24px */
--text-3xl: 1.875rem;   /* 30px */
--text-4xl: 2.25rem;    /* 36px */
```

#### Responsive Scaling
```css
/* Headings scale up on larger screens */
@media (width >= 32rem) {  /* 512px */
  .heading-hero { font-size: 2.5rem; }
  .heading-section { font-size: 1.875rem; }
}

@media (width >= 48rem) {  /* 768px */
  .heading-hero { font-size: 3rem; }
  .heading-section { font-size: 2.25rem; }
}

@media (width >= 64rem) {  /* 1024px */
  .heading-hero { font-size: 3.5rem; }
}
```

### Font Weights
- **Regular**: 400
- **Medium**: 500
- **Semibold**: 600
- **Bold**: 700
- **Black**: 900

### Line Heights
- **Tight**: 1.1 (headings)
- **Snug**: 1.3 (subheadings)
- **Normal**: 1.5 (UI text)
- **Relaxed**: 1.7 (body text)
- **Loose**: 2 (readable content)

---

## Spacing System

### Base Scale
```css
--space-0:   0;
--space-1:   0.25rem;   /* 4px */
--space-2:   0.5rem;    /* 8px */
--space-3:   0.75rem;   /* 12px */
--space-4:   1rem;      /* 16px */
--space-5:   1.25rem;   /* 20px */
--space-6:   1.5rem;    /* 24px */
--space-8:   2rem;      /* 32px */
--space-10:  2.5rem;    /* 40px */
--space-12:  3rem;      /* 48px */
--space-16:  4rem;      /* 64px */
--space-20:  5rem;      /* 80px */
--space-24:  6rem;      /* 96px */
```

### Component Spacing
```css
--space-card: 1.5rem;      /* Card padding */
--space-section: 3rem;     /* Section gaps */
--space-component: 2rem;   /* Component spacing */
```

---

## Breakpoints

### Mobile-First Approach

```css
--breakpoint-xs: 20rem;    /* 320px - Small phones */
--breakpoint-sm: 24rem;    /* 384px - Standard phones */
--breakpoint-md: 32rem;    /* 512px - Large phones */
--breakpoint-lg: 48rem;    /* 768px - Tablets */
--breakpoint-xl: 64rem;    /* 1024px - Small laptops */
--breakpoint-2xl: 80rem;   /* 1280px - Desktops */
--breakpoint-3xl: 96rem;   /* 1536px - Large screens */
```

### Usage Examples

```html
<!-- Stack on mobile, side-by-side on tablets -->
<div class="flex flex-col lg:flex-row">
  
<!-- Hide on mobile, show on desktop -->
<div class="hidden lg:block">

<!-- Different padding at breakpoints -->
<div class="p-4 sm:p-6 lg:p-8">
```

---

## Shadows

### Shadow Scale

```css
--shadow-sm:   0 1px 2px 0 rgb(0 0 0 / 0.05);
--shadow:      0 1px 3px 0 rgb(0 0 0 / 0.1);
--shadow-md:   0 4px 6px -1px rgb(0 0 0 / 0.1);
--shadow-lg:   0 10px 15px -3px rgb(0 0 0 / 0.1);
--shadow-xl:   0 20px 25px -5px rgb(0 0 0 / 0.1);
--shadow-2xl:  0 25px 50px -12px rgb(0 0 0 / 0.25);
```

### Component Shadows

```css
--shadow-card: 0 1px 3px 0 rgb(0 0 0 / 0.1);
--shadow-card-hover: 0 4px 6px -1px rgb(0 0 0 / 0.1);
--shadow-modal: 0 20px 25px -5px rgb(0 0 0 / 0.1);
--shadow-contest: 0 0 0 1px rgb(147 51 234 / 0.1);
```

---

## Border Radius

### Radius Scale

```css
--radius-none: 0;
--radius-sm:   0.125rem;  /* 2px */
--radius:      0.25rem;   /* 4px */
--radius-md:   0.375rem;  /* 6px */
--radius-lg:   0.5rem;    /* 8px */
--radius-xl:   0.75rem;   /* 12px */
--radius-2xl:  1rem;      /* 16px */
--radius-3xl:  1.5rem;    /* 24px */
--radius-full: 9999px;    /* Pill shape */
```

### Component Radius

```css
--radius-button: 0.5rem;   /* 8px - Button corners */
--radius-card: 0.75rem;    /* 12px - Card corners */
--radius-modal: 1rem;      /* 16px - Modal corners */
```

---

## Animation

### Durations

```css
--duration-fast: 150ms;
--duration-normal: 300ms;
--duration-slow: 500ms;
```

### Easing Functions

```css
--ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
--ease-bounce: cubic-bezier(0.68, -0.55, 0.265, 1.55);
--ease-elastic: cubic-bezier(0.68, 0, 0.265, 1.55);
```

### Transitions

```css
/* Default transition */
transition: all var(--duration-fast) var(--ease-smooth);

/* Color transitions */
transition: color var(--duration-fast) var(--ease-smooth),
            background-color var(--duration-fast) var(--ease-smooth);

/* Transform transitions */
transition: transform var(--duration-normal) var(--ease-smooth);
```

---

## Component Styles

### Buttons

#### Primary Button
```css
.btn-primary {
  background-color: var(--color-quill-600);
  color: white;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-button);
  font-weight: 600;
  transition: background-color var(--duration-fast) var(--ease-smooth);
}

.btn-primary:hover {
  background-color: var(--color-quill-700);
}
```

#### Secondary Button
```css
.btn-secondary {
  background-color: var(--color-parchment-100);
  color: var(--color-ink-700);
  border: 1px solid var(--color-parchment-300);
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-button);
  font-weight: 600;
}
```

### Cards

```css
.card {
  background-color: white;
  border-radius: var(--radius-card);
  padding: var(--space-card);
  box-shadow: var(--shadow-card);
  transition: box-shadow var(--duration-fast) var(--ease-smooth);
}

.card:hover {
  box-shadow: var(--shadow-card-hover);
}

/* Dark mode variant */
.dark .card {
  background-color: var(--color-ink-800);
  border: 1px solid var(--color-ink-700);
}
```

### Forms

#### Input Fields
```css
.input {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid var(--color-parchment-300);
  border-radius: var(--radius-lg);
  background-color: white;
  color: var(--color-ink-900);
  font-size: var(--text-sm);
}

.input:focus {
  outline: none;
  ring: 2px;
  ring-color: var(--color-quill-500);
  border-color: var(--color-quill-500);
}

/* Dark mode */
.dark .input {
  background-color: var(--color-ink-800);
  border-color: var(--color-ink-700);
  color: var(--color-parchment-100);
}
```

---

## Dark Mode

### Implementation Strategy

1. **CSS Variables**: Color values change based on `.dark` class
2. **Tailwind Classes**: Use `dark:` variant for all colors
3. **JavaScript Control**: Alpine.js manages theme state

### Dark Mode Classes

```html
<!-- Text colors -->
<p class="text-ink-900 dark:text-parchment-100">

<!-- Background colors -->
<div class="bg-white dark:bg-ink-800">

<!-- Border colors -->
<div class="border-parchment-200 dark:border-ink-700">

<!-- Hover states -->
<button class="hover:bg-parchment-100 dark:hover:bg-ink-700">
```

---

## Accessibility

### Color Contrast Requirements

#### WCAG AA Standards
- **Normal Text**: Minimum 4.5:1 contrast ratio
- **Large Text** (18px+): Minimum 3:1 contrast ratio
- **UI Components**: Minimum 3:1 contrast ratio

#### Verified Combinations

Light Mode:
- `ink-900` on `white`: 15:1 ✓
- `ink-700` on `white`: 10:1 ✓
- `ink-600` on `white`: 7:1 ✓
- `ink-500` on `white`: 4.5:1 ✓

Dark Mode:
- `parchment-100` on `ink-900`: 14:1 ✓
- `parchment-200` on `ink-900`: 11:1 ✓
- `parchment-300` on `ink-900`: 8:1 ✓
- `parchment-400` on `ink-900`: 5:1 ✓

### Focus States

```css
/* Keyboard navigation focus */
.keyboard-navigation *:focus {
  outline: 2px solid var(--color-quill-500);
  outline-offset: 2px;
}

/* Focus ring for buttons */
.btn:focus {
  box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.3);
}
```

---

## Usage Examples

### Hero Section
```html
<section class="bg-gradient-to-br from-parchment-50 via-white to-quill-50 
                dark:from-ink-900 dark:via-ink-800 dark:to-ink-900">
  <h1 class="text-3xl md:text-5xl font-black text-ink-900 dark:text-parchment-100">
    Welcome to Мастерская писателей
  </h1>
  <p class="text-lg text-ink-600 dark:text-parchment-300">
    Your creative writing community
  </p>
</section>
```

### Card Component
```html
<div class="card hover:shadow-lg">
  <h3 class="text-xl font-bold text-ink-900 dark:text-parchment-100 mb-2">
    Card Title
  </h3>
  <p class="text-ink-600 dark:text-parchment-300">
    Card content goes here...
  </p>
  <button class="btn-primary mt-4">
    Take Action
  </button>
</div>
```

### Form Elements
```html
<form class="space-y-4">
  <div>
    <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
      Email Address
    </label>
    <input type="email" 
           class="input"
           placeholder="your@email.com">
  </div>
  <button type="submit" class="btn-primary">
    Submit
  </button>
</form>
```

---

## Best Practices

### Do's
- ✅ Use semantic color names (ink, parchment, quill)
- ✅ Always provide dark mode variants
- ✅ Test color contrast for accessibility
- ✅ Use consistent spacing scale
- ✅ Follow mobile-first approach

### Don'ts
- ❌ Use arbitrary color values
- ❌ Skip dark mode implementation
- ❌ Use colors below contrast requirements
- ❌ Mix spacing scales
- ❌ Design desktop-first

---

*This design system ensures consistency, accessibility, and maintainability across the Мастерская писателей platform.*