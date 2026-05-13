const toursData = [
  { id: 1, name: "Cloud Forest Canopy Walk", location: "Monteverde, Costa Rica", price: 89, ecoScore: 96, capacity: 8, booked: 3, type: "Hiking", tags: ["Plastic-Free", "Wildlife Safe"], description: "Walk through misty cloud forests and learn about orchids." },
  { id: 2, name: "Torres del Paine Expedition", location: "Patagonia, Argentina", price: 145, ecoScore: 84, capacity: 6, booked: 6, type: "Hiking", tags: ["Carbon Neutral", "No Vehicles"], description: "Leave No Trace trekking in Patagonia." },
  { id: 3, name: "Organic Rice Farm Tour", location: "Ubud, Bali", price: 62, ecoScore: 91, capacity: 10, booked: 4, type: "Farm Stay", tags: ["Indigenous Owned", "Organic"], description: "Learn Subak irrigation and organic farming." },
  { id: 4, name: "Whale Watching Research", location: "Azores, Portugal", price: 110, ecoScore: 78, capacity: 12, booked: 8, type: "Wildlife", tags: ["Ocean Cleanup", "Non-Invasive"], description: "Responsible whale watching with marine biologists." },
  { id: 5, name: "Ayurvedic Herb Workshop", location: "Kerala, India", price: 45, ecoScore: 68, capacity: 15, booked: 5, type: "Culture", tags: ["Community-Led", "Herbal"], description: "Traditional Ayurvedic herb garden tour." },
  { id: 6, name: "Stargazing & Storytelling", location: "Namibia, Africa", price: 128, ecoScore: 93, capacity: 4, booked: 4, type: "Culture", tags: ["Indigenous Owned", "Dark Sky"], description: "San Bushmen storytelling under dark skies." }
];

let currentTours = [...toursData];

function renderTours() {
  const grid = document.getElementById('toursGrid');
  if (!grid) return;
  grid.innerHTML = currentTours.map(tour => {
    const isSoldOut = tour.booked >= tour.capacity;
    return `<div class="exp-card" onclick="selectTour(${tour.id})">
      <div class="exp-card-img">
        ${getIconForType(tour.type)}
        <div class="eco-score-badge"><div class="eco-score-num">${tour.ecoScore}</div><div style="font-size:10px">Eco</div></div>
      </div>
      <div class="exp-card-body">
        <h3 class="exp-title">${tour.name}</h3>
        <div class="exp-location">📍 ${tour.location}</div>
        <div class="exp-tags">${tour.tags.map(t => `<span class="exp-tag">${t}</span>`).join('')}</div>
        <div class="exp-meta">
          <div><span class="price-num">$${tour.price}</span> / person</div>
          ${isSoldOut ? '<span class="sold-out">SOLD OUT</span>' : `<span>${tour.capacity - tour.booked} spots left</span>`}
        </div>
      </div>
    </div>`;
  }).join('');
}

function getIconForType(type) {
  const icons = { Hiking: '🏔️', 'Farm Stay': '🌾', Wildlife: '🐋', Culture: '🌌' };
  return icons[type] || '🌿';
}

function filterTours() {
  const dest = document.getElementById('searchDest')?.value.toLowerCase() || '';
  const type = document.getElementById('searchType')?.value || 'All';
  const eco = document.getElementById('searchEco')?.value || 'Any';
  
  currentTours = toursData.filter(t => {
    if (dest && !t.location.toLowerCase().includes(dest) && !t.name.toLowerCase().includes(dest)) return false;
    if (type !== 'All' && t.type !== type) return false;
    if (eco === 'Silver (60+)' && t.ecoScore < 60) return false;
    if (eco === 'Gold (75+)' && t.ecoScore < 75) return false;
    if (eco === 'Platinum (90+)' && t.ecoScore < 90) return false;
    return true;
  });
  renderTours();
}

function sortTours(criteria) {
  if (criteria === 'price') currentTours.sort((a, b) => a.price - b.price);
  else if (criteria === 'eco') currentTours.sort((a, b) => b.ecoScore - a.ecoScore);
  renderTours();
}

function selectTour(id) {
  const tour = toursData.find(t => t.id === id);
  localStorage.setItem('selectedTour', JSON.stringify(tour));
  window.location.href = '../tour-details/tour-details.html';
}

function scrollToTours() {
  document.getElementById('tours-section')?.scrollIntoView({ behavior: 'smooth' });
}

renderTours();