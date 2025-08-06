# Мастерская писателей Component Documentation

## Overview

This document provides detailed documentation for all UI components implemented in the Мастерская писателей redesign. Components are organized into three categories: Blade Components, Livewire Components, and Alpine.js Components.

---

## Table of Contents

1. [Blade Components](#blade-components)
2. [Livewire Components](#livewire-components)
3. [Alpine.js Components](#alpinejs-components)
4. [Component Usage Examples](#component-usage-examples)

---

## Blade Components

Static reusable UI components built with Laravel Blade templates.

### Accordion

Collapsible content sections with smooth animations.

**File**: `resources/views/components/accordion.blade.php`

**Props**:
- `multiple` (boolean): Allow multiple items open simultaneously
- `variant` (string): Style variant - `default`, `bordered`, `flush`

**Usage**:
```blade
<x-accordion :multiple="true" variant="bordered">
    <x-accordion.item id="item1" title="First Section" :open="true">
        Content for the first section...
    </x-accordion.item>
    <x-accordion.item id="item2" title="Second Section">
        Content for the second section...
    </x-accordion.item>
</x-accordion>
```

### Dropdown

Contextual overlay menus for actions and navigation.

**File**: `resources/views/components/dropdown.blade.php`

**Props**:
- `align` (string): Alignment - `left`, `right`, `top`
- `width` (string): Width class - `48`, `56`, `64`, `72`, `80`, `96`
- `contentClasses` (string): Custom content styling

**Usage**:
```blade
<x-dropdown align="right" width="56">
    <x-slot name="trigger">
        <button class="btn-secondary">Options</button>
    </x-slot>
    <x-slot name="content">
        <x-dropdown.item href="/profile">Profile</x-dropdown.item>
        <x-dropdown.item href="/settings">Settings</x-dropdown.item>
        <x-dropdown.item href="/logout" danger>Logout</x-dropdown.item>
    </x-slot>
</x-dropdown>
```

### Modal

Overlay dialog windows with focus management.

**File**: `resources/views/components/modal.blade.php`

**Props**:
- `name` (string): Unique modal identifier
- `show` (boolean): Initial visibility state
- `maxWidth` (string): Maximum width - `sm` to `7xl`
- `closeable` (boolean): Allow closing via X button/escape
- `title` (string): Modal header title

**Usage**:
```blade
<button @click="$dispatch('open-modal', 'example-modal')">
    Open Modal
</button>

<x-modal name="example-modal" title="Modal Title" max-width="2xl">
    <p>Modal content goes here...</p>
    
    <x-slot name="footer">
        <button @click="$dispatch('close')" class="btn-secondary">Cancel</button>
        <button class="btn-primary">Confirm</button>
    </x-slot>
</x-modal>
```

### Tabs

Tabbed interface for organizing content.

**File**: `resources/views/components/tabs.blade.php`

**Props**:
- `defaultTab` (string): Initially active tab
- `variant` (string): Style variant - `default`, `pills`, `underline`

**Usage**:
```blade
<x-tabs default-tab="overview" variant="pills">
    <x-slot name="navigation">
        <x-tab.button tab="overview">Overview</x-tab.button>
        <x-tab.button tab="details">Details</x-tab.button>
        <x-tab.button tab="reviews">Reviews</x-tab.button>
    </x-slot>
    
    <x-tab.content tab="overview">
        Overview content...
    </x-tab.content>
    <x-tab.content tab="details">
        Details content...
    </x-tab.content>
    <x-tab.content tab="reviews">
        Reviews content...
    </x-tab.content>
</x-tabs>
```

### Theme Toggle

Theme switcher with light/dark/system modes.

**File**: `resources/views/components/theme-toggle.blade.php`

**Props**:
- `variant` (string): Display variant - `button`, `dropdown`, `inline`
- `size` (string): Size - `sm`, `md`, `lg`

**Usage**:
```blade
<!-- Simple button toggle -->
<x-theme-toggle variant="button" size="md" />

<!-- Dropdown with all options -->
<x-theme-toggle variant="dropdown" />

<!-- Inline selector -->
<x-theme-toggle variant="inline" />
```

### Toast

Notification system with auto-dismiss and stacking.

**File**: `resources/views/components/toast.blade.php`

**Props**:
- `position` (string): Screen position - `top-right`, `top-left`, `bottom-right`, `bottom-left`, `top-center`, `bottom-center`

**Usage**:
```blade
<!-- Place toast container in layout -->
<x-toast position="top-right" />

<!-- Trigger notifications -->
<button @click="$dispatch('notify', {
    type: 'success',
    title: 'Success!',
    message: 'Operation completed successfully',
    duration: 4000
})">
    Show Success Toast
</button>
```

### Mobile Menu

Slide-out navigation drawer for mobile devices.

**File**: `resources/views/components/mobile-menu.blade.php`

**Features**:
- Full navigation tree
- User profile section
- Search integration
- Theme switcher
- Smooth animations

**Usage**:
```blade
<!-- Place in header -->
<x-mobile-menu />
```

### Confirm Modal

Confirmation dialog for destructive actions.

**File**: `resources/views/components/confirm-modal.blade.php`

**Props**:
- `name` (string): Modal identifier
- `title` (string): Confirmation title
- `message` (string): Confirmation message
- `confirmText` (string): Confirm button text
- `cancelText` (string): Cancel button text
- `type` (string): Type - `danger`, `warning`, `info`

**Usage**:
```blade
<button @click="$dispatch('open-confirm', {
    action: () => deleteItem(),
    title: 'Delete Item?',
    message: 'This action cannot be undone.',
    type: 'danger'
})">
    Delete
</button>

<x-confirm-modal />
```

---

## Livewire Components

Server-driven reactive components for dynamic functionality.

### Comments

Full-featured commenting system with nested replies.

**File**: `app/Livewire/Comments.php`

**Features**:
- Nested comment threads
- Real-time updates
- Edit/delete capabilities
- Like functionality
- Report system
- Pagination
- Sorting options

**Props**:
- `commentableType` (string): Entity type (post, contest, etc.)
- `commentableId` (int): Entity ID
- `showTitle` (boolean): Show section title
- `allowGuests` (boolean): Allow guest comments
- `maxDepth` (int): Maximum nesting depth
- `commentsPerPage` (int): Items per page

**Usage**:
```blade
<livewire:comments 
    commentable-type="post"
    :commentable-id="$post->id"
    :show-title="true"
    :max-depth="3"
/>
```

### Contest Submission

Form for submitting entries to writing contests.

**File**: `app/Livewire/ContestSubmission.php`

**Features**:
- Real-time word counting (Russian text support)
- Character limit validation
- File upload support
- Draft saving
- Submission rules display
- Anonymous submission option

**Props**:
- `contestId` (int): Contest ID
- `maxWords` (int): Maximum word count
- `minWords` (int): Minimum word count
- `allowFiles` (boolean): Enable file uploads
- `allowAnonymous` (boolean): Allow anonymous submissions

**Usage**:
```blade
<livewire:contest-submission 
    :contest-id="$contest->id"
    :max-words="5000"
    :min-words="500"
    :allow-files="true"
/>
```

### Like Button

Interactive like and bookmark functionality.

**File**: `app/Livewire/LikeButton.php`

**Features**:
- Toggle like state
- Bookmark for later
- Like count display
- Animation on interaction
- Auth validation
- Optimistic UI updates

**Props**:
- `likeable` (Model): Likeable entity
- `showBookmark` (boolean): Show bookmark option
- `showCount` (boolean): Display like count
- `size` (string): Button size - `sm`, `md`, `lg`

**Usage**:
```blade
<livewire:like-button 
    :likeable="$post"
    :show-bookmark="true"
    :show-count="true"
    size="md"
/>
```

### Live Search

Global search with real-time results.

**File**: `app/Livewire/LiveSearch.php`

**Features**:
- Real-time search across multiple entities
- Keyboard navigation (arrows, enter, escape)
- Recent searches with session storage
- Search filters (contests, posts, users)
- Result previews
- Debounced input

**Props**:
- `placeholder` (string): Input placeholder text
- `showRecent` (boolean): Show recent searches
- `categories` (array): Searchable categories
- `limit` (int): Results per category

**Usage**:
```blade
<livewire:live-search 
    placeholder="Поиск произведений, конкурсов, авторов..."
    :show-recent="true"
    :categories="['contests', 'posts', 'users']"
    :limit="5"
/>
```

### Voting Button

Star rating system for content evaluation.

**File**: `app/Livewire/VotingButton.php`

**Features**:
- 1-5 star rating scale
- Average rating calculation
- Vote distribution display
- User rating persistence
- Permission checks
- Hover effects
- Clear rating option

**Props**:
- `votableType` (string): Entity type
- `votableId` (int): Entity ID
- `authorId` (int): Author ID (for permission checks)
- `initialRating` (float): Initial average rating
- `initialVoteCount` (int): Initial vote count
- `maxRating` (int): Maximum rating value
- `showAverage` (boolean): Show average rating
- `allowOwnVoting` (boolean): Allow self-voting

**Usage**:
```blade
<livewire:voting-button 
    votable-type="submission"
    :votable-id="$submission->id"
    :author-id="$submission->user_id"
    :initial-rating="4.5"
    :initial-vote-count="24"
    :show-average="true"
/>
```

---

## Alpine.js Components

Client-side interactive components using Alpine.js.

### Dark Mode Manager

Theme management with system preference detection.

**File**: `resources/js/darkMode.js`

**Features**:
- Three theme modes (light/dark/system)
- System preference detection
- LocalStorage persistence
- No flash on page load
- Event dispatching

**Usage**:
```javascript
// In Alpine component
Alpine.data('darkMode', darkModeAlpine);

// In template
<div x-data="darkMode()">
    <button @click="toggleTheme()">Toggle Theme</button>
    <span x-text="getCurrentThemeLabel()"></span>
</div>
```

### Accessibility Manager

WCAG 2.1 AA compliance features.

**File**: `resources/js/accessibility.js`

**Features**:
- Keyboard navigation detection
- Focus trap management
- Screen reader announcements
- Skip links
- Roving tabindex
- Motion preference detection

**Usage**:
```javascript
// In Alpine component
Alpine.data('accessibility', accessibilityAlpine);

// In template
<div x-data="accessibility()">
    <div x-init="trapFocus($el)">
        <!-- Trapped focus content -->
    </div>
    <button @click="announce('Action completed', 'polite')">
        Announce
    </button>
</div>
```

---

## Component Usage Examples

### Complete Form with Components

```blade
<form class="space-y-6">
    <!-- Search Input -->
    <div>
        <label class="block text-sm font-medium mb-2">
            Search Content
        </label>
        <livewire:live-search />
    </div>
    
    <!-- Tab Interface -->
    <x-tabs default-tab="details">
        <x-slot name="navigation">
            <x-tab.button tab="details">Details</x-tab.button>
            <x-tab.button tab="settings">Settings</x-tab.button>
        </x-slot>
        
        <x-tab.content tab="details">
            <!-- Form fields -->
            <input type="text" class="input" placeholder="Title">
            <textarea class="input" rows="4" placeholder="Description"></textarea>
        </x-tab.content>
        
        <x-tab.content tab="settings">
            <!-- Settings options -->
            <x-theme-toggle variant="inline" />
        </x-tab.content>
    </x-tabs>
    
    <!-- Action Buttons -->
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">
            Save Changes
        </button>
        
        <x-dropdown>
            <x-slot name="trigger">
                <button type="button" class="btn-secondary">
                    More Options
                </button>
            </x-slot>
            <x-slot name="content">
                <x-dropdown.item @click="saveDraft()">
                    Save as Draft
                </x-dropdown.item>
                <x-dropdown.item @click="preview()">
                    Preview
                </x-dropdown.item>
                <x-dropdown.item @click="$dispatch('open-confirm', {
                    action: () => discardChanges(),
                    type: 'warning'
                })" danger>
                    Discard Changes
                </x-dropdown.item>
            </x-slot>
        </x-dropdown>
    </div>
</form>
```

### Interactive Content Card

```blade
<article class="card">
    <!-- Header with Dropdown -->
    <div class="flex justify-between items-start mb-4">
        <h3 class="text-xl font-bold">{{ $post->title }}</h3>
        
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="p-1">
                    <svg class="w-5 h-5">...</svg>
                </button>
            </x-slot>
            <x-slot name="content">
                <x-dropdown.item href="/posts/{{ $post->id }}/edit">
                    Edit
                </x-dropdown.item>
                <x-dropdown.item @click="share()">
                    Share
                </x-dropdown.item>
            </x-slot>
        </x-dropdown>
    </div>
    
    <!-- Content -->
    <p class="text-ink-600 dark:text-parchment-300 mb-4">
        {{ $post->excerpt }}
    </p>
    
    <!-- Interactive Elements -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <livewire:like-button :likeable="$post" />
            <livewire:voting-button 
                votable-type="post"
                :votable-id="$post->id"
            />
        </div>
        
        <button @click="$dispatch('open-modal', 'comments-{{ $post->id }}')"
                class="text-sm text-quill-600">
            Comments ({{ $post->comments_count }})
        </button>
    </div>
</article>

<!-- Comments Modal -->
<x-modal name="comments-{{ $post->id }}" title="Comments" max-width="3xl">
    <livewire:comments 
        commentable-type="post"
        :commentable-id="$post->id"
    />
</x-modal>
```

### Contest Submission Page

```blade
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold mb-2">{{ $contest->title }}</h1>
        <p class="text-ink-600 dark:text-parchment-300">
            Deadline: {{ $contest->deadline->format('d M Y') }}
        </p>
    </header>
    
    <!-- Contest Info Accordion -->
    <x-accordion class="mb-8">
        <x-accordion.item id="rules" title="Rules & Requirements" :open="true">
            {!! $contest->rules !!}
        </x-accordion.item>
        <x-accordion.item id="prizes" title="Prizes">
            {!! $contest->prizes !!}
        </x-accordion.item>
        <x-accordion.item id="judges" title="Judges">
            {!! $contest->judges !!}
        </x-accordion.item>
    </x-accordion>
    
    <!-- Submission Form -->
    <div class="bg-white dark:bg-ink-800 rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Submit Your Entry</h2>
        
        <livewire:contest-submission 
            :contest-id="$contest->id"
            :max-words="$contest->max_words"
            :min-words="$contest->min_words"
        />
    </div>
    
    <!-- Previous Submissions -->
    @if($submissions->count() > 0)
        <section class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Recent Submissions</h2>
            
            <div class="grid gap-6">
                @foreach($submissions as $submission)
                    <div class="card">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold">
                                    {{ $submission->title }}
                                </h3>
                                <p class="text-sm text-ink-500 dark:text-parchment-400">
                                    by {{ $submission->author_name }}
                                </p>
                            </div>
                            
                            <livewire:voting-button 
                                votable-type="submission"
                                :votable-id="$submission->id"
                                :author-id="$submission->user_id"
                                :initial-rating="$submission->average_rating"
                                :initial-vote-count="$submission->votes_count"
                            />
                        </div>
                        
                        <p class="text-ink-600 dark:text-parchment-300 mb-4">
                            {{ Str::limit($submission->content, 200) }}
                        </p>
                        
                        <div class="flex items-center gap-4">
                            <livewire:like-button 
                                :likeable="$submission"
                                :show-count="true"
                            />
                            
                            <a href="/submissions/{{ $submission->id }}" 
                               class="text-sm text-quill-600 hover:text-quill-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<!-- Toast Notifications -->
<x-toast position="top-right" />

<!-- Confirmation Modals -->
<x-confirm-modal />
@endsection
```

---

## Component Best Practices

### Performance
- Use `wire:key` for Livewire components in loops
- Implement debouncing for search inputs
- Lazy load heavy components
- Use Alpine.js for client-side interactions

### Accessibility
- Include ARIA labels and roles
- Ensure keyboard navigation works
- Provide focus management
- Test with screen readers

### Styling
- Use Tailwind utility classes
- Follow dark mode conventions
- Maintain consistent spacing
- Use semantic color names

### Testing
- Test all component states
- Verify responsive behavior
- Check dark mode appearance
- Validate accessibility features

---

*For additional component examples and advanced usage, refer to the demo pages at `/components-demo`, `/responsive-test`, and `/accessibility-test`.*