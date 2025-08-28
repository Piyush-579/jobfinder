# jobfinder

## PHP Backend

The repository now includes a minimal PHP backend under `backend/` that exposes simple JSON endpoints for local development.

### Requirements

- PHP 8.0+
- Composer (optional, for scripts; no external packages required)

### Run locally

From the `backend/` directory:

```bash
composer run serve
# or
php -S localhost:8000 -t public
```

The server will be available at `http://localhost:8000`.

### Endpoints

- `GET /api/health`: Basic service and version info
- `GET /api/jobs`: Returns a static list of jobs
- `POST /api/jobs`: Accepts JSON and echoes the created job with an id

Example:

```bash
curl http://localhost:8000/api/health
curl http://localhost:8000/api/jobs
curl -X POST http://localhost:8000/api/jobs \
  -H 'Content-Type: application/json' \
  -d '{"title":"QA Engineer","company":"Initech","location":"Remote"}'
```

### Notes

- CORS is enabled permissively for local development.
- No persistence is implemented; the POST endpoint echoes back the payload.
