(function () {
  const params = new URLSearchParams(window.location.search);
  const hotel = params.get("hotel");
  const city = params.get("city");

  const hotelField = document.getElementById("hotel");
  const messageField = document.getElementById("message");

  if (!hotelField && !messageField) {
    return;
  }

  const knownHotels = new Set(["Hotel Carthage Palace", "Sousse Beach Resort", "Sfax Premium Hotel", "Autre hotel"]);

  if (hotelField && hotel) {
    hotelField.value = knownHotels.has(hotel) ? hotel : "Autre hotel";
  }

  if (messageField && (hotel || city)) {
    const bookingText = hotel && city
      ? `Je souhaite reserver ${hotel} a ${city}. Merci de me contacter.`
      : hotel
        ? `Je souhaite reserver ${hotel}. Merci de me contacter.`
        : `Je souhaite reserver un sejour a ${city}. Merci de me contacter.`;

    if (!messageField.value.trim()) {
      messageField.value = bookingText;
    }
  }
})();
