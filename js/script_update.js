
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.trading-form')
    const submitBtn = document.querySelector('.btn-submit')
    const inputs = document.querySelectorAll('input[type="text"], input[type="number"]')


    const originalValues = {}
    inputs.forEach(input => {
        originalValues[input.name] = input.value
    })


    form.addEventListener('submit', function(e) {
        submitBtn.innerHTML = '<span class="loading"></span>Updating...'
        submitBtn.disabled = true
    })


    inputs.forEach(input => {
        input.addEventListener('input', function() {
            const label = this.closest('.form-group').querySelector('label')
            
            if (this.value !== originalValues[this.name]) {
                this.setAttribute('data-modified', 'true')
                
                
                if (!label.querySelector('.status-indicator')) {
                    const indicator = document.createElement('span')
                    indicator.className = 'status-indicator status-modified'
                    indicator.title = 'Modified'
                    label.appendChild(indicator)
                }
            } else {
                this.removeAttribute('data-modified')
                
                
                const indicator = label.querySelector('.status-indicator')
                if (indicator) {
                    indicator.remove()
                }
            }
        })
    })


    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.style.borderColor = '#e74c3c'
            } else {
                this.style.borderColor = '#27ae60'
            }
        })
    })


    const entryPrice = document.getElementById('prix_A')
    const exitPrice = document.getElementById('prix_B')
    const lotSize = document.getElementById('Lot')

    function calculatePnL() {
        const entry = parseFloat(entryPrice.value) || 0
        const exit = parseFloat(exitPrice.value) || 0
        const lot = parseFloat(lotSize.value) || 0
        
        if (entry > 0 && exit > 0 && lot > 0) {
            const pnl = (exit - entry) * lot
            const pnlPercentage = ((exit - entry) / entry) * 100
            
            
            console.log(`P&L: ${pnl.toFixed(2)} (${pnlPercentage.toFixed(2)}%)`)
        }
    }
    [entryPrice, exitPrice, lotSize].forEach(input => {
        input.addEventListener('input', calculatePnL)
    })
})