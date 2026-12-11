# Versionamento do design system e do manual

Os dois documentos vivem no Claude (onde são editados) e têm uma cópia fiel aqui, para guardar o histórico de mudanças.

| documento | no Claude | fonte versionada aqui |
| --- | --- | --- |
| Design system | https://claude.ai/artifact/Nw8xkBXe4fqvqQp37T1tDn | [`design-system/fonte/`](design-system/fonte/) |
| Manual de identidade visual | https://claude.ai/artifact/3s9ravvxxN3twBKZ3mZZxw | [`manual/fonte/`](manual/fonte/) |

## Como registrar uma mudança

1. Faça a mudança no Claude (pedindo ao Claude ou editando direto no artifact).
2. Peça ao Claude: **"sincronize o design system e o manual com o GitHub"**.
3. O Claude baixa a versão atual dos arquivos, atualiza as pastas `fonte/`, regenera o que for derivado (`design-system/tokens.json`, `tokens.css`, logos em PNG, imagens do manual e os documentos Word) e abre um pull request com a descrição do que mudou.
4. Revise o pull request e faça o merge. Cada merge vira uma versão no histórico, e o [`CHANGELOG.md`](CHANGELOG.md) resume as mudanças.

## Fonte da verdade

- Cores, fontes, espaçamentos e cantos: `design-system/fonte/tokens.json` (copiado para `design-system/tokens.json`, de onde sai o `tokens.css`).
- Logos: `design-system/fonte/assets/Logos/*.svg` (copiados para `logos/svg/`).
- Guia da marca no Claude: `design-system/fonte/README.md`.

Para refazer um logo ou a fonte, a mudança começa no design system; o manual e os demais materiais são atualizados em seguida.
