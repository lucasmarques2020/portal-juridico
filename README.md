# Portal Jurídico

Projeto desenvolvido utilizando Symfony, Twig, Bootstrap, Stimulus e MySQL, com foco na consulta e acompanhamento de processos judiciais, componentização da interface, responsividade e integração entre front-end e back-end.

## Requisitos

- Git
- Docker
- Docker Compose

Não é necessário instalar PHP, Composer, MySQL ou Node.js localmente para executar a aplicação com Docker.

## Instalação e execução

**1. Clonar o repositório**

```bash
git clone https://github.com/lucasmarques2020/portal-juridico
cd portal-juridico
```

**2. Configurar as variáveis de ambiente**

```bash
cp .env.example .env
```

O `.env` da raiz contém as configurações utilizadas pelo Docker Compose. O `.env.local` da aplicação contém as configurações locais do Symfony, incluindo a conexão com o banco de dados.

**3. Subir os containers**

```bash
docker compose up -d --build
```

**4. Configurar o ambiente da aplicação**

```bash
docker compose exec app cp .env.local.example .env.local
```

**5. Instalar as dependências**

```bash
docker compose exec app composer install
```

**6. Instalar os assets**

```bash
docker compose exec app php bin/console importmap:install
```

**7. Criar a estrutura do banco de dados**

Com o serviço MySQL em execução:

```bash
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
```

**8. Popular o banco de dados**

```bash
docker compose exec app php bin/console doctrine:fixtures:load --group=ProcessoFixtures --no-interaction
```

As fixtures disponibilizam:

- 12 processos judiciais fictícios;
- 24 partes vinculadas aos processos;
- 36 movimentações, sendo 3 por processo;
- 5 processos em andamento;
- 4 processos aguardando ato;
- 3 processos baixados.

Os comandos de instalação também podem ser executados diretamente no terminal do container `app` pelo VSCode, sem o prefixo `docker compose exec app`.

## Acessar a aplicação

Após a instalação, acessar:

