# 🎂 Parabéns Danilo — 2025

> Página de aniversário do meu amigo Danilo Soares, desenvolvedor, fundador da [Brixly](https://brixly.com.br) e do [Finâncio](https://emdia.brixly.com.br), pai recente e usuário da mesma senha desde 2019.

**Live:** [parabensdanilo.wwon.com.br](https://parabensdanilo.wwon.com.br)

---

## O que é isso

Uma fake **página de resultados do Google** estilizada como dossiê secreto sobre o Danilo. Inclui:

- **Charada de acesso** — tela estilo Matrix/hacker que exige a senha certa pra entrar
- **Knowledge Panel** com foto real do Instagram, dados biográficos e métricas
- **Resultados clicáveis** — Finâncio, Brixly, LinkedIn, Instagram (links reais)
- **Dossiê Secreto** — fatos extraídos do chat do WhatsApp: primeira semana da Brixly, entrevista Tech Lead, fralda de emergência, recusa de investidor, filosofia de vida
- **Fake news, Diário Oficial, processos judiciais e Wikipedia** (tudo inventado com carinho)
- **Mobile-first** — experiência de app nativo no celular (cards flutuando, knowledge panel primeiro, search bar pill)

---

## Arquivos

| Arquivo | Descrição |
|---|---|
| `charada.php` | Gate page — Matrix rain + charada temática. Senha: você sabe qual é. |
| `index.html` | Página principal — fake Google Search Results |
| `danilo_foto.jpg` | Foto de perfil extraída do Instagram do Danilo |

---

## Stack

- HTML + CSS puro (sem framework)
- PHP para a sessão da charada
- Hospedado na **Hostinger** via FTP

---

## Deploy

Sobe os 3 arquivos via FTP para a pasta do subdomínio (`/parabensdanilo/`) e aponta o subdomínio para lá. O `charada.php` precisa de PHP habilitado no servidor.

```
ftp upload:
  charada.php  → /parabensdanilo/charada.php
  index.html   → /parabensdanilo/index.html
  danilo_foto.jpg → /parabensdanilo/danilo_foto.jpg
```

---

*Feito com Lumen em 06/12/2026 — Feliz 25 anos, mano.*
