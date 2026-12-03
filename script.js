
// KARANLIK MOD

const themeButton = document.getElementById("themeButton");

themeButton.addEventListener("click", function () {

    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        themeButton.textContent = "Aydınlık Mod";
    } else {
        themeButton.textContent = "Karanlık Mod";
    }

});


// MOBİL MENÜ

const menuButton = document.getElementById("menuButton");
const navLinks = document.querySelector(".nav-links");

menuButton.addEventListener("click", function () {

    navLinks.classList.toggle("active");

    const menuOpen = navLinks.classList.contains("active");

    menuButton.setAttribute("aria-expanded", menuOpen);

});


// MENÜ LİNKLERİNE TIKLANDIĞINDA MENÜYÜ KAPAT

const menuItems = document.querySelectorAll(".nav-links a");

menuItems.forEach(function (item) {

    item.addEventListener("click", function () {

        navLinks.classList.remove("active");
        menuButton.setAttribute("aria-expanded", "false");

    });

});



// İLETİŞİM FORMU KONTROLÜ

const contactForm = document.getElementById("contactForm");
const formMessage = document.getElementById("formMessage");

contactForm.addEventListener("submit", function (event) {

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const message = document.getElementById("message").value.trim();

    // E-posta formatı kontrolü
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Boş alan kontrolü
    if (!name || !email || !subject || !message) {

        event.preventDefault();

        formMessage.textContent = "Lütfen bütün alanları doldurun.";
        formMessage.style.color = "red";

    }

    // E-posta kontrolü
    else if (!emailPattern.test(email)) {

        event.preventDefault();

        formMessage.textContent = "Lütfen geçerli bir e-posta adresi girin.";
        formMessage.style.color = "red";

    }

    else {

        formMessage.textContent = "Formunuz gönderiliyor...";
        formMessage.style.color = "green";

    }

});

});