- [Consulta de processos](http://localhost:8080/processos)
- [Favoritos (em desenvolvimento)](http://localhost:8080/favoritos)

## Encerrar a aplicação

```bash
docker compose down
```

Os dados do banco são preservados através do volume configurado no Docker Compose.

## Estrutura do projeto

```text
portal-juridico/
├── docker/
│   └── php/                     # Configuração do PHP e Apache
├── compose.yaml                 # Serviços da aplicação e do banco
├── .env.example                 # Variáveis de ambiente do Docker
├── README.md
└── portal-juridico-spassu/
    ├── assets/
    │   ├── controllers/         # Controllers Stimulus
    │   └── styles/              # Estilos e personalização visual
    ├── config/                  # Configurações do Symfony
    ├── migrations/              # Versionamento da estrutura do banco
    ├── public/                  # Diretório público da aplicação
    ├── src/
    │   ├── Controller/          # Rotas e processamento das requisições
    │   ├── DataFixtures/        # Dados fictícios
    │   ├── Entity/              # Entidades e relacionamentos
    │   └── Repository/          # Consultas ao banco de dados
    └── templates/
        ├── _components/         # Componentes Twig reutilizáveis
        ├── _layouts/            # Estrutura base das páginas
        ├── processos/           # Consulta de processos
        └── favoritos/           # Página de favoritos
```

## Tecnologias utilizadas

- PHP 8.2
- Symfony 7.4 LTS
- Twig
- Bootstrap 5
- Bootstrap Icons
- JavaScript
- Stimulus
- Doctrine ORM
- Doctrine Migrations
- Doctrine Fixtures
- AssetMapper e Importmap
- MySQL 8.4
- Docker

## Funcionalidades

- Consulta de processos judiciais;
- Busca por número completo ou parcial do processo;
- Busca pelo nome das partes envolvidas;
- Filtro por situação do processo;
- Combinação de filtros;
- Limpeza dos filtros;
- Indicadores quantitativos baseados nos resultados da consulta;
- Visualização dos detalhes do processo através de um drawer;
- Histórico de movimentações em ordem cronológica decrescente;
- Atualização dos resultados sem recarregar a página;
- Estados de carregamento, ausência de resultados e erro;
- Possibilidade de realizar uma nova tentativa em caso de erro;
- Layout responsivo, utilizando tabela em desktop e tablet e cards em dispositivos móveis.

## Componentes reutilizáveis

Os componentes da interface foram organizados dentro do diretório `templates/_components/`, com o objetivo de facilitar a manutenção, reutilização e padronização visual.

Entre os principais componentes estão:

- Header e footer;
- Drawer;
- Formulários;
- Campos de texto e seleção;
- Filtros;
- Cards de indicadores;
- Cards de processos;
- Badges de situação;
- Tabelas e linhas de resultados;
- Estados de carregamento, ausência de resultados e erro.

## Controllers Stimulus

Os controllers JavaScript foram organizados de acordo com suas respectivas responsabilidades.

| Controller | Responsabilidade |
|---|---|
| `process_details_controller.js` | Carregamento assíncrono dos detalhes dos processos e histórico de movimentações. |
| `process_filters_controller.js` | Gerenciamento dos filtros, consultas assíncronas, atualização dos indicadores e resultados, limpeza dos filtros e controle dos estados da interface. |

## Modelagem de dados

Para atender ao escopo da consulta processual, foi adotada uma modelagem simplificada, composta por três entidades:

- **Processo:** informações gerais do processo judicial.
- **Parte:** informações das partes envolvidas no processo.
- **Movimentacao:** histórico de movimentações do processo.

Um processo pode possuir múltiplas partes e movimentações, estabelecendo relacionamentos do tipo um para muitos.

```text
Processo
    ├── 1:N Parte
    └── 1:N Movimentacao
```

A modelagem foi simplificada em relação ao modelo de referência, priorizando as funcionalidades propostas para o desafio e a integração da interface com dados persistidos no banco.

## Cenários de testes

Após executar as migrations e carregar as fixtures, é possível validar os seguintes cenários:

| Cenário | Entrada | Resultado esperado |
|---|---|---|
| Consulta inicial | Nenhum filtro | 12 processos |
| Busca por número completo | 0001234-56.2024.8.19.0001 | 1 processo |
| Busca por número parcial | 0001234 | 1 processo |
| Busca por parte | João | 1 processo |
| Busca por parte | Município de Vila Nova | 2 processos |
| Filtro por situação | Em andamento | 5 processos |
| Filtro por situação | Aguardando ato | 4 processos |
| Filtro por situação | Baixado | 3 processos |
| Filtros combinados | João + Em andamento | 1 processo |
| Filtros combinados | João + Baixado | Nenhum processo |
| Busca inexistente | asdasdasd | Estado vazio |
| Limpar filtros | Após realizar uma consulta | 12 processos |
| Detalhes do processo | Clicar em um processo | Drawer com informações e movimentações |

Os indicadores devem acompanhar os resultados retornados em cada consulta.

### Testar indicadores

Ao acessar a página sem filtros, os indicadores devem apresentar:

| Indicador | Quantidade |
|---|---:|
| Processos encontrados | 12 |
| Em andamento | 5 |
| Aguardando ato | 4 |
| Baixados | 3 |

Ao selecionar a situação Em andamento e realizar uma busca, por exemplo, os indicadores devem apresentar:

| Indicador | Quantidade |
|---|---:|
| Processos encontrados | 5 |
| Em andamento | 5 |
| Aguardando ato | 0 |
| Baixados | 0 |

### Testar requisições assíncronas

1. Abrir as ferramentas de desenvolvedor do navegador (F12).
2. Acessar a aba Network.
3. Realizar uma busca.
4. Verificar a requisição Fetch e a atualização dos resultados sem recarregar a página.
5. Realizar novas consultas e verificar a atualização dos indicadores, tabela e cards.

### Testar estado de carregamento (Loading)

1. Acessar a aba Network das ferramentas de desenvolvedor.
2. Selecionar uma configuração de conexão lenta (Throttling).
3. Realizar uma busca.
4. Verificar a exibição do estado de carregamento durante a requisição.
5. Aguardar a conclusão da consulta e verificar o retorno dos resultados.

### Testar estado vazio (Empty)

1. Informar um número de processo ou nome de parte inexistente.
2. Realizar a busca.
3. Verificar a mensagem de ausência de resultados.
4. Verificar se os indicadores apresentam o valor zero.
5. Limpar os filtros para retornar à consulta inicial.

### Testar estado de erro (Error)

1. Com a aplicação aberta, acessar a aba Network das ferramentas de desenvolvedor.
2. Alterar a configuração de rede para Offline.
3. Realizar uma busca.
4. Verificar a exibição do estado de erro.
5. Restabelecer a conexão utilizando a opção No throttling.
6. Clicar em Tentar novamente.
7. Verificar o retorno dos resultados e indicadores sem recarregar a página.

### Testar detalhes dos processos

1. Acessar a página de consulta.
2. Clicar no número de um processo ou no botão de detalhes.
3. Verificar a abertura do drawer.
4. Conferir as informações apresentadas.
5. Verificar se as três movimentações estão organizadas da mais recente para a mais antiga.
6. Fechar o drawer e realizar uma nova consulta.
7. Abrir os detalhes de outro processo e verificar se as informações correspondem ao registro selecionado.

### Testar responsividade

Utilizar o modo responsivo das ferramentas de desenvolvedor para validar a interface nas seguintes resoluções:

- **375px:** Mobile;
- **768px:** Tablet;
- **1280px:** Desktop.

### Testar acessibilidade

- Navegar pelos elementos interativos utilizando Tab e Shift + Tab;
- Verificar a identificação visual do foco;
- Acionar botões utilizando o teclado;
- Verificar a associação dos labels com os campos do formulário;
- Verificar a identificação dos botões que possuem apenas ícones;
- Abrir e fechar o drawer de detalhes utilizando o teclado;
- Verificar a utilização da tecla Esc para fechar o drawer;
- Verificar o retorno do foco ao elemento que acionou o drawer.

## Limitações e considerações

- Os dados utilizados são fictícios e disponibilizados através das fixtures.
- A aplicação não possui integração com sistemas judiciais externos.

## Tempo de desenvolvimento

| Etapa | Tempo dedicado |
|---|---:|
| Planejamento e análise dos requisitos | 3h 30min |
| Configuração do ambiente, Docker e Symfony | 6h 30min |
| Desenvolvimento da interface e componentização | 12h |
| Modelagem e integração com o banco de dados | 4h |
| Implementação das interações e funcionalidades | 6h |
| Testes, ajustes e documentação | 2h |
| **Tempo total estimado** | **34h** |

(Gerei no https://readme.so/editor)