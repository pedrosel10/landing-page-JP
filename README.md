# Landing page + Central + CRM da J.P.Growth

- **Landing page:** `index.html` (página única), publicada em `https://pedroselestrim.com/jp`.
- **Landing page, versão 2:** `v2/index.html`, publicada em `https://pedroselestrim.com/jp/v2/`. Mesmo conteúdo e
  mesmo formulário da principal, com o visual da Central. Os leads chegam no CRM com `/jp/v2/` no endereço da página.
- **Central (uso interno):** `https://pedroselestrim.com/jp/central`. Página única com os caminhos
  para o CRM, as propostas, o onboarding, o site, os arquivos e as ferramentas. **O login é dela**
  e vale para tudo.
- **CRM de leads:** `https://pedroselestrim.com/jp/admin` (sem login, leva para a Central). O formulário da página grava
  cada lead no CRM pela API `api/lead.php`.

## Estrutura

| Pasta | O que é |
|---|---|
| `index.html`, `logos/`, `fotos/`, `marca/`, `marcas/`, `prints/` | Landing page |
| `v2/` | Landing page, versão 2: estilo embutido na página, `js/letras.js` (desenhos feitos de letras), `img/` (objetos 3D e paisagens) |
| `api/lead.php` | Recebe o formulário e grava o lead |
| `central/` | Central, login, trocar senha e sair; `img/` tem as imagens 3D e texturas do painel |
| `admin/` | CRM (funil, lista, ficha do lead, propostas, integrações, exportar CSV) |
| `inc/` | Núcleo do CRM (banco, sessão, segurança). Bloqueado para acesso direto |

## Central

- **Capa:** o que pede atenção hoje (leads sem contato, ações atrasadas, propostas com o cliente e a
  próxima reunião). Cada linha leva para onde resolver.
- **Propostas e onboarding:** a página de cada cliente, com "abrir para apresentar" e copiar link.
- **Arquivos e ferramentas:** atalhos cadastrados na própria página. Ficam só no banco (tabela
  `atalhos`), nunca no repositório, que é público. Só aceita links `http(s)`.
- **Visual:** a regra é "luz = atenção". O gradiente quente marca o que pede ação, e a cor de cada
  etapa esquenta conforme o lead se aproxima da venda. Tokens em `admin/assets/admin.css`.
- **Modo claro:** escolhido em Conta, em "Aparência", e vale só naquele aparelho (cookie `jp_tema`, gravado pelo PHP e
  renovado a cada visita). O escuro é o padrão. Todo o claro fica em `admin/assets/claro.css`, carregado por último;
  ao mudar uma tela, confira as duas aparências.
- **Leads de exemplo:** em Conta, um botão adiciona contatos fictícios em todas as etapas e outro remove todos. Ficam em
  `inc/exemplos.php`, marcados na coluna `exemplo`, com selo no painel. Contam nos números do painel, mas nunca vão para
  a Meta, o Google Ads ou o CSV. Consulta nova que mande dados para fora precisa filtrar `exemplo = 0`.
- `admin/login.php`, `admin/conta.php` e `admin/sair.php` só redirecionam: o deploy não apaga arquivos,
  então eles precisam existir para substituir as versões antigas no servidor.

## Como o CRM funciona (inside sales)

**Funil:** Novo contato → Em atendimento → Reunião agendada → Reunião realizada →
Proposta enviada → Venda realizada (pede o valor mensal) ou Perdido (pede o motivo).
O funil em kanban (`admin/index.php`) permite arrastar os cards; cada etapa tem um prazo
e o card ganha o alerta "parado há X dias" quando passa dele. Cada lead tem uma
**próxima ação com data**; as atrasadas ficam em vermelho.

**Qualificação, do menos ao mais qualificado.** Cliente ideal: fatura a partir de
R$ 100 mil por mês, já investe ou já investiu em tráfego, entende que precisa de verba
relevante e constante e de um bom atendimento, e topa pagar cerca de R$ 8 mil por mês
(leads que viram R$ 4 mil no formulário antigo continuam avaliados por esse valor).

