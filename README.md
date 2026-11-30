# Fólio — Sistema Web Gerenciador de Acervo para Livraria

Painel administrativo em português para identificar livros, consultar o estoque por título e manter preços e quantidades. O projeto retoma os formulários, o acesso a dados e as sessões das aulas de Introdução à Programação Web do Claretiano. O modelo de dados e as telas foram desenvolvidos para este acervo.

## Executar com o XAMPP no Windows

1. Extraia o projeto em uma pasta onde você possa gravar arquivos. No VS Code, use **Arquivo → Abrir Pasta** e selecione a pasta que contém este README.
2. Abra o **XAMPP Control Panel** e clique em **Start** ao lado de **MySQL**. Anote a porta exibida. O XAMPP distribui o MariaDB nesse módulo.
3. No Explorador do Windows, dê dois cliques em **INICIAR.cmd**. A primeira execução pede a porta (padrão 3306), o usuário do banco (padrão root) e a senha local. Pressione Enter para aceitar cada padrão. Se a sua instalação usa senha em branco, pressione Enter na pergunta da senha. Se houver uma senha configurada, digite-a.
4. O instalador cria o banco **folio_acervo**, a tabela **livros**, um usuário de banco com permissões sobre essa tabela e seis livros ilustrativos quando o acervo está vazio. **Anote a senha do painel** que aparece no terminal. O usuário do painel é **gestor**.
5. Após a pausa, mantenha a janela aberta. Digite **http://127.0.0.1:8088** no navegador e faça login. Nos usos seguintes, basta iniciar o MySQL e abrir **INICIAR.cmd** novamente. Para encerrar o servidor web, pressione **Ctrl+C** nessa janela.

O iniciador usa o PHP do XAMPP e serve apenas a pasta `public` pelo endereço local. O Apache do XAMPP só precisa ser iniciado se você quiser abrir seu phpMyAdmin pelo navegador.

### Instalação alternativa no terminal

Requisitos: PHP 8.1 ou superior, extensões `pdo_mysql` e `mbstring`, MySQL 8.0.16+ ou MariaDB 10.2.1+. O ambiente de validação usou PHP 8.4 e MariaDB 10.11. Em um terminal PowerShell na raiz do código, use o comando correspondente a cada etapa.

1. Configure a instalação: `& "C:\xampp\php\php.exe" .\bin\instalar.php --exemplos`.
2. Para começar com a tabela vazia em uma instalação nova, omita `--exemplos` na etapa anterior.
3. Inicie o servidor: `& "C:\xampp\php\php.exe" -S 127.0.0.1:8088 -t public`.
4. Se a porta web 8088 estiver ocupada, troque-a por 8091 nesse comando e use **http://127.0.0.1:8091**. Se o XAMPP estiver em outra pasta, ajuste o caminho do PHP.

O instalador guarda as credenciais locais em `config/local.php`, fora da pasta pública e ignorado pelo Git. A conexão administrativa serve para preparar a instalação. O painel usa sua própria conta de banco e guarda a senha de login como hash. Para conferir ou importar apenas a estrutura, use **banco/acervo.sql** no phpMyAdmin. A configuração do painel continua sendo feita pelo instalador.

## Usar o painel

| Tarefa | Caminho |
| --- | --- |
| Cadastrar | Clique em **Cadastrar livro**, preencha os seis campos e salve. Cada edição pode receber um código próprio. |
| Pesquisar | Digite parte do título em **Pesquisar por título**. A lista muda com Fetch. Enter também faz a pesquisa. |
| Percorrer a lista | Use as setas de página no rodapé do catálogo. Cada página tem até cinco registros. |
| Alterar | Clique em **Editar**, ajuste os dados e selecione **Salvar alterações**. |
| Excluir | Em **Editar**, clique em **Excluir livro**. A tela seguinte permite cancelar ou confirmar. |
| Conferir os totais | Os três cartões mostram títulos (registros), exemplares (soma das quantidades) e valor em estoque (quantidade × preço unitário, somados por registro). A pesquisa filtra somente a lista. |

## Reproduzir a validação

1. Com os seis exemplos iniciais, confira **6 títulos**, **26 exemplares** e **R$ 944,70**. Pesquise por **Papéis**, limpe a busca e avance à segunda página.
2. Abra **Cadastrar livro**. Use título **Cartografia dos quintais**, autora **Helena do Vale**, código **FL-0007**, gênero **Poesia**, quantidade **7** e preço **42,90**. Antes de salvar, confira o conteúdo do formulário.
3. Salve. Os totais passam a **7 títulos**, **33 exemplares** e **R$ 1.245,00**. Procure o título recém-cadastrado.
4. Para a conferência independente, inicie também o **Apache** no XAMPP. Abra **http://localhost/phpmyadmin/**, selecione **folio_acervo**, clique na aba **SQL** e execute a consulta abaixo.

```sql
SELECT codigo, titulo, autor, categoria, quantidade, preco
FROM livros
WHERE codigo = 'FL-0007';
```

5. Para praticar alteração e exclusão, crie outro livro com um código livre. Edite seu estoque, cancele uma exclusão, confirme que ele continua na lista e depois confirme a exclusão. Os livros de demonstração podem ser preservados ao longo do exercício.

## Organização do código

| Pasta | Responsabilidade |
| --- | --- |
| `public/` | Páginas de entrada, CSS e JavaScript. Única pasta exposta pelo servidor web. |
| `views/` | Estrutura HTML, formulário, listagem compartilhada e mensagens. |
| `src/` | Validações, autenticação, conexão PDO, consultas e indicadores. |
| `banco/` | Estrutura relacional em SQL e dados de exemplo separados. |
| `bin/` | Configuração inicial pelo terminal. |

As operações com dados de entrada usam parâmetros vinculados. O PHP valida os campos novamente ao salvar. O código de acervo tem restrição de unicidade no banco. A sessão controla o acesso ao painel, os formulários conferem um token CSRF e cada edição confere a versão do registro para detectar gravações concorrentes.
