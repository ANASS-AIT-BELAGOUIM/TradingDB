document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.trading-form')
    const submitBtn = document.querySelector('.btn-submit')
    
    form.addEventListener('submit', function(e) {
        submitBtn.innerHTML = '<span class="loading"></span>Processing...'
        submitBtn.disabled = true
    })
    
    const inputs = document.querySelectorAll('input[required]')
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.style.borderColor = '#e74c3c'
            } else {
                this.style.borderColor = '#27ae60'
            }
        })
    })
})