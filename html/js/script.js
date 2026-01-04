console.log(
    "[back‑to‑top] file executed   DOM readyState =",
    document.readyState
);

/* === Dropdown custom: primul click = deschide, al 2‑lea = navighează === */
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("aboutToggle");
    const menu = document.getElementById("aboutMenu");
    if (!toggle || !menu) return;

    toggle.addEventListener("click", (e) => {
        const isOpen = menu.classList.contains("show");

        if (!isOpen) {
            // ► prima apăsare
            e.preventDefault(); // oprește navigarea
            menu.classList.add("show"); // arată dropdown
            toggle.setAttribute("aria-expanded", "true");
        }
        // ► dacă e deja deschis, nu mai prevenim – browserul merge la link
    });

    // click oriunde altundeva -> închide
    document.addEventListener("click", (e) => {
        if (!toggle.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove("show");
            toggle.setAttribute("aria-expanded", "false");
        }
    });
});

/* === Ceas + dată în timp real ============================== */
document.addEventListener("DOMContentLoaded", () => {
    const clock = document.getElementById("liveClock");
    if (!clock) return; // pe paginile fără element, ieșim

    /* Funcție helper – completează cu 0 dacă e o singură cifră */
    const z = (n) => n.toString().padStart(2, "0");

    function updateClock() {
        const now = new Date();
        const date = now.toLocaleDateString("ro-RO"); // ex. 24.05.2025
        const time = `${z(now.getHours())}:${z(now.getMinutes())}:${z(
            now.getSeconds()
        )}`;
        clock.textContent = `${date}  •  ${time}`;
    }

    updateClock(); // afişează imediat
    const clockInterval = setInterval(updateClock, 1000); // 1 s

    /* Demonstraţie: opreşte ceasul după 10 minute */
    const stopTimer = setTimeout(() => {
        clearInterval(clockInterval); // nu mai actualizăm
        clock.style.opacity = 0.5; // vizual “închis”
        clock.title = "Actualizarea automată a fost oprită după 10 minute";
    }, 10 * 60 * 1000); // 10 min în milisecunde
});

/* === Carusel controlat cu setInterval / clearInterval ============ */
document.addEventListener("DOMContentLoaded", () => {
    const el = document.getElementById("heroCarousel");
    if (!el) return;

    /* Iniţializează caruselul fără autoplay */
    const bsCarousel = new bootstrap.Carousel(el, {
        interval: false,
        ride: false,
    });

    /* Funcţie helper – porneşte ciclarea la 3 s */
    const start = () => setInterval(() => bsCarousel.next(), 4000);
    let timer = start();
    let running = true; // starea curentă

    /* Toggle Play / Pause la CLICK pe imagine */
    el.addEventListener("click", () => {
        if (running) {
            // -> PAUSE
            clearInterval(timer);
            bsCarousel.pause();
        } else {
            // -> PLAY
            timer = start();
            bsCarousel.cycle();
        }
        running = !running;
    });

    /* Demonstraţie: opreşte automat după 5 minute (opţional) */
    setTimeout(() => {
        if (running) {
            clearInterval(timer);
            bsCarousel.pause();
            running = false;
        }
    }, 5 * 60 * 1000);
});

/* === VALIDARE FORMULAR CONTACT + alert simplu ================ */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    if (!form) return; // nu suntem pe Contact.html

    form.addEventListener("submit", (e) => {
        /* 1. Regulă custom: mesaj ≥10 caractere */
        const msg = form.message;
        if (msg.value.trim().length < 10) {
            msg.classList.add("is-invalid");
        }

        /* 2. Dacă există câmp nevalid – opreşte submit */
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        } else {
            /* ———  TOATE câmpurile sunt corecte  ——— */
            e.preventDefault(); // ✦ nu trimitem la server
            alert("Mesaj trimis cu succes!"); // ✦ alertă simplă
            form.reset(); // ✦ golim câmpurile
            form.classList.remove("was-validated");
            // dacă vrei să păstrezi verdele Bootstrap după reset, comentează linia de mai sus
            return; // ieşim, nu intrăm în was‑validated
        }

        /* 3. Bootstrap: colorează câmpurile roşu/verde */
        form.classList.add("was-validated");
    });

    /* 4. Scoate is-invalid la corectare */
    form.addEventListener("input", (ev) => {
        const el = ev.target;
        if (el.classList.contains("is-invalid") && el.checkValidity()) {
            el.classList.remove("is-invalid");
        }
    });
});

/* === DARK‑MODE cu auto‑switch zi/noapte + preferință ========= */
document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("themeToggle");
    const prefers = localStorage.getItem("theme"); // "light" | "dark" | null

    /* 1. Aplicăm tema la pornire */
    if (prefers) {
        setTheme(prefers); // utilizatorul alege → prioritar
    } else {
        setTheme(autoTheme()); // altfel, hotărâm după oră
    }

    /* 2. Buton manual */
    toggleBtn.addEventListener("click", () => {
        const mode = document.body.classList.contains("dark-mode")
            ? "light"
            : "dark";
        setTheme(mode);
        localStorage.setItem("theme", mode); // salvăm alegerea
    });

    /* 3. Verificăm la fiecare oră dacă NU există preferință salvată */
    setInterval(() => {
        if (!localStorage.getItem("theme")) {
            setTheme(autoTheme());
        }
    }, 60 * 60 * 1000); // 1 oră

    /* ===== Helper Functions =================================== */
    function autoTheme() {
        const hour = new Date().getHours(); // 0‑23
        return hour >= 7 && hour < 20 ? "light" : "dark";
    }

    function setTheme(mode) {
        document.body.classList.toggle("dark-mode", mode === "dark");
        toggleBtn.innerHTML =
            mode === "dark"
                ? '<i class="bi bi-sun"></i>' // afișează “soare”
                : '<i class="bi bi-moon"></i>'; // afișează “lună”
    }
});