| Nível | Quando |
|---|---|
| **Desqualificado** | Critério eliminatório: fatura até R$ 50 mil; assessoria "não cabe no orçamento"; nunca investiu em tráfego (ou investe menos de R$ 2 mil) e fatura menos de R$ 100 mil; nunca investiu e não tem quem atenda os leads. |
| **Lead** | Parcialmente qualificado: não foi eliminado, mas falta algum critério (ex.: fatura R$ 50 a 100 mil, quer começar daqui a meses, o dono atende quando dá). |
| **MQL** | O formulário cumpre os critérios: fatura R$ 100 mil+, já investe ou investiu, verba de R$ 2 mil+ (ou anúncios parados) e quer começar agora. Quem atende os leads saiu do formulário em 30/12/2026 e é confirmado na conversa. Vai para a Meta como evento MQL. |
| **SQL** | Confirmado na conversa: aceita o investimento, fala com quem decide, vai manter verba constante e tem atendimento pronto (os 4 obrigatórios), mais dor clara ou começo em até 60 dias. Vale mesmo que o formulário tenha dado outro nível. |

A ficha do lead mostra a escada, os 5 critérios do perfil ideal (✓, ~ ou ✕) e por que
o lead está naquele nível. A pontuação de 0 a 100 só ordena a prioridade dentro do nível.
O papel na empresa saiu do formulário em 30/12/2026: "Fala com quem decide" é marcado na conversa
(nos leads antigos, sócio ou dono já entrava marcado). Regras em `inc/funil.php`.
A página mostra um agradecimento para cada nível: MQL tem prioridade, desqualificado não
recebe promessa de reunião. Leads do formulário antigo (sem faturamento) mantêm a regra
da época.

**Integrações (`admin/integracoes.php`):**
- Meta (API de Conversões): envia Lead, MQL, SQL, Schedule (reunião) e Purchase
  (venda, com valor), com e-mail e telefone em SHA-256 e o clique do anúncio (fbc).
  Eventos com erro ficam numa fila e são reenviados.
- Google Ads: arquivo diário de conversões off-line (`api/google-conversoes.php`,
  protegido por chave) com GCLID, nome da conversão, data e valor. Sem dados pessoais.
- A landing page guarda fbclid, gclid e UTMs por 90 dias no navegador do visitante.

## Proposta do cliente (`/jp/proposta/?t=CÓDIGO`)

Página de proposta com rolagem (fluxos animados, setas à mão, modo apresentação com ↑ ↓),
gerada **por lead** a partir da ficha no CRM (bloco "Proposta").

- **Gerar:** na ficha, preencha as observações ("o que vimos antes da conversa"), a frase
  "Você comentou que…", o case em destaque, os valores e o prazo. O resto vem do formulário.
  Gerar já move o lead para "Proposta enviada" (dá para desmarcar).
- **Enviar:** "Copiar link" ou "Enviar pelo WhatsApp" (mensagem pronta para o lead).
- **Apresentar na reunião:** use "Abrir para apresentar" (`&previa=1`): mostra a mesma
  página, mas **não conta** como leitura do cliente.
- **Leitura:** a ficha mostra quantas vezes o cliente abriu, quando, por quanto tempo e até
  que seção leu. A primeira abertura entra no histórico do lead.
- **Link:** o código é aleatório (128 bits). "Gerar link novo" invalida o antigo;
  "Desativar link" faz a página responder "proposta não encontrada".
- **Prévia do modelo:** `admin/proposta-exemplo.php` (só logado) mostra a página com um
  cliente de exemplo.

Arquivos: `proposta/index.php` (página pública), `inc/proposta-modelo.php` (HTML da página),
`inc/proposta.php` (regras), `api/proposta.php` (rastreio de leitura, via `sendBeacon`).
Nenhum dado de cliente fica no repositório: a página puxa tudo do banco. O número de WhatsApp
do botão "Quero começar" fica em `CRM_PROPOSTA_WHATSAPP` (`inc/config.php`); vazio, o botão
abre um e-mail.

## Onboarding do cliente (`/jp/onboarding/?t=CÓDIGO`)

