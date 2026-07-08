# Projeto1---Site-de-Convers-o-de-um-Infoproduto
# 🚀 Projeto TechVision: Conversão de um Infoproduto

Olá! Bem-vindo(a) ao meu projeto de **Conversão de um Infoproduto**. Este sistema foi desenvolvido utilizando tecnologias de **Frontend** e **Backend**, contando com um banco de dados relacional para o controle total das informações.

> 💡 **Nota:** A empresa apresentada no site é fictícia. O real intuito deste projeto é demonstrar minhas habilidades práticas em programação, arquitetura de sistemas e design estratégico.

---

## 🔗 Estrutura de Links do Site

O projeto abrange dois fluxos de acessos principais:
1. **Link do Usuário/Cliente:** Origem em `index.html`.
2. **Link do Administrador:** Origem em `login.php`.

---

## 🛠️ Como rodar o Banco de Dados localmente

> ⚠️ **IMPORTANTE:** Como o projeto utiliza PHP e MySQL, você precisa obrigatoriamente do **XAMPP** (ou outro servidor local) ativo para que o site funcione.

1. Abra o **Painel de Controle do XAMPP**.
2. Clique no botão **Start** ao lado de **Apache** e também ao lado de **MySQL** (ambos devem ficar com o fundo verde).
3. Com os serviços ativos, abra o seu navegador e acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Na barra lateral esquerda, crie um novo banco de dados chamado `empresa_db`.
5. Clique no banco recém-criado, vá até a aba **Importar** (na parte superior).
6. Selecione o arquivo `empresa_db.sql` (que está localizado dentro da pasta `database` deste projeto).
7. Vá até o final da página e clique no botão **Importar**. Pronto!

---

## 💻 Como utilizar e testar o site

### 1. Fluxo do Cliente (Frontend & Conversão)
* Na página inicial (`index.html`), o usuário passará por uma interface dinâmica e estética projetada com foco em conversão.
* Ao preencher o formulário e clicar em **"Enviar Informações"**, os dados são salvos automaticamente no banco de dados (`empresa_db`).
* Em seguida, um script redireciona o cliente diretamente para o **WhatsApp**, carregando uma mensagem personalizada para a solicitação do orçamento.

### 2. Fluxo Administrativo (`login.php`)
A tela de login é a barreira de segurança para o painel de controle. O sistema diferencia o nível de acesso com base no cargo do administrador:

* **Administrador Master:** É redirecionado para o painel principal (`painel.html`), onde possui controle total. Pode gerenciar usuários, analisar e editar informações de clientes, além de cadastrar, editar ou excluir outros administradores.
* **Administrador Operador:** É redirecionado para a página de gerenciamento simplificado (`gerencia_usuarios_operadores.php`), onde possui permissão **apenas** para analisar e editar as informações de contato dos clientes.

_Observações de segurança:_ 
* Administradores marcados como **inativos** no sistema perdem o acesso imediato aos painéis.
* O primeiro administrador Master é inserido diretamente no banco durante a instalação. A senha encontra-se criptografada no banco de dados, seguindo boas práticas de segurança da informação.

### 🔑 Credenciais para Teste (Admin Master)
* **Usuário:** `larissa_meneguel65`
* **Senha:** `larissa2026`

---

## 🛠️ Tecnologias Utilizadas

Este projeto foi construído utilizando as seguintes tecnologias e ferramentas:
* **Frontend:** HTML5, CSS3 (Design Dark & Gold Responsivo) e JavaScript (Fetch API / FormData)
* **Backend:** PHP (Lógica de processamento e Prepared Statements para segurança)
* **Banco de Dados:** MySQL (Estrutura relacional para armazenamento de mensagens e controle de permissões de administradores)
* **Ambiente de Desenvolvimento:** XAMPP / phpMyAdmin

---

## 📈 Próximos Passos / Melhorias Futuras

Como este é um projeto em constante evolução, as próximas implementações planejadas são:
1. **Hash de Senha Real:** Implementar a função `password_hash()` do PHP para novos cadastros de administradores no painel.
2. **Paginação no Painel:** Criar paginação no `painel.html` para quando a lista de clientes cadastrados ficar muito grande.
3. **Validação de E-mail:** Adicionar uma verificação no frontend para garantir que o usuário digite um e-mail válido antes do envio.
4. **Rodapé informativo:** Adicionar um rodapé com a estrutura `footer` ao final do site com informações necessárias para melhor experiência do cliente.
