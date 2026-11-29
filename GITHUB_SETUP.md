# GitHub repository setup (Esprit standard)

**Repository name** — format `Esprit-[PI]-[Classe]-[AU]-[NomDuProjet]`:
`Esprit-PW-2AXX-2026-RacinesDeDemain`  (replace `2AXX` by your class, e.g. `2A12`)

**Description** (public repo):
`This project was developed as part of the PW – 2nd Year Engineering Program at Esprit School of Engineering – Tunisia (Academic Year 2026–2027). PHP · MySQL · PDO · MVC`

**Topics** (separate with spaces):
`esprit-school-of-engineering academic-project esprit-pw 2026-2027 php mysql pdo mvc`

**README** — structure required by the standard is respected:
Project Title · Overview · Features · Tech Stack (Frontend / Backend) · Architecture · Contributors · Academic Context · Getting Started · Acknowledgments.
The keyword "Esprit School of Engineering" appears in Overview and Academic Context.

**Hosting (optional, +0.25)** — PHP needs a PHP host: Render or Railway (free tiers via GitHub Education) or DigitalOcean (GitHub Education credits). GitHub Pages/Vercel cannot run PHP.

**Grading checklist** — naming (0.5) · description (0.5) · topics (0.5) · README keywords (0.25 / 0.5 if no hosting) · hosting (0.25).

**First push**
```bash
git init && git add . && git commit -m "feat: module Échanges de récoltes (MVC + PDO, front + back office)"
git branch -M main
git remote add origin https://github.com/<organisation>/Esprit-PW-2AXX-2026-RacinesDeDemain.git
git push -u origin main
```
