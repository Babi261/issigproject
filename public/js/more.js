
function voir01() {
    var x = document.getElementById("more01");
    var y = document.getElementById("voirplus");

    if (x.style.display === "none") {
        x.style.display = "block";
        y.textContent = 'VOIR MOINS';
        y.innerHTML = '<i class="bi bi-eye-slash-fill"></i> <b>VOIR MOINS</b>';
        
        
    } else {
        x.style.display = "none";
        y.textContent = 'VOIR PLUS';
        y.innerHTML = '<i class="bi bi-eye-fill"></i> <b>VOIR PLUS</b>';
    }
}