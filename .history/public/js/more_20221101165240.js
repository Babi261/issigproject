function voir01() {
    var x = document.getElementById("more01");
    var y = document.getElementById("voirplus");

    if (x.style.display === "none") {
        alert('okokokok');
        x.style.display = "block";
        
        y.textContent = 'VOIR MOINS';
    } else {
        x.style.display = "none";
        y.textContent = 'VOIR PLUS';
    }
}

function voir02() {
    var ax = document.getElementById("more02");
    var ay = document.getElementById("voirplus02");

    if (ax.style.display === "none") {
        ax.style.display = "block";
        ay.textContent = 'MASQUER';
    } else {
        ax.style.display = "none";
        ay.textContent = 'VOIR SUR MAP';
    }
}
