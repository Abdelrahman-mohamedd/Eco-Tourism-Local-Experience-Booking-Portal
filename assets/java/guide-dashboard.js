let guideTours = [
  { id: 1, name: "Cloud Forest Canopy Walk", price: 89, ecoScore: 96, status: 'active', bookings: 45 },
  { id: 2, name: "Night Wildlife Safari", price: 75, ecoScore: 88, status: 'active', bookings: 28 }
];

let totalRevenue = 0;
let withdrawalState = { requested: false, amount: 0, status: null };
let identityVerified = { id: false, address: false, cert: false };

function loadDashboard() {
  guideTours.forEach(tour => {
    totalRevenue += tour.bookings * tour.price * 0.85; // 85% to guide
  });
  
  document.getElementById('totalRevenue').textContent = `$${totalRevenue.toFixed(0)}`;
  document.getElementById('totalBookings').textContent = guideTours.reduce((sum, t) => sum + t.bookings, 0);
  document.getElementById('guideRating').textContent = '4.9';
  document.getElementById('ecoScore').textContent = '96';
  document.getElementById('pendingPayout').textContent = `$${totalRevenue.toFixed(2)}`;
  
  renderTours();
  updateBadges();
}

function renderTours() {
  const container = document.getElementById('myToursList');
  container.innerHTML = guideTours.map(tour => `
    <div class="tour-item">
      <div><strong>${tour.name}</strong><br><small>$${tour.price} · ${tour.bookings} bookings</small></div>
      <div><span class="tour-status status-active">● Active</span></div>
    </div>
  `).join('');
}

function addNewTour() {
  const newTour = {
    id: guideTours.length + 1,
    name: "New Eco Experience",
    price: 99,
    ecoScore: 85,
    status: 'active',
    bookings: 0
  };
  guideTours.push(newTour);
  renderTours();
  alert('New tour added! Pending admin approval.');
}

function requestWithdrawal() {
  const amount = parseFloat(document.getElementById('withdrawAmount').value);
  if (isNaN(amount) || amount <= 0) {
    alert('Please enter a valid amount');
    return;
  }
  if (amount > totalRevenue) {
    alert('Insufficient balance');
    return;
  }
  
  withdrawalState = { requested: true, amount: amount, status: 'pending' };
  totalRevenue -= amount;
  document.getElementById('pendingPayout').textContent = `$${totalRevenue.toFixed(2)}`;
  document.getElementById('withdrawStatus').innerHTML = `💰 Withdrawal of $${amount} requested. Processing 2-3 business days.`;
  document.getElementById('withdrawAmount').value = '';
  
  // Update revenue display
  document.getElementById('totalRevenue').textContent = `$${totalRevenue.toFixed(0)}`;
}

function uploadIdentity() {
  identityVerified = { id: true, address: true, cert: true };
  const statusDiv = document.getElementById('verifyStatus');
  statusDiv.innerHTML = `
    <p>✅ ID Upload: Verified</p>
    <p>✅ Address Verification: Verified</p>
    <p>✅ Sustainability Cert: Verified</p>
  `;
  alert('Documents uploaded and under review. Verification complete!');
  updateBadges();
}

function updateBadges() {
  const badgesContainer = document.getElementById('badgesList');
  const bookingsCount = guideTours.reduce((sum, t) => sum + t.bookings, 0);
  const allVerified = identityVerified.id && identityVerified.address && identityVerified.cert;
  
  let badges = [
    { name: '🌿 Eco-Guide', unlocked: true },
    { name: '⭐ 5-Star', unlocked: true },
    { name: '🔒 Master Guide', unlocked: bookingsCount >= 50 },
    { name: '✅ Verified Guide', unlocked: allVerified }
  ];
  
  badgesContainer.innerHTML = badges.map(b => 
    `<div class="badge ${!b.unlocked ? 'locked' : ''}">${b.name}</div>`
  ).join('');
}

loadDashboard();