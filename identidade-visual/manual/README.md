# Manual de identidade visual

Versão online, editável e com o modelo 3D interativo: https://claude.ai/artifact/3s9ravvxxN3twBKZ3mZZxw (no canvas, use Compartilhar › Exportar para baixar em PDF ou imagem).

Páginas:

1. Capa
2. Logo e versões (área de proteção, tamanho mínimo, o que não fazer)
3. Cores e tipografia
4. Papelaria: papel de carta A4, cartão de visita 85 × 50 mm, envelope DL
5. Canetas (navy, branca, laranja)
6. Camisetas (navy frente e costas, branca com símbolo no peito)
7. Broches (pin recortado, botton, pin quadrado, pin de lapela)
8. Modelo 3D do símbolo (espessura 12% do diâmetro; acrílico, MDF ou impressão 3D)

As 8 páginas também estão em imagem (PNG, 2400 × 1600) em [`imagens/`](imagens/), e em Word em [`documentos/`](../../documentos/), na raiz do repositório.

## Fonte versionada

A pasta [`fonte/`](fonte/) guarda o canvas completo, exatamente como está no Claude:

- `canvas.json` — índice: ordem, posição e título das páginas
- `*.dc.html` — uma página por arquivo (`Main` é a capa)
- `ds/fabricadeservicos/tokens.json` — cópia do design system instalada no canvas

As imagens dentro das páginas apontam para arquivos guardados no próprio canvas (`/_blob/...`); os mesmos logos estão em [`../logos/`](../logos/). Veja como versionar em [`../VERSIONAMENTO.md`](../VERSIONAMENTO.md).
