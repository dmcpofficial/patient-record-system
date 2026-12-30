# Security Policy

## Reporting a Vulnerability
If you discover a security vulnerability, please open a private report or contact [@dmcpofficial](https://github.com/dmcpofficial) directly rather than posting exploit details publicly.

## Security Checklist for Deployments
- Replace the default `admin` password immediately using `php scripts/create_admin.php admin "<strong-password>"`.
- Store database credentials in `.env` (never commit `.env` to Git).
- Serve the application behind HTTPS so session cookies automatically set the `Secure` flag.
