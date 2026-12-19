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
 ['guia-do-cliente/assets/manual-modelo-duplo.pdf', 'a579486701d3798bf00de4036e85221987c728f5f07b255e2a7e0aa497efbd9c'],
 ['guia-do-cliente/assets/manual-modelo-simples.pdf', 'c3bd5a466d29b7073d7812e534b97b159a8acda0a126e1473bf04218bed4f65d'],
]);
assert.equal((read('src/routes/index.tsx').match(/href="\/guia-do-cliente\/"/g) || []).length, 1);
const guide=read('build/guia-do-cliente/index.html');
assert.equal((guide.match(/href="https:\/\/heyzine\.com\/flip-book\//g) || []).length, 4);
for (const [path,hash] of manuals) {
 assert.equal(createHash('sha256').update(readFileSync(join('build',path))).digest('hex'),hash);
}
for(const f of files){
 const p=relative('build',f).replaceAll('\\','/');
 if(manuals.has(p))continue;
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
