let bookingTour = null;
let guestCount = 2;
let currentPricePerPerson = 89;
let exchangeRates = { USD: 1, EUR: 0.92, GBP: 0.79 };
let currentCurrency = 'USD';
let bookings = [];

function loadBookingData() {
  const stored = localStorage.getItem('bookingData');
  const selected = localStorage.getItem('selectedTour');
  
  if (stored) {
    bookingTour = JSON.parse(stored);
  } else if (selected) {
    bookingTour = JSON.parse(selected);
  } else {
    bookingTour = {
      id: 1,
      name: "Cloud Forest Canopy Walk",
      location: "Monteverde, Costa Rica",
      price: 89,
      ecoScore: 96,
      capacity: 8,
      booked: 3,
      tags: ["Plastic-Free", "Wildlife Safe"]
    };
  }
  
  currentPricePerPerson = bookingTour.selectedVariantPrice || bookingTour.price;
  
  const summary = document.getElementById('tourSummary');
  summary.innerHTML = `
    <h2 style="color: var(--forest); margin-bottom: 8px;">${bookingTour.name}</h2>
    <p>📍 ${bookingTour.location}</p>
    <p>🌿 Eco Score: ${bookingTour.ecoScore}/100</p>
    <p>✨ Variant: ${bookingTour.selectedVariantName === 'luxury' ? 'Eco-Luxury' : 'Standard'}</p>
  `;
  
  // Set default date to tomorrow
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  document.getElementById('bookingDate').value = tomorrow.toISOString().split('T')[0];
  
  updateDynamicPricing();
  loadExistingBookings();
}

function changeGuests(delta) {
  const maxGuests = bookingTour?.capacity || 8;
  const newCount = guestCount + delta;
  if (newCount >= 1 && newCount <= maxGuests) {
    guestCount = newCount;
    document.getElementById('guestCount').textContent = guestCount;
    updateDynamicPricing();
    checkAvailability();
  }
}

function updateDynamicPricing() {
  let subtotal = currentPricePerPerson * guestCount;
  let discount = 0;
  
  // Group discount: 10% off for 4+ people
  if (guestCount >= 4) {
    discount = subtotal * 0.1;
    subtotal -= discount;
  }
  
  let fee = subtotal * 0.05;
  let addons = bookingTour?.addonsTotal || 0;
  let total = subtotal + fee + addons;
  
  const convertedSubtotal = (subtotal * exchangeRates[currentCurrency]).toFixed(2);
  const convertedFee = (fee * exchangeRates[currentCurrency]).toFixed(2);
  const convertedAddons = (addons * exchangeRates[currentCurrency]).toFixed(2);
  const convertedTotal = (total * exchangeRates[currentCurrency]).toFixed(2);
  
  const currencySymbol = currentCurrency === 'USD' ? '$' : (currentCurrency === 'EUR' ? '€' : '£');
  
  document.getElementById('priceBreakdown').innerHTML = `
    <div class="price-row"><span>${currentPricePerPerson} ${currencySymbol} × ${guestCount} guests</span><span>${convertedSubtotal}</span></div>
    ${discount > 0 ? `<div class="price-row"><span>🎉 Group Discount (10%)</span><span>-${currencySymbol}${(discount * exchangeRates[currentCurrency]).toFixed(2)}</span></div>` : ''}
    <div class="price-row"><span>Platform fee (5%)</span><span>${convertedFee}</span></div>
    ${addons > 0 ? `<div class="price-row"><span>Add-ons</span><span>${convertedAddons}</span></div>` : ''}
    <div class="price-row total"><span>Total (escrow protected)</span><span>${currencySymbol}${convertedTotal}</span></div>
  `;
}

function convertCurrency() {
  const select = document.getElementById('currency');
  currentCurrency = select.value;
  updateDynamicPricing();
}

function toggleBookingType() {
  const type = document.querySelector('input[name="bookingType"]:checked').value;
  const msg = document.getElementById('waitlistMsg');
  if (type === 'request') {
    msg.style.display = 'block';
    msg.innerHTML = '📝 Request mode: Guide will respond within 24 hours. No payment taken until confirmed.';
  } else {
    msg.style.display = 'none';
  }
}

function checkAvailability() {
  const capacity = bookingTour?.capacity || 8;
  const booked = bookingTour?.booked || 3;
  const available = capacity - booked;
  const msg = document.getElementById('availabilityMsg');
  
  if (guestCount > available) {
    msg.innerHTML = `⚠️ Only ${available} spots available! Please reduce group size.`;
    msg.style.color = '#c4713a';
    document.getElementById('confirmBtn').disabled = true;
  } else {
    msg.innerHTML = `✅ ${available} spots available`;
    msg.style.color = '#4a7c59';
    document.getElementById('confirmBtn').disabled = false;
  }
}

function loadExistingBookings() {
  const stored = localStorage.getItem('userBookings');
  if (stored) bookings = JSON.parse(stored);
}

function saveBooking() {
  const bookingId = 'BK' + Date.now();
  const newBooking = {
    id: bookingId,
    tourId: bookingTour.id,
    tourName: bookingTour.name,
    location: bookingTour.location,
    date: document.getElementById('bookingDate').value,
    guests: guestCount,
    totalPrice: calculateTotal(),
    currency: currentCurrency,
    status: 'confirmed',
    qrCode: `QR-${bookingId}`,
    bookingType: document.querySelector('input[name="bookingType"]:checked').value,
    createdAt: new Date().toISOString()
  };
  
  bookings.unshift(newBooking);
  localStorage.setItem('userBookings', JSON.stringify(bookings));
  return newBooking;
}

function calculateTotal() {
  let subtotal = currentPricePerPerson * guestCount;
  if (guestCount >= 4) subtotal *= 0.9;
  let fee = subtotal * 0.05;
  let addons = bookingTour?.addonsTotal || 0;
  return (subtotal + fee + addons) * exchangeRates[currentCurrency];
}

function confirmBooking() {
  const available = (bookingTour.capacity || 8) - (bookingTour.booked || 3);
  if (guestCount > available) {
    alert(`Only ${available} spots available!`);
    return;
  }
  
  const newBooking = saveBooking();
  alert(`✅ Booking confirmed!\nBooking ID: ${newBooking.id}\nQR Code: ${newBooking.qrCode}\nFunds held in escrow.`);
  
  // Show QR code
  const qrCard = document.getElementById('qrCard');
  qrCard.style.display = 'block';
  
  // Redirect to profile after 2 seconds
  setTimeout(() => {
    window.location.href = '../user-profile/user-profile.html';
  }, 2000);
}

loadBookingData();