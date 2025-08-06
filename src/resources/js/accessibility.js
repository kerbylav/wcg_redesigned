/**
 * Accessibility Enhancement System for Мастерская писателей
 * WCAG 2.1 AA Compliance and Keyboard Navigation
 */

export default function accessibilityAlpine() {
    return {
        // Keyboard navigation state
        isKeyboardNavigation: false,
        focusTrapActive: false,
        lastFocusedElement: null,
        skipLinkTarget: '#main-content',
        
        // Screen reader announcements
        announcement: '',
        
        // Focus management
        focusableElements: [],
        currentFocusIndex: 0,
        
        init() {
            // Detect keyboard navigation
            this.detectKeyboardNavigation();
            
            // Setup focus trap utilities
            this.setupFocusTrap();
            
            // Add skip links support
            this.setupSkipLinks();
            
            // Setup roving tabindex for complex components
            this.setupRovingTabindex();
            
            // Setup live regions for screen readers
            this.setupLiveRegions();
            
            // Add escape key handler
            this.setupEscapeKey();
            
            // Monitor for preference changes
            this.monitorAccessibilityPreferences();
        },
        
        detectKeyboardNavigation() {
            // Add keyboard navigation class on Tab press
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Tab') {
                    this.isKeyboardNavigation = true;
                    document.body.classList.add('keyboard-navigation');
                }
            });
            
            // Remove keyboard navigation class on mouse click
            document.addEventListener('mousedown', () => {
                this.isKeyboardNavigation = false;
                document.body.classList.remove('keyboard-navigation');
            });
        },
        
        setupFocusTrap() {
            // Get all focusable elements within a container
            this.getFocusableElements = (container) => {
                const focusableSelectors = [
                    'a[href]',
                    'button:not([disabled])',
                    'input:not([disabled])',
                    'select:not([disabled])',
                    'textarea:not([disabled])',
                    '[tabindex]:not([tabindex="-1"])',
                    'audio[controls]',
                    'video[controls]',
                    '[contenteditable]:not([contenteditable="false"])',
                    'details > summary'
                ].join(',');
                
                return Array.from(container.querySelectorAll(focusableSelectors))
                    .filter(el => el.offsetParent !== null); // Filter out hidden elements
            };
            
            // Trap focus within a container
            this.trapFocus = (container) => {
                this.focusableElements = this.getFocusableElements(container);
                
                if (this.focusableElements.length === 0) return;
                
                this.lastFocusedElement = document.activeElement;
                this.focusTrapActive = true;
                
                // Focus first element
                this.focusableElements[0].focus();
                
                // Handle Tab and Shift+Tab
                const handleTabKey = (e) => {
                    if (!this.focusTrapActive) return;
                    
                    if (e.key === 'Tab') {
                        const firstElement = this.focusableElements[0];
                        const lastElement = this.focusableElements[this.focusableElements.length - 1];
                        
                        if (e.shiftKey) {
                            if (document.activeElement === firstElement) {
                                e.preventDefault();
                                lastElement.focus();
                            }
                        } else {
                            if (document.activeElement === lastElement) {
                                e.preventDefault();
                                firstElement.focus();
                            }
                        }
                    }
                };
                
                document.addEventListener('keydown', handleTabKey);
                
                // Clean up function
                this.releaseFocusTrap = () => {
                    this.focusTrapActive = false;
                    document.removeEventListener('keydown', handleTabKey);
                    
                    if (this.lastFocusedElement) {
                        this.lastFocusedElement.focus();
                    }
                };
            };
        },
        
        setupSkipLinks() {
            // Create skip to main content link
            const skipLink = document.createElement('a');
            skipLink.href = this.skipLinkTarget;
            skipLink.className = 'sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-quill-600 focus:text-white focus:rounded-lg focus:shadow-lg';
            skipLink.textContent = 'Перейти к основному содержимому';
            
            // Insert at the beginning of body
            if (document.body.firstChild) {
                document.body.insertBefore(skipLink, document.body.firstChild);
            }
            
            // Handle skip link click
            skipLink.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.querySelector(this.skipLinkTarget);
                if (target) {
                    target.tabIndex = -1;
                    target.focus();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        },
        
        setupRovingTabindex() {
            // Setup for navigation menus, tab panels, etc.
            this.initRovingTabindex = (container, selector) => {
                const items = container.querySelectorAll(selector);
                if (items.length === 0) return;
                
                // Set initial tabindex
                items.forEach((item, index) => {
                    item.setAttribute('tabindex', index === 0 ? '0' : '-1');
                });
                
                // Handle arrow key navigation
                container.addEventListener('keydown', (e) => {
                    const currentItem = document.activeElement;
                    const currentIndex = Array.from(items).indexOf(currentItem);
                    
                    if (currentIndex === -1) return;
                    
                    let nextIndex = currentIndex;
                    
                    switch (e.key) {
                        case 'ArrowRight':
                        case 'ArrowDown':
                            e.preventDefault();
                            nextIndex = (currentIndex + 1) % items.length;
                            break;
                        case 'ArrowLeft':
                        case 'ArrowUp':
                            e.preventDefault();
                            nextIndex = (currentIndex - 1 + items.length) % items.length;
                            break;
                        case 'Home':
                            e.preventDefault();
                            nextIndex = 0;
                            break;
                        case 'End':
                            e.preventDefault();
                            nextIndex = items.length - 1;
                            break;
                        default:
                            return;
                    }
                    
                    // Update tabindex and focus
                    items[currentIndex].setAttribute('tabindex', '-1');
                    items[nextIndex].setAttribute('tabindex', '0');
                    items[nextIndex].focus();
                });
            };
        },
        
        setupLiveRegions() {
            // Create aria-live region for announcements
            const liveRegion = document.createElement('div');
            liveRegion.setAttribute('aria-live', 'polite');
            liveRegion.setAttribute('aria-atomic', 'true');
            liveRegion.className = 'sr-only';
            liveRegion.id = 'aria-live-region';
            document.body.appendChild(liveRegion);
            
            // Announce to screen readers
            this.announce = (message, priority = 'polite') => {
                const region = document.getElementById('aria-live-region');
                if (region) {
                    region.setAttribute('aria-live', priority);
                    region.textContent = message;
                    
                    // Clear after announcement
                    setTimeout(() => {
                        region.textContent = '';
                    }, 1000);
                }
            };
        },
        
        setupEscapeKey() {
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    // Close modals, dropdowns, etc.
                    document.dispatchEvent(new CustomEvent('close-all-popups'));
                    
                    // Release focus trap if active
                    if (this.focusTrapActive && this.releaseFocusTrap) {
                        this.releaseFocusTrap();
                    }
                }
            });
        },
        
        monitorAccessibilityPreferences() {
            // Check for reduced motion preference
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            
            const handleMotionPreference = (e) => {
                if (e.matches) {
                    document.body.classList.add('reduce-motion');
                } else {
                    document.body.classList.remove('reduce-motion');
                }
            };
            
            handleMotionPreference(prefersReducedMotion);
            prefersReducedMotion.addEventListener('change', handleMotionPreference);
            
            // Check for high contrast preference
            const prefersHighContrast = window.matchMedia('(prefers-contrast: high)');
            
            const handleContrastPreference = (e) => {
                if (e.matches) {
                    document.body.classList.add('high-contrast');
                } else {
                    document.body.classList.remove('high-contrast');
                }
            };
            
            handleContrastPreference(prefersHighContrast);
            prefersHighContrast.addEventListener('change', handleContrastPreference);
        }
    }
}

