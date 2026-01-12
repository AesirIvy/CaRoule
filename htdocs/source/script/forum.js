// Forum JavaScript utilities

document.addEventListener('DOMContentLoaded', function() {
    // Confirmation avant suppression
    const deleteButtons = document.querySelectorAll('a[onclick*="confirm"]');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('onclick').match(/'([^']+)'/)[1])) {
                e.preventDefault();
            }
        });
    });

    // Focus sur textarea
    const textarea = document.getElementById('content');
    if (textarea) {
        textarea.addEventListener('focus', function() {
            this.style.borderColor = '#667eea';
            this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.1)';
        });

        textarea.addEventListener('blur', function() {
            this.style.borderColor = '#ddd';
            this.style.boxShadow = 'none';
        });
    }
});
