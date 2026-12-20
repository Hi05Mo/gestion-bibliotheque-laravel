
const API_URL = 'http://127.0.0.1:8000/api/livres';

// Afficher les livres dans le tableau
function afficherLivres(livres) {
    const tableau = document.getElementById('livresTable');

    tableau.innerHTML = '';

    livres.forEach(livre => {
        const ligne = document.createElement('tr');

        [livre.id, livre.titre, livre.auteur, livre.prix, livre.quantite].forEach(valeur => {
            const cellule = document.createElement('td');
            cellule.textContent = valeur;
            ligne.appendChild(cellule);
        });

       const actions = document.createElement('td');

const btnModifier = document.createElement('button');
btnModifier.textContent = 'Modifier';
btnModifier.className = 'btn btn-warning btn-sm';

btnModifier.addEventListener('click', function() {
    document.getElementById('livreId').value = livre.id;
    document.getElementById('titre').value = livre.titre;
    document.getElementById('auteur').value = livre.auteur;
    document.getElementById('prix').value = livre.prix;
    document.getElementById('quantite').value = livre.quantite;
});

actions.appendChild(btnModifier);

const btnSupprimer = document.createElement('button');
btnSupprimer.textContent = 'Supprimer';
btnSupprimer.className = 'btn btn-danger btn-sm ms-2';

btnSupprimer.addEventListener('click', async function() {
    if (confirm('Voulez-vous vraiment supprimer ce livre ?')) {
        
try {
    const response = await fetch(`${API_URL}/${livre.id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json'
        }
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || 'Erreur lors de la suppression');
    }

    document.getElementById('message').textContent = result.message;
    document.getElementById('message').className = 'alert alert-success';

    chargerLivres();

} catch (error) {
    document.getElementById('message').textContent = error.message;
    document.getElementById('message').className = 'alert alert-danger';
}
    }
});

actions.appendChild(btnSupprimer);

ligne.appendChild(actions);

        tableau.appendChild(ligne);
    });
}

// Récupérer les livres depuis l'API
async function chargerLivres() {
    try {
        const response = await fetch(API_URL, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Erreur lors du chargement des livres');
        }

        const livres = await response.json();

        afficherLivres(livres);

    } catch (error) {
        document.getElementById('message').textContent =
            'Impossible de charger les livres.';
    }
}

// Charger les livres au démarrage
chargerLivres();


// Ajouter un livre
document.getElementById('livreForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const livre = {
        titre: document.getElementById('titre').value,
        auteur: document.getElementById('auteur').value,
        prix: document.getElementById('prix').value,
        quantite: document.getElementById('quantite').value
    };

    try {
        const response = await fetch(document.getElementById('livreId').value
        ? `${API_URL}/${document.getElementById('livreId').value}`
        : API_URL, {
            method: document.getElementById('livreId').value ? 'PUT' : 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(livre)
        });

        const result = await response.json();

        if (!response.ok) {
            const erreur = result.errors
                ? Object.values(result.errors).flat()[0]
                : result.message;

            throw new Error(erreur || 'Erreur lors de l’ajout');
        }

        document.getElementById('message').textContent = result.message;
        document.getElementById('message').className = 'alert alert-success';

        this.reset();

        chargerLivres();

    } catch (error) {
        document.getElementById('message').textContent = error.message;
        document.getElementById('message').className = 'alert alert-danger';
    }
});
