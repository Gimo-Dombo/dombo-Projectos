// Efeito fundo animado
const canvas = document.getElementById('bgEffect');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particles = Array.from({length: 60}, () => ({
  x: Math.random() * canvas.width,
  y: Math.random() * canvas.height,
  r: Math.random() * 2 + 1,
  d: Math.random() * 50
}));

let angle = 0;

function drawParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  ctx.fillStyle = "#ffffff44";
  for (let p of particles) {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fill();
  }
  updateParticles();
}

function updateParticles() {
  angle += 0.01;
  for (let p of particles) {
    p.y += Math.cos(angle + p.d) + 1;
    p.x += Math.sin(angle) * 0.5;
    if (p.y > canvas.height) {
      p.y = 0;
      p.x = Math.random() * canvas.width;
    }
  }
}

setInterval(drawParticles, 33);

// Alternar tema
document.getElementById('themeToggle').addEventListener('change', () => {
  document.body.classList.toggle('dark');
});

// Ícones
lucide.createIcons();

// Preencher campos de mesa
function preencherCampos() {
  const select = document.getElementById('mesa');
  const selected = select.options[select.selectedIndex];
  document.getElementById('mesa_nome').value = selected.dataset.nome || '';
  document.getElementById('mesa_numero').value = selected.dataset.numero || '';
}
preencherCampos();
/*
document.getElementById('mesa').addEventListener('change', preencherCampos);
document.getElementById('mesa').addEventListener('input', preencherCampos);
document.getElementById('mesa').addEventListener('keyup', preencherCampos);
document.getElementById('mesa').addEventListener('keydown', preencherCampos);
document.getElementById('mesa').addEventListener('click', preencherCampos);
document.getElementById('mesa').addEventListener('focus', preencherCampos);
document.getElementById('mesa').addEventListener('blur', preencherCampos);
document.getElementById('mesa').addEventListener('change', preencherCampos);
document.getElementById('mesa').addEventListener('input', preencherCampos);
document.getElementById('mesa').addEventListener('keyup', preencherCampos);
document.getElementById('mesa').addEventListener('keydown', preencherCampos);
document.getElementById('mesa').addEventListener('click', preencherCampos);
document.getElementById('mesa').addEventListener('focus', preencherCampos);
document.getElementById('mesa').addEventListener('blur', preencherCampos);
document.getElementById('mesa').addEventListener('change', preencherCampos);
document.getElementById('mesa').addEventListener('input', preencherCampos);
document.getElementById('mesa').addEventListener('keyup', preencherCampos);
*/