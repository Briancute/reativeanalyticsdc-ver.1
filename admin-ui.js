document.addEventListener('DOMContentLoaded', function() {
    // Animate settings form appearance
    const form = document.querySelector('.crm-sync-animated-form');
    if (form) {
        form.style.opacity = 0;
        form.style.transform = 'translateY(30px)';
        setTimeout(() => {
            form.style.transition = 'all 0.7s cubic-bezier(.68,-0.55,.27,1.55)';
            form.style.opacity = 1;
            form.style.transform = 'translateY(0)';
        }, 150);
    }
    // Animate submit button on hover
    const btn = document.querySelector('.crm-sync-animated-form .button-primary');
    if (btn) {
        btn.addEventListener('mouseenter', function() {
            btn.style.transform = 'scale(1.07)';
            btn.style.boxShadow = '0 4px 16px #00a0d2';
        });
        btn.addEventListener('mouseleave', function() {
            btn.style.transform = '';
            btn.style.boxShadow = '';
        });
    }
});
