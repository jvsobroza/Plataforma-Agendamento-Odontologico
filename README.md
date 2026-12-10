# Plataforma de Agendamento Odontológico

Sistema web para gestão de clínicas odontológicas, desenvolvido como **Trabalho de Conclusão de Curso (TCC)** do curso de **Tecnologia em Análise e Desenvolvimento de Sistemas**.

A aplicação permite gerenciar filiais, pacientes, serviços, planos de tratamento e agendamentos, com controle de acesso diferenciado para **dentistas** e **secretárias**. Também conta com um chatbot integrado ao WhatsApp para facilitar o gerenciamento de consultas pelos pacientes.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat&logo=docker&logoColor=white)
![WAHA](https://img.shields.io/badge/WhatsApp-WAHA-25D366?style=flat&logo=whatsapp&logoColor=white)

---

## Sobre o projeto

A **Plataforma de Agendamento Odontológico** foi desenvolvida para digitalizar e centralizar a gestão de uma clínica odontológica com múltiplas filiais, substituindo controles manuais por uma aplicação web.

O sistema disponibiliza funcionalidades para o gerenciamento da rotina da clínica, além de um chatbot integrado ao WhatsApp que permite aos pacientes realizar operações relacionadas aos seus agendamentos.

## Funcionalidades

- **Autenticação e controle de acesso**
  - Login com dois perfis: `Dentista` (`tipo = 1`) e `Secretária` (`tipo = 2`).
  - Controle de permissões e exibição dinâmica de menus conforme o perfil autenticado.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/01-login.png" alt="Tela de login e controle de acesso" width="800">
  </details>

- **Dashboard**
  - Visão personalizada conforme o perfil autenticado (`Dentista` ou `Secretária`).
  - **Dashboard do Dentista:** visão gerencial consolidada com indicadores gerais das filiais, acompanhamento clínico, agenda e métricas operacionais.
    <details>
    <summary>Ver captura de tela</summary>
    <br>
    <img src="docs/screenshots/02a-dashboard-dentista.png" alt="Tela do Dashboard do Dentista" width="800">
    </details>
  - **Dashboard da Secretária:** visão operacional focada na rotina de recepção, confirmações do dia e agendamentos da filial vinculada.
    <details>
    <summary>Ver captura de tela</summary>
    <br>
    <img src="docs/screenshots/02b-dashboard-secretaria.png" alt="Tela do Dashboard da Secretária" width="800">
    </details>
    
- **Agenda**
  - Criação, edição, cancelamento e acompanhamento de consultas.
  - Verificação automática de disponibilidade de horários por filial.
  - Visualização da agenda nos formatos mensal, semanal e diário.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/03-agenda.png" alt="Tela da Agenda de consultas" width="800">
  </details>

- **Pacientes**
  - Cadastro de pacientes com CPF, telefone, data de nascimento e observações médicas.
  - Consulta ao histórico completo de agendamentos e atendimentos.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/04-pacientes.png" alt="Tela de gestão de pacientes" width="800">
  </details>

- **Planos de tratamento** *(vinculado ao módulo de Pacientes)*
  - Cadastro e acompanhamento de planos de tratamento individualizados por paciente.
  - Controle dos serviços planejados, vinculados a agendamentos e realizados.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/05-plano-tratamento.png" alt="Tela de planos de tratamento do paciente" width="800">
  </details>

- **Relatórios**
  - Geração de relatórios gerenciais e operacionais em PDF para apoio à tomada de decisão.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/06-relatorios.png" alt="Tela de geração de relatórios em PDF" width="800">
  </details>

- **Serviços** *(exclusivo Dentista)*
  - Cadastro e gerenciamento do catálogo de procedimentos odontológicos oferecidos e seus vínculos por filial.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/07-servicos.png" alt="Tela de gestão de serviços" width="800">
  </details>

- **Filiais** *(exclusivo Dentista)*
  - Cadastro e gerenciamento das unidades da clínica e regras de funcionamento de agenda.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/08-filiais.png" alt="Tela de gestão de filiais" width="800">
  </details>

- **Secretárias** *(exclusivo Dentista)*
  - Cadastro e gerenciamento das contas de secretárias vinculadas às unidades da clínica.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/09-secretarias.png" alt="Tela de gestão de secretárias" width="800">
  </details>

- **Chatbot integrado ao WhatsApp**
  - Cadastro de pacientes diretamente pelo WhatsApp.
  - Agendamento de consultas com seleção de filial, data e horário disponíveis.
  - Consulta aos agendamentos cadastrados.
  - Cancelamento e remarcação de consultas, respeitando a antecedência mínima de 48 horas.
  - Encaminhamento do atendimento para a equipe da clínica quando solicitado pelo paciente.

  <details>
  <summary>Ver captura de tela</summary>
  <br>
  <img src="docs/screenshots/10-chatbot-whatsapp.png" alt="Fluxo de atendimento no chatbot do WhatsApp" width="380">
  </details>

## Tecnologias utilizadas

**Back-end**
- [PHP 8.3](https://www.php.net/)
- [Laravel 13](https://laravel.com/)
- [MySQL](https://www.mysql.com/)

**Front-end**
- Blade (templates do Laravel)
- [Bootstrap 5](https://getbootstrap.com/)
- HTML, CSS e JavaScript

**Integração com WhatsApp**
- [WAHA](https://waha.devlike.pro/) - integração com o WhatsApp por meio de uma API não oficial.
- [Docker](https://www.docker.com/) - execução da WAHA em contêiner.

## Estrutura do banco de dados

Principais entidades do sistema:

| Tabela | Descrição |
|---|---|
| `usuarios` | Dentistas e secretárias |
| `filials` | Filiais/unidades da clínica |
| `pacientes` | Cadastro de pacientes |
| `servicos` | Catálogo de serviços oferecidos |
| `filial_servico` | Relação entre filiais e serviços |
| `agendamentos` | Consultas agendadas por paciente e filial |
| `plano_tratamentos` | Planos de tratamento por paciente |
| `servico_tratamentos` | Serviços vinculados aos planos de tratamento e agendamentos |

## Como executar o projeto

### Pré-requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- [Laragon](https://laragon.org/download/)
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- Git

### 1. Clonar o repositório

Abra o terminal do Laragon ou outro terminal configurado com Git:

```bash
cd C:\laragon\www

git clone https://github.com/jvsobroza/Plataforma-Agendamento-Odontologico.git

cd Plataforma-Agendamento-Odontologico
```

### 2. Configurar o Laravel

Inicie os serviços do Laragon clicando em **Start All**.

Instale as dependências do projeto:

```bash
composer install
```

Copie o arquivo de configuração de ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

### 3. Configurar o banco de dados

No MySQL do Laragon, crie um banco de dados chamado `plataforma_agendamento`.

Configure o arquivo `.env` com os dados de conexão:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plataforma_agendamento
DB_USERNAME=root
DB_PASSWORD=
```

Execute as migrations:

```bash
php artisan migrate
```

### 4. Instalar as dependências do front-end

Execute os comandos:

```bash
npm install
npm run build
```

### 5. Configurar a integração com a WAHA

A integração com o WhatsApp utiliza a WAHA, executada em um contêiner Docker.

#### 5.1. Configurar as variáveis de ambiente

No arquivo `.env` da aplicação Laravel, adicione:

```env
WAHA_API_URL=http://localhost:3000
WAHA_API_KEY=sua-chave-de-api
WAHA_SESSION=tcc
```

| Variável | Descrição |
|---|---|
| `WAHA_API_URL` | Endereço da API da WAHA. |
| `WAHA_API_KEY` | Chave de autenticação utilizada pela WAHA. |
| `WAHA_SESSION` | Nome da sessão do WhatsApp utilizada pela aplicação. |

#### 5.2. Configurar o Docker

O arquivo `waha/docker-compose.yml` contém as configurações necessárias para executar a WAHA.

Antes de iniciar o contêiner, configure as credenciais no arquivo:

```yaml
services:
  waha:
    image: devlikeapro/waha:latest
    container_name: waha
    restart: always
    ports:
      - "3000:3000"
    environment:
      WAHA_API_KEY: sua-chave-de-api
      WAHA_DASHBOARD_USERNAME: seu-usuario
      WAHA_DASHBOARD_PASSWORD: sua-senha
      WHATSAPP_SWAGGER_ENABLED: "true"
      WAHA_DASHBOARD_ENABLED: "true"
      WHATSAPP_DEFAULT_ENGINE: WEBJS
```

**Importante:** a chave definida em `WAHA_API_KEY` no `docker-compose.yml` deve ser a mesma informada em `WAHA_API_KEY` no arquivo `.env` do Laravel. O usuário e a senha são utilizados para acessar o painel da WAHA. Não publique credenciais reais em repositórios públicos.

#### 5.3. Iniciar a WAHA

Com o Docker Desktop aberto, acesse a pasta `waha` pelo terminal:

```bash
cd waha
```

Inicie o contêiner:

```bash
docker compose up -d
```

Após a inicialização, o painel estará disponível em:

```text
http://localhost:3000/dashboard
```

Acesse utilizando o usuário e a senha definidos no `docker-compose.yml`.

#### 5.4. Criar e configurar a sessão do WhatsApp

No painel da WAHA, acesse o gerenciamento de sessões e crie uma nova sessão com o nome `tcc`.

Configure a sessão utilizando o mecanismo `WEBJS` e adicione as configurações de filtros e webhook:

```json
{
  "name": "tcc",
  "config": {
    "ignore": {
      "groups": true,
      "status": true,
      "channels": true
    },
    "webhooks": [
      {
        "url": "http://host.docker.internal:8000/api/webhook/whatsapp",
        "events": [
          "message"
        ]
      }
    ]
  }
}
```

Essa configuração determina que:

- `name`: identifica a sessão do WhatsApp utilizada pela aplicação.
- `ignore.groups`: ignora mensagens de grupos.
- `ignore.status`: ignora atualizações de status.
- `ignore.channels`: ignora mensagens de canais.
- `webhooks`: define o endereço para o qual a WAHA encaminhará os eventos recebidos.
- `events`: determina quais eventos serão enviados ao webhook. Neste projeto, são utilizados eventos de mensagens.

O endereço `host.docker.internal` permite que o contêiner Docker acesse a aplicação Laravel executada no computador.

#### 5.5. Vincular o número de WhatsApp

Após criar e configurar a sessão, é necessário autenticar o número de WhatsApp que será utilizado pelo chatbot.

1. Na lista de sessões do painel, localize a sessão `tcc`.
2. Clique na opção para iniciar a sessão (*Start*).
3. Aguarde a inicialização. Quando a sessão apresentar o estado `SCAN_QR_CODE`, significa que está aguardando a autenticação.
4. Acesse a opção de visualização do QR Code da sessão. O código será apresentado pelo painel da WAHA.
5. No celular que será vinculado, abra o WhatsApp.
6. Acesse **Configurações → Dispositivos conectados → Conectar dispositivo**.
7. Utilize a câmera do WhatsApp para escanear o QR Code apresentado no painel.
8. Aguarde a autenticação. Após a leitura e validação do código, a sessão deverá apresentar o estado `WORKING`.

Caso o QR Code expire antes da leitura, solicite a geração de um novo código pelo painel.

**Atenção:** a sessão `tcc` deve permanecer conectada para que o chatbot consiga receber e enviar mensagens pelo WhatsApp.

#### 5.6. Verificar a conexão

Após a autenticação, confira na lista de sessões se `tcc` apresenta o estado `WORKING`.

Esse estado indica que o número foi autenticado e que a sessão está pronta para operar pela WAHA.

### 6. Iniciar a aplicação

Com o Laravel e a WAHA configurados, inicie o servidor de desenvolvimento:

```bash
php artisan serve
```

A aplicação estará disponível em:

```text
http://127.0.0.1:8000
```

**Observação:** o endereço configurado no webhook utiliza a porta `8000`. Caso a aplicação Laravel seja iniciada em outra porta, será necessário atualizar o endereço do webhook no painel da WAHA.

## Perfis de acesso

| Perfil | Permissões |
|---|---|
| **Dentista** (`tipo = 1`) | Gerenciamento de filiais, serviços, planos de tratamento, secretárias, pacientes e agendamentos. |
| **Secretária** (`tipo = 2`) | Gerenciamento de pacientes e agendamentos da filial vinculada. |

## Autor

Desenvolvido por [**jvsobroza**](https://github.com/jvsobroza).

## Licença

Este projeto está sob a licença MIT.
