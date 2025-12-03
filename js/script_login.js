var email = document.getElementById("email")
var pwd = document.getElementsByClassName("password")
var box = document.getElementsByClassName("box")



const tests = (event)=>{
    event.preventDefault()
    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
    if(!regex.test(email.value)){
        alert("email ne correct pas")
        return
    }
    const password = pwd[0]
    fetch('/trading/verify_password.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `email=${encodeURIComponent(email.value)}&password=${encodeURIComponent(password.value)}`
    })
    .then(response => response.json())
    .then(data => { 
        if(data.success){
            window.location.href = `index.php`
        } else {
            alert("Email or password incorrect")
        }
    })
    .catch(error => console.error('Error:', error))
}
for (const i of box) {
    
    i.addEventListener('click', () => {
            if(i.checked){ 
                for(const i of pwd){
                    i.type="text"
                }
            } else {
                for(const i of pwd){
                    i.type="password"
                }
            }
        }

    )
}
function showLogin() {
    document.getElementById('loginForm').classList.add('active')
    document.getElementById('registerForm').classList.remove('active')
    document.querySelectorAll('.toggle-btn')[0].classList.add('active')
    document.querySelectorAll('.toggle-btn')[1].classList.remove('active')
}

function showRegister() {
    document.getElementById('registerForm').classList.add('active')
    document.getElementById('loginForm').classList.remove('active')
    document.querySelectorAll('.toggle-btn')[1].classList.add('active')
    document.querySelectorAll('.toggle-btn')[0].classList.remove('active')
}


function handleRegister(event) {
    event.preventDefault()
    const form = event.target
    const password = form.querySelector('input[name="password"]').value
    const confirmPassword = form.querySelector('input[placeholder="Confirmer le mot de passe"]').value
    var name = document.getElementById("name").value
    var email = document.getElementById("email1").value

    const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/

    if(!regex.test(email)){
        alert("email ne correct pas")
        return
    }

    if (password !== confirmPassword) {
        alert('Les mots de passe ne correspondent pas')
        return
    }
    fetch('/trading/create_compte.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}&name=${encodeURIComponent(name)}`
    })
    .then(response => response.json())
    .then(data => { 
        if (data.success) {
            window.location.href = `login.php`
        } else {
            alert(data.message || "Erreur lors de l'inscription")
        }

    })
    .catch(error => console.error('Error:', error))
}

document.querySelectorAll('input[type="text"], input[type="password"], input[type="email"]').forEach(input => {
    input.addEventListener('focus', function() {
    this.style.transform = 'scale(1.02)'
    });
    
    input.addEventListener('blur', function() {
    this.style.transform = 'scale(1)'
    });
});