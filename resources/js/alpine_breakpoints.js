document.addEventListener('alpine:init', () => {
    Alpine.store('breakpoints', {
        isSmallScreen: window.innerWidth < 1024,
        init() {
            window.addEventListener('resize', () => {
                this.isSmallScreen = window.innerWidth < 1024;
            });
        }
    });
}); 