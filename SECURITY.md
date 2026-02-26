# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Reporting a Vulnerability

If you discover a security vulnerability within MyJobs Tracker, please send an email to security@myjobs.app. All security vulnerabilities will be promptly addressed.

Please do not publicly disclose the issue until it has been addressed by the team.

## Security Measures Implemented

### Authentication & Authorization
- ✅ Email verification required
- ✅ Password hashing (bcrypt/argon2)
- ✅ Rate limiting on login (5 attempts/minute)
- ✅ OAuth Google with email verification
- ✅ Policies for resource authorization
- ✅ Multi-tenant isolation (user-scoped queries)

### Data Protection
- ✅ Platform passwords encrypted (AES-256-CBC)
- ✅ CSRF protection enabled
- ✅ SQL injection protection (Eloquent ORM)
- ✅ XSS protection (Blade auto-escaping)
- ✅ Secure session handling
- ✅ HTTPS enforced in production

### Infrastructure
- ✅ `.env` excluded from version control
- ✅ Sensitive data in environment variables
- ✅ Storage directories protected
- ✅ Production debug mode disabled
- ✅ Security headers configured (.htaccess)

### Monitoring & Auditing
- ✅ Login audit trail (LoginAudit model)
- ✅ Application status change logs
- ✅ Laravel logs for error tracking

## Best Practices for Users

1. **Strong Passwords**: Use passwords with at least 12 characters
2. **Email Verification**: Always verify your email address
3. **Two-Factor**: Consider using Google OAuth for additional security
4. **Regular Updates**: Keep your credentials for platforms updated
5. **Logout**: Always logout from shared devices

## Best Practices for Deployment

1. **Environment**:
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Set strong `APP_KEY`

2. **Database**:
   - Use strong DB passwords
   - Restrict DB user privileges
   - Regular backups

3. **Server**:
   - Keep PHP updated
   - Enable ModSecurity if available
   - Use firewall (CloudFlare recommended)
   - SSL/TLS certificates (Let's Encrypt)

4. **Files**:
   - Correct permissions (755 for storage)
   - Keep `.env` secure
   - Regular security updates

## Disclosure Policy

- Report received: Response within 48 hours
- Initial assessment: Within 5 business days
- Fix deployed: Within 14 days for critical issues
- Public disclosure: After fix is deployed and users have had time to update

## Contact

For security concerns: security@myjobs.app
For general support: support@myjobs.app
