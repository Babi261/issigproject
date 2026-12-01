const prevBtns = document.querySelectorAll(".btn-prev")
const nextBtns = document.querySelectorAll(".btn-next")
const progress = document.getElementById("progress")
const formSteps = document.querySelectorAll(".form-step")

let formStepsNum = 0;

alert("gfdgdgfdfgdg")


nextBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
        formStepsNum++;
        updateFormSteps();
    });
});

function updateFormSteps(){
    // formSteps[formStepsNum].classList.add("form-step-active");
    formSteps[formStepsNum].classList.add("form-step-active");
}
