// Select the close button and the modal overlay
const closeBtn = document.querySelector('.closebtn');
const newProjectbtn = document.querySelector('.newProject');

// Add a click event listener to the cross button
closeBtn.addEventListener('click', () => {
  newProjectbtn.style.display = 'none';
});