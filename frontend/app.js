
const API_URL = "http://127.0.0.1:8000/api/livres";

async function chargerLivres() {
    try {
        const response = await fetch(API_URL, {
            headers: {
                "Accept": "application/json"
            }
        });

        const livres = await response.json();

        const tableau = document.getElementById("livresTable");
        tableau.innerHTML = "";

        livres.data.forEach(livre => {
            tableau.innerHTML += `
                <tr>
                    <td>${livre.id}</td>
                    <td>${livre.titre}</td>
                    <td>${livre.auteur}</td>
                    <td>${livre.prix}</td>
                    <td>${livre.quantite}</td>
                    <td>
                        <button class="btn btn-warning btn-sm"
                            onclick="modifierLivre(${livre.id})">
                            Modifier
                        </button>

                        <button class="btn btn-danger btn-sm"
                            onclick="supprimerLivre(${livre.id})">
                            Supprimer
                        </button>
                    </td>
                </tr>
            `;
        });

    } catch (error) {
        console.error(error);
    }
}

chargerLivres();

document.getElementById("livreForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const livre = {
        titre: document.getElementById("titre").value,
        auteur: document.getElementById("auteur").value,
        prix: document.getElementById("prix").value,
        quantite: document.getElementById("quantite").value
    };

    const response = await fetch(API_URL, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(livre)
    });

    if (response.ok) {
        alert("Livre ajouté avec succès !");
        this.reset();
        chargerLivres();
    } else {
        alert("Erreur : vérifiez les informations saisies.");
    }
});

async function modifierLivre(id) {
    const titre = prompt("Nouveau titre :");
    if (titre === null) return;

    const auteur = prompt("Nouvel auteur :");
    if (auteur === null) return;

    const prix = prompt("Nouveau prix :");
    if (prix === null) return;

    const quantite = prompt("Nouvelle quantité :");
    if (quantite === null) return;

    const livre = {
        titre: titre,
        auteur: auteur,
        prix: prix,
        quantite: quantite
    };

    const response = await fetch(`${API_URL}/${id}`, {
        method: "PUT",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(livre)
    });

    if (response.ok) {
        alert("Livre modifié avec succès !");
        chargerLivres();
    } else {
        alert("Erreur : vérifiez les informations saisies.");
    }
}


async function supprimerLivre(id) {
    if (confirm("Voulez-vous vraiment supprimer ce livre ?")) {

        const response = await fetch(`${API_URL}/${id}`, {
            method: "DELETE",
            headers: {
                "Accept": "application/json"
            }
        });

        if (response.ok) {
            alert("Livre supprimé avec succès !");
            chargerLivres();
        } else {
            alert("Erreur lors de la suppression.");
        }
    }
}
