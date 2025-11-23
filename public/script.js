document.addEventListener('DOMContentLoaded', function() {
    // Add focus effect to input fields
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.borderColor = '#f0c850';
            this.style.boxShadow = '0 0 5px rgba(240, 200, 80, 0.5)';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = '#5d3a1e';
            this.style.boxShadow = 'none';
        });
    });
    
    // Add blocky effect to buttons on hover
    const buttons = document.querySelectorAll('.btn, .complete-btn, .delete-btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            if (this.classList.contains('btn')) {
                this.style.boxShadow = '0 4px 0 #3a240f';
            } else if (this.classList.contains('complete-btn')) {
                this.style.boxShadow = '0 2px 0 #3a240f';
            } else if (this.classList.contains('delete-btn')) {
                this.style.boxShadow = '0 2px 0 #5d1a1a';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
    
    // Confirm delete action
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah kamu yakin ingin menghapus ini?')) {
                e.preventDefault();
            }
        });
    });
});