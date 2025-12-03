var xmr = new XMLHttpRequest()
xmr.open("GET","selectDB.php")
var jour_b = []
var tr_trading = []
var total_tr = 0
var profit = 0
var loss = 0
var prix = 0
var N = 0
xmr.onload = function(){
    if(xmr.status ===200){
        let data = JSON.parse(xmr.responseText)
        
        date = data.sort((a, b) => {
            const dateA = new Date(a.date_trading)
            const dateB = new Date(b.date_trading)
            return dateA - dateB
        })
        var parent = document.getElementById("parent")
        data.forEach(element => {
            var tr = document.createElement("tr")
            var date_j = new Date(element.date_trading)
            var jour = date_j.getDay()
            var prons = (((element.prix_B-element.prix_A)/element.prix_A)*100).toFixed(2)
            var jour_tr = ""
            switch(jour){
                case 0:
                    jour_tr = "Sunday"
                    break
                case 1:
                    jour_tr = "Monday"
                    break
                case 2:
                    jour_tr = "Tuesday"
                    break
                case 3:
                    jour_tr = "Wednesday"
                    break
                case 4:
                    jour_tr = "Thursday"
                    break
                case 5:
                    jour_tr = "Friday"
                    break
                case 6:
                    jour_tr = "Saturday"
                    break

            }
            jour_b.push(jour_tr+" "+(date_j.getMonth()+1)+"/"+date_j.getDate())
            if(N===0){
                tr_trading.push(element.prix_A)
                jour_b.push(jour_tr+" "+(date_j.getMonth()+1)+"/"+date_j.getDate())
            }
            tr_trading.push(element.prix_B)
            if(prons>0){
                var pr = "profit"
                profit +=1
            }else{
                var pr = "loss"
                loss+=1
            }
            if(element.pip>0){
                pip = "profit"
            }else{
                pip = "loss"
            }

           console.log(element.id_trading)
            
            tr.innerHTML = `
                <td>${jour_tr}</td>
                <td>${element.date_trading}</td>
                <td>${element.nom_trading}</td>
                <td>${element.prix_A}</td>
                <td>${element.prix_B}</td>
                <td><spam class="${pr}">${prons}%</spam></td>
                <td>${element.lot}</td>
                <td><spam class="${pip}">${element.pip}</spam></td>
                <td><span class="session-badge">${element.nom_session}</span></td>
                <td>
                    <a href = "modifier.php?id=${element.id_trading}" style="text-decoration: none;">
                        <button class="btn btn-view btn-sm" s>✏️</button>
                    </a>
                    <button onclick ="supprimer(${element.id_trading})" class="btn btn-delete btn-sm" ">🗑️</button>
                </td>
            `   
            if(prons>0){
                tr.className = "green"
            }
            else{
                tr.className = "red"
            }
            parent.prepend(tr)
            total_tr+=1
            prix = element.prix_B
            
            N++
        });
    
    }else if (data.success === false) {
    alert(data.message)
    window.location.href = "page1.php"
    return
}

    document.getElementById("totalTrades").innerHTML = total_tr 
    document.getElementById("profitableTrades").innerHTML = profit
    document.getElementById("losingTrades").innerHTML = loss
    var total = ((profit/total_tr)*100).toFixed(2)
    if(isNaN(total)){
        total = 0
    } 
    document.getElementById("winRate").innerHTML = total+"%"

}
xmr.send()
function supprimer(id){
    let reponse = confirm("Are you sure you want to delete this?");

    if (reponse) {
        window.location.href = `Delete.php?id=${id}`
    }
}
document.getElementById("chart").onclick = function () {
    fetch("storeData.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            jour_b: jour_b,
            tr_trading: tr_trading
        })
    })
    .then(response => {
        if (response.ok) {
            window.location.href = "mibyan.php";
        } else {
            alert("Failed to store data.");
        }
    })
    .catch(error => {
        console.error("Error:", error)
    })
}


const btnAjouter = document.getElementById("ajouter")
if (btnAjouter) {
    btnAjouter.onclick = function(){
        window.location.href = `Ajouter.php?prix=${encodeURIComponent(prix)}`
    }
}
document.getElementById("dec").addEventListener("click",()=> {
    window.location.href = "deconnection.php"
})

