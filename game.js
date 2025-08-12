const dropzone = document.getElementById('dropzone');
const bank = document.getElementById('atom-bank');

document.querySelectorAll('[draggable=true]').forEach(atom => {
  atom.addEventListener('dragstart', e => {
    e.dataTransfer.setData('text/plain', atom.dataset.atom);
  });
});

dropzone.addEventListener('dragover', e => e.preventDefault());
dropzone.addEventListener('drop', e => {
  e.preventDefault();
  const data = e.dataTransfer.getData('text/plain');
  const newAtom = document.createElement('div');
  newAtom.textContent = data;
  newAtom.className = 'inline-block p-4 m-1 bg-chemistry text-white rounded-full';
  dropzone.appendChild(newAtom);
});

function cekJawaban() {
  const atoms = Array.from(dropzone.children).filter(e => e.textContent === 'H' || e.textContent === 'C');
  const jumlahC = atoms.filter(a => a.textContent === 'C').length;
  const jumlahH = atoms.filter(a => a.textContent === 'H').length;

  if (jumlahC === 1 && jumlahH === 4) {
    Swal.fire({
      icon: 'success',
      title: 'Benar!',
      text: 'Kamu membentuk metana (CH₄)',
      confirmButtonText: 'Lanjut Level 2'
    }).then(() => {
      window.location.href = "leaderboard.php"; // atau level 2
    });
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Ups!',
      text: 'Susunan salah. Coba lagi!',
    });
  }
}
