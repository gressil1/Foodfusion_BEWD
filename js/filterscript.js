function toggleForm() {
  const form = document.getElementById("recipeForm");
  const btn = document.getElementById("toggleButton");
  if (form.style.display === "none" || form.style.display === "") {
    form.style.display = "block";
    btn.innerHTML = "<i class='fa-solid fa-xmark'></i>";
  } else {
    form.style.display = "none";
    btn.innerHTML = '<i class="fa-solid fa-plus"></i>';
  }
}

function applyFilters() {
  const search = document.getElementById("searchInput").value.toLowerCase();
  const type = document.getElementById("typeFilter").value;
  const country = document.getElementById("countryFilter").value;
  const diff = document.getElementById("diffFilter").value;
  const cards = document.querySelectorAll(".recipe_card");

  cards.forEach(card => {
    const name = card.dataset.name;
    const typeVal = card.dataset.type;
    const countryVal = card.dataset.country;
    const diffVal = card.dataset.diff;
    const poster = card.dataset.poster;

    const matchesSearch = name.includes(search) || poster.includes(search) || typeVal.includes(search);
    const matchesType = (type === "" || typeVal === type);
    const matchesCountry = (country === "" || countryVal === country);
    const matchesDiff = (diff === "" || diffVal === diff);

    card.style.display = (matchesSearch && matchesType && matchesCountry && matchesDiff) ? "block" : "none";
  });
}

document.getElementById("searchInput").addEventListener("input", applyFilters);
document.getElementById("typeFilter").addEventListener("change", applyFilters);
document.getElementById("countryFilter").addEventListener("change", applyFilters);
document.getElementById("diffFilter").addEventListener("change", applyFilters);
