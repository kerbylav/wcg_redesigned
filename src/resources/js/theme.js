/**
 * Simple Theme Management System
 * Works with Livewire's Alpine.js
 */

// Initialize theme immediately on page load
(function() {
    const savedTheme = localStorage.getItem('theme') || 'system';
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    let isDark = false;
    if (savedTheme === 'dark') {
        isDark = true;
    } else if (savedTheme === 'light') {
        isDark = false;
    } else {
        isDark = systemPrefersDark;
    }
    
    if (isDark) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
})();

// Alpine component for theme management
export default function themeManager() {
    return {
        theme: localStorage.getItem('theme') || 'system',
        
        init() {
            // Watch for theme changes
            this.$watch('theme', value => {
                this.applyTheme(value);
            });
            
            // Apply current theme
            this.applyTheme(this.theme);
            
            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (this.theme === 'system') {
                    this.applyTheme('system');
                }
            });
        },
        
        applyTheme(theme) {
            localStorage.setItem('theme', theme);
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            let isDark = false;
            if (theme === 'dark') {
                isDark = true;
            } else if (theme === 'light') {
                isDark = false;
            } else {
                isDark = systemPrefersDark;
            }
            
            if (isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        },
        
        setTheme(newTheme) {
            this.theme = newTheme;
        },
        
        toggleTheme() {
            const themes = ['light', 'dark', 'system'];
            const currentIndex = themes.indexOf(this.theme);
            const nextIndex = (currentIndex + 1) % themes.length;
            this.setTheme(themes[nextIndex]);
        },
        
        isLight() {
            return this.theme === 'light' || (this.theme === 'system' && !window.matchMedia('(prefers-color-scheme: dark)').matches);
        },
        
        isDark() {
            return this.theme === 'dark' || (this.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        },
        
        isSystem() {
            return this.theme === 'system';
        }
    };
}