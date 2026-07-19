let darkmode = localStorage.getItem('darkmode')
const themeSwitch = document.getElementById('theme-switch')

const enableDarkmode = () => {
    document.body.classList.add('darkmode')
    localStorage.setItem('darkmode','active')
}

const disableDarkmode = () => {
    document.body.classList.remove('darkmode')
    localStorage.setItem('darkmode',null)
}

if(darkmode === "active") enableDarkmode()

themeSwitch.addEventListener("click", () =>{
    darkmode = localStorage.getItem('darkmode')
    if (darkmode !== "active"){
        enableDarkmode()
    }
    else{
        disableDarkmode()
    }
})

const faqItems = document.querySelectorAll(".faq-item");

faqItems.forEach(item => {
    const question = item.querySelector(".question");

    question.addEventListener("click", () => {

        item.classList.toggle("active");

        const icon = item.querySelector(".icon");

        if (item.classList.contains("active")) {
            icon.textContent = "−";
        } else {
            icon.textContent = "+";
        }
    });
});

/*const questions = document.querySelectorAll(".question");
questions.forEach(question => {
    question.addEventListener("click", () => {
        const current = question.parentElement;
        const answer = current.querySelector(".answer");
        const icon = current.querySelector(".icon");

        document.querySelectorAll(".faq-item").forEach(item => {
            if(item !== current){
                item.querySelector(".answer").style.maxHeight = null;
                item.querySelector(".icon").textContent = "+";
            }
        });

        if(answer.style.maxHeight){
            answer.style.maxHeight = null;
            icon.textCOntent = "+";
        }
        else{
            answer.style.maxHeight = answer.scrollHeight + "px";
            icon.textContent = "-";
        }
    });
});*/