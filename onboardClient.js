// Select elements
const modalOverlay = document.getElementById('onboard-modal');
const closeBtn = document.getElementById('close-modal');
const onboardForm = document.getElementById('onboard-form');

// Close modal when clicking the 'X' button
closeBtn.addEventListener('click', () => {
  modalOverlay.style.display = 'none';
});

// Close modal when clicking anywhere outside the modal box
window.addEventListener('click', (e) => {
  if (e.target === modalOverlay) {
    modalOverlay.style.display = 'none';
  }
});

// Handle form submission / validation preview action matching the video
onboardForm.addEventListener('submit', (e) => {
  e.preventDefault();
  
  const clientNameInput = document.getElementById('client-name');
  
  // Example check matching validation trigger seen in the sequence
  if (clientNameInput.value.trim() === '') {
    clientNameInput.focus();
    return;
  }
  
  // Proceed with successful onboarding request action
  console.log("Account successfully onboarded!");
  modalOverlay.style.display = 'none';
});