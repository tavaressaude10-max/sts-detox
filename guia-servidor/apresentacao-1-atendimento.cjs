const fs=require('node:fs'),assert=require('node:assert/strict')
// Aplica somente a revisão visual à cópia privada anterior, sem publicar materiais.
// Uso: node guia-servidor/apresentacao-1-atendimento.cjs original.html saida.html
const [source, output] = process.argv.slice(2)
assert(source && output, 'Informe a página anterior e um arquivo de saída novo.')
const input = fs.readFileSync(source, 'utf8')
assert(!input.includes('class="proposta"') && input.includes('<span class="badge">2 em 1</span>'))
const css=`<style>
.hero .badge {
  color: #fff;
  font-size: clamp(36px, 3.7vw, 48px);
  font-weight: 700;
  line-height: 1.14;
  padding: .17em .68em .22em;
  border-radius: 2em;
  white-space: nowrap;
}
.hero .proposta {
  font: 600 clamp(19px, 1.6vw, 23px)/1.38 system-ui, sans-serif;
  margin: 13px 0 24px;
  color: var(--green);
  text-wrap: balance;
}
.hero { padding-block: clamp(38px,4vw,60px); }
.hero .lead { margin: 0 0 12px; text-wrap: balance; }
.hero .intro { margin: 0 0 10px; font-size: clamp(18px,1.45vw,20px); }
.hero figcaption, .hero figcaption span, .action, .site, footer { font-size: 16px; }
.hero figcaption { letter-spacing: .06em; line-height: 1.5; }
.hero figcaption span { display:block; margin-top: 5px; }
.eyebrow, .tag { font-size: 15px; letter-spacing: .105em; }
.brand { font-size: 16px; }
.brand small { font-size: 14px; }
.primary, .card p { font-size: 18px; }
@media(max-width: 980px){
  .hero { padding-inline: 28px; gap: 24px; }
  .hero h1 { font-size: clamp(34px,4.65vw,45px); }
  .hero figcaption { padding: 18px 20px; }
  .card { padding: 18px; }
  .card h3 { font-size: clamp(22px,3vw,27px); }
  .topics { padding-inline: 24px; }
}
@media(max-width: 760px){
  .hero,.topics .cards { grid-template-columns: minmax(0,1fr); }
  .hero { padding: 32px 22px; }
  .hero h1 { font-size: clamp(31px,8.9vw,48px); }
  .hero figure { width:100%; max-width:540px; justify-self:center; }
  .eyebrow,.tag { font-size: 14px; letter-spacing: .07em; }
  .hero .eyebrow { margin-bottom: 16px; }
  .hero .proposta { margin-bottom: 20px; }
  .hero .primary { text-align:center; max-width:100%; }
  .card { padding: 24px; }
  .card h3 { font-size: 29px; }
  header { padding-inline: 16px; gap: 8px; }
  .brand { gap: 9px; font-size: 15px; letter-spacing: .07em; }
  .brand small { letter-spacing: .10em; }
  .site { white-space: nowrap; }
  main:has(.hero) + div { display:flex; flex-wrap:wrap; align-items:center; row-gap:18px; }
}
@media(max-width:360px){
 .hero,.topics { padding-inline: 16px; }
 .brand { font-size:14px; }
 .brand small { letter-spacing:.05em; }
 .seal { font-size:21px; }
}
</style>`
const sentence='<p class="proposta">Duas propostas reunidas em um único equipamento.</p>'
const result=input.replace('</head>',css+'</head>').replace('2 em 1</span>','2 em 1</span>'+sentence)
assert(result.includes(sentence))
assert.equal(result.replace(css,'').replace(sentence,''),input)
fs.writeFileSync(output,result,{flag:'wx'})
