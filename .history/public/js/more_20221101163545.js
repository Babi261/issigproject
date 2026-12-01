
function voir01() {
    var x = document.getElementById("more01");
    var y = document.getElementById("voirplus");

    if (x.style.display === "none") {
        x.style.display = "block";
        y.textContent = 'VOIR MOINS';
    } else {
        x.style.display = "none";
        y.textContent = 'VOIR PLUS';
    }
}

// function voir02() {
//     var x = document.getElementById("more02");
//     var y = document.getElementById("voirplus02");

//     if (x.style.display === "none") {
//         x.style.display = "block";
//         y.textContent = 'MASQUER';
//     } else {
//         x.style.display = "none";
//         y.textContent = 'VOIR SUR MAP';
//     }
// }
