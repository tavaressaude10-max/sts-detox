# Guia protegido no domínio oficial

Apenas public/guia-do-cliente/index.php e a regra .htaccess devem entrar no build para o Guia.
O servidor PHP recebe as requisições e lê o conteúdo em sts-guia/ativo, fora de public_html.
Nunca publicar a raiz do repositório. O Vite local não executa o PHP.

A implantação institucional preserva a pasta privada existente. Não substituir essa pasta pelo build.
Em uma restauração, usar a cópia protegida do servidor para recuperar os materiais e o estado.
Os arquivos router.php e auth.php em guia-servidor são a referência do código de servidor.
livros.html é a seção homologada de id livros do index.html privado. Para atualizar a seção,
preservar o restante desse documento e conferir os quatro links no navegador.

Credenciais, hashes de senha, sessões, materiais restritos e backups ficam fora do Git.
A pasta opcional guia-privado/guia-do-cliente permite comparar os materiais locais nos testes.
Antes de publicar, executar npm run verificar e npm run test:institutional. Conferir o acesso
aos materiais sem sessão após testar o vídeo com sessão e validar os links da Heyzine.
