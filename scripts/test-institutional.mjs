import assert from 'node:assert/strict';
import {createHash} from 'node:crypto';
import {readFileSync, readdirSync, existsSync, statSync} from 'node:fs';
import {join, relative} from 'node:path';
const read=p=>readFileSync(p,'utf8');
const walk=p=>readdirSync(p,{withFileTypes:true}).flatMap(e=>e.isDirectory()?walk(join(p,e.name)):[join(p,e.name)]);
assert.deepEqual(readdirSync('src/routes').filter(f=>f.endsWith('.tsx')).sort(),['__root.tsx','index.tsx','livros.tsx','nossa-historia.tsx']);
for(const p of ['server','server.js','.env','.private-commerce','.private-assistant','src/routes/compra.tsx']) assert.equal(existsSync(p),false,p);
const sources=walk('src').filter(p=>/\.(tsx?|css)$/.test(p)).map(read).join('\n');
assert.doesNotMatch(sources,/\/api\/loja|\/api\/assistente-local|href=["']\/compra|to=["']\/compra|mercadopago|superfrete/i);
const assistant=read('src/components/AssistenteTavares.tsx')+read('src/lib/assistant-public.ts');
assert.doesNotMatch(assistant,/fetch\(|XMLHttpRequest|localStorage|sessionStorage/);
const youtube=read('src/components/NossoCanalYoutube.tsx');
assert.ok(youtube.includes('href="https://www.youtube.com/@DetoxIonicoBioEquilibrio/videos" target="_blank" rel="noopener noreferrer"'));
assert.equal((youtube.match(/<a href=/g)||[]).length,1);
for(let i=1;i<=9;i++)assert.ok(statSync(`public/assets/video-${i}.mp4`).size>0);
for(const n of [12,10,11,9,13,16,14,15])assert.ok(statSync(`public/assets/historia/Image${n}.jpg`).size>0);
const files=walk('build');
const manuals = new Map([
 ['guia-do-cliente/assets/manual-modelo-duplo.pdf', '4e596fae84ea2e38e21e75aa774d282c30a40673820b030e9286032fd726ce6f'],
 ['guia-do-cliente/assets/manual-modelo-simples.pdf', '34380173e322c99347103bd0cf2875e0248197146a0ef29dfb475d7cb1e8f029'],
]);
assert.equal((read('src/routes/index.tsx').match(/href="\/guia-do-cliente\/"/g) || []).length, 1);
assert.deepEqual(readdirSync('build/guia-do-cliente').sort(),['.htaccess','index.php']);
assert.match(read('build/guia-do-cliente/index.php'),/sts-guia\/ativo\/router\.php/);
const library=read('guia-servidor/livros.html');
assert.deepEqual(Array.from(library.matchAll(/<a href="https:\/\/heyzine\.com\/flip-book\/([a-z0-9]+)\.html" target="_blank" rel="noopener noreferrer">Abrir livro<\/a>/g),m=>m[1]),
 ['be9a097f52','207ce19e9a','111cea6497','68f7961105']);
assert.doesNotMatch(library,/<iframe/i);
if(existsSync('guia-privado/guia-do-cliente')){
 assert.ok(read('guia-privado/guia-do-cliente/index.html').includes(library));
 for(const [path,hash] of manuals){
  assert.equal(createHash('sha256').update(readFileSync(join('guia-privado',path))).digest('hex'),hash);
 }
}
for(const f of files){
 const p=relative('build',f).replaceAll('\\','/');
 if(p.startsWith('guia-do-cliente/')){
  assert.ok(['guia-do-cliente/.htaccess','guia-do-cliente/index.php'].includes(p),p);
  assert.equal(read(f),read(join('public',p)));
  continue;
 }
 assert.doesNotMatch(p,/(^|\/)(?:\.env|\.git|node_modules|server|docs|scripts|\.private|.*\.sqlite)|\.(?:map|ts|tsx|zip|pdf)$/i,p);
 assert.ok(/\.(?:html|js|css|png|jpe?g|webp|avif|svg|ico|mp4|txt)$/.test(p)||p==='.htaccess',p);
 if(/\.(?:js|html)$/.test(f))assert.doesNotMatch(read(f),/\/api\/loja|\/api\/assistente-local|MERCADO_PAGO_ACCESS_TOKEN|MYSQL_PASSWORD|BEGIN (?:RSA )?PRIVATE KEY/);
}
// Literal public media references must resolve; dynamic history assets checked above.
let refs=0;
for(const f of walk('src').filter(p=>/\.(tsx?|json)$/.test(p)))for(const m of read(f).matchAll(/["'](\/assets\/[^"'`$]+)["']/g)){
 const url=m[1].split('?')[0]; assert.ok(existsSync('public'+decodeURI(url)),`${f}: ${url}`); refs++;
}
console.log(`APROVADO: 3 rotas públicas, guia com 2 manuais, Assistente sem backend, canal YouTube, 9 vídeos originais, 8 fotografias, ${refs} referências locais e ${files.length} arquivos de build sem comércio/arquivos privados.`);
