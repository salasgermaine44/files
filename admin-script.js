// admin-script.js - Admin Panel JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button and corresponding content
            this.classList.add('active');
            document.getElementById(`${tabName}-tab`).classList.add('active');
        });
    });
    
    // Auto-hide messages after 5 seconds
    const messages = document.querySelectorAll('.message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.style.display = 'none';
            }, 300);
        }, 5000);
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                    
                    // Add error message
                    const errorSpan = document.createElement('span');
                    errorSpan.textContent = 'This field is required';
                    errorSpan.style.color = '#ef4444';
                    errorSpan.style.fontSize = '12px';
                    errorSpan.style.display = 'block';
                    errorSpan.style.marginTop = '5px';
                    
                    field.parentNode.appendChild(errorSpan);
                    
                    // Remove error after 3 seconds
                    setTimeout(() => {
                        field.style.borderColor = '#e2e8f0';
                        if (errorSpan.parentNode) {
                            errorSpan.parentNode.removeChild(errorSpan);
                        }
                    }, 3000);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                
                // Show error message
                const errorMessage = document.createElement('div');
                errorMessage.className = 'message error';
                errorMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please fill in all required fields';
                errorMessage.style.marginBottom = '20px';
                
                form.insertBefore(errorMessage, form.firstChild);
                
                setTimeout(() => {
                    errorMessage.style.opacity = '0';
                    setTimeout(() => {
                        if (errorMessage.parentNode) {
                            errorMessage.parentNode.removeChild(errorMessage);
                        }
                    }, 300);
                }, 3000);
            }
        });
    });
    
    // Delete confirmation
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Copy to clipboard functionality
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const textToCopy = this.getAttribute('data-copy');
            navigator.clipboard.writeText(textToCopy).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Copied!';
                this.style.background = '#10b981';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                }, 2000);
            });
        });
    });
    
    // Preview image on URL input
    const imageInputs = document.querySelectorAll('input[type="url"][id*="image"], input[type="url"][id*="logo"]');
    imageInputs.forEach(input => {
        const previewContainer = document.createElement('div');
        previewContainer.className = 'image-preview';
        previewContainer.style.marginTop = '10px';
        previewContainer.style.display = 'none';
        
        const previewImg = document.createElement('img');
        previewImg.style.maxWidth = '200px';
        previewImg.style.maxHeight = '100px';
        previewImg.style.borderRadius = '8px';
        previewImg.style.border = '2px solid #e2e8f0';
        
        previewContainer.appendChild(previewImg);
        input.parentNode.appendChild(previewContainer);
        
        input.addEventListener('input', function() {
            const url = this.value.trim();
            if (url && (url.endsWith('.jpg') || url.endsWith('.png') || url.endsWith('.jpeg') || url.endsWith('.gif'))) {
                previewImg.src = url;
                previewContainer.style.display = 'block';
            } else {
                previewContainer.style.display = 'none';
            }
        });
    });
    
    // Character counters for textareas
    const textareas = document.querySelectorAll('textarea[maxlength]');
    textareas.forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.textAlign = 'right';
        counter.style.fontSize = '12px';
        counter.style.color = '#64748b';
        counter.style.marginTop = '5px';
        
        textarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const currentLength = textarea.value.length;
            counter.textContent = `${currentLength}/${maxLength} characters`;
            
            if (currentLength > maxLength * 0.9) {
                counter.style.color = '#ef4444';
            } else if (currentLength > maxLength * 0.7) {
                counter.style.color = '#f59e0b';
            } else {
                counter.style.color = '#64748b';
            }
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter(); // Initial count
    });
    
    // Auto-generate slug from name
    const nameInputs = document.querySelectorAll('input[name="name"]');
    nameInputs.forEach(input => {
        input.addEventListener('input', function() {
            const slugInput = document.querySelector('input[name="slug"]');
            if (slugInput && !slugInput.value) {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/--+/g, '-');
                slugInput.value = slug;
            }
        });
    });
});