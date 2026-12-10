# Identidade visual — Fábrica de Serviços

Serviço feito com método de fábrica: processo, precisão e entrega concluída. O símbolo é uma engrenagem (processo, engenharia) com um sinal de concluído no centro (serviço entregue).

**Todo aplicativo, página, apresentação, documento ou peça da empresa leva o logo e usa as cores e fontes abaixo.**

## Versões online (editáveis no Claude)

- Design system: https://claude.ai/artifact/Nw8xkBXe4fqvqQp37T1tDn
- Manual de identidade visual: https://claude.ai/artifact/3s9ravvxxN3twBKZ3mZZxw
- Estudo das 3 opções de logo: https://claude.ai/artifact/Nz44U5tNwCydNWgU4KTcM6

Estes links são privados até serem compartilhados.

## Logo

Arquivos em [`logos/svg/`](logos/svg/) (vetor, texto convertido em curvas) e [`logos/png/`](logos/png/).

| arquivo | quando usar |
| --- | --- |
| `logo-horizontal` | versão principal, sobre fundo claro |
| `logo-horizontal-negativo` | sobre navy ou fundos escuros |
| `logo-vertical` / `logo-vertical-negativo` | espaços quadrados ou altos: camisetas, broches, capas |
| `simbolo` / `simbolo-negativo` | só o símbolo, em espaços pequenos |
| `simbolo-monocromatico` | uma cor só (navy): carimbo, gravação, bordado |
| `icone-app` | ícone de aplicativo, favicon, avatar |

Regras:
- **Área de proteção:** meio símbolo livre em volta do logo.
- **Tamanho mínimo:** horizontal com 30 mm / 120 px de largura; símbolo com 8 mm / 24 px.
- **Não:** trocar as cores do símbolo, esticar, girar, aplicar sombra, contorno ou degradê, trocar a fonte, ou usar o logo colorido sobre fundo laranja.

### Desenho do símbolo (SVG, viewBox 0 0 100 100)

```svg
<circle cx="50" cy="50" r="39" fill="none" stroke="#F26B1D" stroke-width="14" stroke-dasharray="10.2 10.2"/>
<circle cx="50" cy="50" r="33" fill="#0F2A4A"/>
<path d="M36 51 L46 61 L65 40" fill="none" stroke="#FFFFFF" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
```

Nome: "FÁBRICA" em Space Grotesk Bold, com "DE SERVIÇOS" embaixo em Space Grotesk Medium, caixa alta e espaçamento largo.

## Cores

| nome | HEX | RGB | CMYK (aprox.) | uso |
| --- | --- | --- | --- | --- |
| Navy `navy-900` | #0F2A4A | 15 42 74 | 80 43 0 71 | cor principal, textos, fundos escuros |
| Navy apoio `navy-700` | #1D4170 | 29 65 112 | — | hover, faixas secundárias |
| Laranja `orange-500` | #F26B1D | 242 107 29 | 0 56 88 5 | destaque, engrenagem, ícones |
| Laranja texto `orange-700` | #B4470C | 180 71 12 | 0 61 93 29 | texto e links laranja sobre claro |
| Off-white `surface-100` | #F4F1EC | 244 241 236 | 0 1 3 4 | fundo claro padrão |
| Branco `surface-0` | #FFFFFF | 255 255 255 | 0 0 0 0 | papel, cartões |
| Cinza texto `ink-muted` | #4A5A6E | 74 90 110 | 33 18 0 57 | texto secundário |

Proporção: ~60% claros, ~30% navy, ~10% laranja. O CMYK é uma conversão do RGB: confirme numa prova de impressão.

## Tipografia

- **Space Grotesk** — títulos e logotipo (Bold 700, Medium 500 em caixa alta para sobretítulos).
- **Inter** — textos, tabelas e telas (Regular 400, Semibold 600).
- Ambas gratuitas no Google Fonts.

## Tom de voz

Direto, prático e confiável. Frases curtas, verbos de ação, sem jargão. Português do Brasil.

## Iconografia

Ícones de traço (2 px, cantos arredondados) em navy, com no máximo um detalhe em laranja. Sem emojis.

## Para desenvolvedores

Importe [`design-system/tokens.css`](design-system/tokens.css) e use as variáveis (`var(--navy-900)`, `var(--font-display)` etc.). A fonte da verdade é [`design-system/tokens.json`](design-system/tokens.json).
