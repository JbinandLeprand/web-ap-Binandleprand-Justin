// Sélection des éléments pour l'équipe Silent Vipers
const boutonSilentVipers = document.querySelector('#bouton-silent-vipers');
const detailsSilentVipers = document.querySelector('#details-silent-vipers');

boutonSilentVipers.addEventListener('click', function () {
    detailsSilentVipers.classList.toggle('cachee');

    if (details.classList.contains('cachee')) {
        bouton.textContent = 'Afficher les joueurs';
    } else {
        bouton.textContent = 'Masquer les joueurs';
    }
});
