var searchImg = document.getElementById("searchImg");

function search(){
    const search = document.querySelector(".search");
    let searchVal = search.value;

    location.replace(`https://kubistma21.mp.spse-net.cz/index.php?search=${searchVal}`);
}

function search2(){
    const search2 = document.querySelector(".search2");
    let cat = document.querySelector(".categ").value;
    let searchVal2 = search2.value;

    location.replace(`https://kubistma21.mp.spse-net.cz/categorySelectedIndex.php?cat=${cat}&search=${searchVal2}`);
}

const rangeInput = document.querySelectorAll(".range-input input"),
priceInput = document.querySelectorAll(".price-input input"),
range = document.querySelector(".slider .progress");
const bublina = document.querySelector(".bublina");
const registrat = document.querySelector(".registrat");
const loginat = document.querySelector(".loginat");
const kupBtns = document.querySelectorAll(".cart-button");
const hiddenIds = document.querySelectorAll(".hiddenId");
const errorHlaska = document.querySelector(".errorHlaska");
const errorHlaska2 = document.querySelector(".errorHlaska2");

kupBtns.forEach((btn, index) => {
    btn.addEventListener("click", function () {
        let id = hiddenIds[index].value;
        updateBublina();
        window.location.replace("https://stackoverflow.com");
        fetch("async_form.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "idProd" + id
        });

});
});

bublina.addEventListener("click", function(){
    location.href = 'cart.php';
})
        const prihlasitBtn = document.querySelector(".prihlasitBtn");
        const registerBtn = document.querySelector(".registerBtn");

        prihlasitBtn.addEventListener("click", function(){
            let email = document.querySelector(".email").value;
            let password = document.querySelector(".password").value;
        
            fetch("async_form.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "email1=" + encodeURIComponent(email) + "&password1=" + encodeURIComponent(password)
            })
            .then(response => response.text()) // Ověřte odpověď jako text
            .then(text => {
                //console.log("Server odpověď:", text);
                try {
                    const data = JSON.parse(text); // Pokusíme se ručně zpracovat JSON
                    if (data.success) {
                        location.reload();
                    } else {
                        if(data.message == "banned"){
                            location.reload();
                        }
                        else{
                            errorHlaska.innerHTML = data.message;
                        }
                    }
                } catch (error) {
                    console.error("Chyba při parsování JSON odpovědi:", error);
                }
            })
            .catch(error => {
                console.error("Došlo k chybě při odesílání formuláře:", error);
            });
        });

        registerBtn.addEventListener("click", function(){
            let name = document.querySelector(".name").value;
            let lastname = document.querySelector(".lastname").value;
            let email2 = document.querySelector(".email2").value;
            let password2 = document.querySelector(".password1").value;
            let password3 = document.querySelector(".password2").value;

            fetch("async_form.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "name=" + encodeURIComponent(name) + 
                      "&lastname=" + encodeURIComponent(lastname) + 
                      "&email2=" + encodeURIComponent(email2) + 
                      "&password2=" + encodeURIComponent(password2) + 
                      "&password3=" + encodeURIComponent(password3)
            })
            .then(response => response.json()) // Očekáváme JSON odpověď
            .then(data => {
                //console.log("Server odpověď:", data);
                if (data.success) {
                    location.reload();
                } else {
                    errorHlaska2.innerHTML = data.message;
                }
            })
            .catch(error => {
                console.error("Došlo k chybě při odesílání formuláře:", error);
            })
        })

        document.querySelectorAll('.sub-item').forEach(item => {
            item.addEventListener('click', function() {
                const link = this.querySelector('a'); // Najde <a> uvnitř .sub-item
                if (link) {
                    window.location.href = link.href; // Přesměruje na URL
                }
            });
        });      

let priceGap = 1000;
priceInput.forEach(input =>{
    input.addEventListener("input", e =>{
        let minPrice = parseInt(priceInput[0].value),
        maxPrice = parseInt(priceInput[1].value);
        
        if((maxPrice - minPrice >= priceGap) && maxPrice <= rangeInput[1].max){
            if(e.target.className === "input-min"){
                rangeInput[0].value = minPrice;
                range.style.left = ((minPrice / rangeInput[0].max) * 100) + "%";
            }else{
                rangeInput[1].value = maxPrice;
                range.style.right = 100 - (maxPrice / rangeInput[1].max) * 100 + "%";
            }
        }
    });
});

