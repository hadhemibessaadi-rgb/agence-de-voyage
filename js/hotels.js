const filterButtons = document.querySelectorAll(".filter-btn");
const hotelCards = document.querySelectorAll(".hotel-card");
const hotelEmpty = document.getElementById("hotelEmpty");

function updateHotelVisibility(city) {
  let visibleCount = 0;

  hotelCards.forEach((card) => {
    const isMatch = city === "all" || card.dataset.city === city;
    card.classList.toggle("hidden", !isMatch);

    if (isMatch) {
      visibleCount += 1;
    }
  });

  if (hotelEmpty) {
    hotelEmpty.classList.toggle("hidden", visibleCount > 0);
  }
}

filterButtons.forEach((button) => {
  button.addEventListener("click", () => {
    filterButtons.forEach((btn) => btn.classList.remove("active"));
    button.classList.add("active");
    updateHotelVisibility(button.dataset.filter);
  });
});

hotelCards.forEach((card) => {
  card.addEventListener("click", (event) => {
    if (event.target.closest(".hotel-book-btn")) {
      return;
    }

    const hotelUrl = card.dataset.url;

    if (hotelUrl) {
      window.location.href = hotelUrl;
    }
  });

  card.addEventListener("keydown", (event) => {
    if (event.key === "Enter" || event.key === " ") {
      event.preventDefault();
      const hotelUrl = card.dataset.url;

      if (hotelUrl) {
        window.location.href = hotelUrl;
      }
    }
  });
});
