document.addEventListener("DOMContentLoaded", function () {
  document.getElementById('reservationForm').addEventListener('submit', function(e) {
    e.preventDefault(); // empêcher la soumission classique

    const confirmation = confirm("Êtes-vous sûr de vouloir envoyer cette réservation ?");
    if (!confirmation) return;

    const form = e.target;
    const formData = new FormData(form);

    fetch(window.location.href, {
      method: 'POST',
      body: formData
    })
    .then(response => {
      if (!response.ok) throw new Error("Erreur lors de la réservation.");
      return response.text();
    })
    .then(data => {
      alert("✅ Réservation envoyée avec succès ! Merci pour votre confiance.");
      form.reset();

      // ✅ Fermer le modal après succès
      const modal = bootstrap.Modal.getInstance(document.getElementById('reservationModal'));
      if (modal) modal.hide();
    })
    .catch(error => {
      document.getElementById('message').innerHTML = `
        <div class="alert alert-danger">
          ❌ Une erreur est survenue. Veuillez réessayer.
        </div>
      `;
    });
  });
});
function updateRoomDetails() {
  const select = document.getElementById("chambre_id");
  const selected = select.options[select.selectedIndex];
  document.getElementById("room_name").value = selected.dataset.nom || "";
  document.getElementById("room_price").value = selected.dataset.prix || "";};
   
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('reservationModal');
  const chambreIdInput = document.getElementById('chambreIdInput');
  const roomNameInput = document.getElementById('roomNameInput');
  const roomPriceInput = document.getElementById('roomPriceInput');

  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    chambreIdInput.value = button.getAttribute('data-id');
    roomNameInput.value = button.getAttribute('data-room');
    roomPriceInput.value = button.getAttribute('data-price');
  });
});


  document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("reservationFormm");

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // Empêche le rechargement de la page

    const formData = new FormData(form);

    fetch("", {
      method: "POST",
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      alert("✅ Merci pour votre message !");
      form.reset(); // Réinitialise les champs du formulaire
    })
    .catch(error => {
      alert("❌ Une erreur est survenue. Veuillez réessayer.");
      console.error("Erreur:", error);
    });
  });
});