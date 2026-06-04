Projeto de estudo em PHP

Este repositório contém um exemplo mínimo em PHP e configuração Docker para aprendizado.

Como executar:

1. Iniciar os serviços com Docker Compose:

```bash
docker compose up -d
```

2. Abra no navegador: http://localhost:8080

Conteúdo:
- `src/index.php` — exemplo PHP simples
- `docker-compose.yml` — serviço PHP-FPM e Nginx
- `nginx/default.conf` — configuração do Nginx
