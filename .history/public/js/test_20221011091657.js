var req = new XMLHttpRequest();

req.open("GET","voirplan",true);
req.send();

req.onreadystatechange = function() {
    if(req.readyState == 4 &&  req.status == 200){
        var obj = JSON.parse(req.responseText);
        console.log(obj)
    };
}


// var test  = document.getElementById("lat").value;

// console.log(test);


// var coords = 
// console.log(test[1]);
// const listeparcours = JSON.parse(test);

// for (ex in test) {

// }

// for(let i = 0; i < test.length; i++) {
//     console.log(test[i]);
// }
