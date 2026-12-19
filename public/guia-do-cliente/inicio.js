// Mantém os atalhos antigos do manual do modelo de 1 atendimento.
function abrirAssuntoAnterior() {
  const temas = ['temas', 'aparelho', 'preparacao', 'tempos', 'cuidados', 'desgaste', 'duvidas'];
  if (temas.includes(location.hash.slice(1))) location.replace('manual-simples.html' + location.hash);
}
abrirAssuntoAnterior();
window.addEventListener('hashchange', abrirAssuntoAnterior);
// Keep only the video selected by the visitor playing.
document.addEventListener('play',event=>{if(event.target.tagName==='VIDEO')document.querySelectorAll('video').forEach(v=>{if(v!==event.target)v.pause()})},true);
document.querySelectorAll('.video-item').forEach(item=>item.addEventListener('toggle',()=>{if(!item.open)item.querySelector('video')?.pause()}));
