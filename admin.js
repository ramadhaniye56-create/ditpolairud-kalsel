const buttons = document.querySelectorAll('.admin-sidebar nav button');
const views = document.querySelectorAll('.admin-view');
const title = document.getElementById('adminTitle');

buttons.forEach((button) => {
  button.addEventListener('click', () => {
    buttons.forEach((item) => item.classList.remove('side-active'));
    views.forEach((view) => view.classList.remove('active'));
    button.classList.add('side-active');
    const view = document.getElementById(button.dataset.view);
    view?.classList.add('active');
    title.textContent = button.textContent.trim();
  });
});

document.getElementById('addNews')?.addEventListener('click', () => {
  alert('Demo CMS: formulir pembuatan berita siap diintegrasikan dengan Laravel.');
});