// Utility function for managing focus visibility
export function manageFocusVisibility() {
    // Only show focus ring for keyboard navigation
    const style = document.createElement('style');
    style.textContent = `
        /* Hide focus ring by default */
        *:focus {
            outline: none;
        }
        
        /* Show focus ring for keyboard navigation */
        .keyboard-navigation *:focus {
            outline: 2px solid var(--color-quill-500);
            outline-offset: 2px;
        }
        
        /* Custom focus styles for specific elements */
        .keyboard-navigation button:focus,
        .keyboard-navigation a:focus,
        .keyboard-navigation input:focus,
        .keyboard-navigation textarea:focus,
        .keyboard-navigation select:focus {
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.3);
        }
    `;
    document.head.appendChild(style);
}

// Screen reader only class utilities
export function setupScreenReaderUtilities() {
    const style = document.createElement('style');
    style.textContent = `
        /* Screen reader only content */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
        
        /* Show on focus for skip links */
        .sr-only:focus,
        .focus\\:not-sr-only:focus {
            position: absolute;
            width: auto;
            height: auto;
            padding: 0.5rem 1rem;
            margin: 0;
            overflow: visible;
            clip: auto;
            white-space: normal;
        }
        
        /* Reduced motion styles */
        .reduce-motion * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
        
        /* High contrast adjustments */
        .high-contrast {
            --color-quill-500: #0066cc;
            --color-error-600: #cc0000;
            --color-success-600: #007700;
        }
        
        .high-contrast * {
            border-width: 2px !important;
        }
    `;
    document.head.appendChild(style);
}

// Initialize accessibility features on page load
export function initializeAccessibility() {
    manageFocusVisibility();
    setupScreenReaderUtilities();
}