Página da reunião de início, gerada na ficha do lead (bloco "Onboarding"), no mesmo esquema
da proposta: link secreto, "Gerar link novo", "Desativar link" e "Abrir para apresentar".

- **Marcações:** acessos liberados, temas conversados e números da calculadora são salvos no
  banco e aparecem na ficha. Quem tem o link pode marcar (cliente e sócios, inclusive em
  "Abrir para apresentar", que só não conta como abertura do cliente).
- **E-mail dos acessos e ID do Business na Meta:** ficam só no banco; preencha em
  Integrações → Onboarding. Sem e-mail salvo, a página mostra o contato@ do site.
- **Prévia do modelo:** `admin/onboarding-exemplo.php` (só logado).

Arquivos: `onboarding/index.php`, `inc/onboarding-modelo.php` (HTML), `inc/onboarding.php`
(regras) e `api/onboarding.php` (marcações e leitura). Ao mudar a lista de acessos, os
cadernos ou as seções no modelo, mude também as listas de `inc/onboarding.php`.

## Onde ficam os leads (e por que o deploy não apaga)

O banco SQLite fica em `~/jp_crm_dados/` no servidor, **um nível acima do `public_html`**
e fora deste repositório:

```
~/jp_crm_dados/
  crm.sqlite     banco de dados (leads, anotações, usuário)
  segredo.key    chave aleatória gerada no servidor
  sessoes/       sessões do painel
  backups/       cópia diária do banco (últimos 30 dias)
```

O deploy (`.cpanel.yml`) só copia código para `~/public_html/jp/` e nunca apaga nada,
então atualizar a página ou o CRM não mexe nos leads. Mudanças futuras no banco são
feitas em `crm_migrar()` (`inc/crm.php`), sempre acrescentando, nunca apagando.

Requisito do servidor: PHP 8+ com a extensão **pdo_sqlite** ativa
(cPanel → Select PHP Version → Extensions).

## Primeiro acesso ao CRM

1. Faça o deploy e abra `https://pedroselestrim.com/jp/central`.
2. Na tela **Primeiro acesso**, informe a chave de instalação (enviada em particular,
   nunca no repositório), o usuário e a senha.
3. Pronto: a tela de instalação desaparece e passa a valer só o login.

A senha nunca fica no código: só o hash dela, guardado no banco, fora do site.

## Segurança

- Senhas com hash bcrypt; nada sensível no repositório (que é público).
- Login com bloqueio: 5 senhas erradas por IP em 15 min bloqueiam o IP por 15 min.
- Sessão com cookie `HttpOnly`, `Secure` e `SameSite=Strict`, expira após 2 h parado
  (12 h no máximo) e cai se o navegador mudar. Trocar a senha encerra outras sessões.
- Proteção CSRF em todas as ações do painel.
- Tudo que vem do formulário é limpo, validado e exibido como texto (contra XSS).
- Consultas ao banco só com parâmetros (contra SQL injection).
- Cabeçalhos de segurança (CSP, X-Frame-Options, nosniff) e `noindex` no painel.
- API do formulário: só POST, só do próprio site, limite de 5 envios por IP por hora,
  isca contra robôs. O CSV exportado neutraliza fórmulas.

## Deploy no cPanel

### Primeira vez

1. No cPanel, abra **Git™ Version Control** → **Create**.
2. **Clone URL:** `https://github.com/pedrosel10/landing-page-JP.git` ·
   **Repository Path:** `repositories/landing-page-JP` (fora do `public_html`).
3. **Manage** → **Pull or Deploy** → **Deploy HEAD Commit**.

### Atualizações

1. `git push` para o GitHub.
2. cPanel → **Git™ Version Control** → **Manage** → **Pull or Deploy** →
   **Update from Remote** e depois **Deploy HEAD Commit**.

## Teste local

```bash
php -S 127.0.0.1:4322 -t landing-page
```

Os dados locais ficam em `../jp_crm_dados/` (fora do repositório).

## Teste A/B da headline

`https://pedroselestrim.com/jp/?v=b` mostra a variante "Pare de contratar marketing em pedaços".
