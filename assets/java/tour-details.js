let currentTour = null;
let selectedVariantPrice = 89;
let selectedVariantName = 'standard';
let addonsTotal = 0;

function loadTour() {
  const stored = localStorage.getItem('selectedTour');
  if (stored) {
    currentTour = JSON.parse(stored);
  } else {
    currentTour = {
      id: 1,
      name: "Cloud Forest Canopy Walk",
      location: "Monteverde, Costa Rica",
      price: 89,
      ecoScore: 96,
      capacity: 8,
      booked: 3,
      tags: ["Plastic-Free", "Wildlife Safe"],
      description: "Walk through misty cloud forests, learn about orchids, and support local conservation."
    };
  }
  
  selectedVariantPrice = currentTour.price;
  
  const container = document.getElementById('tourDetail');
  const isSoldOut = currentTour.booked >= currentTour.capacity;
  
  container.innerHTML = `
    <div class="tour-header">
      <h1>${currentTour.name}</h1>
      <p>📍 ${currentTour.location}</p>
      <div class="eco-badge">🌿 Eco Score: ${currentTour.ecoScore}/100 · Platinum</div>
      <p style="margin-top: 20px;">${currentTour.description}</p>
      <div style="margin-top: 16px;"><strong>Tags:</strong> ${currentTour.tags?.map(t => `#${t}`).join(' ') || '#EcoTour'}</div>
      <div style="margin-top: 8px;"><strong>Capacity:</strong> ${currentTour.capacity} guests max · ${currentTour.booked} booked</div>
      ${isSoldOut ? '<div style="margin-top: 16px; color: #ffaa66;">⚠️ SOLD OUT - Join waitlist</div>' : ''}
    </div>
  `;
  
  // Update score bar
  const scoreFill = document.getElementById('scoreFill');
  if (scoreFill) scoreFill.style.width = `${currentTour.ecoScore}%`;
  
  const scoreDetails = document.getElementById('scoreDetails');
  if (scoreDetails) {
    scoreDetails.innerHTML = `Sustainability Score: ${currentTour.ecoScore}/100<br>
    ✓ Waste Management: ${Math.floor(currentTour.ecoScore * 0.3)}/30<br>
    ✓ Local Hiring: ${Math.floor(currentTour.ecoScore * 0.35)}/35<br>
    ✓ Carbon Footprint: ${Math.floor(currentTour.ecoScore * 0.35)}/35`;
  }
  
  const capacityMsg = document.getElementById('capacityMsg');
  if (capacityMsg) {
    const left = currentTour.capacity - currentTour.booked;
    capacityMsg.innerHTML = left > 0 ? `✅ ${left} spots remaining` : '❌ Fully booked';
  }
  
  updateTotal();
}

function selectVariant(type, price) {
  selectedVariantName = type;
  selectedVariantPrice = price;
  updateTotal();
}

function updateTotal() {
  let total = selectedVariantPrice;
  if (document.getElementById('carbonOffset')?.checked) total += 4.20;
  if (document.getElementById('photoPackage')?.checked) total += 15;
  if (document.getElementById('mealAddon')?.checked) total += 12;
  addonsTotal = total - selectedVariantPrice;
  
  const btn = document.getElementById('bookNowBtn');
  if (btn) btn.innerHTML = `Book Now — $${total.toFixed(2)} total`;
}

function proceedToBooking() {
  const bookingData = {
    ...currentTour,
    selectedVariantPrice: selectedVariantPrice,
    selectedVariantName: selectedVariantName,
    addonsTotal: addonsTotal,
    carbonOffset: document.getElementById('carbonOffset')?.checked || false,
    photoPackage: document.getElementById('photoPackage')?.checked || false,
    mealAddon: document.getElementById('mealAddon')?.checked || false
  };
  localStorage.setItem('bookingData', JSON.stringify(bookingData));
  window.location.href = '../booking/booking.html';
}

loadTour();