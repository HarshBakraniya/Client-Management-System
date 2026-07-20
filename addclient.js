// Select elements
const addClientBtn = document.getElementById('open-client-modal');
const clientModal = document.getElementById('client-modal');
const closeBtn = clientModal.querySelector('.closebtn');

// Open modal when clicking "+ Add Client"
addClientBtn.addEventListener('click', () => {
  clientModal.style.display = 'flex';
});

// Close modal when clicking the cross button
closeBtn.addEventListener('click', () => {
  clientModal.style.display = 'none';
});

// Close modal when clicking outside the modal box
window.addEventListener('click', (e) => {
  if (e.target === clientModal) {
    clientModal.style.display = 'none';
  }
});