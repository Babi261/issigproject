<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="cssform/formstyle.css">
    {{-- <script src="cssform/formscript.js"></script> --}}

    <script>
        const prevBtns = document.querySelectorAll(".btn-prev")
const nextBtns = document.querySelectorAll(".btn-next")
const progress = document.getElementById("progress")
const formSteps = document.querySelectorAll(".form-step")

let formStepsNum = 0;

nextBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
        formStepsNum++;
        updateFormSteps();
    });
});

function updateFormSteps(){
    formSteps[formStepsNum].classList.add("form-step-active");
}
    </script>
    <title>PAOSITRA</title>
</head>
<body>
    <form action="" method="post" class="form">
        <h1 class="text-center">Dépot courrier</h1>

        <div class="progressbar">

            <div class="progress" id="progress"></div>
            <div class="progress-step progress-step-active" data-title="Courrier"></div>
            <div class="progress-step" data-title="Expediteur"></div>
            <div class="progress-step" data-title="Déstinataire"></div>
            <div class="progress-step" data-title="Agence"></div>
        </div>

        <div class="form-step form-step-active">
            <div class="input-group">
                <label for="">Réference</label>
                <input type="text" name="ref" id="ref">
            </div>
            <div class="input-group">
                <label for="">Type</label>
                <input type="text" name="type" id="type">
            </div>
            <div class="input-group">
                <label for="">Poids</label>
                <input type="text" name="type" id="type">
            </div>
            <div class="">
                <a href="" class="btn btn-next width-50 ml-auto">Suivant</a>
            </div>
        </div>


        <div class="form-step">
            <div class="input-group">
                <label for="">Nom éxpéditeur</label>
                <input type="text" name="nomexp" id="nomexp">
            </div>
            <div class="input-group">
                <label for="">Numéro</label>
                <input type="number" name="numeroexp" id="numeroexp">
            </div>
            <div class="input-group">
                <label for="">Adresse</label>
                <input type="text" name="adresseexp" id="adresseexp">
            </div>
            <div class="btns-group">
                <a href="" class="btn btn-prev">Précedent</a>
                <a href="" class="btn btn-next">Suivant</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group">
                <label for="">Nom déstinataire</label>
                <input type="text" name="nomdes" id="nomdes">
            </div>
            <div class="input-group">
                <label for="">Numéro</label>
                <input type="number" name="numerodes" id="numerodes">
            </div>
            <div class="input-group">
                <label for="">Adresse</label>
                <input type="text" name="adressedes" id="adressedes">
            </div>
            <div class="btns-group">
                <a href="" class="btn btn-prev">Précedent</a>
                <a href="" class="btn btn-next">Suivant</a>
            </div>
        </div>


        <div class="form-step">
            <div class="input-group">
                <label for="">Agence de dépot</label>
                <input type="text" name="agencedep" id="agencedep">
            </div>
            <div class="input-group">
                <label for="">Agence de déstination</label>
                <input type="text" name="agencedes" id="agencedes">
            </div>
            <div class="btns-group">
                <a href="" class="btn btn-prev">Précedent</a>
                <input type="submit" value="Valider" class="btn">
            </div>
        </div>


    </form>
</body>
</html>