rangeInput.forEach(input =>{
    input.addEventListener("input", e =>{
        let minVal = parseInt(rangeInput[0].value),
        maxVal = parseInt(rangeInput[1].value);
        if((maxVal - minVal) < priceGap){
            if(e.target.className === "range-min"){
                rangeInput[0].value = maxVal - priceGap
            }else{
                rangeInput[1].value = minVal + priceGap;
            }
        }else{
            priceInput[0].value = minVal;
            priceInput[1].value = maxVal;
            range.style.left = ((minVal / rangeInput[0].max) * 100) + "%";
            range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";
        }
        let minPrice = document.getElementById("minPrice").value;
    let maxPrice = document.getElementById("maxPrice").value;
    
    if(document.getElementById("filterLink") == null){
        let filterLinkCat = document.getElementById("filterLinkCat");
        let cat = document.getElementById("catId").value;
        filterLinkCat.href = `categorySelectedIndex.php?cat=${cat}&filtr=4&max=${maxPrice}&min=${minPrice}`;
    }
    else{
        let filterLink = document.getElementById("filterLink");
    
        filterLink.href = `index.php?filtr=4&max=${maxPrice}&min=${minPrice}`;
    }
    });
});

const popupbox = document.getElementById('popupbox');
loginat.style.borderBottom = "3px solid #9B55CA";
registrat.style.borderBottom = "none";
function loginShow(){
    popupbox.classList.toggle("active");
    document.getElementById('popupbox').style.opacity="100%";
    document.getElementById('popupbox').style.visibility="visible";
    document.getElementById('main').style.filter="blur(3px)";
    document.body.style.backgroundColor = "rgb(0,0,0,0.25)";
    document.getElementById('header').style.filter="blur(3px)";
}

function loginHide(){
    document.getElementById('popupbox').style.visibility="hidden";
    document.getElementById('popupbox').style.opacity="0"; 
    document.getElementById('main').style.filter="blur(0)";
    document.getElementById('header').style.filter="blur(0)";
    document.body.style.backgroundColor = "#fff";
}

const formLogin = document.getElementById('loginForm');
const formRegister = document.getElementById('registerForm');

function loginForm(){
    formLogin.style.display = "flex";
    formRegister.style.display = "none";
    loginat.style.borderBottom = "3px solid #9B55CA";
    registrat.style.borderBottom = "none";
}

function registerForm(){
    formLogin.style.display = "none";
    formRegister.style.display = "flex";
    loginat.style.borderBottom = "none";
    registrat.style.borderBottom = "3px solid #9B55CA";
}


let stars = 
    document.getElementsByClassName("star");
let stars2 = document.getElementsByClassName("star2");
let stars3 = document.getElementsByClassName("star3");
let output = 
    document.getElementById("output");
let hvezdy = 
    document.getElementById("hvezdy");
let hvezd = 
    document.getElementById("hvezd");
 
// Funtion to update rating
function gfg(n) {
    remove();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars[i].className = "star " + cls;
    }
    output.innerText = "Hodnocení: " + n + "/5";
    hvezdy.value = n;
}

function gfg2(n) {
    remove2();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars2[i].className = "star2 " + cls;
    }
    output.innerText = "Hodnocení: " + n + "/5";
    hvezd.value = n;
}

function gfg3(n) {
    let stars3 = document.getElementsByClassName("star3");
    let hvezdy = 
    document.getElementById("hvezdy");
    remove3();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars3[i].className = "star3 " + cls;
    }
    hvezdy.value = n;
}

 
// To remove the pre-applied styling
function remove() {
    let i = 0;
    while (i < 5) {
        stars[i].className = "star";
        i++;
    }
}

function remove2() {
    let i = 0;
    while (i < 5) {
        stars2[i].className = "star2";
        i++;
    }
}

function remove3() {
    let i = 0;
    while (i < 5) {
        stars3[i].className = "star3";
        i++;
    }
}

function validateInput(input) {
    let min = parseInt(input.min, 10);
    let max = parseInt(input.max, 10);
    let value = parseInt(input.value, 10);

    if (value > max) {
        input.value = max;
    }
    if(value < min){
        input.value = min;
    }
    if(isNaN(value)){
        input.value = max-min;
    }

    let minPrice = document.getElementById("minPrice").value;
    let maxPrice = document.getElementById("maxPrice").value;

    if(document.getElementById("filterLink") != null){
        let filterLink = document.getElementById("filterLink");
        filterLink.href = `index.php?filtr=4&max=${maxPrice}&min=${minPrice}`;
    }
    if(document.getElementById("filterLinkCat") != null){
        let filterLinkCat = document.getElementById("filterLinkCat");
        let cat = document.getElementById("catId").value;
        filterLinkCat.href = `categorySelectedIndex.php?cat=${cat}&filtr=4&max=${maxPrice}&min=${minPrice}`;
    }


}

