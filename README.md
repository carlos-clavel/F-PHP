# Fluxus — versão PHP

Conversão do protótipo Fluxus para uma aplicação PHP sem framework, com navegação por páginas, processamento no servidor e interface responsiva.

## Requisitos
- PHP 8.1 ou superior (recomendado PHP 8.2+)
- Extensão `mbstring` habilitada
- Navegador moderno

## Executar localmente
1. Extraia o ZIP.
2. Abra o terminal na pasta `fluxus-php`.
3. Execute:

```bash
php -S localhost:8000
```

4. Acesse `http://localhost:8000`.

A entrada da aplicação é `index.php`. As configurações centrais ficam em `configuracao.php` e as funções utilitárias em `helpers.php`.

## Estrutura

```text
fluxus-php/
├── index.php                 # Entrada, rotas, páginas e ações PHP
├── configuracao.php          # Sessão, fuso horário e constantes
├── helpers.php               # Funções utilitárias tipadas e documentadas
├── assets/
│   ├── style.css             # Identidade visual e responsividade
│   └── app.js                # Busca, filtros, relógio e confirmações
├── referencia/
│   └── fluxus-original.html  # Build HTML original preservado para consulta
└── README.md
```

## Funcionalidades incluídas
- Página inicial de apresentação.
- Visão geral com indicadores da operação.
- Fila de retiradas com busca, filtro por status e avanço de etapa.
- Registro de aviso de chegada.
- Listagem de alunos e responsáveis.
- Painel de recepções e capacidade.
- Histórico demonstrativo de retiradas.
- Relatórios com gráficos de barras em CSS.
- Sessão PHP para manter as alterações da fila durante a navegação no mesmo navegador.
- Validação de entradas e escape de saída HTML.

## Observações importantes
- Os cadastros e indicadores são dados demonstrativos provenientes do protótipo. Esta versão não foi conectada a banco de dados, autenticação real, serviço de notificações ou integração externa, pois o repositório fornecido não continha backend nem especificação de API.
- O avanço de status e os avisos são mantidos em sessão PHP, não em armazenamento permanente compartilhado entre usuários.
- O ZIP recebido continha oito imagens como ponteiros Git LFS (arquivos de aproximadamente 129–131 bytes com metadados `version https://git-lfs.github.com/spec/v1`), e não os binários reais. Por isso, essas imagens não puderam ser incorporadas. O arquivo `referencia/fluxus-original.html` foi preservado para consulta do build visual original.
- As fontes Outfit, DM Sans e JetBrains Mono são carregadas do Google Fonts; sem internet, serão usadas fontes alternativas locais.

## Verificações realizadas
- Sintaxe PHP (`php -l`) em todos os arquivos PHP.
- Inicialização com servidor embutido do PHP.
- Resposta HTTP da página inicial e das páginas internas.
- Envio de formulário para registrar aviso e atualização de etapa da fila.
