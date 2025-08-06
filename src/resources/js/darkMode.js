/**
 * Dark Mode Management System for Мастерская писателей
 * Handles theme switching with system preference detection
 */

export default function darkModeAlpine() {
    return {
        // Theme states: 'light', 'dark', 'system'
        theme: 'system',
        darkMode: false,
        systemPrefersDark: false,
        
        init() {
            // Detect system preference
            this.systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            // Load saved theme preference or default to system
            this.theme = localStorage.getItem('theme') || 'system';
            
            // Set initial dark mode state
            this.updateDarkMode();
            
            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                this.systemPrefersDark = e.matches;
                if (this.theme === 'system') {
                    this.updateDarkMode();
                }
            });
            
            // Watch for theme changes
            this.$watch('theme', (value) => {
                localStorage.setItem('theme', value);
                this.updateDarkMode();
            });
        },
        
        updateDarkMode() {
            switch (this.theme) {
                case 'dark':
                    this.darkMode = true;
                    break;
                case 'light':
                    this.darkMode = false;
                    break;
                case 'system':
                default:
                    this.darkMode = this.systemPrefersDark;
                    break;
            }
            
            // Apply to document
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            // Dispatch event for other components
            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { 
                    theme: this.theme,
                    darkMode: this.darkMode,
                    systemPrefersDark: this.systemPrefersDark
                }
            }));
        },
        
        setTheme(theme) {
            this.theme = theme;
        },
        
        toggleTheme() {
            if (this.theme === 'light') {
                this.setTheme('dark');
            } else if (this.theme === 'dark') {
                this.setTheme('system');
            } else {
                this.setTheme('light');
            }
        },
        
        getCurrentThemeLabel() {
            switch (this.theme) {
                case 'light':
                    return 'Светлая тема';
                case 'dark':
                    return 'Тёмная тема';
                case 'system':
                default:
                    return 'Системная тема';
            }
        },
        
        getCurrentThemeIcon() {
            if (this.theme === 'system') {
                return this.systemPrefersDark ? 'moon' : 'sun';
            }
            return this.theme === 'dark' ? 'moon' : 'sun';
        }
    }
}

// Utility function for non-Alpine components
export function getDarkModePreference() {
    const saved = localStorage.getItem('theme');
    const systemPrefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    switch (saved) {
        case 'dark':
            return true;
        case 'light':
            return false;
        case 'system':
        default:
            return systemPrefers;
    }
}

// Initialize theme before Alpine loads to prevent flash
export function initializeTheme() {
    const isDark = getDarkModePreference();
    
    if (isDark) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
}