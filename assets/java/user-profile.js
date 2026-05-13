let bookings = [];
let reviews = [];
let currentRating = 0;

function loadProfileData() {
  const storedBookings = localStorage.getItem('userBookings');
  if (storedBookings) bookings = JSON.parse(storedBookings);
  
  const storedReviews = localStorage.getItem('userReviews');
  if (storedReviews) reviews = JSON.parse(storedReviews);
  
  renderBookings();
  renderReviews();
  populateTourSelect();
}

function renderBookings() {
  const container = document.getElementById('bookingsList');
  if (!container) return;
  
  if (bookings.length === 0) {
    container.innerHTML = '<p style="color: var(--text-light);">No bookings yet. Start your eco-adventure!</p>';
    return;
  }
  
  container.innerHTML = bookings.map(booking => `
    <div class="booking-card">
      <div class="booking-info">
        <h3>${booking.tourName}</h3>
        <p>📍 ${booking.location} | 📅 ${booking.date} | 👥 ${booking.guests} guests</p>
        <p>💰 Total: ${booking.currency === 'USD' ? '$' : (booking.currency === 'EUR' ? '€' : '£')}${booking.totalPrice?.toFixed(2) || '0'}</p>
      </div>
      <div>
        <span class="booking-status status-${booking.status}">${booking.status.toUpperCase()}</span>
      </div>
      <div>
        <button class="btn-view-qr" onclick="showQR('${booking.qrCode}')">📱 Show QR</button>
        <button class="btn-cancel" onclick="cancelBooking('${booking.id}')">Cancel</button>
      </div>
    </div>
  `).join('');
}

function showQR(qrCode) {
  alert(`🎫 Your QR Code: ${qrCode}\nShow this to your guide at check-in.`);
}

function cancelBooking(bookingId) {
  if (confirm('Cancel this booking? Cancellation policy applies.')) {
    const index = bookings.findIndex(b => b.id === bookingId);
    if (index !== -1) {
      bookings[index].status = 'cancelled';
      localStorage.setItem('userBookings', JSON.stringify(bookings));
      renderBookings();
      alert('Booking cancelled. Refund will be processed within 5-7 business days.');
    }
  }
}

function populateTourSelect() {
  const select = document.getElementById('reviewTourSelect');
  if (!select) return;
  
  const completedBookings = bookings.filter(b => b.status === 'confirmed');
  select.innerHTML = '<option value="">Select a tour to review</option>' + 
    completedBookings.map(b => `<option value="${b.id}">${b.tourName} (${b.date})</option>`).join('');
}

function setRating(rating) {
  currentRating = rating;
  const stars = document.querySelectorAll('.star-rating span');
  stars.forEach((star, index) => {
    if (index < rating) star.classList.add('filled');
    else star.classList.remove('filled');
  });
}

function submitReview() {
  const tourId = document.getElementById('reviewTourSelect').value;
  const reviewText = document.getElementById('reviewText').value;
  
  if (!tourId) {
    alert('Please select a tour');
    return;
  }
  if (currentRating === 0) {
    alert('Please select a rating');
    return;
  }
  if (!reviewText.trim()) {
    alert('Please write a review');
    return;
  }
  
  // Sentiment keyword detection
  const positiveKeywords = ['amazing', 'incredible', 'beautiful', 'wonderful', 'perfect', 'fantastic'];
  const negativeKeywords = ['bad', 'terrible', 'disappointing', 'poor', 'awful'];
  let sentiment = 'neutral';
  const lowerText = reviewText.toLowerCase();
  if (positiveKeywords.some(k => lowerText.includes(k))) sentiment = 'positive';
  if (negativeKeywords.some(k => lowerText.includes(k))) sentiment = 'negative';
  
  const newReview = {
    id: Date.now(),
    tourId: tourId,
    rating: currentRating,
    text: reviewText,
    sentiment: sentiment,
    date: new Date().toISOString().split('T')[0]
  };
  
  reviews.unshift(newReview);
  localStorage.setItem('userReviews', JSON.stringify(reviews));
  
  alert(`✅ Review submitted! Sentiment detected: ${sentiment}`);
  document.getElementById('reviewText').value = '';
  currentRating = 0;
  setRating(0);
  renderReviews();
}

function renderReviews() {
  const container = document.getElementById('userReviews');
  if (!container) return;
  
  if (reviews.length === 0) {
    container.innerHTML = '<p style="color: var(--text-light);">No reviews yet. Share your experience!</p>';
    return;
  }
  
  container.innerHTML = reviews.map(review => `
    <div class="booking-card">
      <div>
        <strong>${'★'.repeat(review.rating)}${'☆'.repeat(5-review.rating)}</strong>
        <p>${review.text}</p>
        <small>📅 ${review.date} | Sentiment: ${review.sentiment === 'positive' ? '😊 Positive' : (review.sentiment === 'negative' ? '😞 Negative' : '😐 Neutral')}</small>
      </div>
    </div>
  `).join('');
}

function showTab(tabName) {
  document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  
  document.getElementById(`${tabName}Tab`).classList.add('active');
  event.target.classList.add('active');
}

loadProfileData();