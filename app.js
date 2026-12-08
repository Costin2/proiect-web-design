const radacina = document.documentElement;
const temaSalvata = localStorage.getItem('tema');
if (temaSalvata) {
    radacina.dataset.theme = temaSalvata;
}

const btnTema = document.querySelector('#btn-tema');
if (btnTema) {
    btnTema.addEventListener('click', () => {
        const noua = radacina.dataset.theme === 'light' ? 'dark' : 'light';
        radacina.dataset.theme = noua;
        localStorage.setItem('tema', noua);
    });
}

const dialog = document.querySelector('#lightbox');
if (dialog) {
    const imgLb = dialog.querySelector('img');
    const capLb = dialog.querySelector('figcaption');
    document.querySelectorAll('.deschide-lightbox').forEach((img) => {
        img.style.cursor = 'zoom-in';
        img.addEventListener('click', () => {
            imgLb.src = img.src;
            imgLb.alt = img.alt;
            capLb.textContent = img.alt;
            dialog.showModal();
        });
    });
    const btnInchide = dialog.querySelector('#inchide-lb');
    if (btnInchide) {
        btnInchide.addEventListener('click', () => dialog.close());
    }
}

const formFiltre = document.querySelector('#filtre-colectie');
const grid = document.querySelector('#grid-exponate');
const stare = document.querySelector('#stare-colectie');

if (formFiltre && grid) {
    const incarca = async () => {
        const params = new URLSearchParams(new FormData(formFiltre));
        stare.textContent = 'Se încarcă...';
        try {
            const r = await fetch('api_exponate.php?' + params.toString());
            if (!r.ok) {
                throw new Error('HTTP ' + r.status);
            }
            const date = await r.json();

            grid.replaceChildren();
            if (date.length === 0) {
                stare.textContent = 'Nu s-au găsit exponate pentru criteriile alese.';
                return;
            }
            stare.textContent = `${date.length} exponate afișate.`;

            for (const ex of date) {
                const card = document.createElement('article');
                card.className = 'card';

                const img = document.createElement('img');
                img.src = ex.imagine;
                img.alt = ex.nume;

                const h3 = document.createElement('h3');
                h3.textContent = ex.nume;

                const p = document.createElement('p');
                p.textContent = `An: ${ex.an} | Origine: ${ex.origine}`;

                const a = document.createElement('a');
                a.href = `exponat.php?id=${ex.id}`;
                a.className = 'buton-neon';
                a.textContent = 'Detalii //';

                card.append(img, h3, p, a);
                grid.append(card);
            }
        } catch {
            stare.textContent = 'Eroare la încărcarea datelor. Încearcă din nou.';
        }
    };

    formFiltre.addEventListener('input', incarca);
    formFiltre.addEventListener('change', incarca);
}