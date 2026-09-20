# AGENTS.md — Maju Jaya Rental

> Dibaca otomatis oleh semua profile (coder, qa-reviewer, devops) saat workdir di-set ke folder ini.
> Detail teknis lengkap ada di CLAUDE.md — baca itu setelah ini.

## Project

| | |
|---|---|
| **Nama** | Maju Jaya Rental |
| **Stack** | Laravel 12 / PHP 8.2 · Vue 3 + Inertia · MySQL 8 · Laravel Reverb |
| **Repo** | /root/.hermes/profiles/coder/workspace/maju-jaya-rental |
| **Deploy** | Docker · VPS port 4001 |
| **Docs teknis** | `CLAUDE.md` (arsitektur, patterns, design system) |
| **Docs deploy** | `docs/DEPLOY.md` |

## Branch Strategy

```
main        → production (VPS port 4001)
dev         → staging / integration
feature/*   → dikerjakan coder, PR ke dev
```

- Coder: buka PR dari `feature/*` ke `dev`
- QA: review PR di `dev`
- DevOps: merge `dev` → `main` + deploy setelah QA approve

## Versioning

Semantic versioning: `vMAJOR.MINOR.PATCH`
- PATCH: bug fix
- MINOR: fitur baru backward-compatible
- MAJOR: breaking change

Setiap release: `git tag`, update `CHANGELOG.md`, buat GitHub Release.

## Aturan Per Role

### Coder
- Baca `CLAUDE.md` sebelum nulis kode apapun — architecture, patterns, design system semua ada di sana
- Match style yang sudah ada; jangan impose preferensi sendiri
- PR harus include: deskripsi perubahan, cara test manual, migration jika ada

### QA
- Jalankan `php artisan test` — wajib semua pass sebelum approve
- Cek manual: flow utama (booking → contract → return)
- Cek security: auth middleware, role guard, file upload path
- Tidak boleh edit kode — temuan dikembalikan ke coder via kanban

### DevOps
- Deploy via `docker compose up -d --build` di port 4001
- Setelah deploy: cek `docker compose logs -f app`, verifikasi app up
- Jangan restart service lain di VPS selain stack project ini
- Migration jalan otomatis via entrypoint — tidak perlu artisan migrate manual
