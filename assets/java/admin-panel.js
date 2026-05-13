let pendingTours = [
  { id: 101, name: "Amazon River Expedition", guide: "Carlos Silva", price: 199, ecoScore: 82 },
  { id: 102, name: "Volcano Trek & Hot Springs", guide: "Elena Rodriguez", price: 149, ecoScore: 79 }
];

let flaggedReviews = [
  { id: 1, tour: "Cloud Forest Walk", user: "JohnDoe", text: "This was terrible, guide was late!", flag: "negative" },
  { id: 2, tour: "Rice Farm Tour", user: "JaneSmith", text: "Not what I expected, overpriced", flag: "misleading" }
];

let strikes = [
  { guide: "Carlos Mendez", reason: "Cancelled last minute", date: "2025-03-15", count: 1 }
];

let auditLog = [
  { action: "Admin login", user: "admin@terranova.com", timestamp: new Date().toISOString() }
];

function loadAdminData() {
  renderPendingTours();
  renderFlaggedReviews();
  renderStrikes();
  renderAuditLog();
  updateReports();
}

function renderPendingTours() {
  const container = document.getElementById('pendingTours');
  if (pendingTours.length === 0) {
    container.innerHTML = '<p>No pending tours</p>';
    return;
  }
  container.innerHTML = pendingTours.map(tour => `
    <div class="admin-item">
      <div><strong>${tour.name}</strong><br><small>Guide: ${tour.guide} | Price: $${tour.price} | Eco Score: ${tour.ecoScore}</small></div>
      <div><button class="btn-approve" onclick="approveTour(${tour.id})">✅ Approve</button><button class="btn-reject" onclick="rejectTour(${tour.id})">❌ Reject</button></div>
    </div>
  `).join('');
}

function approveTour(id) {
  pendingTours = pendingTours.filter(t => t.id !== id);
  renderPendingTours();
  addAuditEntry(`Tour ID ${id} approved by Admin`);
  alert('Tour approved and published!');
}

function rejectTour(id) {
  pendingTours = pendingTours.filter(t => t.id !== id);
  renderPendingTours();
  addAuditEntry(`Tour ID ${id} rejected by Admin`);
}

function renderFlaggedReviews() {
  const container = document.getElementById('flaggedReviews');
  if (flaggedReviews.length === 0) {
    container.innerHTML = '<p>No flagged reviews</p>';
    return;
  }
  container.innerHTML = flaggedReviews.map(review => `
    <div class="admin-item">
      <div><strong>${review.tour}</strong><br><small>User: ${review.user}<br>"${review.text}"</small></div>
      <div><button class="btn-approve" onclick="keepReview(${review.id})">✓ Keep</button><button class="btn-remove" onclick="removeReview(${review.id})">🗑️ Remove</button></div>
    </div>
  `).join('');
}

function keepReview(id) {
  flaggedReviews = flaggedReviews.filter(r => r.id !== id);
  renderFlaggedReviews();
  addAuditEntry(`Review ID ${id} kept after moderation`);
}

function removeReview(id) {
  flaggedReviews = flaggedReviews.filter(r => r.id !== id);
  renderFlaggedReviews();
  addAuditEntry(`Review ID ${id} removed by Admin`);
}

function renderStrikes() {
  const container = document.getElementById('strikesList');
  container.innerHTML = strikes.map(s => `
    <div class="admin-item">
      <div><strong>${s.guide}</strong><br><small>Reason: ${s.reason} | Date: ${s.date} | Strikes: ${s.count}</small></div>
      <div><button class="btn-approve" onclick="removeStrike('${s.guide}')">Remove Strike</button></div>
    </div>
  `).join('');
}

function addStrike() {
  const guide = document.getElementById('strikeGuideSelect').value;
  const reason = document.getElementById('strikeReason').value;
  if (!guide || !reason) {
    alert('Please select guide and enter reason');
    return;
  }
  const existing = strikes.find(s => s.guide === guide);
  if (existing) {
    existing.count++;
    existing.reason = reason;
    existing.date = new Date().toISOString().split('T')[0];
  } else {
    strikes.push({ guide, reason, date: new Date().toISOString().split('T')[0], count: 1 });
  }
  renderStrikes();
  document.getElementById('strikeReason').value = '';
  addAuditEntry(`Strike issued to ${guide}: ${reason}`);
  
  if (strikes.find(s => s.guide === guide)?.count >= 3) {
    alert(`⚠️ ${guide} has reached 3 strikes! Account suspended.`);
    addAuditEntry(`${guide} suspended due to 3 strikes`);
  }
}

function removeStrike(guide) {
  const index = strikes.findIndex(s => s.guide === guide);
  if (index !== -1) strikes.splice(index, 1);
  renderStrikes();
  addAuditEntry(`Strike removed for ${guide}`);
}

function updateReports() {
  const bookings = JSON.parse(localStorage.getItem('userBookings') || '[]');
  document.getElementById('totalBookingsCount').textContent = bookings.length;
  
  let totalRevenue = 0;
  bookings.forEach(b => { if (b.totalPrice) totalRevenue += parseFloat(b.totalPrice); });
  document.getElementById('totalRevenueReport').textContent = `$${totalRevenue.toFixed(0)}`;
}

function renderAuditLog() {
  const container = document.getElementById('auditLog');
  container.innerHTML = auditLog.slice().reverse().map(entry => `
    <div class="audit-entry">[${new Date(entry.timestamp).toLocaleString()}] ${entry.action}</div>
  `).join('');
}

function addAuditEntry(action) {
  auditLog.push({ action, timestamp: new Date().toISOString() });
  renderAuditLog();
}

function showAdminTab(tabName) {
  document.querySelectorAll('.admin-tab-content').forEach(tab => tab.classList.remove('active'));
  document.querySelectorAll('.admin-tab').forEach(btn => btn.classList.remove('active'));
  
  document.getElementById(`${tabName}Tab`).classList.add('active');
  event.target.classList.add('active');
}

loadAdminData();